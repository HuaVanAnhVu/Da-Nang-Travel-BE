<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhatKyNghiepVuSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $records = [
            // 1. Phê duyệt đối tác Viet Discovery
            [
                'ma_nhat_ky'         => 'NK01',
                'ma_nguoi_thuc_hien' => 'ND01', // Super Admin
                'ma_doi_tac'         => 'DT01',
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => null,
                'trang_thai_cu'      => 'cho_duyet',
                'trang_thai_moi'     => 'da_duyet',
                'hanh_dong'          => 'phe_duyet',
                'ly_do'              => 'Hồ sơ pháp lý giấy phép kinh doanh lữ hành quốc tế đầy đủ hợp lệ',
                'created_at'         => $now->copy()->subDays(15),
                'updated_at'         => $now->copy()->subDays(15),
            ],
            // 2. Phê duyệt đối tác Sài Gòn Tourist Partner
            [
                'ma_nhat_ky'         => 'NK02',
                'ma_nguoi_thuc_hien' => 'ND01', // Super Admin
                'ma_doi_tac'         => 'DT02',
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => null,
                'trang_thai_cu'      => 'cho_duyet',
                'trang_thai_moi'     => 'da_duyet',
                'hanh_dong'          => 'phe_duyet',
                'ly_do'              => 'Doanh nghiệp đạt tiêu chuẩn du lịch lữ hành và dịch vụ uy tín',
                'created_at'         => $now->copy()->subDays(14),
                'updated_at'         => $now->copy()->subDays(14),
            ],
            // 3. Phê duyệt tour 1 (Bà Nà Hills)
            [
                'ma_nhat_ky'         => 'NK03',
                'ma_nguoi_thuc_hien' => 'ND01', // Super Admin
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR01',
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => null,
                'trang_thai_cu'      => 'cho_duyet',
                'trang_thai_moi'     => 'da_duyet',
                'hanh_dong'          => 'phe_duyet',
                'ly_do'              => 'Lộ trình và giá tour phù hợp chính sách niêm yết trên sàn',
                'created_at'         => $now->copy()->subDays(12),
                'updated_at'         => $now->copy()->subDays(12),
            ],
            // 4. Phê duyệt tour 2 (Sơn Trà)
            [
                'ma_nhat_ky'         => 'NK04',
                'ma_nguoi_thuc_hien' => 'ND02', // Kiểm duyệt viên Lê Thị Kim Ngân
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => 'TOUR02',
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => null,
                'trang_thai_cu'      => 'cho_duyet',
                'trang_thai_moi'     => 'da_duyet',
                'hanh_dong'          => 'phe_duyet',
                'ly_do'              => 'Thông tin thời gian và phương tiện di chuyển đạt chuẩn an toàn',
                'created_at'         => $now->copy()->subDays(11),
                'updated_at'         => $now->copy()->subDays(11),
            ],
            // 5. Khách đặt tour 1 thành công
            [
                'ma_nhat_ky'         => 'NK05',
                'ma_nguoi_thuc_hien' => 'ND21', // Du khách Nguyễn Văn An
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => 'DD01',
                'trang_thai_cu'      => null,
                'trang_thai_moi'     => 'cho_xac_nhan',
                'hanh_dong'          => 'tao_don',
                'ly_do'              => 'Khách hàng hoàn tất thanh toán VNPay trực tuyến',
                'created_at'         => $now->copy()->subDays(10),
                'updated_at'         => $now->copy()->subDays(10),
            ],
            // 6. Đối tác xác nhận đơn 1
            [
                'ma_nhat_ky'         => 'NK06',
                'ma_nguoi_thuc_hien' => 'ND11', // Đối tác 1 (Việt Discovery - Nguyễn Văn Đạt)
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => 'DD01',
                'trang_thai_cu'      => 'cho_xac_nhan',
                'trang_thai_moi'     => 'da_xac_nhan',
                'hanh_dong'          => 'doi_trang_thai',
                'ly_do'              => 'Đã xếp hướng dẫn viên và phương tiện đón khách đúng hẹn',
                'created_at'         => $now->copy()->subDays(10),
                'updated_at'         => $now->copy()->subDays(10),
            ],
            // 7. Khách đặt tour 2
            [
                'ma_nhat_ky'         => 'NK07',
                'ma_nguoi_thuc_hien' => 'ND22', // Du khách Trần Thị Bình
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => 'DD02',
                'trang_thai_cu'      => null,
                'trang_thai_moi'     => 'cho_xac_nhan',
                'hanh_dong'          => 'tao_don',
                'ly_do'              => 'Khách hàng thanh toán ví MoMo',
                'created_at'         => $now->copy()->subDays(9),
                'updated_at'         => $now->copy()->subDays(9),
            ],
            // 8. Đối tác xác nhận đơn 2
            [
                'ma_nhat_ky'         => 'NK08',
                'ma_nguoi_thuc_hien' => 'ND12', // Đối tác 2 (Sài Gòn Tourist - Lê Thị Thu Thảo)
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => 'DD02',
                'trang_thai_cu'      => 'cho_xac_nhan',
                'trang_thai_moi'     => 'da_xac_nhan',
                'hanh_dong'          => 'doi_trang_thai',
                'ly_do'              => 'Xác nhận giữ chỗ xe đưa đón tour bán đảo',
                'created_at'         => $now->copy()->subDays(9),
                'updated_at'         => $now->copy()->subDays(9),
            ],
            // 9. Duyệt hiển thị đánh giá
            [
                'ma_nhat_ky'         => 'NK09',
                'ma_nguoi_thuc_hien' => 'ND02', // Lê Thị Kim Ngân (Kiểm duyệt viên)
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => 'DG01',
                'ma_dat_tour'        => null,
                'trang_thai_cu'      => 'cho_duyet',
                'trang_thai_moi'     => 'hien_thi',
                'hanh_dong'          => 'phe_duyet',
                'ly_do'              => 'Nội dung nhận xét tích cực, văn minh, phù hợp văn hóa du lịch',
                'created_at'         => $now->copy()->subDays(5),
                'updated_at'         => $now->copy()->subDays(5),
            ],
            // 10. Hoàn thành tour 1
            [
                'ma_nhat_ky'         => 'NK10',
                'ma_nguoi_thuc_hien' => 'ND11', // Đối tác 1 (Việt Discovery)
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => 'DD01',
                'trang_thai_cu'      => 'da_xac_nhan',
                'trang_thai_moi'     => 'hoan_thanh',
                'hanh_dong'          => 'doi_trang_thai',
                'ly_do'              => 'Đoàn khách kết thúc chuyến tham quan an toàn tốt đẹp',
                'created_at'         => $now->copy()->subDays(2),
                'updated_at'         => $now->copy()->subDays(2),
            ],
        ];

        // Bổ sung 65 nhật ký nghiệp vụ kiểm duyệt, đặt tour & vận hành (NK11 - NK75, tổng 75 bản ghi)
        // [actor, doi_tac, dia_diem, tour, danh_gia, dat_tour, old_st, new_st, action, reason, days_ago]
        $extraLogsSpec = [
            // Phê duyệt 7 đối tác mới DT11..DT17 & xử lý DT09, DT10
            ['ND01', 'DT09', null,     null,     null,    null,   'cho_duyet',    'can_bo_sung',  'tu_choi',        'Yêu cầu bổ sung chứng thư bảo lãnh ngân hàng lữ hành nội địa', 29],
            ['ND01', 'DT10', null,     null,     null,    null,   'cho_duyet',    'tu_choi',      'tu_choi',        'Mã số thuế không khớp dữ liệu đăng ký kinh doanh vận tải thủy', 28],
            ['ND01', 'DT11', null,     null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Phê duyệt hồ sơ Công ty TNHH Lữ Hành Di Sản Hội An Heritage Tours', 27],
            ['ND03', 'DT12', null,     null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Phê duyệt hồ sơ Công ty CP Du Lịch Văn Hóa Mỹ Sơn Champa Travel', 26],
            ['ND01', 'DT13', null,     null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Đủ giấy phép vận tải cano SB tuyến Cửa Đại - Đảo Cù Lao Chàm', 25],
            ['ND03', 'DT14', null,     null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Đạt chuẩn an toàn vận hành du lịch sinh thái Đông Giang - Quảng Nam', 24],
            ['ND01', 'DT15', null,     null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Phê duyệt đối tác Hải Vân - Lăng Cô Adventure liên tuyến Huế - Đà Nẵng', 23],
            ['ND02', 'DT16', null,     null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Phê duyệt hồ sơ Làng Nghề Xứ Quảng Craft & Eco tại Thanh Hà - Hội An', 22],
            ['ND88', 'DT17', null,     null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Phê duyệt hồ sơ Công ty CP Du Lịch Liên Tuyến Cố Đô - Bạch Mã Discovery', 21],

            // Kiểm duyệt các địa điểm POI nổi bật Hội An, Mỹ Sơn, Quảng Nam, Huế (POI151..POI170)
            ['ND02', null,   'POI151', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Xác thực tọa độ GPS, giá vé 150.000đ và mô tả Di sản UNESCO Thánh Địa Mỹ Sơn', 20],
            ['ND02', null,   'POI152', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt điểm đến Khu dự trữ sinh quyển thế giới Đảo Cù Lao Chàm', 20],
            ['ND07', null,   'POI153', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt thông tin tổ hợp giải trí VinWonders Nam Hội An & River Safari', 19],
            ['ND07', null,   'POI154', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt thông tin Công viên Ấn Tượng & Show thực cảnh Ký Ức Hội An', 19],
            ['ND08', null,   'POI155', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Xác nhận thông tin Làng Gốm Thanh Hà & Công Viên Đất Nung Hội An', 18],
            ['ND08', null,   'POI156', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt điểm trải nghiệm sinh thái nông nghiệp Làng Rau Trà Quế Hội An', 18],
            ['ND02', null,   'POI160', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt hồ sơ di tích kiến trúc Hội Quán Phúc Kiến Phố Cổ Hội An', 17],
            ['ND02', null,   'POI161', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt hồ sơ di tích quốc gia Nhà Cổ Tấn Ký 200 năm tuổi', 17],
            ['ND07', null,   'POI162', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Khu du lịch sinh thái Cổng Trời Đông Giang đạt chuẩn dữ liệu AI', 16],
            ['ND07', null,   'POI163', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Khu du lịch sinh thái Hồ Phú Ninh - Tam Kỳ Quảng Nam', 16],
            ['ND08', null,   'POI167', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt di tích cấp quốc gia Hải Vân Quan - Thiên hạ đệ nhất hùng quan', 15],
            ['ND08', null,   'POI168', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt thắng cảnh Vịnh Biển Lăng Cô & Đầm Lập An - Phú Lộc', 15],
            ['ND02', null,   'POI169', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt tuyến sinh thái Vườn Quốc Gia Bạch Mã - Ngũ Hồ & Thác Đỗ Quyên', 14],
            ['ND02', null,   'POI170', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt điểm du lịch tâm linh Thiền Viện Trúc Lâm Bạch Mã Hồ Truồi', 14],
            ['ND07', null,   'POI241', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Kiểm tra hợp lệ link đặt phòng chính thức Four Seasons Resort The Nam Hai', 13],
            ['ND08', null,   'POI244', null,     null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Kiểm tra hợp lệ link đặt phòng chính thức Banyan Tree Lang Co Resort', 13],

            // Kiểm duyệt các Tour du lịch mới (TOUR17..TOUR44)
            ['ND01', null,   null,     'TOUR17', null,    null,   'cho_duyet',    'can_bo_sung',  'tu_choi',        'Yêu cầu bổ sung hình ảnh phương tiện xe đưa đón thực tế', 18],
            ['ND01', null,   null,     'TOUR19', null,    null,   'cho_duyet',    'tu_choi',      'tu_choi',        'Chưa đính kèm cam kết an toàn áo phao thuyền đêm trên sông', 18],
            ['ND01', null,   null,     'TOUR29', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Tour Khám Phá Thánh Địa Mỹ Sơn Chuyên Sâu & Sông Thu Bồn', 17],
            ['ND01', null,   null,     'TOUR30', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Tour Phố Cổ Hội An - Rừng Dừa Bảy Mẫu - Thả Hoa Đăng', 17],
            ['ND02', null,   null,     'TOUR31', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Tour Cano Cao Tốc Đảo Cù Lao Chàm - Hòn Dài & Bãi Ông', 16],
            ['ND02', null,   null,     'TOUR32', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Tour Giải Trí VinWonders Nam Hội An & River Safari', 16],
            ['ND01', null,   null,     'TOUR33', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Combo Công Viên Ấn Tượng & Đại Nhạc Cảnh Ký Ức Hội An', 15],
            ['ND07', null,   null,     'TOUR34', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Tour Tam Làng Nghề Cổ Hội An: Thanh Hà - Trà Quế - Kim Bồng', 15],
            ['ND01', null,   null,     'TOUR35', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Tour Sinh Thái Đại Ngàn Cổng Trời Đông Giang 2N1Đ', 14],
            ['ND07', null,   null,     'TOUR36', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Tour Hồ Phú Ninh - Làng Bích Họa Tam Thanh & Tượng Đài Mẹ Thứ', 14],
            ['ND08', null,   null,     'TOUR38', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Tour Chinh Phục Hải Vân Quan - Đầm Lập An - Lăng Cô - Bạch Mã', 13],
            ['ND01', null,   null,     'TOUR42', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Tour Liên Tuyến Quảng Nam Di Sản 2N1Đ Mỹ Sơn - Hội An - Cù Lao Chàm', 12],
            ['ND01', null,   null,     'TOUR43', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Tour Liên Tuyến Di Sản Miền Trung 3N2Đ', 12],
            ['ND01', null,   null,     'TOUR44', null,    null,   'cho_duyet',    'da_duyet',     'phe_duyet',      'Duyệt Đại Hành Trình Con Đường Di Sản 4N3Đ Đà Nẵng - Quảng Nam - Huế', 11],

            // Nhật ký đặt tour, xác nhận, hoàn thành & hủy hoàn tiền (DD31..DD70)
            ['ND89', null,   null,     null,     null,    'DD31', null,           'cho_xac_nhan', 'tao_don',        'Du khách tạo đơn đặt tour Thánh Địa Mỹ Sơn & áp mã HERITAGE15', 16],
            ['ND15', null,   null,     null,     null,    'DD31', 'cho_xac_nhan', 'da_xac_nhan',  'doi_trang_thai', 'Đối tác xác nhận thanh toán VietQR 1.600.000đ và xếp xe đón Hội An', 16],
            [null,   null,   null,     null,     null,    'DD31', 'da_xac_nhan',  'hoan_thanh',   'doi_trang_thai', 'Hệ thống tự động đồng bộ hoàn thành sau khi kết thúc lịch LKH43', 14],
            ['ND90', null,   null,     null,     null,    'DD32', null,           'cho_xac_nhan', 'tao_don',        'Gia đình khách Hà Nội đặt tour Hội An - Rừng Dừa - Hoa Đăng', 13],
            ['ND11', null,   null,     null,     null,    'DD32', 'cho_xac_nhan', 'da_xac_nhan',  'doi_trang_thai', 'Xác nhận đơn DD32 và bố trí áo phao trẻ em cho bé 8 tuổi', 13],
            ['ND91', null,   null,     null,     null,    'DD33', null,           'cho_xac_nhan', 'tao_don',        'Nhóm 4 khách đặt Tour Cano Cù Lao Chàm - Hòn Dài', 11],
            ['ND16', null,   null,     null,     null,    'DD33', 'cho_xac_nhan', 'hoan_thanh',   'doi_trang_thai', 'Đoàn hoàn thành chuyến lặn ngắm san hô Cù Lao Chàm an toàn', 9],
            ['ND92', null,   null,     null,     null,    'DD34', null,           'cho_xac_nhan', 'tao_don',        'Khách Huế đặt 4 vé Tour VinWonders Nam Hội An & River Safari', 14],
            ['ND13', null,   null,     null,     null,    'DD34', 'cho_xac_nhan', 'hoan_thanh',   'doi_trang_thai', 'Hoàn tất phục vụ đoàn gia đình tham quan VinWonders Nam Hội An', 12],
            ['ND95', null,   null,     null,     null,    'DD37', null,           'cho_xac_nhan', 'tao_don',        'Đặt gói nghỉ dưỡng 2N1Đ Cổng Trời Đông Giang áp mã DISCOVERY500', 18],
            ['ND11', null,   null,     null,     null,    'DD37', 'cho_xac_nhan', 'hoan_thanh',   'doi_trang_thai', 'Kết thúc tốt đẹp hành trình săn mây Cầu kính Ngọc Rồng 2N1Đ', 15],
            ['ND103', null,  null,     null,     null,    'DD45', null,           'cho_xac_nhan', 'tao_don',        'Đặt tour Liên tuyến 3N2Đ áp mã VIPMEMBER30 giảm 1.500.000đ', 20],
            ['ND12', null,   null,     null,     null,    'DD45', 'cho_xac_nhan', 'hoan_thanh',   'doi_trang_thai', 'Hoàn thành đón tiễn sân bay và phục vụ trọn gói đoàn 3N2Đ', 16],
            ['ND104', null,  null,     null,     null,    'DD46', null,           'cho_xac_nhan', 'tao_don',        'Đặt Đại hành trình 4N3Đ Đà Nẵng - Hội An - Mỹ Sơn - Lăng Cô - Bạch Mã', 22],
            ['ND13', null,   null,     null,     null,    'DD46', 'cho_xac_nhan', 'hoan_thanh',   'doi_trang_thai', 'Đoàn hoàn thành xuất sắc chương trình xuyên di sản miền Trung 4N3Đ', 17],
            ['ND114', null,  null,     null,     null,    'DD56', null,           'cho_xac_nhan', 'tao_don',        'Khách đặt 3 chỗ lịch LKH44 đi Thánh Địa Mỹ Sơn sáng mai', 3],
            ['ND15', null,   null,     null,     null,    'DD56', 'cho_xac_nhan', 'da_xac_nhan',  'doi_trang_thai', 'Đã xác nhận thanh toán và gửi thông tin HDV phụ trách đoàn', 3],
            ['ND42', null,   null,     null,     null,    'DD63', null,           'da_xac_nhan',  'tao_don',        'Thanh toán tức thời VietQR và tự động xác nhận giữ chỗ LKH83', 4],
            ['ND44', null,   null,     null,     null,    'DD65', null,           'da_xac_nhan',  'tao_don',        'Xác nhận đơn gia đình 11.730.000đ trên lịch LKH89 Đại hành trình 4N3Đ', 4],
            ['ND48', null,   null,     null,     null,    'DD69', 'da_xac_nhan',  'da_huy',       'doi_trang_thai', 'Khách hủy trước 7 ngày khởi hành, đủ điều kiện hoàn tiền 100%', 4],
            ['ND87', null,   null,     null,     null,    'DD69', 'da_thanh_toan','hoan_tien',    'phe_duyet',      'Kế toán duyệt hoàn 1.500.000đ qua chuyển khoản ngân hàng cho HD69', 4],

            // Kiểm duyệt ẩn/hiển thị đánh giá cộng đồng
            ['ND02', null,   null,     null,     'DG18',  null,   'hien_thi',     'bi_an',        'an',             'Tạm ẩn đánh giá chứa từ khóa quy chụp để xác minh biên bản tour', 10],
            ['ND02', null,   null,     null,     'DG19',  null,   'hien_thi',     'bi_an',        'an',             'Ẩn đánh giá chứa từ khóa nhạy cảm scam theo bộ lọc cộng đồng', 8],
            ['ND07', null,   null,     null,     'DG234', null,   'cho_duyet',    'hien_thi',     'phe_duyet',      'Duyệt hiển thị bài đánh giá thực tế 5 sao về Thánh Địa Mỹ Sơn', 5],
            ['ND08', null,   null,     null,     'DG240', null,   'cho_duyet',    'hien_thi',     'phe_duyet',      'Duyệt hiển thị đánh giá trải nghiệm River Safari VinWonders Nam Hội An', 4],
            ['ND02', null,   null,     null,     'DG450', null,   'cho_duyet',    'hien_thi',     'phe_duyet',      'Duyệt hiển thị nhận xét 5 sao của khách sau khi hoàn thành TOUR29', 2],
        ];

        foreach ($extraLogsSpec as $idx => [$actorId, $dtId, $poiId, $tourId, $dgId, $ddId, $oldSt, $newSt, $action, $reason, $daysAgo]) {
            $nkNum = 11 + $idx;
            $createdAt = $now->copy()->subDays($daysAgo)->subHours($nkNum % 10);
            $records[] = [
                'ma_nhat_ky'         => 'NK' . str_pad((string) $nkNum, 2, '0', STR_PAD_LEFT),
                'ma_nguoi_thuc_hien' => $actorId,
                'ma_doi_tac'         => $dtId,
                'ma_dia_diem'        => $poiId,
                'ma_tour'            => $tourId,
                'ma_danh_gia'        => $dgId,
                'ma_dat_tour'        => $ddId,
                'trang_thai_cu'      => $oldSt,
                'trang_thai_moi'     => $newSt,
                'hanh_dong'          => $action,
                'ly_do'              => $reason,
                'created_at'         => $createdAt,
                'updated_at'         => $createdAt,
            ];
        }

        DB::table('nhat_ky_nghiep_vus')->upsert($records, ['ma_nhat_ky']);
    }
}
