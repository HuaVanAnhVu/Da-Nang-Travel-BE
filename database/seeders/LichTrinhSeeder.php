<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LichTrinhSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('lich_trinhs')->insert([
            [
                'ma_lich_trinh'        => 'LT01',
                'ma_nguoi_dung'        => 'ND21', // Du khách Nguyễn Văn An
                'ten_lich_trinh'       => 'Hành trình khám phá Đà Nẵng mùa lễ hội 3N2Đ',
                'ngay_bat_dau'         => '2026-11-10',
                'ngay_ket_thuc'        => '2026-11-12',
                'tong_ngan_sach'       => 4500000.00,
                'so_nguoi'             => 2,
                'phuong_tien'          => 'xe_may',
                'nhip_do'              => 'vua_phai',
                'tong_chi_phi_du_kien' => 3900000.00,
                'ti_le_phu_hop'        => 95.00,
                'trang_thai'           => 'da_luu',
                'created_at'           => now()->subDays(15),
                'updated_at'           => now(),
            ],
            [
                'ma_lich_trinh'        => 'LT02',
                'ma_nguoi_dung'        => 'ND22', // Du khách Trần Thị Bình
                'ten_lich_trinh'       => 'Hội An - Rừng Dừa Bảy Mẫu 1 Ngày Thong Thả',
                'ngay_bat_dau'         => '2026-11-14',
                'ngay_ket_thuc'        => '2026-11-14',
                'tong_ngan_sach'       => 1500000.00,
                'so_nguoi'             => 1,
                'phuong_tien'          => 'xe_may',
                'nhip_do'              => 'thu_tha',
                'tong_chi_phi_du_kien' => 1200000.00,
                'ti_le_phu_hop'        => 90.00,
                'trang_thai'           => 'da_luu',
                'created_at'           => now()->subDays(14),
                'updated_at'           => now(),
            ],
            [
                'ma_lich_trinh'        => 'LT03',
                'ma_nguoi_dung'        => 'ND23', // Du khách Hoàng Thu Hà
                'ten_lich_trinh'       => 'Check-in Cầu Vàng Bà Nà Hills & Bán Đảo Sơn Trà',
                'ngay_bat_dau'         => '2026-11-18',
                'ngay_ket_thuc'        => '2026-11-19',
                'tong_ngan_sach'       => 3500000.00,
                'so_nguoi'             => 2,
                'phuong_tien'          => 'o_to',
                'nhip_do'              => 'vua_phai',
                'tong_chi_phi_du_kien' => 3100000.00,
                'ti_le_phu_hop'        => 93.00,
                'trang_thai'           => 'da_luu',
                'created_at'           => now()->subDays(12),
                'updated_at'           => now(),
            ],
            [
                'ma_lich_trinh'        => 'LT04',
                'ma_nguoi_dung'        => 'ND24', // Du khách Đặng Quang Huy
                'ten_lich_trinh'       => 'Trekking Sơn Trà & Thể Thao Biển Mỹ Khê',
                'ngay_bat_dau'         => '2026-11-20',
                'ngay_ket_thuc'        => '2026-11-21',
                'tong_ngan_sach'       => 2500000.00,
                'so_nguoi'             => 3,
                'phuong_tien'          => 'xe_may',
                'nhip_do'              => 'vua_phai',
                'tong_chi_phi_du_kien' => 2200000.00,
                'ti_le_phu_hop'        => 89.00,
                'trang_thai'           => 'da_luu',
                'created_at'           => now()->subDays(10),
                'updated_at'           => now(),
            ],
            [
                'ma_lich_trinh'        => 'LT05',
                'ma_nguoi_dung'        => 'ND25', // Du khách Vũ Mai Phương
                'ten_lich_trinh'       => 'Food Tour Ẩm Thực Đà Nẵng & Phố Cổ Hội An',
                'ngay_bat_dau'         => '2026-11-22',
                'ngay_ket_thuc'        => '2026-11-24',
                'tong_ngan_sach'       => 4000000.00,
                'so_nguoi'             => 2,
                'phuong_tien'          => 'xe_may',
                'nhip_do'              => 'thu_tha',
                'tong_chi_phi_du_kien' => 3600000.00,
                'ti_le_phu_hop'        => 96.00,
                'trang_thai'           => 'da_luu',
                'created_at'           => now()->subDays(9),
                'updated_at'           => now(),
            ],
            [
                'ma_lich_trinh'        => 'LT06',
                'ma_nguoi_dung'        => 'ND26', // Du khách Trương Quốc Bảo
                'ten_lich_trinh'       => 'Kỳ Nghỉ Dưỡng Sang Trọng Onsen Núi Thần Tài',
                'ngay_bat_dau'         => '2026-11-25',
                'ngay_ket_thuc'        => '2026-11-26',
                'tong_ngan_sach'       => 6000000.00,
                'so_nguoi'             => 2,
                'phuong_tien'          => 'o_to',
                'nhip_do'              => 'thu_tha',
                'tong_chi_phi_du_kien' => 5400000.00,
                'ti_le_phu_hop'        => 94.00,
                'trang_thai'           => 'da_luu',
                'created_at'           => now()->subDays(7),
                'updated_at'           => now(),
            ],
            [
                'ma_lich_trinh'        => 'LT07',
                'ma_nguoi_dung'        => 'ND27', // Du khách Lê Thị Mai
                'ten_lich_trinh'       => 'Đà Nẵng Về Đêm: Cầu Rồng, Du Thuyền Sông Hàn',
                'ngay_bat_dau'         => '2026-11-27',
                'ngay_ket_thuc'        => '2026-11-27',
                'tong_ngan_sach'       => 1800000.00,
                'so_nguoi'             => 2,
                'phuong_tien'          => 'xe_may',
                'nhip_do'              => 'vua_phai',
                'tong_chi_phi_du_kien' => 1500000.00,
                'ti_le_phu_hop'        => 91.00,
                'trang_thai'           => 'da_luu',
                'created_at'           => now()->subDays(6),
                'updated_at'           => now(),
            ],
            [
                'ma_lich_trinh'        => 'LT08',
                'ma_nguoi_dung'        => 'ND28', // Du khách Nguyễn Đức Thắng
                'ten_lich_trinh'       => 'Chiêm Bái Tâm Linh Ngũ Hành Sơn & Chùa Linh Ứng',
                'ngay_bat_dau'         => '2026-11-28',
                'ngay_ket_thuc'        => '2026-11-29',
                'tong_ngan_sach'       => 2000000.00,
                'so_nguoi'             => 1,
                'phuong_tien'          => 'xe_may',
                'nhip_do'              => 'thu_tha',
                'tong_chi_phi_du_kien' => 1700000.00,
                'ti_le_phu_hop'        => 92.00,
                'trang_thai'           => 'da_luu',
                'created_at'           => now()->subDays(4),
                'updated_at'           => now(),
            ],
            [
                'ma_lich_trinh'        => 'LT09',
                'ma_nguoi_dung'        => 'ND29', // Du khách Phan Nhật Minh
                'ten_lich_trinh'       => 'Đà Nẵng - Hội An Family Tour 4N3Đ Trọn Niềm Vui',
                'ngay_bat_dau'         => '2026-12-01',
                'ngay_ket_thuc'        => '2026-12-04',
                'tong_ngan_sach'       => 8500000.00,
                'so_nguoi'             => 4,
                'phuong_tien'          => 'o_to',
                'nhip_do'              => 'vua_phai',
                'tong_chi_phi_du_kien' => 7800000.00,
                'ti_le_phu_hop'        => 95.00,
                'trang_thai'           => 'da_luu',
                'created_at'           => now()->subDays(3),
                'updated_at'           => now(),
            ],
            [
                'ma_lich_trinh'        => 'LT10',
                'ma_nguoi_dung'        => 'ND21', // Du khách Nguyễn Văn An
                'ten_lich_trinh'       => 'Khám Phá Di Sản Điêu Khắc Chăm & Ngũ Hành Kỳ Thú',
                'ngay_bat_dau'         => '2026-12-05',
                'ngay_ket_thuc'        => '2026-12-05',
                'tong_ngan_sach'       => 1200000.00,
                'so_nguoi'             => 2,
                'phuong_tien'          => 'xe_may',
                'nhip_do'              => 'vua_phai',
                'tong_chi_phi_du_kien' => 950000.00,
                'ti_le_phu_hop'        => 88.00,
                'trang_thai'           => 'da_luu',
                'created_at'           => now()->subDay(),
                'updated_at'           => now(),
            ],
        ]);
    }
}
