<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TheSoThichSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('the_so_thichs')->insert([
            ['ma_the' => 'THE01',  'ten_the' => 'Biển đảo',          'nhom_the' => 'thien_nhien', 'mo_ta' => 'Các bãi biển, vịnh đảo xanh, lặn ngắm san hô'],
            ['ma_the' => 'THE02',  'ten_the' => 'Núi rừng & Thác',   'nhom_the' => 'thien_nhien', 'mo_ta' => 'Khí hậu mát mẻ, đồi núi, suối khoáng, thiên nhiên'],
            ['ma_the' => 'THE03',  'ten_the' => 'Di sản & Lịch sử',  'nhom_the' => 'van_hoa',     'mo_ta' => 'Chùa chiền, lăng tẩm, phố cổ, di tích lịch sử'],
            ['ma_the' => 'THE04',  'ten_the' => 'Check-in sống ảo',  'nhom_the' => 'hoat_dong',   'mo_ta' => 'Điểm chụp ảnh đẹp, view triệu đô, kiến trúc độc đáo'],
            ['ma_the' => 'THE05',  'ten_the' => 'Ẩm thực đặc sản',   'nhom_the' => 'van_hoa',     'mo_ta' => 'Thưởng thức món ngon đường phố, ẩm thực vùng miền'],
            ['ma_the' => 'THE06',  'ten_the' => 'Nghỉ dưỡng & Cafe', 'nhom_the' => 'hoat_dong',   'mo_ta' => 'Thư giãn resort, cafe chill ngắm cảnh ngắm hoàng hôn'],
            ['ma_the' => 'THE07',  'ten_the' => 'Thể thao & Mạo hiểm','nhom_the' => 'hoat_dong',   'mo_ta' => 'Dù lượn, lướt sóng, chèo sup, trekking rừng già'],
            ['ma_the' => 'THE08',  'ten_the' => 'Chữa lành & Tâm linh','nhom_the' => 'van_hoa',    'mo_ta' => 'Thanh tịnh, vãn cảnh chùa, thiền tịnh, suối khoáng'],
            ['ma_the' => 'THE09',  'ten_the' => 'Du lịch gia đình',  'nhom_the' => 'hoat_dong',   'mo_ta' => 'Công viên giải trí, khu vui chơi thân thiện trẻ nhỏ'],
            ['ma_the' => 'THE10', 'ten_the' => 'Cuộc sống về đêm',  'nhom_the' => 'hoat_dong',   'mo_ta' => 'Chợ đêm nhộn nhịp, du thuyền sông Hàn, quán bar pub'],
        ]);
    }
}
