<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoThichDuKhachSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $rows = [];
        $allTags = [];
        for ($i = 1; $i <= 24; $i++) {
            $allTags[] = 'THE' . str_pad((string)$i, 2, '0', STR_PAD_LEFT);
        }

        // Gán sở thích phong phú cho khách hàng ND21..ND30, ND37..ND76, ND89..ND100
        $customerIds = array_merge(range(21, 30), range(37, 76), range(89, 100));
        foreach ($customerIds as $idx => $num) {
            $uid = 'ND' . str_pad((string)$num, 2, '0', STR_PAD_LEFT);
            // Mỗi khách hàng có 4-5 sở thích đa dạng phủ toàn bộ THE01..THE24
            $picked = [];
            for ($k = 0; $k < 5; $k++) {
                $tag = $allTags[($idx * 3 + $k * 5) % 24];
                if (in_array($tag, $picked, true)) continue;
                $picked[] = $tag;
                $rows[] = [
                    'ma_nguoi_dung' => $uid,
                    'ma_the'        => $tag,
                    'muc_do_uu_tien' => 3 + (($idx + $k) % 3), // 3..5
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ];
            }
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('so_thich_du_khachs')->upsert($chunk, ['ma_nguoi_dung', 'ma_the']);
        }
    }
}