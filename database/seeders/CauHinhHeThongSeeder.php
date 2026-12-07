<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CauHinhHeThongSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $configs = [
            // Vận tốc di chuyển theo phương tiện (km/h)
            [
                'khoa_cau_hinh' => 'TOC_DO_DI_BO',
                'gia_tri'       => '6',
                'mo_ta'         => 'Vận tốc trung bình khi đi bộ (km/h) cho thuật toán tính lộ trình',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'TOC_DO_XE_MAY',
                'gia_tri'       => '35',
                'mo_ta'         => 'Vận tốc trung bình của xe máy (km/h) cho thuật toán tính lộ trình',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'TOC_DO_O_TO',
                'gia_tri'       => '45',
                'mo_ta'         => 'Vận tốc trung bình ô tô (km/h) khi tính thời gian di chuyển',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            // 5 Trọng số hàm thích nghi (tổng = 1.00)
            [
                'khoa_cau_hinh' => 'TRONG_SO_SO_THICH',
                'gia_tri'       => '0.35',
                'mo_ta'         => 'Trọng số ưu tiên mức độ tương đồng sở thích du khách trong thuật toán AI',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'TRONG_SO_KHOANG_CACH',
                'gia_tri'       => '0.25',
                'mo_ta'         => 'Trọng số tối ưu khoảng cách di chuyển giữa các điểm dừng',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'TRONG_SO_THOI_TIET',
                'gia_tri'       => '0.15',
                'mo_ta'         => 'Trọng số thích ứng thời tiết thực tế theo từng ngày',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'TRONG_SO_CHI_PHI',
                'gia_tri'       => '0.15',
                'mo_ta'         => 'Trọng số tối ưu chi phí theo tổng ngân sách chuyến đi',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'TRONG_SO_DANH_GIA',
                'gia_tri'       => '0.10',
                'mo_ta'         => 'Trọng số điểm đánh giá chất lượng địa điểm từ cộng đồng',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            // 6 Siêu tham số Thuật toán Di truyền (GA)
            [
                'khoa_cau_hinh' => 'GA_QUAN_THE',
                'gia_tri'       => '100',
                'mo_ta'         => 'Quy mô quần thể GA trong mỗi thế hệ',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'GA_SO_THE_HE',
                'gia_tri'       => '250',
                'mo_ta'         => 'Số thế hệ tiến hóa tối đa của thuật toán di truyền GA',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'GA_TI_LE_LAI_GHEP',
                'gia_tri'       => '0.85',
                'mo_ta'         => 'Tỉ lệ lai ghép Order Crossover (OX1)',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'GA_TI_LE_DOT_BIEN',
                'gia_tri'       => '0.08',
                'mo_ta'         => 'Tỉ lệ đột biến hoán đổi/đảo đoạn (Swap/2-Opt Mutation)',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'GA_CHIEN_LUOC',
                'gia_tri'       => 'Tournament Selection',
                'mo_ta'         => 'Chiến lược chọn lọc cá thể cha mẹ GA',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'GA_ELITISM',
                'gia_tri'       => '1',
                'mo_ta'         => 'Bảo toàn cá thể ưu tú qua các thế hệ (1: Bật, 0: Tắt)',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            // Tham số khung giờ & vận hành sàn
            [
                'khoa_cau_hinh' => 'GIO_AN_TRUA',
                'gia_tri'       => '12:00',
                'mo_ta'         => 'Khung giờ gợi ý dừng chân ăn trưa trong lịch trình',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'GIO_AN_TOI',
                'gia_tri'       => '18:30',
                'mo_ta'         => 'Khung giờ gợi ý dừng chân ăn tối và thưởng thức ẩm thực đêm',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'THOI_HAN_GIU_CHO_PHUT',
                'gia_tri'       => '60',
                'mo_ta'         => 'Thời gian tối đa giữ chỗ cho đơn tour chưa thanh toán trực tuyến',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'TI_LE_HOA_HONG_SAN',
                'gia_tri'       => '0.10',
                'mo_ta'         => 'Tỉ lệ hoa hồng sàn trích từ doanh thu đặt tour của đối tác (10%)',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'BAN_KINH_TIM_KIEM_MET',
                'gia_tri'       => '15000',
                'mo_ta'         => 'Bán kính tối đa tìm kiếm các điểm du lịch lân cận (15 km)',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'SO_TOUR_TOI_DA_DEXUAT',
                'gia_tri'       => '6',
                'mo_ta'         => 'Số lượng tour gợi ý hiển thị tối đa trên trang chủ khách hàng',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'DIEM_UY_TIN_TOI_THIEU',
                'gia_tri'       => '4.0',
                'mo_ta'         => 'Số sao đánh giá tối thiểu để ưu tiên gắn huy hiệu Top Pick',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'KHOANG_CACH_CLUSTER_MET',
                'gia_tri'       => '3000',
                'mo_ta'         => 'Khoảng cách gom cụm POI lân cận vào cùng một buổi tham quan (3 km)',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'khoa_cau_hinh' => 'THOI_GIAN_CHECKIN_MAC_DINH_PHUT',
                'gia_tri'       => '45',
                'mo_ta'         => 'Thời gian mặc định dừng tham quan chụp ảnh tại mỗi điểm đến',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        DB::table('cau_hinh_he_thongs')->upsert(
            $configs,
            ['khoa_cau_hinh'],
            ['gia_tri', 'mo_ta', 'updated_at']
        );
    }
}
