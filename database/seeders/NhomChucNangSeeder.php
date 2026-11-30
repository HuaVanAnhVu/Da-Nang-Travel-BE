<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhomChucNangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('nhom_chuc_nangs')->insert([
            [
                'ma_nhom_chuc_nang'  => 'NCN01',
                'ten_nhom_chuc_nang' => 'Quản lý Người Dùng & Phân Quyền',
                'mo_ta'              => 'Quản lý thông tin tài khoản người dùng, chức vụ vai trò và phân bổ quyền hệ thống',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 'NCN02',
                'ten_nhom_chuc_nang' => 'Quản lý Đối Tác & Doanh Nghiệp',
                'mo_ta'              => 'Thẩm định hồ sơ doanh nghiệp, phê duyệt pháp lý và quản lý trạng thái đối tác',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 'NCN03',
                'ten_nhom_chuc_nang' => 'Quản lý Tour Du Lịch',
                'mo_ta'              => 'Tạo, cập nhật, phê duyệt, đóng mở bán và kiểm soát chương trình tour',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 'NCN04',
                'ten_nhom_chuc_nang' => 'Quản lý Điểm Đến & Địa Danh (POI)',
                'mo_ta'              => 'Quản lý kho dữ liệu tọa độ, địa điểm du lịch văn hóa, danh thắng và ẩm thực',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 'NCN05',
                'ten_nhom_chuc_nang' => 'Quản lý Đặt Tour & Đơn Hàng',
                'mo_ta'              => 'Theo dõi đặt tour, xác nhận đơn, hủy đơn, hoàn tiền và xuất hóa đơn dịch vụ',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 'NCN06',
                'ten_nhom_chuc_nang' => 'Quản lý Voucher & Khuyến Mãi',
                'mo_ta'              => 'Phát hành mã giảm giá, cấu hình chương trình ưu đãi và chiến dịch marketing',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 'NCN07',
                'ten_nhom_chuc_nang' => 'Kiểm Duyệt & Đánh Giá',
                'mo_ta'              => 'Kiểm duyệt nhận xét, phát hiện spam, lọc nội dung xấu và xử lý báo cáo vi phạm',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 'NCN08',
                'ten_nhom_chuc_nang' => 'Thống Kê & Báo Cáo Tài Chính',
                'mo_ta'              => 'Báo cáo tổng quan doanh thu, tăng trưởng đơn hàng, hoa hồng đối tác và xuất Excel',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 'NCN09',
                'ten_nhom_chuc_nang' => 'Cấu Hình Hệ Thống & AI',
                'mo_ta'              => 'Thiết lập tham số thuật toán gợi ý AI Planner, cổng thanh toán và nhật ký hệ thống',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
        ]);
    }
}
