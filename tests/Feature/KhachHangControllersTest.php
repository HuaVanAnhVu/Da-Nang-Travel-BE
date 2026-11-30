<?php

namespace Tests\Feature;

use App\Models\DiaDiem;
use App\Models\LichKhoiHanh;
use App\Models\NguoiDung;
use App\Models\TourDuLich;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class KhachHangControllersTest extends TestCase
{
    protected ?NguoiDung $customerUser = null;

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

        $this->customerUser = NguoiDung::find(21) ?: NguoiDung::first();
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    public function test_private_customer_routes_require_authentication(): void
    {
        $this->getJson('/api/khach-hang/dat-tour/danh-sach')->assertStatus(200)->assertJsonPath('status', 0);
        $this->getJson('/api/khach-hang/bao-mat/get-data')->assertStatus(200)->assertJsonPath('status', 0);
        $this->getJson('/api/khach-hang/so-thich/get-data')->assertStatus(200)->assertJsonPath('status', 0);
    }

    public function test_public_endpoints_return_expected_structures(): void
    {
        $this->getJson('/api/trang-chu/get-data')
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $poiRes = $this->getJson('/api/khach-hang/dia-diem/get-data')
            ->assertStatus(200)
            ->assertJsonPath('status', 1)
            ->assertJsonStructure([
                'status',
                'data' => ['locations', 'categories', 'districts', 'wards', 'tags', 'favorite_ids'],
            ]);

        $firstPoiId = $poiRes->json('data.locations.0.id') ?: DiaDiem::value('ma_dia_diem');
        if ($firstPoiId) {
            $this->getJson('/api/khach-hang/dia-diem/chi-tiet?id=' . $firstPoiId)
                ->assertStatus(200)
                ->assertJsonPath('status', 1)
                ->assertJsonStructure([
                    'status',
                    'data' => ['poi', 'tags', 'reviews', 'rating_breakdown', 'nearby_pois'],
                ]);
        }

        $this->getJson('/api/khach-hang/tour/get-data')
            ->assertStatus(200)
            ->assertJsonPath('status', 1)
            ->assertJsonStructure(['status', 'data']);

        $this->getJson('/api/khach-hang/danh-gia/get-data')
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $this->getJson('/api/thoi-tiet/get-data')
            ->assertStatus(200)
            ->assertJsonStructure(['success', 'data' => ['current', 'daily']]);

        $this->postJson('/api/khach-hang/lich-trinh/goi-y', [
            'so_ngay' => 3,
            'ngan_sach' => 5000000,
            'phuong_tien' => 'xe_may',
            'nhip_do' => 'vua_phai',
            'so_nguoi' => 2,
        ])->assertStatus(200)
          ->assertJsonPath('status', 1)
          ->assertJsonStructure([
              'status',
              'data' => ['ten_lich_trinh', 'so_ngay', 'tong_chi_phi_du_kien', 'tong_quang_duong_km', 'days'],
          ]);

        $this->postJson('/api/ai/goi-y-lich-trinh', [
            'ngay_khoi_hanh' => '2026-06-16',
            'ngay_ket_thuc' => '2026-06-18',
            'thanh_vien' => 'couple',
            'phuong_tien' => 'bike',
            'ngan_sach' => 5000000,
            'nhip_do' => 'vua_phai',
            'the_so_thich' => ['Biển'],
        ])->assertStatus(200)
          ->assertJsonPath('status', 1);
    }

    public function test_authenticated_customer_favorites_and_preferences(): void
    {
        $this->assertNotNull($this->customerUser);
        Sanctum::actingAs($this->customerUser);

        $this->getJson('/api/khach-hang/dia-diem-yeu-thich/get-data')
            ->assertStatus(200)
            ->assertJsonPath('status', 1)
            ->assertJsonStructure(['status', 'data', 'total']);

        $poiId = DiaDiem::where('trang_thai_duyet', 'da_duyet')->value('ma_dia_diem');
        if ($poiId) {
            $this->postJson('/api/khach-hang/dia-diem-yeu-thich/toggle', ['ma_dia_diem' => $poiId])
                ->assertStatus(200)
                ->assertJsonPath('status', 1);
        }

        $this->getJson('/api/khach-hang/so-thich/get-data')
            ->assertStatus(200)
            ->assertJsonPath('status', 1)
            ->assertJsonStructure(['status', 'data' => ['tags', 'stats']]);

        $this->postJson('/api/khach-hang/so-thich/luu', [
            'preferences' => [
                ['ma_the' => 1, 'muc_do_uu_tien' => 5],
                ['ma_the' => 2, 'muc_do_uu_tien' => 4],
            ],
        ])->assertStatus(200)
          ->assertJsonPath('status', 1);
    }

    public function test_authenticated_customer_tour_booking_and_vouchers(): void
    {
        Sanctum::actingAs($this->customerUser);

        $tour = TourDuLich::where('trang_thai', 1)->first();
        $this->assertNotNull($tour);

        $this->getJson('/api/khach-hang/dat-tour/khoi-tao?ma_tour=' . $tour->ma_tour)
            ->assertStatus(200)
            ->assertJsonPath('status', 1)
            ->assertJsonStructure([
                'status',
                'data' => ['tour', 'schedules', 'vouchers', 'customer'],
            ]);

        $voucher = Voucher::where('trang_thai_kich_hoat', 1)->first();
        if ($voucher) {
            $this->postJson('/api/khach-hang/dat-tour/kiem-tra-voucher', [
                'code' => $voucher->ma_giam_gia,
                'tong_tien' => 5000000,
            ])->assertStatus(200)
              ->assertJsonPath('status', 1)
              ->assertJsonStructure(['status', 'data' => ['ma_voucher', 'so_tien_giam', 'thanh_tien']]);
        }

        $this->getJson('/api/khach-hang/dat-tour/danh-sach')
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $schedule = LichKhoiHanh::where('so_cho_con_lai', '>=', 2)->first();
        if ($schedule) {
            $bookRes = $this->postJson('/api/khach-hang/dat-tour/dat-cho', [
                'ma_lich_khoi_hanh' => $schedule->ma_lich_khoi_hanh,
                'so_nguoi' => 1,
                'danh_sach_khach' => [
                    ['ho_ten' => 'Nguyễn Test', 'so_dien_thoai' => '0905123456', 'loai_khach' => 'nguoi_lon'],
                ],
                'phuong_thuc_thanh_toan' => 'vnpay',
            ])->assertStatus(200)
              ->assertJsonPath('status', 1);

            $maDatTour = $bookRes->json('data.ma_dat_tour');
            if ($maDatTour) {
                $this->postJson('/api/khach-hang/dat-tour/huy-don', [
                    'ma_dat_tour' => $maDatTour,
                    'ly_do_huy' => 'Kiểm thử hủy đơn',
                ])->assertStatus(200)
                  ->assertJsonPath('status', 1);
            }
        }
    }

    public function test_authenticated_customer_itinerary_reports_reviews_and_security(): void
    {
        Sanctum::actingAs($this->customerUser);

        $poiId = DiaDiem::where('trang_thai_duyet', 'da_duyet')->value('ma_dia_diem') ?: 1;
        $saveRes = $this->postJson('/api/khach-hang/lich-trinh/luu', [
            'ten_lich_trinh' => 'Test Itinerary 2N1D',
            'so_ngay' => 2,
            'ngan_sach' => 3000000,
            'so_nguoi' => 2,
            'phuong_tien' => 'xe_may',
            'nhip_do' => 'vua_phai',
            'days' => [
                [
                    'ngay_thu_may' => 1,
                    'stops' => [
                        [
                            'ma_dia_diem' => $poiId,
                            'thu_tu' => 1,
                            'gio_den' => '08:30',
                            'gio_roi' => '10:00',
                            'khoang_cach_km' => 3.2,
                            'chi_phi_uoc_tinh' => 50000,
                            'khoa_diem' => true,
                        ],
                    ],
                ],
            ],
        ])->assertStatus(200)
          ->assertJsonPath('status', 1);

        $planId = $saveRes->json('data.ma_lich_trinh');
        $this->assertNotEmpty($planId);

        $this->getJson('/api/khach-hang/lich-trinh/danh-sach')
            ->assertStatus(200)
            ->assertJsonPath('status', 1)
            ->assertJsonStructure([
                'status',
                'data' => ['mine', 'community', 'preferences', 'stats'],
            ]);

        $this->getJson('/api/khach-hang/lich-trinh/chi-tiet?id=' . $planId)
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $this->postJson('/api/khach-hang/lich-trinh/chia-se', ['ma_lich_trinh' => $planId])
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $this->postJson('/api/khach-hang/lich-trinh/sao-chep', ['ma_lich_trinh' => $planId])
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $this->postJson('/api/khach-hang/lich-trinh/delete', ['ma_lich_trinh' => $planId])
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $this->getJson('/api/khach-hang/bao-cao-su-co/get-data')
            ->assertStatus(200)
            ->assertJsonPath('status', 1)
            ->assertJsonStructure(['status', 'data', 'user', 'recent_items']);

        $this->postJson('/api/khach-hang/bao-cao-su-co/store', [
            'tieu_de' => 'Test report',
            'loai_su_co' => 'Lỗi hiển thị',
            'mo_ta' => 'Kiểm thử báo cáo sự cố khách hàng.',
        ])->assertStatus(200)
          ->assertJsonPath('status', 1);

        $this->getJson('/api/khach-hang/ho-so/get-data')
            ->assertStatus(200)
            ->assertJsonPath('status', 1);

        $this->getJson('/api/khach-hang/bao-mat/get-data')
            ->assertStatus(200)
            ->assertJsonPath('status', 1)
            ->assertJsonStructure(['status', 'data' => ['email', 'ho_va_ten', 'sessions']]);

        // Set known password temporarily inside transaction and verify password change endpoint
        $this->customerUser->update(['mat_khau' => Hash::make('OldPass123!')]);
        $this->postJson('/api/khach-hang/bao-mat/doi-mat-khau', [
            'mat_khau_cu' => 'OldPass123!',
            'mat_khau_moi' => 'NewPass123!',
            'xac_nhan_mat_khau' => 'NewPass123!',
        ])->assertStatus(200)
          ->assertJsonPath('status', 1);
    }
}
