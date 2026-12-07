<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class TimKiemDiaDiemController extends Controller
{
    public function goiYDiaChi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => 'required|string|min:2|max:150',
        ]);

        $text   = trim($validated['q']);
        $normQ  = $this->normalizeSearchText($text);
        $dbRows = $this->searchDatabasePois($text, $normQ);

        $cacheKey = 'live_map_suggest_v2_' . sha1(mb_strtolower($text));
        $rawMapItems = Cache::remember($cacheKey, now()->addMinutes(15), function () use ($text) {
            return $this->fetchExternalMapSuggestions($text);
        });

        // Khử trùng nếu điểm trên map nằm trong bán kính ~80m và trùng tên với DB
        $mapItems = [];
        foreach ($rawMapItems as $mItem) {
            $mNormName = $this->normalizeSearchText((string) ($mItem['ten_dia_diem'] ?? ''));
            $isDupDb   = false;
            foreach ($dbRows as $dbItem) {
                $distM     = $this->haversineMeters($mItem['lat'], $mItem['lon'], $dbItem['lat'], $dbItem['lon']);
                $dNormName = $this->normalizeSearchText((string) ($dbItem['ten_dia_diem'] ?? ''));
                if ($distM <= 80.0 && $mNormName !== '' && $dNormName !== '' && (str_contains($dNormName, $mNormName) || str_contains($mNormName, $dNormName))) {
                    $isDupDb = true;
                    break;
                }
            }
            if (!$isDupDb) {
                $mapItems[] = $mItem;
            }
        }

        return response()->json([
            'status'    => 1,
            'success'   => true,
            'db_items'  => $dbRows,
            'map_items' => $mapItems,
            'data'      => array_merge($dbRows, $mapItems),
        ]);
    }

    private function searchDatabasePois(string $text, string $normQ): array
    {
        try {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $text) . '%';

            $baseQuery = fn() => DB::table('dia_diems as d')
                ->leftJoin('danh_muc_dia_diems as dm', 'd.ma_danh_muc', '=', 'dm.ma_danh_muc')
                ->where('d.trang_thai_duyet', 'da_duyet')
                ->whereNull('d.deleted_at')
                ->whereNotNull('d.vi_do')
                ->whereNotNull('d.kinh_do')
                ->select(
                    'd.ma_dia_diem',
                    'd.ten_dia_diem',
                    'd.dia_chi',
                    'd.vi_do',
                    'd.kinh_do',
                    'd.ma_danh_muc',
                    'dm.ten_danh_muc',
                    'd.gia_tham_khao',
                    'd.gio_mo_cua',
                    'd.gio_dong_cua',
                    'd.thoi_luong_tham_quan',
                    'd.hinh_anh',
                    'd.mo_ta',
                    'd.tags'
                );

            $rows = $baseQuery()
                ->where(function ($q) use ($like) {
                    $q->where('d.ten_dia_diem', 'like', $like)
                        ->orWhere('d.dia_chi', 'like', $like)
                        ->orWhere('d.ma_dia_diem', 'like', $like)
                        ->orWhere('dm.ten_danh_muc', 'like', $like);
                })
                ->limit(8)
                ->get();

            $matched = collect($rows)->keyBy('ma_dia_diem');

            // Fallback tìm kiếm không dấu tiếng Việt nếu SQL LIKE trả về < 5 kết quả
            if ($matched->count() < 5 && mb_strlen($normQ) >= 2) {
                $allApproved = $baseQuery()->get();
                foreach ($allApproved as $row) {
                    if ($matched->has($row->ma_dia_diem)) {
                        continue;
                    }
                    $haystack = $this->normalizeSearchText(
                        $row->ma_dia_diem . ' ' . $row->ten_dia_diem . ' ' . $row->dia_chi . ' ' . ($row->ten_danh_muc ?? '') . ' ' . ($row->tags ?? '')
                    );
                    if (str_contains($haystack, $normQ)) {
                        $matched->put($row->ma_dia_diem, $row);
                        if ($matched->count() >= 8) {
                            break;
                        }
                    }
                }
            }

            return $matched->take(8)->map(function ($row) {
                $ten    = (string) $row->ten_dia_diem;
                $diaChi = (string) ($row->dia_chi ?? 'Đà Nẵng');
                return [
                    'source'               => 'database',
                    'ma_dia_diem'          => (string) $row->ma_dia_diem,
                    'ten_dia_diem'         => $ten,
                    'dia_chi'              => $diaChi,
                    'label'                => "{$ten} — {$diaChi}",
                    'lat'                  => (float) $row->vi_do,
                    'lon'                  => (float) $row->kinh_do,
                    'vi_do'                => (float) $row->vi_do,
                    'kinh_do'              => (float) $row->kinh_do,
                    'ma_danh_muc'          => (string) ($row->ma_danh_muc ?? 'DM01'),
                    'ten_danh_muc'         => (string) ($row->ten_danh_muc ?? 'Tham quan'),
                    'gia_tham_khao'        => (float) ($row->gia_tham_khao ?? 0),
                    'gio_mo_cua'           => (string) ($row->gio_mo_cua ?? '07:00:00'),
                    'gio_dong_cua'         => (string) ($row->gio_dong_cua ?? '22:00:00'),
                    'thoi_luong_tham_quan' => (int) ($row->thoi_luong_tham_quan ?? 60),
                    'hinh_anh'             => (string) ($row->hinh_anh ?? ''),
                    'mo_ta'                => (string) ($row->mo_ta ?? ''),
                ];
            })->values()->all();
        } catch (Throwable $e) {
            return [];
        }
    }

    private function fetchExternalMapSuggestions(string $text): array
    {
        $items = [];
        $key   = config('services.geoapify.key');

        if ($key) {
            try {
                $response = Http::acceptJson()
                    ->timeout(4)
                    ->get('https://api.geoapify.com/v1/geocode/autocomplete', [
                        'text'   => $text,
                        'format' => 'json',
                        'limit'  => 6,
                        'lang'   => 'vi',
                        'filter' => 'countrycode:vn',
                        'bias'   => 'proximity:108.2022,16.0544',
                        'apiKey' => $key,
                    ]);
                if ($response->successful()) {
                    foreach ((array) $response->json('results', []) as $item) {
                        if (!isset($item['lat'], $item['lon']) || !is_numeric($item['lat']) || !is_numeric($item['lon'])) {
                            continue;
                        }
                        $shortName = trim((string) ($item['name'] ?? $item['street'] ?? $item['address_line1'] ?? $item['formatted'] ?? $text));
                        $fullAddr  = trim((string) ($item['formatted'] ?? $shortName));
                        $items[]   = $this->formatMapSuggestion(
                            $shortName,
                            $fullAddr,
                            $fullAddr,
                            (float) $item['lat'],
                            (float) $item['lon'],
                            (string) ($item['result_type'] ?? 'place')
                        );
                    }
                }
            } catch (Throwable $e) {
                // Fallback sang Photon/Nominatim
            }
        }

        if (empty($items)) {
            try {
                $photon = Http::withHeaders(['User-Agent' => 'SmartTripDaNang/1.0'])
                    ->acceptJson()
                    ->timeout(4)
                    ->get('https://photon.komoot.io/api/', [
                        'q'     => $text,
                        'lat'   => 16.0544,
                        'lon'   => 108.2022,
                        'limit' => 8,
                    ]);
                if ($photon->successful()) {
                    foreach ((array) $photon->json('features', []) as $feat) {
                        $coords = $feat['geometry']['coordinates'] ?? [];
                        $props  = $feat['properties'] ?? [];
                        if (count($coords) < 2 || !is_numeric($coords[0]) || !is_numeric($coords[1])) {
                            continue;
                        }
                        $lon       = (float) $coords[0];
                        $lat       = (float) $coords[1];
                        $shortName = trim((string) ($props['name'] ?? $props['street'] ?? $text));
                        $addrParts = array_values(array_filter([
                            $props['housenumber'] ?? null,
                            $props['street'] ?? null,
                            $props['district'] ?? ($props['suburb'] ?? null),
                            $props['city'] ?? ($props['county'] ?? ($props['state'] ?? null)),
                            $props['country'] ?? null,
                        ]));
                        $fullAddr = !empty($addrParts) ? implode(', ', $addrParts) : $shortName;
                        $label    = ($shortName !== '' && !str_contains($fullAddr, $shortName))
                            ? "{$shortName} — {$fullAddr}"
                            : ($fullAddr ?: $shortName);
                        $items[] = $this->formatMapSuggestion(
                            $shortName ?: $text,
                            $fullAddr ?: $shortName,
                            $label,
                            $lat,
                            $lon,
                            (string) ($props['osm_value'] ?? $props['type'] ?? 'place')
                        );
                    }
                }
            } catch (Throwable $e) {
                // Tiếp tục fallback Nominatim nếu cần
            }

            if (count($items) < 3) {
                try {
                    $nom = Http::withHeaders(['User-Agent' => 'SmartTripDaNang/1.0'])
                        ->acceptJson()
                        ->timeout(4)
                        ->get('https://nominatim.openstreetmap.org/search', [
                            'format'         => 'jsonv2',
                            'countrycodes'   => 'vn',
                            'addressdetails' => 1,
                            'limit'          => 6,
                            'q'              => $text,
                        ]);
                    if ($nom->successful()) {
                        foreach ((array) $nom->json() as $row) {
                            if (!isset($row['lat'], $row['lon']) || !is_numeric($row['lat']) || !is_numeric($row['lon'])) {
                                continue;
                            }
                            $lat       = (float) $row['lat'];
                            $lon       = (float) $row['lon'];
                            $fullAddr  = trim((string) ($row['display_name'] ?? $text));
                            $shortName = trim((string) ($row['name'] ?? explode(',', $fullAddr)[0] ?? $text));
                            $label     = ($shortName !== '' && !str_contains($fullAddr, $shortName))
                                ? "{$shortName} — {$fullAddr}"
                                : $fullAddr;

                            $dup = false;
                            foreach ($items as $existing) {
                                if ($this->haversineMeters($lat, $lon, $existing['lat'], $existing['lon']) <= 60.0) {
                                    $dup = true;
                                    break;
                                }
                            }
                            if (!$dup) {
                                $items[] = $this->formatMapSuggestion(
                                    $shortName ?: $text,
                                    $fullAddr ?: $shortName,
                                    $label,
                                    $lat,
                                    $lon,
                                    (string) ($row['type'] ?? 'place')
                                );
                            }
                        }
                    }
                } catch (Throwable $e) {
                    // Graceful empty fallback
                }
            }
        }

        return array_slice($items, 0, 8);
    }

    private function formatMapSuggestion(
        string $shortName,
        string $fullAddress,
        string $formattedLabel,
        float $lat,
        float $lon,
        string $resultType
    ): array {
        return [
            'source'       => 'map_api',
            'ma_dia_diem'  => 'EXT_' . substr(md5($lat . ',' . $lon . ',' . $shortName), 0, 8),
            'ten_dia_diem' => $shortName,
            'dia_chi'      => $fullAddress,
            'label'        => $formattedLabel,
            'lat'          => $lat,
            'lon'          => $lon,
            'vi_do'        => $lat,
            'kinh_do'      => $lon,
            'ma_danh_muc'  => 'DM01',
            'ten_danh_muc' => 'Gợi ý bản đồ trực tiếp',
            'gia_tham_khao' => 0,
            'result_type'  => $resultType,
        ];
    }

    private function normalizeSearchText(string $text): string
    {
        $replaced = str_replace(['đ', 'Đ'], ['d', 'D'], trim($text));
        return mb_strtolower(Str::ascii($replaced));
    }

    private function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a    = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);
        return 6371000.0 * 2.0 * atan2(sqrt($a), sqrt(max(0.0, 1.0 - $a)));
    }
}
