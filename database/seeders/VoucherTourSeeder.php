<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VoucherTourSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('voucher_tours')->insert([
            ['ma_voucher' => 'VC01',  'ma_tour' => 'TOUR01'],
            ['ma_voucher' => 'VC01',  'ma_tour' => 'TOUR02'],
            ['ma_voucher' => 'VC02',  'ma_tour' => 'TOUR01'],
            ['ma_voucher' => 'VC03',  'ma_tour' => 'TOUR02'],
            ['ma_voucher' => 'VC03',  'ma_tour' => 'TOUR05'],
            ['ma_voucher' => 'VC04',  'ma_tour' => 'TOUR03'],
            ['ma_voucher' => 'VC05',  'ma_tour' => 'TOUR04'],
            ['ma_voucher' => 'VC06',  'ma_tour' => 'TOUR01'],
            ['ma_voucher' => 'VC06',  'ma_tour' => 'TOUR02'],
            ['ma_voucher' => 'VC07',  'ma_tour' => 'TOUR05'],
            ['ma_voucher' => 'VC08',  'ma_tour' => 'TOUR06'],
            ['ma_voucher' => 'VC09',  'ma_tour' => 'TOUR09'],
            ['ma_voucher' => 'VC10', 'ma_tour' => 'TOUR10'],
        ]);
    }
}
