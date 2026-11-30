<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhGiaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $records = [
            // 1. Đánh giá địa điểm Bà Nà Hills
            [
                'ma_danh_gia'        => 'DG01',
                'ma_nguoi_dung'      => 'ND21', // Nguyễn Văn An
                'ma_dia_diem'        => 'POI01',
                'ma_tour'            => null,
                'so_sao'             => 5,
                'noi_dung'           => 'Cầu Vàng và Làng Pháp rất đẹp, không khí mát mẻ trong lành như trời Âu. Rất đáng trải nghiệm!',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD02', // Lê Thị Kim Ngân (Kiểm duyệt viên)
                'ngay_kiem_duyet'    => $now->copy()->subDays(5),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(6),
                'updated_at'         => $now->copy()->subDays(6),
            ],
            // 2. Đánh giá địa điểm Bán Đảo Sơn Trà
            [
                'ma_danh_gia'        => 'DG02',
                'ma_nguoi_dung'      => 'ND22', // Trần Thị Bình
                'ma_dia_diem'        => 'POI02',
                'ma_tour'            => null,
                'so_sao'             => 5,
                'noi_dung'           => 'Chùa Linh Ứng uy nghiêm, tượng Phật Bà Quan Âm hướng ra biển lớn tuyệt đẹp. Khí hậu mát mẻ, gặp được voọc chà vá chân nâu.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD02',
                'ngay_kiem_duyet'    => $now->copy()->subDays(4),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(5),
                'updated_at'         => $now->copy()->subDays(5),
            ],
            // 3. Đánh giá địa điểm Ngũ Hành Sơn
            [
                'ma_danh_gia'        => 'DG03',
                'ma_nguoi_dung'      => 'ND23', // Hoàng Thu Hà
                'ma_dia_diem'        => 'POI03',
                'ma_tour'            => null,
                'so_sao'             => 4,
                'noi_dung'           => 'Động Huyền Không kỳ vĩ, ánh sáng chiếu từ trần động xuống rất huyền ảo. Nên mang giày thể thao để dễ leo bậc đá.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD02',
                'ngay_kiem_duyet'    => $now->copy()->subDays(3),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(4),
                'updated_at'         => $now->copy()->subDays(4),
            ],
            // 4. Đánh giá địa điểm Cầu Rồng
            [
                'ma_danh_gia'        => 'DG04',
                'ma_nguoi_dung'      => 'ND24', // Đặng Quang Huy
                'ma_dia_diem'        => 'POI04',
                'ma_tour'            => null,
                'so_sao'             => 5,
                'noi_dung'           => 'Xem rồng phun lửa và phun nước tối thứ 7 rất sôi động và mãn nhãn. Không khí bên sông Hàn buổi tối cực kỳ nhộn nhịp.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD02',
                'ngay_kiem_duyet'    => $now->copy()->subDays(2),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(3),
                'updated_at'         => $now->copy()->subDays(3),
            ],
            // 5. Đánh giá địa điểm Chợ Đêm Sơn Trà
            [
                'ma_danh_gia'        => 'DG05',
                'ma_nguoi_dung'      => 'ND25', // Vũ Mai Phương
                'ma_dia_diem'        => 'POI05',
                'ma_tour'            => null,
                'so_sao'             => 4,
                'noi_dung'           => 'Thiên đường ăn vặt với hải sản nướng, ốc hút, bánh tráng kẹp. Giá cả phải chăng, người bán thân thiện.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD02',
                'ngay_kiem_duyet'    => $now->copy()->subDay(),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(2),
                'updated_at'         => $now->copy()->subDays(2),
            ],

            // 6. Đánh giá tour 1
            [
                'ma_danh_gia'        => 'DG06',
                'ma_nguoi_dung'      => 'ND21', // Nguyễn Văn An
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR01',
                'so_sao'             => 5,
                'noi_dung'           => 'Dịch vụ của đối tác Viet Discovery rất tuyệt vời! Xe đón đúng giờ, hướng dẫn viên am hiểu lịch sử, buffet trưa ngon miệng.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01', // Super Admin
                'ngay_kiem_duyet'    => $now->copy()->subDays(8),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(9),
                'updated_at'         => $now->copy()->subDays(9),
            ],
            // 7. Đánh giá tour 2
            [
                'ma_danh_gia'        => 'DG07',
                'ma_nguoi_dung'      => 'ND22', // Trần Thị Bình
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR02',
                'so_sao'             => 5,
                'noi_dung'           => 'Tour nửa ngày rất phù hợp cho gia đình. Khung cảnh bán đảo Sơn Trà tuyệt đẹp, ghé Chùa Linh Ứng cầu an rất thanh tịnh.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(7),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(8),
                'updated_at'         => $now->copy()->subDays(8),
            ],
            // 8. Đánh giá tour 3
            [
                'ma_danh_gia'        => 'DG08',
                'ma_nguoi_dung'      => 'ND23', // Hoàng Thu Hà
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR03',
                'so_sao'             => 5,
                'noi_dung'           => 'Lặn ngắm san hô tại Cù Lao Chàm quá đỉnh! Nước biển trong vắt, cano lướt sóng cảm giác mạnh rất thích.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(6),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(7),
                'updated_at'         => $now->copy()->subDays(7),
            ],
            // 9. Đánh giá tour 4
            [
                'ma_danh_gia'        => 'DG09',
                'ma_nguoi_dung'      => 'ND24', // Đặng Quang Huy
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR04',
                'so_sao'             => 5,
                'noi_dung'           => 'Thả hoa đăng trên sông Hoài Hội An vào ban đêm rất thơ mộng. Hướng dẫn viên chụp ảnh có tâm!',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(5),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(6),
                'updated_at'         => $now->copy()->subDays(6),
            ],
            // 10. Đánh giá tour 5
            [
                'ma_danh_gia'        => 'DG10',
                'ma_nguoi_dung'      => 'ND25', // Vũ Mai Phương
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR05',
                'so_sao'             => 4,
                'noi_dung'           => 'Tìm hiểu làng đá mỹ nghệ Non Nước rất thú vị. Đường lên đỉnh Ngũ Hành Sơn bậc thang hơi dốc nhưng lên ngắm cảnh rất bõ công.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(4),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(5),
                'updated_at'         => $now->copy()->subDays(5),
            ],
            // 11. Đánh giá tour 1 - Đối tác 1 (5 sao)
            [
                'ma_danh_gia'        => 'DG11',
                'ma_nguoi_dung'      => 'ND26',
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR01',
                'so_sao'             => 5,
                'noi_dung'           => 'Cầu Vàng Bà Nà Hills đẹp nghẹt thở! Xe bus đưa đón VIP của Việt Discovery đúng giờ, hướng dẫn viên nhiệt tình.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(3),
                'ly_do_an'           => null,
                'created_at'         => '2026-10-16 19:00:00',
                'updated_at'         => '2026-10-16 19:00:00',
            ],
            // 12. Đánh giá tour 1 - Đối tác 1 (4 sao)
            [
                'ma_danh_gia'        => 'DG12',
                'ma_nguoi_dung'      => 'ND27',
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR01',
                'so_sao'             => 4,
                'noi_dung'           => 'Buffet trưa bốn sao tại Làng Pháp rất ngon, nhiều hải sản tươi. Điểm trừ là cuối tuần hơi đông người xếp hàng cáp treo.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(2),
                'ly_do_an'           => null,
                'created_at'         => '2026-10-26 20:00:00',
                'updated_at'         => '2026-10-26 20:00:00',
            ],
            // 13. Đánh giá tour 11 - Đối tác 1 (5 sao)
            [
                'ma_danh_gia'        => 'DG13',
                'ma_nguoi_dung'      => 'ND28',
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR11',
                'so_sao'             => 5,
                'noi_dung'           => 'Bán đảo Sơn Trà lặn ngắm san hô Bãi Rạng cực mê! Nước biển trong vắt nhìn thấy cả đàn cá bơi quanh.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(2),
                'ly_do_an'           => null,
                'created_at'         => '2026-10-21 17:30:00',
                'updated_at'         => '2026-10-21 17:30:00',
            ],
            // 14. Đánh giá tour 21 - Đối tác 1 (5 sao)
            [
                'ma_danh_gia'        => 'DG14',
                'ma_nguoi_dung'      => 'ND29',
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR21',
                'so_sao'             => 5,
                'noi_dung'           => 'Trực thăng ngắm toàn cảnh Đà Nẵng là trải nghiệm đỉnh cao nhất từng thử! Nhìn Cầu Rồng và vịnh biển từ trên cao đẹp khó tả.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(1),
                'ly_do_an'           => null,
                'created_at'         => '2026-11-10 18:00:00',
                'updated_at'         => '2026-11-10 18:00:00',
            ],
            // 15. Đánh giá tour 22 - Đối tác 1 (5 sao)
            [
                'ma_danh_gia'        => 'DG15',
                'ma_nguoi_dung'      => 'ND30',
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR22',
                'so_sao'             => 5,
                'noi_dung'           => 'Trượt thác Hòa Phú Thành cảm giác mạnh cực đã! Đội ngũ cứu hộ đi kèm rất cẩn thận và chu đáo.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(1),
                'ly_do_an'           => null,
                'created_at'         => '2026-11-11 16:30:00',
                'updated_at'         => '2026-11-11 16:30:00',
            ],
            // 16. Đánh giá tour 1 - Đối tác 1 (3 sao)
            [
                'ma_danh_gia'        => 'DG16',
                'ma_nguoi_dung'      => 'ND21',
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR01',
                'so_sao'             => 3,
                'noi_dung'           => 'Thời tiết trên đỉnh Bà Nà nhiều sương mù nên không chụp được cảnh xa Cầu Vàng, nhưng đồ ăn ngon và dịch vụ tốt.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(1),
                'ly_do_an'           => null,
                'created_at'         => '2026-11-06 18:00:00',
                'updated_at'         => '2026-11-06 18:00:00',
            ],
            // 17. Đánh giá tour 2 - Đối tác 2 (5 sao)
            [
                'ma_danh_gia'        => 'DG17',
                'ma_nguoi_dung'      => 'ND22',
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR02',
                'so_sao'             => 5,
                'noi_dung'           => 'Tour Ngũ Hành Sơn - Hội An của Sài Gòn Tourist chuyên nghiệp. Buổi tối Hội An lung linh đèn lồng rất đẹp.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(2),
                'ly_do_an'           => null,
                'created_at'         => '2026-10-19 10:00:00',
                'updated_at'         => '2026-10-19 10:00:00',
            ],
            // 18. Đánh giá tour 12 - Nghi vấn vi phạm & Bị ẩn (1 sao)
            [
                'ma_danh_gia'        => 'DG18',
                'ma_nguoi_dung'      => 'ND23',
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR12',
                'so_sao'             => 1,
                'noi_dung'           => 'Xe du lịch đón trễ hơn 45 phút, phục vụ thiếu chu đáo, có dấu hiệu lừa đảo phụ thu thêm tiền nước uống.',
                'trang_thai'         => 'bi_an',
                'nguoi_kiem_duyet_id'=> 'AD02',
                'ngay_kiem_duyet'    => $now->copy()->subDays(1),
                'ly_do_an'           => 'Nghi vấn vi phạm tiêu chuẩn cộng đồng, chứa từ khóa nhạy cảm cần đối soát với đối tác lữ hành.',
                'created_at'         => '2026-10-29 09:30:00',
                'updated_at'         => '2026-10-29 09:30:00',
            ],
            // 19. Đánh giá tour 23 - Nghi vấn vi phạm & Bị ẩn (2 sao)
            [
                'ma_danh_gia'        => 'DG19',
                'ma_nguoi_dung'      => 'ND24',
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR23',
                'so_sao'             => 2,
                'noi_dung'           => 'Dịch vụ chưa tương xứng với giá tiền, hướng dẫn viên giải thích qua loa, quảng cáo scam khác xa thực tế.',
                'trang_thai'         => 'bi_an',
                'nguoi_kiem_duyet_id'=> 'AD02',
                'ngay_kiem_duyet'    => $now->copy()->subDays(1),
                'ly_do_an'           => 'Chứa từ khóa nhạy cảm scam, hệ thống tự động gắn cờ và tạm ẩn để thẩm định.',
                'created_at'         => '2026-11-11 17:00:00',
                'updated_at'         => '2026-11-11 17:00:00',
            ],
            // 20. Đánh giá tour 4 - Đối tác 4 (5 sao)
            [
                'ma_danh_gia'        => 'DG20',
                'ma_nguoi_dung'      => 'ND25',
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR04',
                'so_sao'             => 5,
                'noi_dung'           => 'Du thuyền Sông Hàn thoáng mát, ngắm các cây cầu lên đèn rực rỡ, múa Chăm Pa biểu diễn rất cuốn hút.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 'AD01',
                'ngay_kiem_duyet'    => $now->copy()->subDays(1),
                'ly_do_an'           => null,
                'created_at'         => '2026-10-31 22:00:00',
                'updated_at'         => '2026-10-31 22:00:00',
            ],
        ];

        DB::table('danh_gias')->upsert($records, ['ma_danh_gia']);
    }
}
