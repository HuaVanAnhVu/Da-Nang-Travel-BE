<?php

namespace Tests\Feature;

use App\Models\DanhGia;
use App\Models\DatTour;
use App\Models\DiaDiem;
use App\Models\HoSoDoiTac;
use App\Models\LichKhoiHanh;
use App\Models\NguoiDung;
use App\Models\TourDuLich;
use App\Models\TuyenDiemTour;
use App\Models\Voucher;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DoiTacModularControllersTest extends TestCase
{
    protected ?NguoiDung $partnerUser;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'kltnt_12',
            'database.connections.mysql.username' => 'root',
            'database.connections.mysql.password' => '',
        ]);

        $this->partnerUser = NguoiDung::find('ND11');
        if ($this->partnerUser) {
            Sanctum::actingAs($this->partnerUser);
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // 1. Thống Kê
    // ─────────────────────────────────────────────────────────────────
    public function test_thong_ke_get_data(): void
    {
        $response = $this->getJson('/api/doi-tac/thong-ke/get-data');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'message',
            'data' => [
                'doi_tac',
                'kpi' => [
                    'tong_luot_xem',
                    'de_xuat_ai',
                    'don_dat_thanh_cong',
                    'tong_doanh_thu',
                    'tong_so_khach',
                ],
                'bieu_do',
                'top_tours',
                'danh_gia_gan_day',
            ],
        ]);
        $this->assertEquals(1, $response->json('status'));
    }

    // ─────────────────────────────────────────────────────────────────
    // 2. Quản Lý Tour Du Lịch
    // ─────────────────────────────────────────────────────────────────
    public function test_tour_get_data(): void
    {
        $response = $this->getJson('/api/doi-tac/tour/get-data');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));
        $this->assertIsArray($response->json('data'));
    }

    public function test_tour_store_validation_failure(): void
    {
        $response = $this->postJson('/api/doi-tac/tour/store', []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['ten_tour']);
    }

    public function test_tour_crud_cycle(): void
    {
        // Store
        $storeResponse = $this->postJson('/api/doi-tac/tour/store', [
            'ten_tour'      => 'Tour Test Modular Controller',
            'gia_nguoi_lon' => 1200000,
            'so_ngay'       => 2,
        ]);
        $storeResponse->assertStatus(200);
        $this->assertEquals(1, $storeResponse->json('status'));
        $tourId = $storeResponse->json('data.ma_tour');
        $this->assertNotNull($tourId);

        // Update
        $updateResponse = $this->postJson('/api/doi-tac/tour/update', [
            'ma_tour'       => $tourId,
            'ten_tour'      => 'Tour Test Modular Controller (Updated)',
            'gia_nguoi_lon' => 1350000,
        ]);
        $updateResponse->assertStatus(200);
        $this->assertEquals(1, $updateResponse->json('status'));

        // Change Status
        $statusResponse = $this->postJson('/api/doi-tac/tour/change-status', [
            'ma_tour' => $tourId,
        ]);
        $statusResponse->assertStatus(200);
        $this->assertEquals(1, $statusResponse->json('status'));

        // Delete
        $deleteResponse = $this->postJson('/api/doi-tac/tour/delete', [
            'ma_tour' => $tourId,
        ]);
        $deleteResponse->assertStatus(200);
        $this->assertEquals(1, $deleteResponse->json('status'));

        // Clean up from DB
        TourDuLich::where('ma_tour', $tourId)->forceDelete();
    }

    // ─────────────────────────────────────────────────────────────────
    // 3. Tuyến Điểm
    // ─────────────────────────────────────────────────────────────────
    public function test_tuyen_diem_get_data(): void
    {
        $response = $this->getJson('/api/doi-tac/tuyen-diem/get-data');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));
        $this->assertArrayHasKey('tours', $response->json('data'));
        $this->assertArrayHasKey('stops', $response->json('data'));
    }

    public function test_tuyen_diem_store_validation_failure(): void
    {
        $response = $this->postJson('/api/doi-tac/tuyen-diem/store', []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['ma_tour', 'ma_dia_diem']);
    }

    public function test_tuyen_diem_store_and_delete(): void
    {
        $doiTac = HoSoDoiTac::where('ma_nguoi_dai_dien', $this->partnerUser->ma_nguoi_dung)->first();
        $this->assertNotNull($doiTac);

        $tour = TourDuLich::where('ma_doi_tac', $doiTac->ma_doi_tac)->first();
        if (!$tour) {
            $tour = TourDuLich::create([
                'ma_doi_tac'     => $doiTac->ma_doi_tac,
                'ten_tour'       => 'Tour Test Tuyen Diem ' . rand(100, 999),
                'gia_goc'        => 1000000,
                'gia_khuyen_mai' => 800000,
                'so_ngay'        => 1,
                'trang_thai'     => 1,
            ]);
        }
        $this->assertNotNull($tour);

        $existingDiaDiemIds = TuyenDiemTour::where('ma_tour', $tour->ma_tour)->pluck('ma_dia_diem')->toArray();
        $place = DiaDiem::whereNotIn('ma_dia_diem', $existingDiaDiemIds)->first();
        if (!$place) {
            $place = DiaDiem::create([
                'ten_dia_diem' => 'Điểm dừng mới test ' . rand(100, 999),
                'ma_danh_muc'  => 1,
                'dia_chi'      => 'Đà Nẵng',
            ]);
        }

        $storeResponse = $this->postJson('/api/doi-tac/tuyen-diem/store', [
            'ma_tour'     => $tour->ma_tour,
            'ma_dia_diem' => $place->ma_dia_diem,
        ]);
        $storeResponse->assertStatus(200);
        $this->assertEquals(1, $storeResponse->json('status'));
        $tuyenDiemId = $storeResponse->json('data.id');

        $deleteResponse = $this->postJson('/api/doi-tac/tuyen-diem/delete', [
            'id' => $tuyenDiemId,
        ]);
        $deleteResponse->assertStatus(200);
        $this->assertEquals(1, $deleteResponse->json('status'));
    }

    // ─────────────────────────────────────────────────────────────────
    // 4. Lịch Khởi Hành
    // ─────────────────────────────────────────────────────────────────
    public function test_lich_khoi_hanh_get_data(): void
    {
        $response = $this->getJson('/api/doi-tac/lich-khoi-hanh/get-data');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));
        $this->assertArrayHasKey('data', $response->json());
        $this->assertArrayHasKey('tours', $response->json());
    }

    public function test_lich_khoi_hanh_store_validation_failure(): void
    {
        $response = $this->postJson('/api/doi-tac/lich-khoi-hanh/store', []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['ma_tour', 'ngay_khoi_hanh']);
    }

    public function test_lich_khoi_hanh_crud_cycle(): void
    {
        $tour = TourDuLich::where('ma_doi_tac', 'DT01')->first() ?? TourDuLich::first();
        $this->assertNotNull($tour);

        $randDays = rand(60, 200);
        $testDate = date('Y-m-d', strtotime("+$randDays days"));
        $testTime = sprintf('%02d:%02d', rand(6, 11), rand(10, 50));
        LichKhoiHanh::where('ma_tour', $tour->ma_tour)
            ->where('ngay_khoi_hanh', $testDate)
            ->where('gio_khoi_hanh', $testTime)
            ->delete();

        // Store
        $storeResponse = $this->postJson('/api/doi-tac/lich-khoi-hanh/store', [
            'ma_tour'        => $tour->ma_tour,
            'ngay_khoi_hanh' => $testDate,
            'gio_khoi_hanh'  => $testTime,
            'tong_so_cho'    => 25,
            'trang_thai'     => 1,
        ]);
        $storeResponse->assertStatus(200);
        $this->assertEquals(1, $storeResponse->json('status'));
        $lichId = $storeResponse->json('data.ma_lich_khoi_hanh');

        // Update
        $updateResponse = $this->postJson('/api/doi-tac/lich-khoi-hanh/update', [
            'ma_lich_khoi_hanh' => $lichId,
            'tong_so_cho'       => 30,
            'trang_thai'        => 'mo_ban',
        ]);
        $updateResponse->assertStatus(200);
        $this->assertEquals(1, $updateResponse->json('status'));

        // Delete
        $deleteResponse = $this->postJson('/api/doi-tac/lich-khoi-hanh/delete', [
            'ma_lich_khoi_hanh' => $lichId,
        ]);
        $deleteResponse->assertStatus(200);
        $this->assertEquals(1, $deleteResponse->json('status'));
    }

    // ─────────────────────────────────────────────────────────────────
    // 5. Đề Xuất Địa Điểm
    // ─────────────────────────────────────────────────────────────────
    public function test_de_xuat_dia_diem_get_data(): void
    {
        $response = $this->getJson('/api/doi-tac/de-xuat-dia-diem/get-data');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));
        $this->assertArrayHasKey('data', $response->json());
        $this->assertArrayHasKey('danh_mucs', $response->json());
    }

    public function test_de_xuat_dia_diem_store_validation_failure(): void
    {
        $response = $this->postJson('/api/doi-tac/de-xuat-dia-diem/store', []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['ten_dia_diem']);
    }

    public function test_de_xuat_dia_diem_store_success(): void
    {
        $storeResponse = $this->postJson('/api/doi-tac/de-xuat-dia-diem/store', [
            'ten_dia_diem' => 'Địa Điểm Test Modular Controller',
            'dia_chi'      => 'Sơn Trà, Đà Nẵng',
            'vi_do'        => 16.08,
            'kinh_do'      => 108.24,
        ]);
        $storeResponse->assertStatus(200);
        $this->assertEquals(1, $storeResponse->json('status'));
        $placeId = $storeResponse->json('data.ma_dia_diem');

        // Cleanup
        DiaDiem::where('ma_dia_diem', $placeId)->delete();
    }

    // ─────────────────────────────────────────────────────────────────
    // 6. Xử Lý Đặt Tour & QR Check-in
    // ─────────────────────────────────────────────────────────────────
    public function test_dat_tour_get_data(): void
    {
        $response = $this->getJson('/api/doi-tac/dat-tour/get-data');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));
        $this->assertIsArray($response->json('data'));
    }

    public function test_dat_tour_xac_nhan_validation_failure(): void
    {
        $response = $this->postJson('/api/doi-tac/dat-tour/xac-nhan', []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['ma_dat_tour']);
    }

    public function test_dat_tour_check_in_validation_failure(): void
    {
        $response = $this->postJson('/api/doi-tac/dat-tour/check-in', []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['code']);
    }

    public function test_dat_tour_check_in_not_found(): void
    {
        $response = $this->postJson('/api/doi-tac/dat-tour/check-in', [
            'code' => 'NON_EXISTENT_QR_CODE_XYZ',
        ]);
        $response->assertStatus(200);
        $this->assertEquals(0, $response->json('status'));
    }

    // ─────────────────────────────────────────────────────────────────
    // 7. Khách Hàng CRM
    // ─────────────────────────────────────────────────────────────────
    public function test_khach_hang_get_data(): void
    {
        $response = $this->getJson('/api/doi-tac/khach-hang/get-data');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));
        $this->assertIsArray($response->json('data'));
    }

    // ─────────────────────────────────────────────────────────────────
    // 8. Voucher & Khuyến Mãi
    // ─────────────────────────────────────────────────────────────────
    public function test_voucher_get_data(): void
    {
        $response = $this->getJson('/api/doi-tac/voucher/get-data');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));
        $this->assertIsArray($response->json('data'));
    }

    public function test_voucher_store_validation_failure(): void
    {
        $response = $this->postJson('/api/doi-tac/voucher/store', []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['ma_giam_gia']);
    }

    public function test_voucher_crud_cycle(): void
    {
        $randomCode = 'VCMOD' . rand(10000, 99999);
        $storeResponse = $this->postJson('/api/doi-tac/voucher/store', [
            'ma_giam_gia'   => $randomCode,
            'loai_giam_gia' => 'phan_tram',
            'gia_tri_giam'  => 10,
        ]);
        $storeResponse->assertStatus(200);
        $this->assertEquals(1, $storeResponse->json('status'));
        $voucherId = $storeResponse->json('data.ma_voucher');

        // Change status
        $statusResponse = $this->postJson('/api/doi-tac/voucher/change-status', [
            'ma_voucher' => $voucherId,
        ]);
        $statusResponse->assertStatus(200);
        $this->assertEquals(1, $statusResponse->json('status'));

        // Delete
        $deleteResponse = $this->postJson('/api/doi-tac/voucher/delete', [
            'ma_voucher' => $voucherId,
        ]);
        $deleteResponse->assertStatus(200);
        $this->assertEquals(1, $deleteResponse->json('status'));

        // Cleanup
        Voucher::where('ma_voucher', $voucherId)->forceDelete();
    }

    // ─────────────────────────────────────────────────────────────────
    // 9. Đánh Giá
    // ─────────────────────────────────────────────────────────────────
    public function test_danh_gia_get_data(): void
    {
        $response = $this->getJson('/api/doi-tac/danh-gia/get-data');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));
        $this->assertIsArray($response->json('data'));
    }

    public function test_danh_gia_phan_hoi_validation_failure(): void
    {
        $response = $this->postJson('/api/doi-tac/danh-gia/phan-hoi', []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['ma_danh_gia', 'phan_hoi']);
    }

    public function test_danh_gia_phan_hoi_success(): void
    {
        $review = DanhGia::whereHas('tour', function ($q) {
            $q->where('ma_doi_tac', 'DT01');
        })->first();

        if (!$review) {
            $tour = TourDuLich::where('ma_doi_tac', 'DT01')->first();
            $review = DanhGia::create([
                'ma_nguoi_dung' => 21,
                'ma_tour'       => $tour ? $tour->ma_tour : 1,
                'so_sao'        => 5,
                'noi_dung'      => 'Đánh giá thử nghiệm',
                'trang_thai'    => 'hien_thi',
            ]);
        }

        if ($review) {
            $response = $this->postJson('/api/doi-tac/danh-gia/phan-hoi', [
                'ma_danh_gia' => $review->ma_danh_gia,
                'phan_hoi'    => 'Cảm ơn quý khách đã gửi đánh giá tuyệt vời!',
            ]);
            $response->assertStatus(200);
            $this->assertEquals(1, $response->json('status'));
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // 10. Hồ Sơ Doanh Nghiệp
    // ─────────────────────────────────────────────────────────────────
    public function test_ho_so_get_data(): void
    {
        $response = $this->getJson('/api/doi-tac/ho-so/get-data');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));
        $this->assertArrayHasKey('ten_cong_ty', $response->json('data'));
    }

    public function test_ho_so_update_validation_failure(): void
    {
        $response = $this->postJson('/api/doi-tac/ho-so/update', [
            'ten_cong_ty' => '',
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['ten_cong_ty']);
    }

    public function test_ho_so_update_success(): void
    {
        $doiTac = HoSoDoiTac::first();
        $this->assertNotNull($doiTac);
        $originalName = $doiTac->ten_cong_ty;

        $response = $this->postJson('/api/doi-tac/ho-so/update', [
            'ten_cong_ty' => 'Danang Explorer Refactored Corp',
            'dia_chi'     => '123 Bạch Đằng, Đà Nẵng',
        ]);
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));

        // Restore original name
        $doiTac->ten_cong_ty = $originalName;
        $doiTac->save();
    }

    // ─────────────────────────────────────────────────────────────────
    // 11. Tài Khoản & Bảo Mật
    // ─────────────────────────────────────────────────────────────────
    public function test_tai_khoan_get_data(): void
    {
        $response = $this->getJson('/api/doi-tac/tai-khoan/get-data');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));
        $this->assertArrayHasKey('user', $response->json('data'));
        $this->assertArrayHasKey('bao_mat', $response->json('data'));
    }

    public function test_doi_mat_khau_validation_failure(): void
    {
        $response = $this->postJson('/api/doi-tac/tai-khoan/doi-mat-khau', [
            'current_password' => '123456',
            'new_password'     => '123',
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['new_password']);
    }

    public function test_update_profile_validation_failure(): void
    {
        $response = $this->postJson('/api/doi-tac/tai-khoan/update-profile', [
            'ho_va_ten' => '',
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['ho_va_ten']);
    }

    public function test_update_profile_success(): void
    {
        $response = $this->postJson('/api/doi-tac/tai-khoan/update-profile', [
            'ho_va_ten'     => 'Đối Tác Thử Nghiệm',
            'so_dien_thoai' => '0905123456',
            'dia_chi'       => 'Hải Châu, Đà Nẵng',
        ]);
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('status'));
    }

    // ─────────────────────────────────────────────────────────────────
    // 12. Security & Multi-Tenant Authorization Tests
    // ─────────────────────────────────────────────────────────────────
    public function test_unauthenticated_request_blocked(): void
    {
        $this->app['auth']->forgetGuards();

        $response = $this->getJson('/api/doi-tac/thong-ke/get-data');
        $response->assertStatus(200);
        $this->assertEquals(0, $response->json('status'));
        $this->assertStringContainsString('đăng nhập', $response->json('message'));
    }

    public function test_non_partner_customer_blocked(): void
    {
        $customer = NguoiDung::find('ND21');
        $this->assertNotNull($customer);
        Sanctum::actingAs($customer);

        $response = $this->getJson('/api/doi-tac/thong-ke/get-data');
        $response->assertStatus(200);
        $this->assertEquals(0, $response->json('status'));
        $this->assertStringContainsString('không có quyền', $response->json('message'));

        $customerResponse = $this->getJson('/api/doi-tac/khach-hang/get-data');
        $customerResponse->assertStatus(200);
        $this->assertEquals(0, $customerResponse->json('status'));

        $tourResponse = $this->getJson('/api/doi-tac/tour/get-data');
        $tourResponse->assertStatus(200);
        $this->assertEquals(0, $tourResponse->json('status'));
    }

    public function test_cross_partner_tenant_isolation_tour(): void
    {
        $partner1Tour = TourDuLich::where('ma_doi_tac', 'DT01')->first();
        $this->assertNotNull($partner1Tour);

        // Chuyển sang danh tính Đối tác 2 (NguoiDung ID 12)
        $partner2 = NguoiDung::find('ND12');
        $this->assertNotNull($partner2);
        Sanctum::actingAs($partner2);

        // Đối tác 2 cố gắng sửa thông tin tour của Đối tác 1
        $updateResponse = $this->postJson('/api/doi-tac/tour/update', [
            'ma_tour'  => $partner1Tour->ma_tour,
            'ten_tour' => 'Hacked Tour By Partner 2',
        ]);
        $updateResponse->assertStatus(200);
        $this->assertEquals(0, $updateResponse->json('status'));

        // Đối tác 2 cố gắng đổi trạng thái tour của Đối tác 1
        $statusResponse = $this->postJson('/api/doi-tac/tour/change-status', [
            'ma_tour' => $partner1Tour->ma_tour,
        ]);
        $statusResponse->assertStatus(200);
        $this->assertEquals(0, $statusResponse->json('status'));

        // Đối tác 2 cố gắng xóa tour của Đối tác 1
        $deleteResponse = $this->postJson('/api/doi-tac/tour/delete', [
            'ma_tour' => $partner1Tour->ma_tour,
        ]);
        $deleteResponse->assertStatus(200);
        $this->assertEquals(0, $deleteResponse->json('status'));

        // Xác minh tour Đối tác 1 vẫn nguyên vẹn
        $checkTour = TourDuLich::find($partner1Tour->ma_tour);
        $this->assertNotNull($checkTour);
        $this->assertNotEquals('Hacked Tour By Partner 2', $checkTour->ten_tour);
    }

    public function test_cross_partner_tenant_isolation_voucher(): void
    {
        // Đối tác 1 tạo voucher
        Sanctum::actingAs($this->partnerUser);
        $voucherCode = 'VCTENANT' . rand(1000, 9999);
        $storeResponse = $this->postJson('/api/doi-tac/voucher/store', [
            'ma_giam_gia'   => $voucherCode,
            'loai_giam_gia' => 'phan_tram',
            'gia_tri_giam'  => 20,
        ]);
        $storeResponse->assertStatus(200);
        $this->assertEquals(1, $storeResponse->json('status'));
        $voucherId = $storeResponse->json('data.ma_voucher');

        // Chuyển sang Đối tác 2
        $partner2 = NguoiDung::find('ND12');
        $this->assertNotNull($partner2);
        Sanctum::actingAs($partner2);

        // Đối tác 2 cố gắng đổi trạng thái voucher của Đối tác 1
        $statusResponse = $this->postJson('/api/doi-tac/voucher/change-status', [
            'ma_voucher' => $voucherId,
        ]);
        $statusResponse->assertStatus(200);
        $this->assertEquals(0, $statusResponse->json('status'));

        // Đối tác 2 cố gắng xóa voucher của Đối tác 1
        $deleteResponse = $this->postJson('/api/doi-tac/voucher/delete', [
            'ma_voucher' => $voucherId,
        ]);
        $deleteResponse->assertStatus(200);
        $this->assertEquals(0, $deleteResponse->json('status'));

        // Dọn dẹp voucher
        Sanctum::actingAs($this->partnerUser);
        Voucher::where('ma_voucher', $voucherId)->forceDelete();
    }

    public function test_cross_partner_tenant_isolation_dat_tour(): void
    {
        $order = DatTour::whereHas('tour', function ($q) {
            $q->where('ma_doi_tac', 'DT01');
        })->first();
        $this->assertNotNull($order);

        // Chuyển sang Đối tác 2
        $partner2 = NguoiDung::find('ND12');
        $this->assertNotNull($partner2);
        Sanctum::actingAs($partner2);

        // Đối tác 2 cố gắng xác nhận đơn của Đối tác 1
        $confirmResponse = $this->postJson('/api/doi-tac/dat-tour/xac-nhan', [
            'ma_dat_tour' => $order->ma_dat_tour,
        ]);
        $confirmResponse->assertStatus(200);
        $this->assertEquals(0, $confirmResponse->json('status'));

        // Đối tác 2 cố gắng từ chối đơn của Đối tác 1
        $rejectResponse = $this->postJson('/api/doi-tac/dat-tour/tu-choi', [
            'ma_dat_tour' => $order->ma_dat_tour,
            'ly_do'       => 'Trộm quyền từ chối của đối tác khác',
        ]);
        $rejectResponse->assertStatus(200);
        $this->assertEquals(0, $rejectResponse->json('status'));

        // Đối tác 2 cố gắng check-in mã vé của Đối tác 1
        $checkInResponse = $this->postJson('/api/doi-tac/dat-tour/check-in', [
            'code' => $order->ma_dat_tour,
        ]);
        $checkInResponse->assertStatus(200);
        $this->assertEquals(0, $checkInResponse->json('status'));
    }

    public function test_cross_partner_tenant_isolation_lich_khoi_hanh(): void
    {
        $partner1Tour = TourDuLich::where('ma_doi_tac', 'DT01')->first();
        $this->assertNotNull($partner1Tour);

        // Chuyển sang Đối tác 2
        $partner2 = NguoiDung::find('ND12');
        $this->assertNotNull($partner2);
        Sanctum::actingAs($partner2);

        // Đối tác 2 cố gắng tạo lịch khởi hành trên tour của Đối tác 1
        $storeResponse = $this->postJson('/api/doi-tac/lich-khoi-hanh/store', [
            'ma_tour'        => $partner1Tour->ma_tour,
            'ngay_khoi_hanh' => date('Y-m-d', strtotime('+40 days')),
            'gio_khoi_hanh'  => '08:00',
            'tong_so_cho'    => 20,
        ]);
        $storeResponse->assertStatus(200);
        $this->assertEquals(0, $storeResponse->json('status'));

        $schedule = LichKhoiHanh::where('ma_tour', $partner1Tour->ma_tour)->first();
        if ($schedule) {
            // Đối tác 2 cố gắng cập nhật lịch của Đối tác 1
            $updateResponse = $this->postJson('/api/doi-tac/lich-khoi-hanh/update', [
                'ma_lich_khoi_hanh' => $schedule->ma_lich_khoi_hanh,
                'tong_so_cho'       => 50,
            ]);
            $updateResponse->assertStatus(200);
            $this->assertEquals(0, $updateResponse->json('status'));

            // Đối tác 2 cố gắng xóa lịch của Đối tác 1
            $deleteResponse = $this->postJson('/api/doi-tac/lich-khoi-hanh/delete', [
                'ma_lich_khoi_hanh' => $schedule->ma_lich_khoi_hanh,
            ]);
            $deleteResponse->assertStatus(200);
            $this->assertEquals(0, $deleteResponse->json('status'));
        }
    }

    public function test_cross_partner_tenant_isolation_tuyen_diem(): void
    {
        $partner1Tour = TourDuLich::where('ma_doi_tac', 'DT01')->first();
        $this->assertNotNull($partner1Tour);

        // Chuyển sang Đối tác 2
        $partner2 = NguoiDung::find('ND12');
        $this->assertNotNull($partner2);
        Sanctum::actingAs($partner2);

        // Đối tác 2 cố gắng thêm điểm dừng vào tour của Đối tác 1
        $storeResponse = $this->postJson('/api/doi-tac/tuyen-diem/store', [
            'ma_tour'     => $partner1Tour->ma_tour,
            'ma_dia_diem' => DiaDiem::value('ma_dia_diem'),
        ]);
        $storeResponse->assertStatus(200);
        $this->assertEquals(0, $storeResponse->json('status'));

        $stop = TuyenDiemTour::where('ma_tour', $partner1Tour->ma_tour)->first();
        if ($stop) {
            // Đối tác 2 cố gắng xóa điểm dừng của tour Đối tác 1
            $deleteResponse = $this->postJson('/api/doi-tac/tuyen-diem/delete', [
                'id' => $stop->id,
            ]);
            $deleteResponse->assertStatus(200);
            $this->assertEquals(0, $deleteResponse->json('status'));
        }
    }
}
