<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TuyenDiemTourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tourStops = [
            // Tour 1: Tour VIP Bà Nà Hills - Cầu Vàng - Buffet Làng Pháp 1 Ngày (4 điểm)
            // Lộ trình: Cầu Rồng (4) -> Bà Nà Hills (1) -> Núi Thần Tài (8) -> Chợ Hàn (6)
            'TOUR01' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI01'], // Sun World Bà Nà Hills & Cầu Vàng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI08'], // Công Viên Suối Khoáng Nóng Núi Thần Tài
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
            ],

            // Tour 2: Tour Di Sản Miền Trung: Đà Nẵng - Ngũ Hành Sơn - Phố Cổ Hội An (4 điểm)
            // Lộ trình: Bảo Tàng Chăm (7) -> Ngũ Hành Sơn (3) -> Phố Cổ Hội An (9) -> Rừng Dừa Bảy Mẫu (10)
            'TOUR02' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI07'], // Bảo Tàng Điêu Khắc Chăm Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI03'], // Danh Thắng Ngũ Hành Sơn & Động Huyền Không
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI09'], // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI10'], // Rừng Dừa Bảy Mẫu Cẩm Thanh Hội An
            ],

            // Tour 3: Combo Trọn Gói Cáp Treo Sun World Bà Nà Hills & Cầu Vàng (3 điểm)
            // Lộ trình: Bà Nà Hills (1) -> Núi Thần Tài (8) -> Chợ Hàn (6)
            'TOUR03' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI01'], // Sun World Bà Nà Hills & Cầu Vàng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI08'], // Công Viên Suối Khoáng Nóng Núi Thần Tài
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
            ],

            // Tour 4: Du Thuyền Sông Hàn Ngắm Cầu Rồng Phun Lửa & Pháo Hoa DIFF (4 điểm)
            // Lộ trình: Bảo Tàng Chăm (7) -> Cầu Rồng (4) -> Chợ Hàn (6) -> Bãi Biển Mỹ Khê (5)
            'TOUR04' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI07'], // Bảo Tàng Điêu Khắc Chăm Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
            ],

            // Tour 5: Khám Phá Thánh Địa Mỹ Sơn & Phố Cổ Hội An 1 Ngày (3 điểm)
            // Lộ trình: Bảo Tàng Chăm (7) -> Ngũ Hành Sơn (3) -> Phố Cổ Hội An (9)
            'TOUR05' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI07'], // Bảo Tàng Điêu Khắc Chăm Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI03'], // Danh Thắng Ngũ Hành Sơn & Động Huyền Không
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI09'], // Phố Cổ Hội An & Chùa Cầu
            ],

            // Tour 6: Tour Sinh Thái Cù Lao Chàm - Lặn Ngắm San Hô Bãi Chồng (3 điểm)
            // Lộ trình: Bãi Biển Mỹ Khê (5) -> Phố Cổ Hội An (9) -> Rừng Dừa Bảy Mẫu (10)
            'TOUR06' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI09'], // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI10'], // Rừng Dừa Bảy Mẫu Cẩm Thanh Hội An
            ],

            // Tour 7: Trekking Rừng Nguyên Sinh Bán Đảo Sơn Trà & Ngắm Voọc Chà Vá (3 điểm)
            // Lộ trình: Bán Đảo Sơn Trà (2) -> Bãi Biển Mỹ Khê (5) -> Cầu Rồng (4)
            'TOUR07' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI02'], // Bán Đảo Sơn Trà & Chùa Linh Ứng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
            ],

            // Tour 8: Trải Nghiệm Chèo SUP Đón Bình Minh Biển Mỹ Khê (4 điểm)
            // Lộ trình: Bãi Biển Mỹ Khê (5) -> Bán Đảo Sơn Trà (2) -> Cầu Rồng (4) -> Chợ Hàn (6)
            'TOUR08' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI02'], // Bán Đảo Sơn Trà & Chùa Linh Ứng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
            ],

            // Tour 9: Du Khảo Sinh Thái Rừng Dừa Bảy Mẫu Cẩm Thanh & Học Nấu Ăn Xứ Quảng (3 điểm)
            // Lộ trình: Rừng Dừa Bảy Mẫu (10) -> Phố Cổ Hội An (9) -> Ngũ Hành Sơn (3)
            'TOUR09' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI10'], // Rừng Dừa Bảy Mẫu Cẩm Thanh Hội An
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI09'], // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI03'], // Danh Thắng Ngũ Hành Sơn & Động Huyền Không
            ],

            // Tour 10: Lặn Biển Scuba Diving Khám Phá Rạn San Hô Cù Lao Chàm (4 điểm)
            // Lộ trình: Bãi Biển Mỹ Khê (5) -> Rừng Dừa Bảy Mẫu (10) -> Phố Cổ Hội An (9) -> Cầu Rồng (4)
            'TOUR10' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI10'], // Rừng Dừa Bảy Mẫu Cẩm Thanh Hội An
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI09'], // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
            ],

            // Tour 11: Tour Khám Phá Bán Đảo Sơn Trà - Chùa Linh Ứng - Bãi Rạng (4 điểm)
            'TOUR11' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI02'], // Bán Đảo Sơn Trà & Chùa Linh Ứng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
            ],

            // Tour 12: Tour Night City Đà Nẵng: Cầu Rồng - Du Thuyền - Chợ Đêm (4 điểm)
            'TOUR12' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI07'], // Bảo Tàng Điêu Khắc Chăm Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
            ],

            // Tour 13: Tour Trekking Đỉnh Bàn Cờ - Rừng Già Sơn Trà (4 điểm)
            'TOUR13' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI02'], // Bán Đảo Sơn Trà & Chùa Linh Ứng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI07'], // Bảo Tàng Điêu Khắc Chăm Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
            ],

            // Tour 14: Tour Du Ngoạn Vịnh Đà Nẵng Hoàng Hôn (4 điểm)
            'TOUR14' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI02'], // Bán Đảo Sơn Trà & Chùa Linh Ứng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
            ],

            // Tour 15: Tour Food Tour Ẩm Thực Đà Nẵng 6 Món (4 điểm)
            'TOUR15' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI07'], // Bảo Tàng Điêu Khắc Chăm Đà Nẵng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
            ],

            // Tour 16: Tour Suối Khoáng Nóng Núi Thần Tài Trọn Gói (4 điểm)
            'TOUR16' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI08'], // Công Viên Suối Khoáng Nóng Núi Thần Tài
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI01'], // Sun World Bà Nà Hills & Cầu Vàng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
            ],

            // Tour 17: Tour Danh Thắng Ngũ Hành Sơn - Làng Đá Non Nước (4 điểm)
            'TOUR17' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI03'], // Danh Thắng Ngũ Hành Sơn & Động Huyền Không
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI07'], // Bảo Tàng Điêu Khắc Chăm Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
            ],

            // Tour 18: Tour Thể Thao Biển Chèo SUP Đón Bình Minh (4 điểm)
            'TOUR18' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI02'], // Bán Đảo Sơn Trà & Chùa Linh Ứng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
            ],

            // Tour 19: Tour Làng Rau Trà Quế & Phố Cổ Hội An Về Đêm (4 điểm)
            'TOUR19' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI03'], // Danh Thắng Ngũ Hành Sơn & Động Huyền Không
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI10'], // Rừng Dừa Bảy Mẫu Cẩm Thanh Hội An
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI09'], // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
            ],

            // Tour 20: Tour Sea Walker Đi Bộ Dưới Đáy Biển Cù Lao Chàm (4 điểm)
            'TOUR20' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI10'], // Rừng Dừa Bảy Mẫu Cẩm Thanh Hội An
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI09'], // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
            ],

            // Tour 21: Tour Trực Thăng Du Ngoạn Vịnh Đà Nẵng & Bán Đảo Sơn Trà Từ Trên Cao (4 điểm)
            'TOUR21' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI02'], // Bán Đảo Sơn Trà & Chùa Linh Ứng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI13'], // Đỉnh Bàn Cờ Bán Đảo Sơn Trà
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
            ],

            // Tour 22: Tour Sinh Thái Thác Trượt Hòa Phú Thành - Chèo Thuyền Vượt Ghềnh Khám Phá Núi Chúa (4 điểm)
            'TOUR22' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI24'], // Novotel Danang Premier Han River
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI08'], // Công Viên Suối Khoáng Nóng Núi Thần Tài
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI01'], // Sun World Bà Nà Hills & Cầu Vàng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
            ],

            // Tour 23: City Tour Đà Nẵng Trọn Gói: Bảo Tàng Điêu Khắc Chăm - Cầu Rồng - Chợ Hàn 1 Ngày (4 điểm)
            'TOUR23' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI07'], // Bảo Tàng Điêu Khắc Chăm Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
            ],

            // Tour 24: Tour Di Sản Văn Hóa & Nghệ Thuật Lụa Hội An - Thả Đèn Hoa Đăng Sông Hoài (4 điểm)
            'TOUR24' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI07'], // Bảo Tàng Điêu Khắc Chăm Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI03'], // Danh Thắng Ngũ Hành Sơn & Động Huyền Không
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI09'], // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI10'], // Rừng Dừa Bảy Mẫu Cẩm Thanh Hội An
            ],

            // Tour 25: Combo VIP WOW Pass Cáp Treo Sun World Bà Nà Hills & Thác Thần Mặt Trời (4 điểm)
            'TOUR25' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI01'], // Sun World Bà Nà Hills & Cầu Vàng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI08'], // Công Viên Suối Khoáng Nóng Núi Thần Tài
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
            ],

            // Tour 26: Tiệc Tối Lãng Mạn Fine Dining Trên Du Th thuyền 5 Sao Sông Hàn Đà Nẵng (4 điểm)
            'TOUR26' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI07'], // Bảo Tàng Điêu Khắc Chăm Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI11'], // Cầu Sông Hàn (Cầu Quay)
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI06'], // Chợ Hàn & Khu Phố Ẩm Thực Đà Nẵng
            ],

            // Tour 27: Tour Khám Phá Làng Gốm Thanh Hà & Làng Mộc Kim Bồng 500 Năm Tuổi (4 điểm)
            'TOUR27' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI03'], // Danh Thắng Ngũ Hành Sơn
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI09'], // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI10'], // Rừng Dừa Bảy Mẫu Cẩm Thanh
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
            ],

            // Tour 28: Tour Cắm Trại Glamping Đèo Hải Vân & Đón Bình Minh Vịnh Lăng Cô (4 điểm)
            'TOUR28' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI04'],  // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI16'],  // Khu Du Lịch Sinh Thái Suối Lương Hải Vân
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI167'], // Hải Vân Quan - Đỉnh Đèo Hải Vân
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI168'], // Vịnh Biển Lăng Cô & Đầm Lập An
            ],

            // Tour 29: Tour Khám Phá Thánh Địa Mỹ Sơn Chuyên Sâu - Múa Chăm Apsara & Sông Thu Bồn (4 điểm)
            'TOUR29' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI07'],  // Bảo Tàng Điêu Khắc Chăm Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI151'], // Khu Đền Tháp Thánh Địa Mỹ Sơn (UNESCO)
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI155'], // Làng Gốm Thanh Hà & Công Viên Đất Nung Hội An
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
            ],

            // Tour 30: Tour Phố Cổ Hội An - Rừng Dừa Bảy Mẫu - Thả Đèn Hoa Đăng Sông Hoài (5 điểm)
            'TOUR30' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI03'],  // Danh Thắng Ngũ Hành Sơn & Động Huyền Không
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI10'],  // Rừng Dừa Bảy Mẫu Cẩm Thanh Hội An
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI160'], // Hội Quán Phúc Kiến Phố Cổ Hội An
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI161'], // Nhà Cổ Tấn Ký Hội An
                ['thu_tu' => 5, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
            ],

            // Tour 31: Tour Cano Cao Tốc Đảo Cù Lao Chàm - Lặn Ngắm San Hô Hòn Dài & Bãi Ông (4 điểm)
            'TOUR31' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI159'], // Bãi Biển Cửa Đại Hội An
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI152'], // Đảo Cù Lao Chàm - Khu Dự Trữ Sinh Quyển Thế Giới
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI158'], // Bãi Biển An Bàng Hội An
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
            ],

            // Tour 32: Tour Giải Trí VinWonders Nam Hội An - River Safari & Đảo Văn Hóa Dân Gian (4 điểm)
            'TOUR32' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI155'], // Làng Gốm Thanh Hà & Công Viên Đất Nung Hội An
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI153'], // Khu Giải Trí VinWonders Nam Hội An & River Safari
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI159'], // Bãi Biển Cửa Đại Hội An
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
            ],

            // Tour 33: Combo Công Viên Ấn Tượng Hội An & Show Thực Cảnh Ký Ức Hội An (4 điểm)
            'TOUR33' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI160'], // Hội Quán Phúc Kiến Phố Cổ Hội An
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI161'], // Nhà Cổ Tấn Ký Hội An
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI154'], // Công Viên Ấn Tượng Hội An & Show Ký Ức Hội An
            ],

            // Tour 34: Tour Hành Trình Tam Làng Nghề Cổ Hội An: Thanh Hà - Trà Quế - Kim Bồng (4 điểm)
            'TOUR34' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI156'], // Làng Rau Trà Quế Hội An
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI155'], // Làng Gốm Thanh Hà & Công Viên Đất Nung Hội An
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI157'], // Làng Mộc Kim Bồng Cẩm Kim Hội An
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
            ],

            // Tour 35: Tour Sinh Thái Đại Ngàn Cổng Trời Đông Giang 2N1Đ (5 điểm)
            'TOUR35' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI100'], // Làng Cổ Túy Loan & Đình Làng Túy Loan
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI08'],  // Công Viên Suối Khoáng Nóng Núi Thần Tài
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI50'],  // Khu Du Lịch Trượt Thác Hòa Phú Thành
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI162'], // Khu Du Lịch Sinh Thái Cổng Trời Đông Giang
                ['thu_tu' => 5, 'ma_dia_diem' => 'POI04'],  // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
            ],

            // Tour 36: Tour Nam Quảng Nam: Hồ Phú Ninh - Làng Bích Họa Tam Thanh & Tượng Đài Mẹ Thứ (4 điểm)
            'TOUR36' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI165'], // Quần Thể Tượng Đài Mẹ Việt Nam Anh Hùng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI164'], // Làng Bích Họa Tam Thanh & Biển Tam Thanh
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI163'], // Khu Du Lịch Sinh Thái Hồ Phú Ninh
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
            ],

            // Tour 37: Tour Xứ Tiên Quảng Nam: Làng Cổ Lộc Yên Tiên Phước & Thánh Địa Mỹ Sơn (4 điểm)
            'TOUR37' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI151'], // Khu Đền Tháp Thánh Địa Mỹ Sơn (UNESCO)
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI166'], // Làng Cổ Lộc Yên Tiên Phước
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI155'], // Làng Gốm Thanh Hà & Công Viên Đất Nung Hội An
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
            ],

            // Tour 38: Tour Hải Vân Quan - Đầm Lập An - Vịnh Lăng Cô & Vườn Quốc Gia Bạch Mã (4 điểm)
            'TOUR38' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI167'], // Hải Vân Quan - Đỉnh Đèo Hải Vân
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI168'], // Vịnh Biển Lăng Cô & Đầm Lập An
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI169'], // Vườn Quốc Gia Bạch Mã & Thác Đỗ Quyên
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI170'], // Thiền Viện Trúc Lâm Bạch Mã Hồ Truồi
            ],

            // Tour 39: Tour Hành Hương Thiền Viện Trúc Lâm Bạch Mã Hồ Truồi & Vịnh Lăng Cô (4 điểm)
            'TOUR39' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI65'],  // Bãi Biển Xuân Thiều (Vịnh Đà Nẵng)
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI167'], // Hải Vân Quan - Đỉnh Đèo Hải Vân
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI170'], // Thiền Viện Trúc Lâm Bạch Mã Hồ Truồi
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI168'], // Vịnh Biển Lăng Cô & Đầm Lập An
            ],

            // Tour 40: Tour Nghỉ Dưỡng Biển An Bàng - Biển Cửa Đại - Phố Cổ Hội An (5 điểm)
            'TOUR40' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI158'], // Bãi Biển An Bàng Hội An
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI156'], // Làng Rau Trà Quế Hội An
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI159'], // Bãi Biển Cửa Đại Hội An
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 5, 'ma_dia_diem' => 'POI154'], // Công Viên Ấn Tượng Hội An & Show Ký Ức Hội An
            ],

            // Tour 41: Tour Kiến Trúc Di Sản Thương Cảng Faifo: Phúc Kiến - Tấn Ký - Chùa Cầu (4 điểm)
            'TOUR41' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI160'], // Hội Quán Phúc Kiến Phố Cổ Hội An
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI161'], // Nhà Cổ Tấn Ký Hội An
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI157'], // Làng Mộc Kim Bồng Cẩm Kim Hội An
            ],

            // Tour 42: Tour Liên Tuyến Thánh Địa Mỹ Sơn - Phố Cổ Hội An - Đảo Cù Lao Chàm 2N1Đ (5 điểm)
            'TOUR42' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI03'],  // Danh Thắng Ngũ Hành Sơn & Động Huyền Không
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI151'], // Khu Đền Tháp Thánh Địa Mỹ Sơn (UNESCO)
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI154'], // Công Viên Ấn Tượng Hội An & Show Ký Ức Hội An
                ['thu_tu' => 5, 'ma_dia_diem' => 'POI152'], // Đảo Cù Lao Chàm - Khu Dự Trữ Sinh Quyển Thế Giới
            ],

            // Tour 43: Tour Liên Tuyến Di Sản Đà Nẵng - Bà Nà Hills - Hội An - Mỹ Sơn 3N2Đ (6 điểm)
            'TOUR43' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI02'],  // Bán Đảo Sơn Trà & Chùa Linh Ứng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI01'],  // Sun World Bà Nà Hills & Cầu Vàng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI04'],  // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI151'], // Khu Đền Tháp Thánh Địa Mỹ Sơn (UNESCO)
                ['thu_tu' => 5, 'ma_dia_diem' => 'POI10'],  // Rừng Dừa Bảy Mẫu Cẩm Thanh Hội An
                ['thu_tu' => 6, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
            ],

            // Tour 44: Đại Hành Trình Con Đường Di Sản Đà Nẵng - Hội An - Mỹ Sơn - Lăng Cô - Bạch Mã 4N3Đ (8 điểm)
            'TOUR44' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI01'],  // Sun World Bà Nà Hills & Cầu Vàng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI05'],  // Bãi Biển Mỹ Khê Đà Nẵng
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI151'], // Khu Đền Tháp Thánh Địa Mỹ Sơn (UNESCO)
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
                ['thu_tu' => 5, 'ma_dia_diem' => 'POI153'], // Khu Giải Trí VinWonders Nam Hội An & River Safari
                ['thu_tu' => 6, 'ma_dia_diem' => 'POI167'], // Hải Vân Quan - Đỉnh Đèo Hải Vân
                ['thu_tu' => 7, 'ma_dia_diem' => 'POI168'], // Vịnh Biển Lăng Cô & Đầm Lập An
                ['thu_tu' => 8, 'ma_dia_diem' => 'POI169'], // Vườn Quốc Gia Bạch Mã & Thác Đỗ Quyên
            ],

            // Tour 45: Tour Cắm Trại Sinh Thái Đảo Cù Lao Chàm 2N1Đ (4 điểm)
            'TOUR45' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI159'], // Bãi Biển Cửa Đại Hội An
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI152'], // Đảo Cù Lao Chàm - Khu Dự Trữ Sinh Quyển Thế Giới
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI10'],  // Rừng Dừa Bảy Mẫu Cẩm Thanh Hội An
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI09'],  // Phố Cổ Hội An & Chùa Cầu
            ],

            // Tour 46: Tour Nghỉ Dưỡng Khoáng Nóng Hồ Phú Ninh & Làng Cổ Lộc Yên 2N1Đ (4 điểm)
            'TOUR46' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI165'], // Quần Thể Tượng Đài Mẹ Việt Nam Anh Hùng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI163'], // Khu Du Lịch Sinh Thái Hồ Phú Ninh
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI166'], // Làng Cổ Lộc Yên Tiên Phước
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI164'], // Làng Bích Họa Tam Thanh & Biển Tam Thanh
            ],
            'TOUR47' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI276'],
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI169'],
            ],
            'TOUR48' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI284'],
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI206'],
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI237'],
            ],
            'TOUR49' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI251'],
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI255'],
            ],
            'TOUR50' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI275'],
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI274'],
            ],
            'TOUR51' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI202'],
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI257'],
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI271'],
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI09'],
            ],
            'TOUR52' => [
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI268'],
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI269'],
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI290'],
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI04'],
            ],
        ];

        foreach ($tourStops as $maTour => $stops) {
            $newDiaDiemIds = array_column($stops, 'ma_dia_diem');

            // Xóa các điểm dừng cũ không còn thuộc tour đã chỉ định để giữ lộ trình chính xác
            DB::table('tuyen_diem_tours')
                ->where('ma_tour', $maTour)
                ->whereNotIn('ma_dia_diem', $newDiaDiemIds)
                ->delete();

            // Tạm thời dịch chuyển thứ tự các điểm dừng hiện có để tránh vi phạm unique ['ma_tour', 'thu_tu']
            // khi hoán đổi vị trí giữa các điểm dừng trong cùng tour
            DB::table('tuyen_diem_tours')
                ->where('ma_tour', $maTour)
                ->update(['thu_tu' => DB::raw('thu_tu + 1000')]);

            // Cập nhật hoặc chèn mới từng điểm dừng theo ['ma_tour', 'ma_dia_diem'] (idempotent, không phá hủy)
            foreach ($stops as $stop) {
                DB::table('tuyen_diem_tours')->updateOrInsert(
                    [
                        'ma_tour'     => $maTour,
                        'ma_dia_diem' => $stop['ma_dia_diem'],
                    ],
                    [
                        'thu_tu'     => $stop['thu_tu'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            // Dọn dẹp bất kỳ điểm dừng tạm thời còn sót lại (nếu có)
            DB::table('tuyen_diem_tours')
                ->where('ma_tour', $maTour)
                ->where('thu_tu', '>=', 1000)
                ->delete();
        }
    }
}
