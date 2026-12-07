<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaTranKhoangCachSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $baseRows = [
            ['KC01', 'POI01', 'POI02', 42000, 4200, 'o_to'],
            ['KC02', 'POI02', 'POI04', 11500, 1200, 'xe_may'],
            ['KC03', 'POI04', 'POI05', 2800, 360, 'xe_may'],
            ['KC04', 'POI04', 'POI06', 1200, 180, 'di_bo'],
            ['KC05', 'POI06', 'POI07', 1100, 150, 'xe_may'],
            ['KC06', 'POI05', 'POI03', 7500, 720, 'o_to'],
            ['KC07', 'POI03', 'POI09', 18500, 1800, 'o_to'],
            ['KC08', 'POI09', 'POI10', 4500, 480, 'xe_may'],
            ['KC09', 'POI01', 'POI08', 16000, 1500, 'o_to'],
            ['KC10', 'POI07', 'POI03', 8200, 840, 'o_to'],
        ];

        $extraPairs = [
            // Trung tâm Đà Nẵng (Cầu Rồng POI04, Chợ Hàn POI06, Biển Mỹ Khê POI05, Ngũ Hành Sơn POI03) -> Hội An & Mỹ Sơn & Nam Hội An
            ['POI04', 'POI09', 27800, 2400, 'o_to'],
            ['POI04', 'POI09', 27500, 2700, 'xe_may'],
            ['POI05', 'POI09', 26200, 2280, 'o_to'],
            ['POI05', 'POI09', 26000, 2520, 'xe_may'],
            ['POI04', 'POI151', 42500, 3900, 'o_to'],
            ['POI05', 'POI151', 44200, 4080, 'o_to'],
            ['POI03', 'POI151', 38500, 3420, 'o_to'],
            ['POI09', 'POI151', 41000, 3600, 'o_to'],
            ['POI09', 'POI151', 40500, 3900, 'xe_may'],
            ['POI151', 'POI09', 41000, 3600, 'o_to'],
            // Cù Lao Chàm & Cửa Đại & An Bàng
            ['POI05', 'POI159', 24800, 2100, 'o_to'],
            ['POI09', 'POI159', 5200, 600, 'xe_may'],
            ['POI09', 'POI158', 4600, 540, 'xe_may'],
            ['POI159', 'POI152', 18000, 1200, 'o_to'],
            ['POI09', 'POI152', 23200, 1800, 'o_to'],
            ['POI05', 'POI152', 42800, 3300, 'o_to'],
            // VinWonders Nam Hội An & Ký Ức Hội An & Làng nghề Hội An
            ['POI04', 'POI153', 41500, 3420, 'o_to'],
            ['POI05', 'POI153', 39200, 3240, 'o_to'],
            ['POI09', 'POI153', 16500, 1500, 'o_to'],
            ['POI09', 'POI154', 1800, 240, 'xe_may'],
            ['POI09', 'POI154', 1600, 1100, 'di_bo'],
            ['POI04', 'POI154', 28400, 2460, 'o_to'],
            ['POI09', 'POI155', 3400, 420, 'xe_may'],
            ['POI09', 'POI156', 3200, 390, 'xe_may'],
            ['POI09', 'POI157', 2800, 420, 'xe_may'],
            ['POI155', 'POI156', 4800, 540, 'xe_may'],
            ['POI156', 'POI158', 1800, 240, 'xe_may'],
            ['POI158', 'POI159', 4200, 480, 'xe_may'],
            // Trong Phố Cổ Hội An (Chùa Cầu, Hội quán Phúc Kiến, Nhà cổ Tấn Ký, Chợ đêm, Thả hoa đăng)
            ['POI09', 'POI160', 450, 360, 'di_bo'],
            ['POI09', 'POI161', 250, 200, 'di_bo'],
            ['POI160', 'POI161', 350, 280, 'di_bo'],
            ['POI161', 'POI181', 220, 180, 'di_bo'],
            ['POI181', 'POI184', 380, 300, 'di_bo'],
            ['POI184', 'POI185', 250, 210, 'di_bo'],
            ['POI09', 'POI171', 200, 160, 'di_bo'],
            ['POI09', 'POI174', 180, 150, 'di_bo'],
            ['POI09', 'POI184', 420, 330, 'di_bo'],
            ['POI09', 'POI185', 300, 240, 'di_bo'],
            // Đông Giang, Hồ Phú Ninh, Tam Thanh, Mẹ Thứ, Lộc Yên
            ['POI04', 'POI162', 82000, 6900, 'o_to'],
            ['POI01', 'POI162', 61000, 5400, 'o_to'],
            ['POI06', 'POI162', 83000, 7020, 'o_to'],
            ['POI04', 'POI163', 76000, 5400, 'o_to'],
            ['POI09', 'POI163', 51000, 3900, 'o_to'],
            ['POI153', 'POI163', 38000, 3000, 'o_to'],
            ['POI04', 'POI164', 72000, 5100, 'o_to'],
            ['POI153', 'POI164', 29500, 2220, 'o_to'],
            ['POI164', 'POI165', 5800, 600, 'o_to'],
            ['POI163', 'POI164', 19500, 1680, 'o_to'],
            ['POI163', 'POI166', 24000, 2100, 'o_to'],
            ['POI165', 'POI166', 32000, 2700, 'o_to'],
            // Hải Vân Quan, Lăng Cô, Bạch Mã, Thiền viện Trúc Lâm, Huế
            ['POI04', 'POI167', 26500, 2700, 'o_to'],
            ['POI04', 'POI167', 26500, 2520, 'xe_may'],
            ['POI06', 'POI167', 25800, 2640, 'o_to'],
            ['POI65', 'POI167', 13800, 1500, 'xe_may'],
            ['POI167', 'POI168', 9500, 900, 'o_to'],
            ['POI167', 'POI168', 9500, 840, 'xe_may'],
            ['POI04', 'POI168', 35500, 3420, 'o_to'],
            ['POI168', 'POI169', 28000, 2400, 'o_to'],
            ['POI04', 'POI169', 62000, 5400, 'o_to'],
            ['POI169', 'POI170', 14500, 1320, 'o_to'],
            ['POI168', 'POI170', 29000, 2400, 'o_to'],
            ['POI168', 'POI202', 64000, 4800, 'o_to'],
            ['POI170', 'POI202', 41000, 3300, 'o_to'],
            ['POI202', 'POI203', 4800, 600, 'o_to'],
            ['POI202', 'POI204', 10500, 1080, 'o_to'],
            // Các trục nội đô Đà Nẵng & Bà Nà & Sơn Trà & Ngũ Hành Sơn bổ sung
            ['POI04', 'POI01', 35500, 3000, 'o_to'],
            ['POI05', 'POI01', 38200, 3240, 'o_to'],
            ['POI06', 'POI01', 34800, 2940, 'o_to'],
            ['POI04', 'POI02', 11200, 1140, 'o_to'],
            ['POI05', 'POI02', 8800, 900, 'o_to'],
            ['POI05', 'POI02', 8600, 960, 'xe_may'],
            ['POI02', 'POI13', 6200, 900, 'xe_may'],
            ['POI02', 'POI62', 7800, 1080, 'xe_may'],
            ['POI05', 'POI12', 3100, 420, 'xe_may'],
            ['POI04', 'POI26', 3200, 420, 'xe_may'],
            ['POI04', 'POI42', 1900, 300, 'xe_may'],
            ['POI05', 'POI32', 1200, 180, 'xe_may'],
            ['POI05', 'POI99', 1400, 210, 'xe_may'],
            ['POI03', 'POI55', 1100, 180, 'xe_may'],
            ['POI03', 'POI92', 700, 120, 'xe_may'],
            ['POI04', 'POI78', 2100, 300, 'xe_may'],
            ['POI04', 'POI136', 2100, 300, 'o_to'],
            ['POI05', 'POI79', 1500, 240, 'xe_may'],
            ['POI05', 'POI129', 1500, 240, 'o_to'],
            ['POI04', 'POI56', 1500, 210, 'xe_may'],
            ['POI01', 'POI58', 14200, 1320, 'o_to'],
            ['POI01', 'POI94', 15000, 1380, 'o_to'],
            ['POI04', 'POI100', 14500, 1320, 'o_to'],
            ['POI04', 'POI91', 5400, 600, 'xe_may'],
            ['POI151', 'POI250', 2200, 300, 'o_to'],
        ];

        $records = [];
        foreach ($baseRows as [$id, $from, $to, $dist, $sec, $mode]) {
            $records[] = [
                'ma_khoang_cach'        => $id,
                'dia_diem_xuat_phat_id' => $from,
                'dia_diem_dich_den_id'  => $to,
                'khoang_cach_met'       => $dist,
                'thoi_gian_giay'        => $sec,
                'loai_phuong_tien'      => $mode,
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => $now,
                'updated_at'            => $now,
            ];
        }

        $idx = 11;
        foreach ($extraPairs as [$from, $to, $dist, $sec, $mode]) {
            $records[] = [
                'ma_khoang_cach'        => 'KC' . str_pad((string) $idx, 2, '0', STR_PAD_LEFT),
                'dia_diem_xuat_phat_id' => $from,
                'dia_diem_dich_den_id'  => $to,
                'khoang_cach_met'       => $dist,
                'thoi_gian_giay'        => $sec,
                'loai_phuong_tien'      => $mode,
                'nguon_du_lieu'         => 'Valhalla',
                'created_at'            => $now,
                'updated_at'            => $now,
            ];
            $idx++;
        }

        DB::table('ma_tran_khoang_cachs')->upsert(
            $records,
            ['ma_khoang_cach'],
            ['dia_diem_xuat_phat_id', 'dia_diem_dich_den_id', 'khoang_cach_met', 'thoi_gian_giay', 'loai_phuong_tien', 'nguon_du_lieu', 'updated_at']
        );
    }
}
