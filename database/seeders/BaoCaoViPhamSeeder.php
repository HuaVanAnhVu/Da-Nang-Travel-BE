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

        DB::table('bao_cao_vi_phams')->upsert($records, ['ma_bao_cao']);
    }
}
