<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoThichDuKhachSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('so_thich_du_khachs')->insert([
            // Du khách 21 (Nguyễn Văn An)
            ['ma_nguoi_dung' => 'ND21', 'ma_the' => 'THE01',  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND21', 'ma_the' => 'THE04',  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND21', 'ma_the' => 'THE05',  'muc_do_uu_tien' => 4],
            // Du khách 22 (Trần Thị Bình)
            ['ma_nguoi_dung' => 'ND22', 'ma_the' => 'THE02',  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND22', 'ma_the' => 'THE03',  'muc_do_uu_tien' => 4],
            ['ma_nguoi_dung' => 'ND22', 'ma_the' => 'THE06',  'muc_do_uu_tien' => 5],
            // Du khách 23 (Hoàng Thu Hà)
            ['ma_nguoi_dung' => 'ND23', 'ma_the' => 'THE03',  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND23', 'ma_the' => 'THE05',  'muc_do_uu_tien' => 5],
            // Du khách 24 (Đặng Quang Huy)
            ['ma_nguoi_dung' => 'ND24', 'ma_the' => 'THE07',  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND24', 'ma_the' => 'THE01',  'muc_do_uu_tien' => 4],
            // Du khách 25 (Vũ Mai Phương)
            ['ma_nguoi_dung' => 'ND25', 'ma_the' => 'THE04',  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND25', 'ma_the' => 'THE06',  'muc_do_uu_tien' => 4],
            // Du khách 26 (Trương Quốc Bảo)
            ['ma_nguoi_dung' => 'ND26', 'ma_the' => 'THE06',  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 'ND26', 'ma_the' => 'THE09',  'muc_do_uu_tien' => 5],
            // Du khách 27 (Lê Thị Mai)
            ['ma_nguoi_dung' => 'ND27', 'ma_the' => 'THE10', 'muc_do_uu_tien' => 5],
            // Du khách 28 (Nguyễn Đức Thắng)
            ['ma_nguoi_dung' => 'ND28', 'ma_the' => 'THE08',  'muc_do_uu_tien' => 5],
            // Du khách 29 (Phan Nhật Minh)
            ['ma_nguoi_dung' => 'ND29', 'ma_the' => 'THE09',  'muc_do_uu_tien' => 4],
        ]);
    }
}
