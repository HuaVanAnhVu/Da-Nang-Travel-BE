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
