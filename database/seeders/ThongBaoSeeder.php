<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThongBaoSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $records = [
            [
                'ma_thong_bao'   => 'TB01',
                'ma_nguoi_nhan'  => 'ND21', // Du khách Nguyễn Văn An
                'tieu_de'        => 'Xác nhận đặt tour thành công',
                'noi_dung'       => 'Đơn hàng ORD20261101001 của bạn đã được đối tác xác nhận. Chúc bạn có chuyến đi trọn vẹn!',
                'loai_thong_bao' => 'dat_tour',
                'trang_thai'     => 1,
                'created_at'     => $now->copy()->subDays(10),
                'updated_at'     => $now->copy()->subDays(10),
            ],
            [
                'ma_thong_bao'   => 'TB02',
                'ma_nguoi_nhan'  => 'ND11', // Đối tác Việt Discovery (Nguyễn Văn Đạt)
                'tieu_de'        => 'Có đơn đặt tour mới',
                'noi_dung'       => 'Khách hàng Nguyễn Văn An vừa đặt Tour VIP Bà Nà Hills. Vui lòng chuẩn bị đón tiếp chu đáo.',
                'loai_thong_bao' => 'dat_tour',
                'trang_thai'     => 1,
                'created_at'     => $now->copy()->subDays(10),
                'updated_at'     => $now->copy()->subDays(10),
            ],
            [
                'ma_thong_bao'   => 'TB03',
                'ma_nguoi_nhan'  => 'ND22', // Du khách Trần Thị Bình
                'tieu_de'        => 'Thanh toán thành công',
                'noi_dung'       => 'Giao dịch qua ví MoMo cho đơn hàng ORD20261101002 đã hoàn tất.',
                'loai_thong_bao' => 'dat_tour',
                'trang_thai'     => 1,
                'created_at'     => $now->copy()->subDays(9),
                'updated_at'     => $now->copy()->subDays(9),
            ],
            [
                'ma_thong_bao'   => 'TB04',
                'ma_nguoi_nhan'  => 'ND12', // Đối tác Sài Gòn Tourist (Lê Thị Thu Thảo)
                'tieu_de'        => 'Phê duyệt hồ sơ doanh nghiệp',
                'noi_dung'       => 'Hồ sơ pháp lý của Công Ty CP Lữ Hành Sài Gòn Tourist Partner đã được Quản trị viên xét duyệt thành công.',
                'loai_thong_bao' => 'kiem_duyet',
                'trang_thai'     => 1,
                'created_at'     => $now->copy()->subDays(8),
                'updated_at'     => $now->copy()->subDays(8),
            ],
            [
                'ma_thong_bao'   => 'TB05',
                'ma_nguoi_nhan'  => 'ND23', // Du khách Hoàng Thu Hà
                'tieu_de'        => 'Lịch khởi hành sắp diễn ra',
                'noi_dung'       => 'Tour Bà Nà Hills của bạn sẽ khởi hành lúc 07:30 ngày mai. Vui lòng có mặt đúng giờ tại điểm hẹn.',
                'loai_thong_bao' => 'nhac_nho',
                'trang_thai'     => 0,
                'created_at'     => $now->copy()->subDays(7),
                'updated_at'     => $now->copy()->subDays(7),
            ],
            [
                'ma_thong_bao'   => 'TB06',
                'ma_nguoi_nhan'  => 'ND24', // Du khách Đặng Quang Huy
                'tieu_de'        => 'Ưu đãi đặc quyền dành riêng cho bạn',
                'noi_dung'       => 'Tặng bạn mã voucher CRUISE50K giảm 50.000đ khi đặt bất kỳ tour du thuyền sông Hàn trong tuần này!',
                'loai_thong_bao' => 'he_thong',
                'trang_thai'     => 0,
                'created_at'     => $now->copy()->subDays(5),
                'updated_at'     => $now->copy()->subDays(5),
            ],
            [
                'ma_thong_bao'   => 'TB07',
                'ma_nguoi_nhan'  => 'ND01', // Super Admin
                'tieu_de'        => 'Báo cáo vi phạm mới cần xử lý',
                'noi_dung'       => 'Du khách đã gửi báo cáo sai lệch thông tin địa điểm Chợ Đêm Sơn Trà.',
                'loai_thong_bao' => 'kiem_duyet',
                'trang_thai'     => 1,
                'created_at'     => $now->copy()->subDays(4),
                'updated_at'     => $now->copy()->subDays(4),
            ],
            [
                'ma_thong_bao'   => 'TB08',
                'ma_nguoi_nhan'  => 'ND25', // Du khách Vũ Mai Phương
                'tieu_de'        => 'Nhắc nhở hoàn tất thanh toán',
                'noi_dung'       => 'Đơn hàng ORD20261101008 sẽ hết hạn giữ chỗ sau 60 phút. Vui lòng thanh toán để bảo đảm quyền lợi.',
                'loai_thong_bao' => 'nhac_nho',
                'trang_thai'     => 0,
                'created_at'     => $now->copy()->subDays(2),
                'updated_at'     => $now->copy()->subDays(2),
            ],
            [
                'ma_thong_bao'   => 'TB09',
                'ma_nguoi_nhan'  => 'ND26', // Du khách Trương Quốc Bảo
                'tieu_de'        => 'Đánh giá chuyến đi của bạn',
                'noi_dung'       => 'Bạn vừa hoàn thành Tour Lặn Biển Cù Lao Chàm! Hãy để lại nhận xét và chia sẻ hình ảnh đẹp nhé.',
                'loai_thong_bao' => 'he_thong',
                'trang_thai'     => 0,
                'created_at'     => $now->copy()->subDay(),
                'updated_at'     => $now->copy()->subDay(),
            ],
            [
                'ma_thong_bao'   => 'TB10',
                'ma_nguoi_nhan'  => 'ND27', // Du khách Lê Thị Mai
                'tieu_de'        => 'Chào mừng bạn đến với Đà Nẵng Smart Tour',
                'noi_dung'       => 'Khám phá các tour trải nghiệm hàng đầu Đà Nẵng với công nghệ AI cá nhân hóa lịch trình thông minh.',
                'loai_thong_bao' => 'he_thong',
                'trang_thai'     => 1,
                'created_at'     => $now->copy(),
                'updated_at'     => $now->copy(),
            ],
        ];

        // Bổ sung 65 thông báo đa chiều (TB11 - TB75, tổng 75 thông báo) cho Du khách, Đối tác & Quản trị viên
        $extraNotifications = [
            ['ND77', 'Hồ sơ đối tác đã được phê duyệt', 'Chúc mừng Công ty TNHH Lữ Hành Di Sản Hội An Heritage Tours (DT11) đã được kích hoạt chính thức trên hệ thống.', 'kiem_duyet', 1, 40],
            ['ND78', 'Hồ sơ đối tác đã được phê duyệt', 'Hồ sơ pháp lý của Mỹ Sơn Champa Travel (DT12) đã vượt qua vòng thẩm định lữ hành nội địa & quốc tế.', 'kiem_duyet', 1, 38],
            ['ND79', 'Hồ sơ đối tác đã được phê duyệt', 'Cù Lao Chàm Sea Explorer (DT13) đã được phê duyệt vận hành tuyến cano đảo Cù Lao Chàm.', 'kiem_duyet', 1, 35],
            ['ND80', 'Hồ sơ đối tác đã được phê duyệt', 'Đông Giang Eco Travel (DT14) đã được cấp quyền đăng tải tour sinh thái miền núi Quảng Nam.', 'kiem_duyet', 1, 32],
            ['ND81', 'Hồ sơ đối tác đã được phê duyệt', 'Hải Vân - Lăng Cô Adventure (DT15) đã được kích hoạt tài khoản đối tác doanh nghiệp.', 'kiem_duyet', 1, 30],
            ['ND82', 'Hồ sơ đối tác đã được phê duyệt', 'Xứ Quảng Craft & Eco (DT16) đã được duyệt hồ sơ hợp tác trải nghiệm làng nghề Hội An.', 'kiem_duyet', 1, 28],
            ['ND83', 'Hồ sơ đối tác đã được phê duyệt', 'Cố Đô - Bạch Mã Discovery (DT17) đã sẵn sàng mở bán các tuyến liên kết Đà Nẵng - Huế.', 'kiem_duyet', 1, 25],
            ['ND03', 'Hồ sơ đối tác mới chờ thẩm định', 'Doanh nghiệp Nam Hội An Wonder Travel (DT18) vừa nộp giấy phép kinh doanh chờ xét duyệt.', 'kiem_duyet', 0, 4],
            ['ND84', 'Đã tiếp nhận hồ sơ đăng ký đối tác', 'Hồ sơ DT18 của bạn đang được bộ phận Quản lý Đối tác thẩm định trong vòng 24-48 giờ làm việc.', 'kiem_duyet', 1, 4],
            ['ND15', 'Tour mới đã được duyệt hiển thị', 'Tour Khám Phá Thánh Địa Mỹ Sơn Chuyên Sâu (TOUR29) đã được Admin phê duyệt mở bán.', 'kiem_duyet', 1, 24],
            ['ND11', 'Tour mới đã được duyệt hiển thị', 'Tour Phố Cổ Hội An - Rừng Dừa Bảy Mẫu - Hoa Đăng Sông Hoài (TOUR30) đã được duyệt lên sàn.', 'kiem_duyet', 1, 23],
            ['ND16', 'Tour mới đã được duyệt hiển thị', 'Tour Cano Cao Tốc Đảo Cù Lao Chàm - Hòn Dài (TOUR31) đã được phê duyệt.', 'kiem_duyet', 1, 22],
            ['ND13', 'Tour mới đã được duyệt hiển thị', 'Tour Giải Trí VinWonders Nam Hội An & River Safari (TOUR32) đã được kích hoạt mở bán.', 'kiem_duyet', 1, 21],
            ['ND15', 'Tour mới đã được duyệt hiển thị', 'Combo Công Viên Ấn Tượng & Show Ký Ức Hội An (TOUR33) đã sẵn sàng nhận khách.', 'kiem_duyet', 1, 20],
            ['ND12', 'Tour mới đã được duyệt hiển thị', 'Tour Tam Làng Nghề Cổ Hội An: Thanh Hà - Trà Quế - Kim Bồng (TOUR34) đã được phê duyệt.', 'kiem_duyet', 1, 19],
            ['ND11', 'Tour 2N1Đ mới đã được duyệt', 'Tour Sinh Thái Đại Ngàn Cổng Trời Đông Giang 2N1Đ (TOUR35) đã được duyệt hiển thị.', 'kiem_duyet', 1, 18],
            ['ND16', 'Tour mới đã được duyệt hiển thị', 'Tour Hải Vân Quan - Đầm Lập An - Vịnh Lăng Cô & VQG Bạch Mã (TOUR38) đã được duyệt.', 'kiem_duyet', 1, 17],
            ['ND02', 'Có 2 tour mới chờ kiểm duyệt', 'Đối tác DT07 và DT08 vừa gửi yêu cầu xét duyệt TOUR45 và TOUR46.', 'kiem_duyet', 0, 2],
            ['ND89', 'Xác nhận đặt tour Mỹ Sơn thành công', 'Đơn đặt tour DD31 đi Thánh Địa Mỹ Sơn & Sông Thu Bồn đã được thanh toán 1.600.000đ qua VietQR.', 'dat_tour', 1, 16],
            ['ND90', 'Xác nhận đặt tour Hội An thành công', 'Đơn DD32 tham quan Rừng Dừa Bảy Mẫu & Phố cổ Hội An (3 khách) đã được đối tác Việt Discovery xác nhận.', 'dat_tour', 1, 13],
            ['ND91', 'Thanh toán VietQR hoàn tất', 'Hệ thống đã ghi nhận 3.130.000đ cho đơn DD33 Tour Cano Cù Lao Chàm - Lặn San Hô Hòn Dài.', 'dat_tour', 1, 11],
            ['ND92', 'Vé điện tử VinWonders Nam Hội An', 'Đơn DD34 (4 khách) của bạn đã sẵn sàng. Mã QR vào cổng đã được đính kèm trong chi tiết đơn đặt tour.', 'dat_tour', 1, 14],
            ['ND93', 'Xác nhận chỗ ngồi Show Ký Ức Hội An', 'Đơn DD35 xem đại nhạc cảnh Ký Ức Hội An (3 vé khán đài High) đã được xác nhận thành công.', 'dat_tour', 1, 10],
            ['ND94', 'Hoàn thành chuyến trải nghiệm làng nghề', 'Cảm ơn bạn đã tham gia Tour Tam Làng Nghề Thanh Hà - Trà Quế - Kim Bồng (DD36). Hãy chia sẻ đánh giá nhé!', 'he_thong', 1, 7],
            ['ND95', 'Xác nhận phòng nghỉ Cổng Trời Đông Giang', 'Đơn DD37 (2N1Đ) của bạn đã được sắp xếp phòng hướng thác tại Fivitel Đông Giang.', 'dat_tour', 1, 18],
            ['ND96', 'Xác nhận đặt tour Nam Quảng Nam', 'Đơn DD38 tham quan Hồ Phú Ninh - Làng bích họa Tam Thanh & Tượng đài Mẹ Thứ đã được duyệt.', 'dat_tour', 1, 12],
            ['ND97', 'Xác nhận lịch trình Lộc Yên - Mỹ Sơn', 'Đơn DD39 của bạn đã được Heritage Routes xác nhận xe đón lúc 07:15 sáng.', 'dat_tour', 1, 8],
            ['ND98', 'Lưu ý hành trang trekking Bạch Mã', 'Đơn DD40 chinh phục Hải Vân Quan - Lăng Cô - VQG Bạch Mã: vui lòng mang giày thể thao bám tốt.', 'nhac_nho', 1, 14],
            ['ND99', 'Đã ghi nhận thực đơn chay cho đoàn', 'Đối tác Sài Gòn Tourist đã chuẩn bị 3 suất ăn chay thanh đạm cho đơn DD41 đi Thiền Viện Trúc Lâm Bạch Mã.', 'dat_tour', 1, 7],
            ['ND100', 'Xác nhận đặt tour biển An Bàng', 'Đơn DD42 nghỉ dưỡng Biển An Bàng & Thưởng trà Hội An đã thanh toán 1.130.000đ.', 'dat_tour', 1, 6],
            ['ND101', 'Xác nhận workshop đèn lồng Hội An', 'Đơn DD43 Kiến trúc Di sản Faifo đã bao gồm suất học làm đèn lồng lụa cho 3 khách.', 'dat_tour', 1, 5],
            ['ND102', 'Xác nhận gói kỷ niệm ngày cưới 2N1Đ', 'Đơn DD44 Liên tuyến Mỹ Sơn - Hội An - Cù Lao Chàm đã được nâng cấp trang trí phòng hoa tươi miễn phí.', 'dat_tour', 1, 17],
            ['ND103', 'Xác nhận đón sân bay Đà Nẵng', 'Điều hành tour đã xếp xe đón chuyến bay VN118 lúc 07:15 cho đơn DD45 Liên tuyến 3N2Đ của bạn.', 'dat_tour', 1, 20],
            ['ND104', 'Xác nhận Đại hành trình 4N3Đ', 'Đơn DD46 (8.280.000đ) kết nối Đà Nẵng - Hội An - Mỹ Sơn - Lăng Cô - Bạch Mã đã thanh toán thành công.', 'dat_tour', 1, 22],
            ['ND106', 'Sẵn sàng đêm Glamping Đèo Hải Vân', 'Đơn DD48 cắm trại săn mây Hải Vân Quan & vịnh Lăng Cô đã được xác nhận lều đôi số 05.', 'dat_tour', 1, 8],
            ['ND108', 'Xác nhận bàn VIP Du thuyền Sông Hàn', 'Đơn DD50 Tiệc tối Fine Dining đã được giữ bàn mũi tàu tầng 2 ngắm Cầu Rồng.', 'dat_tour', 1, 15],
            ['ND114', 'Nhắc lịch khởi hành sáng ngày mai', 'Tour Thánh Địa Mỹ Sơn & Sông Thu Bồn (DD56) khởi hành lúc 07:30 ngày mai tại sảnh Hilton Đà Nẵng.', 'nhac_nho', 0, 1],
            ['ND15',  'Đơn đặt tour mới DD56 đã thanh toán', 'Khách hàng Mai Hoàng Khang vừa thanh toán 2.420.000đ cho lịch LKH44 ngày mai.', 'dat_tour', 1, 3],
            ['ND115', 'Nhắc lịch khởi hành chiều hôm nay', 'Tour Phố Cổ Hội An - Rừng Dừa - Hoa Đăng (DD57) sẽ đón bạn lúc 14:00 chiều nay.', 'nhac_nho', 0, 0],
            ['ND37',  'Xác nhận đặt tour Cù Lao Chàm (DD58)', 'Đoàn 4 khách của bạn trên lịch LKH50 đã được chuẩn bị sẵn áo phao trẻ em và thực đơn không cay.', 'dat_tour', 0, 2],
            ['ND38',  'Xác nhận đặt tour VinWonders (DD59)', 'Đơn DD59 đi VinWonders Nam Hội An (3.050.000đ) đã thanh toán thành công qua chuyển khoản ngân hàng.', 'dat_tour', 0, 2],
            ['ND39',  'Vé Show Ký Ức Hội An tối mai (DD60)', 'Đơn DD60 đã được xác nhận. Đừng quên có mặt tại Cầu Ánh Trăng trước 16:30 để xem minishow!', 'nhac_nho', 0, 1],
            ['ND40',  'Xác nhận kỳ nghỉ Đông Giang 2N1Đ (DD61)', 'Đơn DD61 lịch LKH62 đã được giữ phòng khách sạn Fivitel Đông Giang thành công.', 'dat_tour', 0, 2],
            ['ND41',  'Nhắc chuẩn bị trekking VQG Bạch Mã (DD62)', 'Lịch LKH71 khởi hành sau 2 ngày nữa, hướng dẫn viên đã chuẩn bị sẵn 2 gậy leo núi cho bạn.', 'nhac_nho', 0, 1],
            ['ND42',  'Xác nhận đơn VIP Liên tuyến Quảng Nam (DD63)', 'Đơn DD63 trị giá 5.550.000đ (đã áp mã VIPMEMBER30 giảm 1.500.000đ) đã được Việt Discovery xác nhận.', 'dat_tour', 1, 4],
            ['ND43',  'Xác nhận tour trăng mật 3N2Đ (DD64)', 'Chúc mừng Dương Kiều Oanh đặt thành công Tour Liên tuyến Đà Nẵng - Bà Nà - Hội An - Mỹ Sơn.', 'dat_tour', 0, 3],
            ['ND44',  'Xác nhận Đại hành trình di sản 4N3Đ (DD65)', 'Đơn DD65 (11.730.000đ) cho gia đình 3 khách đã được xác nhận và xuất hóa đơn HD65.', 'dat_tour', 1, 4],
            ['ND45',  'Xác nhận đặt tour Bà Nà Hills (DD66)', 'Đơn DD66 lịch LKH91 đã được thanh toán 2.300.000đ, xe đón tại 312 Hùng Vương.', 'dat_tour', 0, 2],
            ['ND46',  'Nhắc nhở thanh toán giữ chỗ DD67', 'Đơn DD67 Tour Ngũ Hành Sơn - Phố Cổ Hội An (1.950.000đ) đang chờ thanh toán VietQR để chốt vé.', 'nhac_nho', 0, 1],
            ['ND47',  'Nhắc nhở hoàn tất thanh toán DD68', 'Đơn DD68 Hành trình Mỹ Sơn - Hội An của bạn còn thời hạn giữ chỗ trong 20 giờ tới.', 'nhac_nho', 0, 1],
            ['ND48',  'Hoàn tiền 100% đơn hủy tour DD69', 'Kế toán hệ thống đã hoàn trả 1.500.000đ về tài khoản ngân hàng của bạn cho đơn hủy DD69 đúng hạn.', 'dat_tour', 1, 4],
            ['ND87',  'Đã xử lý lệnh hoàn tiền HD69', 'Giao dịch hoàn tiền GD69 trị giá 1.500.000đ cho khách hàng Trương Bá Đạt đã đối soát thành công.', 'he_thong', 1, 4],
            ['ND49',  'Xác nhận nhóm Glamping Hải Vân (DD70)', 'Đơn DD70 (4 khách - 4.600.000đ) trên lịch LKH98 đã được Miền Trung Explorer xác nhận.', 'dat_tour', 0, 2],
            ['ND85',  'Chiến dịch Voucher Di Sản Xứ Quảng sôi động', 'Các mã giảm giá HERITAGE15, CHAMISLAND10 và SMARTTRIP20 đã đạt hơn 180 lượt áp dụng trong tháng.', 'he_thong', 1, 3],
            ['ND86',  'Điều phối hướng dẫn viên cuối tuần hoàn tất', 'Toàn bộ 98 lịch khởi hành LKH01..LKH98 đã được phân công hướng dẫn viên đối tác đầy đủ.', 'he_thong', 1, 2],
            ['ND88',  'Mạng lưới đối tác mở rộng lên 18 doanh nghiệp', 'Hệ thống vừa kết nạp thêm 7 đối tác lữ hành uy tín tại Hội An, Mỹ Sơn, Đông Giang và Lăng Cô - Huế.', 'kiem_duyet', 1, 5],
            ['ND07',  'Báo cáo góp ý địa điểm mới BC34, BC35', 'Có 3 phản hồi thông tin địa điểm Chùa Cầu & Show Ký Ức Hội An đang chờ kiểm duyệt viên xử lý.', 'kiem_duyet', 0, 1],
            ['ND08',  'Đã duyệt 255 đánh giá mới từ du khách', 'Loạt đánh giá thực tế 4-5 sao cho các điểm tham quan Hội An, Mỹ Sơn, Quảng Nam và Huế đã hiển thị.', 'kiem_duyet', 1, 1],
            ['ND50',  'Gợi ý AI Lịch trình Hội An - Mỹ Sơn 3N2Đ', 'Thuật toán SmartTrip AI vừa ra mắt bộ điểm đến mới với hơn 250 địa điểm tham quan Đà Nẵng - Quảng Nam - Huế!', 'he_thong', 0, 2],
            ['ND55',  'Ưu đãi mùa lễ hội đèn lồng phố Hội', 'Nhập mã HERITAGE15 giảm ngay 15% khi đặt các tour Thánh Địa Mỹ Sơn, Ký Ức Hội An và Làng nghề cổ.', 'he_thong', 0, 3],
            ['ND60',  'Khám phá thiên nhiên Cổng Trời Đông Giang', 'Trải nghiệm săn mây Cầu kính Ngọc Rồng và văn hóa Cơ Tu 2N1Đ chỉ từ 1.890.000đ/khách.', 'he_thong', 0, 4],
            ['ND65',  'Cẩm nang du lịch Cù Lao Chàm mùa biển đẹp', 'Thời tiết biển Cửa Đại - Cù Lao Chàm nắng đẹp, tầm nhìn lặn ngắm san hô đạt trên 12m tuần này!', 'he_thong', 1, 5],
            ['ND70',  'Đánh giá của bạn giúp cộng đồng du lịch tốt hơn', 'Cảm ơn bài nhận xét chi tiết của bạn về cung đường Hải Vân Quan - Đầm Lập An - Vịnh Lăng Cô.', 'he_thong', 1, 6],
            ['ND109', 'Cảm ơn bạn đã đồng hành cùng SmartTrip', 'Chuyến đi Làng lụa Hội An & Thả hoa đăng sông Hoài (DD51) của bạn đã hoàn tất tốt đẹp.', 'he_thong', 1, 7],
            ['ND112', 'Mời đánh giá chuyến đi Mỹ Sơn vừa qua', 'Hãy chia sẻ cảm nhận của bạn sau hành trình khám phá Thánh Địa Mỹ Sơn (đơn DD54) để nhận ưu đãi lần sau!', 'nhac_nho', 0, 5],
        ];

        foreach ($extraNotifications as $idx => [$receiverId, $title, $content, $type, $isRead, $daysAgo]) {
            $tbNum = 11 + $idx;
            $createdAt = $now->copy()->subDays($daysAgo)->subHours($tbNum % 12);
            $records[] = [
                'ma_thong_bao'   => 'TB' . str_pad((string) $tbNum, 2, '0', STR_PAD_LEFT),
                'ma_nguoi_nhan'  => $receiverId,
                'tieu_de'        => $title,
                'noi_dung'       => $content,
                'loai_thong_bao' => $type,
                'trang_thai'     => $isRead,
                'created_at'     => $createdAt,
                'updated_at'     => $createdAt,
            ];
        }

        DB::table('thong_baos')->upsert($records, ['ma_thong_bao']);
    }
}
