<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HoaDonSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $records = [
            [
                'ma_hoa_don'      => 'HD01',
                'ma_dat_tour'     => 'DD01',
                'tong_tien'       => 2300000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => $now->copy()->subDays(10),
                'created_at'      => $now->copy()->subDays(10),
                'updated_at'      => $now->copy()->subDays(10),
            ],
            [
                'ma_hoa_don'      => 'HD02',
                'ma_dat_tour'     => 'DD02',
                'tong_tien'       => 1040000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => $now->copy()->subDays(9),
                'created_at'      => $now->copy()->subDays(9),
                'updated_at'      => $now->copy()->subDays(9),
            ],
            [
                'ma_hoa_don'      => 'HD03',
                'ma_dat_tour'     => 'DD03',
                'tong_tien'       => 1800000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => $now->copy()->subDays(8),
                'created_at'      => $now->copy()->subDays(8),
                'updated_at'      => $now->copy()->subDays(8),
            ],
            [
                'ma_hoa_don'      => 'HD04',
                'ma_dat_tour'     => 'DD04',
                'tong_tien'       => 750000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => $now->copy()->subDays(7),
                'created_at'      => $now->copy()->subDays(7),
                'updated_at'      => $now->copy()->subDays(7),
            ],
            [
                'ma_hoa_don'      => 'HD05',
                'ma_dat_tour'     => 'DD05',
                'tong_tien'       => 1450000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => $now->copy()->subDays(6),
                'created_at'      => $now->copy()->subDays(6),
                'updated_at'      => $now->copy()->subDays(6),
            ],
            [
                'ma_hoa_don'      => 'HD06',
                'ma_dat_tour'     => 'DD06',
                'tong_tien'       => 1350000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => $now->copy()->subDays(5),
                'created_at'      => $now->copy()->subDays(5),
                'updated_at'      => $now->copy()->subDays(5),
            ],
            [
                'ma_hoa_don'      => 'HD07',
                'ma_dat_tour'     => 'DD07',
                'tong_tien'       => 1650000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => $now->copy()->subDays(4),
                'created_at'      => $now->copy()->subDays(4),
                'updated_at'      => $now->copy()->subDays(4),
            ],
            [
                'ma_hoa_don'      => 'HD08',
                'ma_dat_tour'     => 'DD08',
                'tong_tien'       => 700000.00,
                'trang_thai'      => 'chua_thanh_toan',
                'ngay_thanh_toan' => null,
                'created_at'      => $now->copy()->subDays(2),
                'updated_at'      => $now->copy()->subDays(2),
            ],
            [
                'ma_hoa_don'      => 'HD09',
                'ma_dat_tour'     => 'DD09',
                'tong_tien'       => 1300000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => $now->copy()->subDay(),
                'created_at'      => $now->copy()->subDay(),
                'updated_at'      => $now->copy()->subDay(),
            ],
            [
                'ma_hoa_don'      => 'HD10',
                'ma_dat_tour'     => 'DD10',
                'tong_tien'       => 2200000.00,
                'trang_thai'      => 'chua_thanh_toan',
                'ngay_thanh_toan' => null,
                'created_at'      => $now->copy(),
                'updated_at'      => $now->copy(),
            ],
            [
                'ma_hoa_don'      => 'HD11',
                'ma_dat_tour'     => 'DD11',
                'tong_tien'       => 5000000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-10-12 10:00:00',
                'created_at'      => '2026-10-12 09:30:00',
                'updated_at'      => '2026-10-12 10:00:00',
            ],
            [
                'ma_hoa_don'      => 'HD12',
                'ma_dat_tour'     => 'DD12',
                'tong_tien'       => 1000000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-10-18 14:30:00',
                'created_at'      => '2026-10-18 14:00:00',
                'updated_at'      => '2026-10-18 14:30:00',
            ],
            [
                'ma_hoa_don'      => 'HD13',
                'ma_dat_tour'     => 'DD13',
                'tong_tien'       => 3500000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-10-22 09:00:00',
                'created_at'      => '2026-10-22 08:30:00',
                'updated_at'      => '2026-10-22 09:00:00',
            ],
            [
                'ma_hoa_don'      => 'HD14',
                'ma_dat_tour'     => 'DD14',
                'tong_tien'       => 6250000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-11-02 11:00:00',
                'created_at'      => '2026-11-02 10:30:00',
                'updated_at'      => '2026-11-02 11:00:00',
            ],
            [
                'ma_hoa_don'      => 'HD15',
                'ma_dat_tour'     => 'DD15',
                'tong_tien'       => 2200000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-11-08 14:00:00',
                'created_at'      => '2026-11-08 13:15:00',
                'updated_at'      => '2026-11-08 14:00:00',
            ],
            [
                'ma_hoa_don'      => 'HD16',
                'ma_dat_tour'     => 'DD16',
                'tong_tien'       => 5500000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-11-10 16:00:00',
                'created_at'      => '2026-11-10 15:00:00',
                'updated_at'      => '2026-11-10 16:00:00',
            ],
            [
                'ma_hoa_don'      => 'HD17',
                'ma_dat_tour'     => 'DD17',
                'tong_tien'       => 3780000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-11-11 09:00:00',
                'created_at'      => '2026-11-11 08:20:00',
                'updated_at'      => '2026-11-11 09:00:00',
            ],
            [
                'ma_hoa_don'      => 'HD18',
                'ma_dat_tour'     => 'DD18',
                'tong_tien'       => 2500000.00,
                'trang_thai'      => 'chua_thanh_toan',
                'ngay_thanh_toan' => null,
                'created_at'      => '2026-11-12 11:30:00',
                'updated_at'      => '2026-11-12 11:30:00',
            ],
            [
                'ma_hoa_don'      => 'HD19',
                'ma_dat_tour'     => 'DD19',
                'tong_tien'       => 2500000.00,
                'trang_thai'      => 'hoan_tien',
                'ngay_thanh_toan' => '2026-11-05 14:15:00',
                'created_at'      => '2026-11-05 14:00:00',
                'updated_at'      => '2026-11-06 09:15:00',
            ],
            [
                'ma_hoa_don'      => 'HD20',
                'ma_dat_tour'     => 'DD20',
                'tong_tien'       => 2450000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-10-15 11:30:00',
                'created_at'      => '2026-10-15 11:00:00',
                'updated_at'      => '2026-10-15 11:30:00',
            ],
            [
                'ma_hoa_don'      => 'HD21',
                'ma_dat_tour'     => 'DD21',
                'tong_tien'       => 980000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-10-25 17:00:00',
                'created_at'      => '2026-10-25 16:30:00',
                'updated_at'      => '2026-10-25 17:00:00',
            ],
            [
                'ma_hoa_don'      => 'HD22',
                'ma_dat_tour'     => 'DD22',
                'tong_tien'       => 2950000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-10-30 09:30:00',
                'created_at'      => '2026-10-30 09:00:00',
                'updated_at'      => '2026-10-30 09:30:00',
            ],
            [
                'ma_hoa_don'      => 'HD23',
                'ma_dat_tour'     => 'DD23',
                'tong_tien'       => 1860000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-11-08 15:30:00',
                'created_at'      => '2026-11-08 15:00:00',
                'updated_at'      => '2026-11-08 15:30:00',
            ],
            [
                'ma_hoa_don'      => 'HD24',
                'ma_dat_tour'     => 'DD24',
                'tong_tien'       => 1500000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-11-11 11:00:00',
                'created_at'      => '2026-11-11 10:45:00',
                'updated_at'      => '2026-11-11 11:00:00',
            ],
            [
                'ma_hoa_don'      => 'HD25',
                'ma_dat_tour'     => 'DD25',
                'tong_tien'       => 1160000.00,
                'trang_thai'      => 'chua_thanh_toan',
                'ngay_thanh_toan' => null,
                'created_at'      => '2026-11-12 14:00:00',
                'updated_at'      => '2026-11-12 14:00:00',
            ],
            [
                'ma_hoa_don'      => 'HD26',
                'ma_dat_tour'     => 'DD26',
                'tong_tien'       => 3600000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-10-20 10:00:00',
                'created_at'      => '2026-10-20 09:30:00',
                'updated_at'      => '2026-10-20 10:00:00',
            ],
            [
                'ma_hoa_don'      => 'HD27',
                'ma_dat_tour'     => 'DD27',
                'tong_tien'       => 1100000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-10-28 15:30:00',
                'created_at'      => '2026-10-28 15:00:00',
                'updated_at'      => '2026-10-28 15:30:00',
            ],
            [
                'ma_hoa_don'      => 'HD28',
                'ma_dat_tour'     => 'DD28',
                'tong_tien'       => 1900000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-11-05 17:30:00',
                'created_at'      => '2026-11-05 17:00:00',
                'updated_at'      => '2026-11-05 17:30:00',
            ],
            [
                'ma_hoa_don'      => 'HD29',
                'ma_dat_tour'     => 'DD29',
                'tong_tien'       => 1600000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-10-24 09:30:00',
                'created_at'      => '2026-10-24 09:00:00',
                'updated_at'      => '2026-10-24 09:30:00',
            ],
            [
                'ma_hoa_don'      => 'HD30',
                'ma_dat_tour'     => 'DD30',
                'tong_tien'       => 2850000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_thanh_toan' => '2026-10-22 12:00:00',
                'created_at'      => '2026-10-22 11:30:00',
                'updated_at'      => '2026-10-22 12:00:00',
            ],
        ];

        DB::table('hoa_dons')->upsert($records, ['ma_hoa_don']);

        // =========================================================================
        // ĐỒNG BỘ HÓA ĐƠN CHO TOÀN BỘ ĐƠN ĐẶT TOUR
        // =========================================================================
        $existingHoaDonDatTourIds = DB::table('hoa_dons')->pluck('ma_dat_tour')->toArray();
        $missingBookings = DB::table('dat_tours')
            ->whereNotIn('ma_dat_tour', $existingHoaDonDatTourIds)
            ->get();

        $maxHoaDonId = 0;
        foreach (DB::table('hoa_dons')->pluck('ma_hoa_don') as $_code) {
            $_n = (int) preg_replace('/\D+/', '', (string) $_code);
            if ($_n > $maxHoaDonId) $maxHoaDonId = $_n;
        }
        $extraHoaDons = [];

        foreach ($missingBookings as $b) {
            $maxHoaDonId++;
            $isCancelled = in_array($b->trang_thai, ['da_huy', 'tu_choi'], true);
            $isPaid = !$isCancelled && ($b->trang_thai !== 'cho_thanh_toan');
            $hdStatus = $isCancelled
                ? (((float)($b->so_tien_hoan_lai ?? 0) > 0) ? 'hoan_tien' : 'huy')
                : ($isPaid ? 'da_thanh_toan' : 'chua_thanh_toan');

            $extraHoaDons[] = [
                'ma_hoa_don'      => 'HD' . str_pad((string)$maxHoaDonId, 2, '0', STR_PAD_LEFT),
                'ma_dat_tour'     => $b->ma_dat_tour,
                'tong_tien'       => $b->thanh_tien,
                'trang_thai'      => $hdStatus,
                'ngay_thanh_toan' => $isPaid ? $b->created_at : null,
                'created_at'      => $b->created_at,
                'updated_at'      => $b->updated_at,
            ];
        }

        if (!empty($extraHoaDons)) {
            foreach (array_chunk($extraHoaDons, 100) as $chunk) {
                DB::table('hoa_dons')->upsert($chunk, ['ma_hoa_don']);
            }
        }
    }
}
