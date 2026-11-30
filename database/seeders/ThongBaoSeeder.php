<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThongBaoSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('thong_baos')->insert([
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
        ]);
    }
}
