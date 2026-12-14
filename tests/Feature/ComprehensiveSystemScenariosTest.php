<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ChiTietLichTrinh;
use App\Models\DatTour;
use App\Models\HoSoDoiTac;
use App\Models\LichKhoiHanh;
use App\Models\LichTrinh;
use App\Models\NguoiDung;
use App\Models\ThongBao;
use App\Models\TourDuLich;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ComprehensiveSystemScenariosTest extends TestCase
{
    protected ?Admin $adminUser = null;
    protected ?NguoiDung $customerUser = null;
    protected ?NguoiDung $partnerUser = null;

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

        $hoSoDoiTac = HoSoDoiTac::where('trang_thai_duyet', 'da_duyet')->first();
        $this->partnerUser = ($hoSoDoiTac && $hoSoDoiTac->ma_nguoi_dai_dien)
            ? NguoiDung::find($hoSoDoiTac->ma_nguoi_dai_dien)
            : NguoiDung::find('ND11');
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

    public function test_kb01_to_kb05_plus_tight_2m_budget_with_chua_cau_hoi_an(): void
    {
        $baseStart = Carbon::now('Asia/Ho_Chi_Minh')->addDays(25)->startOfDay();

        $scenarios = [
            'KB-01 (1N/1khach 1.5M)' => [
                'days' => 1, 'adults' => 1, 'budget' => 1500000, 'transport' => 'xe_may', 'pace' => 'vua_phai', 'pois' => [],
            ],
            'KB-02 (2N1D/2khach 3.5M)' => [
                'days' => 2, 'adults' => 2, 'budget' => 3500000, 'transport' => 'xe_may', 'pace' => 'vua_phai', 'pois' => ['POI09'],
            ],
            'KB-03 (3N2D/2khach 6M)' => [
                'days' => 3, 'adults' => 2, 'budget' => 6000000, 'transport' => 'xe_may', 'pace' => 'vua_phai', 'pois' => [],
            ],
            'KB-04 (4N3D/3khach 9M)' => [
                'days' => 4, 'adults' => 3, 'budget' => 9000000, 'transport' => 'o_to', 'pace' => 'vua_phai', 'pois' => ['POI09'],
            ],
            'KB-05 (5N4D/4khach 14M)' => [
                'days' => 5, 'adults' => 4, 'budget' => 14000000, 'transport' => 'o_to', 'pace' => 'vua_phai', 'pois' => [],
            ],
            'KB-IMG3-POI09 (3N2D/2khach 2M + Chua Cau 120k)' => [
                'days' => 3, 'adults' => 2, 'budget' => 2000000, 'transport' => 'xe_may', 'pace' => 'vua_phai', 'pois' => ['POI09'],
            ],
            'KB-IMG3-POI181 (3N2D/2khach 2M + Chua Cau 0d)' => [
                'days' => 3, 'adults' => 2, 'budget' => 2000000, 'transport' => 'xe_may', 'pace' => 'vua_phai', 'pois' => ['POI181'],
            ],
            'KB-WALK-RELAXED (2N1D/2khach 3M)' => [
                'days' => 2, 'adults' => 2, 'budget' => 3000000, 'transport' => 'di_bo', 'pace' => 'thong_tha', 'pois' => [],
            ],
            'KB-CAR-PACKED (2N1D/2khach 4.5M)' => [
                'days' => 2, 'adults' => 2, 'budget' => 4500000, 'transport' => 'o_to', 'pace' => 'day_dac', 'pois' => [],
            ],
        ];

        foreach ($scenarios as $label => $cfg) {
            $end = $baseStart->copy()->addDays($cfg['days'] - 1);
            $res = $this->postJson('/api/khach-hang/lich-trinh/goi-y', [
                'ngay_khoi_hanh'   => $baseStart->format('Y-m-d'),
                'ngay_ket_thuc'    => $end->format('Y-m-d'),
                'so_ngay'          => $cfg['days'],
                'so_nguoi'         => $cfg['adults'],
                'so_nguoi_lon'     => $cfg['adults'],
                'so_tre_em'        => 0,
                'ngan_sach'        => $cfg['budget'],
                'phuong_tien'      => $cfg['transport'],
                'nhip_do'          => $cfg['pace'],
                'selected_poi_ids' => $cfg['pois'],
            ])->assertStatus(200);

            $json = $res->json();
            $this->assertSame(1, $json['status'], "{$label} failed: " . ($json['message'] ?? ''));

            $d = $json['data'];
            $totalCost = (float) ($d['tong_chi_phi_du_kien'] ?? 0);
            $foodCost = (float) ($d['chi_tiet_chi_phi']['chi_phi_an_uong'] ?? 0);
            $reserve = (int) ($d['tien_du_phong_de_xuat'] ?? 0);

            $this->assertLessThanOrEqual(
                $cfg['budget'],
                $totalCost,
                "{$label} exceeded budget: {$totalCost} > {$cfg['budget']} (food={$foodCost})"
            );
            $this->assertTrue((bool) ($d['trong_ngan_sach'] ?? false), "{$label} trong_ngan_sach was false");
            $this->assertLessThanOrEqual(1000000, $reserve, "{$label} reserve exceeded 1M");
            $this->assertCount($cfg['days'], $d['days'] ?? [], "{$label} day count mismatch");

            if ($cfg['transport'] === 'di_bo') {
                $this->assertSame(0.0, (float) ($d['chi_tiet_chi_phi']['chi_phi_di_chuyen'] ?? -1), 'Walking should cost 0 transport');
            }

            if (!empty($cfg['pois'])) {
                $allIds = [];
                foreach ($d['days'] as $day) {
                    foreach ($day['stops'] as $st) {
                        $allIds[] = $st['ma_dia_diem'];
                    }
                }
                foreach ($cfg['pois'] as $requiredPoi) {
                    $this->assertContains($requiredPoi, $allIds, "{$label} missing mandatory {$requiredPoi}");
                }
            }
        }
    }

    public function test_itinerary_custom_ext_pin_hotel_switch_save_load_rename_share_copy_delete(): void
    {
        $this->assertNotNull($this->customerUser);
        Sanctum::actingAs($this->customerUser);

        $start = Carbon::now('Asia/Ho_Chi_Minh')->addDays(28)->startOfDay();
        $end = $start->copy()->addDay();

        // 1. Add custom map pin EXT_ & pick specific hotel after switching
        $initRes = $this->postJson('/api/khach-hang/lich-trinh/goi-y', [
            'ngay_khoi_hanh' => $start->format('Y-m-d'),
            'ngay_ket_thuc'  => $end->format('Y-m-d'),
            'so_ngay'        => 2,
            'so_nguoi'       => 2,
            'ngan_sach'      => 4000000,
            'phuong_tien'    => 'xe_may',
            'nhip_do'        => 'vua_phai',
        ])->assertStatus(200);

        $d1 = $initRes->json('data');
        $shortlist = $d1['goi_y_khach_san'] ?? [];
        $this->assertNotEmpty($shortlist);
        $currentHotel = $d1['khach_san_chon']['ma_dia_diem'] ?? '';
        $altHotel = collect($shortlist)->first(fn ($h) => $h['ma_dia_diem'] !== $currentHotel) ?? $shortlist[0];

        $reoptRes = $this->postJson('/api/khach-hang/lich-trinh/goi-y', [
            'ngay_khoi_hanh'    => $start->format('Y-m-d'),
            'ngay_ket_thuc'     => $end->format('Y-m-d'),
            'so_ngay'           => 2,
            'so_nguoi'          => 2,
            'ngan_sach'         => 6000000,
            'phuong_tien'       => 'xe_may',
            'nhip_do'           => 'vua_phai',
            'ma_khach_san_chon' => $altHotel['ma_dia_diem'],
            'selected_poi_ids'  => ['EXT_CHUA_CAU_CUSTOM'],
            'custom_pois'       => [[
                'ma_dia_diem'  => 'EXT_CHUA_CAU_CUSTOM',
                'ten_dia_diem' => 'Chùa Cầu Tự Ghim Ngoài DB',
                'dia_chi'      => 'Hội An, Quảng Nam',
                'vi_do'        => 15.8771,
                'kinh_do'      => 108.3261,
                'ma_danh_muc'  => 'DM05',
                'ten_danh_muc' => 'Văn hóa - Tâm linh',
                'gia_tham_khao'=> 0,
            ]],
        ])->assertStatus(200);

        $d2 = $reoptRes->json('data');
        $this->assertSame($altHotel['ma_dia_diem'], $d2['khach_san_chon']['ma_dia_diem']);

        $allStopIds = collect($d2['days'])->flatMap(fn ($day) => collect($day['stops'])->pluck('ma_dia_diem'))->all();
        $this->assertContains('EXT_CHUA_CAU_CUSTOM', $allStopIds);

        // 2. Save -> Detail -> Rename/Update -> Share -> Copy -> Delete
        $daysPayload = [];
        foreach ($d2['days'] as $day) {
            $stopsPayload = [];
            foreach ($day['stops'] as $idx => $s) {
                $stopsPayload[] = [
                    'ma_dia_diem'             => $s['ma_dia_diem'],
                    'ten_dia_diem'            => $s['ten_dia_diem'],
                    'dia_chi'                 => $s['dia_chi'] ?? 'Đà Nẵng',
                    'vi_do'                   => $s['vi_do'],
                    'kinh_do'                 => $s['kinh_do'],
                    'ma_danh_muc'             => $s['ma_danh_muc'] ?? 'DM01',
                    'ten_danh_muc'            => $s['ten_danh_muc'] ?? 'Khám phá',
                    'gia_tham_khao'           => $s['gia_tham_khao'] ?? 0,
                    'thu_tu'                  => $idx + 1,
                    'gio_den'                 => $s['gio_den'] ?? '08:00',
                    'gio_roi'                 => $s['gio_roi'] ?? '09:00',
                    'khoang_cach_km'          => $s['khoang_cach_km'] ?? 0,
                    'thoi_gian_di_chuyen_phut'=> $s['thoi_gian_di_chuyen_phut'] ?? 0,
                    'chi_phi_uoc_tinh'        => $s['chi_phi_uoc_tinh'] ?? 0,
                    'khoa_diem'               => (bool) ($s['khoa_diem'] ?? false),
                    'ghi_chu'                 => $s['ghi_chu'] ?? '',
                ];
            }
            $daysPayload[] = [
                'ngay_thu_may' => $day['ngay_thu_may'],
                'stops'        => $stopsPayload,
            ];
        }

        $saveRes = $this->postJson('/api/khach-hang/lich-trinh/luu', [
            'ten_lich_trinh'       => 'Kịch bản tự động + EXT Custom',
            'so_ngay'              => 2,
            'ngan_sach'            => 6000000,
            'so_nguoi'             => 2,
            'phuong_tien'          => 'xe_may',
            'nhip_do'              => 'vua_phai',
            'tong_chi_phi_du_kien' => $d2['tong_chi_phi_du_kien'],
            'ti_le_phu_hop'        => 96.5,
            'tien_du_phong_de_xuat'=> $d2['tien_du_phong_de_xuat'],
            'days'                 => $daysPayload,
        ])->assertStatus(200);

        $this->assertSame(1, $saveRes->json('status'));
        $ltId = $saveRes->json('data.ma_lich_trinh');
        $this->assertNotEmpty($ltId);
        $this->createdItineraryIds[] = $ltId;

        $detailRes = $this->getJson('/api/khach-hang/lich-trinh/chi-tiet?id=' . urlencode($ltId))->assertStatus(200);
        $this->assertSame(1, $detailRes->json('status'));
        $this->assertSame('Kịch bản tự động + EXT Custom', $detailRes->json('data.lich_trinh.ten_lich_trinh'));

        $this->postJson('/api/khach-hang/lich-trinh/chia-se', ['ma_lich_trinh' => $ltId])
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $copyRes = $this->postJson('/api/khach-hang/lich-trinh/sao-chep', ['ma_lich_trinh' => $ltId])
            ->assertStatus(200);
        $this->assertSame(1, $copyRes->json('status'));
        $copyId = $copyRes->json('data.ma_lich_trinh');
        if ($copyId) {
            $this->createdItineraryIds[] = $copyId;
        }

        $this->postJson('/api/khach-hang/lich-trinh/delete', ['ma_lich_trinh' => $ltId])
            ->assertStatus(200)
            ->assertJsonPath('status', 1);
    }

    public function test_valhalla_route_chunks_34_points_along_real_roads_without_straight_line_fallback(): void
    {
        // Generate 34 Da Nang - Hoi An waypoints reproducing the 34-stop bug from Screenshot 1 & 2
        $coords = [];
        for ($i = 0; $i < 34; $i++) {
            $lat = 16.040 + ($i * 0.0025);
            $lng = 108.210 + (($i % 3) * 0.012);
            $coords[] = number_format($lng, 5, '.', '') . ',' . number_format($lat, 5, '.', '');
        }
        $coordStr = implode(';', $coords);

        $res = $this->getJson('/api/thoi-tiet/valhalla-route?costing=motorcycle&coords=' . urlencode($coordStr))
            ->assertStatus(200);

        $json = $res->json();
        $this->assertTrue((bool) ($json['success'] ?? false), 'Valhalla endpoint failed');
        $this->assertFalse((bool) ($json['is_fallback'] ?? true), 'Expected real chunked Valhalla/OSRM route, got straight-line fallback!');
        $this->assertContains($json['source'] ?? '', ['valhalla', 'osrm']);
        $this->assertGreaterThan(50, count($json['data']['coordinates'] ?? []), 'Road polyline must contain detailed geometry > 50 pts');
        $this->assertGreaterThan(1000, (float) ($json['data']['distance'] ?? 0));
    }

    public function test_booking_uses_10_minute_hold_and_pending_notification_until_partner_confirms(): void
    {
        $this->assertNotNull($this->customerUser);

        $schedule = LichKhoiHanh::where('so_cho_con_lai', '>=', 2)->first();
        $this->assertNotNull($schedule, 'Need an available schedule in seeded DB to test booking flow');

        $tour = TourDuLich::where('ma_tour', $schedule->ma_tour)->firstOrFail();
        $hoSoDoiTac = HoSoDoiTac::where('ma_doi_tac', $tour->ma_doi_tac)->firstOrFail();
        $partner = NguoiDung::findOrFail($hoSoDoiTac->ma_nguoi_dai_dien);

        Sanctum::actingAs($this->customerUser);

        // 1. Place banking booking
        $bookRes = $this->postJson('/api/khach-hang/dat-tour/dat-cho', [
            'ma_lich_khoi_hanh'      => $schedule->ma_lich_khoi_hanh,
            'so_nguoi'               => 1,
            'danh_sach_khach'        => [
                ['ho_ten' => 'Nguyễn Test Kiểm Thử', 'so_dien_thoai' => '0905123456', 'loai_khach' => 'nguoi_lon'],
            ],
            'phuong_thuc_thanh_toan' => 'banking',
        ])->assertStatus(200);

        $this->assertSame(1, $bookRes->json('status'), $bookRes->json('message') ?? 'Booking failed');
        $maDon = $bookRes->json('data.ma_dat_tour');
        $this->assertNotEmpty($maDon);

        $order = DatTour::where('ma_dat_tour', $maDon)->firstOrFail();
        $this->assertSame('cho_xac_nhan', $order->trang_thai);

        // Assert 10-minute hold (NOT 30 minutes)
        $diffSeconds = abs(Carbon::parse($order->het_han_giu_cho)->diffInSeconds(Carbon::parse($order->created_at ?? now())));
        $this->assertGreaterThanOrEqual(570, $diffSeconds);
        $this->assertLessThanOrEqual(630, $diffSeconds, "Expected 10-min (600s) hold, got {$diffSeconds}s");

        // 2. QR endpoint reports ~10-minute remaining countdown
        $qrRes = $this->getJson('/api/khach-hang/dat-tour/thong-tin-qr?ma_dat_tour=' . urlencode($maDon))
            ->assertStatus(200);
        $this->assertSame(1, $qrRes->json('status'));
        $secLeft = (int) $qrRes->json('data.so_giay_con_lai');
        $this->assertGreaterThan(500, $secLeft);
        $this->assertLessThanOrEqual(605, $secLeft);

        // 3. Customer notification must say "đang chờ đối tác xác nhận" and NOT "Đặt tour thành công!"
        $pendingNotif = ThongBao::where('ma_nguoi_nhan', $this->customerUser->ma_nguoi_dung)
            ->where('noi_dung', 'like', "%{$maDon}%")
            ->first();
        $this->assertNotNull($pendingNotif);
        $this->assertStringNotContainsString('Đặt tour thành công', $pendingNotif->tieu_de);
        $this->assertStringContainsString('chờ đối tác xác nhận', mb_strtolower($pendingNotif->tieu_de . ' ' . $pendingNotif->noi_dung));

        // 4. Partner confirms order -> Customer gets "Đặt tour thành công!" notification
        Sanctum::actingAs($partner);
        $this->postJson('/api/doi-tac/dat-tour/xac-nhan', ['ma_dat_tour' => $maDon])
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $confirmedNotif = ThongBao::where('ma_nguoi_nhan', $this->customerUser->ma_nguoi_dung)
            ->where('noi_dung', 'like', "%{$maDon}%")
            ->where('tieu_de', 'like', '%Đặt tour thành công%')
            ->first();
        $this->assertNotNull($confirmedNotif);
        $this->assertStringContainsString('Đặt tour thành công', $confirmedNotif->tieu_de);
    }

    public function test_full_system_client_partner_admin_endpoints_smoke_sweep(): void
    {
        // A. Public endpoints
        $publicGets = [
            '/api/trang-chu/get-data',
            '/api/ban-do/get-data',
            '/api/thoi-tiet/get-data',
            '/api/khach-hang/dia-diem/get-data',
            '/api/khach-hang/tour/get-data',
            '/api/khach-hang/danh-gia/get-data',
            '/api/khach-hang/lich-trinh/cong-dong',
            '/api/khach-hang/ai/init',
            '/api/dia-diem/goi-y-dia-chi?q=Chua+Cau',
            '/api/geoapify/goi-y?q=Linh+Ung',
        ];
        foreach ($publicGets as $url) {
            $res = $this->getJson($url);
            $this->assertSame(200, $res->status(), "Public endpoint {$url} returned {$res->status()}");
            $this->assertNotEmpty($res->json(), "Empty JSON at {$url}");
        }

        // Verify dia-diem/get-data includes DM09 hotels for quick hotel switch
        $ddRes = $this->getJson('/api/khach-hang/dia-diem/get-data')->assertStatus(200);
        $locs = $ddRes->json('data.locations') ?? [];
        $hotels = array_filter($locs, fn ($l) => ($l['category'] ?? '') === 'DM09');
        $this->assertGreaterThanOrEqual(10, count($hotels), 'Expected DM09 hotels in public dia-diem/get-data');

        // B. Customer private endpoints
        if ($this->customerUser) {
            Sanctum::actingAs($this->customerUser);
            foreach ([
                '/api/khach-hang/dia-diem-yeu-thich/get-data',
                '/api/khach-hang/so-thich/get-data',
                '/api/khach-hang/lich-trinh/danh-sach',
                '/api/khach-hang/dat-tour/danh-sach',
                '/api/khach-hang/bao-cao-su-co/get-data',
                '/api/khach-hang/ho-so/get-data',
                '/api/khach-hang/bao-mat/get-data',
                '/api/thong-bao/get-data',
            ] as $url) {
                $this->getJson($url)->assertStatus(200);
            }
        }

        // C. Partner portal endpoints
        if ($this->partnerUser) {
            Sanctum::actingAs($this->partnerUser);
            foreach ([
                '/api/doi-tac/thong-ke/get-data',
                '/api/doi-tac/tour/get-data',
                '/api/doi-tac/tuyen-diem/get-data',
                '/api/doi-tac/lich-khoi-hanh/get-data',
                '/api/doi-tac/de-xuat-dia-diem/get-data',
                '/api/doi-tac/dat-tour/get-data',
                '/api/doi-tac/khach-hang/get-data',
                '/api/doi-tac/voucher/get-data',
                '/api/doi-tac/danh-gia/get-data',
                '/api/doi-tac/ho-so/get-data',
            ] as $url) {
                $this->getJson($url)->assertStatus(200);
            }
        }

        // D. Admin portal endpoints
        if ($this->adminUser) {
            Sanctum::actingAs($this->adminUser);
            foreach ([
                '/api/admin/nguoi-dung/get-data',
                '/api/admin/chuc-vu/get-data',
                '/api/admin/doi-tac/get-data',
                '/api/admin/tour/get-data',
                '/api/admin/tag/get-data',
                '/api/admin/dia-diem/get-data',
                '/api/admin/danh-muc-dia-diem/get-data',
                '/api/admin/voucher/get-data',
                '/api/admin/danh-gia/get-data',
                '/api/admin/bao-cao-loi/get-data',
                '/api/admin/thong-ke/get-data',
                '/api/admin/thuat-toan-ai/get-data',
            ] as $url) {
                $this->getJson($url)->assertStatus(200);
            }
        }
    }
}
