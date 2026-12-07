<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiaDiemYeuThichSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $rows = [
            ['ma_nguoi_dung' => 'ND21', 'ma_dia_diem' => 'POI01',  'created_at' => $now->copy()->subDays(20), 'updated_at' => $now->copy()->subDays(20)],
            ['ma_nguoi_dung' => 'ND21', 'ma_dia_diem' => 'POI02',  'created_at' => $now->copy()->subDays(18), 'updated_at' => $now->copy()->subDays(18)],
            ['ma_nguoi_dung' => 'ND22', 'ma_dia_diem' => 'POI03',  'created_at' => $now->copy()->subDays(15), 'updated_at' => $now->copy()->subDays(15)],
            ['ma_nguoi_dung' => 'ND22', 'ma_dia_diem' => 'POI09',  'created_at' => $now->copy()->subDays(12), 'updated_at' => $now->copy()->subDays(12)],
            ['ma_nguoi_dung' => 'ND23', 'ma_dia_diem' => 'POI04',  'created_at' => $now->copy()->subDays(10), 'updated_at' => $now->copy()->subDays(10)],
            ['ma_nguoi_dung' => 'ND23', 'ma_dia_diem' => 'POI06',  'created_at' => $now->copy()->subDays(8),  'updated_at' => $now->copy()->subDays(8)],
            ['ma_nguoi_dung' => 'ND24', 'ma_dia_diem' => 'POI05',  'created_at' => $now->copy()->subDays(7),  'updated_at' => $now->copy()->subDays(7)],
            ['ma_nguoi_dung' => 'ND25', 'ma_dia_diem' => 'POI01',  'created_at' => $now->copy()->subDays(6),  'updated_at' => $now->copy()->subDays(6)],
            ['ma_nguoi_dung' => 'ND25', 'ma_dia_diem' => 'POI08',  'created_at' => $now->copy()->subDays(5),  'updated_at' => $now->copy()->subDays(5)],
            ['ma_nguoi_dung' => 'ND26', 'ma_dia_diem' => 'POI09',  'created_at' => $now->copy()->subDays(4),  'updated_at' => $now->copy()->subDays(4)],
            ['ma_nguoi_dung' => 'ND27', 'ma_dia_diem' => 'POI10',  'created_at' => $now->copy()->subDays(3),  'updated_at' => $now->copy()->subDays(3)],
            ['ma_nguoi_dung' => 'ND28', 'ma_dia_diem' => 'POI02',  'created_at' => $now->copy()->subDays(2),  'updated_at' => $now->copy()->subDays(2)],
        ];

        $highlightPois = [
            'POI151', 'POI152', 'POI153', 'POI154', 'POI155', 'POI156', 'POI158', 'POI160',
            'POI161', 'POI162', 'POI163', 'POI164', 'POI165', 'POI166', 'POI167', 'POI168',
            'POI169', 'POI170', 'POI181', 'POI184', 'POI185', 'POI202', 'POI203', 'POI226',
            'POI227', 'POI238', 'POI241', 'POI04',  'POI05',  'POI07',  'POI26',  'POI91',
            'POI99',  'POI117', 'POI122', 'POI133', 'POI136', 'POI146', 'POI149', 'POI150',
        ];

        $existingPairs = [];
        foreach ($rows as $row) {
            $existingPairs[$row['ma_nguoi_dung'] . '|' . $row['ma_dia_diem']] = true;
        }

        // Bổ sung thêm 96 lượt yêu thích trên ND21..ND76
        $added = 0;
        for ($u = 21; $u <= 76 && $added < 96; $u++) {
            $uid = 'ND' . $u;
            for ($k = 0; $k < 2 && $added < 96; $k++) {
                $poi = $highlightPois[($u * 3 + $k * 7) % count($highlightPois)];
                $key = $uid . '|' . $poi;
                if (isset($existingPairs[$key])) {
                    continue;
                }
                $existingPairs[$key] = true;
                $ts = $now->copy()->subDays(1 + (($u + $k) % 25));
                $rows[] = [
                    'ma_nguoi_dung' => $uid,
                    'ma_dia_diem'   => $poi,
                    'created_at'    => $ts,
                    'updated_at'    => $ts,
                ];
                $added++;
            }
        }

        DB::table('dia_diem_yeu_thichs')->upsert(
            $rows,
            ['ma_nguoi_dung', 'ma_dia_diem'],
            ['updated_at']
        );
    }
}
