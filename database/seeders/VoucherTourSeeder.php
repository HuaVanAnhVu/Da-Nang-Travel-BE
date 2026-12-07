<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VoucherTourSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $links = [
            // ===== VC01..VC10 (gốc) =====
            'VC01' => ['TOUR01', 'TOUR02'],
            'VC02' => ['TOUR01'],
            'VC03' => ['TOUR02', 'TOUR05'],
            'VC04' => ['TOUR03'],
            'VC05' => ['TOUR04'],
            'VC06' => ['TOUR01', 'TOUR02'],
            'VC07' => ['TOUR05'],
            'VC08' => ['TOUR06'],
            'VC09' => ['TOUR09'],
            'VC10' => ['TOUR10'],

            // VC11 (tạm dừng) & VC12 (hết hạn) giữ nguyên không gắn tour riêng (áp dụng chung)

            // ===== VC13..VC30 (mở rộng - liên kết chuẩn xác với TOUR01..TOUR44) =====
            // Hội An Heritage (System)
            'VC13' => ['TOUR30', 'TOUR41', 'TOUR33', 'TOUR24', 'TOUR02', 'TOUR34'],
            // Mỹ Sơn Discovery (System)
            'VC14' => ['TOUR05', 'TOUR29', 'TOUR37', 'TOUR42', 'TOUR43', 'TOUR44'],
            // Summer Sea (System)
            'VC15' => ['TOUR06', 'TOUR10', 'TOUR31', 'TOUR40', 'TOUR08', 'TOUR11'],
            // Family Combo (System)
            'VC16' => ['TOUR32', 'TOUR43', 'TOUR44', 'TOUR01', 'TOUR03', 'TOUR25'],
            // Partner Heritage Routes (DT05)
            'VC17' => ['TOUR29', 'TOUR33', 'TOUR37', 'TOUR41', 'TOUR27', 'TOUR05'],
            // Partner Miền Trung Explorer (DT06)
            'VC18' => ['TOUR36', 'TOUR38', 'TOUR31', 'TOUR28', 'TOUR06'],
            // Partner Việt Discovery (DT01)
            'VC19' => ['TOUR35', 'TOUR42', 'TOUR30', 'TOUR22', 'TOUR11'],
            // Partner Sài Gòn Tourist (DT02)
            'VC20' => ['TOUR34', 'TOUR39', 'TOUR43', 'TOUR23', 'TOUR24'],
            // Partner Sun World (DT03)
            'VC21' => ['TOUR32', 'TOUR44', 'TOUR25', 'TOUR03'],
            // Partner Danang River Cruise (DT04)
            'VC22' => ['TOUR40', 'TOUR26', 'TOUR04'],
            // Cổng Trời Đông Giang (System)
            'VC23' => ['TOUR35', 'TOUR36', 'TOUR22'],
            // Hải Vân - Lăng Cô - Bạch Mã (System)
            'VC24' => ['TOUR38', 'TOUR39', 'TOUR28', 'TOUR44'],
            // Cù Lao Chàm (System)
            'VC25' => ['TOUR31', 'TOUR42', 'TOUR06', 'TOUR10'],
            // Đêm Hội An (System)
            'VC26' => ['TOUR33', 'TOUR30', 'TOUR24', 'TOUR04', 'TOUR12'],
            // Early Bird (System)
            'VC27' => ['TOUR42', 'TOUR43', 'TOUR44', 'TOUR35'],
            // Foodie Quảng Nam (System)
            'VC28' => ['TOUR41', 'TOUR30', 'TOUR34', 'TOUR09'],
            // Weekday Go (tạm dừng)
            'VC29' => ['TOUR34', 'TOUR27', 'TOUR40'],
            // Tết Sale (hết hạn)
            'VC30' => ['TOUR01', 'TOUR02'],
        ];

        $rows = [];
        foreach ($links as $maVoucher => $tours) {
            foreach (array_unique($tours) as $maTour) {
                $rows[] = [
                    'ma_voucher' => $maVoucher,
                    'ma_tour'    => $maTour,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('voucher_tours')->insertOrIgnore($rows);
    }
}
