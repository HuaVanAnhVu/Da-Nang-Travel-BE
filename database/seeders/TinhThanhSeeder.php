<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TinhThanhSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $tinhThanhs = [
            ['ma_tinh' => '01', 'ten_tinh' => 'Thành phố Hà Nội', 'loai_don_vi' => 'thanh_pho', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '48', 'ten_tinh' => 'Thành phố Đà Nẵng', 'loai_don_vi' => 'thanh_pho', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '49', 'ten_tinh' => 'Tỉnh Quảng Nam', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '46', 'ten_tinh' => 'Tỉnh Thừa Thiên Huế', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '56', 'ten_tinh' => 'Tỉnh Khánh Hòa', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '68', 'ten_tinh' => 'Tỉnh Lâm Đồng', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '79', 'ten_tinh' => 'Thành phố Hồ Chí Minh', 'loai_don_vi' => 'thanh_pho', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '31', 'ten_tinh' => 'Thành phố Hải Phòng', 'loai_don_vi' => 'thanh_pho', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '22', 'ten_tinh' => 'Tỉnh Quảng Ninh', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '37', 'ten_tinh' => 'Tỉnh Ninh Bình', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '10', 'ten_tinh' => 'Tỉnh Lào Cai', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '40', 'ten_tinh' => 'Tỉnh Nghệ An', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '44', 'ten_tinh' => 'Tỉnh Quảng Bình', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '45', 'ten_tinh' => 'Tỉnh Quảng Trị', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '51', 'ten_tinh' => 'Tỉnh Quảng Ngãi', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '52', 'ten_tinh' => 'Tỉnh Bình Định', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '54', 'ten_tinh' => 'Tỉnh Phú Yên', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '64', 'ten_tinh' => 'Tỉnh Gia Lai', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '66', 'ten_tinh' => 'Tỉnh Đắk Lắk', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '77', 'ten_tinh' => 'Tỉnh Bà Rịa - Vũng Tàu', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '91', 'ten_tinh' => 'Tỉnh Kiên Giang', 'loai_don_vi' => 'tinh', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['ma_tinh' => '92', 'ten_tinh' => 'Thành phố Cần Thơ', 'loai_don_vi' => 'thanh_pho', 'trang_thai' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('tinh_thanhs')->upsert($tinhThanhs, ['ma_tinh'], ['ten_tinh', 'loai_don_vi', 'trang_thai', 'updated_at']);
    }
}
