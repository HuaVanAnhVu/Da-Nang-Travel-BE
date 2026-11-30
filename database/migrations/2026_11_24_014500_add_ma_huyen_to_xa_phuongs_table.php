<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('xa_phuongs', 'ma_huyen')) {
            Schema::table('xa_phuongs', function (Blueprint $table) {
                $table->string('ma_huyen', 10)->nullable()->after('ma_tinh')->index();
            });
        }

        // Update existing wards with ma_huyen
        $mapExisting = [
            '20198' => '490', // Phường Hải Châu 1 -> Quận Hải Châu
            '20210' => '492', // Phường An Hải Bắc -> Quận Sơn Trà
            '20211' => '492', // Phường Thọ Quang -> Quận Sơn Trà
            '20215' => '493', // Phường Mỹ An -> Quận Ngũ Hành Sơn
            '20220' => '493', // Phường Hòa Hải -> Quận Ngũ Hành Sơn
            '20245' => '497', // Xã Hòa Ninh -> Huyện Hòa Vang
            '20530' => '503', // Minh An -> Hội An
            '20535' => '503', // Cẩm Thanh -> Hội An
            '24784' => '672', // Đà Lạt
            '26734' => '760', // Bến Nghé -> Quận 1
        ];

        foreach ($mapExisting as $maXa => $maHuyen) {
            DB::table('xa_phuongs')->where('ma_xa', $maXa)->update(['ma_huyen' => $maHuyen]);
        }

        // Add additional wards of Da Nang if not yet inserted
        $wards = [
            // Hải Châu (490)
            ['ma_xa' => '20199', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Hải Châu 2', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20200', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Thạch Thang', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20201', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Thanh Bình', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20202', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Thuận Phước', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20203', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Hòa Cường Bắc', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20204', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Hòa Cường Nam', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20205', 'ma_tinh' => '48', 'ma_huyen' => '490', 'ten_xa' => 'Phường Nam Dương', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // Thanh Khê (491)
            ['ma_xa' => '20225', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Thanh Khê Tây', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20226', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Thanh Khê Đông', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20227', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Tam Thuận', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20228', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Xuân Hà', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20229', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Tân Chính', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20230', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Chính Gián', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20231', 'ma_tinh' => '48', 'ma_huyen' => '491', 'ten_xa' => 'Phường Vĩnh Trung', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // Sơn Trà (492)
            ['ma_xa' => '20212', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường Nại Hiên Đông', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20213', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường Mân Thái', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20214', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường Phước Mỹ', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20216', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường An Hải Tây', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20217', 'ma_tinh' => '48', 'ma_huyen' => '492', 'ten_xa' => 'Phường An Hải Đông', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // Ngũ Hành Sơn (493)
            ['ma_xa' => '20218', 'ma_tinh' => '48', 'ma_huyen' => '493', 'ten_xa' => 'Phường Khuê Mỹ', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20219', 'ma_tinh' => '48', 'ma_huyen' => '493', 'ten_xa' => 'Phường Hoà Quý', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // Liên Chiểu (494)
            ['ma_xa' => '20221', 'ma_tinh' => '48', 'ma_huyen' => '494', 'ten_xa' => 'Phường Hòa Hiệp Bắc', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20222', 'ma_tinh' => '48', 'ma_huyen' => '494', 'ten_xa' => 'Phường Hòa Hiệp Nam', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20223', 'ma_tinh' => '48', 'ma_huyen' => '494', 'ten_xa' => 'Phường Hòa Khánh Bắc', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20224', 'ma_tinh' => '48', 'ma_huyen' => '494', 'ten_xa' => 'Phường Hòa Khánh Nam', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20235', 'ma_tinh' => '48', 'ma_huyen' => '494', 'ten_xa' => 'Phường Hòa Minh', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // Cẩm Lệ (495)
            ['ma_xa' => '20236', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Khuê Trung', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20237', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Hòa Phát', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20238', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Hòa An', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20239', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Hòa Thọ Tây', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20240', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Hòa Thọ Đông', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20241', 'ma_tinh' => '48', 'ma_huyen' => '495', 'ten_xa' => 'Phường Hòa Xuân', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => 1],

            // Hòa Vang (497)
            ['ma_xa' => '20246', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Bắc', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20247', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Liên', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20248', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Sơn', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20249', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Nhơn', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20250', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Phú', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
            ['ma_xa' => '20251', 'ma_tinh' => '48', 'ma_huyen' => '497', 'ten_xa' => 'Xã Hòa Phong', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => 1],
        ];

        foreach ($wards as $ward) {
            DB::table('xa_phuongs')->updateOrInsert(
                ['ma_xa' => $ward['ma_xa']],
                $ward
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('xa_phuongs', 'ma_huyen')) {
            Schema::table('xa_phuongs', function (Blueprint $table) {
                $table->dropColumn('ma_huyen');
            });
        }
    }
};
