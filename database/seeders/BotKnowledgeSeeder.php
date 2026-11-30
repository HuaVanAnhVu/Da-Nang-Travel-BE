<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class BotKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $rows = [
            [
                'title'     => 'Lịch phun lửa và phun nước Cầu Rồng Đà Nẵng',
                'keywords'  => 'cầu rồng, phun lửa, phun nước, thứ 6, thứ 7, chủ nhật, cuối tuần, mấy giờ, xem rồng',
                'content'   => 'Cầu Rồng Đà Nẵng phun lửa và phun nước vào lúc 21:00 (9 giờ tối) các ngày thứ Sáu, thứ Bảy, Chủ Nhật hàng tuần và các ngày lễ lớn. Mỗi đợt gồm 2 lượt phun lửa (mỗi lượt 9 lần) và 3 lượt phun nước. Du khách nên có mặt trước 15–20 phút tại đầu cầu phía Đông (đường Trần Hưng Đạo), vỉa hè đường Bạch Đằng hoặc đặt du thuyền Sông Hàn để ngắm đẹp nhất.',
                'is_active' => true,
            ],
            [
                'title'     => 'Lịch quay Cầu Sông Hàn Đà Nẵng',
                'keywords'  => 'cầu sông hàn, cầu quay, mấy giờ quay, quay cầu, ban đêm',
                'content'   => 'Cầu Sông Hàn quay phần nhịp giữa vào khoảng 23:00 đến 24:00 các đêm thứ Sáu, thứ Bảy và Chủ Nhật (hoặc 01:00–02:00 sáng các ngày trong tuần trước đây tùy điều tiết giao thông tàu thuyền; thời điểm đẹp nhất cho khách du lịch là 23:00 tối thứ 6, thứ 7, Chủ Nhật).',
                'is_active' => true,
            ],
            [
                'title'     => 'Kinh nghiệm tham quan Sun World Bà Nà Hills & Cầu Vàng',
                'keywords'  => 'bà nà, ba na hills, cầu vàng, cáp treo, làng pháp, mấy giờ mở cửa, vé bà nà',
                'content'   => 'Sun World Bà Nà Hills mở cửa từ 07:30 đến 21:00 hàng ngày, giá vé cáp treo tham khảo khoảng 900.000đ/người lớn. Nên xuất phát sớm trước 08:00 sáng để đi cáp treo tránh đông và chụp ảnh Cầu Vàng ít người, mang theo áo khoác mỏng vì nhiệt độ trên đỉnh núi Chúa mát hơn trung tâm 6–8°C.',
                'is_active' => true,
            ],
            [
                'title'     => 'Bán đảo Sơn Trà, Chùa Linh Ứng & Đỉnh Bàn Cờ',
                'keywords'  => 'sơn trà, chùa linh ứng, linh ứng, phật bà, đỉnh bàn cờ, voọc, tâm linh, chùa',
                'content'   => 'Chùa Linh Ứng Bãi Bụt trên Bán đảo Sơn Trà mở cửa miễn phí từ 06:00–19:00, nổi bật với tượng Phật Bà Quan Âm cao 67m hướng biển. Du khách nên mặc trang phục lịch sự khi vào chùa. Nếu lên Đỉnh Bàn Cờ ngắm toàn cảnh vịnh Đà Nẵng, nên đi vào sáng sớm hoặc chiều mát 15:30–17:00 và cẩn thận đoạn dốc khi chạy xe máy.',
                'is_active' => true,
            ],
            [
                'title'     => 'Danh thắng Ngũ Hành Sơn & Làng đá Non Nước',
                'keywords'  => 'ngũ hành sơn, động huyền không, chùa tam thai, non nước, vé ngũ hành sơn',
                'content'   => 'Ngũ Hành Sơn (81 Huyền Trân Công Chúa, Hòa Hải) mở cửa 07:00–17:30, giá vé tham quan tham khảo 40.000đ/người (thang máy 15.000đ/lượt). Điểm nổi bật gồm Động Huyền Không với giếng trời ánh sáng tự nhiên, Chùa Tam Thai, Vọng Giang Đài và Làng đá mỹ nghệ Non Nước.',
                'is_active' => true,
            ],
            [
                'title'     => 'Gợi ý quán hải sản & ẩm thực đặc sản Đà Nẵng',
                'keywords'  => 'hải sản, ăn tối, ăn trưa, ăn ngon, quán ăn, đặc sản, bánh tráng cuốn thịt heo, mì quảng, bánh xèo, bún chả cá, chợ cồn',
                'content'   => 'Các điểm ăn uống uy tín trong hệ thống: Nhà hàng Hải sản tươi sống Bé Mặn (Lô 11 Võ Nguyên Giáp, sát biển Mỹ Khê); Đặc Sản Trần - Bánh tráng cuốn thịt heo (04 Lê Duẩn, Hải Châu); Mì Quảng Bà Mua (19 Trần Bình Trọng); Quán Bánh xèo Nem lụi Bà Dưỡng (K280/23 Hoàng Diệu); Bún chả cá 109 Nguyễn Chí Thanh; và khu ẩm thực Chợ Cồn (góc Hùng Vương - Ông Ích Khiêm).',
                'is_active' => true,
            ],
            [
                'title'     => 'Địa điểm vui chơi buổi tối & chợ đêm ở Đà Nẵng',
                'keywords'  => 'buổi tối, ban đêm, chơi tối, đi đâu tối, chợ đêm, phố đi bộ, check-in tối, hẹn hò',
                'content'   => 'Buổi tối ở Đà Nẵng nên ghé: Cầu Rồng & Cầu Tình Yêu (phun lửa/nước 21:00 tối Thứ 6, Thứ 7, Chủ Nhật), Phố đi bộ Bạch Đằng ven sông Hàn, Chợ Đêm Sơn Trà (Mai Hắc Đế - gần đầu Cầu Rồng), Chợ Đêm Helio (Đường 2/9, đồ ăn & nhạc sống), hoặc Asia Park (Vòng quay Mặt Trời Sun Wheel).',
                'is_active' => true,
            ],
            [
                'title'     => 'Biển Mỹ Khê, Cù Lao Chàm & thể thao nước',
                'keywords'  => 'biển, tắm biển, mỹ khê, cù lao chàm, lặn san hô, chèo sup, thể thao nước, đón bình minh',
                'content'   => 'Bãi biển Mỹ Khê (đường Võ Nguyên Giáp) miễn phí tắm biển, đẹp nhất vào sáng sớm 05:00–07:30 đón bình minh hoặc chiều 16:30–18:30 (có hoạt động chèo SUP sáng). Nếu thích lặn ngắm san hô hoặc đi bộ dưới đáy biển (Sea Walker), bạn có thể chọn tour Cù Lao Chàm 1 ngày khởi hành từ cảng Cửa Đại.',
                'is_active' => true,
            ],
            [
                'title'     => 'Hướng dẫn đặt tour & thanh toán VietQR trên SmartTrip',
                'keywords'  => 'đặt tour, thanh toán, vietqr, chuyển khoản, tiền mặt, hóa đơn, e-ticket, vé điện tử',
                'content'   => 'Để đặt tour trên SmartTrip Đà Nẵng: vào mục Danh Mục Tour chọn tour mong muốn, nhấn Đặt Tour để chọn ngày khởi hành, số lượng khách và áp dụng voucher giảm giá (nếu có). Hệ thống hỗ trợ thanh toán chuyển khoản VietQR tự động theo thông tin ngân hàng của đối tác hoặc thanh toán tiền mặt; sau khi đối tác xác nhận sẽ xuất vé điện tử E-Ticket QR.',
                'is_active' => true,
            ],
            [
                'title'     => 'Chính sách hủy tour & hoàn tiền trên SmartTrip',
                'keywords'  => 'hủy tour, huỷ tour, hoàn tiền, chính sách hủy, đổi lịch, hủy đơn',
                'content'   => 'Mỗi tour trên SmartTrip có chính sách hoàn hủy riêng theo số giờ trước khởi hành (lưu trong bảng chinh_sach_huy_tours, phổ biến hoàn 100% trước 48–72 giờ, giảm dần khi sát ngày). Khách hàng vào mục Quản lý đơn đặt tour (/client/quan-ly-don-dat-tour) để gửi yêu cầu hủy và xem số tiền hoàn lại tự động theo quy định.',
                'is_active' => true,
            ],
            [
                'title'     => 'Công cụ Lập Lịch Trình AI Tối Ưu (OpenFreeMap + GA)',
                'keywords'  => 'lập lịch trình, lịch trình tự túc, tối ưu lộ trình, ai planner, mấy ngày, 1 ngày, 2 ngày, 3 ngày, ngân sách',
                'content'   => 'Tại trang Lập Lịch Trình AI (/client/ai-travel-planner), bạn chỉ cần chọn ngày đi, số khách, phương tiện (xe máy/ô tô/đi bộ), ngân sách, nhịp độ và thẻ sở thích; hệ thống vừa gọi AI gợi ý điểm đến/tour phù hợp vừa chạy thuật toán tối ưu tuyến đường trên bản đồ OpenFreeMap.',
                'is_active' => true,
            ],
        ];

        foreach ($rows as $row) {
            DB::table('bot_knowledges')->updateOrInsert(
                ['title' => $row['title']],
                array_merge($row, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        Cache::flush();
    }
}
