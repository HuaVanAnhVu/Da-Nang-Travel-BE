<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaTranKhoangCachSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ma_tran_khoang_cachs')->insert([
            [
                'ma_khoang_cach'        => 'KC01',
                'dia_diem_xuat_phat_id' => 'POI01', // Bà Nà Hills
                'dia_diem_dich_den_id'  => 'POI02', // Sơn Trà
                'khoang_cach_met'       => 42000,
                'thoi_gian_giay'        => 4200,
                'loai_phuong_tien'      => 'o_to',
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 'KC02',
                'dia_diem_xuat_phat_id' => 'POI02', // Sơn Trà
                'dia_diem_dich_den_id'  => 'POI04', // Cầu Rồng
                'khoang_cach_met'       => 11500,
                'thoi_gian_giay'        => 1200,
                'loai_phuong_tien'      => 'xe_may',
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 'KC03',
                'dia_diem_xuat_phat_id' => 'POI04', // Cầu Rồng
                'dia_diem_dich_den_id'  => 'POI05', // Bãi Biển Mỹ Khê
                'khoang_cach_met'       => 2800,
                'thoi_gian_giay'        => 360,
                'loai_phuong_tien'      => 'xe_may',
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 'KC04',
                'dia_diem_xuat_phat_id' => 'POI04', // Cầu Rồng
                'dia_diem_dich_den_id'  => 'POI06', // Chợ Hàn
                'khoang_cach_met'       => 1200,
                'thoi_gian_giay'        => 180,
                'loai_phuong_tien'      => 'di_bo',
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 'KC05',
                'dia_diem_xuat_phat_id' => 'POI06', // Chợ Hàn
                'dia_diem_dich_den_id'  => 'POI07', // Bảo Tàng Chăm
                'khoang_cach_met'       => 1100,
                'thoi_gian_giay'        => 150,
                'loai_phuong_tien'      => 'xe_may',
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 'KC06',
                'dia_diem_xuat_phat_id' => 'POI05', // Bãi biển Mỹ Khê
                'dia_diem_dich_den_id'  => 'POI03', // Ngũ Hành Sơn
                'khoang_cach_met'       => 7500,
                'thoi_gian_giay'        => 720,
                'loai_phuong_tien'      => 'o_to',
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 'KC07',
                'dia_diem_xuat_phat_id' => 'POI03', // Ngũ Hành Sơn
                'dia_diem_dich_den_id'  => 'POI09', // Phố Cổ Hội An
                'khoang_cach_met'       => 18500,
                'thoi_gian_giay'        => 1800,
                'loai_phuong_tien'      => 'o_to',
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 'KC08',
                'dia_diem_xuat_phat_id' => 'POI09', // Phố Cổ Hội An
                'dia_diem_dich_den_id'  => 'POI10', // Rừng Dừa Bảy Mẫu
                'khoang_cach_met'       => 4500,
                'thoi_gian_giay'        => 480,
                'loai_phuong_tien'      => 'xe_may',
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 'KC09',
                'dia_diem_xuat_phat_id' => 'POI01', // Bà Nà Hills
                'dia_diem_dich_den_id'  => 'POI08', // Núi Thần Tài
                'khoang_cach_met'       => 16000,
                'thoi_gian_giay'        => 1500,
                'loai_phuong_tien'      => 'o_to',
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 'KC10',
                'dia_diem_xuat_phat_id' => 'POI07', // Bảo Tàng Chăm
                'dia_diem_dich_den_id'  => 'POI03', // Ngũ Hành Sơn
                'khoang_cach_met'       => 8200,
                'thoi_gian_giay'        => 840,
                'loai_phuong_tien'      => 'o_to',
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
        ]);
    }
}
