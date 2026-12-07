<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BaoCaoViPhamSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $records = [
            [
                'ma_bao_cao'       => 'BC01',
                'nguoi_bao_cao_id' => 'ND21', // Nguyễn Văn An
                'ma_dia_diem'      => 'POI05', // Chợ Đêm Sơn Trà
                'ma_tour'          => null,
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'sai_thong_tin',
                'mo_ta'            => 'Giá giữ xe và một số sạp ẩm thực niêm yết chênh lệch so với thực tế.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 'AD01', // Super Admin
                'ket_qua_xu_ly'    => 'Đã liên hệ ban quản lý xác minh và bổ sung thông tin lưu ý bảng giá.',
                'ngay_xu_ly'       => $now->copy()->subDays(4),
                'created_at'       => $now->copy()->subDays(6),
                'updated_at'       => $now->copy()->subDays(4),
            ],
            [
                'ma_bao_cao'       => 'BC02',
                'nguoi_bao_cao_id' => 'ND22', // Trần Thị Bình
                'ma_dia_diem'      => null,
                'ma_tour'          => null,
                'ma_danh_gia'      => 'DG05',
                'loai_ly_do'       => 'spam',
                'mo_ta'            => 'Bình luận nghi vấn quảng cáo chéo dịch vụ vận chuyển ngoài luồng.',
                'trang_thai_xu_ly' => 'bac_bo',
                'nguoi_xu_ly_id'   => 'AD02', // Lê Thị Kim Ngân (Kiểm duyệt viên)
                'ket_qua_xu_ly'    => 'Đánh giá mang tính chia sẻ trải nghiệm cá nhân hợp lệ, không vi phạm.',
                'ngay_xu_ly'       => $now->copy()->subDays(2),
                'created_at'       => $now->copy()->subDays(3),
                'updated_at'       => $now->copy()->subDays(2),
            ],
            [
                'ma_bao_cao'       => 'BC03',
                'nguoi_bao_cao_id' => 'ND23', // Hoàng Thu Hà
                'ma_dia_diem'      => 'POI01', // Bà Nà Hills
                'ma_tour'          => null,
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'sai_thong_tin',
                'mo_ta'            => 'Giờ vận hành cáp treo chuyến cuối có sự thay đổi vào mùa đông.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 'AD01',
                'ket_qua_xu_ly'    => 'Đã cập nhật khung giờ mở cửa và lịch cáp treo mùa thấp điểm.',
                'ngay_xu_ly'       => $now->copy()->subDays(3),
                'created_at'       => $now->copy()->subDays(5),
                'updated_at'       => $now->copy()->subDays(3),
            ],
            [
                'ma_bao_cao'       => 'BC04',
                'nguoi_bao_cao_id' => 'ND24', // Đặng Quang Huy
                'ma_dia_diem'      => null,
                'ma_tour'          => 'TOUR03', // Tour Cù Lao Chàm
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'khong_phu_hop',
                'mo_ta'            => 'Yêu cầu làm rõ các trường hợp du khách say sóng hoặc người có tiền sử tim mạch.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 'AD02',
                'ket_qua_xu_ly'    => 'Đã nhắc nhở đối tác cập nhật điều kiện sức khỏe vào phần lưu ý tour.',
                'ngay_xu_ly'       => $now->copy()->subDays(2),
                'created_at'       => $now->copy()->subDays(4),
                'updated_at'       => $now->copy()->subDays(2),
            ],
            [
                'ma_bao_cao'       => 'BC05',
                'nguoi_bao_cao_id' => 'ND25', // Vũ Mai Phương
                'ma_dia_diem'      => 'POI04', // Cầu Rồng
                'ma_tour'          => null,
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'sai_thong_tin',
                'mo_ta'            => 'Lịch phun lửa phun nước vào ngày lễ cần ghi rõ khung giờ cụ thể.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 'AD01',
                'ket_qua_xu_ly'    => 'Đã bổ sung thông báo lịch biểu diễn 21h00 thứ Bảy, Chủ Nhật và các dịp lễ lớn.',
                'ngay_xu_ly'       => $now->copy()->subDays(1),
                'created_at'       => $now->copy()->subDays(3),
                'updated_at'       => $now->copy()->subDays(1),
            ],
            [
                'ma_bao_cao'       => 'BC06',
                'nguoi_bao_cao_id' => 'ND26', // Trương Quốc Bảo
                'ma_dia_diem'      => null,
                'ma_tour'          => 'TOUR08', // Food Tour
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'sai_thong_tin',
                'mo_ta'            => 'Quán bánh xèo trong lịch trình tour đã dời địa điểm sang đường mới.',
                'trang_thai_xu_ly' => 'cho_xu_ly',
                'nguoi_xu_ly_id'   => null,
                'ket_qua_xu_ly'    => null,
                'ngay_xu_ly'       => null,
                'created_at'       => $now->copy()->subDays(2),
                'updated_at'       => $now->copy()->subDays(2),
            ],
            [
                'ma_bao_cao'       => 'BC07',
                'nguoi_bao_cao_id' => 'ND27', // Lê Thị Mai
                'ma_dia_diem'      => null,
                'ma_tour'          => null,
                'ma_danh_gia'      => 'DG03',
                'loai_ly_do'       => 'spam',
                'mo_ta'            => 'Bình luận chứa liên kết dẫn ngoài khả nghi.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 'AD02',
                'ket_qua_xu_ly'    => 'Đã kiểm tra nội dung và lọc bỏ các từ khóa quảng cáo.',
                'ngay_xu_ly'       => $now->copy()->subDay(),
                'created_at'       => $now->copy()->subDays(2),
                'updated_at'       => $now->copy()->subDay(),
            ],
            [
                'ma_bao_cao'       => 'BC08',
                'nguoi_bao_cao_id' => 'ND28', // Nguyễn Đức Thắng
                'ma_dia_diem'      => 'POI07', // Núi Thần Tài
                'ma_tour'          => null,
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'khong_phu_hop',
                'mo_ta'            => 'Hình ảnh review có xuất hiện thông tin cá nhân chưa được sự đồng ý.',
                'trang_thai_xu_ly' => 'dang_xu_ly',
                'nguoi_xu_ly_id'   => 'AD02',
                'ket_qua_xu_ly'    => 'Đang liên hệ hai bên đối chất và yêu cầu làm mờ khuôn mặt trong ảnh.',
                'ngay_xu_ly'       => null,
                'created_at'       => $now->copy()->subDay(),
                'updated_at'       => $now->copy()->subHours(8),
            ],
            [
                'ma_bao_cao'       => 'BC09',
                'nguoi_bao_cao_id' => 'ND29', // Phan Nhật Minh
                'ma_dia_diem'      => null,
                'ma_tour'          => 'TOUR10', // Du thuyền sông Hàn
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'sai_thong_tin',
                'mo_ta'            => 'Thông tin bến cảng xuất phát đang ghi bến cũ đối diện bảo tàng Chăm.',
                'trang_thai_xu_ly' => 'dang_xu_ly',
                'nguoi_xu_ly_id'   => 'AD01',
                'ket_qua_xu_ly'    => 'Đang yêu cầu đối tác cập nhật lại vị trí bến du thuyền mới.',
                'ngay_xu_ly'       => null,
                'created_at'       => $now->copy()->subHours(12),
                'updated_at'       => $now->copy()->subHours(2),
            ],
            [
                'ma_bao_cao'       => 'BC10',
                'nguoi_bao_cao_id' => 'ND21', // Nguyễn Văn An
                'ma_dia_diem'      => 'POI10', // Đèo Hải Vân
                'ma_tour'          => null,
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'khong_phu_hop',
                'mo_ta'            => 'Cảnh báo đoạn sương mù dày đặc và trơn trượt vào buổi sáng sớm.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 'AD01',
                'ket_qua_xu_ly'    => 'Đã ghim khuyến cáo an toàn đường đèo trong phần kinh nghiệm du lịch.',
                'ngay_xu_ly'       => $now->copy(),
                'created_at'       => $now->copy()->subHours(6),
                'updated_at'       => $now->copy(),
            ],
            [
                'ma_bao_cao'       => 'BC11',
                'nguoi_bao_cao_id' => 'ND22', // Trần Thị Bình
                'ma_dia_diem'      => null,
                'ma_tour'          => 'TOUR13', // Tour Trekking Đỉnh Bàn Cờ
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'sai_thong_tin',
                'mo_ta'            => 'Khung giờ đón khách thực tế bị lệch 30 phút so với thông tin tour trên hệ thống.',
                'trang_thai_xu_ly' => 'cho_xu_ly',
                'nguoi_xu_ly_id'   => null,
                'ket_qua_xu_ly'    => null,
                'ngay_xu_ly'       => null,
                'created_at'       => $now->copy()->subHours(4),
                'updated_at'       => $now->copy()->subHours(4),
            ],
            [
                'ma_bao_cao'       => 'BC12',
                'nguoi_bao_cao_id' => 'ND23', // Hoàng Thu Hà
                'ma_dia_diem'      => 'POI06', // Rạn Nam Ô
                'ma_tour'          => null,
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'khong_phu_hop',
                'mo_ta'            => 'Hình ảnh có rác thải cần ban quản lý khu vực dọn dẹp để đảm bảo mỹ quan du lịch.',
                'trang_thai_xu_ly' => 'cho_xu_ly',
                'nguoi_xu_ly_id'   => null,
                'ket_qua_xu_ly'    => null,
                'ngay_xu_ly'       => null,
                'created_at'       => $now->copy()->subHours(2),
                'updated_at'       => $now->copy()->subHours(2),
            ],
        ];

        // Bổ sung 24 báo cáo vi phạm & góp ý dữ liệu thực tế (BC13 - BC36, tổng 36 bản ghi)
        $extraReportsSpec = [
            ['BC13', 'ND89', 'POI151', null,     null,   'sai_thong_tin', 'Khung giờ biểu diễn múa Chăm Apsara tại Thánh Địa Mỹ Sơn buổi chiều thay đổi sang 14h00 và 15h30.', 'da_xu_ly', 'AD02', 'Đã đối chiếu Ban quản lý Di sản Mỹ Sơn và cập nhật lịch diễn múa Chăm mới nhất.', 18],
            ['BC14', 'ND90', 'POI152', null,     null,   'sai_thong_tin', 'Cần ghi chú rõ quy định nghiêm cấm mang túi nilon dùng một lần khi lên cano ra đảo Cù Lao Chàm.', 'da_xu_ly', 'AD07', 'Đã bổ sung cảnh báo sinh thái bắt buộc trong phần mô tả địa điểm Cù Lao Chàm.', 17],
            ['BC15', 'ND91', null,     'TOUR18', null,   'sai_thong_tin', 'Điểm tập trung bãi tắm T20 đang thi công vỉa hè, đề xuất dời điểm đón sang bãi tắm Mỹ Khê cổng chính.', 'da_xu_ly', 'AD01', 'Đã yêu cầu đối tác cập nhật lại tọa độ điểm hẹn đón khách.', 16],
            ['BC16', 'ND92', null,     null,     'DG18', 'khong_phu_hop', 'Nội dung đánh giá dùng từ ngữ quy chụp nặng nề khi chưa có kết luận xác minh từ hai phía.', 'da_xu_ly', 'AD02', 'Đã tạm ẩn đánh giá DG18 và chuyển bộ phận CSKH đối soát biên bản hành trình.', 15],
            ['BC17', 'ND93', 'POI153', null,     null,   'sai_thong_tin', 'Lịch trình show nhạc nước 3D Mapping tại VinWonders Nam Hội An bắt đầu lúc 19h10 thay vì 19h30.', 'da_xu_ly', 'AD08', 'Đã cập nhật chính xác khung giờ biểu diễn nhạc nước buổi tối.', 14],
            ['BC18', 'ND94', null,     null,     'DG19', 'spam',          'Đánh giá chứa từ khóa nhạy cảm chưa có hóa đơn đặt tour hợp lệ đi kèm.', 'da_xu_ly', 'AD02', 'Hệ thống tự động gắn cờ và kiểm duyệt viên xác nhận giữ trạng thái ẩn.', 13],
            ['BC19', 'ND95', 'POI162', null,     null,   'sai_thong_tin', 'Đoạn đường QL14G lên Cổng Trời Đông Giang có sương mù dày sau 17h00, nên khuyến cáo khách đi ban ngày.', 'da_xu_ly', 'AD07', 'Đã thêm lưu ý an toàn di chuyển đường đèo miền núi vào mô tả POI162.', 12],
            ['BC20', 'ND96', 'POI167', null,     null,   'sai_thong_tin', 'Di tích Hải Vân Quan vừa áp dụng quét mã QR thuyết minh tự động đa ngôn ngữ tại cổng chính.', 'da_xu_ly', 'AD01', 'Đã bổ sung thông tin tiện ích thuyết minh số hóa cho Hải Vân Quan.', 11],
            ['BC21', 'ND97', null,     'TOUR19', null,   'khong_phu_hop', 'Tour ghép đoàn buổi tối phố cổ Hội An cần ghi rõ số lượng khách tối đa trên mỗi thuyền hoa đăng.', 'da_xu_ly', 'AD08', 'Đã yêu cầu đối tác niêm yết tối đa 4 khách/thuyền gỗ và trang bị đủ áo phao.', 10],
            ['BC22', 'ND98', 'POI169', null,     null,   'sai_thong_tin', 'Đường mòn xuống chân Thác Đỗ Quyên VQG Bạch Mã có bậc dốc ẩm sau mưa cần cảnh báo giày chống trượt.', 'da_xu_ly', 'AD02', 'Đã cập nhật khuyến nghị trang phục leo núi bắt buộc tại POI169.', 9],
            ['BC23', 'ND99', null,     null,     'DG16', 'spam',          'Người dùng báo cáo nhầm đánh giá 3 sao về thời tiết sương mù trên Bà Nà Hills.', 'bac_bo',   'AD07', 'Nội dung đánh giá khách quan trung thực về trải nghiệm thời tiết, không vi phạm quy chuẩn.', 8],
            ['BC24', 'ND100', 'POI185', null,    null,   'lua_dao',       'Phản ánh tình trạng một số cò mồi tự phát bên ngoài bến thuyền sông Hoài báo giá cao hơn vé niêm yết.', 'da_xu_ly', 'AD01', 'Đã bổ sung bảng giá vé niêm yết chính thức của Ban quản lý bến thuyền Hội An để du khách nhận biết.', 7],
            ['BC25', 'ND101', 'POI160', null,    null,   'sai_thong_tin', 'Cần làm rõ quy định trang phục lịch sự (không mặc quần váy quá ngắn) khi vào Hội Quán Phúc Kiến.', 'da_xu_ly', 'AD08', 'Đã thêm hướng dẫn quy tắc ứng xử văn minh tại điểm di tích tín ngưỡng.', 7],
            ['BC26', 'ND102', null,     'TOUR29', null,  'sai_thong_tin', 'Đề nghị ghi rõ điểm đón phụ tại trung tâm phố cổ Hội An cho khách lưu trú tại Quảng Nam đi Mỹ Sơn.', 'da_xu_ly', 'AD02', 'Đối tác Heritage Routes đã cập nhật điểm đón phụ tại đường Hai Bà Trưng, Hội An.', 6],
            ['BC27', 'ND103', 'POI227', null,    null,   'sai_thong_tin', 'Quán Bánh Mì Phượng giờ cao điểm buổi trưa xếp hàng 15-20 phút, nên gợi ý khung giờ vắng khách.', 'bac_bo',   'AD07', 'Thông tin giờ mở cửa hiện tại chính xác, thời gian chờ phụ thuộc lượng khách thực tế.', 5],
            ['BC28', 'ND104', 'POI170', null,    null,   'sai_thong_tin', 'Chuyến đò cuối cùng từ Thiền Viện Trúc Lâm Bạch Mã qua Hồ Truồi về bến kết thúc lúc 16h45.', 'da_xu_ly', 'AD02', 'Đã cập nhật giờ hoạt động bến đò Hồ Truồi để du khách chủ động lịch trình.', 5],
            ['BC29', 'ND105', null,     'TOUR31', null,  'khong_phu_hop', 'Cần lưu ý phụ nữ mang thai trên 5 tháng không được phép đi cano cao tốc ra đảo theo quy định cảng vụ.', 'da_xu_ly', 'AD01', 'Đã bổ sung quy định an toàn hàng hải của Cảng vụ Cửa Đại vào điều khoản tour.', 4],
            ['BC30', 'ND106', 'POI168', null,    null,   'sai_thong_tin', 'Con đường cát rẽ nước tại Đầm Lập An chỉ lộ rõ khi thủy triều xuống buổi sáng hoặc chiều muộn.', 'da_xu_ly', 'AD08', 'Đã bổ sung mẹo canh lịch thủy triều chụp ảnh đẹp cho du khách.', 3],
            ['BC31', 'ND107', null,     null,     'DG12', 'spam',         'Báo cáo kiểm tra tự động do bình luận nhắc lại tên thương hiệu nhiều lần.', 'bac_bo',   'AD02', 'Đã rà soát thủ công, đây là đánh giá thực tế của khách đã hoàn thành đơn tour.', 3],
            ['BC32', 'ND108', 'POI202', null,    null,   'sai_thong_tin', 'Giá vé gộp tuyến Đại Nội Huế - Lăng Khải Định - Lăng Minh Mạng tiết kiệm hơn mua lẻ từng điểm.', 'dang_xu_ly', 'AD07', 'Đang cập nhật bảng giá vé tuyến liên kết của Trung tâm Bảo tồn Di tích Cố đô Huế.', 2],
            ['BC33', 'ND110', null,     'TOUR35', null,  'sai_thong_tin', 'Nhiệt độ ban đêm tại Đông Giang xuống khoảng 18 độ C, cần nhắc khách mang áo khoác nhẹ.', 'dang_xu_ly', 'AD08', 'Đang phối hợp đối tác bổ sung danh mục hành lý khuyến nghị.', 2],
            ['BC34', 'ND112', 'POI181', null,    null,   'sai_thong_tin', 'Đề xuất cập nhật bộ ảnh mới nhất của Chùa Cầu Hội An sau khi hoàn thành trùng tu.', 'cho_xu_ly', null,   null, 1],
            ['BC35', 'ND114', 'POI154', null,    null,   'sai_thong_tin', 'Show Ký Ức Hội An nghỉ biểu diễn định kỳ vào tối thứ Ba hàng tuần, cần hiển thị rõ trên lịch AI.', 'cho_xu_ly', null,   null, 1],
            ['BC36', 'ND115', null,     'TOUR42', null,  'sai_thong_tin', 'Khách hỏi thêm tùy chọn nâng hạng phòng River View tại boutique hotel Hội An trong tour 2N1Đ.', 'cho_xu_ly', null,   null, 0],
        ];

        foreach ($extraReportsSpec as [$bcCode, $reporterId, $poiId, $tourId, $dgId, $reasonType, $desc, $status, $handlerId, $resultText, $daysAgo]) {
            $createdAt = $now->copy()->subDays($daysAgo)->subHours(3);
            $processedAt = ($status === 'da_xu_ly' || $status === 'bac_bo') ? $createdAt->copy()->addHours(6) : null;
            $records[] = [
                'ma_bao_cao'       => $bcCode,
                'nguoi_bao_cao_id' => $reporterId,
                'ma_dia_diem'      => $poiId,
                'ma_tour'          => $tourId,
                'ma_danh_gia'      => $dgId,
                'loai_ly_do'       => $reasonType,
                'mo_ta'            => $desc,
                'trang_thai_xu_ly' => $status,
                'nguoi_xu_ly_id'   => $handlerId,
                'ket_qua_xu_ly'    => $resultText,
                'ngay_xu_ly'       => $processedAt,
                'created_at'       => $createdAt,
                'updated_at'       => $processedAt ?? $createdAt->copy()->addHour(),
            ];
        }

        DB::table('bao_cao_vi_phams')->upsert($records, ['ma_bao_cao']);
    }
}
