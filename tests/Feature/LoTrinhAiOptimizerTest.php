<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ChiTietLichTrinh;
use App\Models\LichTrinh;
use App\Models\NguoiDung;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LoTrinhAiOptimizerTest extends TestCase
{
    private const WEATHER_CACHE_KEY = 'thoi_tiet_da_nang_v2_16d';

    protected ?Admin $adminUser = null;

    protected ?NguoiDung $customerUser = null;

    /** @var array<int, string> */
    protected array $createdItineraryIds = [];

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kltnt_12',
            'database.connections.mysql.username' => 'root',
            'database.connections.mysql.password' => '',
        ]);
        DB::reconnect('mysql');
        DB::beginTransaction();

        $this->adminUser = Admin::where('ma_chuc_vu', 'CV01')
            ->where('tinh_trang', 1)
            ->first()
            ?: Admin::where('tinh_trang', 1)->first();

        $adminLinkedIds = Admin::whereNotNull('ma_nguoi_dung')->pluck('ma_nguoi_dung')->all();
        $this->customerUser = NguoiDung::whereNotIn('ma_nguoi_dung', $adminLinkedIds)
            ->where('trang_thai', 1)
            ->first()
            ?: NguoiDung::where('trang_thai', 1)->first();
    }

    protected function tearDown(): void
    {
        if (!empty($this->createdItineraryIds)) {
            ChiTietLichTrinh::whereIn('ma_lich_trinh', $this->createdItineraryIds)->delete();
            LichTrinh::withTrashed()->whereIn('ma_lich_trinh', $this->createdItineraryIds)->forceDelete();
            $this->createdItineraryIds = [];
        }

        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        parent::tearDown();
    }

    public function test_full_day_windows_across_all_paces_with_departure_midday_rest_and_night_return(): void
    {
        $start = Carbon::now('Asia/Ho_Chi_Minh')->addDays(35)->startOfDay();
        $end = $start->copy()->addDay();

        $paceWindows = [
            'thong_tha' => ['07:30', '21:30'],
            'vua_phai'  => ['07:30', '22:00'],
            'day_dac'   => ['07:00', '22:00'],
        ];

        $sawHotelMiddayRest = false;

        foreach ($paceWindows as $pace => [$expectedStart, $expectedEnd]) {
            $res = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', [
                'ngay_khoi_hanh' => $start->format('Y-m-d'),
                'ngay_ket_thuc'  => $end->format('Y-m-d'),
                'so_nguoi_lon'   => 2,
                'so_tre_em'      => 0,
                'ngan_sach'      => 10000000,
                'phuong_tien'    => 'xe_may',
                'nhip_do'        => $pace,
            ])->assertStatus(200);

            $payload = $res->json();
            $this->assertTrue($payload['status'] ?? false, "Pace {$pace} failed: " . ($payload['message'] ?? 'unknown'));
            $this->assertSame($pace, $payload['nhip_do']);

            $days = $payload['lich_trinh_chi_tiet'] ?? [];
            $this->assertCount(2, $days);

            foreach ($days as $day) {
                $this->assertSame($expectedStart, $day['gio_bat_dau_ngay']);
                $this->assertSame($expectedEnd, $day['gio_ket_thuc_ngay']);

                $stops = $day['stops'] ?? [];
                $this->assertGreaterThanOrEqual(4, count($stops), "Expected at least 4 stops on day {$day['ngay_thu_may']} ({$pace})");

                $firstStop = $stops[0];
                $lastStop = $stops[count($stops) - 1];

                $this->assertSame('khach_san_xuat_phat', $firstStop['loai_diem_dung']);
                $this->assertTrue((bool) $firstStop['la_diem_nghi_khach_san']);
                $this->assertSame($expectedStart, $firstStop['gio_bat_dau']);

                $middayBreaks = array_values(array_filter(
                    $stops,
                    fn (array $s): bool => in_array($s['loai_diem_dung'] ?? '', ['khach_san_nghi_trua', 'nghi_trua_tai_cho'], true)
                ));
                $this->assertNotEmpty($middayBreaks, "Missing midday rest/break on day {$day['ngay_thu_may']} ({$pace})");

                foreach ($middayBreaks as $brk) {
                    if ($brk['loai_diem_dung'] === 'khach_san_nghi_trua') {
                        $sawHotelMiddayRest = true;
                    }
                }

                $this->assertSame('khach_san_ve_dem', $lastStop['loai_diem_dung']);
                $this->assertTrue((bool) $lastStop['la_diem_nghi_khach_san']);
                $this->assertGreaterThanOrEqual($expectedEnd, $lastStop['gio_ket_thuc']);
                $this->assertLessThanOrEqual('22:15', $lastStop['gio_ket_thuc']);
            }
        }

        $this->assertTrue($sawHotelMiddayRest, 'Expected at least one city day with khach_san_nghi_trua.');

        // Verify mountain day produces on-site midday lunch/rest (nghi_trua_tai_cho)
        $mountainRes = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', [
            'ngay_khoi_hanh'   => $start->format('Y-m-d'),
            'ngay_ket_thuc'    => $end->format('Y-m-d'),
            'so_nguoi_lon'     => 2,
            'so_tre_em'        => 0,
            'ngan_sach'        => 10000000,
            'phuong_tien'      => 'xe_may',
            'nhip_do'          => 'day_dac',
            'selected_poi_ids' => ['POI01'],
        ])->assertStatus(200);

        $mountainPayload = $mountainRes->json();
        $this->assertTrue($mountainPayload['status'] ?? false);
        $onSiteBreaks = array_values(array_filter(
            $mountainPayload['ds_diem_dung'] ?? [],
            fn (array $s): bool => ($s['loai_diem_dung'] ?? '') === 'nghi_trua_tai_cho' && !empty($s['la_diem_nghi_tai_cho'])
        ));
        $this->assertNotEmpty($onSiteBreaks, 'Expected nghi_trua_tai_cho block when POI01 (Ba Na Hills) is selected.');
    }

    public function test_hotel_shortlist_and_switching_chosen_hotel_updates_itinerary_and_total_cost(): void
    {
        $start = Carbon::now('Asia/Ho_Chi_Minh')->addDays(40)->startOfDay();
        $end = $start->copy()->addDays(2); // 3 days, 2 nights

        $baseParams = [
            'ngay_khoi_hanh' => $start->format('Y-m-d'),
            'ngay_ket_thuc'  => $end->format('Y-m-d'),
            'so_nguoi_lon'   => 2,
            'so_tre_em'      => 0,
            'ngan_sach'      => 10000000,
            'phuong_tien'    => 'o_to',
            'nhip_do'        => 'vua_phai',
        ];

        $initialRes = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', $baseParams)->assertStatus(200);
        $initial = $initialRes->json();
        $this->assertTrue($initial['status'] ?? false);

        $shortlist = $initial['goi_y_khach_san'] ?? [];
        $this->assertGreaterThanOrEqual(3, count($shortlist));
        $this->assertLessThanOrEqual(5, count($shortlist));
        $this->assertNotEmpty($initial['khach_san_chon']['ma_dia_diem'] ?? null);

        $firstHotelId = (string) $initial['khach_san_chon']['ma_dia_diem'];
        $alternativeHotel = null;
        foreach ($shortlist as $cand) {
            if ((string) $cand['ma_dia_diem'] !== $firstHotelId) {
                $alternativeHotel = $cand;
                break;
            }
        }
        $this->assertNotNull($alternativeHotel, 'Shortlist must contain another hotel option to switch to.');

        $switchedRes = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', array_merge($baseParams, [
            'ma_khach_san_chon' => $alternativeHotel['ma_dia_diem'],
        ]))->assertStatus(200);

        $switched = $switchedRes->json();
        $this->assertTrue($switched['status'] ?? false);
        $this->assertSame($alternativeHotel['ma_dia_diem'], $switched['khach_san_chon']['ma_dia_diem']);
        $this->assertEqualsWithDelta(
            (float) $alternativeHotel['tong_chi_phi_luu_tru'],
            (float) $switched['chi_tiet_chi_phi']['chi_phi_luu_tru'],
            0.01
        );
        $this->assertEqualsWithDelta(
            (float) $alternativeHotel['gia_phong'],
            (float) $switched['chi_tiet_chi_phi']['don_gia_khach_san'],
            0.01
        );

        $hotelStops = array_values(array_filter(
            $switched['ds_diem_dung'] ?? [],
            fn (array $s): bool => !empty($s['la_diem_nghi_khach_san'])
        ));
        $this->assertNotEmpty($hotelStops);
        foreach ($hotelStops as $hs) {
            $this->assertSame($alternativeHotel['ma_dia_diem'], $hs['ma_dia_diem']);
            $this->assertSame($alternativeHotel['ten_khach_san'], $hs['ten_dia_diem']);
        }
    }

    public function test_strict_total_trip_budget_enforcement_and_contingency_reserve_cap(): void
    {
        $start = Carbon::now('Asia/Ho_Chi_Minh')->addDays(45)->startOfDay();

        $cases = [
            ['ngan_sach' => 3000000, 'so_nguoi_lon' => 2, 'so_tre_em' => 0, 'so_ngay' => 3, 'phuong_tien' => 'xe_may'],
            ['ngan_sach' => 5000000, 'so_nguoi_lon' => 3, 'so_tre_em' => 0, 'so_ngay' => 3, 'phuong_tien' => 'xe_may'],
            ['ngan_sach' => 10000000, 'so_nguoi_lon' => 4, 'so_tre_em' => 0, 'so_ngay' => 3, 'phuong_tien' => 'o_to'],
            ['ngan_sach' => 3000000, 'so_nguoi_lon' => 4, 'so_tre_em' => 0, 'so_ngay' => 2, 'phuong_tien' => 'xe_may'],
        ];

        foreach ($cases as $idx => $case) {
            $end = $start->copy()->addDays($case['so_ngay'] - 1);
            $res = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', [
                'ngay_khoi_hanh' => $start->format('Y-m-d'),
                'ngay_ket_thuc'  => $end->format('Y-m-d'),
                'so_nguoi_lon'   => $case['so_nguoi_lon'],
                'so_tre_em'      => $case['so_tre_em'],
                'ngan_sach'      => $case['ngan_sach'],
                'phuong_tien'    => $case['phuong_tien'],
                'nhip_do'        => 'vua_phai',
            ])->assertStatus(200);

            $data = $res->json();
            $this->assertTrue($data['status'] ?? false, "Budget case #{$idx} failed");
            $this->assertTrue($data['trong_ngan_sach'] ?? false, "Budget case #{$idx} exceeded budget: {$data['tong_chi_phi']} > {$case['ngan_sach']}");
            $this->assertLessThanOrEqual($case['ngan_sach'], (float) $data['tong_chi_phi']);
            $this->assertLessThanOrEqual($case['ngan_sach'], (float) $data['chi_tiet_chi_phi']['tong_chi_phi']);
            $this->assertGreaterThan(0, (int) $data['tien_du_phong_de_xuat']);
            $this->assertLessThanOrEqual(1000000, (int) $data['tien_du_phong_de_xuat']);
            $this->assertLessThanOrEqual(1000000, (int) $data['chi_tiet_chi_phi']['tien_du_phong_de_xuat']);
        }
    }

    public function test_weekend_dragon_bridge_rule_anchors_poi04_at_21_00(): void
    {
        // Weekend range: Friday -> Sunday (in future out-of-range so weather cache is not needed)
        $friday = Carbon::now('Asia/Ho_Chi_Minh')->addDays(25)->next(Carbon::FRIDAY)->startOfDay();
        $sunday = $friday->copy()->addDays(2);

        $weekendRes = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', [
            'ngay_khoi_hanh' => $friday->format('Y-m-d'),
            'ngay_ket_thuc'  => $sunday->format('Y-m-d'),
            'so_nguoi_lon'   => 2,
            'so_tre_em'      => 0,
            'ngan_sach'      => 8000000,
            'phuong_tien'    => 'xe_may',
            'nhip_do'        => 'vua_phai',
        ])->assertStatus(200);

        $weekend = $weekendRes->json();
        $this->assertTrue($weekend['status'] ?? false);
        $this->assertTrue($weekend['thong_ke_ga']['co_su_kien_cau_rong'] ?? false);

        $dragonStops = array_values(array_filter(
            $weekend['ds_diem_dung'] ?? [],
            fn (array $s): bool => ($s['ma_dia_diem'] ?? '') === 'POI04' && !empty($s['la_su_kien_cau_rong'])
        ));
        $this->assertNotEmpty($dragonStops, 'POI04 should be anchored with la_su_kien_cau_rong === true on weekend.');

        $dragonStop = $dragonStops[0];
        $this->assertLessThanOrEqual('21:00', $dragonStop['gio_bat_dau']);
        $this->assertGreaterThanOrEqual('21:00', $dragonStop['gio_ket_thuc']);
        $this->assertNotEmpty($dragonStop['badge_su_kien']);

        $dragonDay = null;
        foreach ($weekend['lich_trinh_chi_tiet'] as $d) {
            if (!empty($d['co_su_kien_cau_rong'])) {
                $dragonDay = $d;
                break;
            }
        }
        $this->assertNotNull($dragonDay);
        $this->assertTrue((bool) $dragonDay['la_cuoi_tuan']);

        // Weekday-only range: Monday -> Wednesday should NOT anchor Dragon Bridge fire event
        $monday = $friday->copy()->next(Carbon::MONDAY);
        $wednesday = $monday->copy()->addDays(2);

        $weekdayRes = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', [
            'ngay_khoi_hanh' => $monday->format('Y-m-d'),
            'ngay_ket_thuc'  => $wednesday->format('Y-m-d'),
            'so_nguoi_lon'   => 2,
            'so_tre_em'      => 0,
            'ngan_sach'      => 8000000,
            'phuong_tien'    => 'xe_may',
            'nhip_do'        => 'vua_phai',
        ])->assertStatus(200);

        $weekday = $weekdayRes->json();
        $this->assertTrue($weekday['status'] ?? false);
        $this->assertFalse($weekday['thong_ke_ga']['co_su_kien_cau_rong'] ?? true);

        $weekdayDragonEvents = array_filter(
            $weekday['ds_diem_dung'] ?? [],
            fn (array $s): bool => !empty($s['la_su_kien_cau_rong'])
        );
        $this->assertEmpty($weekdayDragonEvents);
    }

    public function test_dynamic_weather_weight_redistribution_out_of_range_vs_mocked_16_day_forecast(): void
    {
        // 1) Out-of-range future dates (beyond 16-day forecast horizon)
        $farStart = Carbon::now('Asia/Ho_Chi_Minh')->addDays(35)->startOfDay();
        $farEnd = $farStart->copy()->addDays(2);

        $farRes = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', [
            'ngay_khoi_hanh' => $farStart->format('Y-m-d'),
            'ngay_ket_thuc'  => $farEnd->format('Y-m-d'),
            'so_nguoi_lon'   => 2,
            'so_tre_em'      => 0,
            'ngan_sach'      => 6000000,
            'phuong_tien'    => 'xe_may',
            'nhip_do'        => 'vua_phai',
        ])->assertStatus(200);

        $farData = $farRes->json();
        $this->assertTrue($farData['status'] ?? false);

        $farWeather = $farData['phan_tich_thoi_tiet'];
        $this->assertSame(0, $farWeather['so_ngay_co_du_bao']);
        $this->assertFalse($farWeather['co_su_dung_thoi_tiet']);
        $this->assertEqualsWithDelta(0.0, (float) $farWeather['trong_so_hieu_dung']['thoi_tiet'], 0.001);
        $this->assertEqualsWithDelta(100.0, array_sum($farWeather['trong_so_hieu_dung']), 0.05);
        $this->assertGreaterThan(
            (float) $farWeather['trong_so_cau_hinh']['so_thich'],
            (float) $farWeather['trong_so_hieu_dung']['so_thich']
        );

        // 2) Mocked 16-day Open-Meteo forecast via Http::fake + clean cache lifecycle
        try {
            Cache::forget(self::WEATHER_CACHE_KEY);

            $today = Carbon::now('Asia/Ho_Chi_Minh')->startOfDay();
            $times = [];
            $codes = [];
            $tMax = [];
            $tMin = [];
            $rainProb = [];
            $precipSum = [];
            $windMax = [];
            $uvMax = [];

            for ($i = 0; $i < 16; $i++) {
                $times[] = $today->copy()->addDays($i)->format('Y-m-d');
                $codes[] = ($i === 2) ? 61 : 1; // Day 3 has light rain, others sunny/partly cloudy
                $tMax[] = ($i === 2) ? 27.5 : 30.5;
                $tMin[] = 23.0;
                $rainProb[] = ($i === 2) ? 75 : 10;
                $precipSum[] = ($i === 2) ? 8.5 : 0.0;
                $windMax[] = 14.0;
                $uvMax[] = 6.5;
            }

            Http::fake([
                'api.open-meteo.com/*' => Http::response([
                    'latitude'  => 16.0544,
                    'longitude' => 108.2022,
                    'timezone'  => 'Asia/Ho_Chi_Minh',
                    'current'   => [
                        'temperature_2m'       => 29.0,
                        'relative_humidity_2m' => 74,
                        'apparent_temperature' => 31.0,
                        'precipitation'        => 0.0,
                        'weather_code'         => 1,
                        'wind_speed_10m'       => 12.0,
                    ],
                    'daily' => [
                        'time'                          => $times,
                        'weather_code'                  => $codes,
                        'temperature_2m_max'            => $tMax,
                        'temperature_2m_min'            => $tMin,
                        'precipitation_probability_max' => $rainProb,
                        'precipitation_sum'             => $precipSum,
                        'wind_speed_10m_max'            => $windMax,
                        'uv_index_max'                  => $uvMax,
                    ],
                ], 200),
            ]);

            $nearStart = $today->copy()->addDay();
            $nearEnd = $today->copy()->addDays(3);

            $nearRes = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', [
                'ngay_khoi_hanh' => $nearStart->format('Y-m-d'),
                'ngay_ket_thuc'  => $nearEnd->format('Y-m-d'),
                'so_nguoi_lon'   => 2,
                'so_tre_em'      => 0,
                'ngan_sach'      => 6000000,
                'phuong_tien'    => 'xe_may',
                'nhip_do'        => 'vua_phai',
            ])->assertStatus(200);

            $nearData = $nearRes->json();
            $this->assertTrue($nearData['status'] ?? false);

            $nearWeather = $nearData['phan_tich_thoi_tiet'];
            $this->assertTrue($nearWeather['co_su_dung_thoi_tiet']);
            $this->assertSame(3, $nearWeather['so_ngay_co_du_bao']);
            $this->assertEqualsWithDelta(100.0, (float) $nearWeather['ty_le_phu_du_bao'], 0.1);
            $this->assertGreaterThan(0.0, (float) $nearWeather['trong_so_hieu_dung']['thoi_tiet']);
            $this->assertEqualsWithDelta(
                (float) $nearWeather['trong_so_cau_hinh']['thoi_tiet'],
                (float) $nearWeather['trong_so_hieu_dung']['thoi_tiet'],
                0.05
            );
            $this->assertEqualsWithDelta(100.0, array_sum($nearWeather['trong_so_hieu_dung']), 0.05);
        } finally {
            Cache::forget(self::WEATHER_CACHE_KEY);
        }
    }

    public function test_string_selected_poi_ids_are_included_in_ds_diem_dung(): void
    {
        $start = Carbon::now('Asia/Ho_Chi_Minh')->addDays(50)->startOfDay();
        $end = $start->copy()->addDays(2);

        $res = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', [
            'ngay_khoi_hanh'   => $start->format('Y-m-d'),
            'ngay_ket_thuc'    => $end->format('Y-m-d'),
            'so_nguoi_lon'     => 2,
            'so_tre_em'        => 0,
            'ngan_sach'        => 10000000,
            'phuong_tien'      => 'xe_may',
            'nhip_do'          => 'vua_phai',
            'selected_poi_ids' => ['POI01', 'POI05'],
        ])->assertStatus(200);

        $data = $res->json();
        $this->assertTrue($data['status'] ?? false);

        $stops = $data['ds_diem_dung'] ?? [];
        $poiIds = array_map(fn (array $s): string => (string) $s['ma_dia_diem'], $stops);

        $this->assertContains('POI01', $poiIds);
        $this->assertContains('POI05', $poiIds);
        $this->assertSame(2, $data['thong_ke_ga']['so_diem_bat_buoc']);
        $this->assertSame(2, $data['thong_ke_ga']['so_diem_bat_buoc_da_xep']);

        foreach (['POI01', 'POI05'] as $requiredId) {
            $matchingActivityStops = array_values(array_filter(
                $stops,
                fn (array $s): bool => $s['ma_dia_diem'] === $requiredId
                    && empty($s['la_diem_nghi_khach_san'])
                    && empty($s['la_diem_nghi_tai_cho'])
            ));
            $this->assertNotEmpty($matchingActivityStops, "Expected activity stop for {$requiredId}");
            foreach ($matchingActivityStops as $s) {
                $this->assertIsString($s['ma_dia_diem']);
                $this->assertTrue((bool) $s['duoc_chon_thu_cong']);
            }
        }
    }

    public function test_parity_across_admin_simulate_client_ai_goi_y_and_save_load_delete(): void
    {
        $this->assertNotNull($this->adminUser, 'Active CV01 admin user must exist in kltnt_12.');
        $this->assertNotNull($this->customerUser, 'Active customer user must exist in kltnt_12.');

        $friday = Carbon::now('Asia/Ho_Chi_Minh')->addDays(30)->next(Carbon::FRIDAY)->startOfDay();
        $sunday = $friday->copy()->addDays(2);

        $sharedInput = [
            'ngay_khoi_hanh'   => $friday->format('Y-m-d'),
            'ngay_ket_thuc'    => $sunday->format('Y-m-d'),
            'so_nguoi_lon'     => 2,
            'so_tre_em'        => 0,
            'ngan_sach'        => 8000000,
            'phuong_tien'      => 'xe_may',
            'nhip_do'          => 'vua_phai',
            'selected_poi_ids' => ['POI05'],
            'the_so_thich'     => ['Biển'],
        ];

        // 1. Admin /api/admin/thuat-toan-ai/simulate
        Sanctum::actingAs($this->adminUser);
        $adminRes = $this->postJson('/api/admin/thuat-toan-ai/simulate', $sharedInput)->assertStatus(200);
        $adminData = $adminRes->json();
        $this->assertTrue($adminData['status'] ?? false, 'Admin simulate failed: ' . ($adminData['message'] ?? ''));
        $this->assertSame(3, $adminData['so_ngay']);
        $this->assertTrue($adminData['trong_ngan_sach']);
        $this->assertLessThanOrEqual(8000000, (float) $adminData['tong_chi_phi']);
        $this->assertLessThanOrEqual(1000000, (int) $adminData['tien_du_phong_de_xuat']);
        $this->assertTrue((bool) $adminData['thong_ke_ga']['co_su_kien_cau_rong']);
        $this->assertContains('POI05', array_column($adminData['ds_diem_dung'], 'ma_dia_diem'));

        // 2. Client /api/khach-hang/ai/chay-thuat-toan
        $clientAiRes = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', $sharedInput)->assertStatus(200);
        $clientAiData = $clientAiRes->json();
        $this->assertTrue($clientAiData['status'] ?? false);
        $this->assertSame($adminData['ngay_khoi_hanh'], $clientAiData['ngay_khoi_hanh']);
        $this->assertSame($adminData['ngay_ket_thuc'], $clientAiData['ngay_ket_thuc']);
        $this->assertTrue($clientAiData['trong_ngan_sach']);
        $this->assertLessThanOrEqual(8000000, (float) $clientAiData['tong_chi_phi']);
        $this->assertLessThanOrEqual(1000000, (int) $clientAiData['tien_du_phong_de_xuat']);
        $this->assertTrue((bool) $clientAiData['thong_ke_ga']['co_su_kien_cau_rong']);
        $this->assertContains('POI05', array_column($clientAiData['ds_diem_dung'], 'ma_dia_diem'));
        $this->assertCount(3, $clientAiData['lich_trinh_chi_tiet']);

        // 3. Client /api/khach-hang/lich-trinh/goi-y
        $goiYRes = $this->postJson('/api/khach-hang/lich-trinh/goi-y', array_merge($sharedInput, [
            'so_ngay' => 3,
        ]))->assertStatus(200)->assertJsonPath('status', 1);

        $goiY = $goiYRes->json('data');
        $this->assertSame(3, $goiY['so_ngay']);
        $this->assertSame($friday->format('Y-m-d'), $goiY['ngay_khoi_hanh']);
        $this->assertSame($sunday->format('Y-m-d'), $goiY['ngay_ket_thuc']);
        $this->assertTrue($goiY['trong_ngan_sach']);
        $this->assertLessThanOrEqual(8000000, (float) $goiY['tong_chi_phi_du_kien']);
        $this->assertLessThanOrEqual(1000000, (int) $goiY['tien_du_phong_de_xuat']);
        $this->assertTrue((bool) $goiY['thong_ke_ga']['co_su_kien_cau_rong']);
        $this->assertCount(3, $goiY['days']);

        $goiYPoiIds = [];
        $goiYStopCount = 0;
        $hasDragonInGoiY = false;
        foreach ($goiY['days'] as $day) {
            foreach ($day['stops'] as $st) {
                $goiYStopCount++;
                $goiYPoiIds[] = (string) $st['ma_dia_diem'];
                if ($st['ma_dia_diem'] === 'POI04' && !empty($st['la_su_kien_cau_rong'])) {
                    $hasDragonInGoiY = true;
                }
            }
        }
        $this->assertContains('POI05', $goiYPoiIds);
        $this->assertTrue($hasDragonInGoiY);

        // 4. Save -> Load chi-tiet -> Delete (keeping DB pristine)
        Sanctum::actingAs($this->customerUser);

        $planId = null;
        try {
            $saveRes = $this->postJson('/api/khach-hang/lich-trinh/luu', [
                'ten_lich_trinh'       => 'PHPUnit Parity Test 3N2D',
                'ngay_bat_dau'         => $goiY['ngay_khoi_hanh'],
                'ngay_ket_thuc'        => $goiY['ngay_ket_thuc'],
                'so_ngay'              => $goiY['so_ngay'],
                'ngan_sach'            => $goiY['ngan_sach'],
                'so_nguoi'             => $goiY['so_nguoi'],
                'phuong_tien'          => $goiY['phuong_tien'],
                'nhip_do'              => $goiY['nhip_do'],
                'tong_chi_phi_du_kien' => $goiY['tong_chi_phi_du_kien'],
                'ti_le_phu_hop'        => $goiY['ti_le_phu_hop'],
                'days'                 => $goiY['days'],
            ])->assertStatus(200)->assertJsonPath('status', 1);

            $planId = (string) $saveRes->json('data.ma_lich_trinh');
            $this->assertNotSame('', $planId);
            $this->createdItineraryIds[] = $planId;

            $detailRes = $this->getJson('/api/khach-hang/lich-trinh/chi-tiet?id=' . $planId)
                ->assertStatus(200)
                ->assertJsonPath('status', 1);

            $detail = $detailRes->json('data');
            $this->assertSame($planId, $detail['lich_trinh']['ma_lich_trinh']);
            $this->assertCount(3, $detail['days']);

            $loadedStopCount = 0;
            $loadedPoiIds = [];
            $hasLoadedHotel = false;
            $hasLoadedDragon = false;
            foreach ($detail['days'] as $day) {
                foreach ($day['stops'] as $st) {
                    $loadedStopCount++;
                    $loadedPoiIds[] = (string) $st['ma_dia_diem'];
                    if (!empty($st['la_diem_nghi_khach_san'])) {
                        $hasLoadedHotel = true;
                    }
                    if ($st['ma_dia_diem'] === 'POI04' && !empty($st['la_su_kien_cau_rong'])) {
                        $hasLoadedDragon = true;
                    }
                }
            }

            $this->assertSame($goiYStopCount, $loadedStopCount);
            $this->assertContains('POI05', $loadedPoiIds);
            $this->assertTrue($hasLoadedHotel);
            $this->assertTrue($hasLoadedDragon);

            $this->postJson('/api/khach-hang/lich-trinh/delete', ['ma_lich_trinh' => $planId])
                ->assertStatus(200)
                ->assertJsonPath('status', 1);
        } finally {
            if ($planId) {
                ChiTietLichTrinh::where('ma_lich_trinh', $planId)->delete();
                LichTrinh::withTrashed()->where('ma_lich_trinh', $planId)->forceDelete();
                $this->createdItineraryIds = array_values(array_diff($this->createdItineraryIds, [$planId]));
            }
        }
    }

    public function test_mandatory_three_meals_per_day_and_no_double_morning_dining_including_mountain_day(): void
    {
        $start = Carbon::now('Asia/Ho_Chi_Minh')->addDays(38)->startOfDay();
        $end   = $start->copy()->addDays(2); // 3 days, 2 nights

        $res = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', [
            'ngay_khoi_hanh'   => $start->format('Y-m-d'),
            'ngay_ket_thuc'    => $end->format('Y-m-d'),
            'so_nguoi_lon'     => 2,
            'so_tre_em'        => 0,
            'ngan_sach'        => 12000000,
            'phuong_tien'      => 'o_to',
            'nhip_do'          => 'vua_phai',
            'selected_poi_ids' => ['POI01'], // Ensure 1 mountain day + 2 city days
            'the_so_thich'     => ['Ẩm thực đặc sản', 'Du lịch gia đình'],
        ])->assertStatus(200);

        $data = $res->json();
        $this->assertTrue($data['status'] ?? false);
        $days = $data['lich_trinh_chi_tiet'] ?? [];
        $this->assertCount(3, $days);

        $sawMountainOnSiteLunch = false;
        foreach ($days as $day) {
            $stops = $day['stops'] ?? [];
            $meals = array_values(array_filter($stops, fn (array $s): bool => !empty($s['loai_bua_an'])));
            $mealTypes = array_column($meals, 'loai_bua_an');

            $this->assertSame(['an_sang', 'an_trua', 'an_toi'], $mealTypes, "Day {$day['ngay_thu_may']} must schedule exactly Breakfast, Lunch, Dinner in order.");
            $this->assertCount(1, array_filter($stops, fn (array $s): bool => ($s['loai_bua_an'] ?? '') === 'an_sang'));

            // No extra dining stop before 11:15 besides breakfast
            $morningExtraDining = array_filter($stops, function (array $s): bool {
                $isBeforeLunchWindow = ($s['gio_bat_dau'] ?? '') < '11:15';
                $isDining            = ($s['loai_diem_dung'] ?? '') === 'am_thuc';
                $isBreakfast         = ($s['loai_bua_an'] ?? '') === 'an_sang';
                return $isBeforeLunchWindow && $isDining && !$isBreakfast;
            });
            $this->assertEmpty($morningExtraDining, "Day {$day['ngay_thu_may']} must not schedule a second dining stop in the morning.");

            foreach ($meals as $m) {
                $this->assertNotEmpty($m['badge_bua_an']);
                $this->assertGreaterThan(0.0, (float) $m['tong_gia']);
                if (($m['loai_diem_dung'] ?? '') === 'nghi_trua_tai_cho') {
                    $sawMountainOnSiteLunch = true;
                    $this->assertSame('🍲 Bữa trưa tại khu du lịch', $m['badge_bua_an']);
                }
            }
        }

        $this->assertTrue($sawMountainOnSiteLunch, 'Expected on-site paid lunch block on the Ba Na Hills day.');
    }

    public function test_hotel_overnight_pricing_labels_and_realistic_budget_utilization(): void
    {
        $start = Carbon::now('Asia/Ho_Chi_Minh')->addDays(42)->startOfDay();

        $scenarios = [
            ['so_ngay' => 2, 'ngan_sach' => 1800000, 'so_nguoi_lon' => 2, 'nhip_do' => 'day_dac', 'phuong_tien' => 'xe_may'],
            ['so_ngay' => 3, 'ngan_sach' => 6000000, 'so_nguoi_lon' => 2, 'nhip_do' => 'vua_phai', 'phuong_tien' => 'xe_may'],
        ];

        foreach ($scenarios as $idx => $sc) {
            $end = $start->copy()->addDays($sc['so_ngay'] - 1);
            $res = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', [
                'ngay_khoi_hanh' => $start->format('Y-m-d'),
                'ngay_ket_thuc'  => $end->format('Y-m-d'),
                'so_nguoi_lon'   => $sc['so_nguoi_lon'],
                'so_tre_em'      => 0,
                'ngan_sach'      => $sc['ngan_sach'],
                'phuong_tien'    => $sc['phuong_tien'],
                'nhip_do'        => $sc['nhip_do'],
                'the_so_thich'   => ['Biển đảo', 'Ẩm thực đặc sản', 'Check-in sống ảo'],
            ])->assertStatus(200);

            $data = $res->json();
            $this->assertTrue($data['status'] ?? false, "Scenario #{$idx} failed");
            $this->assertTrue($data['trong_ngan_sach'] ?? false);

            $usagePct = (float) ($data['chi_tiet_chi_phi']['ty_le_su_dung_ngan_sach_pct'] ?? 0);
            $this->assertGreaterThanOrEqual(75.0, $usagePct, "Scenario #{$idx} budget utilization too low: {$usagePct}%");
            $this->assertLessThanOrEqual(100.0, $usagePct, "Scenario #{$idx} exceeded 100% budget: {$usagePct}%");

            $soDem    = (int) $data['so_dem'];
            $soPhong  = (int) $data['so_phong'];
            $giaPhong = (float) $data['khach_san_chon']['gia_phong'];

            $billedHotelStops   = [];
            $unbilledHotelStops = [];
            foreach ($data['ds_diem_dung'] as $st) {
                if (empty($st['la_diem_nghi_khach_san'])) {
                    continue;
                }
                $this->assertNotEmpty($st['chi_phi_hien_thi_label']);
                $this->assertStringStartsWith('https://', (string) ($st['link_dat_phong'] ?? ''));

                if (!empty($st['la_dem_tinh_tien'])) {
                    $billedHotelStops[] = $st;
                    $this->assertSame('khach_san_ve_dem', $st['loai_diem_dung']);
                    $this->assertEqualsWithDelta($giaPhong * $soPhong, (float) $st['tong_gia'], 0.01);
                    $this->assertSame($soPhong, (int) $st['so_phong']);
                } else {
                    $unbilledHotelStops[] = $st;
                    $this->assertEqualsWithDelta(0.0, (float) $st['tong_gia'], 0.01);
                }
            }

            $this->assertCount($soDem, $billedHotelStops, "Expected {$soDem} billed hotel nights.");
            $this->assertNotEmpty($unbilledHotelStops);

            $sumBilledStops = array_sum(array_column($billedHotelStops, 'tong_gia'));
            $sumDayLodging  = array_sum(array_column($data['lich_trinh_chi_tiet'], 'chi_phi_luu_tru_ngay'));
            $sumDayTotal    = array_sum(array_column($data['lich_trinh_chi_tiet'], 'chi_phi_ngay'));

            $this->assertEqualsWithDelta((float) $data['chi_tiet_chi_phi']['chi_phi_luu_tru'], $sumBilledStops, 0.01);
            $this->assertEqualsWithDelta((float) $data['chi_tiet_chi_phi']['chi_phi_luu_tru'], $sumDayLodging, 0.01);
            $this->assertEqualsWithDelta((float) $data['tong_chi_phi'], $sumDayTotal, 0.01);
        }
    }

    public function test_contrasting_preference_weights_produce_distinct_routes_and_valid_analysis_across_endpoints(): void
    {
        $start = Carbon::now('Asia/Ho_Chi_Minh')->addDays(48)->startOfDay();
        $end   = $start->copy()->addDay();

        $base = [
            'ngay_khoi_hanh' => $start->format('Y-m-d'),
            'ngay_ket_thuc'  => $end->format('Y-m-d'),
            'so_nguoi_lon'   => 2,
            'so_tre_em'      => 0,
            'ngan_sach'      => 5000000,
            'phuong_tien'    => 'xe_may',
            'nhip_do'        => 'vua_phai',
            'w_so_thich'     => 45,
        ];

        $resA = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', array_merge($base, [
            'the_so_thich'          => ['Biển đảo', 'Thể thao & Mạo hiểm', 'Cuộc sống về đêm'],
            'trong_so_the_so_thich' => ['Biển đảo' => 50, 'Thể thao & Mạo hiểm' => 30, 'Cuộc sống về đêm' => 20],
        ]))->assertStatus(200)->json();

        $resB = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', array_merge($base, [
            'the_so_thich'          => ['Di sản & Lịch sử', 'Chữa lành & Tâm linh', 'Ẩm thực đặc sản'],
            'trong_so_the_so_thich' => ['Di sản & Lịch sử' => 50, 'Chữa lành & Tâm linh' => 30, 'Ẩm thực đặc sản' => 20],
        ]))->assertStatus(200)->json();

        $this->assertTrue($resA['status'] ?? false);
        $this->assertTrue($resB['status'] ?? false);

        $extractActivityIds = static fn (array $payload): array => array_values(array_map(
            fn (array $s): string => (string) $s['ma_dia_diem'],
            array_filter(
                $payload['ds_diem_dung'] ?? [],
                fn (array $s): bool => empty($s['la_diem_nghi_khach_san']) && empty($s['la_diem_nghi_tai_cho']) && empty($s['loai_bua_an'])
            )
        ));

        $idsA = $extractActivityIds($resA);
        $idsB = $extractActivityIds($resB);
        $this->assertNotEquals($idsA, $idsB, 'Contrasting preference profiles must yield different sightseeing routes.');

        foreach ([$resA, $resB] as $payload) {
            $pref = $payload['phan_tich_so_thich'] ?? [];
            $this->assertSame(3, $pref['tong_so_the_chon'] ?? null);
            $this->assertGreaterThan(0.0, (float) ($pref['ty_le_khop_so_thich_pct'] ?? 0));
            $this->assertCount(3, $pref['chi_tiet_tung_the'] ?? []);
            $this->assertNotEmpty($payload['ho_so_dau_vao']['trong_so_the_so_thich'] ?? []);
            $this->assertArrayHasKey('ty_le_su_dung_ngan_sach_pct', $payload['chi_tiet_chi_phi'] ?? []);
        }

        // Verify LichTrinhController::goiYLichTrinh exposes all upgraded fields
        $goiY = $this->postJson('/api/khach-hang/lich-trinh/goi-y', array_merge($base, [
            'so_ngay'               => 2,
            'the_so_thich'          => ['Biển đảo', 'Ẩm thực đặc sản'],
            'trong_so_the_so_thich' => ['Biển đảo' => 60, 'Ẩm thực đặc sản' => 40],
        ]))->assertStatus(200)->assertJsonPath('status', 1)->json('data');

        $this->assertNotEmpty($goiY['ho_so_dau_vao'] ?? []);
        $this->assertNotEmpty($goiY['phan_tich_so_thich'] ?? []);
        $this->assertNotEmpty($goiY['phan_tich_mua'] ?? []);
        $this->assertArrayHasKey('ty_le_su_dung_ngan_sach_pct', $goiY['chi_tiet_chi_phi'] ?? []);
        $firstDayStops = $goiY['days'][0]['stops'] ?? [];
        $this->assertNotEmpty($firstDayStops);
        $this->assertArrayHasKey('chi_phi_hien_thi_label', $firstDayStops[0]);
        $this->assertArrayHasKey('la_dem_tinh_tien', $firstDayStops[0]);
        $this->assertArrayHasKey('link_dat_phong', $firstDayStops[0]);
        $this->assertArrayHasKey('loai_bua_an', $firstDayStops[0]);
        $this->assertArrayHasKey('badge_bua_an', $firstDayStops[0]);
        $this->assertArrayHasKey('the_khop_voi_nguoi_dung', $firstDayStops[0]);
        $this->assertArrayHasKey('khop_mua_label', $firstDayStops[0]);
    }

    public function test_every_city_day_has_morning_and_afternoon_sightseeing_and_strict_meal_slot_matching(): void
    {
        $start = Carbon::now('Asia/Ho_Chi_Minh')->addDays(46)->startOfDay();
        $end   = $start->copy()->addDays(2); // 3N2D

        $baseParams = [
            'ngay_khoi_hanh' => $start->format('Y-m-d'),
            'ngay_ket_thuc'  => $end->format('Y-m-d'),
            'so_nguoi_lon'   => 2,
            'so_tre_em'      => 0,
            'ngan_sach'      => 6000000,
            'phuong_tien'    => 'xe_may',
            'the_so_thich'   => ['Biển đảo', 'Ẩm thực đặc sản', 'Cuộc sống về đêm'],
        ];

        $firstRes = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', array_merge($baseParams, [
            'nhip_do' => 'vua_phai',
        ]))->assertStatus(200)->json();
        $this->assertTrue($firstRes['status'] ?? false);

        $altHotelId = null;
        $chosenId   = $firstRes['khach_san_chon']['ma_dia_diem'] ?? null;
        foreach ($firstRes['goi_y_khach_san'] ?? [] as $cand) {
            if (($cand['ma_dia_diem'] ?? null) !== $chosenId) {
                $altHotelId = $cand['ma_dia_diem'];
                break;
            }
        }

        $runs = [
            ['nhip_do' => 'thong_tha', 'ma_khach_san_chon' => null],
            ['nhip_do' => 'vua_phai',  'ma_khach_san_chon' => $altHotelId],
            ['nhip_do' => 'day_dac',   'ma_khach_san_chon' => null],
        ];

        foreach ($runs as $run) {
            $payload = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', array_merge($baseParams, array_filter([
                'nhip_do'           => $run['nhip_do'],
                'ma_khach_san_chon' => $run['ma_khach_san_chon'],
            ])))->assertStatus(200)->json();

            $this->assertTrue($payload['status'] ?? false);
            $this->assertTrue($payload['trong_ngan_sach'] ?? false);

            foreach ($payload['lich_trinh_chi_tiet'] ?? [] as $day) {
                $stops = $day['stops'] ?? [];
                $breakfastIdx = null;
                $lunchIdx     = null;
                $middayIdx    = null;
                $dinnerIdx    = null;

                foreach ($stops as $idx => $st) {
                    if (($st['loai_bua_an'] ?? null) === 'an_sang') {
                        $breakfastIdx = $idx;
                    } elseif (($st['loai_bua_an'] ?? null) === 'an_trua') {
                        $lunchIdx = $idx;
                        $this->assertStringNotContainsString('ăn tối', mb_strtolower((string) $st['ten_dia_diem']));
                    } elseif (($st['loai_diem_dung'] ?? null) === 'khach_san_nghi_trua') {
                        $middayIdx = $idx;
                    } elseif (($st['loai_bua_an'] ?? null) === 'an_toi') {
                        $dinnerIdx = $idx;
                    }
                }

                $this->assertNotNull($breakfastIdx, "Day {$day['ngay_thu_may']} ({$run['nhip_do']}) missing an_sang");
                $this->assertNotNull($lunchIdx, "Day {$day['ngay_thu_may']} ({$run['nhip_do']}) missing an_trua");
                $this->assertNotNull($dinnerIdx, "Day {$day['ngay_thu_may']} ({$run['nhip_do']}) missing an_toi");

                if ($middayIdx !== null) {
                    $morningSightseeing = array_filter(
                        array_slice($stops, $breakfastIdx + 1, max(0, $lunchIdx - $breakfastIdx - 1)),
                        fn (array $s): bool => empty($s['la_diem_nghi_khach_san']) && empty($s['loai_bua_an'])
                    );
                    $this->assertGreaterThanOrEqual(
                        1,
                        count($morningSightseeing),
                        "Day {$day['ngay_thu_may']} ({$run['nhip_do']}) jumped from an_sang directly to an_trua without morning sightseeing!"
                    );

                    $afternoonSightseeing = array_filter(
                        array_slice($stops, $middayIdx + 1, max(0, $dinnerIdx - $middayIdx - 1)),
                        fn (array $s): bool => empty($s['la_diem_nghi_khach_san']) && empty($s['loai_bua_an'])
                    );
                    $this->assertGreaterThanOrEqual(
                        1,
                        count($afternoonSightseeing),
                        "Day {$day['ngay_thu_may']} ({$run['nhip_do']}) missing afternoon sightseeing between khach_san_nghi_trua and an_toi!"
                    );
                }
            }
        }
    }

    public function test_seasonal_algorithm_adapts_itinerary_between_summer_june_and_winter_december(): void
    {
        $common = [
            'so_nguoi_lon' => 2,
            'so_tre_em'    => 0,
            'ngan_sach'    => 5500000,
            'phuong_tien'  => 'xe_may',
            'nhip_do'      => 'vua_phai',
            'the_so_thich' => ['Biển đảo', 'Nghỉ dưỡng & Cafe', 'Di sản & Lịch sử'],
        ];

        $summer = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', array_merge($common, [
            'ngay_khoi_hanh' => '2027-06-15',
            'ngay_ket_thuc'  => '2027-06-16',
        ]))->assertStatus(200)->json();

        $winter = $this->postJson('/api/khach-hang/ai/chay-thuat-toan', array_merge($common, [
            'ngay_khoi_hanh' => '2027-12-15',
            'ngay_ket_thuc'  => '2027-12-16',
        ]))->assertStatus(200)->json();

        $this->assertTrue($summer['status'] ?? false);
        $this->assertTrue($winter['status'] ?? false);
        $this->assertTrue($summer['trong_ngan_sach'] ?? false);
        $this->assertTrue($winter['trong_ngan_sach'] ?? false);

        $this->assertSame('mua_he', $summer['phan_tich_mua']['ma_mua_chinh'] ?? null);
        $this->assertSame('mua_dong', $winter['phan_tich_mua']['ma_mua_chinh'] ?? null);
        $this->assertEqualsWithDelta(100.0, array_sum($summer['phan_tich_mua']['trong_so_6_tieu_chi'] ?? []), 0.1);
        $this->assertEqualsWithDelta(100.0, array_sum($winter['phan_tich_mua']['trong_so_6_tieu_chi'] ?? []), 0.1);
        $this->assertGreaterThan(15.0, (float) ($winter['phan_tich_mua']['trong_so_mua_hieu_dung_pct'] ?? 0));

        // 3 meals/day in both seasons
        foreach ([$summer, $winter] as $res) {
            foreach ($res['lich_trinh_chi_tiet'] as $day) {
                $meals = array_values(array_map(
                    fn (array $s): string => (string) $s['loai_bua_an'],
                    array_filter($day['stops'], fn (array $s): bool => !empty($s['loai_bua_an']))
                ));
                $this->assertSame(['an_sang', 'an_trua', 'an_toi'], $meals);
            }
        }

        $summerSightseeing = array_values(array_filter(
            $summer['ds_diem_dung'],
            fn (array $s): bool => empty($s['la_diem_nghi_khach_san']) && empty($s['la_diem_nghi_tai_cho']) && empty($s['loai_bua_an'])
        ));
        $winterSightseeing = array_values(array_filter(
            $winter['ds_diem_dung'],
            fn (array $s): bool => empty($s['la_diem_nghi_khach_san']) && empty($s['la_diem_nghi_tai_cho']) && empty($s['loai_bua_an'])
        ));

        $summerBeachEco = array_filter(
            $summerSightseeing,
            fn (array $s): bool => in_array($s['ma_danh_muc'] ?? '', ['DM06', 'DM05'], true)
        );
        $this->assertNotEmpty($summerBeachEco, 'Summer itinerary should schedule beach/eco stops (DM06/DM05).');

        $winterOpenBeach = array_filter(
            $winterSightseeing,
            fn (array $s): bool => ($s['ma_danh_muc'] ?? '') === 'DM06'
        );
        $this->assertEmpty($winterOpenBeach, 'Winter itinerary must schedule 0 open DM06 beach stops.');

        $winterIndoorOrOnsen = array_filter(
            $winterSightseeing,
            fn (array $s): bool => !empty($s['is_indoor']) || in_array($s['ma_danh_muc'] ?? '', ['DM10', 'DM02', 'DM07'], true) || in_array($s['ma_dia_diem'] ?? '', ['POI08', 'POI27'], true)
        );
        $this->assertNotEmpty($winterIndoorOrOnsen, 'Winter itinerary should favor indoor/museum/heritage/onsen stops.');
    }
}
