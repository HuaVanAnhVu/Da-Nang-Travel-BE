<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhMucDiaDiemSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('danh_muc_dia_diems')->insert([
            ['ma_danh_muc' => 'DM01',  'ten_danh_muc' => 'Danh lam thắng cảnh',             'bieu_tuong' => 'fa-mountain-sun',   'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 'DM02',  'ten_danh_muc' => 'Di tích lịch sử & Văn hóa',        'bieu_tuong' => 'fa-landmark',       'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 'DM03',  'ten_danh_muc' => 'Điểm vui chơi & Check-in',         'bieu_tuong' => 'fa-camera-retro',   'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 'DM04',  'ten_danh_muc' => 'Ẩm thực & Đặc sản địa phương',    'bieu_tuong' => 'fa-utensils',       'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 'DM05',  'ten_danh_muc' => 'Khu du lịch sinh thái',           'bieu_tuong' => 'fa-tree',           'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 'DM06',  'ten_danh_muc' => 'Bãi biển & Thể thao nước',        'bieu_tuong' => 'fa-umbrella-beach', 'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 'DM07',  'ten_danh_muc' => 'Điểm tâm linh & Chùa chiền',      'bieu_tuong' => 'fa-place-of-worship','created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 'DM08',  'ten_danh_muc' => 'Chợ đêm & Phố đi bộ',            'bieu_tuong' => 'fa-bag-shopping',   'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 'DM09',  'ten_danh_muc' => 'Khách sạn & Resort nghỉ dưỡng',   'bieu_tuong' => 'fa-hotel',          'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 'DM10', 'ten_danh_muc' => 'Bảo tàng & Không gian nghệ thuật', 'bieu_tuong' => 'fa-palette',        'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
