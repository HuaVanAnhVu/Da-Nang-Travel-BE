<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingStatusSyncService
{
    private static ?string $lastSyncedDate = null;

    /**
     * Tự động đồng bộ trạng thái lịch khởi hành và đơn đặt tour theo ngày hôm nay (thời gian thực):
     * - Mọi lịch khởi hành có ngày khởi hành trước hôm nay (< today) -> 'da_hoan_thanh' (trừ 'da_huy')
     * - Mọi đơn đặt tour thuộc lịch khởi hành trước hôm nay (< today) -> 'hoan_thanh' (trừ 'da_huy', 'tu_choi')
     */
    public static function syncByToday(bool $force = false): void
    {
        $today = Carbon::today()->toDateString();
        if (!$force && self::$lastSyncedDate === $today) {
            return;
        }

        // Cập nhật các lịch khởi hành đã qua ngày hôm nay thành 'da_hoan_thanh'
        DB::table('lich_khoi_hanhs')
            ->whereDate('ngay_khoi_hanh', '<', $today)
            ->whereNotIn('trang_thai', ['da_hoan_thanh', 'da_huy'])
            ->update([
                'trang_thai' => 'da_hoan_thanh',
                'updated_at' => now(),
            ]);

        // Chuẩn hóa bất kỳ bản ghi nào còn lưu 'hoan_thanh' thành 'da_hoan_thanh'
        DB::table('lich_khoi_hanhs')
            ->where('trang_thai', 'hoan_thanh')
            ->update([
                'trang_thai' => 'da_hoan_thanh',
                'updated_at' => now(),
            ]);

        DB::table('dat_tours')
            ->join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->whereDate('lich_khoi_hanhs.ngay_khoi_hanh', '<', $today)
            ->whereNotIn('dat_tours.trang_thai', ['hoan_thanh', 'da_huy', 'tu_choi'])
            ->update([
                'dat_tours.trang_thai' => 'hoan_thanh',
                'dat_tours.updated_at' => now(),
            ]);

        self::$lastSyncedDate = $today;
    }
}
