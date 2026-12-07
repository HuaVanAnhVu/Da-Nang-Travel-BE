<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class XaPhuongSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa sạch các xã phường ngoài phạm vi Quảng Nam - Đà Nẵng
        DB::table('xa_phuongs')->whereIn('ma_tinh', ['68', '79'])->delete();

        $xaPhuongs = [
            // ========================================================
            // I. THÀNH PHỐ ĐÀ NẴNG (MÃ TỈNH: 48)
            // ========================================================

            // 1. Quận Hải Châu (490)
            ['ma_xa' => '20188', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Thuận Phước', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20192', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Thạch Thang', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20195', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Hải Châu 1', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20198', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Hải Châu 2', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20200', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Thanh Bình', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20201', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Phước Ninh', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20202', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Hòa Thuận Tây', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20203', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Hòa Thuận Đông', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20204', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Nam Dương', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20205', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Bình Hiên', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20206', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Bình Thuận', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20207', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Hòa Cường Bắc', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20208', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Hòa Cường Nam', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // 2. Quận Thanh Khê (491)
            ['ma_xa' => '20225', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Tam Thuận', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20226', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Thanh Khê Tây', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20227', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Thanh Khê Đông', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20228', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Xuân Hà', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20229', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Tân Chính', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20230', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Chính Gián', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20231', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Vĩnh Trung', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20232', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Thạc Gián', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20233', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường An Khê', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20234', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Hòa Khê', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // 3. Quận Sơn Trà (492)
            ['ma_xa' => '20197', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường Thọ Quang', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20210', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường Nại Hiên Đông', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20211', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường Mân Thái', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20212', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường An Hải Bắc', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20213', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường Phước Mỹ', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20214', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường An Hải Tây', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20216', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường An Hải Đông', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // 4. Quận Ngũ Hành Sơn (493)
            ['ma_xa' => '20215', 'ma_tinh' => '48', 'ma_huyen' => '493', 'ten_xa' => 'Phường Mỹ An', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20218', 'ma_tinh' => '48', 'ma_huyen' => '493', 'ten_xa' => 'Phường Khuê Mỹ', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20219', 'ma_tinh' => '48', 'ma_huyen' => '493', 'ten_xa' => 'Phường Hoà Quý', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20220', 'ma_tinh' => '48', 'ma_huyen' => '493', 'ten_xa' => 'Phường Hòa Hải', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // 5. Quận Liên Chiểu (494)
            ['ma_xa' => '20221', 'ma_tinh' => '48', 'ma_huyen' => '494', 'ten_xa' => 'Phường Hòa Hiệp Bắc', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20222', 'ma_tinh' => '48', 'ma_huyen' => '494', 'ten_xa' => 'Phường Hòa Hiệp Nam', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20223', 'ma_tinh' => '48', 'ma_huyen' => '494', 'ten_xa' => 'Phường Hòa Khánh Bắc', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20224', 'ma_tinh' => '48', 'ma_huyen' => '494', 'ten_xa' => 'Phường Hòa Khánh Nam', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20235', 'ma_tinh' => '48', 'ma_huyen' => '494', 'ten_xa' => 'Phường Hòa Minh', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // 6. Quận Cẩm Lệ (495)
            ['ma_xa' => '20236', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Khuê Trung', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20237', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Hòa Phát', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20238', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Hòa An', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20239', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Hòa Thọ Tây', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20240', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Hòa Thọ Đông', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20241', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Hòa Xuân', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // 7. Huyện Hòa Vang (497)
            ['ma_xa' => '20242', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Bắc', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20243', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Liên', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20245', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Ninh', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20246', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Sơn', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20247', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Nhơn', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20248', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Phú', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20249', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Phong', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20250', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Châu', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20251', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Tiến', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20252', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Khương', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20253', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Phước', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 8. Huyện Hoàng Sa (498)
            ['ma_xa' => '20254', 'ma_tinh' => '48', 'ma_huyen' => '498', 'ten_xa' => 'Huyện đảo Hoàng Sa', 'loai_don_vi' => 'dac_khu', 'dang_hoat_dong' => 1],


            // ========================================================
            // II. TỈNH QUẢNG NAM (MÃ TỈNH: 49)
            // ========================================================

            // 1. Thành phố Hội An (503)
            ['ma_xa' => '20530', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Phường Minh An (Phố Cổ)', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20531', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Phường Cẩm Phô', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20532', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Phường Sơn Phong', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20533', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Phường Cẩm Châu', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20534', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Phường Cẩm An (Biển An Bàng)', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20535', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Xã Cẩm Thanh (Rừng dừa Bảy Mẫu)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20536', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Phường Cửa Đại', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20537', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Phường Tân An', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20538', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Phường Thanh Hà (Làng gốm)', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20539', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Phường Cẩm Nam', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20540', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Xã Cẩm Hà (Làng rau Trà Quế)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20541', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Xã Cẩm Kim (Làng mộc Kim Bồng)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20542', 'ma_tinh' => '49', 'ma_huyen' => '503', 'ten_xa' => 'Xã Tân Hiệp (Cù Lao Chàm)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 2. Thành phố Tam Kỳ (502)
            ['ma_xa' => '20501', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Phường An Mỹ', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20502', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Phường An Xuân', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20503', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Phường An Sơn', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20504', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Phường Hòa Hương', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20505', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Phường Phước Hòa', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20506', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Phường An Phú', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20507', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Phường Tân Thạnh', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20508', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Phường Trường Xuân', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20509', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Xã Tam Thanh (Làng bích họa)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20510', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Xã Tam Thăng', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20511', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Xã Tam Ngọc', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20512', 'ma_tinh' => '49', 'ma_huyen' => '502', 'ten_xa' => 'Xã Tam Phú', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 3. Thị xã Điện Bàn (507)
            ['ma_xa' => '20550', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Phường Vĩnh Điện', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20551', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Phường Điện Ngọc', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20552', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Phường Điện Nam Bắc', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20553', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Phường Điện Nam Trung', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20554', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Phường Điện Nam Đông', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20555', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Phường Điện Dương (Biển Hà My)', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20556', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Xã Điện Phương (Đúc đồng Phước Kiều)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20557', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Xã Điện Minh', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20558', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Xã Điện Quang', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20559', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Xã Điện Thắng Bắc', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20560', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Xã Điện Thắng Trung', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20561', 'ma_tinh' => '49', 'ma_huyen' => '507', 'ten_xa' => 'Xã Điện Thắng Nam', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 4. Huyện Duy Xuyên (508)
            ['ma_xa' => '20570', 'ma_tinh' => '49', 'ma_huyen' => '508', 'ten_xa' => 'Thị trấn Nam Phước', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20571', 'ma_tinh' => '49', 'ma_huyen' => '508', 'ten_xa' => 'Xã Duy Phú (Thánh địa Mỹ Sơn)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20572', 'ma_tinh' => '49', 'ma_huyen' => '508', 'ten_xa' => 'Xã Duy Hòa', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20573', 'ma_tinh' => '49', 'ma_huyen' => '508', 'ten_xa' => 'Xã Duy Châu', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20574', 'ma_tinh' => '49', 'ma_huyen' => '508', 'ten_xa' => 'Xã Duy Trinh', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20575', 'ma_tinh' => '49', 'ma_huyen' => '508', 'ten_xa' => 'Xã Duy Sơn', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20576', 'ma_tinh' => '49', 'ma_huyen' => '508', 'ten_xa' => 'Xã Duy Nghĩa', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20577', 'ma_tinh' => '49', 'ma_huyen' => '508', 'ten_xa' => 'Xã Duy Hải', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 5. Huyện Thăng Bình (513)
            ['ma_xa' => '20600', 'ma_tinh' => '49', 'ma_huyen' => '513', 'ten_xa' => 'Thị trấn Hà Lam', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20601', 'ma_tinh' => '49', 'ma_huyen' => '513', 'ten_xa' => 'Xã Bình Dương (VinWonders Nam Hội An)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20602', 'ma_tinh' => '49', 'ma_huyen' => '513', 'ten_xa' => 'Xã Bình Minh (Biển Bình Minh)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20603', 'ma_tinh' => '49', 'ma_huyen' => '513', 'ten_xa' => 'Xã Bình Triều', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20604', 'ma_tinh' => '49', 'ma_huyen' => '513', 'ten_xa' => 'Xã Bình Giang', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20605', 'ma_tinh' => '49', 'ma_huyen' => '513', 'ten_xa' => 'Xã Bình Sa', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 6. Huyện Núi Thành (517)
            ['ma_xa' => '20630', 'ma_tinh' => '49', 'ma_huyen' => '517', 'ten_xa' => 'Thị trấn Núi Thành', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20631', 'ma_tinh' => '49', 'ma_huyen' => '517', 'ten_xa' => 'Xã Tam Hiệp (Sân bay Chu Lai)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20632', 'ma_tinh' => '49', 'ma_huyen' => '517', 'ten_xa' => 'Xã Tam Hải (Đảo Tam Hải)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20633', 'ma_tinh' => '49', 'ma_huyen' => '517', 'ten_xa' => 'Xã Tam Quang', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20634', 'ma_tinh' => '49', 'ma_huyen' => '517', 'ten_xa' => 'Xã Tam Giang', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20635', 'ma_tinh' => '49', 'ma_huyen' => '517', 'ten_xa' => 'Xã Tam Mỹ Đông', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 7. Huyện Đại Lộc (506)
            ['ma_xa' => '20650', 'ma_tinh' => '49', 'ma_huyen' => '506', 'ten_xa' => 'Thị trấn Ái Nghĩa', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20651', 'ma_tinh' => '49', 'ma_huyen' => '506', 'ten_xa' => 'Xã Đại Cường', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20652', 'ma_tinh' => '49', 'ma_huyen' => '506', 'ten_xa' => 'Xã Đại Hiệp', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20653', 'ma_tinh' => '49', 'ma_huyen' => '506', 'ten_xa' => 'Xã Đại Hòa', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20654', 'ma_tinh' => '49', 'ma_huyen' => '506', 'ten_xa' => 'Xã Đại Quang', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20655', 'ma_tinh' => '49', 'ma_huyen' => '506', 'ten_xa' => 'Xã Đại Lãnh', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 8. Huyện Đông Giang (505)
            ['ma_xa' => '20670', 'ma_tinh' => '49', 'ma_huyen' => '505', 'ten_xa' => 'Thị trấn Prao', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20671', 'ma_tinh' => '49', 'ma_huyen' => '505', 'ten_xa' => 'Xã Mà Cooih (Cổng Trời Đông Giang)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20672', 'ma_tinh' => '49', 'ma_huyen' => '505', 'ten_xa' => 'Xã Ba', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20673', 'ma_tinh' => '49', 'ma_huyen' => '505', 'ten_xa' => 'Xã Tư', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20674', 'ma_tinh' => '49', 'ma_huyen' => '505', 'ten_xa' => 'Xã A Rooi', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 9. Huyện Tây Giang (504)
            ['ma_xa' => '20680', 'ma_tinh' => '49', 'ma_huyen' => '504', 'ten_xa' => 'Xã A Tiêng', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20681', 'ma_tinh' => '49', 'ma_huyen' => '504', 'ten_xa' => 'Xã Axan (Đỉnh Quế săn mây)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20682', 'ma_tinh' => '49', 'ma_huyen' => '504', 'ten_xa' => 'Xã Bha Lêê', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20683', 'ma_tinh' => '49', 'ma_huyen' => '504', 'ten_xa' => 'Xã Ch\'Ơm', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 10. Huyện Nam Giang (510)
            ['ma_xa' => '20690', 'ma_tinh' => '49', 'ma_huyen' => '510', 'ten_xa' => 'Thị trấn Thạnh Mỹ', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20691', 'ma_tinh' => '49', 'ma_huyen' => '510', 'ten_xa' => 'Xã Cà Dy (Thác Grăng)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20692', 'ma_tinh' => '49', 'ma_huyen' => '510', 'ten_xa' => 'Xã La Dêê', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20693', 'ma_tinh' => '49', 'ma_huyen' => '510', 'ten_xa' => 'Xã Tà Bhing', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 11. Huyện Phước Sơn (511)
            ['ma_xa' => '20700', 'ma_tinh' => '49', 'ma_huyen' => '511', 'ten_xa' => 'Thị trấn Khâm Đức', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20701', 'ma_tinh' => '49', 'ma_huyen' => '511', 'ten_xa' => 'Xã Phước Năng', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20702', 'ma_tinh' => '49', 'ma_huyen' => '511', 'ten_xa' => 'Xã Phước Mỹ', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20703', 'ma_tinh' => '49', 'ma_huyen' => '511', 'ten_xa' => 'Xã Phước Hiệp', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 12. Huyện Quế Sơn (509)
            ['ma_xa' => '20710', 'ma_tinh' => '49', 'ma_huyen' => '509', 'ten_xa' => 'Thị trấn Đông Phú', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20711', 'ma_tinh' => '49', 'ma_huyen' => '509', 'ten_xa' => 'Thị trấn Hương An', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20712', 'ma_tinh' => '49', 'ma_huyen' => '509', 'ten_xa' => 'Xã Quế Phú', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20713', 'ma_tinh' => '49', 'ma_huyen' => '509', 'ten_xa' => 'Xã Quế Xuân 1', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20714', 'ma_tinh' => '49', 'ma_huyen' => '509', 'ten_xa' => 'Xã Quế Mỹ', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 13. Huyện Nông Sơn (519)
            ['ma_xa' => '20720', 'ma_tinh' => '49', 'ma_huyen' => '519', 'ten_xa' => 'Thị trấn Trung Phước', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20721', 'ma_tinh' => '49', 'ma_huyen' => '519', 'ten_xa' => 'Xã Quế Trung (Làng Đại Bình)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20722', 'ma_tinh' => '49', 'ma_huyen' => '519', 'ten_xa' => 'Xã Ninh Phước', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20723', 'ma_tinh' => '49', 'ma_huyen' => '519', 'ten_xa' => 'Xã Phước Ninh', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 14. Huyện Hiệp Đức (512)
            ['ma_xa' => '20730', 'ma_tinh' => '49', 'ma_huyen' => '512', 'ten_xa' => 'Thị trấn Tân Bình', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20731', 'ma_tinh' => '49', 'ma_huyen' => '512', 'ten_xa' => 'Xã Quế Thọ', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20732', 'ma_tinh' => '49', 'ma_huyen' => '512', 'ten_xa' => 'Xã Hiệp Hòa', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20733', 'ma_tinh' => '49', 'ma_huyen' => '512', 'ten_xa' => 'Xã Bình Lâm', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 15. Huyện Tiên Phước (514)
            ['ma_xa' => '20740', 'ma_tinh' => '49', 'ma_huyen' => '514', 'ten_xa' => 'Thị trấn Tiên Kỳ', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20741', 'ma_tinh' => '49', 'ma_huyen' => '514', 'ten_xa' => 'Xã Tiên Cảnh (Làng cổ Lộc Yên)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20742', 'ma_tinh' => '49', 'ma_huyen' => '514', 'ten_xa' => 'Xã Tiên Châu', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20743', 'ma_tinh' => '49', 'ma_huyen' => '514', 'ten_xa' => 'Xã Tiên Mỹ', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 16. Huyện Bắc Trà My (515)
            ['ma_xa' => '20750', 'ma_tinh' => '49', 'ma_huyen' => '515', 'ten_xa' => 'Thị trấn Trà My', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20751', 'ma_tinh' => '49', 'ma_huyen' => '515', 'ten_xa' => 'Xã Trà Đốc (Hồ Sông Tranh)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20752', 'ma_tinh' => '49', 'ma_huyen' => '515', 'ten_xa' => 'Xã Trà Tân', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20753', 'ma_tinh' => '49', 'ma_huyen' => '515', 'ten_xa' => 'Xã Trà Giác', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 17. Huyện Nam Trà My (516)
            ['ma_xa' => '20760', 'ma_tinh' => '49', 'ma_huyen' => '516', 'ten_xa' => 'Xã Trà Mai', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20761', 'ma_tinh' => '49', 'ma_huyen' => '516', 'ten_xa' => 'Xã Trà Linh (Sâm Ngọc Linh)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20762', 'ma_tinh' => '49', 'ma_huyen' => '516', 'ten_xa' => 'Xã Trà Nam', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20763', 'ma_tinh' => '49', 'ma_huyen' => '516', 'ten_xa' => 'Xã Trà Cang', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // 18. Huyện Phú Ninh (518)
            ['ma_xa' => '20770', 'ma_tinh' => '49', 'ma_huyen' => '518', 'ten_xa' => 'Thị trấn Phú Thịnh', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20771', 'ma_tinh' => '49', 'ma_huyen' => '518', 'ten_xa' => 'Xã Tam Đại (Hồ Phú Ninh)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20772', 'ma_tinh' => '49', 'ma_huyen' => '518', 'ten_xa' => 'Xã Tam An', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20773', 'ma_tinh' => '49', 'ma_huyen' => '518', 'ten_xa' => 'Xã Tam Đàn', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],

            // ========================================================
            // III. TỈNH THỪA THIÊN HUẾ (MÃ TỈNH: 46)
            // ========================================================
            ['ma_xa' => '19801', 'ma_tinh' => '46', 'ma_huyen' => '474', 'ten_xa' => 'Phường Thuận Hòa (Đại Nội Huế)', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '19804', 'ma_tinh' => '46', 'ma_huyen' => '474', 'ten_xa' => 'Phường Hương Hồ (Chùa Thiên Mụ)', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '19807', 'ma_tinh' => '46', 'ma_huyen' => '474', 'ten_xa' => 'Xã Thủy Bằng (Lăng Khải Định)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '19945', 'ma_tinh' => '46', 'ma_huyen' => '482', 'ten_xa' => 'Thị trấn Lăng Cô', 'loai_don_vi' => 'thi_tran', 'dang_hoat_dong' => 1],
            ['ma_xa' => '19948', 'ma_tinh' => '46', 'ma_huyen' => '482', 'ten_xa' => 'Xã Lộc Trì (Vườn Quốc Gia Bạch Mã)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '19951', 'ma_tinh' => '46', 'ma_huyen' => '482', 'ten_xa' => 'Xã Lộc Hòa (Hồ Truồi - Thiền viện Trúc Lâm)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '19954', 'ma_tinh' => '46', 'ma_huyen' => '482', 'ten_xa' => 'Xã Lộc Vĩnh (Biển Cảnh Dương - Chân Mây)', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
        ];

        foreach ($xaPhuongs as $item) {
            DB::table('xa_phuongs')->updateOrInsert(
                ['ma_xa' => $item['ma_xa']],
                $item
            );
        }
    }
}
