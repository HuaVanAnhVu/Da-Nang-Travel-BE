<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

abstract class Controller
{
    private static ?string $ngayDongBoTrangThaiCuoi = null;

    /**
     * Tự động đồng bộ trạng thái lịch khởi hành và đơn đặt tour theo ngày hôm nay.
     */
    protected function dongBoTrangThaiDatTour(bool $force = false): void
    {
        $today = Carbon::today()->toDateString();
        if (!$force && self::$ngayDongBoTrangThaiCuoi === $today) {
            return;
        }

        DB::table('lich_khoi_hanhs')
            ->whereDate('ngay_khoi_hanh', '<', $today)
            ->whereNotIn('trang_thai', ['da_hoan_thanh', 'da_huy'])
            ->update([
                'trang_thai' => 'da_hoan_thanh',
                'updated_at' => now(),
            ]);

        DB::table('lich_khoi_hanhs')
            ->where('trang_thai', 'hoan_thanh')
            ->update([
                'trang_thai' => 'da_hoan_thanh',
                'updated_at' => now(),
            ]);

        DB::table('dat_tours')
            ->join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->whereDate('lich_khoi_hanhs.ngay_khoi_hanh', '<', $today)
            ->whereNotIn('dat_tours.trang_thai', ['hoan_thanh', 'da_hoan_thanh', 'da_huy', 'tu_choi'])
            ->update([
                'dat_tours.trang_thai' => 'hoan_thanh',
                'dat_tours.updated_at' => now(),
            ]);

        self::$ngayDongBoTrangThaiCuoi = $today;
    }
}
