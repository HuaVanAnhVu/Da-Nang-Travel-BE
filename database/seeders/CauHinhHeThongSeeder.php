<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CauHinhHeThongSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cau_hinh_he_thongs')->insert([
            [
                'khoa_cau_hinh' => 'TOC_DO_XE_MAY',
                'gia_tri'       => '35',
                'mo_ta'         => 'Vận tốc trung bình của xe máy (km/h) cho thuật toán tính lộ trình',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'khoa_cau_hinh' => 'TOC_DO_O_TO',
                'gia_tri'       => '50',
                'mo_ta'         => 'Vận tốc trung bình ô tô (km/h) khi tính thời gian di chuyển',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'khoa_cau_hinh' => 'GIO_AN_TRUA',
                'gia_tri'       => '12:00',
                'mo_ta'         => 'Khung giờ gợi ý dừng chân ăn trưa trong lịch trình',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'khoa_cau_hinh' => 'GIO_AN_TOI',
                'gia_tri'       => '18:30',
                'mo_ta'         => 'Khung giờ gợi ý dừng chân ăn tối và thưởng thức ẩm thực đêm',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'khoa_cau_hinh' => 'TRONG_SO_SO_THICH',
                'gia_tri'       => '0.40',
                'mo_ta'         => 'Hệ số ưu tiên mức độ tương đồng sở thích du khách trong thuật toán gợi ý AI',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'khoa_cau_hinh' => 'THOI_HAN_GIU_CHO_PHUT',
                'gia_tri'       => '60',
                'mo_ta'         => 'Thời gian tối đa giữ chỗ cho đơn tour chưa thanh toán trực tuyến',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'khoa_cau_hinh' => 'TI_LE_HOA_HONG_SAN',
                'gia_tri'       => '0.10',
                'mo_ta'         => 'Tỉ lệ hoa hồng sàn trích từ doanh thu đặt tour của đối tác (10%)',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'khoa_cau_hinh' => 'BAN_KINH_TIM_KIEM_MET',
                'gia_tri'       => '15000',
                'mo_ta'         => 'Bán kính tối đa tìm kiếm các điểm du lịch lân cận (15 km)',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'khoa_cau_hinh' => 'SO_TOUR_TOI_DA_DEXUAT',
                'gia_tri'       => '6',
                'mo_ta'         => 'Số lượng tour gợi ý hiển thị tối đa trên trang chủ khách hàng',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'khoa_cau_hinh' => 'DIEM_UY_TIN_TOI_THIEU',
                'gia_tri'       => '4.0',
                'mo_ta'         => 'Số sao đánh giá tối thiểu để ưu tiên gắn huy hiệu Top Pick',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'khoa_cau_hinh' => 'KHOANG_CACH_CLUSTER_MET',
                'gia_tri'       => '3000',
                'mo_ta'         => 'Khoảng cách gom cụm POI lân cận vào cùng một buổi tham quan (3 km)',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'khoa_cau_hinh' => 'THOI_GIAN_CHECKIN_MAC_DINH_PHUT',
                'gia_tri'       => '45',
                'mo_ta'         => 'Thời gian mặc định dừng tham quan chụp ảnh tại mỗi điểm đến',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }
}
