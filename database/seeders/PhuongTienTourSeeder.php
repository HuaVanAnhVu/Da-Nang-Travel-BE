<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhuongTienTourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $danhSachXe = [
            // ==========================================
            // ĐỐI TÁC 1: CÔNG TY TNHH DU LỊCH VIỆT DISCOVERY (ma_doi_tac = 1)
            // ==========================================
            [
                'ma_phuong_tien'  => '43B-082.31',
                'ten_phuong_tien' => 'Ford Transit 16 chỗ Luxury',
                'loai_xe'         => '16 chỗ',
                'so_cho_ngoi'     => 16,
                'tai_xe_ten'      => 'Trần Văn Tâm',
                'tai_xe_sdt'      => '0905.882.134',
                'ma_doi_tac'      => 'DT01',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe đời mới 2024, trang bị wifi, điều hòa tự động, nước suối phục vụ'
            ],
            [
                'ma_phuong_tien'  => '43B-091.22',
                'ten_phuong_tien' => 'Thaco Town 29 chỗ Universe Mini',
                'loai_xe'         => '29 chỗ',
                'so_cho_ngoi'     => 29,
                'tai_xe_ten'      => 'Nguyễn Hữu Đạt',
                'tai_xe_sdt'      => '0914.332.991',
                'ma_doi_tac'      => 'DT01',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe bầu hơi êm ái, ghế ngả cao cấp chuyên chạy tuyến Bà Nà - Hội An'
            ],
            [
                'ma_phuong_tien'  => '43F-005.67',
                'ten_phuong_tien' => 'Hyundai Universe 45 chỗ Premium',
                'loai_xe'         => '45 chỗ',
                'so_cho_ngoi'     => 45,
                'tai_xe_ten'      => 'Lê Đình Chiến',
                'tai_xe_sdt'      => '0905.771.245',
                'ma_doi_tac'      => 'DT01',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Khoang hành lý siêu rộng, hệ thống âm thanh karaoke, tủ lạnh mini'
            ],
            [
                'ma_phuong_tien'  => '43E-012.89',
                'ten_phuong_tien' => 'DCar Limousine VIP 9 chỗ Hạng Thương Gia',
                'loai_xe'         => '9 chỗ VIP',
                'so_cho_ngoi'     => 9,
                'tai_xe_ten'      => 'Hoàng Minh Đức',
                'tai_xe_sdt'      => '0935.123.889',
                'ma_doi_tac'      => 'DT01',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Ghế massage toàn thân, cổng sạc Type-C/USB từng ghế, màn hình giải trí LED'
            ],
            [
                'ma_phuong_tien'  => '43B-076.54',
                'ten_phuong_tien' => 'Toyota Hiace 16 chỗ Commuter',
                'loai_xe'         => '16 chỗ',
                'so_cho_ngoi'     => 16,
                'tai_xe_ten'      => 'Phạm Văn Long',
                'tai_xe_sdt'      => '0905.456.789',
                'ma_doi_tac'      => 'DT01',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Chuyên đón tiễn sân bay và tour City Tour Đà Nẵng'
            ],

            // ==========================================
            // ĐỐI TÁC 2: CÔNG TY CP LỮ HÀNH SÀI GÒN TOURIST PARTNER (ma_doi_tac = 2)
            // ==========================================
            [
                'ma_phuong_tien'  => '51B-205.12',
                'ten_phuong_tien' => 'Hyundai Universe Noble 45 chỗ',
                'loai_xe'         => '45 chỗ',
                'so_cho_ngoi'     => 45,
                'tai_xe_ten'      => 'Nguyễn Văn Hậu',
                'tai_xe_sdt'      => '0908.123.456',
                'ma_doi_tac'      => 'DT02',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe du lịch tiêu chuẩn 5 sao Saigontourist, phục vụ đoàn lớn liên tỉnh'
            ],
            [
                'ma_phuong_tien'  => '51B-189.44',
                'ten_phuong_tien' => 'Thaco Meadow TB85S 29 chỗ',
                'loai_xe'         => '29 chỗ',
                'so_cho_ngoi'     => 29,
                'tai_xe_ten'      => 'Phạm Thanh Tùng',
                'tai_xe_sdt'      => '0918.234.567',
                'ma_doi_tac'      => 'DT02',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Động cơ Weichai công nghệ Áo êm ái, chuyên tuyến Đà Nẵng - Huế - Hội An'
            ],
            [
                'ma_phuong_tien'  => '51B-302.88',
                'ten_phuong_tien' => 'Ford Transit Limousine 10 chỗ VIP',
                'loai_xe'         => '10 chỗ VIP',
                'so_cho_ngoi'     => 10,
                'tai_xe_ten'      => 'Đặng Quốc Dũng',
                'tai_xe_sdt'      => '0903.345.678',
                'ma_doi_tac'      => 'DT02',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Ghế bọc da Connolly cao cấp, wifi tốc độ cao, rèm cách nhiệt nhập khẩu'
            ],
            [
                'ma_phuong_tien'  => '43B-055.66',
                'ten_phuong_tien' => 'Hyundai Solati 16 chỗ H350',
                'loai_xe'         => '16 chỗ',
                'so_cho_ngoi'     => 16,
                'tai_xe_ten'      => 'Trịnh Đình Trọng',
                'tai_xe_sdt'      => '0935.456.789',
                'ma_doi_tac'      => 'DT02',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Không gian nội thất cao thoáng, bậc bước chân tự động, điều hòa 2 dàn lạnh'
            ],

            // ==========================================
            // ĐỐI TÁC 3: TẬP ĐOÀN SUN WORLD BA NA HILLS (ma_doi_tac = 3)
            // ==========================================
            [
                'ma_phuong_tien'  => '43B-033.21',
                'ten_phuong_tien' => 'Thaco Kinglong 45 chỗ Sun World Shuttle',
                'loai_xe'         => '45 chỗ',
                'so_cho_ngoi'     => 45,
                'tai_xe_ten'      => 'Bùi Hữu Phước',
                'tai_xe_sdt'      => '0905.111.333',
                'ma_doi_tac'      => 'DT03',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe trung chuyển định kỳ Đà Nẵng - Ga Cáp Treo Bà Nà Hills'
            ],
            [
                'ma_phuong_tien'  => '43B-044.82',
                'ten_phuong_tien' => 'Thaco Garden TB79S 29 chỗ',
                'loai_xe'         => '29 chỗ',
                'so_cho_ngoi'     => 29,
                'tai_xe_ten'      => 'Lê Đình Cường',
                'tai_xe_sdt'      => '0914.222.444',
                'ma_doi_tac'      => 'DT03',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Phục vụ khách gia đình và đoàn VIP tham quan Cầu Vàng & Fantasy Park'
            ],
            [
                'ma_phuong_tien'  => '43E-008.99',
                'ten_phuong_tien' => 'DCar President VIP Limousine 9 chỗ',
                'loai_xe'         => '9 chỗ VIP',
                'so_cho_ngoi'     => 9,
                'tai_xe_ten'      => 'Nguyễn Văn Trí',
                'tai_xe_sdt'      => '0935.333.555',
                'ma_doi_tac'      => 'DT03',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe chuyên cơ mặt đất đưa đón khách lưu trú tại Khách sạn Làng Pháp Mercure'
            ],

            // ==========================================
            // ĐỐI TÁC 4: DU THUYỀN SÔNG HÀN DANANG RIVER CRUISE (ma_doi_tac = 4)
            // ==========================================
            [
                'ma_phuong_tien'  => 'DNB-0888',
                'ten_phuong_tien' => 'Du thuyền Sông Hàn Princess 2 Tầng',
                'loai_xe'         => 'Du thuyền 80 khách',
                'so_cho_ngoi'     => 80,
                'tai_xe_ten'      => 'Nguyễn Văn Sang (Thuyền trưởng)',
                'tai_xe_sdt'      => '0905.555.777',
                'ma_doi_tac'      => 'DT04',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Du thuyền sang trọng có quầy bar, sân khấu biểu diễn múa Chăm, ngắm Cầu Rồng phun lửa'
            ],
            [
                'ma_phuong_tien'  => 'DNB-0999',
                'ten_phuong_tien' => 'Du thuyền Hoàng Gia Sông Hàn VIP',
                'loai_xe'         => 'Du thuyền 50 khách',
                'so_cho_ngoi'     => 50,
                'tai_xe_ten'      => 'Trần Quốc Tuấn (Thuyền trưởng)',
                'tai_xe_sdt'      => '0913.666.888',
                'ma_doi_tac'      => 'DT04',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Phục vụ tiệc buffet tối và thưởng ngoạn Lễ hội pháo hoa quốc tế DIFF'
            ],
            [
                'ma_phuong_tien'  => '43B-018.92',
                'ten_phuong_tien' => 'Ford Transit 16 chỗ Đón Tiễn Cảng',
                'loai_xe'         => '16 chỗ',
                'so_cho_ngoi'     => 16,
                'tai_xe_ten'      => 'Vũ Đình Lâm',
                'tai_xe_sdt'      => '0934.777.999',
                'ma_doi_tac'      => 'DT04',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe trung chuyển đón khách từ khách sạn ra Cảng Du thuyền Sông Hàn'
            ],

            // ==========================================
            // ĐỐI TÁC 5: CÔNG TY TNHH HERITAGE ROUTES MIỀN TRUNG (ma_doi_tac = 5)
            // ==========================================
            [
                'ma_phuong_tien'  => '43B-071.23',
                'ten_phuong_tien' => 'Thaco TB79S 29 chỗ Heritage Coach',
                'loai_xe'         => '29 chỗ',
                'so_cho_ngoi'     => 29,
                'tai_xe_ten'      => 'Hoàng Trọng Nam',
                'tai_xe_sdt'      => '0905.212.313',
                'ma_doi_tac'      => 'DT05',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Chuyên phục vụ tour khảo cổ Chăm Pa, Mỹ Sơn và Phố cổ Hội An'
            ],
            [
                'ma_phuong_tien'  => '43B-085.67',
                'ten_phuong_tien' => 'Hyundai Solati 16 chỗ Di Sản',
                'loai_xe'         => '16 chỗ',
                'so_cho_ngoi'     => 16,
                'tai_xe_ten'      => 'Mai Văn Đức',
                'tai_xe_sdt'      => '0914.323.424',
                'ma_doi_tac'      => 'DT05',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe bọc da êm ái, phù hợp đoàn khách văn hóa Châu Âu, Nhật Bản'
            ],
            [
                'ma_phuong_tien'  => '43F-014.56',
                'ten_phuong_tien' => 'Samco Isuzu 34 chỗ Felix',
                'loai_xe'         => '34 chỗ',
                'so_cho_ngoi'     => 34,
                'tai_xe_ten'      => 'Lê Văn Hùng',
                'tai_xe_sdt'      => '0935.434.535',
                'ma_doi_tac'      => 'DT05',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Chạy tuyến liên tỉnh Đà Nẵng - Lăng Cô - Đại Nội Huế'
            ],

            // ==========================================
            // ĐỐI TÁC 6: CÔNG TY CP DỊCH VỤ DU LỊCH MIỀN TRUNG EXPLORER (ma_doi_tac = 6)
            // ==========================================
            [
                'ma_phuong_tien'  => '43C-098.76',
                'ten_phuong_tien' => 'Jeep A2 Open-Top Chinh Phục Hải Vân',
                'loai_xe'         => 'Jeep 6 chỗ',
                'so_cho_ngoi'     => 6,
                'tai_xe_ten'      => 'Phan Thanh Sơn',
                'tai_xe_sdt'      => '0905.545.646',
                'ma_doi_tac'      => 'DT06',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe Jeep mui trần phong cách quân đội, chuyên tour ngắm cảnh Đèo Hải Vân & Đỉnh Bàn Cờ'
            ],
            [
                'ma_phuong_tien'  => '43B-088.19',
                'ten_phuong_tien' => 'Ford Transit 16 chỗ 4WD Explorer',
                'loai_xe'         => '16 chỗ',
                'so_cho_ngoi'     => 16,
                'tai_xe_ten'      => 'Đinh Văn Khoa',
                'tai_xe_sdt'      => '0913.656.757',
                'ma_doi_tac'      => 'DT06',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe 2 cầu dẫn động mạnh mẽ, chuyên tour khám phá sinh thái Suối Mơ & Hòa Bắc'
            ],
            [
                'ma_phuong_tien'  => '43B-045.22',
                'ten_phuong_tien' => 'Thaco Garden 29 chỗ Trekking',
                'loai_xe'         => '29 chỗ',
                'so_cho_ngoi'     => 29,
                'tai_xe_ten'      => 'Võ Quốc Toàn',
                'tai_xe_sdt'      => '0934.767.868',
                'ma_doi_tac'      => 'DT06',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Phục vụ đoàn học sinh, sinh viên dã ngoại kỹ năng sống'
            ],

            // ==========================================
            // ĐỐI TÁC 7: CÔNG TY TNHH DV DU LỊCH BIỂN ĐÀ NẴNG XANH (ma_doi_tac = 7)
            // ==========================================
            [
                'ma_phuong_tien'  => 'CN-43-01',
                'ten_phuong_tien' => 'Cano Cao Tốc Yamaha 24 Chỗ Lướt Sóng',
                'loai_xe'         => 'Cano 24 chỗ',
                'so_cho_ngoi'     => 24,
                'tai_xe_ten'      => 'Lê Văn Thành (Thuyền trưởng)',
                'tai_xe_sdt'      => '0935.191.292',
                'ma_doi_tac'      => 'DT07',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Cano cao tốc chuẩn SB, áo phao tự thổi, chuyên tour lặn biển ngắm san hô Bãi Bụt'
            ],
            [
                'ma_phuong_tien'  => '43B-066.88',
                'ten_phuong_tien' => 'AutoKingdom Limousine 9 chỗ Biển Xanh',
                'loai_xe'         => '9 chỗ VIP',
                'so_cho_ngoi'     => 9,
                'tai_xe_ten'      => 'Dương Đình Nghĩa',
                'tai_xe_sdt'      => '0905.878.979',
                'ma_doi_tac'      => 'DT07',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Chuyên đón tiễn khách VIP tại resort ven biển Võ Nguyên Giáp'
            ],
            [
                'ma_phuong_tien'  => '43B-052.34',
                'ten_phuong_tien' => 'Ford Transit 16 chỗ Biển Mỹ Khê',
                'loai_xe'         => '16 chỗ',
                'so_cho_ngoi'     => 16,
                'tai_xe_ten'      => 'Nguyễn Văn Lộc',
                'tai_xe_sdt'      => '0914.989.080',
                'ma_doi_tac'      => 'DT07',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Phục vụ các hoạt động team building bãi biển và tour chèo SUP ngắm bình minh'
            ],

            // ==========================================
            // ĐỐI TÁC 8: CÔNG TY CP LỮ HÀNH SÔNG HÀN TRAVEL (ma_doi_tac = 8)
            // ==========================================
            [
                'ma_phuong_tien'  => '43F-009.81',
                'ten_phuong_tien' => 'Hyundai Universe Haeco 45 chỗ',
                'loai_xe'         => '45 chỗ',
                'so_cho_ngoi'     => 45,
                'tai_xe_ten'      => 'Trần Văn Dũng',
                'tai_xe_sdt'      => '0905.232.434',
                'ma_doi_tac'      => 'DT08',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe phục vụ các đoàn hội nghị khách hàng MICE và Gala Dinner'
            ],
            [
                'ma_phuong_tien'  => '43B-077.55',
                'ten_phuong_tien' => 'Hyundai County Đồng Vàng 29 chỗ',
                'loai_xe'         => '29 chỗ',
                'so_cho_ngoi'     => 29,
                'tai_xe_ten'      => 'Ngô Quốc Đạt',
                'tai_xe_sdt'      => '0913.343.545',
                'ma_doi_tac'      => 'DT08',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe gọn gàng, linh hoạt lưu thông trong phố cổ và trung tâm thành phố'
            ],
            [
                'ma_phuong_tien'  => '43B-089.12',
                'ten_phuong_tien' => 'Solati Limousine VIP 12 chỗ',
                'loai_xe'         => '12 chỗ VIP',
                'so_cho_ngoi'     => 12,
                'tai_xe_ten'      => 'Phạm Văn Bách',
                'tai_xe_sdt'      => '0934.454.656',
                'ma_doi_tac'      => 'DT08',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Nội thất vân gỗ sang trọng, tủ lạnh, TV thông minh kết nối Netflix'
            ],

            // ==========================================
            // ĐỐI TÁC 9: CÔNG TY TNHH DU LỊCH SINH THÁI HỘI AN ECO TOURS (ma_doi_tac = 9)
            // ==========================================
            [
                'ma_phuong_tien'  => '92B-012.34',
                'ten_phuong_tien' => 'Xe Điện Du Lịch Sinh Thái 14 chỗ',
                'loai_xe'         => 'Xe điện 14 chỗ',
                'so_cho_ngoi'     => 14,
                'tai_xe_ten'      => 'Huỳnh Văn Lãm',
                'tai_xe_sdt'      => '0905.565.767',
                'ma_doi_tac'      => 'DT09',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe điện thân thiện môi trường, chạy quanh làng rau Trà Quế & rừng dừa Bảy Mẫu'
            ],
            [
                'ma_phuong_tien'  => '92B-015.67',
                'ten_phuong_tien' => 'Ford Transit 16 chỗ Hội An Express',
                'loai_xe'         => '16 chỗ',
                'so_cho_ngoi'     => 16,
                'tai_xe_ten'      => 'Trương Văn Thắng',
                'tai_xe_sdt'      => '0914.676.878',
                'ma_doi_tac'      => 'DT09',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe đón khách tại sân bay Đà Nẵng về các resort Hội An'
            ],
            [
                'ma_phuong_tien'  => 'TN-92-08',
                'ten_phuong_tien' => 'Thuyền Nan Máy Du Lịch Cẩm Thanh',
                'loai_xe'         => 'Thuyền nan 10 chỗ',
                'so_cho_ngoi'     => 10,
                'tai_xe_ten'      => 'Võ Văn Tài (Thuyền trưởng)',
                'tai_xe_sdt'      => '0935.787.989',
                'ma_doi_tac'      => 'DT09',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Thuyền thúng truyền thống trải nghiệm lắc thúng và quăng chài bắt cá'
            ],

            // ==========================================
            // ĐỐI TÁC 10: CÔNG TY TNHH DV DU LỊCH HẢI ĐĂNG TIÊN SA (ma_doi_tac = 10)
            // ==========================================
            [
                'ma_phuong_tien'  => 'CN-43-09',
                'ten_phuong_tien' => 'Cano Cao Tốc SB Tiên Sa Discovery 36 Chỗ',
                'loai_xe'         => 'Cano 36 chỗ',
                'so_cho_ngoi'     => 36,
                'tai_xe_ten'      => 'Đỗ Văn Bình (Thuyền trưởng)',
                'tai_xe_sdt'      => '0905.898.090',
                'ma_doi_tac'      => 'DT10',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Cano hai thân composite siêu nhẹ, vận tốc 35 hải lý/giờ vượt sóng êm ái'
            ],
            [
                'ma_phuong_tien'  => 'CN-43-15',
                'ten_phuong_tien' => 'Cano Cao Tốc Cù Lao Chàm Express 28 Chỗ',
                'loai_xe'         => 'Cano 28 chỗ',
                'so_cho_ngoi'     => 28,
                'tai_xe_ten'      => 'Nguyễn Hữu Thọ (Thuyền trưởng)',
                'tai_xe_sdt'      => '0913.909.101',
                'ma_doi_tac'      => 'DT10',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Chuyên tuyến Cửa Đại - Bãi Làng - Bãi Chồng Cù Lao Chàm'
            ],
            [
                'ma_phuong_tien'  => '43B-068.79',
                'ten_phuong_tien' => 'Hyundai Solati 16 chỗ Đón Tiễn Cảng',
                'loai_xe'         => '16 chỗ',
                'so_cho_ngoi'     => 16,
                'tai_xe_ten'      => 'Lê Đình Phong',
                'tai_xe_sdt'      => '0934.010.212',
                'ma_doi_tac'      => 'DT10',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe đón khách các khách sạn Đà Nẵng đưa đến Bến tàu du lịch Tiên Sa & Cửa Đại'
            ],

            // ==========================================
            // ĐỘI XE MỞ RỘNG PHỤC VỤ TUYẾN HỘI AN - MỸ SƠN - ĐÔNG GIANG - LĂNG CÔ (TOUR29..TOUR46)
            // ==========================================
            [
                'ma_phuong_tien'  => '43B-096.45',
                'ten_phuong_tien' => 'Thaco Bluesky TB120S 34 chỗ Đông Giang Mountain',
                'loai_xe'         => '34 chỗ',
                'so_cho_ngoi'     => 34,
                'tai_xe_ten'      => 'Trần Quốc Khánh',
                'tai_xe_sdt'      => '0905.612.884',
                'ma_doi_tac'      => 'DT01',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Động cơ leo đèo chuyên dụng phục vụ tuyến Cổng Trời Đông Giang & Hòa Phú Thành'
            ],
            [
                'ma_phuong_tien'  => '92B-028.19',
                'ten_phuong_tien' => 'Hyundai Solati Limousine 12 chỗ Phố Hội',
                'loai_xe'         => '12 chỗ VIP',
                'so_cho_ngoi'     => 12,
                'tai_xe_ten'      => 'Nguyễn Thành Nhân',
                'tai_xe_sdt'      => '0935.724.118',
                'ma_doi_tac'      => 'DT01',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Chuyên phục vụ tuyến liên tuyến Đà Nẵng - Mỹ Sơn - Hội An - Cù Lao Chàm 2N1Đ'
            ],
            [
                'ma_phuong_tien'  => '92B-031.66',
                'ten_phuong_tien' => 'Thaco Evergreen 29 chỗ Làng Nghề Hội An',
                'loai_xe'         => '29 chỗ',
                'so_cho_ngoi'     => 29,
                'tai_xe_ten'      => 'Lê Minh Tuấn',
                'tai_xe_sdt'      => '0914.815.229',
                'ma_doi_tac'      => 'DT02',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Phục vụ tour Tam Làng Nghề Thanh Hà - Trà Quế - Kim Bồng và Thiền Viện Bạch Mã'
            ],
            [
                'ma_phuong_tien'  => '51F-412.09',
                'ten_phuong_tien' => 'Hyundai Universe Luxury 45 chỗ Con Đường Di Sản',
                'loai_xe'         => '45 chỗ',
                'so_cho_ngoi'     => 45,
                'tai_xe_ten'      => 'Võ Hoàng Hải',
                'tai_xe_sdt'      => '0908.932.771',
                'ma_doi_tac'      => 'DT02',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe đường dài cao cấp chuyên chạy tour liên tuyến Đà Nẵng - Bà Nà - Hội An - Mỹ Sơn 3N2Đ'
            ],
            [
                'ma_phuong_tien'  => '92F-008.88',
                'ten_phuong_tien' => 'Thaco Mobihome 45 chỗ VinWonders & Heritage Express',
                'loai_xe'         => '45 chỗ',
                'so_cho_ngoi'     => 45,
                'tai_xe_ten'      => 'Phan Đình Khôi',
                'tai_xe_sdt'      => '0905.339.442',
                'ma_doi_tac'      => 'DT03',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Đưa đón đoàn khách tham quan VinWonders Nam Hội An & Đại hành trình di sản 4N3Đ'
            ],
            [
                'ma_phuong_tien'  => '43B-099.18',
                'ten_phuong_tien' => 'Hyundai Solati 16 chỗ Heritage Shuttle',
                'loai_xe'         => '16 chỗ',
                'so_cho_ngoi'     => 16,
                'tai_xe_ten'      => 'Đặng Văn Hào',
                'tai_xe_sdt'      => '0935.448.112',
                'ma_doi_tac'      => 'DT03',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe đón tiễn gia đình tham quan Bà Nà Hills - Nam Hội An - Bạch Mã'
            ],
            [
                'ma_phuong_tien'  => '92E-006.79',
                'ten_phuong_tien' => 'DCar Limousine 10 chỗ An Bàng Beach Club',
                'loai_xe'         => '10 chỗ VIP',
                'so_cho_ngoi'     => 10,
                'tai_xe_ten'      => 'Hồ Quốc Việt',
                'tai_xe_sdt'      => '0905.718.663',
                'ma_doi_tac'      => 'DT04',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Chuyên tuyến nghỉ dưỡng Biển An Bàng - Cửa Đại - Thưởng trà Phố cổ Hội An'
            ],
            [
                'ma_phuong_tien'  => 'QNa-0568',
                'ten_phuong_tien' => 'Thuyền Gỗ Du Ngoạn Sông Thu Bồn & Sông Hoài',
                'loai_xe'         => 'Thuyền gỗ 28 chỗ',
                'so_cho_ngoi'     => 28,
                'tai_xe_ten'      => 'Nguyễn Văn Mười (Thuyền trưởng)',
                'tai_xe_sdt'      => '0914.552.881',
                'ma_doi_tac'      => 'DT05',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Thuyền gỗ truyền thống xứ Quảng chạy tuyến Mỹ Sơn - Thanh Hà - Bến Bạch Đằng Hội An'
            ],
            [
                'ma_phuong_tien'  => '92B-041.25',
                'ten_phuong_tien' => 'Thaco Meadow 29 chỗ Champa Mỹ Sơn',
                'loai_xe'         => '29 chỗ',
                'so_cho_ngoi'     => 29,
                'tai_xe_ten'      => 'Trương Minh Quang',
                'tai_xe_sdt'      => '0905.829.334',
                'ma_doi_tac'      => 'DT05',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Phục vụ chuyên tuyến Thánh Địa Mỹ Sơn, Làng cổ Lộc Yên và Đảo Ký Ức Hội An'
            ],
            [
                'ma_phuong_tien'  => '92E-011.02',
                'ten_phuong_tien' => 'Xe Điện Trung Chuyển Khu Di Sản Faifo 14 chỗ',
                'loai_xe'         => 'Xe điện 14 chỗ',
                'so_cho_ngoi'     => 14,
                'tai_xe_ten'      => 'Phạm Hữu Phúc',
                'tai_xe_sdt'      => '0935.910.445',
                'ma_doi_tac'      => 'DT05',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe điện xanh đưa khách từ bãi đỗ vào khu phố cổ Hội An & Công viên Ấn Tượng'
            ],
            [
                'ma_phuong_tien'  => 'CN-92-18',
                'ten_phuong_tien' => 'Cano Cao Tốc SB Cù Lao Chàm Star 36 Chỗ',
                'loai_xe'         => 'Cano 36 chỗ',
                'so_cho_ngoi'     => 36,
                'tai_xe_ten'      => 'Huỳnh Văn Hải (Thuyền trưởng)',
                'tai_xe_sdt'      => '0905.667.992',
                'ma_doi_tac'      => 'DT06',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Cano composite chuẩn đăng kiểm VR-SB chạy tuyến Cửa Đại - Bãi Làng - Hòn Dài'
            ],
            [
                'ma_phuong_tien'  => '75B-019.84',
                'ten_phuong_tien' => 'Ford Transit 16 chỗ Chuyên Dụng Leo Đỉnh Bạch Mã',
                'loai_xe'         => '16 chỗ leo núi',
                'so_cho_ngoi'     => 16,
                'tai_xe_ten'      => 'Lê Quang Vinh',
                'tai_xe_sdt'      => '0913.778.225',
                'ma_doi_tac'      => 'DT06',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Xe được cấp phép lưu hành đường đèo dốc 19km lên Hải Vọng Đài VQG Bạch Mã'
            ],
            [
                'ma_phuong_tien'  => '92B-053.77',
                'ten_phuong_tien' => 'Thaco Garden 29 chỗ Phú Ninh - Tam Thanh',
                'loai_xe'         => '29 chỗ',
                'so_cho_ngoi'     => 29,
                'tai_xe_ten'      => 'Ngô Văn Tín',
                'tai_xe_sdt'      => '0934.882.310',
                'ma_doi_tac'      => 'DT06',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Chuyên tuyến Nam Quảng Nam: Tượng đài Mẹ Thứ - Tam Thanh - Hồ Phú Ninh'
            ],
            [
                'ma_phuong_tien'  => 'CN-92-22',
                'ten_phuong_tien' => 'Cano Du Lịch Biển Đảo Bãi Chồng 28 Chỗ',
                'loai_xe'         => 'Cano 28 chỗ',
                'so_cho_ngoi'     => 28,
                'tai_xe_ten'      => 'Bùi Thanh Tùng (Thuyền trưởng)',
                'tai_xe_sdt'      => '0905.443.219',
                'ma_doi_tac'      => 'DT07',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Phục vụ tour cắm trại đêm và câu mực đảo Cù Lao Chàm 2N1Đ'
            ],
            [
                'ma_phuong_tien'  => '43B-102.68',
                'ten_phuong_tien' => 'Hyundai Solati Limousine 12 chỗ Phú Ninh Retreat',
                'loai_xe'         => '12 chỗ VIP',
                'so_cho_ngoi'     => 12,
                'tai_xe_ten'      => 'Đỗ Minh Hoàng',
                'tai_xe_sdt'      => '0914.665.901',
                'ma_doi_tac'      => 'DT08',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Phục vụ khách nghỉ dưỡng khoáng nóng Hồ Phú Ninh & Làng cổ Lộc Yên'
            ],
            [
                'ma_phuong_tien'  => '75H-004.55',
                'ten_phuong_tien' => 'Đò Du Lịch Sinh Thái Lòng Hồ Truồi 24 Chỗ',
                'loai_xe'         => 'Thuyền hồ 24 chỗ',
                'so_cho_ngoi'     => 24,
                'tai_xe_ten'      => 'Trần Văn Hòa (Lái đò)',
                'tai_xe_sdt'      => '0935.229.840',
                'ma_doi_tac'      => 'DT02',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Đò máy có mái che và áo phao đưa khách sang Thiền Viện Trúc Lâm Bạch Mã'
            ],
            [
                'ma_phuong_tien'  => '43E-025.79',
                'ten_phuong_tien' => 'DCar Solati Hạng Thượng Đỉnh 9 chỗ VIP',
                'loai_xe'         => '9 chỗ VIP',
                'so_cho_ngoi'     => 9,
                'tai_xe_ten'      => 'Mai Xuân Trường',
                'tai_xe_sdt'      => '0905.991.234',
                'ma_doi_tac'      => 'DT05',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Phục vụ đoàn khách VIP riêng tham quan Hội An - Mỹ Sơn - Huế'
            ],
            [
                'ma_phuong_tien'  => '92H-009.12',
                'ten_phuong_tien' => 'Tàu Du Lịch Lòng Hồ Phú Ninh Green Eco 30 Chỗ',
                'loai_xe'         => 'Tàu hồ 30 chỗ',
                'so_cho_ngoi'     => 30,
                'tai_xe_ten'      => 'Nguyễn Đình Sơn (Thuyền trưởng)',
                'tai_xe_sdt'      => '0918.774.560',
                'ma_doi_tac'      => 'DT08',
                'trang_thai'      => 'hoat_dong',
                'ghi_chu'         => 'Tàu tham quan Đảo Khỉ, Đảo Rùa và suối khoáng nóng tại Hồ Phú Ninh'
            ],
        ];

        // 1. Lưu hoặc cập nhật danh sách phương tiện
        $now = now();
        foreach ($danhSachXe as $xe) {
            DB::table('phuong_tien_tours')->updateOrInsert(
                ['ma_phuong_tien' => $xe['ma_phuong_tien']],
                array_merge($xe, ['updated_at' => $now, 'created_at' => $now])
            );
        }

        // 2. Gán phương tiện chính xác của đối tác vào các lịch khởi hành tương ứng
        $tours = DB::table('tour_du_lichs')->pluck('ma_doi_tac', 'ma_tour');
        $xeTheoDoiTac = DB::table('phuong_tien_tours')
            ->select('ma_phuong_tien', 'ma_doi_tac')
            ->get()
            ->groupBy('ma_doi_tac');

        $hdvTheoDoiTac = DB::table('nhan_vien_doi_tacs')
            ->select('ma_nhan_vien', 'ma_doi_tac', 'ho_ten', 'so_dien_thoai', 'kinh_nghiem_nam', 'so_the_huong_dan_vien')
            ->get()
            ->groupBy('ma_doi_tac');

        $lichs = DB::table('lich_khoi_hanhs')
            ->select('ma_lich_khoi_hanh', 'ma_tour')
            ->get();
        foreach ($lichs as $idx => $lich) {
            $doiTacId = $tours[$lich->ma_tour] ?? 'DT01';
            
            // Tìm phương tiện của đối tác này
            $xeKey = null;
            if (isset($xeTheoDoiTac[$doiTacId]) && $xeTheoDoiTac[$doiTacId]->isNotEmpty()) {
                $fleet = $xeTheoDoiTac[$doiTacId];
                $xeKey = $fleet[$idx % $fleet->count()]->ma_phuong_tien;
            }

            // Tìm HDV của đối tác này
            $hdvId = null;
            $hdvTen = null;
            $hdvSdt = null;
            $hdvExp = null;
            if (isset($hdvTheoDoiTac[$doiTacId]) && $hdvTheoDoiTac[$doiTacId]->isNotEmpty()) {
                $guides = $hdvTheoDoiTac[$doiTacId];
                $g = $guides[$idx % $guides->count()];
                $hdvId = $g->ma_nhan_vien;
                $hdvTen = $g->ho_ten;
                $hdvSdt = $g->so_dien_thoai;
                $hdvExp = $g->kinh_nghiem_nam . ' năm kinh nghiệm - ' . $g->so_the_huong_dan_vien;
            }

            DB::table('lich_khoi_hanhs')
                ->where('ma_lich_khoi_hanh', $lich->ma_lich_khoi_hanh)
                ->update([
                    'ma_phuong_tien'     => $xeKey,
                    'ma_huong_dan_vien'  => $hdvId,
                    'ten_huong_dan_vien' => $hdvTen,
                    'sdt_huong_dan_vien' => $hdvSdt,
                    'kinh_nghiem_hdv'    => $hdvExp,
                    'updated_at'         => $now,
                ]);
        }
    }
}
