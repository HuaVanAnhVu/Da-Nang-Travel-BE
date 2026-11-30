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
