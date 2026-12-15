<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChinhSachHuyTourSeeder extends Seeder
{
    public function run(): void
    {
        $m2 = now()->subMonths(2);
        $m1 = now()->subMonths(1);
        $d20 = now()->subDays(20);
        $d15 = now()->subDays(15);
        $d7 = now()->subDays(7);

        // Mỗi tour trong hệ thống (TOUR01 - TOUR28) có bộ quy chế hoàn hủy riêng theo đặc thù dịch vụ
        $policiesByTour = [
            // Tour 1: Tour VIP Bà Nà Hills - Cầu Vàng - Buffet Làng Pháp 1 Ngày
            'TOUR01' => [[72, 100.00, $m2], [48, 70.00, $m2], [24, 50.00, $m2]],
            // Tour 2: Tour Di Sản Miền Trung: Đà Nẵng - Ngũ Hành Sơn - Phố Cổ Hội An
            'TOUR02' => [[72, 100.00, $m2], [48, 60.00, $m2], [24, 30.00, $m2]],
            // Tour 3: Combo Trọn Gói Cáp Treo Sun World Bà Nà Hills & Cầu Vàng
            'TOUR03' => [[48, 100.00, $m2], [24, 50.00, $m2]],
            // Tour 4: Du Thuyền Sông Hàn Khám Phá DIFF & Đà Nẵng Về Đêm
            'TOUR04' => [[48, 100.00, $m1], [24, 80.00, $m1], [12, 40.00, $m1]],
            // Tour 5: Hành Trình Di Sản Mỹ Sơn - Phố Cổ Hội An 1 Ngày
            'TOUR05' => [[72, 100.00, $m1], [48, 75.00, $m1], [24, 40.00, $m1]],
            // Tour 6: Tour Sinh Thái Lặn Ngắm San Hô Cù Lao Chàm - Bãi Chồng 1 Ngày
            'TOUR06' => [[72, 100.00, $m1], [48, 80.00, $m1], [24, 50.00, $m1]],
            // Tour 7: Trekking Rừng Già Bán Đảo Sơn Trà & Ngắm Voọc Chà Vá
            'TOUR07' => [[48, 90.00, $d20], [24, 60.00, $d20], [12, 30.00, $d20]],
            // Tour 8: Trải Nghiệm Chèo SUP & Lướt Ván Bãi Biển Mỹ Khê Đón Bình Minh
            'TOUR08' => [[24, 100.00, $d15], [12, 70.00, $d15]],
            // Tour 9: Khám Phá Rừng Dừa Bảy Mẫu Cẩm Thanh - Thuyền Thúng & Nấu Ăn
            'TOUR09' => [[48, 100.00, $d15], [24, 70.00, $d15], [12, 40.00, $d15]],
            // Tour 10: Lặn Biển Scuba Diving Ngắm San Hô Cù Lao Chàm (thiết bị chuyên dụng)
            'TOUR10' => [[96, 100.00, $d15], [72, 75.00, $d15], [48, 40.00, $d15]],
            // Tour 11: Bán Đảo Sơn Trà - Chùa Linh Ứng - Lặn Ngắm San Hô Bãi Rạng
            'TOUR11' => [[48, 100.00, $d7], [24, 65.00, $d7], [12, 30.00, $d7]],
            // Tour 12: Night City Đà Nẵng: Cầu Rồng - Du Thuyền - Chợ Đêm Helio
            'TOUR12' => [[36, 100.00, $d7], [24, 75.00, $d7], [12, 50.00, $d7]],
            // Tour 13: Trekking Đỉnh Bàn Cờ - Rừng Già Sơn Trà & Cây Đa Ngàn Năm
            'TOUR13' => [[72, 100.00, $d7], [48, 70.00, $d7], [24, 40.00, $d7]],
            // Tour 14: Du Ngoạn Vịnh Đà Nẵng - Ngắm Hoàng Hôn & Cầu Thuận Phước
            'TOUR14' => [[48, 100.00, $d7], [24, 80.00, $d7], [12, 50.00, $d7]],
            // Tour 15: Food Tour Ẩm Thực Đà Nẵng 6 Món Đặc Sản
            'TOUR15' => [[24, 100.00, $d7], [12, 60.00, $d7]],
            // Tour 16: Suối Khoáng Nóng Núi Thần Tài - Công Viên Nước & Tắm Bùn
            'TOUR16' => [[72, 100.00, $d7], [48, 70.00, $d7], [24, 45.00, $d7]],
            // Tour 17: Danh Thắng Ngũ Hành Sơn - Làng Đá Non Nước - Chùa Tam Thai
            'TOUR17' => [[48, 100.00, $d7], [24, 70.00, $d7], [12, 40.00, $d7]],
            // Tour 18: Thể Thao Biển Chèo SUP Đón Bình Minh Mỹ Khê & Lướt Sóng
            'TOUR18' => [[24, 100.00, $d7], [12, 75.00, $d7]],
            // Tour 19: Làng Rau Trà Quế - Rừng Dừa Bảy Mẫu & Phố Cổ Hội An
            'TOUR19' => [[48, 100.00, $d7], [24, 60.00, $d7], [12, 30.00, $d7]],
            // Tour 20: Sea Walker Đi Bộ Dưới Đáy Biển Cù Lao Chàm
            'TOUR20' => [[96, 100.00, $d7], [72, 70.00, $d7], [48, 40.00, $d7]],
            // Tour 21: Trực Thăng Du Ngoạn Vịnh Đà Nẵng & Bán Đảo Sơn Trà
            'TOUR21' => [[120, 100.00, $d7], [72, 60.00, $d7], [48, 25.00, $d7]],
            // Tour 22: Sinh Thái Thác Trượt Hòa Phú Thành - Chèo Thuyền Vượt Ghềnh
            'TOUR22' => [[72, 100.00, $d7], [48, 75.00, $d7], [24, 50.00, $d7]],
            // Tour 23: City Tour Đà Nẵng: Bảo Tàng Chăm - Cầu Rồng - Chợ Hàn
            'TOUR23' => [[48, 100.00, $d7], [24, 80.00, $d7], [12, 50.00, $d7]],
            // Tour 24: Di Sản Văn Hóa & Nghệ Thuật Lụa Hội An - Hoa Đăng Sông Hoài
            'TOUR24' => [[48, 100.00, $d7], [24, 65.00, $d7], [12, 35.00, $d7]],
            // Tour 25: Combo VIP WOW Pass Cáp Treo Sun World Bà Nà Hills
            'TOUR25' => [[72, 100.00, $d7], [48, 60.00, $d7], [24, 30.00, $d7]],
            // Tour 26: Tiệc Tối Lãng Mạn Fine Dining Du Thuyền 5 Sao Sông Hàn
            'TOUR26' => [[72, 100.00, $d7], [48, 70.00, $d7], [24, 40.00, $d7]],
            // Tour 27: Làng Gốm Thanh Hà & Làng Mộc Kim Bồng 500 Năm Tuổi
            'TOUR27' => [[48, 100.00, $d7], [24, 75.00, $d7], [12, 45.00, $d7]],
            // Tour 28: Cắm Trại Glamping Đèo Hải Vân & Đón Bình Minh Vịnh Lăng Cô (2N1Đ)
            'TOUR28' => [[96, 100.00, $d7], [72, 70.00, $d7], [48, 40.00, $d7]],
            // Tour 29: Thánh Địa Mỹ Sơn Chuyên Sâu - Múa Chăm Apsara & Sông Thu Bồn
            'TOUR29' => [[72, 100.00, $m1], [48, 70.00, $m1], [24, 50.00, $m1], [0, 0.00, $m1]],
            // Tour 30: Phố Cổ Hội An - Rừng Dừa Bảy Mẫu - Hoa Đăng Sông Hoài
            'TOUR30' => [[72, 100.00, $m1], [48, 70.00, $m1], [24, 50.00, $m1], [0, 0.00, $m1]],
            // Tour 31: Cano Cao Tốc Đảo Cù Lao Chàm - Lặn San Hô Hòn Dài & Bãi Ông
            'TOUR31' => [[72, 100.00, $m1], [48, 70.00, $m1], [24, 50.00, $m1], [0, 0.00, $m1]],
            // Tour 32: Giải Trí VinWonders Nam Hội An & River Safari
            'TOUR32' => [[72, 100.00, $m1], [48, 70.00, $m1], [24, 50.00, $m1], [0, 0.00, $m1]],
            // Tour 33: Công Viên Ấn Tượng Hội An & Show Thực Cảnh Ký Ức Hội An
            'TOUR33' => [[72, 100.00, $m1], [48, 70.00, $m1], [24, 50.00, $m1], [0, 0.00, $m1]],
            // Tour 34: Hành Trình Tam Làng Nghề Cổ Hội An: Thanh Hà - Trà Quế - Kim Bồng
            'TOUR34' => [[48, 100.00, $d20], [36, 70.00, $d20], [24, 50.00, $d20], [0, 0.00, $d20]],
            // Tour 35: Sinh Thái Đại Ngàn Cổng Trời Đông Giang 2N1Đ
            'TOUR35' => [[120, 100.00, $d20], [72, 70.00, $d20], [48, 50.00, $d20], [0, 0.00, $d20]],
            // Tour 36: Nam Quảng Nam: Hồ Phú Ninh - Làng Bích Họa Tam Thanh & Mẹ Thứ
            'TOUR36' => [[72, 100.00, $d20], [48, 70.00, $d20], [24, 50.00, $d20], [0, 0.00, $d20]],
            // Tour 37: Xứ Tiên Quảng Nam: Làng Cổ Lộc Yên Tiên Phước & Thánh Địa Mỹ Sơn
            'TOUR37' => [[72, 100.00, $d15], [48, 70.00, $d15], [24, 50.00, $d15], [0, 0.00, $d15]],
            // Tour 38: Hải Vân Quan - Ghềnh Đá Nam Ô - Rừng Pơ Mu Đỉnh Quế Tây Giang
            'TOUR38' => [[72, 100.00, $d15], [48, 70.00, $d15], [24, 50.00, $d15], [0, 0.00, $d15]],
            // Tour 39: Hành Hương Tam Chùa Linh Ứng Đà Nẵng: Sơn Trà - Ngũ Hành Sơn - Bà Nà
            'TOUR39' => [[48, 100.00, $d15], [36, 70.00, $d15], [24, 50.00, $d15], [0, 0.00, $d15]],
            // Tour 40: Nghỉ Dưỡng Biển An Bàng - Biển Cửa Đại - Thưởng Trà Hội An
            'TOUR40' => [[48, 100.00, $d15], [36, 70.00, $d15], [24, 50.00, $d15], [0, 0.00, $d15]],
            // Tour 41: Kiến Trúc Di Sản Thương Cảng Faifo: Phúc Kiến - Tấn Ký - Chùa Cầu
            'TOUR41' => [[48, 100.00, $d15], [24, 70.00, $d15], [12, 50.00, $d15], [0, 0.00, $d15]],
            // Tour 42: Liên Tuyến Thánh Địa Mỹ Sơn - Hội An - Cù Lao Chàm 2N1Đ
            'TOUR42' => [[120, 100.00, $d15], [72, 70.00, $d15], [48, 50.00, $d15], [0, 0.00, $d15]],
            // Tour 43: Liên Tuyến Di Sản Đà Nẵng - Bà Nà Hills - Hội An - Mỹ Sơn 3N2Đ
            'TOUR43' => [[168, 100.00, $d7], [120, 70.00, $d7], [72, 50.00, $d7], [0, 0.00, $d7]],
            // Tour 44: Đại Hành Trình Đà Nẵng - Bà Nà - Hội An - Mỹ Sơn - Lăng Cô - Bạch Mã 4N3Đ
            'TOUR44' => [[168, 100.00, $d7], [120, 70.00, $d7], [72, 50.00, $d7], [0, 0.00, $d7]],
            // Tour 45: Cắm Trại Sinh Thái Đảo Cù Lao Chàm 2N1Đ
            'TOUR45' => [[120, 100.00, $d7], [72, 70.00, $d7], [48, 50.00, $d7], [0, 0.00, $d7]],
            // Tour 46: Nghỉ Dưỡng Khoáng Nóng Hồ Phú Ninh & Làng Cổ Lộc Yên 2N1Đ
            'TOUR46' => [[120, 100.00, $d7], [72, 70.00, $d7], [48, 50.00, $d7], [0, 0.00, $d7]],
        ];

        $rows = [];
        $idx = 1;
        foreach ($policiesByTour as $maTour => $tiers) {
            foreach ($tiers as [$soGio, $tiLe, $ts]) {
                $rows[] = [
                    'ma_chinh_sach'          => 'CS' . str_pad((string)$idx++, 2, '0', STR_PAD_LEFT),
                    'ma_tour'                => $maTour,
                    'phien_ban'              => 1,
                    'so_gio_truoc_khoi_hanh' => $soGio,
                    'ti_le_hoan_tien'        => $tiLe,
                    'created_at'             => $ts,
                    'updated_at'             => $ts,
                ];
            }
        }

        DB::table('chinh_sach_huy_tours')->upsert($rows, ['ma_chinh_sach']);
    }
}
