<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class TimKiemDiaDiemController extends Controller
{
    public function goiYDiaChi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => 'required|string|min:3|max:150',
        ]);

        $key = config('services.geoapify.key');

        if (!$key) {
            return response()->json([
                'status'  => 0,
                'success' => false,
                'message' => 'Chưa cấu hình Geoapify API Key.',
            ]);
        }

        $text = trim($validated['q']);

        try {
            $cacheKey = 'geoapify_address_'
                . sha1(mb_strtolower($text));

            $results = Cache::remember(
                $cacheKey,
                now()->addMinutes(10),
                function () use ($text, $key) {
                    $response = Http::acceptJson()
                        ->timeout(10)
                        ->get(
                            'https://api.geoapify.com/v1/geocode/autocomplete',
                            [
                                'text' => $text,
                                'format' => 'json',
                                'limit' => 6,
                                'lang' => 'vi',
                                'filter' => 'countrycode:vn',
                                'bias' => 'proximity:108.2022,16.0544',
                                'apiKey' => $key,
                            ]
                        );

                    if (!$response->successful()) {
                        throw new \RuntimeException(
                            'Geoapify request failed.'
                        );
                    }

                    return collect(
                        $response->json('results', [])
                    )
                        ->filter(
                            fn ($item) =>
                                isset($item['lat'], $item['lon'])
                                && is_numeric($item['lat'])
                                && is_numeric($item['lon'])
                        )
                        ->map(fn ($item) => [
                            'label' => $item['formatted'] ?? '',
                            'lat' => (float) $item['lat'],
                            'lon' => (float) $item['lon'],
                            'street' => $item['street'] ?? null,
                            'housenumber' =>
                                $item['housenumber'] ?? null,
                            'result_type' =>
                                $item['result_type'] ?? null,
                        ])
                        ->values()
                        ->all();
                }
            );

            return response()->json([
                'success' => true,
                'data' => $results,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status'  => 0,
                'success' => false,
                'message' => 'Không thể tìm địa chỉ lúc này.',
            ]);
        }
    }
}
