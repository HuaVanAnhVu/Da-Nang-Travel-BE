<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class ThoiTietController extends Controller
{
    private const CACHE_KEY_16D = 'thoi_tiet_da_nang_v2_16d';
    private const FORECAST_DAYS = 16;

    /**
     * Lấy dữ liệu thời tiết Đà Nẵng (Open-Meteo 16 ngày + fallback an toàn).
     */
    public function fetchForecastPayload(bool $useCache = true): array
    {
        try {
            $fetcher = function (): array {
                $response = Http::withoutVerifying()
                    ->timeout(8)
                    ->retry(2, 200)
                    ->get(
                        'https://api.open-meteo.com/v1/forecast',
                        [
                            'latitude'      => 16.0544,
                            'longitude'     => 108.2022,
                            'current'       => implode(',', [
                                'temperature_2m',
                                'relative_humidity_2m',
                                'apparent_temperature',
                                'precipitation',
                                'weather_code',
                                'wind_speed_10m',
                            ]),
                            'daily'         => implode(',', [
                                'weather_code',
                                'temperature_2m_max',
                                'temperature_2m_min',
                                'precipitation_probability_max',
                                'precipitation_sum',
                                'wind_speed_10m_max',
                                'uv_index_max',
                            ]),
                            'timezone'      => 'Asia/Ho_Chi_Minh',
                            'forecast_days' => self::FORECAST_DAYS,
                        ]
                    );

                $response->throw();
                $json = $response->json();

                if (!is_array($json) || empty($json['daily']['time']) || !is_array($json['daily']['time'])) {
                    throw new RuntimeException('Open-Meteo response missing daily.time');
                }

                return $json;
            };

            $data = $useCache
                ? Cache::remember(self::CACHE_KEY_16D, now()->addMinutes(20), $fetcher)
                : $fetcher();

            return [
                'success'          => true,
                'is_real_forecast' => true,
                'message'          => 'Lấy dữ liệu thời tiết thành công.',
                'data'             => [
                    'current'  => $data['current'] ?? [],
                    'daily'    => $data['daily'] ?? [],
                    'timezone' => $data['timezone'] ?? 'Asia/Ho_Chi_Minh',
                ],
            ];
        } catch (Throwable $e) {
            report($e);

            return [
                'success'          => true,
                'is_real_forecast' => false,
                'message'          => 'Lấy dữ liệu thời tiết dự phòng.',
                'data'             => $this->buildFallbackPayload(),
            ];
        }
    }

    public function getData(): JsonResponse
    {
        return response()->json($this->fetchForecastPayload());
    }

    /**
     * Lấy bản đồ dự báo từng ngày cho khoảng [startDate..endDate].
     * Chỉ những ngày thực sự nằm trong Open-Meteo `daily.time` (và API thành công) mới có `co_du_bao = true`.
     */
    public function layDuBaoTheoKhoangNgay(string $startDate, string $endDate): array
    {
        try {
            $start = Carbon::parse($startDate, 'Asia/Ho_Chi_Minh')->startOfDay();
            $end   = Carbon::parse($endDate, 'Asia/Ho_Chi_Minh')->startOfDay();
        } catch (Throwable $e) {
            $start = Carbon::now('Asia/Ho_Chi_Minh')->startOfDay();
            $end   = $start->copy();
        }

        if ($end->lt($start)) {
            [$start, $end] = [$end, $start];
        }

        // Giới hạn an toàn tối đa 31 ngày khi truy vấn trực tiếp
        if ($start->diffInDays($end) > 30) {
            $end = $start->copy()->addDays(30);
        }

        $payload        = $this->fetchForecastPayload();
        $isRealForecast = (bool) ($payload['is_real_forecast'] ?? false);
        $daily          = $payload['data']['daily'] ?? [];

        $realByDate = [];
        if ($isRealForecast && !empty($daily['time']) && is_array($daily['time'])) {
            foreach ($daily['time'] as $idx => $dateStr) {
                $realByDate[(string) $dateStr] = [
                    'weather_code'                  => (int) ($daily['weather_code'][$idx] ?? 1),
                    'temperature_2m_max'            => isset($daily['temperature_2m_max'][$idx]) ? (float) $daily['temperature_2m_max'][$idx] : null,
                    'temperature_2m_min'            => isset($daily['temperature_2m_min'][$idx]) ? (float) $daily['temperature_2m_min'][$idx] : null,
                    'precipitation_probability_max' => isset($daily['precipitation_probability_max'][$idx]) ? (int) $daily['precipitation_probability_max'][$idx] : 0,
                    'precipitation_sum'             => isset($daily['precipitation_sum'][$idx]) ? (float) $daily['precipitation_sum'][$idx] : 0.0,
                    'wind_speed_10m_max'            => isset($daily['wind_speed_10m_max'][$idx]) ? (float) $daily['wind_speed_10m_max'][$idx] : 0.0,
                    'uv_index_max'                  => isset($daily['uv_index_max'][$idx]) ? (float) $daily['uv_index_max'][$idx] : 0.0,
                ];
            }
        }

        $result = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $dStr = $cursor->format('Y-m-d');
            if ($isRealForecast && isset($realByDate[$dStr])) {
                $metrics = $realByDate[$dStr];
                $classified = $this->phanLoaiThoiTietNgay($metrics);

                $result[$dStr] = [
                    'ngay'                          => $dStr,
                    'co_du_bao'                     => true,
                    'nguon'                         => 'Open-Meteo API v1',
                    'weather_code'                  => $metrics['weather_code'],
                    'temperature_2m_max'            => $metrics['temperature_2m_max'],
                    'temperature_2m_min'            => $metrics['temperature_2m_min'],
                    'precipitation_probability_max' => $metrics['precipitation_probability_max'],
                    'precipitation_sum'             => $metrics['precipitation_sum'],
                    'wind_speed_10m_max'            => $metrics['wind_speed_10m_max'],
                    'uv_index_max'                  => $metrics['uv_index_max'],
                    'loai_thoi_tiet'                => $classified['loai_thoi_tiet'],
                    'trang_thai'                    => $classified['trang_thai'],
                    'emoji'                         => $classified['emoji'],
                ];
            } else {
                $result[$dStr] = [
                    'ngay'                          => $dStr,
                    'co_du_bao'                     => false,
                    'nguon'                         => $isRealForecast ? 'Ngoài tầm dự báo 16 ngày' : 'API dự báo không khả dụng',
                    'weather_code'                  => null,
                    'temperature_2m_max'            => null,
                    'temperature_2m_min'            => null,
                    'precipitation_probability_max' => null,
                    'precipitation_sum'             => null,
                    'wind_speed_10m_max'            => null,
                    'uv_index_max'                  => null,
                    'loai_thoi_tiet'                => 'khong_co_du_bao',
                    'trang_thai'                    => 'Chưa có dữ liệu dự báo thời tiết',
                    'emoji'                         => '📅',
                ];
            }
            $cursor->addDay();
        }

        return $result;
    }

    private function phanLoaiThoiTietNgay(array $metrics): array
    {
        $code      = (int) ($metrics['weather_code'] ?? 1);
        $rainProb  = (int) ($metrics['precipitation_probability_max'] ?? 0);
        $precipSum = (float) ($metrics['precipitation_sum'] ?? 0.0);
        $tempMax   = (float) ($metrics['temperature_2m_max'] ?? 29.0);

        if ($code >= 51 || $rainProb >= 45 || $precipSum >= 2.0) {
            return [
                'loai_thoi_tiet' => 'mua',
                'trang_thai'     => $code >= 95 ? 'Mưa dông vùng biển' : 'Có mưa rào',
                'emoji'          => $code >= 95 ? '⛈️' : '🌧️',
            ];
        }

        if ($tempMax >= 34.0) {
            return [
                'loai_thoi_tiet' => 'nang_gat',
                'trang_thai'     => 'Nắng gắt oi bức',
                'emoji'          => '🔥',
            ];
        }

        if ($code === 3 || in_array($code, [45, 48], true)) {
            return [
                'loai_thoi_tiet' => 'may',
                'trang_thai'     => $code === 3 ? 'Nhiều mây, râm mát' : 'Sương mù nhẹ',
                'emoji'          => $code === 3 ? '☁️' : '🌫️',
            ];
        }

        return [
            'loai_thoi_tiet' => 'nang',
            'trang_thai'     => $code === 0 ? 'Trời quang, nắng đẹp' : 'Ít mây, nắng dịu',
            'emoji'          => $code === 0 ? '☀️' : '🌤️',
        ];
    }

    private function buildFallbackPayload(): array
    {
        $dates        = [];
        $maxTemps     = [];
        $minTemps     = [];
        $codes        = [];
        $rainProbs    = [];
        $precipSums   = [];
        $windSpeeds   = [];
        $uvIndices    = [];

        $baseMax   = [29, 30, 29, 28, 29, 30, 29];
        $baseMin   = [24, 25, 24, 23, 24, 25, 24];
        $baseCodes = [1, 2, 1, 3, 2, 1, 2];
        $baseRain  = [10, 15, 20, 35, 15, 10, 15];

        for ($i = 0; $i < self::FORECAST_DAYS; $i++) {
            $dates[]      = Carbon::now('Asia/Ho_Chi_Minh')->addDays($i)->format('Y-m-d');
            $maxTemps[]   = $baseMax[$i % 7];
            $minTemps[]   = $baseMin[$i % 7];
            $codes[]      = $baseCodes[$i % 7];
            $rainProbs[]  = $baseRain[$i % 7];
            $precipSums[] = 0.0;
            $windSpeeds[] = 12.0;
            $uvIndices[]  = 6.0;
        }

        return [
            'current'  => [
                'temperature_2m'       => 28,
                'relative_humidity_2m' => 78,
                'apparent_temperature' => 31,
                'precipitation'        => 0,
                'weather_code'         => 1,
                'wind_speed_10m'       => 12,
            ],
            'daily'    => [
                'time'                          => $dates,
                'weather_code'                  => $codes,
                'temperature_2m_max'            => $maxTemps,
                'temperature_2m_min'            => $minTemps,
                'precipitation_probability_max' => $rainProbs,
                'precipitation_sum'             => $precipSums,
                'wind_speed_10m_max'            => $windSpeeds,
                'uv_index_max'                  => $uvIndices,
            ],
            'timezone' => 'Asia/Ho_Chi_Minh',
        ];
    }

    /**
     * Proxy Valhalla/OSRM route để tránh CORS, giới hạn 10 điểm của Valhalla và rate-limit từ FE trực tiếp.
     * GET /api/thoi-tiet/valhalla-route?coords=lng1,lat1;lng2,lat2;...&costing=auto
     */
    public function getValhallaRoute(Request $request): JsonResponse
    {
        $coords = $request->query('coords', '');
        $costing = $request->query('costing', 'auto');
        $allowedCostings = ['auto', 'motorcycle', 'bicycle', 'pedestrian', 'bus'];
        if (!in_array($costing, $allowedCostings, true)) {
            $costing = 'auto';
        }

        if (empty($coords)) {
            return response()->json(['status' => 0, 'success' => false, 'message' => 'Thiếu tham số coords.']);
        }

        // Validate format: chỉ cho phép số, dấu phẩy, dấu chấm, dấu chấm phẩy, dấu trừ
        if (!preg_match('/^[-0-9.,;]+$/', $coords)) {
            return response()->json(['status' => 0, 'success' => false, 'message' => 'Tham số coords không hợp lệ.']);
        }

        $locations = [];
        foreach (explode(';', $coords) as $pair) {
            $parts = explode(',', trim($pair));
            if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1])) {
                $lon = (float) $parts[0];
                $lat = (float) $parts[1];
                $prev = !empty($locations) ? $locations[count($locations) - 1] : null;
                if ($prev && abs($prev['lon'] - $lon) < 1e-5 && abs($prev['lat'] - $lat) < 1e-5) {
                    continue;
                }
                $locations[] = [
                    'lon' => $lon,
                    'lat' => $lat,
                ];
            }
        }

        if (count($locations) < 2) {
            return response()->json(['status' => 0, 'success' => false, 'message' => 'Cần tối thiểu 2 tọa độ hợp lệ.']);
        }

        $normCoordsStr = implode(';', array_map(fn($l) => round($l['lon'], 5) . ',' . round($l['lat'], 5), $locations));
        $cacheKey = 'valhalla_route_v2_' . md5($costing . '|' . $normCoordsStr);
        $data = null;

        try {
            $data = Cache::get($cacheKey);
        } catch (Throwable $e) {
            // Bỏ qua lỗi cache nếu store chưa sẵn sàng
        }

        if ($data && !empty($data['coordinates'])) {
            return response()->json([
                'success'     => true,
                'is_fallback' => !empty($data['is_fallback']),
                'source'      => $data['source'] ?? 'valhalla',
                'data'        => [
                    'coordinates' => $data['coordinates'],
                    'distance'    => $data['distance'] ?? 0,
                    'duration'    => $data['duration'] ?? 0,
                ],
            ]);
        }

        // Valhalla public API giới hạn tối đa 10 điểm/lần -> tách chunk <= 10 (gối 1 điểm liên tiếp)
        $allCoords    = [];
        $totalDistM   = 0.0;
        $totalDurSec  = 0.0;
        $usedFallback = false;
        $usedOsrm     = false;

        $maxPerChunk = 10;
        $totalLocs   = count($locations);

        $appendSegment = static function (array &$dest, array $segCoords): void {
            foreach ($segCoords as $idx => $pt) {
                if ($idx === 0 && !empty($dest)) {
                    $last = $dest[count($dest) - 1];
                    if (abs($last[0] - $pt[0]) < 1e-6 && abs($last[1] - $pt[1]) < 1e-6) {
                        continue;
                    }
                }
                $dest[] = $pt;
            }
        };

        for ($i = 0; $i < $totalLocs - 1; $i += ($maxPerChunk - 1)) {
            $slice = array_slice($locations, $i, $maxPerChunk);
            if (count($slice) < 2) {
                break;
            }

            $seg = $this->goiValhallaHoacOsrmChunk($slice, $costing);
            if ($seg !== null) {
                $appendSegment($allCoords, $seg['coordinates']);
                $totalDistM  += $seg['distance'];
                $totalDurSec += $seg['duration'];
                if ($seg['source'] === 'osrm') {
                    $usedOsrm = true;
                }
                continue;
            }

            // Nếu chunk chứa điểm ngoài đường bộ (vd đảo Cù Lao Chàm), tách theo từng cặp cạnh để giữ đường bộ cho các cạnh hợp lệ
            if (count($slice) > 2) {
                for ($k = 0; $k < count($slice) - 1; $k++) {
                    $pairSlice = [$slice[$k], $slice[$k + 1]];
                    $pairSeg   = $this->goiValhallaHoacOsrmChunk($pairSlice, $costing);
                    if ($pairSeg !== null) {
                        $appendSegment($allCoords, $pairSeg['coordinates']);
                        $totalDistM  += $pairSeg['distance'];
                        $totalDurSec += $pairSeg['duration'];
                        if ($pairSeg['source'] === 'osrm') {
                            $usedOsrm = true;
                        }
                    } else {
                        $usedFallback = true;
                        $pairStr      = "{$pairSlice[0]['lon']},{$pairSlice[0]['lat']};{$pairSlice[1]['lon']},{$pairSlice[1]['lat']}";
                        $fbPts        = $this->taoLoTrinhQuaCauDaNang($pairStr);
                        $appendSegment($allCoords, $fbPts);
                    }
                }
            } else {
                $usedFallback = true;
                $pairStr      = "{$slice[0]['lon']},{$slice[0]['lat']};{$slice[1]['lon']},{$slice[1]['lat']}";
                $fbPts        = $this->taoLoTrinhQuaCauDaNang($pairStr);
                $appendSegment($allCoords, $fbPts);
            }
        }

        if (!empty($allCoords)) {
            $sourceName = $usedFallback
                ? 'partial_fallback'
                : ($usedOsrm ? 'osrm' : 'valhalla');

            $resultPayload = [
                'coordinates' => $allCoords,
                'distance'    => round($totalDistM, 1),
                'duration'    => round($totalDurSec, 1),
                'is_fallback' => $usedFallback,
                'source'      => $sourceName,
            ];

            if (!$usedFallback) {
                try {
                    Cache::put($cacheKey, $resultPayload, now()->addHours(12));
                } catch (Throwable $e) {
                    // Không làm gián đoạn kết quả định tuyến nếu ghi cache lỗi
                }
            }

            return response()->json([
                'success'     => true,
                'is_fallback' => $usedFallback,
                'source'      => $sourceName,
                'data'        => [
                    'coordinates' => $resultPayload['coordinates'],
                    'distance'    => $resultPayload['distance'],
                    'duration'    => $resultPayload['duration'],
                ],
            ]);
        }

        // Fallback nội bộ Đà Nẵng nếu mất hoàn toàn kết nối mạng ngoài
        $fallbackCoords = $this->taoLoTrinhQuaCauDaNang($coords);

        return response()->json([
            'success'     => true,
            'is_fallback' => true,
            'source'      => 'bridge_fallback',
            'message'     => 'Lấy lộ trình định tuyến dự phòng qua cầu sông Hàn.',
            'data'        => [
                'coordinates' => $fallbackCoords,
                'distance'    => 12500,
                'duration'    => 1200,
            ],
        ]);
    }

    /**
     * Gọi Valhalla (<= 10 điểm) và fallback sang OSRM nếu Valhalla lỗi / vượt hạn mức.
     */
    private function goiValhallaHoacOsrmChunk(array $locations, string $costing): ?array
    {
        // 1. Thử Valhalla
        try {
            $response = Http::withoutVerifying()
                ->timeout(12)
                ->withHeaders([
                    'User-Agent' => 'DaNangSmartTripPlanner/1.0',
                    'Accept'     => 'application/json',
                ])
                ->post('https://valhalla1.openstreetmap.de/route', [
                    'locations' => $locations,
                    'costing'   => $costing,
                    'units'     => 'kilometers',
                ]);

            if ($response->successful()) {
                $json = $response->json();
                $legs = $json['trip']['legs'] ?? [];
                $allCoords = [];

                foreach ($legs as $leg) {
                    if (!empty($leg['shape'])) {
                        $decoded = $this->giaiMaPolyline6($leg['shape']);
                        foreach ($decoded as $idx => $pt) {
                            if ($idx === 0 && !empty($allCoords)) {
                                $last = $allCoords[count($allCoords) - 1];
                                if (abs($last[0] - $pt[0]) < 1e-6 && abs($last[1] - $pt[1]) < 1e-6) {
                                    continue;
                                }
                            }
                            $allCoords[] = $pt;
                        }
                    }
                }

                if (count($allCoords) >= 2) {
                    $summary = $json['trip']['summary'] ?? [];
                    return [
                        'source'      => 'valhalla',
                        'coordinates' => $allCoords,
                        'distance'    => round((float) ($summary['length'] ?? 0) * 1000, 1),
                        'duration'    => round((float) ($summary['time'] ?? 0), 1),
                    ];
                }
            }
        } catch (Throwable $e) {
            // Chuyển sang OSRM bên dưới
        }

        // 2. Fallback sang OSRM Public API
        try {
            $osrmProfile = match ($costing) {
                'pedestrian' => 'foot',
                'bicycle'    => 'bike',
                default      => 'driving',
            };
            $osrmCoords = implode(';', array_map(fn($l) => $l['lon'] . ',' . $l['lat'], $locations));
            $osrmUrl = "https://router.project-osrm.org/route/v1/{$osrmProfile}/{$osrmCoords}?overview=full&geometries=geojson";

            $osrmResp = Http::withoutVerifying()
                ->timeout(12)
                ->withHeaders(['User-Agent' => 'DaNangSmartTripPlanner/1.0'])
                ->get($osrmUrl);

            if ($osrmResp->successful()) {
                $osrmJson = $osrmResp->json();
                $route = $osrmJson['routes'][0] ?? null;
                $coords = $route['geometry']['coordinates'] ?? [];
                if (is_array($coords) && count($coords) >= 2) {
                    return [
                        'source'      => 'osrm',
                        'coordinates' => $coords,
                        'distance'    => round((float) ($route['distance'] ?? 0), 1),
                        'duration'    => round((float) ($route['duration'] ?? 0), 1),
                    ];
                }
            }
        } catch (Throwable $e) {
            // Bỏ qua để xử lý ở tầng trên
        }

        return null;
    }

    /**
     * Giải mã chuỗi Polyline6 (precision 1e6) của Valhalla thành mảng [lng, lat] cho GeoJSON/MapLibre
     */
    private function giaiMaPolyline6(string $encoded): array
    {
        $len = strlen($encoded);
        $index = 0;
        $lat = 0;
        $lng = 0;
        $points = [];

        while ($index < $len) {
            $result = 0;
            $shift = 0;
            do {
                $b = ord($encoded[$index++]) - 63;
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            } while ($b >= 0x20 && $index < $len);
            $dlat = ($result & 1) ? ~($result >> 1) : ($result >> 1);
            $lat += $dlat;

            $result = 0;
            $shift = 0;
            do {
                $b = ord($encoded[$index++]) - 63;
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            } while ($b >= 0x20 && $index < $len);
            $dlng = ($result & 1) ? ~($result >> 1) : ($result >> 1);
            $lng += $dlng;

            $points[] = [round($lng / 1000000.0, 6), round($lat / 1000000.0, 6)];
        }

        return $points;
    }

    /**
     * Tạo tọa độ định tuyến an toàn qua hệ thống cầu sông Hàn Đà Nẵng khi Valhalla bận
     */
    private function taoLoTrinhQuaCauDaNang(string $coordStr): array
    {
        $pairs = explode(';', $coordStr);
        $points = [];
        foreach ($pairs as $p) {
            $parts = explode(',', trim($p));
            if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1])) {
                $points[] = [(float)$parts[0], (float)$parts[1]]; // [lng, lat]
            }
        }

        if (count($points) < 2) {
            return $points;
        }

        // Tọa độ cầu: [Đầu Đông, Thân Cầu, Đầu Tây] (định dạng [lng, lat])
        $cauRong = [
            'dong' => [108.2335, 16.0611],
            'than' => [108.2280, 16.0611],
            'tay'  => [108.2238, 16.0611],
            'lat'  => 16.0611,
        ];
        $cauTranThiLy = [
            'dong' => [108.2340, 16.0505],
            'than' => [108.2285, 16.0505],
            'tay'  => [108.2225, 16.0505],
            'lat'  => 16.0505,
        ];
        $cauSongHan = [
            'dong' => [108.2305, 16.0725],
            'than' => [108.2260, 16.0725],
            'tay'  => [108.2228, 16.0725],
            'lat'  => 16.0725,
        ];

        $result = [];
        for ($i = 0; $i < count($points); $i++) {
            $cur = $points[$i];
            $result[] = $cur;

            if ($i < count($points) - 1) {
                $next = $points[$i + 1];
                $curLng = $cur[0];
                $nextLng = $next[0];

                // Bờ Tây: lng < 108.225 (Hải Châu), Bờ Đông: lng > 108.230 (Sơn Trà / Ngũ Hành Sơn)
                $curWest = ($curLng < 108.226);
                $nextWest = ($nextLng < 108.226);

                if ($curWest !== $nextWest) {
                    $midLat = ($cur[1] + $next[1]) / 2;
                    // Chọn cây cầu tối ưu theo vĩ độ
                    $bridges = [$cauSongHan, $cauRong, $cauTranThiLy];
                    usort($bridges, fn($a, $b) => abs($midLat - $a['lat']) <=> abs($midLat - $b['lat']));
                    $bestBridge = $bridges[0];

                    if ($curWest) {
                        // Tây sang Đông
                        $result[] = $bestBridge['tay'];
                        $result[] = $bestBridge['than'];
                        $result[] = $bestBridge['dong'];
                    } else {
                        // Đông sang Tây
                        $result[] = $bestBridge['dong'];
                        $result[] = $bestBridge['than'];
                        $result[] = $bestBridge['tay'];
                    }
                }
            }
        }

        return $result;
    }
}
