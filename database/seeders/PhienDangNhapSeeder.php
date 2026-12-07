<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhienDangNhapSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $sessions = [
            // Phiên đăng nhập của 10 Admin
            [
                'ma_phien'           => 'PDN01',
                'ma_nguoi_dung'      => 'ND01',
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_1'),
                'thiet_bi'           => 'Chrome 122 on macOS Sonoma',
                'ip_address'         => '118.69.182.45',
                'het_han_luc'        => $now->copy()->addDays(30),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(5),
                'updated_at'         => $now->copy()->subDays(5),
            ],
            [
                'ma_phien'           => 'PDN02',
                'ma_nguoi_dung'      => 'ND02',
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_2'),
                'thiet_bi'           => 'Chrome 120 on Windows 11',
                'ip_address'         => '14.162.145.22',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(4),
                'updated_at'         => $now->copy()->subDays(4),
            ],
            [
                'ma_phien'           => 'PDN03',
                'ma_nguoi_dung'      => 'ND03',
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_3'),
                'thiet_bi'           => 'Edge 121 on Windows 10',
                'ip_address'         => '113.161.72.10',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(4),
                'updated_at'         => $now->copy()->subDays(4),
            ],
            [
                'ma_phien'           => 'PDN04',
                'ma_nguoi_dung'      => 'ND04',
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_4'),
                'thiet_bi'           => 'Safari on iPhone 15 Pro Max',
                'ip_address'         => '171.244.38.190',
                'het_han_luc'        => $now->copy()->addDays(7),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(3),
                'updated_at'         => $now->copy()->subDays(3),
            ],
            [
                'ma_phien'           => 'PDN05',
                'ma_nguoi_dung'      => 'ND05',
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_5'),
                'thiet_bi'           => 'Chrome 122 on Samsung Galaxy S24',
                'ip_address'         => '125.235.239.88',
                'het_han_luc'        => $now->copy()->addDays(7),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(3),
                'updated_at'         => $now->copy()->subDays(3),
            ],
            [
                'ma_phien'           => 'PDN06',
                'ma_nguoi_dung'      => 'ND06',
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_6'),
                'thiet_bi'           => 'Firefox 123 on Ubuntu 22.04',
                'ip_address'         => '42.113.18.99',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(2),
                'updated_at'         => $now->copy()->subDays(2),
            ],
            [
                'ma_phien'           => 'PDN07',
                'ma_nguoi_dung'      => 'ND07',
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_7'),
                'thiet_bi'           => 'Chrome 120 on Windows 11',
                'ip_address'         => '115.79.138.50',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(2),
                'updated_at'         => $now->copy()->subDays(2),
            ],
            [
                'ma_phien'           => 'PDN08',
                'ma_nguoi_dung'      => 'ND08',
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_8'),
                'thiet_bi'           => 'Safari on iPad Air 5',
                'ip_address'         => '123.30.51.102',
                'het_han_luc'        => $now->copy()->addDays(7),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDay(),
                'updated_at'         => $now->copy()->subDay(),
            ],
            [
                'ma_phien'           => 'PDN09',
                'ma_nguoi_dung'      => 'ND09',
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_9'),
                'thiet_bi'           => 'Chrome 122 on Android 14',
                'ip_address'         => '171.225.185.34',
                'het_han_luc'        => $now->copy()->addDays(7),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDay(),
                'updated_at'         => $now->copy()->subDay(),
            ],
            [
                'ma_phien'           => 'PDN10',
                'ma_nguoi_dung'      => 'ND10',
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_10'),
                'thiet_bi'           => 'Edge 121 on Windows 11',
                'ip_address'         => '1.53.210.8',
                'het_han_luc'        => $now->copy()->addDays(7),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy(),
                'updated_at'         => $now->copy(),
            ],

            // Phiên đăng nhập của Đối tác
            [
                'ma_phien'           => 'PDN11',
                'ma_nguoi_dung'      => 'ND11', // Đối tác 1 (Việt Discovery)
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_11'),
                'thiet_bi'           => 'Chrome 122 on Windows 11',
                'ip_address'         => '14.238.12.80',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(2),
                'updated_at'         => $now->copy()->subDays(2),
            ],
            [
                'ma_phien'           => 'PDN12',
                'ma_nguoi_dung'      => 'ND12', // Đối tác 2 (Sài Gòn Tourist)
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_12'),
                'thiet_bi'           => 'Firefox 123 on macOS',
                'ip_address'         => '118.69.100.22',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDay(),
                'updated_at'         => $now->copy()->subDay(),
            ],

            // Phiên đăng nhập của Du khách
            [
                'ma_phien'           => 'PDN13',
                'ma_nguoi_dung'      => 'ND21', // Du khách Nguyễn Văn An
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_21'),
                'thiet_bi'           => 'Safari on iPhone 14',
                'ip_address'         => '42.118.23.44',
                'het_han_luc'        => $now->copy()->addDays(30),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subHours(10),
                'updated_at'         => $now->copy()->subHours(10),
            ],
            [
                'ma_phien'           => 'PDN14',
                'ma_nguoi_dung'      => 'ND22', // Du khách Trần Thị Bình
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_22'),
                'thiet_bi'           => 'Chrome 122 on Android',
                'ip_address'         => '115.75.12.9',
                'het_han_luc'        => $now->copy()->addDays(30),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subHours(5),
                'updated_at'         => $now->copy()->subHours(5),
            ],
        ];

        // Bổ sung 46 phiên đăng nhập thực tế (PDN15 - PDN60) cho Cán bộ mới, Đối tác & Du khách (ND13..ND115)
        $extraUsers = [
            ['ND13', 'Chrome 131 on Windows 11', '14.162.88.13', 14, null, 72],
            ['ND14', 'Safari 18 on MacBook Pro M3', '118.69.142.14', 14, null, 68],
            ['ND15', 'Edge 131 on Windows 11', '113.160.214.15', 14, null, 65],
            ['ND16', 'Chrome 131 on Windows 10', '42.116.92.16', 14, null, 60],
            ['ND77', 'Chrome 131 on macOS Sequoia', '113.176.45.77', 30, null, 58],
            ['ND78', 'Edge 131 on Windows 11', '113.176.89.78', 30, null, 55],
            ['ND79', 'Safari on iPad Pro M2', '14.238.112.79', 30, null, 52],
            ['ND80', 'Chrome 130 on Windows 11', '171.244.61.80', 30, null, 50],
            ['ND81', 'Firefox 132 on Windows 11', '113.167.22.81', 30, null, 48],
            ['ND82', 'Safari on iPhone 16 Pro', '27.71.104.82', 30, null, 45],
            ['ND83', 'Chrome 131 on macOS Sonoma', '113.167.98.83', 30, null, 44],
            ['ND84', 'Chrome 131 on Windows 11', '14.177.205.84', 14, null, 36],
            ['ND85', 'Chrome 131 on Windows 11', '14.162.145.85', 14, null, 32],
            ['ND86', 'Edge 131 on Windows 11', '14.162.145.86', 14, null, 30],
            ['ND87', 'Chrome 131 on Windows 11', '14.162.145.87', 14, null, 28],
            ['ND88', 'Firefox 132 on Ubuntu 24.04', '14.162.145.88', 14, null, 26],
            ['ND23', 'Safari on iPhone 15', '171.225.44.23', 30, null, 96],
            ['ND24', 'Chrome 131 on Samsung Galaxy S24 Ultra', '125.235.102.24', 30, null, 90],
            ['ND25', 'Safari on iPhone 16', '42.118.67.25', 30, 48, 120],
            ['ND25', 'Chrome 131 on MacBook Air M2', '42.118.67.125', 30, null, 24],
            ['ND26', 'Chrome 131 on Xiaomi 14', '115.79.88.26', 30, null, 84],
            ['ND27', 'Safari on iPhone 14 Pro', '14.241.190.27', 30, null, 80],
            ['ND28', 'Edge 131 on Windows 11', '118.70.112.28', 30, 72, 140],
            ['ND29', 'Chrome 131 on Oppo Find X7', '171.251.33.29', 30, null, 75],
            ['ND31', 'Safari on iPhone 15 Pro', '14.162.99.31', 14, null, 40],
            ['ND33', 'Chrome 131 on Android 14', '113.161.88.33', 14, null, 38],
            ['ND37', 'Safari on iPhone 15 Pro Max', '14.238.55.37', 30, null, 70],
            ['ND40', 'Chrome 131 on Windows 11', '113.176.19.40', 30, null, 66],
            ['ND44', 'Safari on iPad Air M2', '42.113.208.44', 30, null, 62],
            ['ND48', 'Chrome 131 on Samsung Galaxy S23', '171.232.77.48', 30, 30, 110],
            ['ND52', 'Safari on iPhone 16 Pro Max', '115.78.144.52', 30, null, 54],
            ['ND56', 'Chrome 131 on macOS Sequoia', '118.69.211.56', 30, null, 46],
            ['ND61', 'Safari on iPhone 14', '27.72.89.61', 30, null, 42],
            ['ND66', 'Chrome 131 on Pixel 9 Pro', '14.169.34.66', 30, null, 35],
            ['ND71', 'Safari on iPhone 15', '113.185.41.71', 30, 18, 95],
            ['ND75', 'Chrome 131 on Windows 11', '42.119.152.75', 30, null, 29],
            ['ND89', 'Safari on iPhone 16 Pro (Hội An Wi-Fi)', '113.176.120.89', 30, null, 22],
            ['ND90', 'Chrome 131 on MacBook Pro (Hà Nội)', '118.70.88.90', 30, null, 20],
            ['ND91', 'Safari on iPhone 15 Pro Max (TP.HCM)', '115.79.201.91', 30, null, 18],
            ['ND92', 'Edge 131 on Windows 11 (TP. Huế)', '113.167.54.92', 30, null, 16],
            ['ND95', 'Chrome 131 on Samsung Galaxy Z Flip6', '27.78.40.95', 30, null, 14],
            ['ND99', 'Safari on iPhone 15 (Hội An)', '113.176.132.99', 30, null, 12],
            ['ND102', 'Chrome 131 on Android 14 (Duy Xuyên)', '14.177.95.102', 30, null, 9],
            ['ND106', 'Safari on MacBook Air M3 (TP.HCM)', '115.75.188.106', 30, null, 6],
            ['ND110', 'Chrome 131 on Windows 11 (Hà Nội)', '42.113.99.110', 30, null, 4],
            ['ND115', 'Safari on iPhone 16 (Đà Nẵng)', '14.162.210.115', 30, null, 2],
        ];

        foreach ($extraUsers as $idx => [$userId, $device, $ip, $ttlDays, $revokedHoursAgo, $createdHoursAgo]) {
            $pdnNum = 15 + $idx;
            $createdAt = $now->copy()->subHours($createdHoursAgo);
            $sessions[] = [
                'ma_phien'           => 'PDN' . str_pad((string) $pdnNum, 2, '0', STR_PAD_LEFT),
                'ma_nguoi_dung'      => $userId,
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_session_pdn_' . $pdnNum . '_' . $userId),
                'thiet_bi'           => $device,
                'ip_address'         => $ip,
                'het_han_luc'        => $createdAt->copy()->addDays($ttlDays),
                'ngay_thu_hoi'       => $revokedHoursAgo !== null ? $now->copy()->subHours($revokedHoursAgo) : null,
                'created_at'         => $createdAt,
                'updated_at'         => $revokedHoursAgo !== null ? $now->copy()->subHours($revokedHoursAgo) : $createdAt,
            ];
        }

        DB::table('phien_dang_nhaps')->upsert($sessions, ['ma_phien']);
    }
}
