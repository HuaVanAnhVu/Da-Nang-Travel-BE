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
                ['thu_tu' => 1, 'ma_dia_diem' => 'POI04'], // Cầu Rồng & Cầu Tình Yêu Đà Nẵng
                ['thu_tu' => 2, 'ma_dia_diem' => 'POI16'], // Khu Du Lịch Sinh Thái Suối Lương Hải Vân
                ['thu_tu' => 3, 'ma_dia_diem' => 'POI02'], // Bán Đảo Sơn Trà & Chùa Linh Ứng
                ['thu_tu' => 4, 'ma_dia_diem' => 'POI05'], // Bãi Biển Mỹ Khê Đà Nẵng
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
