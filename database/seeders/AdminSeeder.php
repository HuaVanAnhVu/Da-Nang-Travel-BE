<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $defaultPassword = Hash::make('123456');

        $admins = [
            [
                'ma_admin'      => 'AD01',
                'ma_nguoi_dung' => 'ND01',
                'ho_ten'        => 'Trần Hoàng Long',
                'email'         => 'admin@gmail.com',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0905123888',
                'ma_chuc_vu'    => 'CV01', // quan_tri_vien
                'tinh_trang'    => 1, // Hoạt động
                'created_at'    => now()->subMonths(6),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD02',
                'ma_nguoi_dung' => 'ND02',
                'ho_ten'        => 'Lê Thị Kim Ngân',
                'email'         => 'ngan.ltk@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0935441902',
                'ma_chuc_vu'    => 'CV04', // kiem_duyet_vien
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(5),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD03',
                'ma_nguoi_dung' => 'ND03',
                'ho_ten'        => 'Nguyễn Văn Huy',
                'email'         => 'huy.nvg@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0914778231',
                'ma_chuc_vu'    => 'CV09', // quan_ly_doi_tac
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(4),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD04',
                'ma_nguoi_dung' => 'ND04',
                'ho_ten'        => 'Đặng Thảo Vy',
                'email'         => 'vy.dt@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0982553110',
                'ma_chuc_vu'    => 'CV07', // ke_toan_tai_chinh
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(4),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD05',
                'ma_nguoi_dung' => 'ND05',
                'ho_ten'        => 'Vũ Tuấn Đăng',
                'email'         => 'dang.vt@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0977112334',
                'ma_chuc_vu'    => 'CV06', // cham_soc_khach_hang
                'tinh_trang'    => 0, // Tạm khóa
                'created_at'    => now()->subMonths(3),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD06',
                'ma_nguoi_dung' => 'ND06',
                'ho_ten'        => 'Phạm Quang Minh',
                'email'         => 'minh.pq@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0903112233',
                'ma_chuc_vu'    => 'CV05', // dieu_hanh_tour
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(3),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD07',
                'ma_nguoi_dung' => 'ND07',
                'ho_ten'        => 'Bùi Bích Trâm',
                'email'         => 'tram.bb@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0918445566',
                'ma_chuc_vu'    => 'CV04', // kiem_duyet_vien
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(2),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD08',
                'ma_nguoi_dung' => 'ND08',
                'ho_ten'        => 'Ngô Gia Khánh',
                'email'         => 'khanh.ng@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0938779900',
                'ma_chuc_vu'    => 'CV04', // kiem_duyet_vien
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(2),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD09',
                'ma_nguoi_dung' => 'ND09',
                'ho_ten'        => 'Đỗ Thành Đạt',
                'email'         => 'dat.dt@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0945667788',
                'ma_chuc_vu'    => 'CV01', // quan_tri_vien
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(1),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD10',
                'ma_nguoi_dung' => 'ND10',
                'ho_ten'        => 'Hoàng Ánh Tuyết',
                'email'         => 'tuyet.ha@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0966889900',
                'ma_chuc_vu'    => 'CV06', // cham_soc_khach_hang
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonth(),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD11',
                'ma_nguoi_dung' => 'ND85',
                'ho_ten'        => 'Trương Ngọc Linh',
                'email'         => 'linh.tn@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0905200085',
                'ma_chuc_vu'    => 'CV10', // chuyen_vien_marketing
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(2),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD12',
                'ma_nguoi_dung' => 'ND86',
                'ho_ten'        => 'Lê Việt Hùng',
                'email'         => 'hung.lv@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0905200086',
                'ma_chuc_vu'    => 'CV05', // dieu_hanh_tour
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(2),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD13',
                'ma_nguoi_dung' => 'ND87',
                'ho_ten'        => 'Nguyễn Thị Hoài Phương',
                'email'         => 'phuong.nth@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0905200087',
                'ma_chuc_vu'    => 'CV07', // ke_toan_tai_chinh
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonth(),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 'AD14',
                'ma_nguoi_dung' => 'ND88',
                'ho_ten'        => 'Đinh Anh Khoa',
                'email'         => 'khoa.da@smarttrip.danang.gov.vn',
                'mat_khau'      => $defaultPassword,
                'so_dien_thoai' => '0905200088',
                'ma_chuc_vu'    => 'CV09', // quan_ly_doi_tac
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonth(),
                'updated_at'    => now(),
            ],
        ];

        DB::table('admins')->upsert($admins, ['ma_admin']);
    }
}
