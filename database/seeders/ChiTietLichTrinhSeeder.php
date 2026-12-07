<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietLichTrinhSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $rows = [
            // Lịch trình 1 (LT01)
            [
                'ma_chi_tiet'           => 'CTLT01',
                'ma_lich_trinh'         => 'LT01',
                'ma_dia_diem'           => 'POI01',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 1,
                'gio_den_du_kien'       => '08:00:00',
                'gio_roi_du_kien'       => '14:30:00',
                'thoi_gian_di_chuyen'   => 45,
                'khoang_cach_di_chuyen' => 35000,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 900000.00,
                'khoa_diem'             => true,
                'ghi_chu'               => 'Ăn trưa buffet tại Làng Pháp Bà Nà',
            ],
            [
                'ma_chi_tiet'           => 'CTLT02',
                'ma_lich_trinh'         => 'LT01',
                'ma_dia_diem'           => 'POI02',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 2,
                'gio_den_du_kien'       => '15:30:00',
                'gio_roi_du_kien'       => '17:30:00',
                'thoi_gian_di_chuyen'   => 40,
                'khoang_cach_di_chuyen' => 42000,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 0.00,
                'khoa_diem'             => false,
                'ghi_chu'               => 'Ngắm hoàng hôn bán đảo Sơn Trà',
            ],
            [
                'ma_chi_tiet'           => 'CTLT03',
                'ma_lich_trinh'         => 'LT01',
                'ma_dia_diem'           => 'POI04',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 3,
                'gio_den_du_kien'       => '19:30:00',
                'gio_roi_du_kien'       => '21:30:00',
                'thoi_gian_di_chuyen'   => 20,
                'khoang_cach_di_chuyen' => 11500,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 150000.00,
                'khoa_diem'             => true,
                'ghi_chu'               => 'Xem Cầu Rồng phun lửa và đi dạo Cầu Tình Yêu',
            ],
            // Lịch trình 2 (LT02)
            [
                'ma_chi_tiet'           => 'CTLT04',
                'ma_lich_trinh'         => 'LT02',
                'ma_dia_diem'           => 'POI09',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 1,
                'gio_den_du_kien'       => '08:30:00',
                'gio_roi_du_kien'       => '12:00:00',
                'thoi_gian_di_chuyen'   => 45,
                'khoang_cach_di_chuyen' => 28000,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 120000.00,
                'khoa_diem'             => true,
                'ghi_chu'               => 'Check-in Chùa Cầu và thưởng thức bánh mì Phượng',
            ],
            [
                'ma_chi_tiet'           => 'CTLT05',
                'ma_lich_trinh'         => 'LT02',
                'ma_dia_diem'           => 'POI10',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 2,
                'gio_den_du_kien'       => '13:30:00',
                'gio_roi_du_kien'       => '16:00:00',
                'thoi_gian_di_chuyen'   => 15,
                'khoang_cach_di_chuyen' => 4500,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 150000.00,
                'khoa_diem'             => false,
                'ghi_chu'               => 'Đi thuyền thúng và câu cua tại Rừng Dừa',
            ],
            // Lịch trình 3 (LT03)
            [
                'ma_chi_tiet'           => 'CTLT06',
                'ma_lich_trinh'         => 'LT03',
                'ma_dia_diem'           => 'POI01',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 1,
                'gio_den_du_kien'       => '08:00:00',
                'gio_roi_du_kien'       => '15:00:00',
                'thoi_gian_di_chuyen'   => 45,
                'khoang_cach_di_chuyen' => 35000,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 900000.00,
                'khoa_diem'             => true,
                'ghi_chu'               => 'Vé cáp treo và vui chơi Fantasy Park',
            ],
            [
                'ma_chi_tiet'           => 'CTLT07',
                'ma_lich_trinh'         => 'LT03',
                'ma_dia_diem'           => 'POI02',
                'ngay_thu_may'          => 2,
                'thu_tu'                => 1,
                'gio_den_du_kien'       => '08:30:00',
                'gio_roi_du_kien'       => '11:00:00',
                'thoi_gian_di_chuyen'   => 30,
                'khoang_cach_di_chuyen' => 15000,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 0.00,
                'khoa_diem'             => false,
                'ghi_chu'               => 'Vãn cảnh Chùa Linh Ứng Bãi Bụt',
            ],
            // Lịch trình 4 (LT04)
            [
                'ma_chi_tiet'           => 'CTLT08',
                'ma_lich_trinh'         => 'LT04',
                'ma_dia_diem'           => 'POI05',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 1,
                'gio_den_du_kien'       => '06:00:00',
                'gio_roi_du_kien'       => '09:00:00',
                'thoi_gian_di_chuyen'   => 15,
                'khoang_cach_di_chuyen' => 5000,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 100000.00,
                'khoa_diem'             => false,
                'ghi_chu'               => 'Tắm biển sáng sớm và chạy bộ bãi biển Mỹ Khê',
            ],
            // Lịch trình 5 (LT05)
            [
                'ma_chi_tiet'           => 'CTLT09',
                'ma_lich_trinh'         => 'LT05',
                'ma_dia_diem'           => 'POI06',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 1,
                'gio_den_du_kien'       => '09:00:00',
                'gio_roi_du_kien'       => '11:30:00',
                'thoi_gian_di_chuyen'   => 10,
                'khoang_cach_di_chuyen' => 3000,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 300000.00,
                'khoa_diem'             => true,
                'ghi_chu'               => 'Mua đặc sản chả bò và quà lưu niệm tại Chợ Hàn',
            ],
            // Lịch trình 6 (LT06)
            [
                'ma_chi_tiet'           => 'CTLT10',
                'ma_lich_trinh'         => 'LT06',
                'ma_dia_diem'           => 'POI08',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 1,
                'gio_den_du_kien'       => '09:00:00',
                'gio_roi_du_kien'       => '16:00:00',
                'thoi_gian_di_chuyen'   => 50,
                'khoang_cach_di_chuyen' => 32000,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 450000.00,
                'khoa_diem'             => true,
                'ghi_chu'               => 'Tắm onsen và bùn khoáng Núi Thần Tài',
            ],
            // Lịch trình 7 (LT07)
            [
                'ma_chi_tiet'           => 'CTLT11',
                'ma_lich_trinh'         => 'LT07',
                'ma_dia_diem'           => 'POI04',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 1,
                'gio_den_du_kien'       => '18:30:00',
                'gio_roi_du_kien'       => '21:00:00',
                'thoi_gian_di_chuyen'   => 15,
                'khoang_cach_di_chuyen' => 4000,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 200000.00,
                'khoa_diem'             => true,
                'ghi_chu'               => 'Hóng gió sông Hàn và check-in tượng Cá Chép Hóa Rồng',
            ],
            // Lịch trình 8 (LT08)
            [
                'ma_chi_tiet'           => 'CTLT12',
                'ma_lich_trinh'         => 'LT08',
                'ma_dia_diem'           => 'POI03',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 1,
                'gio_den_du_kien'       => '08:00:00',
                'gio_roi_du_kien'       => '11:00:00',
                'thoi_gian_di_chuyen'   => 20,
                'khoang_cach_di_chuyen' => 8000,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 40000.00,
                'khoa_diem'             => true,
                'ghi_chu'               => 'Khám phá Động Huyền Không và chùa Tam Thai',
            ],
            // Lịch trình 9 (LT09)
            [
                'ma_chi_tiet'           => 'CTLT13',
                'ma_lich_trinh'         => 'LT09',
                'ma_dia_diem'           => 'POI07',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 1,
                'gio_den_du_kien'       => '09:00:00',
                'gio_roi_du_kien'       => '11:00:00',
                'thoi_gian_di_chuyen'   => 10,
                'khoang_cach_di_chuyen' => 2000,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 60000.00,
                'khoa_diem'             => false,
                'ghi_chu'               => 'Tìm hiểu văn hóa Chăm Pa tại Bảo tàng Chăm',
            ],
            // Lịch trình 10 (LT10)
            [
                'ma_chi_tiet'           => 'CTLT14',
                'ma_lich_trinh'         => 'LT10',
                'ma_dia_diem'           => 'POI03',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 1,
                'gio_den_du_kien'       => '08:30:00',
                'gio_roi_du_kien'       => '11:30:00',
                'thoi_gian_di_chuyen'   => 20,
                'khoang_cach_di_chuyen' => 8500,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 40000.00,
                'khoa_diem'             => true,
                'ghi_chu'               => 'Vãn cảnh núi Ngũ Hành',
            ],
            [
                'ma_chi_tiet'           => 'CTLT15',
                'ma_lich_trinh'         => 'LT10',
                'ma_dia_diem'           => 'POI09',
                'ngay_thu_may'          => 1,
                'thu_tu'                => 2,
                'gio_den_du_kien'       => '14:00:00',
                'gio_roi_du_kien'       => '18:00:00',
                'thoi_gian_di_chuyen'   => 30,
                'khoang_cach_di_chuyen' => 18500,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => 120000.00,
                'khoa_diem'             => false,
                'ghi_chu'               => 'Dạo chơi phố cổ Hội An buổi chiều',
            ],
        ];

        // =====================================================================
        // 120 ĐIỂM DỪNG MỞ RỘNG (CTLT16..CTLT135) CHO LT11..LT30
        // Định dạng tuple: [ma_lich_trinh, ma_dia_diem, ngay_thu_may, thu_tu, gio_den, gio_roi, phut_di, met_di, chi_phi, khoa_diem, ghi_chu]
        // =====================================================================
        $extraStops = [
            // LT11: Mỹ Sơn & Phố Cổ Hội An 2N1Đ (6 điểm)
            ['LT11', 'POI07',  1, 1, '07:30:00', '09:00:00', 15,  4500, 120000.00, false, 'Tham quan Bảo tàng Điêu khắc Chăm trước khi đi Mỹ Sơn'],
            ['LT11', 'POI151', 1, 2, '10:15:00', '13:30:00', 65, 42000, 300000.00, true,  'Khám phá Khu đền tháp Thánh Địa Mỹ Sơn & xem múa Chăm Apsara'],
            ['LT11', 'POI155', 1, 3, '15:00:00', '16:45:00', 45, 34000,  70000.00, false, 'Trải nghiệm chuốt gốm đất nung tại Làng gốm Thanh Hà'],
            ['LT11', 'POI160', 2, 1, '08:30:00', '10:00:00', 10,  2200, 240000.00, false, 'Viếng Hội Quán Phúc Kiến cổ kính giữa lòng phố Hội'],
            ['LT11', 'POI161', 2, 2, '10:15:00', '11:30:00',  5,   600,      0.00, false, 'Tìm hiểu kiến trúc 7 thế hệ tại Nhà cổ Tấn Ký'],
            ['LT11', 'POI09',  2, 3, '17:30:00', '21:00:00', 10,  1200, 350000.00, true,  'Ăn tối Cao lầu và thả đèn hoa đăng sông Hoài Phố cổ Hội An'],

            // LT12: Cù Lao Chàm & Biển An Bàng 2N1Đ (6 điểm)
            ['LT12', 'POI159', 1, 1, '07:30:00', '08:15:00', 40, 29000,      0.00, false, 'Check-in bến tàu và hàng dừa Bãi biển Cửa Đại'],
            ['LT12', 'POI152', 1, 2, '08:30:00', '14:30:00', 20, 16000, 700000.00, true,  'Cano cao tốc ra Đảo Cù Lao Chàm, lặn san hô và ăn trưa hải sản'],
            ['LT12', 'POI10',  1, 3, '15:30:00', '17:30:00', 15,  5500, 300000.00, false, 'Trải nghiệm thuyền thúng xoay tại Rừng dừa Bảy Mẫu Cẩm Thanh'],
            ['LT12', 'POI158', 2, 1, '06:30:00', '09:30:00', 15,  6000, 200000.00, true,  'Tắm biển sớm và thưởng thức cà phê tại Bãi biển An Bàng'],
            ['LT12', 'POI156', 2, 2, '10:00:00', '12:00:00',  8,  2500, 150000.00, false, 'Ngâm chân thảo dược & ăn trưa tam hữu tại Làng rau Trà Quế'],
            ['LT12', 'POI09',  2, 3, '15:00:00', '19:00:00', 12,  3800, 280000.00, false, 'Dạo bộ mua đèn lồng lưu niệm tại Phố cổ Hội An'],

            // LT13: VinWonders Nam Hội An & Show Ký Ức Hội An 2N1Đ (6 điểm)
            ['LT13', 'POI03',  1, 1, '08:00:00', '10:00:00', 20,  9500, 160000.00, false, 'Ghé thăm Động Huyền Không Ngũ Hành Sơn trên đường vào Quảng Nam'],
            ['LT13', 'POI153', 1, 2, '10:45:00', '17:30:00', 40, 31000, 2400000.00, true, 'Vui chơi trọn gói VinWonders Nam Hội An & du khảo thuyền River Safari'],
            ['LT13', 'POI09',  1, 3, '18:30:00', '21:00:00', 25, 16500, 600000.00, false, 'Ăn tối gia đình Cơm gà phố cổ Hội An'],
            ['LT13', 'POI155', 2, 1, '08:30:00', '10:30:00', 15,  3500, 140000.00, false, 'Cho các bé nặn gốm tại Công viên Đất Nung Thanh Hà'],
            ['LT13', 'POI157', 2, 2, '11:00:00', '12:30:00', 15,  3200,      0.00, false, 'Qua cầu Cẩm Kim thăm xưởng chạm khắc Làng mộc Kim Bồng'],
            ['LT13', 'POI154', 2, 3, '17:30:00', '21:30:00', 12,  2800, 2400000.00, true, 'Thưởng thức đại nhạc cảnh thực cảnh Ký Ức Hội An'],

            // LT14: Đạp Xe Tam Làng Nghề Hội An 1 Ngày (6 điểm)
            ['LT14', 'POI156', 1, 1, '07:30:00', '09:30:00', 15,  4200,  70000.00, true,  'Tập làm nông dân tưới rau sạch tại Làng rau Trà Quế'],
            ['LT14', 'POI158', 1, 2, '09:45:00', '11:00:00',  8,  2100, 120000.00, false, 'Nghỉ chân uống nước dừa mát lạnh tại Bãi biển An Bàng'],
            ['LT14', 'POI155', 1, 3, '11:30:00', '13:30:00', 20,  6800,  70000.00, true,  'Tham quan Làng gốm Thanh Hà & ăn trưa dân dã ven sông'],
            ['LT14', 'POI157', 1, 4, '14:00:00', '15:30:00', 15,  3600,      0.00, true,  'Đi đò ngang sang Làng mộc Kim Bồng Cẩm Kim'],
            ['LT14', 'POI161', 1, 5, '16:00:00', '17:15:00', 12,  2400, 240000.00, false, 'Tham quan Nhà cổ Tấn Ký & Chùa Cầu'],
            ['LT14', 'POI09',  1, 6, '17:30:00', '20:30:00',  5,   500, 320000.00, false, 'Ăn tối Bánh mì Phượng, Cao lầu và ngắm phố đèn lồng'],

            // LT15: Cổng Trời Đông Giang & Núi Thần Tài 2N1Đ (6 điểm)
            ['LT15', 'POI100', 1, 1, '07:30:00', '08:45:00', 25, 14500, 120000.00, false, 'Ăn sáng mì Quảng tại Làng cổ Túy Loan Hòa Vang'],
            ['LT15', 'POI162', 1, 2, '10:45:00', '17:30:00', 95, 72000, 800000.00, true,  'Khám phá thác Tiên, Cầu kính Ngọc Rồng & lưu trú Cổng Trời Đông Giang'],
            ['LT15', 'POI50',  2, 1, '09:00:00', '11:30:00', 65, 48000, 500000.00, false, 'Trượt thác mạo hiểm xuồng cao su tại Hòa Phú Thành'],
            ['LT15', 'POI08',  2, 2, '12:00:00', '16:30:00', 15,  7500, 900000.00, true,  'Tắm bùn khoáng nóng phục hồi sức khỏe tại Núi Thần Tài'],
            ['LT15', 'POI117', 2, 3, '18:00:00', '19:30:00', 45, 31000, 450000.00, false, 'Ăn tối món Việt ven sông tại Nhà hàng Madame Lân'],
            ['LT15', 'POI04',  2, 4, '20:00:00', '21:30:00', 10,  2200, 100000.00, false, 'Dạo mát ngắm Cầu Rồng Đà Nẵng về đêm'],

            // LT16: Hải Vân Quan - Đầm Lập An - Lăng Cô - Bạch Mã 2N1Đ (6 điểm)
            ['LT16', 'POI65',  1, 1, '07:30:00', '08:30:00', 20, 12000,      0.00, false, 'Ngắm vịnh Đà Nẵng từ cung đường biển Xuân Thiều'],
            ['LT16', 'POI167', 1, 2, '09:15:00', '10:45:00', 35, 18500,      0.00, true,  'Check-in di tích Hải Vân Quan trên đỉnh đèo Hải Vân'],
            ['LT16', 'POI168', 1, 3, '11:15:00', '15:30:00', 25, 13000, 750000.00, true,  'Ăn trưa hàu sữa Lăng Cô & chụp ảnh mặt gương Đầm Lập An'],
            ['LT16', 'POI169', 2, 1, '07:30:00', '13:30:00', 40, 24000, 360000.00, true,  'Trekking Hải Vọng Đài, Ngũ Hồ và Thác Đỗ Quyên VQG Bạch Mã'],
            ['LT16', 'POI170', 2, 2, '14:30:00', '16:30:00', 35, 19000,  90000.00, false, 'Đi đò qua Hồ Truồi viếng Thiền viện Trúc Lâm Bạch Mã'],
            ['LT16', 'POI32',  2, 3, '18:30:00', '20:30:00', 65, 52000, 900000.00, false, 'Về lại Đà Nẵng ăn tối hải sản tươi sống Bé Mặn'],

            // LT17: Hồ Phú Ninh - Tam Thanh & Làng Cổ Lộc Yên 2N1Đ (6 điểm)
            ['LT17', 'POI165', 1, 1, '08:30:00', '10:00:00', 70, 62000,      0.00, true,  'Dâng hương tại Quần thể Tượng đài Mẹ Việt Nam Anh Hùng Tam Kỳ'],
            ['LT17', 'POI164', 1, 2, '10:30:00', '12:30:00', 20, 11000, 250000.00, true,  'Tham quan Làng bích họa Tam Thanh & Con đường thuyền thúng'],
            ['LT17', 'POI163', 1, 3, '13:30:00', '18:00:00', 30, 18500, 500000.00, true,  'Du thuyền lòng hồ & tắm khoáng nóng tại Khu sinh thái Hồ Phú Ninh'],
            ['LT17', 'POI166', 2, 1, '08:00:00', '11:30:00', 40, 27000, 200000.00, true,  'Dạo bước ngõ đá rêu phong & nhà cổ tại Làng cổ Lộc Yên Tiên Phước'],
            ['LT17', 'POI151', 2, 2, '13:30:00', '16:30:00', 65, 48000, 300000.00, false, 'Ghé thăm Khu đền tháp Thánh Địa Mỹ Sơn buổi chiều'],
            ['LT17', 'POI09',  2, 3, '18:00:00', '20:30:00', 50, 38000, 350000.00, false, 'Ăn tối đặc sản Hội An trước khi về Đà Nẵng'],

            // LT18: Liên Tuyến Đà Nẵng - Bà Nà - Hội An - Mỹ Sơn 3N2Đ (6 điểm)
            ['LT18', 'POI01',  1, 1, '08:00:00', '15:30:00', 45, 35000, 2700000.00, true, 'Cáp treo Sun World Bà Nà Hills, Cầu Vàng & Buffet Làng Pháp'],
            ['LT18', 'POI05',  1, 2, '16:30:00', '18:30:00', 45, 36000, 150000.00, false, 'Tắm biển chiều tại Bãi biển Mỹ Khê Đà Nẵng'],
            ['LT18', 'POI02',  2, 1, '08:00:00', '10:30:00', 20, 11000,      0.00, false, 'Viếng Chùa Linh Ứng Bãi Bụt trên Bán đảo Sơn Trà'],
            ['LT18', 'POI10',  2, 2, '14:00:00', '16:00:00', 40, 29000, 450000.00, false, 'Đi thuyền thúng Rừng dừa Bảy Mẫu Cẩm Thanh'],
            ['LT18', 'POI09',  2, 3, '16:30:00', '21:00:00', 15,  5000, 650000.00, true,  'Khám phá Phố cổ Hội An & thả đèn hoa đăng tối'],
            ['LT18', 'POI151', 3, 1, '08:00:00', '12:00:00', 55, 41000, 450000.00, true,  'Tham quan Thánh Địa Mỹ Sơn UNESCO và xem múa Chăm'],

            // LT19: Dạo Bộ Kiến Trúc Thương Cảng Cổ Hội An 1 Ngày (6 điểm)
            ['LT19', 'POI09',  1, 1, '08:00:00', '09:30:00', 10,   800, 240000.00, true,  'Mua vé ô phố cổ & check-in Chùa Cầu Nhật Bản sớm'],
            ['LT19', 'POI161', 1, 2, '09:40:00', '10:50:00',  5,   450,      0.00, true,  'Chiêm ngưỡng nghệ thuật khảm xà cừ tại Nhà cổ Tấn Ký'],
            ['LT19', 'POI160', 1, 3, '11:00:00', '12:15:00',  8,   650,      0.00, true,  'Thắp hương cầu bình an tại Hội Quán Phúc Kiến'],
            ['LT19', 'POI155', 1, 4, '14:00:00', '15:45:00', 12,  3200,  70000.00, false, 'Tham quan Bảo tàng Công viên Đất Nung Thanh Hà'],
            ['LT19', 'POI157', 1, 5, '16:00:00', '17:15:00', 10,  2500,      0.00, false, 'Ghé xem nghệ nhân chạm gỗ Làng mộc Kim Bồng'],
            ['LT19', 'POI154', 1, 6, '18:00:00', '21:15:00', 12,  2900, 1180000.00, true, 'Ăn tối Làng Việt & xem Show thực cảnh Ký Ức Hội An'],

            // LT20: Phượt Trẻ Đỉnh Bàn Cờ - Hải Vân Quan - Lăng Cô 2N1Đ (6 điểm)
            ['LT20', 'POI13',  1, 1, '06:30:00', '08:30:00', 35, 17500,      0.00, true,  'Đón bình minh săn mây tại Đỉnh Bàn Cờ Sơn Trà'],
            ['LT20', 'POI107', 1, 2, '09:00:00', '10:45:00', 20,  6500,      0.00, false, 'Check-in hồ nước xanh ngọc tự nhiên tại Mũi Nghê'],
            ['LT20', 'POI93',  1, 3, '14:30:00', '16:30:00', 35, 22000, 120000.00, false, 'Thăm làng nước mắm cổ truyền & Rạn Nam Ô'],
            ['LT20', 'POI167', 2, 1, '07:30:00', '09:30:00', 30, 14000,      0.00, true,  'Đổ đèo xe máy ngắm cảnh hùng vĩ Hải Vân Quan'],
            ['LT20', 'POI168', 2, 2, '10:00:00', '14:00:00', 25, 12500, 550000.00, true,  'Chụp ảnh cây cô đơn Đầm Lập An & ăn hải sản Vịnh Lăng Cô'],
            ['LT20', 'POI16',  2, 3, '15:30:00', '17:30:00', 35, 19000, 150000.00, false, 'Tắm suối mát lạnh dưới chân đèo tại Suối Lương Hải Vân'],

            // LT21: Nghỉ Dưỡng Biển Mỹ Khê - An Bàng - Cù Lao Chàm 3N2Đ (6 điểm)
            ['LT21', 'POI05',  1, 1, '06:30:00', '09:30:00', 15,  4500, 200000.00, true,  'Chèo SUP đón bình minh tại Bãi biển Mỹ Khê'],
            ['LT21', 'POI22',  1, 2, '14:00:00', '18:30:00', 12,  4200, 3200000.00, true, 'Nhận phòng nghỉ dưỡng biển tại Furama Resort Danang'],
            ['LT21', 'POI158', 2, 1, '09:00:00', '13:30:00', 30, 21000, 650000.00, true,  'Thư giãn tắm nắng & ăn trưa hải sản tại Bãi biển An Bàng'],
            ['LT21', 'POI09',  2, 2, '16:30:00', '20:30:00', 15,  5200, 450000.00, false, 'Thưởng trà thảo mộc Mót & dạo đêm Phố cổ Hội An'],
            ['LT21', 'POI152', 3, 1, '08:00:00', '14:30:00', 25, 18000, 1400000.00, true, 'Tour cano lặn ngắm san hô tại Đảo Cù Lao Chàm'],
            ['LT21', 'POI159', 3, 2, '15:00:00', '16:30:00', 20, 16000, 120000.00, false, 'Uống nước dừa nghỉ ngơi tại Bãi biển Cửa Đại trước khi về'],

            // LT22: Hành Hương Chùa Linh Ứng - Ngũ Hành Sơn - Thiền Viện Bạch Mã 2N1Đ (6 điểm)
            ['LT22', 'POI02',  1, 1, '07:30:00', '09:45:00', 20, 11500,      0.00, true,  'Chiêm bái tượng Phật Bà Quan Âm 67m Chùa Linh Ứng Sơn Trà'],
            ['LT22', 'POI03',  1, 2, '10:30:00', '13:00:00', 25, 14000, 110000.00, true,  'Viếng chùa Tam Thai & Động Huyền Không Ngũ Hành Sơn'],
            ['LT22', 'POI34',  1, 3, '15:00:00', '17:00:00', 20, 10500,      0.00, false, 'Vãn cảnh hồ phóng sinh thanh tịnh tại Chùa Nam Sơn'],
            ['LT22', 'POI167', 2, 1, '07:30:00', '08:45:00', 40, 26000,      0.00, false, 'Dừng chân ngắm mây biển giao hòa tại Hải Vân Quan'],
            ['LT22', 'POI170', 2, 2, '09:45:00', '13:00:00', 40, 28000, 120000.00, true,  'Qua đò Hồ Truồi lễ Phật tại Thiền viện Trúc Lâm Bạch Mã'],
            ['LT22', 'POI168', 2, 3, '13:45:00', '16:00:00', 30, 19500, 450000.00, false, 'Nghỉ ngơi ngắm cảnh non nước Vịnh Lăng Cô & Đầm Lập An'],

            // LT23: Food Tour Đặc Sản Xứ Quảng: Đà Nẵng & Hội An 2N1Đ (6 điểm)
            ['LT23', 'POI109', 1, 1, '07:30:00', '08:30:00', 10,  2500,  90000.00, false, 'Ăn sáng Bún chả cá Bà Lữ đậm vị truyền thống Đà Nẵng'],
            ['LT23', 'POI37',  1, 2, '09:30:00', '11:30:00', 10,  2200, 250000.00, true,  'Khám phá thiên đường ốc hút, bánh bèo & kem bơ Chợ Cồn'],
            ['LT23', 'POI31',  1, 3, '17:30:00', '19:30:00', 15,  3800, 280000.00, true,  'Thưởng thức Bánh xèo nem lụi giòn rụm Bà Dưỡng'],
            ['LT23', 'POI30',  2, 1, '08:00:00', '09:15:00', 10,  2600, 110000.00, false, 'Ăn sáng Mì Quảng Bà Mua chuẩn vị xứ Quảng'],
            ['LT23', 'POI156', 2, 2, '10:30:00', '13:00:00', 35, 25000, 350000.00, false, 'Học cuốn tôm thịt tam hữu tại Làng rau Trà Quế Hội An'],
            ['LT23', 'POI09',  2, 3, '16:00:00', '20:30:00', 12,  3800, 480000.00, true,  'Food tour Phố cổ Hội An: Cơm gà, Cao lầu, Bánh mì Phượng & Nước Mót'],

            // LT24: Đại Hành Trình Di Sản Đà Nẵng - Hội An - Mỹ Sơn - Lăng Cô 4N3Đ (6 điểm tiêu biểu)
            ['LT24', 'POI01',  1, 1, '08:00:00', '15:30:00', 45, 35000, 3600000.00, true, 'Ngày 1: Chinh phục đỉnh Bà Nà Hills & Cầu Vàng'],
            ['LT24', 'POI04',  1, 2, '19:30:00', '21:30:00', 45, 34000, 400000.00, false, 'Ngày 1: Ngắm Cầu Rồng phun lửa & Phố đi bộ Bạch Đằng'],
            ['LT24', 'POI151', 2, 1, '08:00:00', '11:45:00', 60, 44000, 600000.00, true,  'Ngày 2: Khám phá Di sản văn hóa thế giới Thánh Địa Mỹ Sơn'],
            ['LT24', 'POI09',  2, 2, '15:00:00', '21:00:00', 50, 38000, 950000.00, true,  'Ngày 2: Dạo Phố cổ Hội An & ăn tối ven sông Hoài'],
            ['LT24', 'POI153', 3, 1, '09:00:00', '16:30:00', 25, 16500, 2400000.00, true, 'Ngày 3: Vui chơi giải trí tại VinWonders Nam Hội An'],
            ['LT24', 'POI168', 4, 1, '08:30:00', '14:00:00', 70, 58000, 1200000.00, true, 'Ngày 4: Qua đèo Hải Vân nghỉ trưa hải sản Vịnh Lăng Cô & Đầm Lập An'],

            // LT25: Văn Hóa Chăm Pa: Bảo Tàng Chăm & Thánh Địa Mỹ Sơn 1 Ngày (6 điểm)
            ['LT25', 'POI111', 1, 1, '07:00:00', '08:00:00', 10,  2800,  90000.00, false, 'Điểm tâm sáng Mì Quảng Bà Vị truyền thống'],
            ['LT25', 'POI07',  1, 2, '08:15:00', '10:00:00', 10,  2400, 120000.00, true,  'Chiêm ngưỡng cổ vật quốc gia tại Bảo tàng Điêu khắc Chăm'],
            ['LT25', 'POI151', 1, 3, '11:15:00', '14:30:00', 65, 43000, 300000.00, true,  'Khảo cứu kiến trúc gạch nung bí ẩn tại Thánh Địa Mỹ Sơn'],
            ['LT25', 'POI155', 1, 4, '15:30:00', '16:45:00', 45, 34000,  70000.00, false, 'Ghé thăm Công viên Đất Nung Làng gốm Thanh Hà'],
            ['LT25', 'POI160', 1, 5, '17:00:00', '18:00:00', 10,  3100, 240000.00, false, 'Tham quan Hội Quán Phúc Kiến Hội An'],
            ['LT25', 'POI09',  1, 6, '18:15:00', '20:30:00',  5,   600, 380000.00, false, 'Thưởng thức bữa tối đặc sản phố cổ Hội An'],

            // LT26: Sinh Thái Hội An: Rừng Dừa Bảy Mẫu - Trà Quế - Cửa Đại 2N1Đ (6 điểm)
            ['LT26', 'POI14',  1, 1, '08:30:00', '10:00:00', 25, 11000,      0.00, false, 'Tham quan Làng nghề Đá mỹ nghệ Non Nước'],
            ['LT26', 'POI10',  1, 2, '10:30:00', '13:30:00', 25, 18500, 450000.00, true,  'Chèo thuyền thúng & nấu ăn sinh thái tại Rừng dừa Bảy Mẫu'],
            ['LT26', 'POI159', 1, 3, '15:30:00', '18:00:00', 10,  3800, 250000.00, false, 'Tắm biển chiều mát tại Bãi biển Cửa Đại Hội An'],
            ['LT26', 'POI156', 2, 1, '08:00:00', '10:30:00', 15,  5200, 210000.00, true,  'Đạp xe hít thở hương rau thơm tại Làng rau Trà Quế'],
            ['LT26', 'POI158', 2, 2, '11:00:00', '14:00:00',  8,  2200, 550000.00, false, 'Ăn trưa hải sản ven biển tại Bãi biển An Bàng'],
            ['LT26', 'POI09',  2, 3, '15:30:00', '19:30:00', 12,  4500, 420000.00, true,  'Mua sắm lụa & đèn lồng tại Phố cổ Hội An'],

            // LT27: Check-in Đà Nẵng Hiện Đại: Cầu Rồng - Bà Nà - Mikazuki 2N1Đ (6 điểm)
            ['LT27', 'POI01',  1, 1, '08:00:00', '15:00:00', 45, 35000, 1800000.00, true, 'Vui chơi Sun World Bà Nà Hills & chụp ảnh Cầu Vàng'],
            ['LT27', 'POI78',  1, 2, '18:30:00', '20:30:00', 45, 34000, 400000.00, true,  'Du ngoạn ngắm cảnh đêm từ Bến Du thuyền Sông Hàn'],
            ['LT27', 'POI04',  1, 3, '20:45:00', '21:45:00',  5,  1200,      0.00, false, 'Xem Cầu Rồng phun lửa & phun nước cuối tuần'],
            ['LT27', 'POI27',  2, 1, '09:00:00', '15:30:00', 25, 12500, 1500000.00, true, 'Trải nghiệm công viên nước 4 mùa & tắm Onsen Mikazuki 365'],
            ['LT27', 'POI26',  2, 2, '16:30:00', '19:00:00', 25, 13500, 400000.00, false, 'Ngắm toàn cảnh thành phố từ Vòng quay Sun Wheel Asia Park'],
            ['LT27', 'POI39',  2, 3, '19:15:00', '21:30:00',  5,   800, 350000.00, false, 'Ăn vặt & nghe nhạc acoustic tại Chợ đêm Helio'],

            // LT28: Rừng Xanh Hòa Bắc - Hòa Phú Thành & Đông Giang 2N1Đ (6 điểm)
            ['LT28', 'POI95',  1, 1, '07:00:00', '08:45:00', 35, 22000,      0.00, false, 'Chụp ảnh thảo nguyên xanh buổi sớm tại Hồ Hòa Trung'],
            ['LT28', 'POI51',  1, 2, '09:30:00', '12:30:00', 25, 14500, 350000.00, true,  'Nghỉ trưa dã ngoại bên sông Cu Đê tại Yên Retreat Hòa Bắc'],
            ['LT28', 'POI162', 1, 3, '14:30:00', '20:30:00', 80, 58000, 800000.00, true,  'Khám phá hệ thống thác suối & đêm lửa trại Cổng Trời Đông Giang'],
            ['LT28', 'POI50',  2, 1, '09:30:00', '12:30:00', 65, 48000, 500000.00, true,  'Chèo xuồng vượt ghềnh thác tại Khu du lịch Hòa Phú Thành'],
            ['LT28', 'POI94',  2, 2, '13:30:00', '15:30:00', 15,  6500, 200000.00, false, 'Tắm suối đá tự nhiên trong vắt tại Ngầm Đôi'],
            ['LT28', 'POI124', 2, 3, '18:00:00', '20:30:00', 40, 29000, 650000.00, false, 'Liên hoan hải sản buổi tối tại Hải Sản Lão Đại Đà Nẵng'],

            // LT29: Kỳ Nghỉ Lãng Mạn Cặp Đôi: Du Thuyền Sông Hàn - Hội An - Ký Ức Hội An 3N2Đ (6 điểm)
            ['LT29', 'POI24',  1, 1, '14:00:00', '17:30:00', 15,  4500, 2200000.00, true, 'Nhận phòng view sông Hàn tại Novotel Danang Premier'],
            ['LT29', 'POI136', 1, 2, '18:30:00', '21:00:00',  8,  1500, 950000.00, true,  'Ăn tối lãng mạn trên Du thuyền Poseidon Cruise Sông Hàn'],
            ['LT29', 'POI158', 2, 1, '09:30:00', '13:00:00', 35, 24000, 550000.00, false, 'Dạo biển và dùng bữa trưa Âu - Á tại Bãi biển An Bàng'],
            ['LT29', 'POI09',  2, 2, '15:00:00', '18:00:00', 12,  4500, 350000.00, true,  'Chụp ảnh hoàng hôn phố cổ & đi thuyền thả hoa đăng sông Hoài'],
            ['LT29', 'POI154', 2, 3, '18:30:00', '21:30:00', 10,  2200, 1400000.00, true, 'Xem đại nhạc cảnh ánh sáng Ký Ức Hội An'],
            ['LT29', 'POI167', 3, 1, '08:30:00', '11:30:00', 60, 48000, 180000.00, false, 'Săn mây uống cà phê sáng ngắm vịnh tại Hải Vân Quan'],

            // LT30: Di Sản & Giải Trí: Mỹ Sơn - VinWonders Nam Hội An - Phố Cổ 2N1Đ (6 điểm)
            ['LT30', 'POI151', 1, 1, '07:45:00', '11:30:00', 60, 44000, 450000.00, true,  'Tham quan quần thể đền tháp Chăm Pa Thánh Địa Mỹ Sơn'],
            ['LT30', 'POI155', 1, 2, '13:00:00', '14:45:00', 45, 34000, 105000.00, false, 'Check-in mô hình kỳ quan thế giới bằng gốm tại Thanh Hà'],
            ['LT30', 'POI09',  1, 3, '15:30:00', '20:30:00', 12,  3500, 650000.00, true,  'Khám phá Chùa Cầu, Hội quán Phúc Kiến & chợ đêm Hội An'],
            ['LT30', 'POI153', 2, 1, '08:30:00', '15:30:00', 25, 16500, 1800000.00, true, 'Trải nghiệm trò chơi cảm giác mạnh & River Safari VinWonders Nam Hội An'],
            ['LT30', 'POI159', 2, 2, '16:00:00', '17:30:00', 20, 14000, 150000.00, false, 'Ngắm sóng biển chiều tại Bãi biển Cửa Đại'],
            ['LT30', 'POI06',  2, 3, '18:30:00', '20:00:00', 40, 28500, 450000.00, false, 'Mua đặc sản miền Trung làm quà tại Chợ Hàn Đà Nẵng'],
        ];

        $idx = 16;
        foreach ($extraStops as [$lt, $poi, $ngay, $thuTu, $den, $roi, $phut, $met, $chiPhi, $khoa, $ghiChu]) {
            $rows[] = [
                'ma_chi_tiet'           => 'CTLT' . str_pad((string) $idx++, 2, '0', STR_PAD_LEFT),
                'ma_lich_trinh'         => $lt,
                'ma_dia_diem'           => $poi,
                'ngay_thu_may'          => $ngay,
                'thu_tu'                => $thuTu,
                'gio_den_du_kien'       => $den,
                'gio_roi_du_kien'       => $roi,
                'thoi_gian_di_chuyen'   => $phut,
                'khoang_cach_di_chuyen' => $met,
                'hinh_hoc_tuyen_duong'  => null,
                'chi_phi_du_kien'       => $chiPhi,
                'khoa_diem'             => $khoa,
                'ghi_chu'               => $ghiChu,
            ];
        }

        foreach ($rows as &$r) {
            $r['created_at'] = $now;
            $r['updated_at'] = $now;
        }
        unset($r);

        DB::table('chi_tiet_lich_trinhs')->upsert($rows, ['ma_chi_tiet']);
    }
}
