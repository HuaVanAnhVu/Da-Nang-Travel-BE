<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhatKyNghiepVuSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('nhat_ky_nghiep_vus')->insert([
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
        ]);
    }
}
