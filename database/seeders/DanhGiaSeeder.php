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

        $poiReviewsMeta = [
            // Tham quan, bảo tàng, biển, sinh thái, tâm linh (POI91 - POI108)
            'POI91'  => ['stars' => [5, 5, 5],       'comments' => ['Tư liệu lịch sử Hoàng Sa rất giá trị, trưng bày trang nghiêm và dễ hiểu.', 'Kiến trúc bảo tàng hiện đại, nhân viên thuyết minh nhiệt tình, rất đáng ghé thăm.', 'Không gian sạch đẹp, miễn phí vé vào cổng, phù hợp cho cả gia đình và học sinh.']],
            'POI92'  => ['stars' => [5, 4, 5],       'comments' => ['Bảo tàng trưng bày nhiều cổ vật Phật giáo quý hiếm, không gian thanh tịnh.', 'Vị trí ngay trong khuôn viên chùa Quán Thế Âm, kiến trúc trang nhã.', 'Rất ấn tượng với các pho tượng cổ và nghệ thuật điêu khắc truyền thống.']],
            'POI93'  => ['stars' => [5, 4, 5, 4],    'comments' => ['Bãi đá rêu xanh bình minh đẹp mê ly, nước biển trong mát.', 'Được tìm hiểu thêm về làng nước mắm Nam Ô cổ truyền rất thú vị.', 'Cảnh hoang sơ và yên bình, thích hợp đi dạo sáng sớm chụp ảnh.', 'Đá hơi trơn nếu đi sát mép nước, nhưng khung cảnh rất đáng trải nghiệm.']],
            'POI94'  => ['stars' => [5, 4, 4, 5, 4], 'comments' => ['Suối mát trong veo giữa rừng cây, cuối tuần đi dã ngoại cùng gia đình cực thích.', 'Không khí trong lành, chòi nghỉ ven suối thoải mái.', 'Đồ ăn gà nướng cơm lam ở đây khá ngon, giá hợp lý.', 'Đường đi dễ tìm, phù hợp nhóm bạn tụ tập cuối tuần.', 'Cảnh thiên nhiên hoang sơ, nước suối rất sạch và mát.']],
            'POI95'  => ['stars' => [5, 4, 5],       'comments' => ['Thảo nguyên xanh mướt rất đẹp, cắm trại chiều đón hoàng hôn tuyệt vời.', 'Không gian rộng rãi thoáng mát, phù hợp chụp ảnh ngoại cảnh.', 'Yên bình, tách biệt khói bụi thành phố, thích hợp chèo kayak thư giãn.']],
            'POI96'  => ['stars' => [5, 5, 4],       'comments' => ['Kiến trúc chùa Nam Tông độc đáo giữa lòng Hải Châu, rất thanh tịnh.', 'Khuôn viên nhiều cây xanh, tháp xá lợi trang nghiêm.', 'Bước vào chùa cảm giác nhẹ nhàng, bình yên hẳn.']],
            'POI97'  => ['stars' => [4, 5, 4, 4],    'comments' => ['Công viên rộng rãi, buổi chiều ra đi bộ hóng gió rất mát.', 'Không gian xanh sạch đẹp cho trẻ em vui chơi và người lớn tập thể dục.', 'Hồ nước điều hòa mát mẻ, nhiều cây xanh.', 'Địa điểm thư giãn miễn phí lý tưởng vào sáng sớm hoặc chiều tối.']],
            'POI98'  => ['stars' => [5, 4, 5],       'comments' => ['Nhiều tác phẩm điêu khắc đá Non Nước tinh xảo, giới thiệu lịch sử làng nghề rõ ràng.', 'Không gian trưng bày gọn gàng, mát mẻ, nghệ nhân thân thiện.', 'Rất đáng ghé khi kết hợp tham quan Ngũ Hành Sơn.']],
            'POI99'  => ['stars' => [5, 5, 4, 5],    'comments' => ['Bãi biển Mỹ An cát mịn, sóng vừa phải, nhiều hoạt động thể thao biển sôi động.', 'Bình minh trên biển cực đẹp, khu vực tắm biển sạch sẽ và an toàn.', 'Gần nhiều quán cafe và phố Tây, rất tiện vui chơi cả ngày.', 'Nước biển trong xanh, bãi tắm rộng thoáng không quá chen chúc.']],
            'POI100' => ['stars' => [5, 4, 5],       'comments' => ['Đình làng cổ Túy Loan mang đậm dấu ấn lịch sử, bà con địa phương rất mến khách.', 'Bánh tráng nướng và mì Quảng Túy Loan chuẩn vị quê rất ngon.', 'Không gian làng quê yên bình, phù hợp tìm hiểu văn hóa xứ Quảng.']],
            'POI101' => ['stars' => [5, 5, 4],       'comments' => ['Ngôi cổ tự yên tĩnh ngay trung tâm, kiến trúc truyền thống trang nghiêm.', 'Không gian thanh tịnh để vãn cảnh và cầu bình an.', 'Khuôn viên sạch đẹp, rất dễ tìm đường đến.']],
            'POI102' => ['stars' => [5, 4, 5, 5],    'comments' => ['Show diễn Áo Dài công phu, âm thanh ánh sáng chuyên nghiệp và đầy tự hào văn hóa Việt.', 'Trang phục biểu diễn lộng lẫy, diễn viên duyên dáng.', 'Rất đáng xem vào buổi tối khi ở Đà Nẵng, đặc biệt với khách gia đình.', 'Nhà hát mát mẻ, nội dung truyền tải tinh hoa văn hóa ba miền rất hay.']],
            'POI103' => ['stars' => [5, 4, 5],       'comments' => ['Cầu Thuận Phước về đêm lên đèn cực đẹp, gió vịnh mát rượi.', 'Ngắm hoàng hôn từ góc cầu nhìn ra vịnh Đà Nẵng rất lãng mạn.', 'Kiến trúc cầu treo dây võng ấn tượng, chụp ảnh góc nào cũng đẹp.']],
            'POI104' => ['stars' => [5, 5, 4, 5],    'comments' => ['Cây đa ngàn năm hùng vĩ giữa rừng Sơn Trà, không khí cực kỳ trong lành.', 'Đoạn đường lên cảnh biển núi giao hòa tuyệt đẹp, may mắn còn thấy voọc chà vá.', 'Thiên nhiên nguyên sơ được bảo tồn tốt, rất đáng để khám phá.', 'Nên đi xe số hoặc ô tô cẩn thận đoạn dốc nhưng lên tới nơi rất xứng đáng.']],
            'POI105' => ['stars' => [5, 4, 5],       'comments' => ['Nhiều hiện vật lịch sử chân thực, giúp hiểu thêm về truyền thống hào hùng của Quân khu 5.', 'Khu trưng bày ngoài trời và trong nhà đều được chăm chút sạch đẹp.', 'Giá vé rất rẻ, thích hợp cho khách thích lịch sử và gia đình có trẻ nhỏ.']],
            'POI106' => ['stars' => [4, 5, 4, 5],    'comments' => ['Bãi biển Thanh Bình sóng êm, rất an toàn cho trẻ em và người lớn tuổi tắm biển.', 'Đường biển Nguyễn Tất Thành rộng rãi, buổi chiều đi dạo rất mát.', 'Nhìn thẳng ra vịnh Đà Nẵng và cầu Thuận Phước cực kỳ thoáng đãng.', 'Gần trung tâm, dễ di chuyển và không quá đông đúc.']],
            'POI107' => ['stars' => [5, 5, 4],       'comments' => ['Đón bình minh tại Mũi Nghê là trải nghiệm khó quên khi du lịch Đà Nẵng.', 'Hồ nước tự nhiên trong vắt bên vách đá, cảnh quan hùng vĩ.', 'Cung đường trekking thú vị, phù hợp người yêu thể thao và khám phá.']],
            'POI108' => ['stars' => [5, 4, 5],       'comments' => ['Kiến trúc Tangram đầy màu sắc cực kỳ bắt mắt, chụp ảnh check-in rất đẹp.', 'Không gian rộng rãi, thoáng mát, gần Asia Park nên tiện kết hợp.', 'Các bé rất thích sân chơi ngoài trời và các góc chụp hình sống ảo.']],

            // Ẩm thực sáng, trưa, tối (POI109 - POI128)
            'POI109' => ['stars' => [5, 5, 4, 5],    'comments' => ['Bún chả cá Bà Lữ nước dùng ngọt thanh, chả cá thơm ngon không bị tanh, ăn sáng quá chuẩn.', 'Phục vụ nhanh nhẹn dù buổi sáng rất đông khách.', 'Giá 40k một tô đầy đặn, rau sống tươi sạch.', 'Hương vị chuẩn Đà Nẵng, lần nào ghé thành phố cũng ăn sáng ở đây.']],
            'POI110' => ['stars' => [5, 4, 5],       'comments' => ['Bún mắm nêm Bà Thuyên thịt quay giòn rụm, mắm nêm pha vừa miệng cực cuốn.', 'Quán sạch sẽ, giá bình dân, ăn sáng hay xế đều rất ngon.', 'Nem chả đầy đặn, rau thơm tươi ngon.']],
            'POI111' => ['stars' => [5, 4, 5, 4],    'comments' => ['Mì Quảng Bà Vị đậm đà hương vị truyền thống, sợi mì mềm dai.', 'Tô mì tôm thịt trứng cút chất lượng, bánh tráng nướng giòn rụm.', 'Quán mở từ sáng sớm rất tiện cho lịch trình tham quan.', 'Phục vụ chu đáo, giá cả minh bạch hợp lý.']],
            'POI112' => ['stars' => [4, 5, 4, 5],    'comments' => ['Bánh canh ruộng bình dân mà ngon bất ngờ, cá nướng thơm phức.', 'Bữa sáng nhanh gọn, nóng hổi với mức giá rất mềm.', 'Nước dùng đậm đà, chả cá và trứng cút đầy ắp.', 'Quán nhỏ nhưng gọn gàng, cô chủ thân thiện.']],
            'POI113' => ['stars' => [5, 4, 5],       'comments' => ['Phở Bắc Hải nước dùng trong thanh, thịt bò mềm ngọt chuẩn vị phở Bắc.', 'Quán sáng sủa sạch sẽ ngay trung tâm Hải Châu, rất hợp ăn sáng.', 'Quẩy giòn và nước phở thơm ngon, phục vụ nhanh.']],
            'POI114' => ['stars' => [5, 5, 4],       'comments' => ['Bánh cuốn Tiến Hưng tráng nóng tại chỗ, chả quế và nem thơm ngon.', 'Vị trí gần Chợ Hàn cực kỳ thuận tiện cho bữa sáng trước khi đi chơi.', 'Nước chấm pha khéo, ăn một đĩa là no ấm bụng.']],
            'POI115' => ['stars' => [5, 4, 5, 5],    'comments' => ['Cơm niêu 3 Cá Bống cá kho tộ thấm vị, cơm cháy giòn ngon tuyệt.', 'Không gian máy lạnh mát mẻ, phục vụ bữa trưa gia đình rất chu đáo.', 'Canh chua và rau luộc kho quẹt đều rất vừa miệng.', 'Lên món nhanh, phù hợp tiếp khách hoặc đi cùng người lớn tuổi.']],
            'POI116' => ['stars' => [5, 5, 4],       'comments' => ['Bánh tráng cuốn thịt heo Quán Mậu thịt luộc hai đầu da mềm ngon, mắm nêm đỉnh cao.', 'Rổ rau sống phong phú tươi xanh, phục vụ nhanh nhẹn.', 'Giá cả hợp lý hơn mặt bằng chung mà chất lượng rất ổn định.']],
            'POI117' => ['stars' => [5, 5, 5, 4],    'comments' => ['Nhà hàng Madame Lân không gian sân vườn đèn lồng đẹp xuất sắc bên sông Hàn.', 'Món ăn ba miền trình bày tinh tế, hương vị đậm đà chuẩn vị.', 'Phục vụ chuyên nghiệp, rất thích hợp ăn trưa hoặc tối sang trọng.', 'Đặt bàn trước cuối tuần sẽ có vị trí view đẹp hơn.']],
            'POI118' => ['stars' => [5, 4, 5, 5],    'comments' => ['Bếp Cuốn gần biển Mỹ Khê món nào cũng ngon, mẹt cuốn cực kỳ bắt mắt.', 'Nhân viên nhiệt tình hướng dẫn cách cuốn và pha nước chấm.', 'Không gian trang trí ấm cúng, sạch sẽ, rất hợp cho bữa trưa.', 'Bánh xèo giòn rụm và gỏi cuốn tươi ngon.']],
            'POI119' => ['stars' => [5, 4, 5],       'comments' => ['Cơm Nhà Vui đúng như tên gọi, mâm cơm gia đình ấm áp và ngon miệng.', 'Không gian decor hoài cổ đẹp mắt, điều hòa mát lạnh.', 'Món thịt kho, canh chua và cá chiên mắm xoài rất đưa cơm.']],
            'POI120' => ['stars' => [5, 4, 4, 5],    'comments' => ['Bún thịt nướng Bà Trai thịt ướp thơm lừng, nước tương đậu phộng béo ngậy.', 'Nem lụi nướng than thơm phức, giá bình dân ăn no căng.', 'Phù hợp cho bữa trưa nhanh gọn mà vẫn đậm đặc sản Đà Nẵng.', 'Quán sạch sẽ, ra món rất nhanh.']],
            'POI121' => ['stars' => [5, 4, 5],       'comments' => ['Mì Quảng ếch Bếp Trang trình bày trên mẹt tre độc đáo, thịt ếch chắc ngọt.', 'Vị um nghệ thơm nức mũi, rau sống Trà Quế tươi sạch.', 'Không gian rộng rãi ở trung tâm, phục vụ chu đáo.']],
            'POI122' => ['stars' => [5, 5, 5, 4],    'comments' => ['Hải Sản Mỹ Hạnh hải sản tươi sống loại 1, tôm hùm và cua gạch chắc thịt.', 'View trực diện biển Mỹ Khê lộng gió, phục vụ rất chuyên nghiệp.', 'Giá xứng đáng với chất lượng hải sản tươi ngon và không gian sang trọng.', 'Ăn tối cùng gia đình rất hài lòng từ món khai vị đến lẩu hải sản.']],
            'POI123' => ['stars' => [5, 4, 5, 4],    'comments' => ['Hải Sản Bà Thôi nức tiếng lâu năm, gỏi cá trích và mực nướng sa tế cực ngon.', 'Nằm ngay trung tâm Hải Châu rất tiện đi lại buổi tối.', 'Hải sản tươi, chế biến nhanh, gia vị đậm đà.', 'Giá niêm yết rõ ràng, nhân viên nhanh nhẹn.']],
            'POI124' => ['stars' => [5, 4, 5],       'comments' => ['Hải Sản Lão Đại không gian rộng thoáng, buổi tối nhậu lai rai rất đã.', 'Ốc hương, hàu nướng và ghẹ hấp đều tươi rói, giá hợp lý.', 'Phục vụ nhiệt tình dù quán rất đông khách vào giờ cao điểm.']],
            'POI125' => ['stars' => [5, 5, 4],       'comments' => ['Cua Biển Quán cua gạch đầy thịt, sốt me và rang muối đều rất ngon.', 'Mặt đường Võ Nguyên Giáp dễ tìm, ngắm biển buổi tối rất mát.', 'Chip chip hấp sả ngọt nước, giá cả minh bạch.']],
            'POI126' => ['stars' => [5, 5, 4, 5],    'comments' => ['Nhà hàng Cá Chuồn Cồ sang trọng, các món hải sản chế biến tinh tế đẳng cấp.', 'Không gian yên tĩnh, thích hợp cho bữa tối lãng mạn hoặc gia đình.', 'Cá nướng lá chuối và gỏi hải sản rất ấn tượng.', 'Dịch vụ 5 sao chu đáo từ lúc đón khách.']],
            'POI127' => ['stars' => [5, 4, 5, 5],    'comments' => ['Waterfront Danang view sông Hàn và cầu Rồng tuyệt đẹp vào buổi tối.', 'Bít tết mềm mọng, danh sách đồ uống và cocktail rất phong phú.', 'Không gian Âu - Á thanh lịch, nhạc nền nhẹ nhàng dễ chịu.', 'Rất tuyệt cho buổi tối hẹn hò cặp đôi.']],
            'POI128' => ['stars' => [4, 5, 4, 5],    'comments' => ['Quán nướng lẩu Cậu Ba đồ ăn tẩm ướp ngon, giá sinh viên cực kỳ hợp lý.', 'Lẩu Thái chua cay đậm vị, thịt nướng mềm thơm.', 'Không gian thoáng, tụ tập bạn bè buổi tối rất vui.', 'Nhân viên nướng hỗ trợ nhiệt tình, lên đồ nhanh.']],

            // Giải trí đêm, chợ đêm, bar/pub (POI129 - POI138)
            'POI129' => ['stars' => [5, 4, 5, 4],    'comments' => ['Chợ đêm An Thượng nhộn nhịp, nhiều món ăn đường phố và đồ lưu niệm hay ho.', 'Sát biển Mỹ An nên đi dạo tối rất mát mẻ.', 'Có nhạc sống ngoài trời tạo không khí du lịch quốc tế sôi động.', 'Nhiều lựa chọn ăn vặt và nước uống giá phải chăng.']],
            'POI130' => ['stars' => [5, 4, 5],       'comments' => ['Phố ẩm thực Phạm Hồng Thái thiên đường ăn đêm ngay trung tâm Hải Châu.', 'Mì vịt tiềm, chè và các món xiên nướng mở khuya rất tiện.', 'Không khí sầm uất, giá bình dân hợp túi tiền.']],
            'POI131' => ['stars' => [5, 4, 4, 5],    'comments' => ['Hải sản Bà Cường ngồi ngoài trời ven biển Sơn Trà gió mát lồng lộng.', 'Mực nướng, ốc hương và lẩu hải sản tươi ngon giá bình dân.', 'Nhậu đêm cùng nhóm bạn rất thoải mái.', 'Phục vụ nhanh, không phải chờ lâu.']],
            'POI132' => ['stars' => [4, 5, 4, 4],    'comments' => ['Ốc hút Đĩa Bay là ký ức tuổi trẻ Đà Nẵng, ốc cay thơm sả gừng cực cuốn.', 'Mít trộn, ram cuốn cải và bánh tráng kẹp ăn vặt đêm quá đã.', 'Giá siêu rẻ, không gian ngoài trời thoáng mát.', 'Buổi tối đông vui nhộn nhịp.']],
            'POI133' => ['stars' => [5, 5, 4, 5],    'comments' => ['Brilliant Top Bar tầng 17 ngắm toàn cảnh cầu Rồng và sông Hàn cực kỳ lung linh.', 'Cocktail pha ngon, nhạc acoustic buổi tối rất chill.', 'Không gian sang trọng nhưng ấm cúng, nhân viên lịch sự.', 'Điểm ngắm pháo hoa hoặc cầu Rồng phun lửa lý tưởng từ trên cao.']],
            'POI134' => ['stars' => [5, 4, 5],       'comments' => ['On The Radio ban nhạc live hát cực cháy, không khí sôi động hết nấc.', 'Âm thanh hay, khách giao lưu rất nhiệt tình.', 'Điểm giải trí về đêm lâu đời và chất lượng ở Đà Nẵng.']],
            'POI135' => ['stars' => [5, 4, 5],       'comments' => ['Maia Beach Bar ngồi ngay trên bãi cát Mỹ Khê nghe sóng biển cực chill.', 'Đèn trang trí đẹp, cocktail ngon, phù hợp ngắm biển đêm.', 'Nhạc DJ vừa phải, không gian mở thoáng đãng.']],
            'POI136' => ['stars' => [5, 5, 4, 5],    'comments' => ['Du thuyền Poseidon Cruise sang trọng, ngắm 4 cây cầu sông Hàn về đêm quá đẹp.', 'Tàu chạy êm, có biểu diễn nghệ thuật và xem cầu Rồng phun lửa từ mặt sông.', 'Trải nghiệm buổi tối đáng nhớ cho cả gia đình và cặp đôi.', 'Nhân viên chu đáo, lên tàu đúng giờ.']],
            'POI137' => ['stars' => [5, 4, 5],       'comments' => ['Nghe nhạc acoustic bên cầu Nguyễn Văn Trỗi gió sông Hàn mát rượi.', 'Không gian mở thân thiện, giá nước uống mềm.', 'Cực kỳ thư giãn để kết thúc một ngày tham quan Đà Nẵng.']],
            'POI138' => ['stars' => [4, 5, 4, 5],    'comments' => ['Beer Garden 2 Tháng 9 không gian sân vườn rộng rãi, bia thủ công mát lạnh.', 'Đồ nhắm nướng xiên ngon miệng, nhạc live khuấy động không khí.', 'Phù hợp tụ họp nhóm bạn cuối tuần.', 'Giá cả hợp lý, giữ xe thuận tiện.']],

            // Khách sạn, Hostel, Boutique & Resort DM09 (POI139 - POI150)
            'POI139' => ['stars' => [5, 4, 5],       'comments' => ['Rom Casa Hostel thiết kế container siêu độc đáo, có hồ bơi mini rất xinh.', 'Vị trí ngay phố Tây An Thượng gần biển Mỹ An, giá cực kỳ tiết kiệm.', 'Nhân viên thân thiện, dễ kết bạn với du khách bốn phương.']],
            'POI140' => ['stars' => [5, 4, 4, 5],    'comments' => ['Funtastic Beach Hostel đi bộ 2 phút ra biển Mỹ Khê, phòng sạch sẽ.', 'Giá phòng rất tốt cho khách du lịch bụi hoặc nhóm bạn trẻ.', 'Khu vực chung gọn gàng, wifi mạnh.', 'Gần nhiều quán ăn ngon và cửa hàng tiện lợi.']],
            'POI141' => ['stars' => [5, 4, 5],       'comments' => ['Minh Toàn Galaxy phòng rộng rãi sạch sẽ, mức giá 4 sao rất hợp lý.', 'Gần Asia Park và Helio Center, thuận tiện di chuyển ra sân bay.', 'Bữa sáng buffet đa dạng, nhân viên lễ tân chuyên nghiệp.']],
            'POI142' => ['stars' => [5, 5, 4, 5],    'comments' => ['Peninsula Hotel hồ bơi vô cực tầng thượng nhìn ra bán đảo Sơn Trà tuyệt đẹp.', 'Phòng mới tinh, nội thất sang trọng và cách âm tốt.', 'Bãi biển Mân Thái ngay trước mặt rất yên tĩnh.', 'Dịch vụ chu đáo vượt mong đợi trong tầm giá.']],
            'POI143' => ['stars' => [5, 5, 4],       'comments' => ['Mandila Beach Hotel đối diện biển Mỹ Khê, view biển từ phòng cực kỳ thoáng.', 'Hồ bơi và quầy bar tầng thượng ngắm bình minh rất đẹp.', 'Phòng sạch sẽ thơm tho, nhân viên hỗ trợ nhiệt tình.']],
            'POI144' => ['stars' => [5, 4, 5, 4],    'comments' => ['Mường Thanh Luxury phòng rộng thoáng, phù hợp gia đình có trẻ nhỏ.', 'Vị trí sát biển Mỹ Khê, di chuyển vào trung tâm hay Ngũ Hành Sơn đều tiện.', 'Buffet sáng nhiều món Việt hợp khẩu vị.', 'Hồ bơi sạch đẹp, tầm nhìn tầng cao cực ấn tượng.']],
            'POI145' => ['stars' => [5, 5, 5],       'comments' => ['Belle Maison Parosand dịch vụ rất tinh tế, hồ bơi vô cực view biển xuất sắc.', 'Đối diện Công viên Biển Đông, chỉ cần sang đường là tới bãi tắm.', 'Spa thư giãn và trà chiều miễn phí rất hài lòng.']],
            'POI146' => ['stars' => [5, 4, 5, 5],    'comments' => ['Brilliant Hotel ngay đường Bạch Đằng, ngắm cầu Rồng phun lửa ngay từ phòng.', 'Phòng ốc sang trọng phong cách cổ điển, bữa sáng ngon.', 'Nhân viên cực kỳ thân thiện và chu đáo.', 'Tiện đi bộ dạo sông Hàn, chợ Hàn và bảo tàng Chăm.']],
            'POI147' => ['stars' => [5, 5, 4, 5],    'comments' => ['Risemount Premier Resort thiết kế Santorini trắng xanh chụp ảnh góc nào cũng đẹp.', 'Hồ bơi sạch, không gian nghỉ dưỡng yên tĩnh gần biển Mỹ An.', 'Rất hợp cho cặp đôi và gia đình thích phong cách Địa Trung Hải.', 'Nhân viên nhiệt tình, phòng rộng rãi thoải mái.']],
            'POI148' => ['stars' => [5, 5, 5, 4],    'comments' => ['Chicland Hotel kiến trúc xanh phủ cây độc đáo, bước vào thấy rất thư thái.', 'Hồ bơi vô cực mặt biển Mỹ Khê cực chill, đồ ăn sáng healthy ngon.', 'Phòng thiết kế tối giản tinh tế gần gũi thiên nhiên.', 'Trải nghiệm nghỉ dưỡng chữa lành tuyệt vời.']],
            'POI149' => ['stars' => [5, 5, 5],       'comments' => ['Hilton Da Nang đẳng cấp 5 sao quốc tế ngay cạnh cầu Sông Hàn.', 'Phòng suite rộng rãi view sông và biển đẹp choáng ngợp.', 'Dịch vụ hoàn hảo từ lễ tân, hồ bơi đến nhà hàng The Sail.']],
            'POI150' => ['stars' => [5, 5, 4, 5],    'comments' => ['Meliá Danang Beach Resort bãi biển riêng Non Nước yên bình tuyệt đẹp.', 'Khuôn viên resort xanh mướt với nhiều hồ bơi vô cực đẳng cấp.', 'Rất lý tưởng cho kỳ nghỉ gia đình nhiều thế hệ.', 'Buffet sáng quốc tế phong phú, nhân viên tận tâm.']],
        ];

        $reviewerIds = ['ND21', 'ND22', 'ND23', 'ND24', 'ND25', 'ND26', 'ND27', 'ND28', 'ND29', 'ND30', 'ND31', 'ND32', 'ND33', 'ND34', 'ND35'];
        $dgIndex = 21;
        $poiIndex = 0;

        foreach ($poiReviewsMeta as $poiId => $meta) {
            foreach ($meta['stars'] as $offset => $stars) {
                $reviewer = $reviewerIds[($poiIndex + $offset * 3) % count($reviewerIds)];
                $daysAgo = 1 + (($poiIndex + $offset) % 20);
                $records[] = [
                    'ma_danh_gia'         => 'DG' . str_pad((string) $dgIndex, 2, '0', STR_PAD_LEFT),
                    'ma_nguoi_dung'       => $reviewer,
                    'ma_dia_diem'         => $poiId,
                    'ma_tour'             => null,
                    'so_sao'              => $stars,
                    'noi_dung'            => $meta['comments'][$offset] ?? $meta['comments'][0],
                    'trang_thai'          => 'hien_thi',
                    'nguoi_kiem_duyet_id' => ($dgIndex % 2 === 0) ? 'AD01' : 'AD02',
                    'ngay_kiem_duyet'     => $now->copy()->subDays($daysAgo),
                    'ly_do_an'            => null,
                    'created_at'          => $now->copy()->subDays($daysAgo + 1),
                    'updated_at'          => $now->copy()->subDays($daysAgo + 1),
                ];
                $dgIndex++;
            }
            $poiIndex++;
        }

        // =====================================================================
        // BỔ SUNG ĐÁNH GIÁ 4-5 SAO PHỦ KÍN POI151..POI250 & CÁC TOUR ĐÃ DUYỆT
        // =====================================================================
        $expandedPoiReviews = [
            'POI151' => [
                [5, 'Quần thể đền tháp Thánh Địa Mỹ Sơn giữa thung lũng núi rừng quá đỗi kỳ vĩ và linh thiêng. Kỹ thuật xây gạch không mạch vữa của người Chăm cổ thực sự đáng kinh ngạc!'],
                [5, 'Nên đi vào buổi sáng sớm nắng dịu và nhớ ở lại xem tiết mục múa Chăm Apsara dưới chân tháp cổ, tiếng kèn Saranai và trống Paranưng vang vọng cực kỳ xúc động.'],
                [5, 'Xe điện trung chuyển êm ái xuyên qua rừng xanh mát, hướng dẫn viên thuyết minh lịch sử Ấn Độ giáo Vương quốc Champa rất cuốn hút.'],
            ],
            'POI152' => [
                [5, 'Đảo Cù Lao Chàm nước biển xanh ngọc bích nhìn thấu đáy! Cano lướt sóng từ Cửa Đại ra đảo chỉ 20 phút, lặn ngắm san hô Hòn Dài đẹp mê mẩn.'],
                [5, 'Ấn tượng nhất là ý thức bảo vệ môi trường nói không với túi nilon của người dân trên đảo. Ốc vú nàng nướng và mực một nắng Bãi Ông tươi ngọt tuyệt vời.'],
                [4, 'Giếng cổ Chăm và chùa Hải Tạng rất yên bình, bãi tắm Bãi Chồng sạch mịn, đáng đi nhất mùa hè miền Trung.'],
            ],
            'POI153' => [
                [5, 'VinWonders Nam Hội An rộng mênh mông, trải nghiệm ngồi thuyền River Safari ngắm hươu cao cổ, tê giác và hổ Bengal sát bên mạn thuyền các bé mê tít!'],
                [5, 'Đảo Văn Hóa Dân Gian tái hiện làng nghề truyền thống Bắc - Trung - Nam rất tinh tế, buổi tối xem nhạc nước 3D Mapping hoành tráng mãn nhãn.'],
                [5, 'Công viên nước mát lạnh và khu trò chơi cảm giác mạnh hiện đại, đi chơi nguyên cả ngày vẫn chưa khám phá hết.'],
            ],
            'POI154' => [
                [5, 'Show thực cảnh Ký Ức Hội An xứng danh màn trình diễn ngoài trời đẹp nhất! Hơn 500 diễn viên áo dài bước đi trên con đường ánh sáng giữa sông Hoài khiến mình nổi da gà.'],
                [5, 'Nên vào Công viên Ấn Tượng Hội An từ 16h30 để xem các minishow hấp dẫn trước khi vào khán đài chính lúc 20h00.'],
                [5, 'Âm thanh, ánh sáng và cốt truyện 400 năm thương cảng Faifo được dàn dựng đẳng cấp quốc tế, rất tự hào văn hóa Việt.'],
            ],
            'POI155' => [
                [5, 'Làng gốm Thanh Hà cổ kính bên sông Thu Bồn, được các nghệ nhân tận tay hướng dẫn chuốt gốm trên bàn xoay và tặng con tò he đất nung lưu niệm rất dễ thương.'],
                [4, 'Công viên Đất Nung Thanh Hà trưng bày mô hình kỳ quan thế giới bằng gốm đỏ độc đáo, góc chụp ảnh nào cũng nghệ thuật.'],
            ],
            'POI156' => [
                [5, 'Làng rau Trà Quế xanh mướt mắt và thơm dịu mùi húng quế đặc trưng. Trải nghiệm đội nón lá gánh nước tưới rau và ngâm chân thảo dược cực kỳ thư giãn.'],
                [5, 'Món bánh xèo giòn và tôm thịt tam hữu cuốn rau Trà Quế tươi hái tại vườn ngon khó cưỡng!'],
            ],
            'POI157' => [
                [5, 'Đi đò ngang qua sông sang Làng mộc Kim Bồng yên ả, nghe tiếng đục chạm gỗ lách cách và chiêm ngưỡng bàn tay tài hoa của nghệ nhân đóng thuyền, chạm rồng phượng.'],
                [4, 'Không gian làng quê Cẩm Kim mộc mạc hiền hòa, rất thích hợp đạp xe khám phá buổi sáng.'],
            ],
            'POI158' => [
                [5, 'Bãi biển An Bàng xứng đáng top biển đẹp châu Á, cát trắng mịn thoai thoải và những quán beach club decor mộc mạc cực chill.'],
                [5, 'Tắm biển chiều rồi ngồi uống nước dừa tươi nghe sóng vỗ nhẹ nhàng, không xô bồ chút nào.'],
            ],
            'POI159' => [
                [4, 'Biển Cửa Đại hàng dừa xanh nghiêng bóng rất thơ mộng, hải sản ven biển tươi sống giá cả phải chăng.'],
                [5, 'Đón bình minh ở Cửa Đại nhìn xa xa thấy cụm đảo Cù Lao Chàm ẩn hiện trong sương sớm tuyệt đẹp.'],
            ],
            'POI160' => [
                [5, 'Hội Quán Phúc Kiến nguy nga tráng lệ với cổng tam quan chạm trổ tinh xảo và những vòng nhang lớn treo cao tỏa hương trầm ấm áp.'],
                [5, 'Kiến trúc thờ Thiên Hậu Thánh Mẫu uy nghiêm, là điểm nhấn lộng lẫy nhất trên đường Trần Phú phố cổ Hội An.'],
            ],
            'POI161' => [
                [5, 'Nhà cổ Tấn Ký hơn 200 năm tuổi gìn giữ nguyên vẹn kiến trúc giao thoa Việt - Nhật - Hoa, cột gỗ lim khảm xà cừ hình đàn chim bay đẹp xuất sắc.'],
                [5, 'Thấy vạch đánh dấu các mốc lũ lịch sử trên tường nhà mới càng khâm phục sức sống bền bỉ của phố Hội.'],
            ],
            'POI162' => [
                [5, 'Cổng Trời Đông Giang giữa đại ngàn Trường Sơn mát lạnh quanh năm! Hệ thống thác nước tự nhiên và động Tiên Cung đẹp ngỡ ngàng.'],
                [5, 'Đi cáp treo lên Cầu kính Ngọc Rồng săn biển mây bồng bềnh buổi sáng và tối giao lưu lửa trại múa Tung Tung Da Dá cùng bà con Cơ Tu rất vui.'],
                [4, 'Không khí rừng nguyên sinh trong lành tuyệt đối, khu khách sạn nghỉ dưỡng trên núi tiện nghi sạch đẹp.'],
            ],
            'POI163' => [
                [5, 'Hồ Phú Ninh được ví như Hạ Long thu nhỏ của Quảng Nam, đi thuyền giữa mặt hồ phẳng lặng xanh ngắt và rừng thông rì rào cực kỳ bình yên.'],
                [4, 'Có cả khoáng nóng tự nhiên để ngâm chân thư giãn và trò trượt Zipline qua đảo rất thú vị.'],
            ],
            'POI164' => [
                [5, 'Làng bích họa Tam Thanh rực rỡ sắc màu tái hiện đời sống làng chài ven biển, đặc biệt con đường thuyền thúng vẽ nghệ thuật độc nhất vô nhị.'],
                [4, 'Người dân làng chài hiền hậu mến khách, kết hợp tắm biển Tam Thanh hoang sơ rất tuyệt.'],
            ],
            'POI165' => [
                [5, 'Quần thể Tượng đài Mẹ Việt Nam Anh Hùng tại núi Cấm quá đỗi uy nghiêm, đồ sộ và xúc động. Không gian bảo tàng bên trong lòng tượng trưng bày rất trang trọng.'],
                [5, 'Điểm đến giáo dục truyền thống uống nước nhớ nguồn đầy ý nghĩa khi ghé thăm Tam Kỳ - Quảng Nam.'],
            ],
            'POI166' => [
                [5, 'Làng cổ Lộc Yên đẹp như bức tranh thủy mặc với những con ngõ đá xếp thủ công phủ rêu xanh mướt và những nếp nhà gỗ mít trăm năm tuổi.'],
                [5, 'Mùa trái cây vườn Lộc Yên trĩu quả bòn bon, măng cụt ngọt lịm, không khí thanh bình tách biệt hẳn phố thị.'],
            ],
            'POI167' => [
                [5, 'Đứng trên Hải Vân Quan sau trùng tu mới thấu hiểu danh xưng Thiên hạ đệ nhất hùng quan! Một bên là vịnh Đà Nẵng, một bên là đầm Lập An và đèo Hải Vân uốn lượn trong mây.'],
                [5, 'Di tích cửa ải thời Trần - Nguyễn uy phong lẫm liệt, gió biển thổi mát rượi và tầm nhìn 360 độ ngoạn mục.'],
            ],
            'POI168' => [
                [5, 'Vịnh biển Lăng Cô nước trong xanh ôm lấy dải cát trắng mịn, kế bên là Đầm Lập An có con đường rẽ nước chụp ảnh phản chiếu dãy Bạch Mã đẹp như tranh vẽ.'],
                [5, 'Hoàng hôn buông xuống mặt đầm Lập An tím hồng lãng mạn vô cùng, hàu sữa Lăng Cô tươi béo cực ngon.'],
            ],
            'POI169' => [
                [5, 'Trekking Vườn Quốc Gia Bạch Mã qua Ngũ Hồ nước mát lạnh như băng và đứng trước Thác Đỗ Quyên cao 300m tung bọt trắng xóa thật sự choáng ngợp!'],
                [5, 'Trên đỉnh Hải Vọng Đài mây bay ngang người, nhìn trọn vẹn vịnh Lăng Cô, hồ Truồi và biển Cảnh Dương từ độ cao 1.450m.'],
            ],
            'POI170' => [
                [5, 'Ngồi thuyền vượt làn nước xanh biếc Hồ Truồi sang Thiền Viện Trúc Lâm Bạch Mã cảm giác tâm hồn tĩnh tại lạ thường, tiếng chuông chùa ngân vang giữa núi rừng.'],
                [5, 'Tượng Phật Thích Ca ngồi thiền trên đồi giữa hồ uy nghiêm, cảnh sắc non nước hữu tình tựa chốn bồng lai.'],
            ],
            'POI171' => [
                [5, 'Hội Quán Quảng Đông nổi bật với đài phun nước hình rồng uốn lượn và pho tượng Quan Công uy nghiêm, kiến trúc đá chạm khắc rất tinh tế.'],
                [4, 'Nằm ngay gần Chùa Cầu nên rất thuận tiện ghé thăm và tìm hiểu tín ngưỡng thương nhân Hoa kiều xưa.'],
            ],
            'POI172' => [
                [5, 'Hội Quán Triều Châu gây ấn tượng mạnh với nghệ thuật đắp nổi sành sứ tinh xảo trên mái và tường mặt tiền, từng chi tiết hoa điểu đều sống động.'],
                [5, 'Không gian cổ kính trầm mặc, ít ồn ào nên chiêm ngưỡng kiến trúc rất trọn vẹn.'],
            ],
            'POI173' => [
                [5, 'Hội Quán Hải Nam trang nghiêm với gian thờ khảm vàng lộng lẫy, nơi tưởng niệm 108 thương nhân Quỳnh Phủ giàu giá trị lịch sử.'],
                [4, 'Khuôn viên thoáng đãng trên đường Trần Phú, kiến trúc truyền thống được bảo tồn rất tốt.'],
            ],
            'POI174' => [
                [5, 'Nhà cổ Phùng Hưng có gác gỗ cao rộng và hệ thống cửa chớp thoáng mát, bác chủ nhà thuyết minh về giao thương tơ lụa quế trầm xưa rất hay.'],
                [5, 'Kiến trúc bốn mái giao hòa phong cách Nhật - Hoa - Việt vô cùng bề thế và độc đáo.'],
            ],
            'POI175' => [
                [5, 'Nhà cổ Quân Thắng chạm khắc gỗ Kim Bồng tinh xảo đến từng thanh xà, còn được thưởng thức bánh hoa hồng trắng làm thủ công ngay tại nhà!'],
                [5, 'Ngôi nhà giữ nguyên nếp sinh hoạt truyền thống nhiều đời của gia tộc thương nhân phố Hội.'],
            ],
            'POI176' => [
                [5, 'Nhà cổ Đức An mang đậm dấu ấn lịch sử yêu nước gắn liền hiệu sách cổ và phong trào Duy Tân tại Hội An.'],
                [4, 'Không gian mộc mạc, yên tĩnh với sân giếng trời đón nắng rất thơ.'],
            ],
            'POI177' => [
                [5, 'Bảo tàng Văn hóa Sa Huỳnh trưng bày bộ sưu tập mộ chum và trang sức mã não hơn 2.000 năm tuổi cực kỳ quý hiếm.'],
                [4, 'Tư liệu khoa học rõ ràng giúp hiểu sâu về cư dân cổ đầu tiên của vùng đất Hội An.'],
            ],
            'POI178' => [
                [5, 'Bảo tàng Gốm sứ Mậu dịch tái hiện con đường tơ lụa trên biển qua hàng trăm hiện vật gốm Hizen Nhật Bản, Chu Đậu Việt Nam và gốm Hoa cổ.'],
                [5, 'Ngôi nhà gỗ hai tầng kiểu truyền thống có giếng trời nhìn xuống rất đẹp.'],
            ],
            'POI179' => [
                [5, 'Bảo tàng Văn hóa Dân gian Hội An rộng nhất phố cổ, trưng bày sống động nghệ thuật hát bội, bài chòi, múa thiên cẩu và ngư cụ cổ truyền.'],
                [4, 'Có biểu diễn trình diễn nghề thủ công truyền thống rất cuốn hút du khách.'],
            ],
            'POI180' => [
                [5, 'Bảo tàng Nghề Y truyền thống thoang thoảng mùi thảo mộc dễ chịu, tái hiện tiệm thuốc Bắc cổ phố Hội với dụng cụ bào chế thuốc xưa thú vị.'],
                [4, 'Kiến trúc nhà gỗ nhiều gian nối tiếp rất đáng khám phá bằng tấm vé tham quan phố cổ.'],
            ],
            'POI181' => [
                [5, 'Chùa Cầu Lai Viễn Kiều là linh hồn của Hội An! Sau đợt trùng tu tỉ mỉ, cây cầu gỗ hơn 400 năm tuổi vừa vững chãi vừa giữ trọn nét cổ kính trầm mặc.'],
                [5, 'Buổi tối Chùa Cầu lên đèn phản chiếu xuống dòng nước lung linh đẹp như tranh cổ tích.'],
            ],
            'POI182' => [
                [5, 'Chùa Ông (Quan Công Miếu) uy nghiêm rực rỡ sắc đỏ vàng, hậu sảnh có hồ rùa và không gian tĩnh mặc linh thiêng giữa lòng phố Hội.'],
                [5, 'Các bức hoành phi câu đối cổ hàng trăm năm được bảo quản cực kỳ nguyên vẹn.'],
            ],
            'POI183' => [
                [5, 'Chùa Chúc Thánh là ngôi cổ tự lâu đời nhất Hội An, tháp mộ cổ rêu phong dưới tán cây đại thụ mang lại cảm giác bình an thanh tịnh sâu sắc.'],
                [5, 'Kiến trúc thiền phái Lâm Tế Chúc Thánh độc đáo, yên tĩnh tách khỏi khu phố đông người.'],
            ],
            'POI184' => [
                [5, 'Chợ đêm Nguyễn Hoàng rực rỡ hàng trăm chiếc đèn lồng đủ sắc màu, chụp ảnh buổi tối đẹp mê hồn!'],
                [4, 'Nhiều quầy tò he, quạt lụa lưu niệm và chè mè đen, bánh xoài Hội An ngon rẻ.'],
            ],
            'POI185' => [
                [5, 'Ngồi thuyền gỗ chèo tay từ Bến thuyền sông Hoài và thả chiếc đèn hoa đăng nhỏ ước nguyện bình an là khoảnh khắc lãng mạn nhất ở Hội An!'],
                [5, 'Các cô chú lái đò mộc mạc thân thiện, gió sông mát rượi ngắm hai bờ phố cổ rực sáng đèn lồng.'],
            ],
            'POI186' => [
                [5, 'Lò gạch cũ Duy Vinh nằm giữa cánh đồng lúa xanh rì với cầu tre uốn lượn, lên bậc thang gạch uống ly cà phê ngắm bình minh đẹp xuất thần!'],
                [4, 'Chỉ cách phố cổ tầm 15 phút chạy xe mà khung cảnh đồng quê thanh bình tuyệt đối.'],
            ],
            'POI187' => [
                [5, 'Nên ghé Bảo tàng Văn hóa Champa Mỹ Sơn ngay đầu cổng trước khi vào thung lũng tháp để nắm rõ niên đại và ý nghĩa các phù điêu thần Shiva, Vishnu.'],
                [5, 'Không gian trưng bày mát mẻ, nhiều bia ký chữ Phạn và điêu khắc sa thạch bảo quản rất tốt.'],
            ],
            'POI188' => [
                [5, 'Bãi biển Hà My hoang sơ yên ả đúng chuẩn nghỉ dưỡng, cát trắng sạch tinh và rặng dừa xanh mướt không hề đông đúc.'],
                [5, 'Nước biển trong vắt sóng êm, nằm nghe tiếng biển vỗ cả buổi chiều cực kỳ thư thái.'],
            ],
            'POI189' => [
                [5, 'Làng đúc đồng Phước Kiều hơn 400 năm vang tiếng chiêng đồng trầm hùng, được tận mắt xem lò đúc thủ công và nghe âm vang cồng chiêng xứ Quảng rất ấn tượng.'],
                [4, 'Nhiều sản phẩm chuông đồng, tượng đồng và quà lưu niệm tinh xảo nằm ngay sát quốc lộ thuận tiện ghé thăm.'],
            ],
            'POI190' => [
                [5, 'Dinh trấn Thanh Chiêm là địa chỉ lịch sử đặc biệt — cái nôi phôi thai chữ Quốc ngữ đầu thế kỷ XVII và kinh đô cổ xứ Đàng Trong.'],
                [4, 'Khu bia tưởng niệm trang trọng, giúp du khách hiểu thêm bề dày văn hiến vùng đất Điện Bàn - Quảng Nam.'],
            ],
            'POI191' => [
                [5, 'Đồi chè Đông Giang trải dài xanh ngút ngàn như tấm thảm nhung dưới làn sương sớm, đứng góc nào chụp hình cũng trong trẻo thơ mộng!'],
                [5, 'Không khí vùng cao mát lành thơm mùi lá chè non, ghé trên cung đường đi Cổng Trời Đông Giang cực tiện.'],
            ],
            'POI192' => [
                [5, 'Đỉnh Quế Tây Giang ở độ cao 1.369m săn biển mây cuồn cuộn đẹp không kém Tây Bắc! Cung đường rừng Pơ mu di sản hùng vĩ vô cùng.'],
                [5, 'Trải nghiệm văn hóa bản làng Cơ Tu nguyên bản và thưởng thức rượu cần, thịt nướng ống tre khó quên.'],
            ],
            'POI193' => [
                [5, 'Thác Grăng 3 tầng tung bọt trắng xóa giữa rừng nguyên sinh Nam Giang mát lạnh sảng khoái, thiên nhiên hoang sơ quyến rũ.'],
                [4, 'Đường trekking qua tán rừng rợp bóng cây, thích hợp cho những ai mê du lịch khám phá sinh thái.'],
            ],
            'POI194' => [
                [5, 'Làng cổ Đại Bình bên dòng Thu Bồn trù phú như miệt vườn Nam Bộ thu nhỏ giữa lòng xứ Quảng với bưởi trụ, sầu riêng, măng cụt sai trĩu.'],
                [5, 'Bà con trong làng hiền hậu hiếu khách, đi dạo dưới hàng chè tàu cắt tỉa thẳng tắp rất bình yên.'],
            ],
            'POI195' => [
                [5, 'Ghềnh đá Bàn Than với những vách đá đen xếp tầng kỳ vĩ ôm lấy làn nước biển xanh ngọc đảo Tam Hải, vẻ đẹp địa chất độc đáo hiếm thấy!'],
                [5, 'Đi phà sang xã đảo Tam Hải ăn hải sản tươi rói và ngắm rặng dừa cổ thụ thật sự đáng giá.'],
            ],
            'POI196' => [
                [5, 'Địa đạo Kỳ Anh dài hàng chục cây số dưới lòng đất cát trắng Tam Kỳ khiến mình vô cùng khâm phục ý chí quật cường của quân dân xứ Quảng.'],
                [5, 'Thuyết minh viên địa phương kể chuyện chân thực xúc động, xuống hầm trải nghiệm rất an toàn và mát.'],
            ],
            'POI197' => [
                [4, 'Bãi biển Bình Minh hoang sơ mộc mạc, buổi sáng sớm xem ngư dân kéo lưới và mua mực tươi rói ngay trên bãi cát cực thích.'],
                [5, 'Món mực cơm hấp gừng ở biển Bình Minh giòn ngọt trứ danh không nơi nào sánh bằng!'],
            ],
            'POI198' => [
                [5, 'Suối Khe Lim nước chảy róc rách qua những tảng đá lớn mát rượi, không gian rừng cây Đại Lộc xanh trong rất hợp picnic cuối tuần.'],
                [4, 'Cảnh sắc tự nhiên sạch thoáng, mang theo đồ nướng dã ngoại bên bờ suối rất tuyệt.'],
            ],
            'POI199' => [
                [5, 'Suối Tiên Quế Sơn với 12 tầng thác nối tiếp nhau giữa vách đá và rừng xanh hùng vĩ, tắm hồ nước tự nhiên mát lạnh tan biến mọi mệt mỏi.'],
                [4, 'Đường lên các tầng thác trên có bậc đá rêu phong đẹp hoang sơ, nên đi giày bám tốt.'],
            ],
            'POI200' => [
                [5, 'Mặt hồ Sông Tranh Bắc Trà My mênh mông xanh biếc soi bóng núi đồi trùng điệp, đi thuyền ngắm cảnh vùng cao thanh bình tuyệt đẹp.'],
                [4, 'Kết hợp tìm hiểu vùng quế Trà My nổi tiếng và văn hóa đồng bào Ca Dong, Cor rất thú vị.'],
            ],
            'POI201' => [
                [5, 'Ngồi thuyền ngược thượng nguồn Thu Bồn qua hai vách đá dựng đứng Hòn Kẽm Đá Dừng sừng sững giữa trời mây đúng như câu ca dao xứ Quảng!'],
                [5, 'Non nước hùng vĩ hữu tình, sương giăng mặt sông buổi sớm đẹp như chốn tiên cảnh.'],
            ],
            'POI202' => [
                [5, 'Đại Nội Kinh Thành Huế uy nghi tráng lệ! Điện Thái Hòa và Ngọ Môn sau trùng tu lộng lẫy vàng son, đi bộ cả buổi vẫn mê mẩn từng nét chạm rồng phượng.'],
                [5, 'Thuê cổ phục Nhật Bình chụp ảnh ở hành lang Tử Cấm Thành và Trường Sanh Cung lên hình xuất sắc.'],
            ],
            'POI203' => [
                [5, 'Chùa Thiên Mụ cổ kính bên dòng sông Hương thơ mộng, tháp Phước Duyên 7 tầng uy nghiêm giữa tiếng chuông chùa và rừng thông tĩnh lặng.'],
                [5, 'Ngắm hoàng hôn trên sông Hương từ bến thuyền trước cổng chùa đẹp nao lòng.'],
            ],
            'POI204' => [
                [5, 'Lăng Khải Định là đỉnh cao nghệ thuật khảm sành sứ và thủy tinh màu! Cung Thiên Định lộng lẫy đến từng tấc tường và bức bích họa Cửu Long Ẩn Vân trên trần.'],
                [5, 'Kiến trúc giao thoa Á - Âu độc nhất vô nhị trong hệ thống lăng tẩm triều Nguyễn.'],
            ],
            'POI205' => [
                [5, 'Suối Mơ Lăng Cô nằm ngay dưới chân đèo Hải Vân và núi Bạch Mã, thác nước trong vắt mát lạnh cùng chòi tre nghỉ trưa ăn gà nướng cực ngon.'],
                [4, 'Điểm dừng chân giải nhiệt mùa hè lý tưởng cho cả gia đình trên cung đường Đà Nẵng - Lăng Cô.'],
            ],
            'POI206' => [
                [5, 'Bãi biển Cảnh Dương hình vòng cung tuyệt đẹp với rừng dương xanh rì sát biển, khu cắm trại đêm đốt lửa trại đón bình minh cực chill!'],
                [5, 'Cát mịn sóng êm, bánh ép và ghẹ hấp Chân Mây ngon rẻ bất ngờ.'],
            ],
            'POI207' => [
                [5, 'Làng văn hóa Cơ Tu Tà Lang - Giàn Bí ở Hòa Bắc giữ trọn nhà Gươl truyền thống, bà con mến khách mời thưởng thức cơm lam, thịt nướng và dệt thổ cẩm.'],
                [4, 'Thung lũng sông Cu Đê xanh mướt bao quanh bản làng, rất hợp du lịch cộng đồng bền vững.'],
            ],
            'POI208' => [
                [5, 'Mùa cỏ lau nở trắng xóa cả cánh đồng Hòa Liên dưới nắng chiều hoàng hôn lên ảnh đẹp tựa phim điện ảnh!'],
                [4, 'Không gian ngoại ô thoáng rộng lộng gió, chiều cuối tuần ra chụp ảnh hóng mát rất thích.'],
            ],
            'POI209' => [
                [5, 'Bãi Đá Obama nước biển trong veo như pha lê, cầu gỗ dẫn ra những ghềnh đá đen chụp ảnh cưới và lặn ngắm san hô nông cực đẹp.'],
                [5, 'Có dịch vụ thuê chòi gỗ và mô tô nước sôi động dưới chân bán đảo Sơn Trà.'],
            ],
            'POI210' => [
                [5, 'Bãi Bụt nép mình dưới chân Chùa Linh Ứng giao hòa giữa rừng già và biển xanh, sóng êm và không gian cực kỳ yên tĩnh thư thái.'],
                [4, 'Điểm dã ngoại câu cá và ngắm toàn cảnh bờ biển Đà Nẵng hình cánh cung rất đẹp.'],
            ],
            'POI211' => [
                [5, 'Động Âm Phủ dưới chân núi Thủy Sơn huyền bí với nhũ đá tự nhiên và hành trình tái hiện luật nhân quả hướng thiện đầy ý nghĩa.'],
                [4, 'Bên trong hang đá mát lạnh tự nhiên, lối đi chiếu sáng nghệ thuật dễ di chuyển.'],
            ],
            'POI212' => [
                [5, 'Nghĩa Trủng Hòa Vang trang nghiêm tĩnh mặc, nơi an nghỉ của hàng nghìn nghĩa sĩ hy sinh buổi đầu chống Pháp giữ thành Đà Nẵng 1858.'],
                [5, 'Di tích lịch sử cấp quốc gia giàu giá trị tri ân tiền nhân ngay quận Cẩm Lệ.'],
            ],
            'POI213' => [
                [5, 'Thư viện Khoa học Tổng hợp Đà Nẵng có khuôn viên cây xanh cổ thụ và kiến trúc Pháp thanh lịch nhìn thẳng ra bờ sông Hàn lộng gió.'],
                [4, 'Không gian đọc sách yên tĩnh, hiện đại kết hợp quán cà phê sân vườn rất dễ chịu.'],
            ],
            'POI214' => [
                [5, 'Hầm rượu cổ Debay xuyên sâu vào lòng núi Bà Nà từ năm 1923 luôn mát lạnh 16-20 độ, thưởng thức ly vang nóng kèm thịt nướng giữa sương mù cực chuẩn!'],
                [5, 'Kiến trúc vòm đá cổ của người Pháp được bảo tồn nguyên vẹn, lối ra dẫn thẳng tới vườn hoa rực rỡ.'],
            ],
            'POI215' => [
                [5, 'Vườn hoa Le Jardin D\'Amour 9 khu vườn mang 9 chủ đề lãng mạn rực rỡ cẩm tú cầu, oải hương và tulip khoe sắc giữa mây ngàn Bà Nà.'],
                [5, 'Góc nào giơ máy lên cũng có ngay bức ảnh châu Âu cổ tích tuyệt đẹp!'],
            ],
            'POI216' => [
                [5, 'Chùa Linh Ứng trên đỉnh Bà Nà ẩn hiện trong mây trắng bồng bềnh, đại tượng Phật Thích Ca cao 27m uy nghiêm tạo cảm giác thanh tịnh thoát tục.'],
                [5, 'Đứng từ sân chùa phóng tầm mắt nhìn cánh rừng nguyên sinh Núi Chúa bát ngát thật bình an.'],
            ],
            'POI217' => [
                [5, 'Quảng trường Làng Pháp nhộn nhịp lễ hội đường phố châu Âu và khu trò chơi trong nhà Fantasy Park rộng lớn có máng trượt siêu tốc cực vui!'],
                [5, 'Những tòa lâu đài chóp nhọn cổ kính giữa màn sương nhẹ khiến cứ ngỡ đang dạo bước ở nước Pháp thực thụ.'],
            ],
            'POI218' => [
                [5, 'Bến du thuyền DHC Marina với tượng Cá Chép Hóa Rồng phun nước cạnh Cầu Tình Yêu ổ khóa là tọa độ check-in lãng mạn bậc nhất bờ Đông sông Hàn!'],
                [4, 'Buổi tối đứng đây xem Cầu Rồng phun lửa trực diện góc nhìn cực kỳ trọn vẹn.'],
            ],
            'POI219' => [
                [5, 'Nhà trưng bày Văn hóa Biển Mân Thái lưu giữ thuyền thúng cổ, lưới đánh cá và ký ức làng chài trăm năm bên bờ biển Sơn Trà rất sinh động.'],
                [4, 'Kết hợp đi dạo chợ cá gỗ Mân Thái lúc rạng đông ngay sát bên sẽ là trải nghiệm khó quên.'],
            ],
            'POI220' => [
                [5, 'Đồi thông Bồ Bồ xanh mát rì rào gió thổi được ví như Đà Lạt thu nhỏ ngoại ô Đà Nẵng, dựng lều cắm trại chiều cuối tuần cực chill.'],
                [4, 'Đường đi dễ dàng chỉ 25 phút từ trung tâm thành phố, không gian thoáng đãng trong lành.'],
            ],
            'POI221' => [
                [5, 'Đình Thần Nông và giếng cổ Chăm ở Quá Giáng rêu phong trầm mặc, giữ trọn hồn cốt làng quê Hòa Vang xưa.'],
                [4, 'Nước giếng cổ quanh năm trong vắt, kiến trúc đình làng chạm gỗ truyền thống rất đẹp.'],
            ],
            'POI222' => [
                [4, 'Thác Khe Răm Hòa Bắc nước suối rừng mát lạnh trong veo, cung trekking nhẹ nhàng dưới tán rừng xanh mướt.'],
                [5, 'Điểm trốn nắng mùa hè tuyệt vời cho những ai yêu thích thiên nhiên nguyên sơ.'],
            ],
            'POI223' => [
                [5, 'Trải nghiệm tự tay làm tranh cát biển Đà Nẵng và tô màu gốm thủ công tại xưởng An Hải rất sáng tạo, nhân viên hướng dẫn tận tình.'],
                [5, 'Món quà lưu niệm tự làm mang về vừa độc đáo vừa ý nghĩa sau chuyến du lịch.'],
            ],
            'POI224' => [
                [5, 'Vườn hoa cẩm tú cầu Hòa Ninh nở rộ dưới chân núi Bà Nà mát mẻ, lên hình lung linh thơ mộng.'],
                [4, 'Tiện ghé check-in trên cung đường đi Bà Nà Hills hoặc Núi Thần Tài.'],
            ],
            'POI225' => [
                [5, 'Chèo kayak trên dòng sông Cu Đê êm ả lúc hoàng hôn nhìn dãy núi Trường Sơn phía xa là trải nghiệm thư giãn tuyệt vời!'],
                [4, 'Trang bị áo phao đầy đủ, mặt sông lặng sóng phù hợp cả người mới bắt đầu.'],
            ],

            // Ẩm thực đặc sản Hội An - Quảng Nam - Lăng Cô - Huế (POI226 - POI237)
            'POI226' => [
                [5, 'Cơm gà Bà Buội phố Phan Chu Trinh danh bất hư truyền! Hạt cơm nấu nước luộc gà vàng ươm dẻo thơm, thịt gà ta xé chắc ngọt trộn rau răm hành tây cực bắt vị.'],
                [5, 'Chén súp lòng gà và đu đủ chua ăn kèm làm món cơm gà Hội An tròn vị hoàn hảo.'],
            ],
            'POI227' => [
                [5, 'Bánh mì Phượng vỏ giòn tan nóng hổi, phần nhân pate gan béo ngậy hòa quyện thịt xá xíu, chả lụa và nước sốt gia truyền xứng danh bánh mì ngon nhất thế giới!'],
                [5, 'Dù đông khách xếp hàng nhưng các cô làm bánh thoăn thoắt chỉ vài phút là có ổ bánh mì đầy ắp.'],
            ],
            'POI228' => [
                [5, 'Cao lầu Không Gian Xanh chuẩn vị Hội An với sợi mì vàng dai đặc trưng, thịt xá xíu đậm đà, tóp mỡ da heo giòn rụm và rau sống Trà Quế thơm lừng.'],
                [4, 'Không gian nhà gỗ cổ thoáng mát giữa phố cổ, giá hợp lý và phục vụ nhanh nhẹn.'],
            ],
            'POI229' => [
                [5, 'Đi bộ phố cổ nắng ấm mà cầm trên tay ly Nước Mót thảo mộc sả chanh quế kim ngân hoa điểm cánh sen hồng thanh mát giải nhiệt tuyệt vời!'],
                [5, 'Quầy trà thảo mộc bày trí hoa sen cổ truyền trên đường Trần Phú siêu xinh, hương vị ngọt dịu tốt cho sức khỏe.'],
            ],
            'POI230' => [
                [5, 'Sân thượng tầng 3 Faifo Coffee là góc ngắm biển mái ngói âm dương rêu phong và tường vàng phố cổ Hội An đẹp nhất!'],
                [5, 'Cà phê dừa béo thơm, nên lên tầm 16h30 chiều để đón nắng hoàng hôn nhuộm vàng cả khu phố cổ.'],
            ],
            'POI231' => [
                [5, 'Reaching Out Tea House là trải nghiệm lắng đọng đáng nhớ nhất phố Hội — thưởng trà ô long và bánh đậu xanh trong không gian tĩnh lặng tuyệt đối đầy tinh tế.'],
                [5, 'Các bạn nhân viên khiếm thính phục vụ bằng nụ cười hiền hậu và sự chu đáo khiến ai ghé thăm cũng ấm lòng.'],
            ],
            'POI232' => [
                [5, 'Bê thui Cầu Mống Bà Ngọc thịt bê chín tái hồng hào mềm ngọt, lớp da vàng trong giòn sần sật cuốn bánh tráng nhỏ với rau thơm và mắm cái cá cơm ngon xuất sắc!'],
                [5, 'Đặc sản trứ danh đất Quảng trên đường từ Đà Nẵng đi Hội An - Mỹ Sơn nhất định phải ghé thưởng thức.'],
            ],
            'POI233' => [
                [5, 'Mì Quảng Phú Chiêm sợi mì tráng mỏng từ gạo quê dẻo thơm, nước nhưn tôm đồng thịt ba chỉ sánh đỏ đậm đà ăn kèm bánh tráng nướng giòn tan!'],
                [5, 'Hương vị mộc mạc nguyên bản của làng Phú Chiêm Điện Bàn khiến thực khách nhớ mãi.'],
            ],
            'POI234' => [
                [5, 'Nhà hàng Hải Sản Bé Đen ngay chân đèo Hải Vân sát đầm Lập An, hàu sữa nướng mỡ hành, tôm hùm baby và cá dìa hấp tươi sống ngọt lịm!'],
                [5, 'Vừa thưởng thức hải sản vừa ngắm mặt nước đầm Lập An xanh ngắt, giá niêm yết cực kỳ hợp lý.'],
            ],
            'POI235' => [
                [5, 'Qua cầu Cẩm Nam ăn đĩa hến xào xúc bánh đập giòn rụm chấm mắm nêm cay nồng kèm chè bắp ngọt thanh mới đúng điệu dân sành ăn Hội An!'],
                [4, 'Giá bình dân siêu rẻ bên bờ sông Thu Bồn mát mẻ.'],
            ],
            'POI236' => [
                [5, 'Cơm gà Xí đường Nguyễn Công Trứ là địa chỉ ruột của người dân Hội An, đùi gà ta da giòn thịt mềm thấm gia vị và giá cực kỳ mềm!'],
                [5, 'Nước trộn gỏi gà chua ngọt vừa vặn, ăn một dĩa vẫn thòm thèm muốn gọi thêm.'],
            ],
            'POI237' => [
                [5, 'Bún bò Huế Mệ Kéo hơn 70 năm tuổi bên cầu Gia Hội, nồi nước lèo thơm nồng sả ruốc Huế truyền thống cùng miếng thịt ba chỉ, chả cua béo ngậy khó quên!'],
                [5, 'Bữa sáng chuẩn vị Cố đô đậm đà cay xuýt xoa rất đáng trải nghiệm.'],
            ],

            // Resort & Khách sạn nghỉ dưỡng Hội An - Nam Hội An - Lăng Cô - Huế - Mỹ Sơn (POI238 - POI250)
            'POI238' => [
                [5, 'Anantara Hoi An Resort nằm ngay bên bờ sông Thu Bồn yên bình, kiến trúc thuộc địa Pháp pha nét Á Đông thanh lịch, đi bộ vài bước là vào phố cổ.'],
                [5, 'Bữa sáng bên bờ sông thơ mộng và dịch vụ 5 sao tận tâm đến từng chi tiết nhỏ.'],
            ],
            'POI239' => [
                [5, 'La Siesta Hoi An Resort & Spa xanh mướt như một ốc đảo nhiệt đới với hồ bơi nước mặn rộng lớn và khu cánh cổ điển cực kỳ duyên dáng.'],
                [5, 'Spa trị liệu thảo mộc xuất sắc, xe shuttle đưa đón phố cổ và biển An Bàng miễn phí rất tiện.'],
            ],
            'POI240' => [
                [5, 'Almanity Hoi An thiết kế hồ bơi trung tâm bao quanh bởi những dãy phòng kiến trúc Hội An cổ tuyệt đẹp, gói trị liệu wellness xông hơi thư giãn tuyệt vời.'],
                [5, 'Vị trí ngay trung tâm chỉ 5 phút tản bộ ra Chùa Cầu, nhân viên thân thiện hết mức.'],
            ],
            'POI241' => [
                [5, 'Four Seasons Resort The Nam Hai xứng danh biểu tượng nghỉ dưỡng sang trọng bậc nhất Việt Nam! Biệt thự hướng biển Hà My riêng tư và ba hồ bơi vô cực nối thẳng ra đại dương.'],
                [5, 'Dịch vụ quản gia tinh tế hoàn hảo và không gian thiền định Heart of the Earth Spa đẳng cấp thế giới.'],
            ],
            'POI242' => [
                [5, 'Hoiana Resort & Golf sở hữu bãi biển riêng dài tuyệt đẹp, phòng suite tầng cao ngắm trọn bình minh biển Đông và đảo Cù Lao Chàm phía xa.'],
                [5, 'Hệ thống nhà hàng quốc tế đa dạng và sân golf ven biển tiêu chuẩn Championship đỉnh cao.'],
            ],
            'POI243' => [
                [5, 'TUI BLUE Nam Hoi An rộng thoáng yên bình bên biển Tam Tiến, rất nhiều hoạt động thể thao nước, lớp yoga và khu vui chơi gia đình chu đáo.'],
                [4, 'Phòng ốc tối giản hiện đại, buffet sáng phong phú tươi ngon.'],
            ],
            'POI244' => [
                [5, 'Banyan Tree Lang Co là thiên đường biệt thự hồ bơi riêng tựa lưng núi Trường Sơn hướng mặt ra biển Cảnh Dương - Lăng Cô hoang sơ tuyệt mỹ!'],
                [5, 'Trải nghiệm đi thuyền trên kênh đào nội khu và thưởng thức ẩm thực Thái tại Saffron trên đồi ngắm vịnh biển ban đêm đẹp choáng ngợp.'],
            ],
            'POI245' => [
                [5, 'Angsana Lang Co có hồ bơi uốn lượn dài tới 300m quanh khuôn viên resort, trẻ nhỏ và gia đình bơi lội vui chơi cả ngày không chán!'],
                [5, 'Bãi biển riêng cát mịn nước trong xanh, thuận tiện đi cả Huế, Bạch Mã lẫn Hội An.'],
            ],
            'POI246' => [
                [5, 'Vedana Lagoon Resort & Spa có những căn bungalow nằm ngay trên mặt nước đầm Cầu Hai thơ mộng, thức dậy giữa sương sớm đầm phá bình yên tựa Maldives!'],
                [5, 'Không gian thiền tịnh chữa lành tuyệt đối giữa Đà Nẵng và Cố đô Huế.'],
            ],
            'POI247' => [
                [5, 'Silk Sense Hoi An River Resort yên ả bên dòng sông Cổ Cò rợp bóng dừa nước, khu resort xanh không rác thải nhựa rất đáng trân trọng.'],
                [5, 'Phòng rộng thơm mùi tinh dầu sả chanh, hồ bơi vô cực nhìn ra sông cực chill.'],
            ],
            'POI248' => [
                [5, 'Vinpearl Resort & Golf Nam Hội An nổi bật với tòa khách sạn hình cánh buồm khổng lồ bên biển Bình Minh, kết hợp vui chơi VinWonders kế bên siêu tiện lợi cho gia đình!'],
                [5, 'Biệt thự hồ bơi riêng rộng rãi sang trọng, xe điện phục vụ 24/7 nhanh chóng.'],
            ],
            'POI249' => [
                [4, 'Lang Co Beach Resort nằm ngay trung tâm thị trấn Lăng Cô với rặng dừa xanh mát sát bãi biển riêng thoai thoải, giá phòng rất hợp lý.'],
                [5, 'Phòng bungalow gỗ ấm cúng, bước vài bước là chạm sóng biển vịnh Lăng Cô.'],
            ],
            'POI250' => [
                [5, 'Mỹ Sơn Heritage Resort & Spa nằm giữa thung lũng núi đồi Duy Phú yên tĩnh, cách khu đền tháp Mỹ Sơn chỉ vài phút di chuyển nên đón bình minh ở thánh địa cực kỳ thuận lợi!'],
                [4, 'Không gian xanh mát gần gũi thiên nhiên, hồ bơi rộng và ẩm thực địa phương xứ Quảng ngon miệng.'],
            ],
        ];

        $allTouristReviewers = [];
        foreach (array_merge(range(21, 30), range(37, 76), range(89, 115)) as $uNum) {
            $allTouristReviewers[] = 'ND' . str_pad((string) $uNum, 2, '0', STR_PAD_LEFT);
        }
        $moderators = ['AD01', 'AD02', 'AD07', 'AD08'];
        $rCursor = 0;

        foreach ($expandedPoiReviews as $poiId => $revItems) {
            foreach ($revItems as $offset => [$stars, $comment]) {
                $reviewer = $allTouristReviewers[($rCursor + $offset * 7) % count($allTouristReviewers)];
                $daysAgo = 1 + (($dgIndex + $offset) % 35);
                $records[] = [
                    'ma_danh_gia'         => 'DG' . str_pad((string) $dgIndex, 2, '0', STR_PAD_LEFT),
                    'ma_nguoi_dung'       => $reviewer,
                    'ma_dia_diem'         => $poiId,
                    'ma_tour'             => null,
                    'so_sao'              => $stars,
                    'noi_dung'            => $comment,
                    'trang_thai'          => 'hien_thi',
                    'nguoi_kiem_duyet_id' => $moderators[$dgIndex % count($moderators)],
                    'ngay_kiem_duyet'     => $now->copy()->subDays($daysAgo),
                    'ly_do_an'            => null,
                    'created_at'          => $now->copy()->subDays($daysAgo + 1),
                    'updated_at'          => $now->copy()->subDays($daysAgo + 1),
                ];
                $dgIndex++;
                $rCursor++;
            }
        }

        // Bổ sung 40 đánh giá 4-5 sao cho các Tour du lịch đã duyệt (TOUR01..TOUR12, TOUR21..TOUR44)
        $approvedTourReviews = [
            ['TOUR29', 5, 'Tour Thánh Địa Mỹ Sơn chuyên sâu quá xuất sắc! HDV thuyết minh cặn kẽ từng nhóm tháp cổ, xem múa Apsara xong còn được đi thuyền gỗ trên sông Thu Bồn mát rượi.'],
            ['TOUR29', 5, 'Bữa trưa bê thui Cầu Mống trong chương trình ngon tuyệt, lịch trình thong thả hợp lý cho cả người lớn tuổi.'],
            ['TOUR30', 5, 'Combo Rừng Dừa Bảy Mẫu - Phố cổ Hội An - Thả hoa đăng sông Hoài trọn vẹn từ chiều tới tối! Cô chú chèo thúng vui tính, bữa tối Cao lầu rất ngon.'],
            ['TOUR30', 5, 'Phố cổ Hội An về đêm đẹp lung linh huyền ảo, xe đưa đón từ Đà Nẵng mới tinh đúng giờ.'],
            ['TOUR31', 5, 'Cano cao tốc ra đảo Cù Lao Chàm êm và nhanh, rạn san hô Hòn Dài nhiều màu sắc rực rỡ, bữa trưa hải sản 9 món trên đảo no căng bụng!'],
            ['TOUR31', 4, 'Bãi Ông nước biển trong vắt, hướng dẫn viên chụp ảnh dưới nước cho đoàn cực kỳ nhiệt tình.'],
            ['TOUR32', 5, 'Gia đình có hai bé nhỏ đi tour VinWonders Nam Hội An mê mẩn khu River Safari và công viên nước! Xe đón tận sảnh khách sạn rất nhàn.'],
            ['TOUR32', 5, 'Buffet trưa Chợ Quê đa dạng món xứ Quảng, nhạc nước buổi tối hoành tráng vượt mong đợi.'],
            ['TOUR33', 5, 'Show Ký Ức Hội An mãn nhãn đến từng phút giây! Đặt theo combo của SmartTrip có xe đưa đón khứ hồi về Đà Nẵng tối muộn cực kỳ tiện lợi.'],
            ['TOUR33', 5, 'Sân khấu thực cảnh rộng mênh mông với hàng trăm cô gái mặc áo dài truyền thống đẹp nghẹt thở.'],
            ['TOUR34', 5, 'Một ngày trải nghiệm đủ 3 làng nghề cổ Hội An: đạp xe Trà Quế, chuốt gốm Thanh Hà và sang đò Kim Bồng xem chạm gỗ, đậm đà bản sắc văn hóa!'],
            ['TOUR34', 5, 'Ngâm chân thảo dược Trà Quế xong ăn bánh xèo tôm thịt tươi ngon hết sẩy.'],
            ['TOUR35', 5, 'Tour Cổng Trời Đông Giang 2N1Đ thật sự đáng tiền! Sáng dậy săn biển mây trên Cầu kính Ngọc Rồng, tối quây quần bên lửa trại cùng đồng bào Cơ Tu ấm áp.'],
            ['TOUR35', 4, 'Khách sạn 4 sao ngay trong khu du lịch sạch đẹp, gà nướng cơm lam thơm nức mũi.'],
            ['TOUR36', 5, 'Hành trình Nam Quảng Nam rất ý nghĩa: dâng hương Tượng đài Mẹ Thứ trang nghiêm, chụp hình Làng bích họa Tam Thanh và đi thuyền mát rượi trên Hồ Phú Ninh.'],
            ['TOUR36', 5, 'Bữa trưa cơm gà Tam Kỳ chính gốc ngon xuất sắc, hướng dẫn viên chu đáo am hiểu lịch sử.'],
            ['TOUR37', 5, 'Làng cổ Lộc Yên bình yên với ngõ đá rêu phong trăm tuổi kết hợp Thánh Địa Mỹ Sơn tạo nên chuyến đi văn hóa sâu lắng khó quên.'],
            ['TOUR37', 5, 'Món cá niên nướng và trái cây vườn xứ Tiên tươi ngon mộc mạc, rất hợp người yêu nét xưa.'],
            ['TOUR38', 5, 'Cung đường đèo Hải Vân - Hải Vân Quan - Đầm Lập An đẹp mê hồn! Buổi chiều chinh phục Ngũ Hồ và Thác Đỗ Quyên VQG Bạch Mã hùng vĩ tuyệt đỉnh.'],
            ['TOUR38', 5, 'Xe trung chuyển lên đỉnh Bạch Mã an toàn, bữa trưa hải sản hàu sữa Lăng Cô tươi ngọt.'],
            ['TOUR39', 5, 'Chuyến hành hương Thiền Viện Trúc Lâm Bạch Mã giữa lòng Hồ Truồi thanh tịnh vô cùng, thực đơn chay nhà tour chuẩn bị rất tinh tế ngon miệng.'],
            ['TOUR39', 4, 'Không khí núi rừng Hồ Truồi và biển Lăng Cô mát lành, rất phù hợp đi cùng ông bà cha mẹ.'],
            ['TOUR40', 5, 'Chiều nằm thư giãn ở biển An Bàng, thưởng trà thảo mộc rooftop ngắm mái ngói cổ Hội An rồi đi thuyền ngắm hoàng hôn sông Hoài chill hết nấc!'],
            ['TOUR41', 5, 'Tour đi bộ kiến trúc Faifo giải mã sâu sắc Hội Quán Phúc Kiến, Nhà cổ Tấn Ký và Chùa Cầu, kèm workshop tự làm đèn lồng lụa mang về rất thích!'],
            ['TOUR42', 5, 'Gói liên tuyến 2N1Đ Mỹ Sơn - Hội An - Cù Lao Chàm sắp xếp cực kỳ khoa học, nghỉ đêm phố cổ yên bình sáng hôm sau ra đảo khỏe khoắn.'],
            ['TOUR42', 5, 'Dịch vụ của Việt Discovery chuẩn 5 sao từ xe đưa đón, resort Hội An đến cano ra đảo.'],
            ['TOUR43', 5, 'Tour 3N2Đ Đà Nẵng - Bà Nà - Hội An - Mỹ Sơn trọn gói không phát sinh chi phí, khách sạn sát biển Mỹ Khê phòng ốc sang sạch, cả đại gia đình đều khen!'],
            ['TOUR43', 5, 'Đi một chuyến khám phá hết các di sản nổi tiếng nhất miền Trung, hướng dẫn viên nhiệt tình chu đáo như người nhà.'],
            ['TOUR44', 5, 'Đại hành trình 4N3Đ kết nối Đà Nẵng - Quảng Nam - Lăng Cô - Bạch Mã đẳng cấp! Lịch trình cân đối giữa tham quan di sản, vui chơi giải trí và nghỉ dưỡng biển.'],
            ['TOUR44', 5, 'Xe Universe êm ái, các bữa ăn đặc sản thay đổi liên tục từ hải sản Mỹ Khê, cao lầu Hội An đến hải sản Lăng Cô.'],
            ['TOUR05', 5, 'Hành trình Mỹ Sơn - Hội An 1 ngày gọn gàng chất lượng, đón đúng giờ và không ghé điểm mua sắm ép khách.'],
            ['TOUR06', 5, 'Lặn ngắm san hô Cù Lao Chàm Bãi Chồng nước trong xanh tuyệt đẹp, đội ngũ cano hỗ trợ trẻ nhỏ rất an toàn.'],
            ['TOUR07', 5, 'Sáng sớm lên rừng Sơn Trà may mắn gặp cả đàn Voọc chà vá chân nâu chuyền cành đẹp rực rỡ! HDV sinh thái kiến thức cực kỳ uyên bác.'],
            ['TOUR08', 5, 'Chèo SUP đón bình minh biển Mỹ Khê mặt biển phẳng như gương, bộ ảnh flycam nhà tour chụp tặng đẹp lung linh!'],
            ['TOUR12', 5, 'Ngắm Cầu Rồng phun lửa từ du thuyền sông Hàn rồi dạo chợ đêm Helio thưởng thức ẩm thực đêm Đà Nẵng quá tuyệt.'],
            ['TOUR15', 5, 'Food tour Đà Nẵng đi qua toàn quán ngon bản địa từ mì Quảng ếch, bánh xèo Bà Dưỡng đến chè sầu Liên, no căng mà vui hết cỡ!'],
            ['TOUR16', 5, 'Tắm bùn và ngâm khoáng nóng Núi Thần Tài giữa rừng xanh giúp cơ thể sảng khoái hồi phục năng lượng cực tốt.'],
            ['TOUR24', 5, 'Tìm hiểu quy trình ươm tơ dệt lụa cổ truyền tại Làng lụa Hội An và tự tay thả hoa đăng sông Hoài rất thơ mộng.'],
            ['TOUR25', 5, 'Có thẻ VIP WOW Pass đi cáp treo Bà Nà Hills thẳng lối ưu tiên không phải chờ đợi phút nào, quá xứng đáng!'],
            ['TOUR26', 5, 'Bữa tối lãng mạn trên du thuyền 5 sao sông Hàn có tiếng đàn violin du dương và view cầu ánh sáng đẹp xuất sắc.'],
            ['TOUR27', 5, 'Các nghệ nhân Làng gốm Thanh Hà và Làng mộc Kim Bồng hiền hậu, hướng dẫn khách tự chuốt gốm rất vui.'],
            ['TOUR28', 5, 'Ngủ lều Glamping trên đèo Hải Vân nướng BBQ giữa sương lạnh rồi sáng mở cửa lều đón bình minh vịnh Lăng Cô là kỷ niệm để đời!'],
        ];

        $existingTourIds = DB::table('tour_du_lichs')->pluck('ma_tour')->flip()->all();
        foreach ($approvedTourReviews as $tIdx => [$tourId, $stars, $comment]) {
            if (!empty($existingTourIds) && !isset($existingTourIds[$tourId])) {
                continue;
            }
            $reviewer = $allTouristReviewers[($tIdx * 3 + 11) % count($allTouristReviewers)];
            $daysAgo = 1 + ($tIdx % 25);
            $records[] = [
                'ma_danh_gia'         => 'DG' . str_pad((string) $dgIndex, 2, '0', STR_PAD_LEFT),
                'ma_nguoi_dung'       => $reviewer,
                'ma_dia_diem'         => null,
                'ma_tour'             => $tourId,
                'so_sao'              => $stars,
                'noi_dung'            => $comment,
                'trang_thai'          => 'hien_thi',
                'nguoi_kiem_duyet_id' => $moderators[$dgIndex % count($moderators)],
                'ngay_kiem_duyet'     => $now->copy()->subDays($daysAgo),
                'ly_do_an'            => null,
                'created_at'          => $now->copy()->subDays($daysAgo + 1),
                'updated_at'          => $now->copy()->subDays($daysAgo + 1),
            ];
            $dgIndex++;
        }

        DB::table('danh_gias')->upsert($records, ['ma_danh_gia']);
    }
}
