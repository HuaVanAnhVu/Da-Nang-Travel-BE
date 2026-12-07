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

            // 56 - 60: Bổ sung Đà Nẵng
            ['ma_dia_diem' => 'POI56', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI56', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI57', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI57', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI57', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI58', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI58', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI58', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI59', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI60', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI60', 'ma_the' => 'THE08'],

            // 61 - 68: Tham quan, Check-in, Bảo tàng, Công viên, Danh thắng
            ['ma_dia_diem' => 'POI61', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI61', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI61', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI62', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI62', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI62', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI63', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI63', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI63', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI64', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI64', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI64', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI64', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI65', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI65', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI65', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI66', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI66', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI66', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI67', 'ma_the' => 'THE09'], ['ma_dia_diem' => 'POI67', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI67', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI68', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI68', 'ma_the' => 'THE09'],

            // 69 - 77: Ẩm thực sáng, trưa, tối & Quán cà phê
            ['ma_dia_diem' => 'POI69', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI69', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI70', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI71', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI72', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI72', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI73', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI73', 'ma_the' => 'THE01'],
            ['ma_dia_diem' => 'POI74', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI74', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI75', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI75', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI76', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI76', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI76', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI77', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI77', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI77', 'ma_the' => 'THE05'],

            // 78 - 84: Giải trí đêm, Quán nhậu đêm, Rooftop Bar & Pub
            ['ma_dia_diem' => 'POI78', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI78', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI78', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI79', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI79', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI79', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI80', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI80', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI81', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI81', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI82', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI82', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI82', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI83', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI83', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI84', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI84', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI84', 'ma_the' => 'THE06'],

            // 85 - 90: Khách sạn & Homestay bình dân - tầm trung tại Hải Châu & Sơn Trà
            ['ma_dia_diem' => 'POI85', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI85', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI86', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI86', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI87', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI87', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI88', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI88', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI88', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI89', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI89', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI90', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI90', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI90', 'ma_the' => 'THE04'],

            // 91 - 108: Tham quan, Di sản, Bảo tàng, Biển, Sinh thái, Tâm linh
            ['ma_dia_diem' => 'POI91', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI91', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI91', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI92', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI92', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI93', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI93', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI93', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI94', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI94', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI94', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI95', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI95', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI95', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI96', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI96', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI97', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI97', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI98', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI98', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI99', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI99', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI99', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI100', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI100', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI101', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI101', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI102', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI102', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI102', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI103', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI103', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI103', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI104', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI104', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI104', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI105', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI105', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI106', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI106', 'ma_the' => 'THE09'], ['ma_dia_diem' => 'POI106', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI107', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI107', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI107', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI108', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI108', 'ma_the' => 'THE09'],

            // 109 - 128: Ẩm thực 3 bữa Sáng - Trưa - Tối
            ['ma_dia_diem' => 'POI109', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI110', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI111', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI111', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI112', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI113', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI114', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI115', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI115', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI116', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI116', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI117', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI117', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI117', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI118', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI118', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI119', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI119', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI120', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI121', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI121', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI122', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI122', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI122', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI123', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI123', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI124', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI124', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI125', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI125', 'ma_the' => 'THE01'],
            ['ma_dia_diem' => 'POI126', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI126', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI126', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI127', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI127', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI127', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI128', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI128', 'ma_the' => 'THE10'],

            // 129 - 138: Cuộc sống về đêm, chợ đêm, bar, du thuyền
            ['ma_dia_diem' => 'POI129', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI129', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI129', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI130', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI130', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI131', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI131', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI131', 'ma_the' => 'THE01'],
            ['ma_dia_diem' => 'POI132', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI132', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI133', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI133', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI133', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI134', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI134', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI135', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI135', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI135', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI136', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI136', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI136', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI137', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI137', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI137', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI138', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI138', 'ma_the' => 'THE05'],

            // 139 - 150: Khách sạn, Hostel, Boutique & Resort
            ['ma_dia_diem' => 'POI139', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI139', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI139', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI140', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI140', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI141', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI141', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI142', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI142', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI142', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI143', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI143', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI143', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI144', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI144', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI144', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI145', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI145', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI145', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI146', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI146', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI146', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI147', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI147', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI147', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI147', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI148', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI148', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI148', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI149', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI149', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI149', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI150', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI150', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI150', 'ma_the' => 'THE09'],

            // 151 - 170: Pinned Di sản Hội An, Mỹ Sơn, Cù Lao Chàm, Quảng Nam & Huế
            ['ma_dia_diem' => 'POI151', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI151', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI151', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI152', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI152', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI152', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI153', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI153', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI154', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI154', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI154', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI155', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI155', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI156', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI156', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI156', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI157', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI158', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI158', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI158', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI159', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI159', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI160', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI160', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI160', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI161', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI161', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI162', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI162', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI162', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI163', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI163', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI163', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI164', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI164', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI164', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI165', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI165', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI166', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI166', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI167', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI167', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI167', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI167', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI168', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI168', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI168', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI169', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI169', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI170', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI170', 'ma_the' => 'THE08'],

            // 171 - 187: Phố Cổ Hội An & Phụ cận
            ['ma_dia_diem' => 'POI171', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI171', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI172', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI172', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI173', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI174', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI174', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI175', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI176', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI177', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI178', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI179', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI179', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI180', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI181', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI181', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI181', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI182', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI182', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI183', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI183', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI184', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI184', 'ma_the' => 'THE10'], ['ma_dia_diem' => 'POI184', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI185', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI185', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI186', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI186', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI187', 'ma_the' => 'THE03'],

            // 188 - 201: Quảng Nam
            ['ma_dia_diem' => 'POI188', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI188', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI189', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI190', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI191', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI191', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI192', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI192', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI192', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI193', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI193', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI194', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI194', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI195', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI195', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI195', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI196', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI197', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI197', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI198', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI198', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI199', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI199', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI200', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI200', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI201', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI201', 'ma_the' => 'THE04'],

            // 202 - 206: Huế & Lăng Cô
            ['ma_dia_diem' => 'POI202', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI202', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI202', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI203', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI203', 'ma_the' => 'THE08'], ['ma_dia_diem' => 'POI203', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI204', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI204', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI205', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI205', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI206', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI206', 'ma_the' => 'THE07'],

            // 207 - 225: Đà Nẵng mở rộng
            ['ma_dia_diem' => 'POI207', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI207', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI208', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI208', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI209', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI209', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI209', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI210', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI210', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI211', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI211', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI212', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI213', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI213', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI214', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI214', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI215', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI215', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI215', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI216', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI216', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI217', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI217', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI218', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI218', 'ma_the' => 'THE10'],
            ['ma_dia_diem' => 'POI219', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI219', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI220', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI220', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI221', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI222', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI222', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI223', 'ma_the' => 'THE04'], ['ma_dia_diem' => 'POI223', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI224', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI224', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI225', 'ma_the' => 'THE07'], ['ma_dia_diem' => 'POI225', 'ma_the' => 'THE01'],

            // 226 - 237: Ẩm thực Hội An, Quảng Nam & Huế
            ['ma_dia_diem' => 'POI226', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI226', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI227', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI227', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI228', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI228', 'ma_the' => 'THE03'],
            ['ma_dia_diem' => 'POI229', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI229', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI230', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI230', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI231', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI231', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI232', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI232', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI233', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI234', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI234', 'ma_the' => 'THE01'],
            ['ma_dia_diem' => 'POI235', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI236', 'ma_the' => 'THE05'],
            ['ma_dia_diem' => 'POI237', 'ma_the' => 'THE05'], ['ma_dia_diem' => 'POI237', 'ma_the' => 'THE03'],

            // 238 - 250: Resort Hội An, Nam Hội An, Mỹ Sơn & Lăng Cô
            ['ma_dia_diem' => 'POI238', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI238', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI238', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI239', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI239', 'ma_the' => 'THE09'], ['ma_dia_diem' => 'POI239', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI240', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI240', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI241', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI241', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI241', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI242', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI242', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI242', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI243', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI243', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI243', 'ma_the' => 'THE07'],
            ['ma_dia_diem' => 'POI244', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI244', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI244', 'ma_the' => 'THE08'],
            ['ma_dia_diem' => 'POI245', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI245', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI245', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI246', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI246', 'ma_the' => 'THE08'], ['ma_dia_diem' => 'POI246', 'ma_the' => 'THE04'],
            ['ma_dia_diem' => 'POI247', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI247', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI248', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI248', 'ma_the' => 'THE06'], ['ma_dia_diem' => 'POI248', 'ma_the' => 'THE09'],
            ['ma_dia_diem' => 'POI249', 'ma_the' => 'THE01'], ['ma_dia_diem' => 'POI249', 'ma_the' => 'THE06'],
            ['ma_dia_diem' => 'POI250', 'ma_the' => 'THE02'], ['ma_dia_diem' => 'POI250', 'ma_the' => 'THE03'], ['ma_dia_diem' => 'POI250', 'ma_the' => 'THE06'],
        ];

        DB::table('dia_diem_thes')->upsert($tags, ['ma_dia_diem', 'ma_the']);
    }
}
