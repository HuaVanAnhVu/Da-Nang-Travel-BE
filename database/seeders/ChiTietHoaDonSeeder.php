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
                'ten_khoan_muc'  => 'Vé Tour Di Sản Xứ Quảng: Mỹ Sơn - Hội An Từ Đà Nẵng (Người lớn)',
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

        // Bổ sung 72 dòng chi tiết hóa đơn tường minh (CTHD18 - CTHD89) cho HD31..HD70
        $extraLineItemsSpec = [
            // HD31 (DD31 - Mỹ Sơn 2NL, VC07 -180k = 1.600.000)
            ['HD31', 'Vé Tour Thánh Địa Mỹ Sơn - Múa Chăm Apsara (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 890000.00],
            ['HD31', 'Ưu đãi Voucher HERITAGE15', 'giam_gia', null, 1, -180000.00],
            // HD32 (DD32 - Hội An Rừng Dừa 2NL + 1TE, VC01 -190k = 1.740.000)
            ['HD32', 'Vé Tour Phố Cổ Hội An - Rừng Dừa - Hoa Đăng (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 720000.00],
            ['HD32', 'Vé Tour Phố Cổ Hội An - Rừng Dừa - Hoa Đăng (Trẻ em)', 'gia_goc', 'tre_em', 1, 490000.00],
            ['HD32', 'Ưu đãi Voucher HELLOVN10', 'giam_gia', null, 1, -190000.00],
            // HD33 (DD33 - Cù Lao Chàm Cano 4NL, VC08 -150k = 3.130.000)
            ['HD33', 'Vé Tour Cano Cù Lao Chàm - Lặn San Hô Hòn Dài (Người lớn)', 'gia_goc', 'nguoi_lon', 4, 820000.00],
            ['HD33', 'Ưu đãi Voucher CHAMISLAND10', 'giam_gia', null, 1, -150000.00],
            // HD34 (DD34 - VinWonders Nam Hội An 2NL + 2TE, VC03 -400k = 3.600.000)
            ['HD34', 'Vé Tour VinWonders Nam Hội An & River Safari (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 1150000.00],
            ['HD34', 'Vé Tour VinWonders Nam Hội An & River Safari (Trẻ em)', 'gia_goc', 'tre_em', 2, 850000.00],
            ['HD34', 'Ưu đãi Voucher SMARTTRIP20', 'giam_gia', null, 1, -400000.00],
            // HD35 (DD35 - Ký Ức Hội An 3NL, VC07 -250k = 2.690.000)
            ['HD35', 'Combo Công Viên Ấn Tượng & Show Ký Ức Hội An (Người lớn)', 'gia_goc', 'nguoi_lon', 3, 980000.00],
            ['HD35', 'Ưu đãi Voucher HERITAGE15', 'giam_gia', null, 1, -250000.00],
            // HD36 (DD36 - Tam Làng Nghề Hội An 2NL = 1.280.000)
            ['HD36', 'Vé Tour Tam Làng Nghề Cổ Thanh Hà - Trà Quế - Kim Bồng (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 640000.00],
            // HD37 (DD37 - Đông Giang 2N1Đ 3NL, VC02 -500k = 5.170.000)
            ['HD37', 'Vé Tour Sinh Thái Cổng Trời Đông Giang 2N1Đ (Người lớn)', 'gia_goc', 'nguoi_lon', 3, 1890000.00],
            ['HD37', 'Ưu đãi Voucher DISCOVERY500', 'giam_gia', null, 1, -500000.00],
            // HD38 (DD38 - Hồ Phú Ninh - Tam Thanh 4NL, VC06 -300k = 2.860.000)
            ['HD38', 'Vé Tour Hồ Phú Ninh - Làng Bích Họa Tam Thanh (Người lớn)', 'gia_goc', 'nguoi_lon', 4, 790000.00],
            ['HD38', 'Ưu đãi Voucher DANANGFEST', 'giam_gia', null, 1, -300000.00],
            // HD39 (DD39 - Lộc Yên & Mỹ Sơn 2NL = 1.520.000)
            ['HD39', 'Vé Tour Làng Cổ Lộc Yên Tiên Phước & Mỹ Sơn (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 760000.00],
            // HD40 (DD40 - Hải Vân - Lăng Cô - Bạch Mã 3NL, VC01 -200k = 2.650.000)
            ['HD40', 'Vé Tour Hải Vân Quan - Lăng Cô - VQG Bạch Mã (Người lớn)', 'gia_goc', 'nguoi_lon', 3, 950000.00],
            ['HD40', 'Ưu đãi Voucher HELLOVN10', 'giam_gia', null, 1, -200000.00],
            // HD41 (DD41 - Thiền Viện Trúc Lâm Bạch Mã 2NL + 1TE = 1.840.000)
            ['HD41', 'Vé Tour Thiền Viện Trúc Lâm Bạch Mã & Vịnh Lăng Cô (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 680000.00],
            ['HD41', 'Vé Tour Thiền Viện Trúc Lâm Bạch Mã & Vịnh Lăng Cô (Trẻ em)', 'gia_goc', 'tre_em', 1, 480000.00],
            // HD42 (DD42 - An Bàng - Cửa Đại 2NL, VC05 -50k = 1.130.000)
            ['HD42', 'Vé Tour Nghỉ Dưỡng Biển An Bàng - Cửa Đại & Trà Hội An (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 590000.00],
            ['HD42', 'Ưu đãi Voucher CRUISE50K', 'giam_gia', null, 1, -50000.00],
            // HD43 (DD43 - Kiến trúc Faifo 3NL = 1.680.000)
            ['HD43', 'Vé Tour Kiến Trúc Di Sản Faifo Phúc Kiến - Tấn Ký - Chùa Cầu (Người lớn)', 'gia_goc', 'nguoi_lon', 3, 560000.00],
            // HD44 (DD44 - Liên tuyến 2N1Đ 2NL, VC02 -500k = 4.200.000)
            ['HD44', 'Vé Tour Liên Tuyến Mỹ Sơn - Hội An - Cù Lao Chàm 2N1Đ (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 2350000.00],
            ['HD44', 'Ưu đãi Voucher DISCOVERY500', 'giam_gia', null, 1, -500000.00],
            // HD45 (DD45 - Liên tuyến 3N2Đ 2NL + 1TE, VC10 -1.500k = 8.470.000)
            ['HD45', 'Vé Tour Liên Tuyến Di Sản Đà Nẵng - Bà Nà - Hội An - Mỹ Sơn 3N2Đ (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 3690000.00],
            ['HD45', 'Vé Tour Liên Tuyến Di Sản Đà Nẵng - Bà Nà - Hội An - Mỹ Sơn 3N2Đ (Trẻ em)', 'gia_goc', 'tre_em', 1, 2590000.00],
            ['HD45', 'Ưu đãi Đặc Quyền VIPMEMBER30', 'giam_gia', null, 1, -1500000.00],
            // HD46 (DD46 - Đại hành trình 4N3Đ 2NL, VC10 -1.500k = 8.280.000)
            ['HD46', 'Vé Đại Hành Trình Đà Nẵng - Hội An - Mỹ Sơn - Lăng Cô - Bạch Mã 4N3Đ (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 4890000.00],
            ['HD46', 'Ưu đãi Đặc Quyền VIPMEMBER30', 'giam_gia', null, 1, -1500000.00],
            // HD47..HD70
            ['HD47', 'Vé Tour Làng Gốm Thanh Hà & Làng Mộc Kim Bồng (Người lớn)', 'gia_goc', 'nguoi_lon', 3, 460000.00],
            ['HD48', 'Vé Tour Glamping Đèo Hải Vân & Bình Minh Vịnh Lăng Cô (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 1250000.00],
            ['HD48', 'Ưu đãi Voucher SMARTTRIP20', 'giam_gia', null, 1, -400000.00],
            ['HD49', 'Combo VIP WOW Pass Bà Nà Hills (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 1450000.00],
            ['HD49', 'Combo VIP WOW Pass Bà Nà Hills (Trẻ em)', 'gia_goc', 'tre_em', 1, 1150000.00],
            ['HD49', 'Ưu đãi Voucher SUNWORLD100', 'giam_gia', null, 1, -100000.00],
            ['HD50', 'Vé Tiệc Tối Fine Dining Du Thuyền 5 Sao Sông Hàn (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 950000.00],
            ['HD50', 'Ưu đãi Voucher CRUISE50K', 'giam_gia', null, 1, -50000.00],
            ['HD51', 'Vé Tour Làng Lụa Hội An & Thả Hoa Đăng Sông Hoài (Người lớn)', 'gia_goc', 'nguoi_lon', 3, 580000.00],
            ['HD52', 'Vé Tour Trượt Thác Hòa Phú Thành (Người lớn)', 'gia_goc', 'nguoi_lon', 4, 680000.00],
            ['HD52', 'Ưu đãi Voucher HELLOVN10', 'giam_gia', null, 1, -200000.00],
            ['HD53', 'Vé City Tour Bảo Tàng Chăm - Cầu Rồng - Chợ Hàn (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 520000.00],
            ['HD54', 'Vé Hành Trình Di Sản Mỹ Sơn - Phố Cổ Hội An (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 850000.00],
            ['HD54', 'Ưu đãi Voucher HERITAGE15', 'giam_gia', null, 1, -250000.00],
            ['HD55', 'Vé Tour Sinh Thái Cù Lao Chàm - Bãi Chồng (Người lớn)', 'gia_goc', 'nguoi_lon', 3, 750000.00],
            ['HD55', 'Ưu đãi Voucher CHAMISLAND10', 'giam_gia', null, 1, -150000.00],
            ['HD56', 'Vé Tour Thánh Địa Mỹ Sơn - Múa Chăm Apsara (Người lớn)', 'gia_goc', 'nguoi_lon', 3, 890000.00],
            ['HD56', 'Ưu đãi Voucher HERITAGE15', 'giam_gia', null, 1, -250000.00],
            ['HD57', 'Vé Tour Phố Cổ Hội An - Rừng Dừa - Hoa Đăng (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 720000.00],
            ['HD58', 'Vé Tour Cano Cù Lao Chàm - Hòn Dài (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 820000.00],
            ['HD58', 'Vé Tour Cano Cù Lao Chàm - Hòn Dài (Trẻ em)', 'gia_goc', 'tre_em', 2, 550000.00],
            ['HD58', 'Ưu đãi Voucher CHAMISLAND10', 'giam_gia', null, 1, -150000.00],
            ['HD59', 'Vé Tour VinWonders Nam Hội An & River Safari (Người lớn)', 'gia_goc', 'nguoi_lon', 3, 1150000.00],
            ['HD59', 'Ưu đãi Voucher SMARTTRIP20', 'giam_gia', null, 1, -400000.00],
            ['HD60', 'Combo Công Viên Ấn Tượng & Show Ký Ức Hội An (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 980000.00],
            ['HD60', 'Ưu đãi Voucher HELLOVN10', 'giam_gia', null, 1, -196000.00],
            ['HD61', 'Vé Tour Sinh Thái Cổng Trời Đông Giang 2N1Đ (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 1890000.00],
            ['HD61', 'Ưu đãi Voucher DISCOVERY500', 'giam_gia', null, 1, -500000.00],
            ['HD62', 'Vé Tour Hải Vân Quan - Lăng Cô - VQG Bạch Mã (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 950000.00],
            ['HD63', 'Vé Tour Liên Tuyến Mỹ Sơn - Hội An - Cù Lao Chàm 2N1Đ (Người lớn)', 'gia_goc', 'nguoi_lon', 3, 2350000.00],
            ['HD63', 'Ưu đãi Đặc Quyền VIPMEMBER30', 'giam_gia', null, 1, -1500000.00],
            ['HD64', 'Vé Tour Liên Tuyến Đà Nẵng - Bà Nà - Hội An - Mỹ Sơn 3N2Đ (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 3690000.00],
            ['HD64', 'Ưu đãi Đặc Quyền VIPMEMBER30', 'giam_gia', null, 1, -1500000.00],
            ['HD65', 'Vé Đại Hành Trình Di Sản Miền Trung 4N3Đ (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 4890000.00],
            ['HD65', 'Vé Đại Hành Trình Di Sản Miền Trung 4N3Đ (Trẻ em)', 'gia_goc', 'tre_em', 1, 3450000.00],
            ['HD65', 'Ưu đãi Đặc Quyền VIPMEMBER30', 'giam_gia', null, 1, -1500000.00],
            ['HD66', 'Vé Tour VIP Bà Nà Hills - Cầu Vàng (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 1250000.00],
            ['HD66', 'Ưu đãi Voucher HELLOVN10', 'giam_gia', null, 1, -200000.00],
            ['HD67', 'Vé Tour Di Sản Đà Nẵng - Ngũ Hành Sơn - Phố Cổ Hội An (Người lớn)', 'gia_goc', 'nguoi_lon', 3, 650000.00],
            ['HD68', 'Vé Hành Trình Di Sản Mỹ Sơn - Phố Cổ Hội An (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 850000.00],
            ['HD69', 'Vé Tour Sinh Thái Cù Lao Chàm - Bãi Chồng (Người lớn)', 'gia_goc', 'nguoi_lon', 2, 750000.00],
            ['HD70', 'Vé Tour Glamping Đèo Hải Vân & Bình Minh Vịnh Lăng Cô (Người lớn)', 'gia_goc', 'nguoi_lon', 4, 1250000.00],
            ['HD70', 'Ưu đãi Voucher SMARTTRIP20', 'giam_gia', null, 1, -400000.00],
        ];

        $ctIdx = 18;
        foreach ($extraLineItemsSpec as [$hdCode, $title, $itemType, $guestType, $qty, $unitPrice]) {
            $records[] = [
                'ma_chi_tiet'    => 'CTHD' . str_pad((string) $ctIdx, 2, '0', STR_PAD_LEFT),
                'ma_hoa_don'     => $hdCode,
                'ten_khoan_muc'  => $title,
                'loai_khoan_muc' => $itemType,
                'loai_khach'     => $guestType,
                'so_luong'       => $qty,
                'don_gia'        => $unitPrice,
                'thanh_tien'     => $qty * $unitPrice,
            ];
            $ctIdx++;
        }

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
