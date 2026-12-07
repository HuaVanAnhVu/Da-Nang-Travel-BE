<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoThichDuKhachSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $rows = [
            // Du khách 21 (Nguyễn Văn An)
            ['ma_nguoi_dung' => 'ND21', 'ma_the' => 'THE01', 'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND21', 'ma_the' => 'THE04', 'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND21', 'ma_the' => 'THE05', 'muc_do_uu_tien' => 4],
            // Du khách 22 (Trần Thị Bình)
            ['ma_nguoi_dung' => 'ND22', 'ma_the' => 'THE02', 'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND22', 'ma_the' => 'THE03', 'muc_do_uu_tien' => 4],
            ['ma_nguoi_dung' => 'ND22', 'ma_the' => 'THE06', 'muc_do_uu_tien' => 5],
            // Du khách 23 (Hoàng Thu Hà)
            ['ma_nguoi_dung' => 'ND23', 'ma_the' => 'THE03', 'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND23', 'ma_the' => 'THE05', 'muc_do_uu_tien' => 5],
            // Du khách 24 (Đặng Quang Huy)
            ['ma_nguoi_dung' => 'ND24', 'ma_the' => 'THE07', 'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND24', 'ma_the' => 'THE01', 'muc_do_uu_tien' => 4],
            // Du khách 25 (Vũ Mai Phương)
            ['ma_nguoi_dung' => 'ND25', 'ma_the' => 'THE04', 'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND25', 'ma_the' => 'THE06', 'muc_do_uu_tien' => 4],
            // Du khách 26 (Trương Quốc Bảo)
            ['ma_nguoi_dung' => 'ND26', 'ma_the' => 'THE06', 'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND26', 'ma_the' => 'THE09', 'muc_do_uu_tien' => 5],
            // Du khách 27 (Lê Thị Mai)
            ['ma_nguoi_dung' => 'ND27', 'ma_the' => 'THE10', 'muc_do_uu_tien' => 5],
            // Du khách 28 (Nguyễn Đức Thắng)
            ['ma_nguoi_dung' => 'ND28', 'ma_the' => 'THE08', 'muc_do_uu_tien' => 5],
            // Du khách 29 (Phan Nhật Minh)
            ['ma_nguoi_dung' => 'ND29', 'ma_the' => 'THE09', 'muc_do_uu_tien' => 4],
        ];

        $tagPool = ['THE01', 'THE02', 'THE03', 'THE04', 'THE05', 'THE06', 'THE07', 'THE08', 'THE09', 'THE10'];
        // Mở rộng sở thích cho ND27..ND76 (mỗi khách 2-3 thẻ không trùng lặp)
        $extraMappings = [
            'ND27' => [['THE04', 4], ['THE05', 5]],
            'ND28' => [['THE03', 4], ['THE06', 4]],
            'ND29' => [['THE01', 5], ['THE05', 4]],
        ];
        for ($u = 30; $u <= 76; $u++) {
            $uid = 'ND' . $u;
            $t1 = $tagPool[($u * 3) % 10];
            $t2 = $tagPool[($u * 3 + 2) % 10];
            $t3 = $tagPool[($u * 3 + 5) % 10];
            $extraMappings[$uid] = [
                [$t1, 5],
                [$t2, 4],
                [$t3, ($u % 2 === 0) ? 4 : 3],
            ];
        }

        foreach ($extraMappings as $uid => $pairs) {
            foreach ($pairs as [$tag, $prio]) {
                $rows[] = [
                    'ma_nguoi_dung'  => $uid,
                    'ma_the'         => $tag,
                    'muc_do_uu_tien' => $prio,
                ];
            }
        }

        foreach ($rows as &$r) {
            $r['created_at'] = $now;
            $r['updated_at'] = $now;
        }
        unset($r);

        DB::table('so_thich_du_khachs')->upsert(
            $rows,
            ['ma_nguoi_dung', 'ma_the'],
            ['muc_do_uu_tien', 'updated_at']
        );
    }
}
