<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuanHuyenSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa sạch dữ liệu cũ và nạp lại chuẩn xác
        DB::table('quan_huyens')->whereIn('ma_tinh', ['48', '49', '68', '79'])->delete();

        $quanHuyens = [
            // ==========================================
            // THÀNH PHỐ ĐÀ NẴNG (MÃ TỈNH: 48) - 8 ĐƠN VỊ
            // ==========================================
            [
                'ma_huyen'              => '490',
                'ma_tinh'               => '48',
                'ten_huyen'             => 'Quận Hải Châu',
                'loai_don_vi'           => 'quan',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '491',
                'ma_tinh'               => '48',
                'ten_huyen'             => 'Quận Thanh Khê',
                'loai_don_vi'           => 'quan',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '492',
                'ma_tinh'               => '48',
                'ten_huyen'             => 'Quận Sơn Trà',
                'loai_don_vi'           => 'quan',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '493',
                'ma_tinh'               => '48',
                'ten_huyen'             => 'Quận Ngũ Hành Sơn',
                'loai_don_vi'           => 'quan',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '494',
                'ma_tinh'               => '48',
                'ten_huyen'             => 'Quận Liên Chiểu',
                'loai_don_vi'           => 'quan',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '495',
                'ma_tinh'               => '48',
                'ten_huyen'             => 'Quận Cẩm Lệ',
                'loai_don_vi'           => 'quan',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '497',
                'ma_tinh'               => '48',
                'ten_huyen'             => 'Huyện Hòa Vang',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '498',
                'ma_tinh'               => '48',
                'ten_huyen'             => 'Huyện Hoàng Sa',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],

            // ==========================================
            // TỈNH QUẢNG NAM (MÃ TỈNH: 49) - 18 ĐƠN VỊ
            // ==========================================
            [
                'ma_huyen'              => '502',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Thành phố Tam Kỳ',
                'loai_don_vi'           => 'thanh_pho_thuoc_tinh',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '503',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Thành phố Hội An',
                'loai_don_vi'           => 'thanh_pho_thuoc_tinh',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '504',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Tây Giang',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '505',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Đông Giang',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '506',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Đại Lộc',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '507',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Thị xã Điện Bàn',
                'loai_don_vi'           => 'thi_xa',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '508',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Duy Xuyên',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '509',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Quế Sơn',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '510',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Nam Giang',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '511',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Phước Sơn',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '512',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Hiệp Đức',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '513',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Thăng Bình',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '514',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Tiên Phước',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '515',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Bắc Trà My',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '516',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Nam Trà My',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '517',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Núi Thành',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '518',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Phú Ninh',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '519',
                'ma_tinh'               => '49',
                'ten_huyen'             => 'Huyện Nông Sơn',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],

            // ==========================================
            // TỈNH THỪA THIÊN HUẾ (MÃ TỈNH: 46)
            // ==========================================
            [
                'ma_huyen'              => '474',
                'ma_tinh'               => '46',
                'ten_huyen'             => 'Thành phố Huế',
                'loai_don_vi'           => 'thanh_pho_thuoc_tinh',
                'ngay_ngung_hoat_dong'  => null,
            ],
            [
                'ma_huyen'              => '482',
                'ma_tinh'               => '46',
                'ten_huyen'             => 'Huyện Phú Lộc',
                'loai_don_vi'           => 'huyen',
                'ngay_ngung_hoat_dong'  => null,
            ],
        ];

        foreach ($quanHuyens as $item) {
            DB::table('quan_huyens')->updateOrInsert(
                ['ma_huyen' => $item['ma_huyen']],
                $item
            );
        }
    }
}
