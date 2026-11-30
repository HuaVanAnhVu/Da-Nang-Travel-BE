<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiaDiemYeuThichSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('dia_diem_yeu_thichs')->insert([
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
            ['ma_nguoi_dung' => 'ND27', 'ma_dia_diem' => 'POI10', 'created_at' => $now->copy()->subDays(3),  'updated_at' => $now->copy()->subDays(3)],
            ['ma_nguoi_dung' => 'ND28', 'ma_dia_diem' => 'POI02',  'created_at' => $now->copy()->subDays(2),  'updated_at' => $now->copy()->subDays(2)],
        ]);
    }
}
