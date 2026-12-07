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
            // =========================================================================
            // 11 MỤC KIẾN THỨC GỐC (ĐÀ NẴNG & HỆ THỐNG SMARTTRIP)
            // =========================================================================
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

            // =========================================================================
            // 24 MỤC KIẾN THỨC RAG MỞ RỘNG (MỸ SƠN, HỘI AN, QUẢNG NAM, HẢI VÂN - LĂNG CÔ - BẠCH MÃ)
            // =========================================================================
            [
                'title'     => 'Kinh nghiệm tham quan Khu đền tháp Thánh Địa Mỹ Sơn (UNESCO)',
                'keywords'  => 'mỹ sơn, thánh địa mỹ sơn, đền tháp chăm, chăm pa, apsara, múa chăm, duy phú, duy xuyên, giá vé mỹ sơn, giờ mở cửa mỹ sơn',
                'content'   => 'Thánh Địa Mỹ Sơn (xã Duy Phú, huyện Duy Xuyên, Quảng Nam; cách Đà Nẵng ~45km và Hội An ~40km) là Di sản Văn hóa Thế giới UNESCO với hơn 70 công trình đền tháp gạch nung Chăm Pa từ thế kỷ IV–XIII. Giờ mở cửa: 06:00–17:00 hàng ngày. Giá vé tham khảo: 150.000đ/khách quốc tế, 100.000đ/khách Việt Nam (đã bao gồm xe điện trung chuyển 2km qua rừng và xem biểu diễn múa Chăm Apsara tại nhà biểu diễn khung giờ khoảng 09:15, 10:45, 14:00, 15:30). Nên đi sáng sớm hoặc sau 14:30 để tránh nắng gắt tại các nhóm tháp B, C, D, G.',
                'is_active' => true,
            ],
            [
                'title'     => 'Kinh nghiệm du lịch Phố cổ Hội An & thả đèn hoa đăng sông Hoài',
                'keywords'  => 'phố cổ hội an, hội an, sông hoài, hoa đăng, thả đèn hoa đăng, đèn lồng, vé phố cổ, phố đi bộ hội an',
                'content'   => 'Phố cổ Hội An (cách trung tâm Đà Nẵng ~30km về phía Nam) đẹp nhất từ 16:00 đến 21:30 khi phố lên đèn lồng rực rỡ và cấm xe cơ giới (khung giờ phố đi bộ chiều tối). Vé tham quan quần thể di tích phố cổ khoảng 80.000đ/khách Việt Nam và 120.000đ/khách quốc tế (gồm 3–5 điểm hội quán, nhà cổ, bảo tàng, Chùa Cầu). Dịch vụ đi thuyền gỗ trên sông Hoài thả đèn hoa đăng có giá niêm yết khoảng 150.000đ–200.000đ/thuyền (1–5 khách, hoạt động 17:30–21:30).',
                'is_active' => true,
            ],
            [
                'title'     => 'Chùa Cầu Hội An (Lai Viễn Kiều) - Biểu tượng 400 năm thương cảng',
                'keywords'  => 'chùa cầu, lai viễn kiều, cầu nhật bản, biểu tượng hội an, tờ 20 nghìn, nguyễn thị minh khai',
                'content'   => 'Chùa Cầu (Lai Viễn Kiều) nằm tiếp giáp đường Nguyễn Thị Minh Khai và Trần Phú, do các thương nhân Nhật Bản góp công xây dựng vào đầu thế kỷ XVII và được in trên tờ tiền polymer 20.000 VNĐ. Công trình độc đáo với mái ngói âm dương che kín cầu gỗ và miếu thờ Bắc Đế Trấn Vũ cầu mưa thuận gió hòa. Thời điểm chụp ảnh đẹp nhất là sáng sớm 06:30–08:00 khi vắng người hoặc chập tối 17:45 khi ánh đèn hắt xuống mặt kênh.',
                'is_active' => true,
            ],
            [
                'title'     => 'Hội quán Phúc Kiến & các hội quán cổ tại Hội An',
                'keywords'  => 'hội quán phúc kiến, hội quán quảng đông, hội quán triều châu, thiên hậu thánh mẫu, trần phú hội an',
                'content'   => 'Hội quán Phúc Kiến (46 Trần Phú, Minh An, Hội An) mở cửa 07:00–17:30, là hội quán lớn và lộng lẫy nhất phố cổ với cổng Tam Quan mái ngói chạm rồng phượng tinh xảo, thờ Thiên Hậu Thánh Mẫu phù hộ ngư dân và thương thuyền vượt biển bình an. Ngoài ra trên trục đường Trần Phú - Nguyễn Duy Hiệu còn có Hội quán Quảng Đông (thờ Quan Công) và Hội quán Triều Châu nổi tiếng với nghệ thuật đắp nổi gốm sứ.',
                'is_active' => true,
            ],
            [
                'title'     => 'Nhà cổ Tấn Ký, Nhà cổ Phùng Hưng & kiến trúc nhà cổ Hội An',
                'keywords'  => 'nhà cổ tấn ký, nhà cổ phùng hưng, nhà cổ quân thắng, nguyễn thái học, kiến trúc hội an, lụt hội an',
                'content'   => 'Nhà cổ Tấn Ký (101 Nguyễn Thái Học, Hội An) có tuổi đời hơn 200 năm với 7 thế hệ sinh sống, kết hợp tinh tế kiến trúc Việt (vì kèo gỗ mít, gỗ lim), Nhật (trần mái chồng rường) và Hoa (sân giếng trời đón sáng, bộ câu đối khảm xà cừ hình chim bay). Trên cột nhà vẫn lưu giữ các vạch đánh dấu mực nước lũ lịch sử sông Thu Bồn (cao nhất năm Thìn 1964).',
                'is_active' => true,
            ],
            [
                'title'     => 'Làng gốm Thanh Hà & Công viên Đất Nung Thanh Hà Hội An',
                'keywords'  => 'làng gốm thanh hà, công viên đất nung, chuốt gốm, nặn gốm, thanh hà hội an, phạm thận duật',
                'content'   => 'Làng gốm Thanh Hà nằm bên bờ sông Thu Bồn (cách phố cổ Hội An 3km về hướng Tây, mở cửa 08:00–17:30). Vé vào làng khoảng 35.000đ/người (tặng 1 sản phẩm tò he gốm nhỏ và tự tay trải nghiệm chuốt gốm trên bàn xoay cùng nghệ nhân 500 năm tuổi nghề). Kế bên là Công viên Đất Nung Thanh Hà (vé ~50.000đ) trưng bày hàng chục kỳ quan thế giới và di sản Việt Nam thu nhỏ hoàn toàn bằng đất nung.',
                'is_active' => true,
            ],
            [
                'title'     => 'Làng rau Trà Quế Hội An - Trải nghiệm nông dân & ngâm chân thảo dược',
                'keywords'  => 'làng rau trà quế, trà quế, cẩm hà, làm nông dân, tam hữu, ngâm chân thảo dược, đạp xe hội an',
                'content'   => 'Làng rau Trà Quế (xã Cẩm Hà, cách phố cổ Hội An 3km về hướng biển An Bàng) nổi tiếng hơn 300 năm với hơn 20 giống rau thơm hữu cơ tưới bằng rong sông Cổ Cò không dùng phân hóa học. Vé tham quan khoảng 35.000đ/khách; hoạt động được yêu thích nhất là đạp xe buổi sáng, thử gánh nước tưới rau, ngâm chân lá thuốc sả gừng và học nấu món tôm cuốn Tam Hữu, bánh xèo giòn.',
                'is_active' => true,
            ],
            [
                'title'     => 'Làng mộc Kim Bồng Cẩm Kim & trải nghiệm đò ngang sông Thu Bồn',
                'keywords'  => 'làng mộc kim bồng, cẩm kim, chạm khắc gỗ, đóng tàu bầu, sông thu bồn, đò ngang hội an',
                'content'   => 'Làng mộc Kim Bồng (xã Cẩm Kim, bên kia cầu Cẩm Kim hoặc đi đò ngang 10 phút từ bến Bạch Đằng phố cổ, miễn phí vé vào làng) là cái nôi chạm khắc gỗ kiến trúc cho hầu hết nhà cổ Hội An và cung đình Huế xưa. Du khách được tận mắt xem nghệ nhân đục chạm tượng Phật, linh vật và mô hình thuyền buôn cổ truyền.',
                'is_active' => true,
            ],
            [
                'title'     => 'Khu sinh thái Rừng dừa Bảy Mẫu Cẩm Thanh & múa thuyền thúng',
                'keywords'  => 'rừng dừa bảy mẫu, rừng dừa cẩm thanh, thuyền thúng, lắc thúng, múa thúng, câu cua, cẩm thanh',
                'content'   => 'Rừng dừa Bảy Mẫu (xã Cẩm Thanh, cách phố cổ Hội An ~4km, mở cửa 07:00–17:30) là vùng sinh thái ngập mặn xanh mát rộng hơn 100ha. Giá vé thuyền thúng trọn gói khoảng 150.000đ–200.000đ/thúng (tối đa 2 người lớn + 1 trẻ em, đi trong 45–60 phút), bao gồm xem biểu diễn lắc thúng xoay điệu nghệ, quăng chài lưới cá, câu cua rốc và nhận nhẫn/cào cào thắt từ lá dừa.',
                'is_active' => true,
            ],
            [
                'title'     => 'Cẩm nang du lịch Đảo Cù Lao Chàm & lặn ngắm san hô',
                'keywords'  => 'cù lao chàm, đảo cù lao chàm, cảng cửa đại, cano cù lao chàm, bãi ông, bãi chồng, hòn dài, giếng cổ chăm, chùa hải tạng',
                'content'   => 'Đảo Cù Lao Chàm (xã đảo Tân Hiệp, Hội An - Khu dự trữ sinh quyển thế giới UNESCO) cách cảng Cửa Đại 15km (đi cano cao tốc 18–20 phút, xuất bến buổi sáng 08:00–09:00 và về đất liền 14:00–14:30). Mùa biển êm nước trong đẹp nhất là từ tháng 3 đến tháng 9. Đảo nói không với túi nilon; điểm tham quan chính gồm Bảo tàng Biển Bãi Làng, Giếng cổ Chăm 200 năm, Chùa Hải Tạng, lặn ngắm san hô tại Hòn Dài/Bãi Xếp và ăn trưa hải sản ốc vú nàng, cua đá, rau rừng mắm nêm tại Bãi Ông hoặc Bãi Chồng.',
                'is_active' => true,
            ],
            [
                'title'     => 'Bãi biển An Bàng & Bãi biển Cửa Đại Hội An',
                'keywords'  => 'biển an bàng, bãi biển an bàng, biển cửa đại, bãi biển cửa đại, tắm biển hội an, beach club hội an',
                'content'   => 'Bãi biển An Bàng (phường Cẩm An, cách phố cổ Hội An 4,5km) từng lọt Top 50 bãi biển đẹp nhất thế giới của CNN nhờ bờ cát trắng mịn thoải dài, sóng êm và dãy nhà hàng - beach club phóng khoáng (Soul Kitchen, Shore Club, The DeckHouse). Cách đó 3km về phía Nam là Bãi biển Cửa Đại nổi bật với rặng dừa xanh rì nghiêng bóng và bến cảng khởi hành đi Cù Lao Chàm.',
                'is_active' => true,
            ],
            [
                'title'     => 'Khu giải trí VinWonders Nam Hội An & du khảo River Safari',
                'keywords'  => 'vinwonders nam hội an, vinpearl nam hội an, river safari, đảo văn hóa dân gian, công viên nước hội an, bình minh thăng bình',
                'content'   => 'VinWonders Nam Hội An (đường Võ Chí Công, xã Bình Minh, huyện Thăng Bình; cách phố cổ Hội An ~15km và Đà Nẵng ~42km) mở cửa 09:00–19:30 (cuối tuần đến 20:00), giá vé trọn gói tham khảo 600.000đ/người lớn. Điểm nhấn độc nhất là River Safari — du khảo bằng thuyền trên sông ngắm hổ Bengal, sư tử trắng, hươu cao cổ, hồng hạc; kết hợp Bến cảng Giao Thoa Đông - Tây, Đảo Văn Hóa Dân Gian, Công viên nước và nhạc nước 3D Mapping buổi tối.',
                'is_active' => true,
            ],
            [
                'title'     => 'Công viên Ấn Tượng Hội An & Show thực cảnh Ký Ức Hội An',
                'keywords'  => 'ký ức hội an, show ký ức hội an, công viên ấn tượng hội an, đảo ký ức, cẩm nam, mấy giờ diễn ký ức hội an',
                'content'   => 'Công viên Ấn Tượng Hội An nằm trên Cồn Hến (200 Nguyễn Tri Phương rẽ trái, phường Cẩm Nam, Hội An), mở cửa từ 16:00 với hàng loạt minishow đường phố tái hiện thương cảng Faifo quốc tế. Đại nhạc cảnh thực cảnh Ký Ức Hội An diễn ra từ 20:00 đến 21:00 hàng đêm (thường nghỉ tối thứ Ba để bảo trì), quy tụ 500 diễn viên cùng áo dài ánh sáng trên sân khấu ngoài trời 25.000m²; giá vé hạng Eco/High/VIP từ 600.000đ–1.200.000đ.',
                'is_active' => true,
            ],
            [
                'title'     => 'Khu du lịch sinh thái Cổng Trời Đông Giang & văn hóa Cơ Tu',
                'keywords'  => 'cổng trời đông giang, đông giang, cầu kính ngọc rồng, động tiên cung, cơ tu, săn mây quảng nam, ma cooih',
                'content'   => 'Khu du lịch sinh thái Cổng Trời Đông Giang (xã Ma Cooih, huyện Đông Giang, Quảng Nam; cách Đà Nẵng ~75km về phía Tây qua QL14G) nổi bật với quần thể 25 thác nước tự nhiên (Thác Tiên, Thác Trứng Rồng), hệ thống hang động thạch nhũ (Động Tiên Cung, Cổng Trời đá vôi tự nhiên), cáp treo săn mây lên đỉnh Bảo Lâm check-in Cầu kính Ngọc Rồng và đêm giao lưu cồng chiêng múa Tung Tung Da Dá cùng đồng bào Cơ Tu. Rất phù hợp đi lịch trình 2N1Đ.',
                'is_active' => true,
            ],
            [
                'title'     => 'Khu du lịch sinh thái Hồ Phú Ninh & khoáng nóng Nam Quảng Nam',
                'keywords'  => 'hồ phú ninh, phú ninh, tam kỳ, tắm khoáng nóng phú ninh, đảo khỉ phú ninh, chèo kayak phú ninh',
                'content'   => 'Hồ Phú Ninh (xã Tam Đại, huyện Phú Ninh, cách TP Tam Kỳ 7km và Đà Nẵng ~70km) là hồ thủy lợi sinh thái rộng hơn 3.400ha ôm trọn 30 hòn đảo lớn nhỏ giữa rừng thông xanh mát. Giá vé vào cổng khoảng 100.000đ/người; du khách có thể đi tàu tham quan Đảo Khỉ, Đảo Rùa, ngâm chân và tắm khoáng nóng tự nhiên 70°C, trượt Zipline dài 750m qua mặt hồ hoặc cắm trại qua đêm.',
                'is_active' => true,
            ],
            [
                'title'     => 'Làng bích họa Tam Thanh & Con đường thuyền thúng Tam Kỳ',
                'keywords'  => 'làng bích họa tam thanh, biển tam thanh, con đường thuyền thúng, tam kỳ, bích họa hàn quốc',
                'content'   => 'Làng bích họa Tam Thanh (xã Tam Thanh, TP Tam Kỳ, Quảng Nam; tham quan miễn phí) là làng chài bích họa đầu tiên tại Việt Nam do các họa sĩ Hàn Quốc và Việt Nam vẽ hơn 100 bức tranh sống động lên tường nhà ngư dân sát biển, cùng Con đường thuyền thúng nghệ thuật dài hơn 1km. Nên ghé vào sáng sớm 06:00–09:00 hoặc chiều 15:30–17:30 kết hợp tắm biển Tam Thanh và ăn gỏi cá trích tươi.',
                'is_active' => true,
            ],
            [
                'title'     => 'Quần thể Tượng đài Mẹ Việt Nam Anh Hùng (Núi Cấm, Tam Kỳ)',
                'keywords'  => 'tượng đài mẹ thứ, mẹ việt nam anh hùng, núi cấm tam kỳ, tam phú, địa chỉ đỏ quảng nam',
                'content'   => 'Quần thể Tượng đài Mẹ Việt Nam Anh Hùng tọa lạc tại đỉnh núi Cấm (xã Tam Phú, TP Tam Kỳ, Quảng Nam; mở cửa miễn phí 07:30–17:00), lấy nguyên mẫu từ Mẹ Nguyễn Thị Thứ (xã Điện Thắng, Điện Bàn). Khối tượng đá hoa cương đồ sộ cao 18,5m, rộng 84m uốn cong như dải đất hình chữ S, bên trong lòng tượng là Bảo tàng Mẹ Việt Nam Anh Hùng trang nghiêm lưu giữ kỷ vật lịch sử.',
                'is_active' => true,
            ],
            [
                'title'     => 'Làng cổ Lộc Yên Tiên Phước - Ngõ đá rêu phong xứ Tiên',
                'keywords'  => 'làng cổ lộc yên, tiên phước, ngõ đá lộc yên, nhà cổ gỗ mít, lòn bon, xứ tiên quảng nam',
                'content'   => 'Làng cổ Lộc Yên (xã Tiên Cảnh, huyện Tiên Phước, Quảng Nam; cách Tam Kỳ ~35km) là một trong 4 ngôi làng cổ đẹp nhất Việt Nam được xếp hạng Di tích Quốc gia. Làng quyến rũ du khách bởi những con ngõ xếp bằng đá cuội phủ rêu xanh mướt dưới tán chè tàu, 8 ngôi nhà cổ bằng gỗ mít từ 100–150 năm tuổi lưng tựa núi mặt hướng ruộng bậc thang, cùng vườn cây ăn trái thanh trà, lòn bon đặc sản mùa thu (tháng 8–10).',
                'is_active' => true,
            ],
            [
                'title'     => 'Hải Vân Quan & kinh nghiệm chinh phục cung đường đèo Hải Vân',
                'keywords'  => 'hải vân quan, đèo hải vân, thiên hạ đệ nhất hùng quan, cây thông cô đơn hải vân, khúc cua tay áo',
                'content'   => 'Đèo Hải Vân dài 21km nằm trên ranh giới TP Đà Nẵng và tỉnh Thừa Thiên Huế, mệnh danh "Thiên hạ đệ nhất hùng quan". Trên đỉnh đèo ở độ cao 496m là cụm di tích Hải Vân Quan thời Minh Mạng vừa được trùng tu khang trang, nhìn trọn Vịnh Đà Nẵng ở phía Nam và Vịnh Lăng Cô ở phía Bắc. Nếu đi xe máy tự túc cần kiểm tra phanh, đổ đầy xăng, tránh đi lúc sương mù dày hoặc tối muộn.',
                'is_active' => true,
            ],
            [
                'title'     => 'Vịnh biển Lăng Cô & Đầm Lập An - Tuyệt tác non nước chân đèo Hải Vân',
                'keywords'  => 'vịnh lăng cô, lăng cô, đầm lập an, hàu sữa lập an, con đường rẽ nước, phú lộc huế',
                'content'   => 'Ngay dưới chân phía Bắc đèo Hải Vân (thị trấn Lăng Cô, huyện Phú Lộc) là Vịnh Lăng Cô — một trong những vịnh biển đẹp nhất thế giới với dải cát trắng dài 10km, và Đầm Lập An rộng 800ha bao quanh bởi dãy Bạch Mã hùng vĩ. Khi thủy triều rút (thường buổi sáng hoặc chiều tà), Đầm Lập An lộ ra con đường cát trắng giữa mặt nước phẳng như gương và đặc sản hàu sữa nướng mỡ hành, cháo hàu trứ danh.',
                'is_active' => true,
            ],
            [
                'title'     => 'Vườn quốc gia Bạch Mã: Hải Vọng Đài, Ngũ Hồ & Thác Đỗ Quyên',
                'keywords'  => 'vườn quốc gia bạch mã, bạch mã, thác đỗ quyên, ngũ hồ, hải vọng đài, trekking bạch mã',
                'content'   => 'Vườn quốc gia Bạch Mã (huyện Phú Lộc, cách Đà Nẵng ~60km qua hầm Hải Vân) có khí hậu mát mẻ 18–23°C quanh năm ở độ cao 1.450m. Giá vé vào cổng 60.000đ/người lớn; du khách đi xe trung chuyển chuyên dụng 19km lên đỉnh chinh phục tháp chuông Hải Vọng Đài ngắm toàn cảnh đầm Cầu Hai - Lăng Cô, lội suối Ngũ Hồ trong vắt và trekking 689 bậc thang xuống chân Thác Đỗ Quyên cao 300m nở hoa rực rỡ dịp tháng 3–4.',
                'is_active' => true,
            ],
            [
                'title'     => 'Thiền viện Trúc Lâm Bạch Mã & bến đò Hồ Truồi thanh tịnh',
                'keywords'  => 'thiền viện trúc lâm bạch mã, hồ truồi, núi linh sơn, đi đò hồ truồi, tâm linh huế đà nẵng',
                'content'   => 'Thiền viện Trúc Lâm Bạch Mã tọa lạc trên núi Linh Sơn giữa lòng Hồ Truồi xanh ngọc bích (xã Lộc Hòa, Phú Lộc; cách Đà Nẵng ~65km). Du khách đi đò máy khoảng 15 phút qua mặt hồ phẳng lặng (vé đò khứ hồi ~30.000đ–40.000đ/người), bước lên 172 bậc tam cấp đá để chiêm bái tượng Phật Thích Ca thiền định trên đồi đá cao 24m và lắng nghe tiếng chuông chùa vang vọng giữa núi rừng.',
                'is_active' => true,
            ],
            [
                'title'     => 'Tinh hoa ẩm thực Phố cổ Hội An: Cao lầu, Cơm gà, Bánh mì & Nước Mót',
                'keywords'  => 'ẩm thực hội an, ăn gì hội an, cao lầu, cơm gà hội an, cơm gà bà buội, bánh mì phượng, bánh mì madam khánh, nước mót, bánh bao bánh vạc',
                'content'   => 'Đến Hội An nhất định phải thưởng thức 5 món đặc trưng: (1) Cao lầu Hội An sợi vàng dai trộn thịt xíu, tóp mỡ giòn và rau sống Trà Quế (Cao lầu Không Gian Xanh, Cao lầu Liên); (2) Cơm gà xé phố Hội béo thơm nghệ (Cơm gà Bà Buội 22 Phan Chu Trinh, Cơm gà Bà Nga); (3) Bánh mì Phượng (2B Phan Chu Trinh) hoặc Madam Khánh nhân thập cẩm sốt gia truyền; (4) Bánh bao - bánh vạc (Hoa hồng trắng 533 Hai Bà Trưng); và (5) Nước thảo mộc sả chanh cánh sen Mót Hội An (150 Trần Phú).',
                'is_active' => true,
            ],
            [
                'title'     => 'Đặc sản trứ danh Quảng Nam: Mì Quảng Phú Chiêm, Bê thui Cầu Mống & Cơm gà Tam Kỳ',
                'keywords'  => 'đặc sản quảng nam, mì quảng phú chiêm, bê thui cầu mống, cơm gà tam kỳ, bánh tráng đập, phở sắn quế sơn',
                'content'   => 'Ẩm thực xứ Quảng dọc hành trình Đà Nẵng - Mỹ Sơn - Tam Kỳ nổi tiếng với: Bê thui Cầu Mống (Quốc lộ 1A, Điện Phương, Điện Bàn — bê non thui rơm da trong giòn, thịt hồng tái cuốn bánh tráng nhỏ, rau thơm Trà Quế chấm mắm cái cá cơm nguyên chất); Mì Quảng Phú Chiêm sợi tráng tay mỏng dẻo ăn kèm tôm thịt cua đồng và bánh tráng nướng giòn; cùng Cơm gà Tam Kỳ da giòn vàng ươm ăn kèm dưa chua đu đủ và bát canh lá giang thanh mát.',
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
