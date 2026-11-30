<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatTourSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            [
                'ma_dat_tour'          => 'DD01',
                'ma_nguoi_dung'        => 'ND21', // Nguyễn Văn An
                'ma_lich_khoi_hanh'    => 'LKH01', // Tour 1
                'ma_voucher'           => 'VC01',
                'ngay_ap_dung_voucher' => now()->subDays(10),
                'so_nguoi'             => 2,
                'tong_tien'            => 2500000.00,
                'so_tien_giam'         => 200000.00,
                'thanh_tien'           => 2300000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Đón tại sảnh khách sạn Novotel Đà Nẵng',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND11', // Đối tác 1 (Việt Discovery)
                'ngay_xu_ly'           => now()->subDays(9),
                'created_at'           => now()->subDays(10),
                'updated_at'           => now()->subDays(9),
            ],
            [
                'ma_dat_tour'          => 'DD02',
                'ma_nguoi_dung'        => 'ND22', // Trần Thị Bình
                'ma_lich_khoi_hanh'    => 'LKH03', // Tour 2
                'ma_voucher'           => 'VC03',
                'ngay_ap_dung_voucher' => now()->subDays(9),
                'so_nguoi'             => 2,
                'tong_tien'            => 1300000.00,
                'so_tien_giam'         => 260000.00,
                'thanh_tien'           => 1040000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Yêu cầu HDV thuyết minh bằng tiếng Anh',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND12', // Đối tác 2 (Sài Gòn Tourist)
                'ngay_xu_ly'           => now()->subDays(8),
                'created_at'           => now()->subDays(9),
                'updated_at'           => now()->subDays(8),
            ],
            [
                'ma_dat_tour'          => 'DD03',
                'ma_nguoi_dung'        => 'ND23', // Hoàng Thu Hà
                'ma_lich_khoi_hanh'    => 'LKH04', // Tour 3
                'ma_voucher'           => 'VC04',
                'ngay_ap_dung_voucher' => now()->subDays(8),
                'so_nguoi'             => 3,
                'tong_tien'            => 1900000.00,
                'so_tien_giam'         => 100000.00,
                'thanh_tien'           => 1800000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Gia đình có 1 người lớn tuổi',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND13', // Đối tác 3 (Sun World)
                'ngay_xu_ly'           => now()->subDays(7),
                'created_at'           => now()->subDays(8),
                'updated_at'           => now()->subDays(7),
            ],
            [
                'ma_dat_tour'          => 'DD04',
                'ma_nguoi_dung'        => 'ND24', // Đặng Quang Huy
                'ma_lich_khoi_hanh'    => 'LKH05', // Tour 4
                'ma_voucher'           => 'VC05',
                'ngay_ap_dung_voucher' => now()->subDays(7),
                'so_nguoi'             => 4,
                'tong_tien'            => 800000.00,
                'so_tien_giam'         => 50000.00,
                'thanh_tien'           => 750000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Đặt bàn tầng 2 ngắm Cầu Rồng phun lửa',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND14', // Đối tác 4 (Danang Cruise)
                'ngay_xu_ly'           => now()->subDays(6),
                'created_at'           => now()->subDays(7),
                'updated_at'           => now()->subDays(6),
            ],
            [
                'ma_dat_tour'          => 'DD05',
                'ma_nguoi_dung'        => 'ND25', // Vũ Mai Phương
                'ma_lich_khoi_hanh'    => 'LKH06', // Tour 5
                'ma_voucher'           => 'VC07',
                'ngay_ap_dung_voucher' => now()->subDays(6),
                'so_nguoi'             => 3,
                'tong_tien'            => 1700000.00,
                'so_tien_giam'         => 250000.00,
                'thanh_tien'           => 1450000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Đón tại Vinpearl Resort Đà Nẵng',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND15', // Đối tác 5 (Heritage Routes)
                'ngay_xu_ly'           => now()->subDays(5),
                'created_at'           => now()->subDays(6),
                'updated_at'           => now()->subDays(5),
            ],
            [
                'ma_dat_tour'          => 'DD06',
                'ma_nguoi_dung'        => 'ND26', // Trương Quốc Bảo
                'ma_lich_khoi_hanh'    => 'LKH07', // Tour 6
                'ma_voucher'           => 'VC08',
                'ngay_ap_dung_voucher' => now()->subDays(5),
                'so_nguoi'             => 2,
                'tong_tien'            => 1500000.00,
                'so_tien_giam'         => 150000.00,
                'thanh_tien'           => 1350000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Yêu cầu áo phao và đồ lặn size L/M',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND16', // Đối tác 6 (Miền Trung Explorer)
                'ngay_xu_ly'           => now()->subDays(4),
                'created_at'           => now()->subDays(5),
                'updated_at'           => now()->subDays(4),
            ],
            [
                'ma_dat_tour'          => 'DD07',
                'ma_nguoi_dung'        => 'ND27', // Lê Thị Mai
                'ma_lich_khoi_hanh'    => 'LKH08', // Tour 7
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 3,
                'tong_tien'            => 1650000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 1650000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Đoàn có máy ảnh chuyên nghiệp chụp thiên nhiên',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND17', // Đối tác 7 (Green Wildlife)
                'ngay_xu_ly'           => now()->subDays(3),
                'created_at'           => now()->subDays(4),
                'updated_at'           => now()->subDays(3),
            ],
            [
                'ma_dat_tour'          => 'DD08',
                'ma_nguoi_dung'        => 'ND28', // Nguyễn Đức Thắng
                'ma_lich_khoi_hanh'    => 'LKH09', // Tour 8
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 2,
                'tong_tien'            => 700000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 700000.00,
                'trang_thai'           => 'cho_xac_nhan',
                'ghi_chu'              => 'Lần đầu trải nghiệm chèo SUP',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => now()->addHours(24),
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => null,
                'ngay_xu_ly'           => null,
                'created_at'           => now()->subDays(2),
                'updated_at'           => now()->subDays(2),
            ],
            [
                'ma_dat_tour'          => 'DD09',
                'ma_nguoi_dung'        => 'ND29', // Phan Nhật Minh
                'ma_lich_khoi_hanh'    => 'LKH10', // Tour 9
                'ma_voucher'           => 'VC09',
                'ngay_ap_dung_voucher' => now()->subDay(),
                'so_nguoi'             => 3,
                'tong_tien'            => 1350000.00,
                'so_tien_giam'         => 50000.00,
                'thanh_tien'           => 1300000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Muốn thử xoay thúng nghệ thuật',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND19', // Đối tác 9 (Hoian Eco)
                'ngay_xu_ly'           => now()->subHours(12),
                'created_at'           => now()->subDay(),
                'updated_at'           => now()->subHours(12),
            ],
            [
                'ma_dat_tour'          => 'DD10',
                'ma_nguoi_dung'        => 'ND21', // Nguyễn Văn An
                'ma_lich_khoi_hanh'    => 'LKH01', // Tour 1
                'ma_voucher'           => 'VC06',
                'ngay_ap_dung_voucher' => now(),
                'so_nguoi'             => 2,
                'tong_tien'            => 2500000.00,
                'so_tien_giam'         => 300000.00,
                'thanh_tien'           => 2200000.00,
                'trang_thai'           => 'cho_xac_nhan',
                'ghi_chu'              => 'Đăng ký vé buffet Làng Pháp',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => now()->addHours(18),
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => null,
                'ngay_xu_ly'           => null,
                'created_at'           => now(),
                'updated_at'           => now(),
            ],
            // ================== BỔ SUNG ĐƠN ĐẶT TOUR CHO ĐỐI TÁC 1 (VIỆT DISCOVERY) ==================
            [
                'ma_dat_tour'          => 'DD11',
                'ma_nguoi_dung'        => 'ND22',
                'ma_lich_khoi_hanh'    => 'LKH22', // Tour 1 (Bà Nà Hills)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 4,
                'tong_tien'            => 5000000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 5000000.00,
                'trang_thai'           => 'hoan_thanh',
                'ghi_chu'              => 'Gia đình 4 người lớn kèm buffet',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND11',
                'ngay_xu_ly'           => '2026-10-12 10:00:00',
                'created_at'           => '2026-10-12 09:30:00',
                'updated_at'           => '2026-10-15 17:30:00',
            ],
            [
                'ma_dat_tour'          => 'DD12',
                'ma_nguoi_dung'        => 'ND23',
                'ma_lich_khoi_hanh'    => 'LKH25', // Tour 11 (Bán đảo Sơn Trà - Lặn Bãi Rạng)
                'ma_voucher'           => 'VC01',
                'ngay_ap_dung_voucher' => '2026-10-18 14:00:00',
                'so_nguoi'             => 2,
                'tong_tien'            => 1100000.00,
                'so_tien_giam'         => 100000.00,
                'thanh_tien'           => 1000000.00,
                'trang_thai'           => 'hoan_thanh',
                'ghi_chu'              => 'Cần kính lặn cận thị 3 độ',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND11',
                'ngay_xu_ly'           => '2026-10-18 15:30:00',
                'created_at'           => '2026-10-18 14:00:00',
                'updated_at'           => '2026-10-20 18:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD13',
                'ma_nguoi_dung'        => 'ND24',
                'ma_lich_khoi_hanh'    => 'LKH23', // Tour 1 (Bà Nà Hills)
                'ma_voucher'           => 'VC02',
                'ngay_ap_dung_voucher' => '2026-10-22 08:30:00',
                'so_nguoi'             => 3,
                'tong_tien'            => 3750000.00,
                'so_tien_giam'         => 250000.00,
                'thanh_tien'           => 3500000.00,
                'trang_thai'           => 'hoan_thanh',
                'ghi_chu'              => 'Đón tại khách sạn Golden Bay',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND11',
                'ngay_xu_ly'           => '2026-10-22 09:00:00',
                'created_at'           => '2026-10-22 08:30:00',
                'updated_at'           => '2026-10-25 18:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD14',
                'ma_nguoi_dung'        => 'ND25',
                'ma_lich_khoi_hanh'    => 'LKH24', // Tour 1 (Bà Nà Hills)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 5,
                'tong_tien'            => 6250000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 6250000.00,
                'trang_thai'           => 'hoan_thanh',
                'ghi_chu'              => 'Đoàn khách gia đình từ Hà Nội',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND11',
                'ngay_xu_ly'           => '2026-11-02 11:00:00',
                'created_at'           => '2026-11-02 10:30:00',
                'updated_at'           => '2026-11-05 18:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD15',
                'ma_nguoi_dung'        => 'ND26',
                'ma_lich_khoi_hanh'    => 'LKH26', // Tour 11 (Bán đảo Sơn Trà)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 4,
                'tong_tien'            => 2200000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 2200000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Check-in Chùa Linh Ứng và ngắm san hô',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND11',
                'ngay_xu_ly'           => '2026-11-08 14:00:00',
                'created_at'           => '2026-11-08 13:15:00',
                'updated_at'           => '2026-11-08 14:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD16',
                'ma_nguoi_dung'        => 'ND27',
                'ma_lich_khoi_hanh'    => 'LKH27', // Tour 21 (Trực thăng ngắm cảnh)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 2,
                'tong_tien'            => 5700000.00,
                'so_tien_giam'         => 200000.00,
                'thanh_tien'           => 5500000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Trải nghiệm bay trực thăng kỷ niệm ngày cưới',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND11',
                'ngay_xu_ly'           => '2026-11-10 16:00:00',
                'created_at'           => '2026-11-10 15:00:00',
                'updated_at'           => '2026-11-10 16:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD17',
                'ma_nguoi_dung'        => 'ND28',
                'ma_lich_khoi_hanh'    => 'LKH28', // Tour 22 (Thác trượt Hòa Phú Thành)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 6,
                'tong_tien'            => 4080000.00,
                'so_tien_giam'         => 300000.00,
                'thanh_tien'           => 3780000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Nhóm bạn trẻ thích trượt thác cảm giác mạnh',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND11',
                'ngay_xu_ly'           => '2026-11-11 09:00:00',
                'created_at'           => '2026-11-11 08:20:00',
                'updated_at'           => '2026-11-11 09:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD18',
                'ma_nguoi_dung'        => 'ND29',
                'ma_lich_khoi_hanh'    => 'LKH02', // Tour 1 (Bà Nà Hills)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 2,
                'tong_tien'            => 2500000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 2500000.00,
                'trang_thai'           => 'cho_xac_nhan',
                'ghi_chu'              => 'Đăng ký thêm suất ăn chay cho 1 khách',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => '2026-11-19 23:59:59',
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => null,
                'ngay_xu_ly'           => null,
                'created_at'           => '2026-11-12 11:30:00',
                'updated_at'           => '2026-11-12 11:30:00',
            ],
            [
                'ma_dat_tour'          => 'DD19',
                'ma_nguoi_dung'        => 'ND30',
                'ma_lich_khoi_hanh'    => 'LKH22', // Tour 1 (Bà Nà Hills)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 2,
                'tong_tien'            => 2500000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 2500000.00,
                'trang_thai'           => 'da_huy',
                'ghi_chu'              => 'Khách bận lịch công tác đột xuất',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => 'Bận công tác đột xuất tại Hà Nội',
                'ngay_huy'             => '2026-11-06 09:00:00',
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => 80.00,
                'so_tien_hoan_lai'     => 2000000.00,
                'nguoi_xu_ly_id'       => 'ND11',
                'ngay_xu_ly'           => '2026-11-06 09:15:00',
                'created_at'           => '2026-11-05 14:00:00',
                'updated_at'           => '2026-11-06 09:15:00',
            ],

            // ================== BỔ SUNG ĐƠN ĐẶT TOUR CHO ĐỐI TÁC 2 (SÀI GÒN TOURIST PARTNER) ==================
            [
                'ma_dat_tour'          => 'DD20',
                'ma_nguoi_dung'        => 'ND21',
                'ma_lich_khoi_hanh'    => 'LKH29', // Tour 2 (Ngũ Hành Sơn - Hội An)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 4,
                'tong_tien'            => 2600000.00,
                'so_tien_giam'         => 150000.00,
                'thanh_tien'           => 2450000.00,
                'trang_thai'           => 'hoan_thanh',
                'ghi_chu'              => 'Tham quan phố cổ và thưởng thức cao lầu',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND12',
                'ngay_xu_ly'           => '2026-10-15 15:00:00',
                'created_at'           => '2026-10-15 11:00:00',
                'updated_at'           => '2026-10-18 21:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD21',
                'ma_nguoi_dung'        => 'ND22',
                'ma_lich_khoi_hanh'    => 'LKH31', // Tour 12 (Night City Đà Nẵng)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 2,
                'tong_tien'            => 980000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 980000.00,
                'trang_thai'           => 'hoan_thanh',
                'ghi_chu'              => 'Xem Cầu Rồng phun lửa cuối tuần',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND12',
                'ngay_xu_ly'           => '2026-10-25 19:00:00',
                'created_at'           => '2026-10-25 16:30:00',
                'updated_at'           => '2026-10-28 22:30:00',
            ],
            [
                'ma_dat_tour'          => 'DD22',
                'ma_nguoi_dung'        => 'ND23',
                'ma_lich_khoi_hanh'    => 'LKH30', // Tour 2 (Ngũ Hành Sơn - Hội An)
                'ma_voucher'           => 'VC03',
                'ngay_ap_dung_voucher' => '2026-10-30 09:00:00',
                'so_nguoi'             => 5,
                'tong_tien'            => 3250000.00,
                'so_tien_giam'         => 300000.00,
                'thanh_tien'           => 2950000.00,
                'trang_thai'           => 'hoan_thanh',
                'ghi_chu'              => 'Khách du lịch quốc tế, cần HDV tiếng Anh',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND12',
                'ngay_xu_ly'           => '2026-10-30 10:00:00',
                'created_at'           => '2026-10-30 09:00:00',
                'updated_at'           => '2026-11-02 21:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD23',
                'ma_nguoi_dung'        => 'ND24',
                'ma_lich_khoi_hanh'    => 'LKH32', // Tour 12 (Night City Đà Nẵng)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 4,
                'tong_tien'            => 1960000.00,
                'so_tien_giam'         => 100000.00,
                'thanh_tien'           => 1860000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Trải nghiệm du thuyền và chợ đêm Helio',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND12',
                'ngay_xu_ly'           => '2026-11-08 17:00:00',
                'created_at'           => '2026-11-08 15:00:00',
                'updated_at'           => '2026-11-08 17:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD24',
                'ma_nguoi_dung'        => 'ND25',
                'ma_lich_khoi_hanh'    => 'LKH33', // Tour 23 (City Tour Đà Nẵng)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 3,
                'tong_tien'            => 1560000.00,
                'so_tien_giam'         => 60000.00,
                'thanh_tien'           => 1500000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Đón tại khách sạn Vanda Hotel đường Nguyễn Văn Linh',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND12',
                'ngay_xu_ly'           => '2026-11-11 11:30:00',
                'created_at'           => '2026-11-11 10:45:00',
                'updated_at'           => '2026-11-11 11:30:00',
            ],
            [
                'ma_dat_tour'          => 'DD25',
                'ma_nguoi_dung'        => 'ND26',
                'ma_lich_khoi_hanh'    => 'LKH34', // Tour 24 (Làng Lụa & Hoa Đăng Hội An)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 2,
                'tong_tien'            => 1160000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 1160000.00,
                'trang_thai'           => 'cho_xac_nhan',
                'ghi_chu'              => 'Yêu cầu trải nghiệm tự tay thả đèn hoa đăng',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => '2026-11-19 23:59:59',
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => null,
                'ngay_xu_ly'           => null,
                'created_at'           => '2026-11-12 14:00:00',
                'updated_at'           => '2026-11-12 14:00:00',
            ],

            // ================== BỔ SUNG ĐƠN CHO CÁC ĐỐI TÁC 3, 4, 5, 6 ==================
            [
                'ma_dat_tour'          => 'DD26',
                'ma_nguoi_dung'        => 'ND27',
                'ma_lich_khoi_hanh'    => 'LKH35', // Tour 3 (Sun World)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 4,
                'tong_tien'            => 3800000.00,
                'so_tien_giam'         => 200000.00,
                'thanh_tien'           => 3600000.00,
                'trang_thai'           => 'hoan_thanh',
                'ghi_chu'              => 'Combo cáp treo gia đình',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND13',
                'ngay_xu_ly'           => '2026-10-20 10:00:00',
                'created_at'           => '2026-10-20 09:30:00',
                'updated_at'           => '2026-10-22 17:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD27',
                'ma_nguoi_dung'        => 'ND28',
                'ma_lich_khoi_hanh'    => 'LKH37', // Tour 4 (Danang River Cruise)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 6,
                'tong_tien'            => 1200000.00,
                'so_tien_giam'         => 100000.00,
                'thanh_tien'           => 1100000.00,
                'trang_thai'           => 'hoan_thanh',
                'ghi_chu'              => 'Du thuyền ngắm cầu sông Hàn',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND14',
                'ngay_xu_ly'           => '2026-10-28 17:00:00',
                'created_at'           => '2026-10-28 15:00:00',
                'updated_at'           => '2026-10-30 21:30:00',
            ],
            [
                'ma_dat_tour'          => 'DD28',
                'ma_nguoi_dung'        => 'ND29',
                'ma_lich_khoi_hanh'    => 'LKH38', // Tour 26 (Danang River Cruise - Fine Dining)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 2,
                'tong_tien'            => 1900000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 1900000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Bàn đôi ngoài trời tầng 2 lãng mạn',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND14',
                'ngay_xu_ly'           => '2026-11-05 18:00:00',
                'created_at'           => '2026-11-05 17:00:00',
                'updated_at'           => '2026-11-05 18:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD29',
                'ma_nguoi_dung'        => 'ND30',
                'ma_lich_khoi_hanh'    => 'LKH39', // Tour 5 (Heritage Routes - Mỹ Sơn)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 2,
                'tong_tien'            => 1700000.00,
                'so_tien_giam'         => 100000.00,
                'thanh_tien'           => 1600000.00,
                'trang_thai'           => 'hoan_thanh',
                'ghi_chu'              => 'Khám phá văn hóa Champa',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND15',
                'ngay_xu_ly'           => '2026-10-24 10:00:00',
                'created_at'           => '2026-10-24 09:00:00',
                'updated_at'           => '2026-10-26 18:00:00',
            ],
            [
                'ma_dat_tour'          => 'DD30',
                'ma_nguoi_dung'        => 'ND21',
                'ma_lich_khoi_hanh'    => 'LKH41', // Tour 6 (Explorer Corp - Cù Lao Chàm)
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 4,
                'tong_tien'            => 3000000.00,
                'so_tien_giam'         => 150000.00,
                'thanh_tien'           => 2850000.00,
                'trang_thai'           => 'hoan_thanh',
                'ghi_chu'              => 'Lặn ngắm san hô và ăn hải sản',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 'ND16',
                'ngay_xu_ly'           => '2026-10-22 14:00:00',
                'created_at'           => '2026-10-22 11:30:00',
                'updated_at'           => '2026-10-24 18:00:00',
            ],
        ];

        $today = \Carbon\Carbon::today()->toDateString();
        $lichDateMap = DB::table('lich_khoi_hanhs')->pluck('ngay_khoi_hanh', 'ma_lich_khoi_hanh');
        foreach ($records as &$rec) {
            $ngayKhoiHanh = $lichDateMap[$rec['ma_lich_khoi_hanh']] ?? null;
            if ($ngayKhoiHanh && !in_array($rec['trang_thai'], ['da_huy', 'tu_choi'], true)) {
                $rec['trang_thai'] = ($ngayKhoiHanh < $today) ? 'hoan_thanh' : 'cho_xac_nhan';
            }
        }
        unset($rec);

        DB::table('dat_tours')->upsert($records, ['ma_dat_tour']);

        // =========================================================================
        // BỔ SUNG ĐƠN ĐẶT TOUR CHO CÁC LỊCH KHỞI HÀNH CÒN LẠI (KHỚP SỐ CHỖ ĐÃ BÁN)
        // QUY TẮC BẮT BUỘC: CHỈ DÙNG TÀI KHOẢN DU KHÁCH (ID 21-30, 37-76)
        // TUYỆT ĐỐI KHÔNG DÙNG ADMIN (1-10), ĐỐI TÁC (11-20), HDV (31-36)
        // =========================================================================
        $touristIds = [
            21, 22, 23, 24, 25, 26, 27, 28, 29, 30,
            37, 38, 39, 40, 41, 42, 43, 44, 45, 46,
            47, 48, 49, 50, 51, 52, 53, 54, 55, 56,
            57, 58, 59, 60, 61, 62, 63, 64, 65, 66,
            67, 68, 69, 70, 71, 72, 73, 74, 75, 76
        ];

        $lichs = DB::table('lich_khoi_hanhs')
            ->join('tour_du_lichs', 'lich_khoi_hanhs.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->select('lich_khoi_hanhs.*', 'tour_du_lichs.gia_nguoi_lon', 'tour_du_lichs.ma_doi_tac')
            ->get();

        $bookedSeatsByLich = DB::table('dat_tours')
            ->select('ma_lich_khoi_hanh', DB::raw('SUM(so_nguoi) as total_booked'))
            ->groupBy('ma_lich_khoi_hanh')
            ->pluck('total_booked', 'ma_lich_khoi_hanh')
            ->toArray();

        $maxDatTourId = 0;
        foreach (DB::table('dat_tours')->pluck('ma_dat_tour') as $_code) {
            $_n = (int) preg_replace('/\D+/', '', (string) $_code);
            if ($_n > $maxDatTourId) $maxDatTourId = $_n;
        }
        $additionalBookings = [];
        $touristIndex = 0;

        foreach ($lichs as $lich) {
            $daBan = max(0, $lich->tong_so_cho - $lich->so_cho_con_lai);
            $currentBooked = $bookedSeatsByLich[$lich->ma_lich_khoi_hanh] ?? 0;
            $needed = $daBan - $currentBooked;
            if ($needed <= 0) continue;

            $orderIndex = 1;
            $remaining = $needed;
            $unitPrice = $lich->gia_nguoi_lon > 0 ? (float)$lich->gia_nguoi_lon : 650000.00;

            while ($remaining > 0) {
                $groupSize = min($remaining, ($orderIndex % 3 === 0 ? 3 : ($orderIndex % 2 === 0 ? 2 : 1)));
                $remaining -= $groupSize;

                $maxDatTourId++;
                $userId = 'ND' . str_pad((string)$touristIds[$touristIndex % count($touristIds)], 2, '0', STR_PAD_LEFT);
                $touristIndex++;

                $orderIndex++;

                $totalAmount = $unitPrice * $groupSize;
                $status = match (true) {
                    $lich->trang_thai === 'da_huy' => 'da_huy',
                    $lich->ngay_khoi_hanh < $today || $lich->trang_thai === 'hoan_thanh' => 'hoan_thanh',
                    default => 'cho_xac_nhan',
                };

                $departureTime = \Carbon\Carbon::parse($lich->ngay_khoi_hanh . ' ' . $lich->gio_khoi_hanh);
                $createdAt = $departureTime->copy()->subDays(rand(2, 7))->subHours(rand(1, 10));

                $additionalBookings[] = [
                    'ma_dat_tour'          => 'DD' . str_pad((string)$maxDatTourId, 2, '0', STR_PAD_LEFT),
                    'ma_nguoi_dung'        => $userId, // CHỈ DÙNG DU KHÁCH HỢP LỆ
                    'ma_lich_khoi_hanh'    => $lich->ma_lich_khoi_hanh,
                    'ma_voucher'           => null,
                    'ngay_ap_dung_voucher' => null,
                    'so_nguoi'             => $groupSize,
                    'tong_tien'            => $totalAmount,
                    'so_tien_giam'         => 0.00,
                    'thanh_tien'           => $totalAmount,
                    'trang_thai'           => $status,
                    'ghi_chu'              => 'Đặt tour du lịch trực tuyến SmartTrip',
                    'ly_do_tu_choi'        => null,
                    'ly_do_huy'            => null,
                    'ngay_huy'             => null,
                    'het_han_giu_cho'      => null,
                    'phien_ban_chinh_sach' => 1,
                    'ti_le_hoan_chot'      => null,
                    'so_tien_hoan_lai'     => $status === 'da_huy' ? $totalAmount : 0.00,
                    'nguoi_xu_ly_id'       => 'ND' . str_pad((string)(10 + (int) preg_replace('/\D+/', '', (string) $lich->ma_doi_tac)), 2, '0', STR_PAD_LEFT), // Đại diện đối tác xử lý đơn
                    'ngay_xu_ly'           => $createdAt->copy()->addHours(2),
                    'created_at'           => $createdAt,
                    'updated_at'           => $createdAt->copy()->addHours(2),
                ];
            }
        }

        if (!empty($additionalBookings)) {
            foreach (array_chunk($additionalBookings, 100) as $chunk) {
                DB::table('dat_tours')->upsert($chunk, ['ma_dat_tour']);
            }
        }

        \App\Services\BookingStatusSyncService::syncByToday();
    }
}
