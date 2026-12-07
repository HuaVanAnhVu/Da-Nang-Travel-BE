<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhachThamGiaTourSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            // Đơn đặt tour 1 (2 khách)
            [
                'ma_khach'      => 'KT01',
                'ma_dat_tour'   => 'DD01',
                'ho_ten'        => 'Nguyễn Văn An',
                'so_dien_thoai' => '0904000004',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Trưởng đoàn, liên hệ đón tại khách sạn A La Carte',
            ],
            [
                'ma_khach'      => 'KT02',
                'ma_dat_tour'   => 'DD01',
                'ho_ten'        => 'Lê Thị Thu',
                'so_dien_thoai' => '0904000014',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Khách đi cùng',
            ],

            // Đơn đặt tour 2 (2 khách)
            [
                'ma_khach'      => 'KT03',
                'ma_dat_tour'   => 'DD02',
                'ho_ten'        => 'Trần Thị Bình',
                'so_dien_thoai' => '0905000005',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Cần ghế ngồi gần cửa sổ',
            ],
            [
                'ma_khach'      => 'KT04',
                'ma_dat_tour'   => 'DD02',
                'ho_ten'        => 'Ngô Quốc Bảo',
                'so_dien_thoai' => '0905000015',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => null,
            ],

            // Đơn đặt tour 3 (3 khách - 2 lớn, 1 trẻ em)
            [
                'ma_khach'      => 'KT05',
                'ma_dat_tour'   => 'DD03',
                'ho_ten'        => 'Lê Hoàng Cường',
                'so_dien_thoai' => '0906000006',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Trưởng nhóm lặn biển',
            ],
            [
                'ma_khach'      => 'KT06',
                'ma_dat_tour'   => 'DD03',
                'ho_ten'        => 'Vũ Mai Phương',
                'so_dien_thoai' => '0906000016',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => null,
            ],
            [
                'ma_khach'      => 'KT07',
                'ma_dat_tour'   => 'DD03',
                'ho_ten'        => 'Lê Gia Hưng',
                'so_dien_thoai' => null,
                'loai_khach'    => 'tre_em',
                'ghi_chu'       => 'Trẻ em 8 tuổi, cần áo phao trẻ em',
            ],

            // Đơn đặt tour 4 (1 khách)
            [
                'ma_khach'      => 'KT08',
                'ma_dat_tour'   => 'DD04',
                'ho_ten'        => 'Phạm Thị Dung',
                'so_dien_thoai' => '0907000007',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Đón tại ngã tư Cẩm Nam, Hội An',
            ],

            // Đơn đặt tour 5 (3 khách)
            [
                'ma_khach'      => 'KT09',
                'ma_dat_tour'   => 'DD05',
                'ho_ten'        => 'Hoàng Văn Em',
                'so_dien_thoai' => '0908000008',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Nhóm leo núi Ngũ Hành Sơn',
            ],
            [
                'ma_khach'      => 'KT10',
                'ma_dat_tour'   => 'DD05',
                'ho_ten'        => 'Đặng Thị Kim Chi',
                'so_dien_thoai' => '0908000018',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => null,
            ],
            [
                'ma_khach'      => 'KT11',
                'ma_dat_tour'   => 'DD05',
                'ho_ten'        => 'Hoàng Minh Tuấn',
                'so_dien_thoai' => '0908000028',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => null,
            ],

            // Đơn đặt tour 6 (1 khách)
            [
                'ma_khach'      => 'KT12',
                'ma_dat_tour'   => 'DD06',
                'ho_ten'        => 'Đỗ Minh Giang',
                'so_dien_thoai' => '0909000009',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Đi thuyền thúng quay tròn',
            ],

            // Đơn đặt tour 7 (1 khách)
            [
                'ma_khach'      => 'KT13',
                'ma_dat_tour'   => 'DD07',
                'ho_ten'        => 'Bùi Thị Hà',
                'so_dien_thoai' => '0910000010',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Tắm bùn khoáng nóng',
            ],

            // Đơn đặt tour 8 (1 khách)
            [
                'ma_khach'      => 'KT14',
                'ma_dat_tour'   => 'DD08',
                'ho_ten'        => 'Võ Quốc Hùng',
                'so_dien_thoai' => '0911000011',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Ăn chay nhẹ vào ngày rằm',
            ],

            // Đơn đặt tour 9 (1 khách)
            [
                'ma_khach'      => 'KT15',
                'ma_dat_tour'   => 'DD09',
                'ho_ten'        => 'Dương Kiều Oanh',
                'so_dien_thoai' => '0912000012',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Yêu thích chụp ảnh áo dài Đại Nội',
            ],

            // Đơn đặt tour 10 (1 khách)
            [
                'ma_khach'      => 'KT16',
                'ma_dat_tour'   => 'DD10',
                'ho_ten'        => 'Lý Kiến Quốc',
                'so_dien_thoai' => '0913000013',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Ngồi tầng trên du thuyền sông Hàn',
            ],
            // Khách tham gia cho đơn 11 (4 khách)
            [
                'ma_khach'      => 'KT17',
                'ma_dat_tour'   => 'DD11',
                'ho_ten'        => 'Trần Thị Bình',
                'so_dien_thoai' => '0905000005',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Trưởng đoàn gia đình',
            ],
            [
                'ma_khach'      => 'KT18',
                'ma_dat_tour'   => 'DD11',
                'ho_ten'        => 'Nguyễn Quốc Dũng',
                'so_dien_thoai' => '0905000016',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => null,
            ],
            [
                'ma_khach'      => 'KT19',
                'ma_dat_tour'   => 'DD11',
                'ho_ten'        => 'Nguyễn Bảo Châu',
                'so_dien_thoai' => null,
                'loai_khach'    => 'tre_em',
                'ghi_chu'       => '8 tuổi',
            ],
            [
                'ma_khach'      => 'KT20',
                'ma_dat_tour'   => 'DD11',
                'ho_ten'        => 'Nguyễn Hải Đăng',
                'so_dien_thoai' => null,
                'loai_khach'    => 'tre_em',
                'ghi_chu'       => '11 tuổi',
            ],
            // Khách tham gia cho đơn 14 (5 khách)
            [
                'ma_khach'      => 'KT21',
                'ma_dat_tour'   => 'DD14',
                'ho_ten'        => 'Vũ Mai Phương',
                'so_dien_thoai' => '0907000007',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Đại diện đoàn',
            ],
            [
                'ma_khach'      => 'KT22',
                'ma_dat_tour'   => 'DD14',
                'ho_ten'        => 'Hoàng Văn Lâm',
                'so_dien_thoai' => '0907000017',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => null,
            ],
            // Khách tham gia cho đơn 16 (2 khách bay trực thăng)
            [
                'ma_khach'      => 'KT23',
                'ma_dat_tour'   => 'DD16',
                'ho_ten'        => 'Đỗ Tiến Đạt',
                'so_dien_thoai' => '0909000009',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Trải nghiệm bay ngắm cảnh',
            ],
            [
                'ma_khach'      => 'KT24',
                'ma_dat_tour'   => 'DD16',
                'ho_ten'        => 'Nguyễn Thu Trang',
                'so_dien_thoai' => '0909000019',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Vợ đi cùng',
            ],
            // Khách tham gia cho đơn 17 (6 khách trượt thác)
            [
                'ma_khach'      => 'KT25',
                'ma_dat_tour'   => 'DD17',
                'ho_ten'        => 'Phan Nhật Minh',
                'so_dien_thoai' => '0910000010',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Trưởng nhóm trượt thác',
            ],
            [
                'ma_khach'      => 'KT26',
                'ma_dat_tour'   => 'DD17',
                'ho_ten'        => 'Lê Anh Tuấn',
                'so_dien_thoai' => '0910000020',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => null,
            ],
        ];

        // Bổ sung 108 hành khách tham gia tour tường minh (KT27 - KT134) cho DD31..DD70
        $extraGroupsSpec = [
            ['DD31', [['Nguyễn Hoàng Bảo Trân', '0935200089', 'nguoi_lon', 'Trưởng đoàn, đón tại Cẩm Phô Hội An'], ['Nguyễn Hoàng Bảo Châu', '0935200989', 'nguoi_lon', 'Em gái đi cùng']]],
            ['DD32', [['Trần Minh Đức', '0983200090', 'nguoi_lon', 'Trưởng đoàn gia đình từ Hà Nội'], ['Đặng Thu Hương', '0983200990', 'nguoi_lon', 'Vợ đi cùng'], ['Trần Gia Khiêm', null, 'tre_em', 'Bé trai 8 tuổi, cần áo phao trẻ em thuyền thúng']]],
            ['DD33', [['Lê Ngọc Khánh Vy', '0909200091', 'nguoi_lon', 'Trưởng nhóm bạn Sài Gòn'], ['Phan Quốc Huy', '0909200191', 'nguoi_lon', 'Đăng ký kính lặn ống thở'], ['Võ Thị Yến Nhi', '0909200291', 'nguoi_lon', 'Dị ứng tôm hùm, ăn cá và mực bình thường'], ['Trương Minh Khôi', '0909200391', 'nguoi_lon', null]]],
            ['DD34', [['Tôn Thất Gia Bảo', '0914200092', 'nguoi_lon', 'Đại diện gia đình Huế'], ['Nguyễn Khoa Diệu Trân', '0914200192', 'nguoi_lon', 'Vợ đi cùng'], ['Tôn Thất Gia Minh', null, 'tre_em', '9 tuổi, thích xem River Safari'], ['Tôn Nữ Bảo Hân', null, 'tre_em', '7 tuổi']]],
            ['DD35', [['Phạm Thị Tường Vi', '0935200093', 'nguoi_lon', 'Trưởng nhóm xem Ký Ức Hội An'], ['Lê Thị Hồng Nhung', '0935200193', 'nguoi_lon', 'Thuê áo dài chụp ảnh phố cổ'], ['Trần Ngọc Thanh Thảo', '0935200293', 'nguoi_lon', null]]],
            ['DD36', [['Đỗ Quốc Tuấn', '0988200094', 'nguoi_lon', 'Đăng ký trải nghiệm chuốt gốm Thanh Hà'], ['Vũ Thu Hoài', '0988200194', 'nguoi_lon', 'Đạp xe làng rau Trà Quế']]],
            ['DD37', [['Huỳnh Ngọc Ánh', '0908200095', 'nguoi_lon', 'Trưởng đoàn nghỉ dưỡng Đông Giang'], ['Huỳnh Văn Phúc', '0908200195', 'nguoi_lon', 'Bố đi cùng, ưu tiên phòng tầng thấp'], ['Trần Thị Bích Liên', '0908200295', 'nguoi_lon', 'Mẹ đi cùng']]],
            ['DD38', [['Vũ Đình Khôi', '0905200096', 'nguoi_lon', 'Trưởng nhóm đi Hồ Phú Ninh'], ['Nguyễn Thanh Tùng', '0905200196', 'nguoi_lon', 'Đăng ký chèo kayak'], ['Lê Thị Mỹ Hạnh', '0905200296', 'nguoi_lon', null], ['Đoàn Quốc Đạt', '0905200396', 'nguoi_lon', null]]],
            ['DD39', [['Nguyễn Phúc Đoan Trang', '0913200097', 'nguoi_lon', 'Chụp ảnh cổ phục tại ngõ đá Lộc Yên'], ['Lê Hoàng Minh Quân', '0913200197', 'nguoi_lon', 'Nhiếp ảnh đi cùng']]],
            ['DD40', [['Lương Hoàng Long', '0977200098', 'nguoi_lon', 'Trưởng nhóm trekking Bạch Mã'], ['Bùi Anh Tuấn', '0977200198', 'nguoi_lon', 'Có kinh nghiệm leo núi Thác Đỗ Quyên'], ['Phạm Quang Hải', '0977200298', 'nguoi_lon', null]]],
            ['DD41', [['Trần Thị Mỹ Duyên', '0935200099', 'nguoi_lon', 'Đăng ký thực đơn chay thanh đạm'], ['Trần Văn Hòa', '0935200199', 'nguoi_lon', 'Ăn chay trường'], ['Trần Bảo An', null, 'tre_em', '10 tuổi, ăn chay cùng gia đình']]],
            ['DD42', [['Phan Minh Nhật', '0903200100', 'nguoi_lon', 'Đặt ghế đôi Beach Club biển An Bàng'], ['Lê Ngọc Thảo Nguyên', '0903200200', 'nguoi_lon', 'Thưởng trà chiều rooftop Hội An']]],
            ['DD43', [['Đặng Thùy Trang', '0989200101', 'nguoi_lon', 'Trưởng nhóm nghiên cứu kiến trúc cổ'], ['Nguyễn Phương Linh', '0989200201', 'nguoi_lon', 'Đăng ký workshop làm đèn lồng lụa'], ['Hoàng Thu Thủy', '0989200301', 'nguoi_lon', null]]],
            ['DD44', [['Nguyễn Hữu Phước', '0905200102', 'nguoi_lon', 'Kỷ niệm 5 năm ngày cưới, phòng giường đôi lớn'], ['Võ Thị Thu Thủy', '0905200202', 'nguoi_lon', 'Vợ đi cùng']]],
            ['DD45', [['Võ Ngọc Phương Nghi', '0907200103', 'nguoi_lon', 'Đón tại ga đến quốc nội sân bay Đà Nẵng'], ['Lâm Quốc Bảo', '0907200203', 'nguoi_lon', 'Chồng đi cùng'], ['Lâm Ngọc Khả Hân', null, 'tre_em', '8 tuổi, cao 1m25']]],
            ['DD46', [['Bùi Quang Vinh', '0966200104', 'nguoi_lon', 'Trưởng đoàn 4N3Đ Con đường Di sản'], ['Đỗ Thị Lan Anh', '0966200204', 'nguoi_lon', 'Vợ đi cùng, thích phòng hướng biển']]],
            ['DD47', [['Lê Thị Thanh Trúc', '0935200105', 'nguoi_lon', 'Trưởng nhóm tham quan Thanh Hà - Kim Bồng'], ['Nguyễn Thị Thu Hà', '0935200205', 'nguoi_lon', null], ['Phan Văn Hậu', '0935200305', 'nguoi_lon', null]]],
            ['DD48', [['Hoàng Đức Mạnh', '0902200106', 'nguoi_lon', 'Đặt lều Glamping view vịnh Lăng Cô'], ['Trần Ngọc Bảo Trâm', '0902200206', 'nguoi_lon', 'Đăng ký suất BBQ cừu nướng tối']]],
            ['DD49', [['Trịnh Mai Anh', '0984200107', 'nguoi_lon', 'Sử dụng lối ưu tiên WOW Pass Bà Nà'], ['Nguyễn Tuấn Anh', '0984200207', 'nguoi_lon', null], ['Nguyễn Minh Khang', null, 'tre_em', '9 tuổi']]],
            ['DD50', [['Ngô Thành Trung', '0905200108', 'nguoi_lon', 'Bàn đôi tầng thượng du thuyền 5 sao Sông Hàn'], ['Phạm Khánh Huyền', '0905200208', 'nguoi_lon', 'Chọn set menu bò Âu và cá hồi']]],
            ['DD51', [['Hồ Thị Cẩm Tú', '0914200109', 'nguoi_lon', 'Trải nghiệm ươm tơ dệt lụa Hội An'], ['Hồ Thị Cẩm Vân', '0914200209', 'nguoi_lon', 'Chị gái đi cùng'], ['Nguyễn Văn Lợi', '0914200309', 'nguoi_lon', null]]],
            ['DD52', [['Dương Quốc Việt', '0972200110', 'nguoi_lon', 'Trưởng nhóm trượt thác Hòa Phú Thành'], ['Lê Minh Hoàng', '0972200210', 'nguoi_lon', null], ['Trần Quốc Khánh', '0972200310', 'nguoi_lon', null], ['Vũ Đức Đam', '0972200410', 'nguoi_lon', null]]],
            ['DD53', [['Lâm Nhã Phương', '0906200111', 'nguoi_lon', 'Đón tại khách sạn đường Bạch Đằng'], ['Trương Thế Vinh', '0906200211', 'nguoi_lon', 'Thích nghe thuyết minh điêu khắc Chăm']]],
            ['DD54', [['Cao Minh Triết', '0935200112', 'nguoi_lon', 'Khách Hội An đón tại ngã tư Nam Phước đi Mỹ Sơn'], ['Đặng Thảo Ly', '0935200212', 'nguoi_lon', null]]],
            ['DD55', [['Kiều Thanh Tâm', '0985200113', 'nguoi_lon', 'Cần áo phao lặn san hô size M'], ['Nguyễn Thu Phương', '0985200213', 'nguoi_lon', 'Size S'], ['Phạm Hải Đăng', '0985200313', 'nguoi_lon', 'Size L']]],
            ['DD56', [['Mai Hoàng Khang', '0908200114', 'nguoi_lon', 'Đón tại sảnh Hilton Đà Nẵng lúc 07:30'], ['Lê Thị Minh Châu', '0908200214', 'nguoi_lon', null], ['Mai Hoàng Quân', '0908200314', 'nguoi_lon', null]]],
            ['DD57', [['Nguyễn Ngọc Quỳnh Như', '0905200115', 'nguoi_lon', 'Đi thuyền thúng chiều và thả hoa đăng tối'], ['Trần Quốc Bảo', '0905200215', 'nguoi_lon', null]]],
            ['DD58', [['Lê Hoàng Nam', '0905111037', 'nguoi_lon', 'Trưởng đoàn gia đình đi Cù Lao Chàm'], ['Phạm Thị Thu Thủy', '0905111137', 'nguoi_lon', 'Vợ đi cùng, lưu ý món ăn ít cay'], ['Lê Hoàng Quân', null, 'tre_em', '10 tuổi, biết bơi cơ bản'], ['Lê Ngọc Bảo An', null, 'tre_em', '6 tuổi, cần áo phao trẻ em']]],
            ['DD59', [['Đỗ Thị Thu Thảo', '0905222038', 'nguoi_lon', 'Đón tại 58 Nguyễn Văn Linh đi VinWonders'], ['Đỗ Minh Hiếu', '0905222138', 'nguoi_lon', null], ['Nguyễn Thị Kim Anh', '0905222238', 'nguoi_lon', null]]],
            ['DD60', [['Phạm Quốc Dũng', '0905333039', 'nguoi_lon', 'Nhận vé QR điện tử Show Ký Ức Hội An'], ['Trần Thanh Trúc', '0905333139', 'nguoi_lon', null]]],
            ['DD61', [['Bùi Đức Trọng', '0905444040', 'nguoi_lon', 'Phòng đôi khách sạn Fivitel Đông Giang'], ['Vũ Ngọc Mai', '0905444140', 'nguoi_lon', null]]],
            ['DD62', [['Vũ Thị Phương Anh', '0905555041', 'nguoi_lon', 'Đăng ký mượn gậy trekking VQG Bạch Mã'], ['Hoàng Gia Huy', '0905555141', 'nguoi_lon', null]]],
            ['DD63', [['Hoàng Minh Tuấn', '0905666042', 'nguoi_lon', 'Trưởng đoàn tour liên tuyến 2N1Đ Quảng Nam'], ['Lê Thị Bích Hạnh', '0905666142', 'nguoi_lon', null], ['Hoàng Văn Thái', '0905666242', 'nguoi_lon', 'Người lớn tuổi, ưu tiên ghế đầu xe']]],
            ['DD64', [['Dương Kiều Oanh', '0905777043', 'nguoi_lon', 'Tour tuần trăng mật 3N2Đ Đà Nẵng - Hội An - Mỹ Sơn'], ['Ngô Thành Đạt', '0905777143', 'nguoi_lon', 'Chồng đi cùng']]],
            ['DD65', [['Ngô Quốc Bảo', '0905888044', 'nguoi_lon', 'Trưởng đoàn gia đình Đại hành trình 4N3Đ'], ['Đặng Quỳnh Hương', '0905888144', 'nguoi_lon', 'Vợ đi cùng'], ['Ngô Gia Bảo', null, 'tre_em', '9 tuổi']]],
            ['DD66', [['Lý Kiến Quốc', '0905999045', 'nguoi_lon', 'Đón tại 312 Hùng Vương đi Bà Nà Hills'], ['Trần Mỹ Linh', '0905999145', 'nguoi_lon', null]]],
            ['DD67', [['Đặng Thị Kim Chi', '0905101046', 'nguoi_lon', 'Trưởng nhóm đặt giữ chỗ Ngũ Hành Sơn - Hội An'], ['Lê Thu Thảo', '0905101146', 'nguoi_lon', null], ['Nguyễn Minh Trí', '0905101246', 'nguoi_lon', null]]],
            ['DD68', [['Hồ Thị Bích Ngọc', '0905102047', 'nguoi_lon', 'Giữ chỗ tham quan Thánh Địa Mỹ Sơn - Hội An'], ['Phan Quốc Toàn', '0905102147', 'nguoi_lon', null]]],
            ['DD69', [['Trương Bá Đạt', '0905103048', 'nguoi_lon', 'Đã hoàn tất thủ tục hủy hoàn tiền 100%'], ['Nguyễn Thị Mai Phương', '0905103148', 'nguoi_lon', null]]],
            ['DD70', [['Võ Thành Nam', '0905104049', 'nguoi_lon', 'Trưởng nhóm Glamping Đèo Hải Vân'], ['Lê Quốc Khánh', '0905104149', 'nguoi_lon', null], ['Trần Thị Ngọc Bích', '0905104249', 'nguoi_lon', null], ['Phạm Thu Trang', '0905104349', 'nguoi_lon', null]]],
        ];

        $ktIdx = 27;
        foreach ($extraGroupsSpec as [$ddCode, $passengers]) {
            foreach ($passengers as [$fullName, $phone, $guestType, $guestNote]) {
                $records[] = [
                    'ma_khach'      => 'KT' . str_pad((string) $ktIdx, 2, '0', STR_PAD_LEFT),
                    'ma_dat_tour'   => $ddCode,
                    'ho_ten'        => $fullName,
                    'so_dien_thoai' => $phone,
                    'loai_khach'    => $guestType,
                    'ghi_chu'       => $guestNote,
                ];
                $ktIdx++;
            }
        }

        DB::table('khach_tham_gia_tours')->upsert($records, ['ma_khach']);

        // =========================================================================
        // ĐỒNG BỘ DANH SÁCH HÀNH KHÁCH CHO TOÀN BỘ ĐƠN ĐẶT TOUR
        // QUY TẮC: KHÁCH ĐẠI DIỆN ĐOÀN KHỚP 100% VỚI NGƯỜI DÙNG ĐẶT TOUR (NGUOI_DUNGS)
        // TUYỆT ĐỐI KHÔNG CHỨA THÔNG TIN ADMIN HOẶC ĐẠI DIỆN ĐỐI TÁC
        // =========================================================================
        $existingBookingsWithKhach = DB::table('khach_tham_gia_tours')
            ->select('ma_dat_tour', DB::raw('COUNT(*) as total_khach'))
            ->groupBy('ma_dat_tour')
            ->pluck('total_khach', 'ma_dat_tour')
            ->toArray();

        $allBookings = DB::table('dat_tours')
            ->join('nguoi_dungs', 'dat_tours.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->select('dat_tours.ma_dat_tour', 'dat_tours.so_nguoi', 'nguoi_dungs.ho_va_ten', 'nguoi_dungs.so_dien_thoai')
            ->get();

        $vietnameseCompanionNames = [
            'Nguyễn Văn An', 'Trần Thị Mai', 'Lê Hoàng Long', 'Phạm Quốc Dũng',
            'Hoàng Minh Tuấn', 'Đỗ Thị Thu Thảo', 'Bùi Đức Trọng', 'Vũ Mai Phương',
            'Dương Kiều Oanh', 'Ngô Quốc Bảo', 'Lý Kiến Quốc', 'Đặng Thị Kim Chi',
            'Phan Nhật Minh', 'Lê Anh Tuấn', 'Trương Bá Đạt', 'Hồ Thị Bích Ngọc',
            'Võ Thành Nam', 'Nguyễn Thu Trang', 'Đoàn Gia Huy', 'Lâm Khánh Linh',
            'Cao Tiến Đạt', 'Huỳnh Thảo My', 'Trịnh Quốc Toàn', 'Đinh Diệu Huyền',
            'Mai Thế Phong', 'Châu Hải Yến', 'Tạ Minh Khang', 'Lê Gia Hưng',
            'Nguyễn Bảo Châu', 'Trần Đình Trọng', 'Nguyễn Quỳnh Anh', 'Đặng Minh Quân',
            'Lê Phương Thảo', 'Bùi Anh Dũng', 'Trương Mỹ Linh', 'Đỗ Hoàng Nam',
            'Hoàng Yến Nhi', 'Phạm Thanh Tùng', 'Vũ Trúc Quỳnh', 'Phan Tuấn Kiệt'
        ];

        $maxKhachId = 0;
        foreach (DB::table('khach_tham_gia_tours')->pluck('ma_khach') as $_code) {
            $_n = (int) preg_replace('/\D+/', '', (string) $_code);
            if ($_n > $maxKhachId) $maxKhachId = $_n;
        }
        $extraPassengers = [];
        $compIndex = 0;

        foreach ($allBookings as $b) {
            $currentCount = $existingBookingsWithKhach[$b->ma_dat_tour] ?? 0;
            $needed = $b->so_nguoi - $currentCount;
            if ($needed <= 0) continue;

            for ($k = 0; $k < $needed; $k++) {
                $maxKhachId++;
                $isRep = ($currentCount + $k === 0);

                if ($isRep) {
                    $hoTen = $b->ho_va_ten;
                    $sdt = $b->so_dien_thoai;
                    $loaiKhach = 'nguoi_lon';
                    $ghiChu = 'Đại diện đoàn đặt tour';
                } else {
                    $hoTen = $vietnameseCompanionNames[$compIndex % count($vietnameseCompanionNames)];
                    $compIndex++;
                    $sdt = '0905' . str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);
                    $loaiKhach = (rand(0, 3) === 0) ? 'tre_em' : 'nguoi_lon';
                    $ghiChu = 'Khách đi cùng';
                }

                $extraPassengers[] = [
                    'ma_khach'      => 'KT' . str_pad((string)$maxKhachId, 2, '0', STR_PAD_LEFT),
                    'ma_dat_tour'   => $b->ma_dat_tour,
                    'ho_ten'        => $hoTen,
                    'so_dien_thoai' => $sdt,
                    'loai_khach'    => $loaiKhach,
                    'ghi_chu'       => $ghiChu,
                ];
            }
        }

        if (!empty($extraPassengers)) {
            foreach (array_chunk($extraPassengers, 100) as $chunk) {
                DB::table('khach_tham_gia_tours')->upsert($chunk, ['ma_khach']);
            }
        }
    }
}
