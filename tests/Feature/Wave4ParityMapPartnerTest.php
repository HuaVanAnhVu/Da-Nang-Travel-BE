<?php

namespace Tests\Feature;

use App\Http\Controllers\CauHinhHeThongController;
use App\Models\DanhGia;
use App\Models\DatTour;
use App\Models\HoSoDoiTac;
use App\Models\LichKhoiHanh;
use App\Models\NguoiDung;
use App\Models\TourDuLich;
use App\Models\TuyenDiemTour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class Wave4ParityMapPartnerTest extends TestCase
{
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
        Mail::fake();
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    public function test_partner_tour_booking_actions_and_relationships_return_200_without_server_error(): void
    {
        $doiTac = HoSoDoiTac::where('trang_thai_duyet', 'da_duyet')
            ->where('trang_thai', 1)
            ->whereNotNull('ma_nguoi_dai_dien')
            ->firstOrFail();

        $partnerUser = NguoiDung::findOrFail($doiTac->ma_nguoi_dai_dien);
        Sanctum::actingAs($partnerUser);

        $tour = TourDuLich::where('ma_doi_tac', $doiTac->ma_doi_tac)->first();
        if (!$tour) {
            $tour = TourDuLich::create([
                'ma_doi_tac'       => $doiTac->ma_doi_tac,
                'ten_tour'         => 'Tour Kiểm Thử Đà Nẵng 2N1Đ',
                'so_ngay'          => 2,
                'gia_nguoi_lon'    => 1500000,
                'gia_tre_em'       => 900000,
                'gia_em_be'        => 0,
                'trang_thai_duyet' => 'da_duyet',
                'trang_thai'       => 1,
            ]);
        }

        $lich = LichKhoiHanh::where('ma_tour', $tour->ma_tour)->first();
        if (!$lich) {
            $lich = LichKhoiHanh::create([
                'ma_tour'               => $tour->ma_tour,
                'ngay_khoi_hanh'        => now()->addDays(5)->toDateString(),
                'ngay_ket_thuc_du_kien' => now()->addDays(6)->toDateString(),
                'gio_khoi_hanh'         => '07:30:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 20,
                'trang_thai'            => 'dang_mo',
            ]);
        }

        $customer = NguoiDung::where('ma_nguoi_dung', '!=', $partnerUser->ma_nguoi_dung)->firstOrFail();

        $booking1 = DatTour::create([
            'ma_nguoi_dung'     => $customer->ma_nguoi_dung,
            'ma_lich_khoi_hanh' => $lich->ma_lich_khoi_hanh,
            'so_nguoi'          => 2,
            'tong_tien'         => 3000000,
            'so_tien_giam'      => 0,
            'thanh_tien'        => 3000000,
            'trang_thai'        => 'cho_xac_nhan',
        ]);

        $booking2 = DatTour::create([
            'ma_nguoi_dung'     => $customer->ma_nguoi_dung,
            'ma_lich_khoi_hanh' => $lich->ma_lich_khoi_hanh,
            'so_nguoi'          => 3,
            'tong_tien'         => 4500000,
            'so_tien_giam'      => 0,
            'thanh_tien'        => 4500000,
            'trang_thai'        => 'cho_xac_nhan',
        ]);

        // 1. GET list
        $this->getJson('/api/doi-tac/dat-tour/get-data')
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        // 2. Xác nhận đặt chỗ (kể cả truyền mã có dấu #)
        $this->postJson('/api/doi-tac/dat-tour/xac-nhan', [
            'ma_dat_tour' => '#' . $booking1->ma_dat_tour,
        ])
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $this->assertSame('da_xac_nhan', $booking1->fresh()->trang_thai);

        // 3. Gửi lại vé qua email
        $this->postJson('/api/doi-tac/dat-tour/gui-lai-ve', [
            'ma_dat_tour' => $booking1->ma_dat_tour,
        ])
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        // 4. Quét mã Check-in (với tiền tố ETK-)
        $this->postJson('/api/doi-tac/dat-tour/check-in', [
            'ma_ve' => 'ETK-' . $booking1->ma_dat_tour,
        ])
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $this->assertSame('hoan_thanh', $booking1->fresh()->trang_thai);

        // 5. Từ chối đơn
        $this->postJson('/api/doi-tac/dat-tour/tu-choi', [
            'ma_dat_tour' => $booking2->ma_dat_tour,
            'ly_do'       => 'Đoàn đã kín lịch xe đưa đón.',
        ])
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $this->assertSame('da_huy', $booking2->fresh()->trang_thai);

        // 6. Phê duyệt hoàn tiền
        $this->postJson('/api/doi-tac/dat-tour/hoan-tien', [
            'ma_dat_tour' => $booking2->ma_dat_tour,
        ])
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $this->assertEquals(4500000.0, (float) $booking2->fresh()->so_tien_hoan_lai);

        // 7. Verify whereHas('tour') works cleanly on LichKhoiHanh, DanhGia, TuyenDiemTour
        $this->assertTrue(LichKhoiHanh::where('ma_lich_khoi_hanh', $lich->ma_lich_khoi_hanh)->whereHas('tour')->exists());
        $reviewCount = DanhGia::whereHas('tour', fn($q) => $q->where('ma_doi_tac', $doiTac->ma_doi_tac))->count();
        $stopCount   = TuyenDiemTour::whereHas('tour', fn($q) => $q->where('ma_doi_tac', $doiTac->ma_doi_tac))->count();
        $this->assertGreaterThanOrEqual(0, $reviewCount + $stopCount);
    }

    public function test_place_suggestion_api_returns_both_database_pois_and_live_map_suggestions(): void
    {
        Http::fake([
            'photon.komoot.io/*' => Http::response([
                'features' => [
                    [
                        'geometry'   => ['coordinates' => [108.2248, 16.0684]],
                        'properties' => [
                            'name'    => 'Cộng Cà Phê Bạch Đằng Đặc Biệt',
                            'street'  => '96 Bạch Đằng',
                            'city'    => 'Đà Nẵng',
                            'country' => 'Việt Nam',
                            'type'    => 'cafe',
                        ],
                    ],
                ],
            ], 200),
            'nominatim.openstreetmap.org/*' => Http::response([], 200),
        ]);

        $res = $this->getJson('/api/dia-diem/goi-y-dia-chi?q=' . urlencode('Cầu Rồng'))
            ->assertStatus(200)
            ->assertJsonPath('status', 1)
            ->assertJsonPath('success', true);

        $dbItems  = $res->json('db_items');
        $mapItems = $res->json('map_items');

        $this->assertNotEmpty($dbItems, 'Phải trả về gợi ý khớp từ Database (Cầu Rồng)');
        $this->assertSame('database', $dbItems[0]['source']);
        $this->assertNotEmpty($mapItems, 'Phải trả về gợi ý sổ trực tiếp từ Map API fallback');
        $this->assertSame('map_api', $mapItems[0]['source']);
        $this->assertStringStartsWith('EXT_', $mapItems[0]['ma_dia_diem']);
    }

    public function test_admin_simulate_and_client_optimizer_produce_identical_schedule_and_persist_custom_map_stop(): void
    {
        $ctrl = app(CauHinhHeThongController::class);

        $sharedPayload = [
            'ngay_khoi_hanh'   => '2026-06-15',
            'ngay_ket_thuc'    => '2026-06-16',
            'so_ngay'          => 2,
            'so_nguoi_lon'     => 2,
            'so_tre_em'        => 0,
            'ngan_sach'        => 6500000,
            'phuong_tien'      => 'bike',
            'nhip_do'          => 'vua_phai',
            'selected_poi_ids' => ['POI04', 'EXT_customcafe'],
            'custom_pois'      => [
                [
                    'ma_dia_diem'          => 'EXT_customcafe',
                    'ten_dia_diem'         => 'Không Gian Trà Nghệ Thuật Sông Hàn',
                    'dia_chi'              => '112 Bạch Đằng, Hải Châu, Đà Nẵng',
                    'vi_do'                => 16.0672,
                    'kinh_do'              => 108.2245,
                    'ma_danh_muc'          => 'DM01',
                    'ten_danh_muc'         => 'Gợi ý bản đồ trực tiếp',
                    'gia_tham_khao'        => 65000,
                    'gio_mo_cua'           => '08:00',
                    'gio_dong_cua'         => '21:30',
                    'thoi_luong_tham_quan' => 60,
                ],
            ],
            'ma_diem_xuat_phat' => 'POI04',
            'ma_khach_san_chon' => null,
            'the_so_thich'      => ['Biển đảo', 'Ẩm thực đặc sản'],
        ];

        $adminRes  = $ctrl->simulate(new Request($sharedPayload))->getData(true);
        $clientRes = $ctrl->chayThuatToanKhachHang(new Request($sharedPayload))->getData(true);

        $this->assertTrue((bool) ($adminRes['status'] ?? false));
        $this->assertTrue((bool) ($clientRes['status'] ?? false));

        $adminStops  = array_map(fn($s) => [$s['ngay_thu_may'], $s['ma_dia_diem'], $s['gio_bat_dau'], $s['gio_ket_thuc']], $adminRes['ds_diem_dung']);
        $clientStops = array_map(fn($s) => [$s['ngay_thu_may'], $s['ma_dia_diem'], $s['gio_bat_dau'], $s['gio_ket_thuc']], $clientRes['ds_diem_dung']);

        $this->assertSame($adminStops, $clientStops, 'Admin mô phỏng và Khách hàng chạy thuật toán phải cho kết quả y hệt 100%!');
        $this->assertEquals($adminRes['tong_chi_phi'], $clientRes['tong_chi_phi']);
        $this->assertEquals($adminRes['fitness_tong_the'], $clientRes['fitness_tong_the']);
        $this->assertSame($adminRes['khach_san_chon']['ma_dia_diem'] ?? null, $clientRes['khach_san_chon']['ma_dia_diem'] ?? null);

        $scheduledIds = array_column($clientRes['ds_diem_dung'], 'ma_dia_diem');
        $this->assertContains('EXT_customcafe', $scheduledIds, 'Điểm ghim bản đồ ngoài DB phải được xếp vào lộ trình tối ưu!');

        // Test saving custom map stop in LichTrinhController::luuLichTrinh and reading back
        $customer = NguoiDung::firstOrFail();
        Sanctum::actingAs($customer);

        $saveRes = $this->postJson('/api/khach-hang/lich-trinh/luu', [
            'ten_lich_trinh'       => 'Lịch trình có điểm ghim bản đồ mới',
            'ngay_bat_dau'         => '2026-06-15',
            'ngay_ket_thuc'        => '2026-06-15',
            'so_ngay'              => 1,
            'ngan_sach'            => 2000000,
            'so_nguoi'             => 2,
            'phuong_tien'          => 'bike',
            'nhip_do'              => 'vua_phai',
            'tong_chi_phi_du_kien' => 500000,
            'ti_le_phu_hop'        => 94.5,
            'days'                 => [
                [
                    'ngay_thu_may' => 1,
                    'stops'        => [
                        [
                            'ma_dia_diem'              => 'EXT_newpin99',
                            'ten_dia_diem'             => 'Góc Ngắm Hoàng Hôn Tiên Sa Mới',
                            'dia_chi'                  => 'Bán đảo Sơn Trà, Đà Nẵng',
                            'vi_do'                    => 16.1185,
                            'kinh_do'                  => 108.2512,
                            'ma_danh_muc'              => 'DM01',
                            'gia_tham_khao'            => 0,
                            'gio_den'                  => '16:30',
                            'gio_roi'                  => '18:00',
                            'khoang_cach_km'           => 6.4,
                            'thoi_gian_di_chuyen_phut' => 15,
                            'chi_phi_uoc_tinh'         => 0,
                            'khoa_diem'                => true,
                            'ghi_chu'                  => 'Điểm ghim trực tiếp trên bản đồ',
                        ],
                    ],
                ],
            ],
        ])->assertStatus(200)->assertJsonPath('status', 1);

        $maLichTrinh = $saveRes->json('data.ma_lich_trinh');
        $this->assertNotEmpty($maLichTrinh);

        $detailRes = $this->getJson('/api/khach-hang/lich-trinh/chi-tiet?id=' . $maLichTrinh)
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $savedStopName = $detailRes->json('data.days.0.stops.0.ten_dia_diem');
        $this->assertSame('Góc Ngắm Hoàng Hôn Tiên Sa Mới', $savedStopName);
    }
}
