<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $records = [
            [
                'ma_voucher'            => 'VC01',
                'nguoi_tao_id'          => 'ND01', // Super Admin
                'ma_doi_tac'            => null,
                'ma_giam_gia'           => 'HELLOVN10',
                'loai_giam_gia'         => 'phan_tram',
                'gia_tri_giam'          => 10.00,
                'gia_tri_don_toi_thieu' => 1000000.00,
                'giam_toi_da'           => 200000.00,
                'ngay_bat_dau'          => $now->copy()->subDays(30),
                'ngay_ket_thuc'         => $now->copy()->addDays(60),
                'gioi_han_su_dung'      => 500,
                'so_lan_da_dung'        => 35,
                'trang_thai_kich_hoat'  => true,
                'created_at'            => $now->copy()->subDays(30),
                'updated_at'            => $now->copy()->subDays(30),
            ],
            [
                'ma_voucher'            => 'VC02',
                'nguoi_tao_id'          => 'ND11', // Đối tác 1 (Việt Discovery)
                'ma_doi_tac'            => 'DT01',
                'ma_giam_gia'           => 'DISCOVERY500',
                'loai_giam_gia'         => 'tien_mat',
                'gia_tri_giam'          => 500000.00,
                'gia_tri_don_toi_thieu' => 3000000.00,
                'giam_toi_da'           => 500000.00,
                'ngay_bat_dau'          => $now->copy()->subDays(20),
                'ngay_ket_thuc'         => $now->copy()->addDays(40),
                'gioi_han_su_dung'      => 100,
                'so_lan_da_dung'        => 12,
                'trang_thai_kich_hoat'  => true,
                'created_at'            => $now->copy()->subDays(20),
                'updated_at'            => $now->copy()->subDays(20),
            ],
            [
                'ma_voucher'            => 'VC03',
                'nguoi_tao_id'          => 'ND01', // Super Admin
                'ma_doi_tac'            => null,
                'ma_giam_gia'           => 'SMARTTRIP20',
                'loai_giam_gia'         => 'phan_tram',
                'gia_tri_giam'          => 20.00,
                'gia_tri_don_toi_thieu' => 2000000.00,
                'giam_toi_da'           => 400000.00,
                'ngay_bat_dau'          => $now->copy()->subDays(15),
                'ngay_ket_thuc'         => $now->copy()->addDays(45),
                'gioi_han_su_dung'      => 200,
                'so_lan_da_dung'        => 45,
                'trang_thai_kich_hoat'  => true,
                'created_at'            => $now->copy()->subDays(15),
                'updated_at'            => $now->copy()->subDays(15),
            ],
            [
                'ma_voucher'            => 'VC04',
                'nguoi_tao_id'          => 'ND13', // Đối tác 3 (Sun World)
                'ma_doi_tac'            => 'DT03',
                'ma_giam_gia'           => 'SUNWORLD100',
                'loai_giam_gia'         => 'tien_mat',
                'gia_tri_giam'          => 100000.00,
                'gia_tri_don_toi_thieu' => 800000.00,
                'giam_toi_da'           => 100000.00,
                'ngay_bat_dau'          => $now->copy()->subDays(10),
                'ngay_ket_thuc'         => $now->copy()->addDays(30),
                'gioi_han_su_dung'      => 300,
                'so_lan_da_dung'        => 68,
                'trang_thai_kich_hoat'  => true,
                'created_at'            => $now->copy()->subDays(10),
                'updated_at'            => $now->copy()->subDays(10),
            ],
            [
                'ma_voucher'            => 'VC05',
                'nguoi_tao_id'          => 'ND14', // Đối tác 4 (Danang River Cruise)
                'ma_doi_tac'            => 'DT04',
                'ma_giam_gia'           => 'CRUISE50K',
                'loai_giam_gia'         => 'tien_mat',
                'gia_tri_giam'          => 50000.00,
                'gia_tri_don_toi_thieu' => 300000.00,
                'giam_toi_da'           => 50000.00,
                'ngay_bat_dau'          => $now->copy()->subDays(10),
                'ngay_ket_thuc'         => $now->copy()->addDays(20),
                'gioi_han_su_dung'      => 150,
                'so_lan_da_dung'        => 22,
                'trang_thai_kich_hoat'  => true,
                'created_at'            => $now->copy()->subDays(10),
                'updated_at'            => $now->copy()->subDays(10),
            ],
            [
                'ma_voucher'            => 'VC06',
                'nguoi_tao_id'          => 'ND01', // Super Admin
                'ma_doi_tac'            => null,
                'ma_giam_gia'           => 'DANANGFEST',
                'loai_giam_gia'         => 'phan_tram',
                'gia_tri_giam'          => 15.00,
                'gia_tri_don_toi_thieu' => 1500000.00,
                'giam_toi_da'           => 300000.00,
                'ngay_bat_dau'          => $now->copy()->subDays(5),
                'ngay_ket_thuc'         => $now->copy()->addDays(25),
                'gioi_han_su_dung'      => 100,
                'so_lan_da_dung'        => 18,
                'trang_thai_kich_hoat'  => true,
                'created_at'            => $now->copy()->subDays(5),
                'updated_at'            => $now->copy()->subDays(5),
            ],
            [
                'ma_voucher'            => 'VC07',
                'nguoi_tao_id'          => 'ND15', // Đối tác 5 (Heritage Routes)
                'ma_doi_tac'            => 'DT05',
                'ma_giam_gia'           => 'HERITAGE15',
                'loai_giam_gia'         => 'phan_tram',
                'gia_tri_giam'          => 15.00,
                'gia_tri_don_toi_thieu' => 1000000.00,
                'giam_toi_da'           => 250000.00,
                'ngay_bat_dau'          => $now->copy()->subDays(5),
                'ngay_ket_thuc'         => $now->copy()->addDays(35),
                'gioi_han_su_dung'      => 80,
                'so_lan_da_dung'        => 14,
                'trang_thai_kich_hoat'  => true,
                'created_at'            => $now->copy()->subDays(5),
                'updated_at'            => $now->copy()->subDays(5),
            ],
            [
                'ma_voucher'            => 'VC08',
                'nguoi_tao_id'          => 'ND16', // Đối tác 6 (Miền Trung Explorer)
                'ma_doi_tac'            => 'DT06',
                'ma_giam_gia'           => 'CHAMISLAND10',
                'loai_giam_gia'         => 'phan_tram',
                'gia_tri_giam'          => 10.00,
                'gia_tri_don_toi_thieu' => 700000.00,
                'giam_toi_da'           => 150000.00,
                'ngay_bat_dau'          => $now->copy()->subDays(3),
                'ngay_ket_thuc'         => $now->copy()->addDays(30),
                'gioi_han_su_dung'      => 120,
                'so_lan_da_dung'        => 9,
                'trang_thai_kich_hoat'  => true,
                'created_at'            => $now->copy()->subDays(3),
                'updated_at'            => $now->copy()->subDays(3),
            ],
            [
                'ma_voucher'            => 'VC09',
                'nguoi_tao_id'          => 'ND19', // Đối tác 9 (Hoian Eco)
                'ma_doi_tac'            => 'DT09',
                'ma_giam_gia'           => 'HOIANECO50K',
                'loai_giam_gia'         => 'tien_mat',
                'gia_tri_giam'          => 50000.00,
                'gia_tri_don_toi_thieu' => 400000.00,
                'giam_toi_da'           => 50000.00,
                'ngay_bat_dau'          => $now->copy()->subDays(2),
                'ngay_ket_thuc'         => $now->copy()->addDays(28),
                'gioi_han_su_dung'      => 100,
                'so_lan_da_dung'        => 5,
                'trang_thai_kich_hoat'  => true,
                'created_at'            => $now->copy()->subDays(2),
                'updated_at'            => $now->copy()->subDays(2),
            ],
            [
                'ma_voucher'            => 'VC10',
                'nguoi_tao_id'          => 'ND01', // Super Admin
                'ma_doi_tac'            => null,
                'ma_giam_gia'           => 'VIPMEMBER30',
                'loai_giam_gia'         => 'phan_tram',
                'gia_tri_giam'          => 30.00,
                'gia_tri_don_toi_thieu' => 5000000.00,
                'giam_toi_da'           => 1500000.00,
                'ngay_bat_dau'          => $now->copy()->subDay(),
                'ngay_ket_thuc'         => $now->copy()->addDays(90),
                'gioi_han_su_dung'      => 50,
                'so_lan_da_dung'        => 3,
                'trang_thai_kich_hoat'  => true,
                'created_at'            => $now->copy()->subDay(),
                'updated_at'            => $now->copy()->subDay(),
            ],
            // 11. Voucher tạm dừng (trang_thai_kich_hoat = false)
            [
                'ma_voucher'            => 'VC11',
                'nguoi_tao_id'          => 'ND01',
                'ma_doi_tac'            => null,
                'ma_giam_gia'           => 'SUMMERPAUSE',
                'loai_giam_gia'         => 'phan_tram',
                'gia_tri_giam'          => 25.00,
                'gia_tri_don_toi_thieu' => 1200000.00,
                'giam_toi_da'           => 250000.00,
                'ngay_bat_dau'          => $now->copy()->subDays(15),
                'ngay_ket_thuc'         => $now->copy()->addDays(15),
                'gioi_han_su_dung'      => 80,
                'so_lan_da_dung'        => 20,
                'trang_thai_kich_hoat'  => false,
                'created_at'            => $now->copy()->subDays(15),
                'updated_at'            => $now->copy()->subDays(1),
            ],
            // 12. Voucher đã hết hạn (ngay_ket_thuc < now())
            [
                'ma_voucher'            => 'VC12',
                'nguoi_tao_id'          => 'ND01',
                'ma_doi_tac'            => null,
                'ma_giam_gia'           => 'SPRING2025',
                'loai_giam_gia'         => 'tien_mat',
                'gia_tri_giam'          => 100000.00,
                'gia_tri_don_toi_thieu' => 800000.00,
                'giam_toi_da'           => 100000.00,
                'ngay_bat_dau'          => $now->copy()->subDays(60),
                'ngay_ket_thuc'         => $now->copy()->subDays(5),
                'gioi_han_su_dung'      => 100,
                'so_lan_da_dung'        => 85,
                'trang_thai_kich_hoat'  => true,
                'created_at'            => $now->copy()->subDays(60),
                'updated_at'            => $now->copy()->subDays(5),
            ],
        ];

        // ==========================================================
        // VOUCHER MỞ RỘNG VC13..VC30 (Hội An Heritage, Mỹ Sơn, Summer Sea, Family, Partner...)
        // ==========================================================
        $extra = [
            ['VC13', 'ND01', null,   'HOIANHERITAGE15', 'phan_tram', 15.00,     1000000.00, 300000.00, -12, 75, 200, 46, true,  'Hội An Heritage - giảm 15% các tour phố cổ, làng nghề'],
            ['VC14', 'ND01', null,   'MYSONDISCOVERY',  'tien_mat',  150000.00, 1500000.00, 150000.00, -10, 80, 150, 31, true,  'Mỹ Sơn Discovery - giảm 150K tour Thánh Địa Mỹ Sơn'],
            ['VC15', 'ND01', null,   'SUMMERSEA12',     'phan_tram', 12.00,     800000.00,  200000.00, -20, 40, 300, 118, true, 'Summer Sea - giảm 12% tour biển đảo, lặn san hô'],
            ['VC16', 'ND01', null,   'FAMILYCOMBO10',   'phan_tram', 10.00,     4000000.00, 500000.00, -15, 90, 120, 27, true,  'Family Combo - giảm 10% đơn từ 4 triệu cho nhóm gia đình'],
            ['VC17', 'ND15', 'DT05', 'HERITAGE200K',    'tien_mat',  200000.00, 2000000.00, 200000.00, -8,  60, 80,  17, true,  'Partner Heritage Routes - giảm 200K tour di sản Chăm Pa'],
            ['VC18', 'ND16', 'DT06', 'EXPLORER12',      'phan_tram', 12.00,     900000.00,  180000.00, -7,  50, 100, 23, true,  'Partner Miền Trung Explorer - giảm 12% tour khám phá'],
            ['VC19', 'ND11', 'DT01', 'DISCOVERY300K',   'tien_mat',  300000.00, 2500000.00, 300000.00, -6,  45, 60,  9,  true,  'Partner Việt Discovery - giảm 300K tour 2 ngày 1 đêm'],
            ['VC20', 'ND12', 'DT02', 'SGTOURIST10',     'phan_tram', 10.00,     1200000.00, 250000.00, -9,  55, 90,  21, true,  'Partner Sài Gòn Tourist - giảm 10% tour liên tuyến'],
            ['VC21', 'ND13', 'DT03', 'SUNWORLD80K',     'tien_mat',  80000.00,  900000.00,  80000.00,  -5,  35, 250, 74, true,  'Partner Sun World - giảm 80K combo VinWonders & Bà Nà'],
            ['VC22', 'ND14', 'DT04', 'RIVER10',         'phan_tram', 10.00,     500000.00,  100000.00, -4,  30, 140, 38, true,  'Partner Danang River Cruise - giảm 10% tour sông, biển chiều'],
            ['VC23', 'ND01', null,   'DONGGIANG20',     'phan_tram', 20.00,     1500000.00, 400000.00, -3,  70, 60,  7,  true,  'Cổng Trời Đông Giang - giảm 20% săn mây đại ngàn'],
            ['VC24', 'ND01', null,   'HAIVANLANGCO15',  'phan_tram', 15.00,     600000.00,  150000.00, -3,  65, 100, 12, true,  'Hải Vân - Lăng Cô - Bạch Mã giảm 15%'],
            ['VC25', 'ND01', null,   'CULAOCHAM100K',   'tien_mat',  100000.00, 1000000.00, 100000.00, -2,  50, 180, 41, true,  'Khám phá Cù Lao Chàm - giảm 100K mỗi đơn'],
            ['VC26', 'ND01', null,   'NIGHTHOIAN10',    'phan_tram', 10.00,     700000.00,  120000.00, -2,  45, 200, 55, true,  'Đêm Hội An - Hoa đăng & Ký Ức Hội An giảm 10%'],
            ['VC27', 'ND01', null,   'EARLYBIRD7',      'phan_tram', 7.00,      2000000.00, 350000.00, -1,  120, 300, 4, true,  'Early Bird - đặt sớm tour dài ngày giảm 7%'],
            ['VC28', 'ND01', null,   'FOODIE10',        'phan_tram', 10.00,     400000.00,  80000.00,  -1,  60, 250, 29, true,  'Foodie Quảng Nam - Cao lầu, Mì Quảng, Cơm gà giảm 10%'],
            // Voucher tạm dừng
            ['VC29', 'ND01', null,   'WEEKDAYGO',       'phan_tram', 8.00,      500000.00,  100000.00, -25, 25, 100, 15, false, 'Weekday Go - tạm dừng (đang rà soát điều kiện áp dụng)'],
            // Voucher đã hết hạn
            ['VC30', 'ND01', null,   'TETSALE2025',     'tien_mat',  120000.00, 900000.00,  120000.00, -75, -10, 100, 96, true, 'Tết Sale 2025 - đã kết thúc'],
        ];

        foreach ($extra as [$ma, $tao, $doiTac, $code, $loai, $giaTri, $toiThieu, $toiDa, $startOffset, $endOffset, $gioiHan, $daDung, $kichHoat]) {
            $start = $now->copy()->addDays($startOffset);
            $records[] = [
                'ma_voucher'            => $ma,
                'nguoi_tao_id'          => $tao,
                'ma_doi_tac'            => $doiTac,
                'ma_giam_gia'           => $code,
                'loai_giam_gia'         => $loai,
                'gia_tri_giam'          => $giaTri,
                'gia_tri_don_toi_thieu' => $toiThieu,
                'giam_toi_da'           => $toiDa,
                'ngay_bat_dau'          => $start,
                'ngay_ket_thuc'         => $now->copy()->addDays($endOffset),
                'gioi_han_su_dung'      => $gioiHan,
                'so_lan_da_dung'        => $daDung,
                'trang_thai_kich_hoat'  => $kichHoat,
                'created_at'            => $start,
                'updated_at'            => $now,
            ];
        }

        DB::table('vouchers')->upsert($records, ['ma_voucher']);
    }
}
