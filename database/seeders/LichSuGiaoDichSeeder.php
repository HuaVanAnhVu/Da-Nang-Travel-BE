<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LichSuGiaoDichSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            [
                'ma_giao_dich'    => 'GD01',
                'ma_hoa_don'      => 'HD01',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 2300000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(10),
                'updated_at'      => now()->subDays(10),
            ],
            [
                'ma_giao_dich'    => 'GD02',
                'ma_hoa_don'      => 'HD02',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 1040000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(9),
                'updated_at'      => now()->subDays(9),
            ],
            [
                'ma_giao_dich'    => 'GD03',
                'ma_hoa_don'      => 'HD03',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 1800000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(8),
                'updated_at'      => now()->subDays(8),
            ],
            [
                'ma_giao_dich'    => 'GD04',
                'ma_hoa_don'      => 'HD04',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 750000.00,
                'nguoi_xac_nhan'  => 'ND01',
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(7),
                'updated_at'      => now()->subDays(7),
            ],
            [
                'ma_giao_dich'    => 'GD05',
                'ma_hoa_don'      => 'HD05',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 1450000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(6),
                'updated_at'      => now()->subDays(6),
            ],
            [
                'ma_giao_dich'    => 'GD06',
                'ma_hoa_don'      => 'HD06',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 1350000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(5),
                'updated_at'      => now()->subDays(5),
            ],
            [
                'ma_giao_dich'    => 'GD07',
                'ma_hoa_don'      => 'HD07',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 1650000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(4),
                'updated_at'      => now()->subDays(4),
            ],
            [
                'ma_giao_dich'    => 'GD08',
                'ma_hoa_don'      => 'HD08',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 700000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 0,
                'created_at'      => now()->subDays(2),
                'updated_at'      => now()->subDays(2),
            ],
            [
                'ma_giao_dich'    => 'GD09',
                'ma_hoa_don'      => 'HD09',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 1300000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDay(),
                'updated_at'      => now()->subDay(),
            ],
            [
                'ma_giao_dich'    => 'GD10',
                'ma_hoa_don'      => 'HD10',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'tien_mat',
                'so_tien'         => 2200000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 0,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'ma_giao_dich'    => 'GD11',
                'ma_hoa_don'      => 'HD11',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 5000000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-10-12 10:00:00',
                'updated_at'      => '2026-10-12 10:00:00',
            ],
            [
                'ma_giao_dich'    => 'GD12',
                'ma_hoa_don'      => 'HD12',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 1000000.00,
                'nguoi_xac_nhan'  => 'ND11',
                'trang_thai'      => 1,
                'created_at'      => '2026-10-18 14:30:00',
                'updated_at'      => '2026-10-18 14:30:00',
            ],
            [
                'ma_giao_dich'    => 'GD13',
                'ma_hoa_don'      => 'HD13',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 3500000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-10-22 09:00:00',
                'updated_at'      => '2026-10-22 09:00:00',
            ],
            [
                'ma_giao_dich'    => 'GD14',
                'ma_hoa_don'      => 'HD14',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 6250000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-11-02 11:00:00',
                'updated_at'      => '2026-11-02 11:00:00',
            ],
            [
                'ma_giao_dich'    => 'GD15',
                'ma_hoa_don'      => 'HD15',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 2200000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-11-08 14:00:00',
                'updated_at'      => '2026-11-08 14:00:00',
            ],
            [
                'ma_giao_dich'    => 'GD16',
                'ma_hoa_don'      => 'HD16',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 5500000.00,
                'nguoi_xac_nhan'  => 'ND11',
                'trang_thai'      => 1,
                'created_at'      => '2026-11-10 16:00:00',
                'updated_at'      => '2026-11-10 16:00:00',
            ],
            [
                'ma_giao_dich'    => 'GD17',
                'ma_hoa_don'      => 'HD17',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 3780000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-11-11 09:00:00',
                'updated_at'      => '2026-11-11 09:00:00',
            ],
            [
                'ma_giao_dich'    => 'GD18',
                'ma_hoa_don'      => 'HD20',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 2450000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-10-15 11:30:00',
                'updated_at'      => '2026-10-15 11:30:00',
            ],
            [
                'ma_giao_dich'    => 'GD19',
                'ma_hoa_don'      => 'HD21',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 980000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-10-25 17:00:00',
                'updated_at'      => '2026-10-25 17:00:00',
            ],
            [
                'ma_giao_dich'    => 'GD20',
                'ma_hoa_don'      => 'HD22',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 2950000.00,
                'nguoi_xac_nhan'  => 'ND12',
                'trang_thai'      => 1,
                'created_at'      => '2026-10-30 09:30:00',
                'updated_at'      => '2026-10-30 09:30:00',
            ],
            [
                'ma_giao_dich'    => 'GD21',
                'ma_hoa_don'      => 'HD23',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 1860000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-11-08 15:30:00',
                'updated_at'      => '2026-11-08 15:30:00',
            ],
            [
                'ma_giao_dich'    => 'GD22',
                'ma_hoa_don'      => 'HD24',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'tien_mat',
                'so_tien'         => 1500000.00,
                'nguoi_xac_nhan'  => 'ND12',
                'trang_thai'      => 1,
                'created_at'      => '2026-11-11 11:00:00',
                'updated_at'      => '2026-11-11 11:00:00',
            ],
            [
                'ma_giao_dich'    => 'GD23',
                'ma_hoa_don'      => 'HD26',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 3600000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-10-20 10:00:00',
                'updated_at'      => '2026-10-20 10:00:00',
            ],
            [
                'ma_giao_dich'    => 'GD24',
                'ma_hoa_don'      => 'HD27',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 1100000.00,
                'nguoi_xac_nhan'  => 'ND14',
                'trang_thai'      => 1,
                'created_at'      => '2026-10-28 15:30:00',
                'updated_at'      => '2026-10-28 15:30:00',
            ],
            [
                'ma_giao_dich'    => 'GD25',
                'ma_hoa_don'      => 'HD28',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 1900000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-11-05 17:30:00',
                'updated_at'      => '2026-11-05 17:30:00',
            ],
            [
                'ma_giao_dich'    => 'GD26',
                'ma_hoa_don'      => 'HD29',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 1600000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-10-24 09:30:00',
                'updated_at'      => '2026-10-24 09:30:00',
            ],
            [
                'ma_giao_dich'    => 'GD27',
                'ma_hoa_don'      => 'HD30',
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'banking',
                'so_tien'         => 2850000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => '2026-10-22 12:00:00',
                'updated_at'      => '2026-10-22 12:00:00',
            ],
        ];

        // Bổ sung 43 giao dịch thanh toán VietQR/tiền mặt & hoàn tiền (GD28 - GD70) cho HD19 & HD31..HD70
        $extraTxSpec = [
            ['GD28', 'HD19', 'thanh_toan', 'banking',  2500000.00,  null,   1, 30],
            ['GD29', 'HD19', 'hoan_tien',  'banking',  2000000.00,  'ND04', 1, 29],
            ['GD30', 'HD31', 'thanh_toan', 'banking',  1600000.00,  null,   1, 16],
            ['GD31', 'HD32', 'thanh_toan', 'banking',  1740000.00,  'ND11', 1, 13],
            ['GD32', 'HD33', 'thanh_toan', 'banking',  3130000.00,  null,   1, 11],
            ['GD33', 'HD34', 'thanh_toan', 'banking',  3600000.00,  'ND13', 1, 14],
            ['GD34', 'HD35', 'thanh_toan', 'banking',  2690000.00,  null,   1, 10],
            ['GD35', 'HD36', 'thanh_toan', 'tien_mat', 1280000.00,  'ND12', 1, 9],
            ['GD36', 'HD37', 'thanh_toan', 'banking',  5170000.00,  'ND04', 1, 18],
            ['GD37', 'HD38', 'thanh_toan', 'banking',  2860000.00,  null,   1, 12],
            ['GD38', 'HD39', 'thanh_toan', 'banking',  1520000.00,  'ND15', 1, 8],
            ['GD39', 'HD40', 'thanh_toan', 'banking',  2650000.00,  null,   1, 15],
            ['GD40', 'HD41', 'thanh_toan', 'tien_mat', 1840000.00,  'ND12', 1, 7],
            ['GD41', 'HD42', 'thanh_toan', 'banking',  1130000.00,  null,   1, 6],
            ['GD42', 'HD43', 'thanh_toan', 'banking',  1680000.00,  null,   1, 5],
            ['GD43', 'HD44', 'thanh_toan', 'banking',  4200000.00,  'ND87', 1, 17],
            ['GD44', 'HD45', 'thanh_toan', 'banking',  8470000.00,  'ND04', 1, 20],
            ['GD45', 'HD46', 'thanh_toan', 'banking',  8280000.00,  'ND04', 1, 22],
            ['GD46', 'HD47', 'thanh_toan', 'tien_mat', 1380000.00,  'ND15', 1, 12],
            ['GD47', 'HD48', 'thanh_toan', 'banking',  2100000.00,  null,   1, 8],
            ['GD48', 'HD49', 'thanh_toan', 'banking',  3950000.00,  'ND13', 1, 14],
            ['GD49', 'HD50', 'thanh_toan', 'banking',  1850000.00,  null,   1, 15],
            ['GD50', 'HD51', 'thanh_toan', 'banking',  1740000.00,  null,   1, 9],
            ['GD51', 'HD52', 'thanh_toan', 'banking',  2520000.00,  'ND11', 1, 13],
            ['GD52', 'HD53', 'thanh_toan', 'tien_mat', 1040000.00,  'ND12', 1, 11],
            ['GD53', 'HD54', 'thanh_toan', 'banking',  1450000.00,  null,   1, 13],
            ['GD54', 'HD55', 'thanh_toan', 'banking',  2100000.00,  null,   1, 11],
            ['GD55', 'HD56', 'thanh_toan', 'banking',  2420000.00,  null,   1, 3],
            ['GD56', 'HD57', 'thanh_toan', 'banking',  1440000.00,  'ND11', 1, 2],
            ['GD57', 'HD58', 'thanh_toan', 'banking',  2590000.00,  null,   1, 3],
            ['GD58', 'HD59', 'thanh_toan', 'banking',  3050000.00,  'ND87', 1, 2],
            ['GD59', 'HD60', 'thanh_toan', 'banking',  1764000.00,  null,   1, 2],
            ['GD60', 'HD61', 'thanh_toan', 'banking',  3280000.00,  null,   1, 3],
            ['GD61', 'HD62', 'thanh_toan', 'tien_mat', 1900000.00,  'ND16', 1, 2],
            ['GD62', 'HD63', 'thanh_toan', 'banking',  5550000.00,  'ND04', 1, 4],
            ['GD63', 'HD64', 'thanh_toan', 'banking',  5880000.00,  'ND87', 1, 3],
            ['GD64', 'HD65', 'thanh_toan', 'banking',  11730000.00, 'ND04', 1, 4],
            ['GD65', 'HD66', 'thanh_toan', 'banking',  2300000.00,  null,   1, 2],
            ['GD66', 'HD67', 'thanh_toan', 'banking',  1950000.00,  null,   0, 1],
            ['GD67', 'HD68', 'thanh_toan', 'tien_mat', 1700000.00,  null,   0, 1],
            ['GD68', 'HD69', 'thanh_toan', 'banking',  1500000.00,  null,   1, 5],
            ['GD69', 'HD69', 'hoan_tien',  'banking',  1500000.00,  'ND87', 1, 4],
            ['GD70', 'HD70', 'thanh_toan', 'banking',  4600000.00,  null,   1, 2],
        ];

        foreach ($extraTxSpec as [$gdCode, $hdCode, $txType, $method, $amount, $confirmer, $txStatus, $daysAgo]) {
            $txTime = now()->subDays($daysAgo)->subHours(2);
            $records[] = [
                'ma_giao_dich'   => $gdCode,
                'ma_hoa_don'     => $hdCode,
                'loai_giao_dich' => $txType,
                'phuong_thuc'    => $method,
                'so_tien'        => $amount,
                'nguoi_xac_nhan' => $confirmer,
                'trang_thai'     => $txStatus,
                'created_at'     => $txTime,
                'updated_at'     => $txTime,
            ];
        }

        DB::table('lich_su_giao_dichs')->upsert($records, ['ma_giao_dich']);

        // =========================================================================
        // ĐỒNG BỘ LỊCH SỬ GIAO DỊCH CHO TOÀN BỘ HÓA ĐƠN ĐÃ THANH TOÁN
        // =========================================================================
        $existingGiaoDichHoaDonIds = DB::table('lich_su_giao_dichs')->pluck('ma_hoa_don')->toArray();
        $missingPaidHoaDons = DB::table('hoa_dons')
            ->where('trang_thai', 'da_thanh_toan')
            ->whereNotIn('ma_hoa_don', $existingGiaoDichHoaDonIds)
            ->get();

        $gateways = ['banking', 'tien_mat'];
        $maxGiaoDichId = 0;
        foreach (DB::table('lich_su_giao_dichs')->pluck('ma_giao_dich') as $_code) {
            $_n = (int) preg_replace('/\D+/', '', (string) $_code);
            if ($_n > $maxGiaoDichId) $maxGiaoDichId = $_n;
        }
        $extraTransactions = [];

        foreach ($missingPaidHoaDons as $hd) {
            $maxGiaoDichId++;
            $gw = $gateways[$maxGiaoDichId % count($gateways)];

            $extraTransactions[] = [
                'ma_giao_dich'   => 'GD' . str_pad((string)$maxGiaoDichId, 2, '0', STR_PAD_LEFT),
                'ma_hoa_don'     => $hd->ma_hoa_don,
                'loai_giao_dich' => 'thanh_toan',
                'phuong_thuc'    => $gw,
                'so_tien'        => $hd->tong_tien,
                'nguoi_xac_nhan' => null,
                'trang_thai'     => 1,
                'created_at'     => $hd->ngay_thanh_toan ?? $hd->created_at,
                'updated_at'     => $hd->ngay_thanh_toan ?? $hd->updated_at,
            ];
        }

        if (!empty($extraTransactions)) {
            foreach (array_chunk($extraTransactions, 100) as $chunk) {
                DB::table('lich_su_giao_dichs')->upsert($chunk, ['ma_giao_dich']);
            }
        }
    }
}
