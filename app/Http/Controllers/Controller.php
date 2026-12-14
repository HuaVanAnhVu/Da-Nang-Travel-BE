<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

abstract class Controller
{
    private static ?string $ngayDongBoTrangThaiCuoi = null;

    /**
     * Tự động giải phóng các đơn giữ chỗ QR quá hạn 10 phút chưa thanh toán và đồng bộ trạng thái đơn theo ngày khởi hành.
     */
    protected function dongBoTrangThaiDatTour(bool $force = false): void
    {
        $now = now();
        $tenMinsAgo = $now->copy()->subMinutes(10);

        $expiredUnpaid = DB::table('dat_tours')
            ->join('hoa_dons', 'dat_tours.ma_dat_tour', '=', 'hoa_dons.ma_dat_tour')
            ->leftJoin('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->leftJoin('tour_du_lichs', 'lich_khoi_hanhs.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->whereNull('dat_tours.deleted_at')
            ->where('dat_tours.trang_thai', 'cho_xac_nhan')
            ->where('hoa_dons.trang_thai', 'chua_thanh_toan')
            ->where(function ($q) use ($now, $tenMinsAgo) {
                $q->where(function ($sub) use ($now) {
                    $sub->whereNotNull('dat_tours.het_han_giu_cho')
                        ->where('dat_tours.het_han_giu_cho', '<=', $now);
                })->orWhere(function ($sub) use ($tenMinsAgo) {
                    $sub->whereNull('dat_tours.het_han_giu_cho')
                        ->where('dat_tours.created_at', '<=', $tenMinsAgo);
                });
            })
            ->select(
                'dat_tours.ma_dat_tour',
                'dat_tours.ma_nguoi_dung',
                'dat_tours.ma_lich_khoi_hanh',
                'dat_tours.so_nguoi',
                'lich_khoi_hanhs.ngay_khoi_hanh',
                'lich_khoi_hanhs.tong_so_cho',
                'tour_du_lichs.ten_tour',
                'ho_so_doi_tacs.ma_nguoi_dai_dien'
            )
            ->get();

        if ($expiredUnpaid->isNotEmpty()) {
            $notifiedRows = [];

            DB::transaction(function () use ($expiredUnpaid, &$notifiedRows) {
                foreach ($expiredUnpaid as $row) {
                    $affected = DB::table('dat_tours')
                        ->where('ma_dat_tour', $row->ma_dat_tour)
                        ->where('trang_thai', 'cho_xac_nhan')
                        ->update([
                            'trang_thai' => 'da_huy',
                            'ly_do_huy'  => 'Tự động hủy do quá thời hạn giữ chỗ 10 phút chưa thanh toán',
                            'ngay_huy'   => now(),
                            'updated_at' => now(),
                        ]);

                    if ($affected > 0) {
                        DB::table('hoa_dons')
                            ->where('ma_dat_tour', $row->ma_dat_tour)
                            ->where('trang_thai', 'chua_thanh_toan')
                            ->update([
                                'trang_thai' => 'huy',
                                'updated_at' => now(),
                            ]);

                        if ($row->ma_lich_khoi_hanh && (int) $row->so_nguoi > 0) {
                            $lichRow = DB::table('lich_khoi_hanhs')
                                ->where('ma_lich_khoi_hanh', $row->ma_lich_khoi_hanh)
                                ->lockForUpdate()
                                ->first();

                            if ($lichRow) {
                                $soChoMoi = (int) $lichRow->so_cho_con_lai + (int) $row->so_nguoi;
                                $tongSoCho = (int) ($lichRow->tong_so_cho ?? 0);
                                if ($tongSoCho > 0) {
                                    $soChoMoi = min($tongSoCho, $soChoMoi);
                                }
                                DB::table('lich_khoi_hanhs')
                                    ->where('ma_lich_khoi_hanh', $row->ma_lich_khoi_hanh)
                                    ->update([
                                        'so_cho_con_lai' => $soChoMoi,
                                        'updated_at'     => now(),
                                    ]);
                            }
                        }

                        if ($row->ma_lich_khoi_hanh && $row->ma_nguoi_dung) {
                            DB::table('giu_cho_tours')
                                ->where('ma_lich_khoi_hanh', $row->ma_lich_khoi_hanh)
                                ->where('ma_nguoi_dung', (string) $row->ma_nguoi_dung)
                                ->where('trang_thai', 'dang_giu')
                                ->update([
                                    'trang_thai' => 'het_han',
                                    'updated_at' => now(),
                                ]);
                        }

                        $notifiedRows[] = $row;
                    }
                }
            });

            foreach ($notifiedRows as $row) {
                $tenTour = $row->ten_tour ?: 'Tour du lịch Đà Nẵng';
                $ngayKh  = $row->ngay_khoi_hanh ? date('d/m/Y', strtotime((string) $row->ngay_khoi_hanh)) : '';
                $soNguoi = max(1, (int) $row->so_nguoi);

                if (!empty($row->ma_nguoi_dung)) {
                    ThongBaoController::taoThongBao(
                        (string) $row->ma_nguoi_dung,
                        "Đơn #{$row->ma_dat_tour} đã tự động hủy do quá 10 phút giữ chỗ",
                        "Đơn đặt tour #{$row->ma_dat_tour} cho tour '{$tenTour}'" . ($ngayKh ? " (khởi hành {$ngayKh})" : '') . " đã tự động hủy vì hết thời hạn giữ chỗ 10 phút chưa thanh toán. Hệ thống đã tự động nhả lại {$soNguoi} chỗ trống.",
                        'huy_tour',
                        'khach_hang'
                    );
                }

                if (!empty($row->ma_nguoi_dai_dien)) {
                    ThongBaoController::taoThongBao(
                        (string) $row->ma_nguoi_dai_dien,
                        "Đơn #{$row->ma_dat_tour} hết hạn 10 phút giữ chỗ (đã nhả {$soNguoi} chỗ)",
                        "Đơn #{$row->ma_dat_tour} của tour '{$tenTour}'" . ($ngayKh ? " (khởi hành {$ngayKh}, {$soNguoi} khách)" : " ({$soNguoi} khách)") . " chưa hoàn tất thanh toán trong 10 phút nên hệ thống đã tự động hủy và hoàn trả ngay {$soNguoi} chỗ trống vào lịch khởi hành.",
                        'huy_tour',
                        'doi_tac'
                    );
                }
            }
        }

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
            ->where('dat_tours.trang_thai', 'da_xac_nhan')
            ->update([
                'dat_tours.trang_thai' => 'hoan_thanh',
                'dat_tours.updated_at' => now(),
            ]);

        DB::table('dat_tours')
            ->join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->whereDate('lich_khoi_hanhs.ngay_khoi_hanh', '<', $today)
            ->where('dat_tours.trang_thai', 'cho_xac_nhan')
            ->update([
                'dat_tours.trang_thai' => 'da_huy',
                'dat_tours.ly_do_huy'  => 'Đơn chưa được xác nhận trước ngày khởi hành',
                'dat_tours.updated_at' => now(),
            ]);

        self::$ngayDongBoTrangThaiCuoi = $today;
    }
}
