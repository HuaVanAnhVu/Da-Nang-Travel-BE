<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietHoaDonSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            // Hóa đơn 1 (Đơn 1 - Tour Bà Nà Hills, 2 người lớn + voucher -200k)
            [
                'ma_chi_tiet'    => 'CTHD01',
                'ma_hoa_don'     => 'HD01',
                'ten_khoan_muc'  => 'Vé Tour Bà Nà Hills - Cầu Vàng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 2,
                'don_gia'        => 1250000.00,
                'thanh_tien'     => 2500000.00,
            ],
            [
                'ma_chi_tiet'    => 'CTHD02',
                'ma_hoa_don'     => 'HD01',
                'ten_khoan_muc'  => 'Khuyến mãi Voucher HELLOVN10',
                'loai_khoan_muc' => 'giam_gia',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => -200000.00,
                'thanh_tien'     => -200000.00,
            ],

            // Hóa đơn 2 (Đơn 2 - Tour Bán Đảo Sơn Trà, 2 vé người lớn, voucher -60k)
            [
                'ma_chi_tiet'    => 'CTHD03',
                'ma_hoa_don'     => 'HD02',
                'ten_khoan_muc'  => 'Vé Tour Khám Phá Sơn Trà - Chùa Linh Ứng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 2,
                'don_gia'        => 550000.00,
                'thanh_tien'     => 1100000.00,
            ],
            [
                'ma_chi_tiet'    => 'CTHD04',
                'ma_hoa_don'     => 'HD02',
                'ten_khoan_muc'  => 'Mã giảm giá DADWEEKEND',
                'loai_khoan_muc' => 'giam_gia',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => -60000.00,
                'thanh_tien'     => -60000.00,
            ],

            // Hóa đơn 3 (Đơn 3 - Tour Cù Lao Chàm, 2 người lớn + 1 trẻ em)
            [
                'ma_chi_tiet'    => 'CTHD05',
                'ma_hoa_don'     => 'HD03',
                'ten_khoan_muc'  => 'Vé Tour Cù Lao Chàm Lặn Biển (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 2,
                'don_gia'        => 750000.00,
                'thanh_tien'     => 1500000.00,
            ],
            [
                'ma_chi_tiet'    => 'CTHD06',
                'ma_hoa_don'     => 'HD03',
                'ten_khoan_muc'  => 'Vé Tour Cù Lao Chàm Lặn Biển (Trẻ em)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'tre_em',
                'so_luong'       => 1,
                'don_gia'        => 300000.00,
                'thanh_tien'     => 300000.00,
            ],

            // Hóa đơn 4 (Đơn 4 - Tour Phố Cổ Hội An)
            [
                'ma_chi_tiet'    => 'CTHD07',
                'ma_hoa_don'     => 'HD04',
                'ten_khoan_muc'  => 'Vé Tour Phố Cổ Hội An & Thuyền Hoa Đăng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 1,
                'don_gia'        => 650000.00,
                'thanh_tien'     => 650000.00,
            ],
            [
                'ma_chi_tiet'    => 'CTHD08',
                'ma_hoa_don'     => 'HD04',
                'ten_khoan_muc'  => 'Phụ phí vé thuyền hoa đăng sông Hoài',
                'loai_khoan_muc' => 'phu_phi',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => 100000.00,
                'thanh_tien'     => 100000.00,
            ],

            // Hóa đơn 5 (Đơn 5 - Tour Ngũ Hành Sơn - Non Nước)
            [
                'ma_chi_tiet'    => 'CTHD09',
                'ma_hoa_don'     => 'HD05',
                'ten_khoan_muc'  => 'Vé Tour Khám Phá Ngũ Hành Sơn & Làng Đá (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 3,
                'don_gia'        => 500000.00,
                'thanh_tien'     => 1500000.00,
            ],
            [
                'ma_chi_tiet'    => 'CTHD10',
                'ma_hoa_don'     => 'HD05',
                'ten_khoan_muc'  => 'Ưu đãi nhóm bạn',
                'loai_khoan_muc' => 'giam_gia',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => -50000.00,
                'thanh_tien'     => -50000.00,
            ],

            // Hóa đơn 6 (Đơn 6 - Tour Rừng Dừa Bảy Mẫu)
            [
                'ma_chi_tiet'    => 'CTHD11',
                'ma_hoa_don'     => 'HD06',
                'ten_khoan_muc'  => 'Vé Tour Thuyền Thúng Rừng Dừa Bảy Mẫu (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 3,
                'don_gia'        => 450000.00,
                'thanh_tien'     => 1350000.00,
            ],

            // Hóa đơn 7 (Đơn 7 - Tour Suối Khoáng Núi Thần Tài)
            [
                'ma_chi_tiet'    => 'CTHD12',
                'ma_hoa_don'     => 'HD07',
                'ten_khoan_muc'  => 'Vé Tour Nghỉ Dưỡng Núi Thần Tài & Tắm Khoáng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 2,
                'don_gia'        => 850000.00,
                'thanh_tien'     => 1700000.00,
            ],
            [
                'ma_chi_tiet'    => 'CTHD13',
                'ma_hoa_don'     => 'HD07',
                'ten_khoan_muc'  => 'Mã giảm giá TRIAN2026',
                'loai_khoan_muc' => 'giam_gia',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => -50000.00,
                'thanh_tien'     => -50000.00,
            ],

            // Hóa đơn 8 (Đơn 8 - Tour Food Tour Ẩm Thực Đà Nẵng)
            [
                'ma_chi_tiet'    => 'CTHD14',
                'ma_hoa_don'     => 'HD08',
                'ten_khoan_muc'  => 'Vé Food Tour Ẩm Thực Đêm Đà Nẵng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 2,
                'don_gia'        => 350000.00,
                'thanh_tien'     => 700000.00,
            ],

            // Hóa đơn 9 (Đơn 9 - Tour Cố Đô Huế 1 Ngày)
            [
                'ma_chi_tiet'    => 'CTHD15',
                'ma_hoa_don'     => 'HD09',
                'ten_khoan_muc'  => 'Vé Tour Cố Đô Huế Từ Đà Nẵng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 1,
                'don_gia'        => 1150000.00,
                'thanh_tien'     => 1150000.00,
            ],
            [
                'ma_chi_tiet'    => 'CTHD16',
                'ma_hoa_don'     => 'HD09',
                'ten_khoan_muc'  => 'Phụ thu xe limousine cao cấp',
                'loai_khoan_muc' => 'phu_phi',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => 150000.00,
                'thanh_tien'     => 150000.00,
            ],

            // Hóa đơn 10 (Đơn 10 - Tour Du Thuyền Sông Hàn Cầu Rồng Phun Lửa)
            [
                'ma_chi_tiet'    => 'CTHD17',
                'ma_hoa_don'     => 'HD10',
                'ten_khoan_muc'  => 'Vé Du Thuyền Sông Hàn Ngắm Cầu Rồng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 4,
                'don_gia'        => 550000.00,
                'thanh_tien'     => 2200000.00,
            ],
        ];

        DB::table('chi_tiet_hoa_dons')->upsert($records, ['ma_chi_tiet']);

        // =========================================================================
        // ĐỒNG BỘ CHI TIẾT HÓA ĐƠN CHO TOÀN BỘ HÓA ĐƠN
        // =========================================================================
        $existingDetailHoaDonIds = DB::table('chi_tiet_hoa_dons')->pluck('ma_hoa_don')->toArray();
        $missingHoaDons = DB::table('hoa_dons')
            ->join('dat_tours', 'hoa_dons.ma_dat_tour', '=', 'dat_tours.ma_dat_tour')
            ->join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->join('tour_du_lichs', 'lich_khoi_hanhs.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->whereNotIn('hoa_dons.ma_hoa_don', $existingDetailHoaDonIds)
            ->select('hoa_dons.ma_hoa_don', 'dat_tours.so_nguoi', 'dat_tours.thanh_tien', 'tour_du_lichs.ten_tour', 'tour_du_lichs.gia_nguoi_lon')
            ->get();

        $maxChiTietId = 0;
        foreach (DB::table('chi_tiet_hoa_dons')->pluck('ma_chi_tiet') as $_code) {
            $_n = (int) preg_replace('/\D+/', '', (string) $_code);
            if ($_n > $maxChiTietId) $maxChiTietId = $_n;
        }
        $extraDetails = [];

        foreach ($missingHoaDons as $hd) {
            $maxChiTietId++;
            $soLuong = max(1, $hd->so_nguoi);
            $donGia = $hd->gia_nguoi_lon > 0 ? (float)$hd->gia_nguoi_lon : ($hd->thanh_tien / $soLuong);

            $extraDetails[] = [
                'ma_chi_tiet'    => 'CTHD' . str_pad((string)$maxChiTietId, 2, '0', STR_PAD_LEFT),
                'ma_hoa_don'     => $hd->ma_hoa_don,
                'ten_khoan_muc'  => 'Vé ' . $hd->ten_tour . ' (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => $soLuong,
                'don_gia'        => $donGia,
                'thanh_tien'     => $hd->thanh_tien,
            ];
        }

        if (!empty($extraDetails)) {
            foreach (array_chunk($extraDetails, 100) as $chunk) {
                DB::table('chi_tiet_hoa_dons')->upsert($chunk, ['ma_chi_tiet']);
            }
        }
    }
}
