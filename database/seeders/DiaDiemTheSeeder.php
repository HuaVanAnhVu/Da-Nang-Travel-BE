<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiaDiemTheSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            // 1. Bà Nà Hills: Núi rừng (2), Check-in (4), Du lịch gia đình (9)
            ['ma_dia_diem' => 'POI01', 'ma_the' => 'THE02'],
            ['ma_dia_diem' => 'POI01', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI01', 'ma_the' => 'THE09'],
            // 2. Sơn Trà: Biển đảo (1), Di sản (3), Tâm linh (8)
            ['ma_dia_diem' => 'POI02', 'ma_the' => 'THE01'],
            ['ma_dia_diem' => 'POI02', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI02', 'ma_the' => 'THE08'],
            // 3. Ngũ Hành Sơn: Di sản (3), Check-in (4), Tâm linh (8)
            ['ma_dia_diem' => 'POI03', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI03', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI03', 'ma_the' => 'THE08'],
            // 4. Cầu Rồng: Check-in (4), Cuộc sống về đêm (10)
            ['ma_dia_diem' => 'POI04', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI04', 'ma_the' => 'THE10'],
            // 5. Bãi biển Mỹ Khê: Biển đảo (1), Thể thao (7), Nghỉ dưỡng (6)
            ['ma_dia_diem' => 'POI05', 'ma_the' => 'THE01'],
            ['ma_dia_diem' => 'POI05', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI05', 'ma_the' => 'THE07'],
            // 6. Chợ Hàn: Ẩm thực (5), Check-in (4)
            ['ma_dia_diem' => 'POI06', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI06', 'ma_the' => 'THE05'],
            // 7. Bảo Tàng Chăm: Di sản (3), Check-in (4)
            ['ma_dia_diem' => 'POI07', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI07', 'ma_the' => 'THE04'],
            // 8. Núi Thần Tài: Núi rừng (2), Nghỉ dưỡng (6), Du lịch gia đình (9)
            ['ma_dia_diem' => 'POI08', 'ma_the' => 'THE02'],
            ['ma_dia_diem' => 'POI08', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI08', 'ma_the' => 'THE09'],
            // 9. Phố Cổ Hội An: Di sản (3), Check-in (4), Ẩm thực (5), Cuộc sống về đêm (10)
            ['ma_dia_diem' => 'POI09', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI09', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI09', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI09', 'ma_the' => 'THE10'],
            // 10. Rừng Dừa Bảy Mẫu: Check-in (4), Du lịch gia đình (9)
            ['ma_dia_diem' => 'POI10', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI10', 'ma_the' => 'THE09'],
            // 11. Cầu Sông Hàn: Check-in (4), Cuộc sống về đêm (10)
            ['ma_dia_diem' => 'POI11', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI11', 'ma_the' => 'THE10'],
            // 12. Công Viên APEC: Check-in (4), Di sản (3)
            ['ma_dia_diem' => 'POI12', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI12', 'ma_the' => 'THE03'],
            // 13. Đỉnh Bàn Cờ: Núi rừng (2), Check-in (4), Thể thao (7)
            ['ma_dia_diem' => 'POI13', 'ma_the' => 'THE02'],
            ['ma_dia_diem' => 'POI13', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI13', 'ma_the' => 'THE07'],
            // 14. Làng Đá Non Nước: Di sản (3), Check-in (4)
            ['ma_dia_diem' => 'POI14', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI14', 'ma_the' => 'THE04'],
            // 15. Chợ Đêm Sơn Trà: Ẩm thực (5), Cuộc sống về đêm (10), Check-in (4)
            ['ma_dia_diem' => 'POI15', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI15', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI15', 'ma_the' => 'THE10'],
            // 16. Suối Lương: Núi rừng (2), Nghỉ dưỡng (6), Du lịch gia đình (9)
            ['ma_dia_diem' => 'POI16', 'ma_the' => 'THE02'],
            ['ma_dia_diem' => 'POI16', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI16', 'ma_the' => 'THE09'],
            // 17. Công Viên Biển Đông: Biển đảo (1), Thể thao (7), Check-in (4)
            ['ma_dia_diem' => 'POI17', 'ma_the' => 'THE01'],
            ['ma_dia_diem' => 'POI17', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI17', 'ma_the' => 'THE07'],
            // 18. Làng Chiếu Cẩm Nê: Di sản (3), Ẩm thực (5)
            ['ma_dia_diem' => 'POI18', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI18', 'ma_the' => 'THE05'],
            // 19. Bãi Rạng: Biển đảo (1), Thể thao (7)
            ['ma_dia_diem' => 'POI19', 'ma_the' => 'THE01'],
            ['ma_dia_diem' => 'POI19', 'ma_the' => 'THE07'],
            // 20. Bãi Đá Đen: Biển đảo (1), Núi rừng (2)
            ['ma_dia_diem' => 'POI20', 'ma_the' => 'THE01'],
            ['ma_dia_diem' => 'POI20', 'ma_the' => 'THE02'],

            // 21 - 25: Chuỗi khách sạn & Resort nghỉ dưỡng 5 sao
            ['ma_dia_diem' => 'POI21', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI21', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI21', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI22', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI22', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI22', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI23', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI23', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI23', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI24', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI24', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI24', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI25', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI25', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI25', 'ma_the' => 'THE09'],

            // 26 - 28: Điểm vui chơi & Check-in
            ['ma_dia_diem' => 'POI26', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI26', 'ma_the' => 'THE09'], ['ma_dia_diem' => 'POI26', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI27', 'ma_the' => 'THE09'], ['ma_dia_diem' => 'POI27', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI27', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI28', 'ma_the' => 'THE09'], ['ma_dia_diem' => 'POI28', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI28', 'ma_the' => 'THE04'],

            // 29 - 33: Ẩm thực & Đặc sản địa phương
            ['ma_dia_diem' => 'POI29', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI29', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI30', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI30', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI31', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI31', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI32', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI32', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI32', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI33', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI33', 'ma_the' => 'THE04'],

            // 34 - 36: Điểm tâm linh & Chùa chiền
            ['ma_dia_diem' => 'POI34', 'ma_the' => 'THE08'], ['ma_dia_diem' => 'POI34', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI34', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI35', 'ma_the' => 'THE08'], ['ma_dia_diem' => 'POI35', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI35', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI36', 'ma_the' => 'THE08'], ['ma_dia_diem' => 'POI36', 'ma_the' => 'THE03'],

            // 37 - 39: Chợ đêm & Phố đi bộ
            ['ma_dia_diem' => 'POI37', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI37', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI38', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI38', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI39', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI39', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI39', 'ma_the' => 'THE04'],

            // 40 - 42: Bảo tàng & Không gian nghệ thuật
            ['ma_dia_diem' => 'POI40', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI40', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI41', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI41', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI42', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI42', 'ma_the' => 'THE04'],

            // 43 - 49: Bổ sung Khách sạn & Resort cao cấp
            ['ma_dia_diem' => 'POI43', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI43', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI43', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI44', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI44', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI44', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI45', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI45', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI45', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI46', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI46', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI46', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI47', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI47', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI47', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI48', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI48', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI49', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI49', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI49', 'ma_the' => 'THE04'],

            // 50 - 51: Sinh thái & Trượt thác
            ['ma_dia_diem' => 'POI50', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI50', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI50', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI51', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI51', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI51', 'ma_the' => 'THE07'],

            // 52 - 53: Di tích lịch sử
            ['ma_dia_diem' => 'POI52', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI53', 'ma_the' => 'THE03'],

            // 54 - 55: Bãi biển
            ['ma_dia_diem' => 'POI54', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI54', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI54', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI55', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI55', 'ma_the' => 'THE06'],
        ];

        DB::table('dia_diem_thes')->upsert($tags, ['ma_dia_diem', 'ma_the']);
    }
}
