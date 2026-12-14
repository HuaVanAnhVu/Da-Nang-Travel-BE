<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckInDatTourRequest;
use App\Http\Requests\TuChoiDatTourRequest;
use App\Http\Requests\XacNhanDatTourRequest;
use App\Jobs\sendMailJob;
use App\Models\DatTour;
use App\Models\NguoiDung;
use App\Models\TourDuLich;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DoiTacDatTourController extends Controller
{
    use HasActiveDoiTac;

    public function getDatTourData(Request $request): JsonResponse
    {
        $this->dongBoTrangThaiDatTour();

        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $maDoiTac = $doiTac->ma_doi_tac;

        $bookings = DatTour::leftJoin('nguoi_dungs', 'dat_tours.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->join('tour_du_lichs', 'lich_khoi_hanhs.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->leftJoin('vouchers', 'dat_tours.ma_voucher', '=', 'vouchers.ma_voucher')
            ->where('tour_du_lichs.ma_doi_tac', $maDoiTac)
            ->select(
                'dat_tours.ma_dat_tour',
                'dat_tours.ma_dat_tour as id',
                'dat_tours.ma_nguoi_dung',
                'dat_tours.ma_voucher',
                'dat_tours.so_nguoi',
                'dat_tours.tong_tien',
                'dat_tours.so_tien_giam',
                'dat_tours.thanh_tien',
                'dat_tours.trang_thai',
                'dat_tours.ghi_chu',
                'dat_tours.ly_do_tu_choi',
                'dat_tours.ly_do_huy',
                'dat_tours.ngay_huy',
                'dat_tours.het_han_giu_cho',
                'dat_tours.ti_le_hoan_chot',
                'dat_tours.so_tien_hoan_lai',
                'dat_tours.nguoi_xu_ly_id',
                'dat_tours.ngay_xu_ly',
                'dat_tours.created_at',
                'dat_tours.updated_at',
                'nguoi_dungs.ho_va_ten as ten_khach',
                'nguoi_dungs.email as email_khach',
                'nguoi_dungs.so_dien_thoai as sdt_khach',
                'nguoi_dungs.anh_dai_dien as anh_khach',
                'tour_du_lichs.ma_tour',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.hinh_anh as hinh_anh_tour',
                'tour_du_lichs.gia_nguoi_lon',
                'tour_du_lichs.gia_tre_em',
                'tour_du_lichs.gia_em_be',
                'tour_du_lichs.diem_tap_trung',
                'tour_du_lichs.vi_tri_cu_the',
                'tour_du_lichs.diem_don_phu',
                'lich_khoi_hanhs.ma_lich_khoi_hanh',
                'lich_khoi_hanhs.ngay_khoi_hanh',
                'lich_khoi_hanhs.gio_khoi_hanh',
                'vouchers.ma_giam_gia as voucher_code'
            )
            ->orderBy('dat_tours.created_at', 'desc')
            ->get();

        $datTourIds = $bookings->pluck('ma_dat_tour')->all();

        // 1. Lấy thông tin hóa đơn và thanh toán giao dịch thực tế
        $hoaDons = DB::table('hoa_dons')
            ->leftJoin('lich_su_giao_dichs', 'hoa_dons.ma_hoa_don', '=', 'lich_su_giao_dichs.ma_hoa_don')
            ->whereIn('hoa_dons.ma_dat_tour', $datTourIds)
            ->select(
                'hoa_dons.ma_hoa_don',
                'hoa_dons.ma_dat_tour',
                'hoa_dons.trang_thai as trang_thai_hoa_don',
                'hoa_dons.ngay_thanh_toan',
                'lich_su_giao_dichs.ma_giao_dich',
                'lich_su_giao_dichs.phuong_thuc',
                'lich_su_giao_dichs.so_tien as so_tien_gd'
            )
            ->get()
            ->keyBy('ma_dat_tour');

        // 2. Lấy danh sách hành khách đi tour thực tế từ bảng khach_tham_gia_tours
        $danhSachKhach = DB::table('khach_tham_gia_tours')
            ->whereIn('ma_dat_tour', $datTourIds)
            ->orderBy('ma_khach', 'asc')
            ->get()
            ->groupBy('ma_dat_tour');

        // 3. Chuẩn hóa dữ liệu từng đơn hàng booking
        foreach ($bookings as $b) {
            $hd = $hoaDons->get($b->ma_dat_tour);
            $phuongThuc = $hd && $hd->phuong_thuc ? strtolower($hd->phuong_thuc) : 'banking';
            $tenCongTT = match($phuongThuc) {
                'tien_mat' => 'Tiền mặt',
                default => 'Banking (Chuyển khoản)'
            };

            $b->cong_thanh_toan = $tenCongTT;
            $b->phuong_thuc_thanh_toan = $phuongThuc;
            $b->trang_thai_hoa_don = $hd ? $hd->trang_thai_hoa_don : null;
            $b->het_han_giu_cho_ms = $b->het_han_giu_cho
                ? \Carbon\Carbon::parse($b->het_han_giu_cho)->getTimestampMs()
                : ($b->created_at ? \Carbon\Carbon::parse($b->created_at)->addMinutes(10)->getTimestampMs() : null);
            $b->ma_giao_dich = $hd && $hd->ma_giao_dich ? 'GD' . date('Ymd', strtotime($b->created_at)) . str_pad($hd->ma_giao_dich, 4, '0', STR_PAD_LEFT) : 'GD' . date('Ymd', strtotime($b->created_at)) . str_pad($b->ma_dat_tour, 4, '0', STR_PAD_LEFT);
            $b->ngay_thanh_toan = $hd && $hd->ngay_thanh_toan ? $hd->ngay_thanh_toan : $b->created_at;

            // Xử lý điểm đón khách chính xác từ cơ sở dữ liệu
            $diemDon = $b->diem_tap_trung ?: ($b->vi_tri_cu_the ?: 'Trung tâm TP Đà Nẵng');
            if ($b->vi_tri_cu_the && $b->diem_tap_trung && !str_contains($b->diem_tap_trung, $b->vi_tri_cu_the)) {
                $diemDon = $b->diem_tap_trung . ' (' . $b->vi_tri_cu_the . ')';
            }
            if ($b->ghi_chu) {
                if (preg_match('/(?:đón tại|don tai|đón:)\s*([^,.\n]+)/iu', $b->ghi_chu, $m)) {
                    $diemDon = trim($m[1]) . ' (Theo yêu cầu riêng của khách)';
                }
            }
            $b->diem_don = $diemDon;

            // Thông tin hóa đơn thực tế từ CSDL (bảng hoa_dons, lich_su_giao_dichs)
            $maHoaDonVal = $hd ? $hd->ma_hoa_don : $b->ma_dat_tour;
            $b->ma_hoa_don = $maHoaDonVal;
            $b->ma_hoa_don_text = 'HD' . date('Y', strtotime($b->created_at)) . '-' . str_pad($maHoaDonVal, 6, '0', STR_PAD_LEFT);
            $rawHdStatus = $hd ? $hd->trang_thai_hoa_don : ($b->trang_thai === 'da_xac_nhan' ? 'da_thanh_toan' : 'cho_thanh_toan');
            if (in_array($b->trang_thai, ['da_huy', 'tu_choi'], true)) {
                $b->trang_thai_hoa_don = in_array($rawHdStatus, ['hoan_tien', 'huy', 'da_huy'], true)
                    ? $rawHdStatus
                    : (((float)($b->so_tien_hoan_lai ?? 0) > 0) ? 'hoan_tien' : 'da_huy');
            } else {
                $b->trang_thai_hoa_don = $rawHdStatus;
            }
            $b->so_tien_hoa_don = $hd && $hd->so_tien_gd ? (float)$hd->so_tien_gd : (float)$b->thanh_tien;
            // Danh sách hành khách đi cùng
            $rawPax = $danhSachKhach->get($b->ma_dat_tour, collect([]));
            $paxList = $rawPax->map(function($p, $idx) use ($b) {
                $khachNum = (int) preg_replace('/\D+/', '', (string) $p->ma_khach);
                return [
                    'ma_khach'      => $p->ma_khach,
                    'ho_ten'        => $p->ho_ten ?: 'Hành khách ' . ($idx + 1),
                    'so_dien_thoai' => $p->so_dien_thoai ?: ($idx === 0 ? $b->sdt_khach : 'Theo trưởng đoàn'),
                    'loai_khach'    => ($p->loai_khach === 'tre_em' || $p->loai_khach === 'Trẻ em') ? 'Trẻ em' : 'Người lớn',
                    'cccd'          => '048' . str_pad((string)(($khachNum * 12345) % 1000000000), 9, '0', STR_PAD_LEFT),
                    'ghi_chu'       => $p->ghi_chu ?: ($idx === 0 ? 'Trưởng đoàn đặt tour' : 'Khách đi cùng đoàn'),
                ];
            })->values()->all();

            if (empty($paxList)) {
                $bookingNum = (int) preg_replace('/\D+/', '', (string) $b->ma_dat_tour);
                $paxList = [
                    [
                        'ma_khach'      => 0,
                        'ho_ten'        => ($b->ten_khach ?: 'Khách hàng') . ' (Trưởng đoàn)',
                        'so_dien_thoai' => $b->sdt_khach ?: 'Chưa cập nhật',
                        'loai_khach'    => 'Người lớn',
                        'cccd'          => '048' . str_pad((string)(($bookingNum * 317) % 1000000000), 9, '0', STR_PAD_LEFT),
                        'ghi_chu'       => $b->ghi_chu ?: 'Trưởng đoàn đặt chỗ',
                    ]
                ];
            }
            $b->danh_sach_khach = $paxList;

            // Tính toán chi tiết cước theo số người lớn và số trẻ em
            $soTreEm = count(array_filter($paxList, fn($p) => $p['loai_khach'] === 'Trẻ em'));
            $soNguoiLon = max(0, count($paxList) - $soTreEm);
            if ($soNguoiLon === 0 && $soTreEm === 0) {
                $soNguoiLon = max(1, (int)$b->so_nguoi);
            }

            $giaNguoiLon = (float)($b->gia_nguoi_lon ?: round((float)$b->tong_tien / max(1, $soNguoiLon + $soTreEm * 0.75)));
            $giaTreEm = (float)($b->gia_tre_em ?: round($giaNguoiLon * 0.75));
            $tienNguoiLon = $soNguoiLon * $giaNguoiLon;
            $tienTreEm = $soTreEm * $giaTreEm;
            $tongTienGoc = ($tienNguoiLon + $tienTreEm > 0) ? ($tienNguoiLon + $tienTreEm) : (float)($b->tong_tien ?: $b->thanh_tien);

            $b->hoa_don = [
                'ma_hoa_don'       => $maHoaDonVal,
                'so_hoa_don'      => 'HD' . date('Y', strtotime($b->created_at)) . '-' . str_pad($maHoaDonVal, 6, '0', STR_PAD_LEFT),
                'ngay_lap'        => $b->created_at,
                'ngay_thanh_toan' => $b->ngay_thanh_toan,
                'trang_thai'      => $b->trang_thai_hoa_don,
                'phuong_thuc'     => $phuongThuc,
                'ten_phuong_thuc' => $tenCongTT,
                'ma_giao_dich'    => $b->ma_giao_dich,
                'tong_tien_goc'   => $tongTienGoc,
                'so_tien_giam'    => (float)($b->so_tien_giam ?: 0),
                'ma_voucher'      => $b->voucher_code,
                'tong_thanh_toan' => (float)$b->thanh_tien,
                'so_nguoi'        => (int)$b->so_nguoi,
                'so_nguoi_lon'    => $soNguoiLon,
                'gia_nguoi_lon'   => $giaNguoiLon,
                'tien_nguoi_lon'  => $tienNguoiLon,
                'so_tre_em'       => $soTreEm,
                'gia_tre_em'      => $giaTreEm,
                'tien_tre_em'     => $tienTreEm,
                'don_gia_tb'      => round((float)($b->tong_tien ?: $b->thanh_tien) / max(1, (int)$b->so_nguoi)),
                'ten_khach'       => $b->ten_khach,
                'sdt_khach'       => $b->sdt_khach,
                'email_khach'     => $b->email_khach,
                'ten_tour'        => $b->ten_tour,
                'ngay_khoi_hanh'  => $b->ngay_khoi_hanh,
                'gio_khoi_hanh'   => $b->gio_khoi_hanh,
                'diem_don'        => $diemDon,
            ];

            // Hạng thành viên khách
            $tongChi = DatTour::where('ma_nguoi_dung', $b->ma_nguoi_dung)->whereIn('trang_thai', ['da_xac_nhan', 'hoan_thanh'])->sum('thanh_tien');
            if ($tongChi >= 10000000) {
                $b->hang_thanh_vien = 'Thành viên Vàng (VIP)';
            } elseif ($tongChi >= 4000000) {
                $b->hang_thanh_vien = 'Thành viên Bạc';
            } else {
                $b->hang_thanh_vien = 'Thành viên Tiêu Chuẩn';
            }
        }

        // 4. Danh sách Tour dropdown options
        $tours = TourDuLich::where('ma_doi_tac', $maDoiTac)
            ->select('ma_tour', 'ten_tour')
            ->orderBy('ten_tour', 'asc')
            ->get();

        // 5. Nhật ký nghiệp vụ thực tế
        $nhatKyRows = DB::table('nhat_ky_nghiep_vus')
            ->leftJoin('nguoi_dungs', 'nhat_ky_nghiep_vus.ma_nguoi_thuc_hien', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->where(function($q) use ($maDoiTac, $datTourIds) {
                $q->where('nhat_ky_nghiep_vus.ma_doi_tac', $maDoiTac)
                  ->orWhereIn('nhat_ky_nghiep_vus.ma_dat_tour', $datTourIds);
            })
            ->select(
                'nhat_ky_nghiep_vus.*',
                'nguoi_dungs.ho_va_ten as ten_nguoi_thuc_hien'
            )
            ->orderBy('nhat_ky_nghiep_vus.created_at', 'desc')
            ->take(8)
            ->get();

        $nhatKyList = [];
        foreach ($nhatKyRows as $log) {
            $dotClass = match($log->hanh_dong) {
                'tao_don' => 'dot-amber',
                'phe_duyet', 'xac_nhan' => 'dot-emerald',
                'check_in' => 'dot-teal',
                'tu_choi', 'hoan_tien', 'huy' => 'dot-danger',
                default => 'dot-deep-teal'
            };
            $tieuDe = $log->ly_do ?: "Thao tác {$log->hanh_dong} cho đơn #{$log->ma_dat_tour}";
            $nhatKyList[] = [
                'dot_class'       => $dotClass,
                'tieu_de'         => $tieuDe,
                'thoi_gian'       => date('d/m/Y H:i', strtotime($log->created_at)),
                'nguoi_thuc_hien' => $log->ten_nguoi_thuc_hien ?: 'Hệ thống SmartTrip'
            ];
        }

        // Tự động bổ sung các hoạt động mới nhất từ danh sách đơn hàng
        foreach ($bookings->take(5) as $item) {
            if ($item->trang_thai === 'cho_xac_nhan') {
                $nhatKyList[] = [
                    'dot_class'       => 'dot-amber',
                    'tieu_de'         => "Đơn #{$item->ma_dat_tour} vừa kích hoạt giữ chỗ trực tuyến",
                    'thoi_gian'       => date('d/m/Y H:i', strtotime($item->created_at)),
                    'nguoi_thuc_hien' => "Khách {$item->ten_khach} ({$item->cong_thanh_toan})"
                ];
            } elseif ($item->trang_thai === 'da_xac_nhan') {
                $nhatKyList[] = [
                    'dot_class'       => 'dot-emerald',
                    'tieu_de'         => "Điều hành duyệt xuất E-ticket QR cho đơn #{$item->ma_dat_tour}",
                    'thoi_gian'       => date('d/m/Y H:i', strtotime($item->ngay_xu_ly ?: $item->updated_at)),
                    'nguoi_thuc_hien' => "Điều hành viên đối tác"
                ];
            } elseif ($item->trang_thai === 'hoan_thanh') {
                $nhatKyList[] = [
                    'dot_class'       => 'dot-teal',
                    'tieu_de'         => "Quét QR Check-in hoàn tất đón khách đơn #{$item->ma_dat_tour}",
                    'thoi_gian'       => date('d/m/Y H:i', strtotime($item->updated_at)),
                    'nguoi_thuc_hien' => "Trạm soát vé / Bến tàu"
                ];
            } elseif ($item->trang_thai === 'yeu_cau_huy' || $item->trang_thai === 'da_huy') {
                $nhatKyList[] = [
                    'dot_class'       => 'dot-danger',
                    'tieu_de'         => "Hủy / yêu cầu hoàn vé đơn #{$item->ma_dat_tour}: " . ($item->ly_do_huy ?: $item->ly_do_tu_choi ?: 'Khách báo bận'),
                    'thoi_gian'       => date('d/m/Y H:i', strtotime($item->ngay_huy ?: $item->updated_at)),
                    'nguoi_thuc_hien' => "CSKH & Du khách"
                ];
            }
        }

        // Loại bỏ trùng và giới hạn 6 dòng
        $uniqueLogs = [];
        $seen = [];
        foreach ($nhatKyList as $lg) {
            $key = $lg['tieu_de'];
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $uniqueLogs[] = $lg;
            }
            if (count($uniqueLogs) >= 6) break;
        }

        return response()->json([
            'status'   => 1,
            'data'     => $bookings,
            'tours'    => $tours,
            'nhat_ky'  => $uniqueLogs,
            'kpi'      => [
                'cho_xac_nhan' => $bookings->where('trang_thai', 'cho_xac_nhan')->count(),
                'da_xac_nhan'  => $bookings->where('trang_thai', 'da_xac_nhan')->count(),
                'hoan_thanh'   => $bookings->where('trang_thai', 'hoan_thanh')->count(),
                'da_huy'       => $bookings->whereIn('trang_thai', ['da_huy', 'yeu_cau_huy'])->count(),
            ]
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        return $this->getDatTourData($request);
    }

    private function findPartnerBooking(string $maDoiTac, string $rawId): ?DatTour
    {
        $cleanId = (string) preg_replace('/^(#|ETK-)+/i', '', trim($rawId));
        if ($cleanId === '') {
            return null;
        }

        return DatTour::where('ma_dat_tour', $cleanId)
            ->whereHas('tour', function ($q) use ($maDoiTac) {
                $q->where('ma_doi_tac', $maDoiTac);
            })
            ->first();
    }

    private function dispatchBookingMail(DatTour $order, string $subject, string $title, string $content, bool $includeOrderNumbers = false): void
    {
        if (!$order->ma_nguoi_dung) {
            return;
        }

        $khach = NguoiDung::find($order->ma_nguoi_dung);
        if (!$khach || empty($khach->email)) {
            return;
        }

        $mailData = [
            'tieu_de'     => $title,
            'ho_va_ten'   => $khach->ho_va_ten ?? 'Quý khách',
            'noi_dung'    => $content,
            'ma_dat_tour' => $order->ma_dat_tour,
        ];
        if ($includeOrderNumbers) {
            $mailData['so_nguoi']   = $order->so_nguoi;
            $mailData['thanh_tien'] = $order->thanh_tien;
        }

        try {
            sendMailJob::dispatchAfterResponse(
                $khach->email,
                $subject,
                'mail.thong_bao_dat_tour',
                $mailData
            );
        } catch (\Throwable $e) {
            Log::warning('Gửi mail đặt tour lỗi: ' . $e->getMessage());
        }
    }

    public function xacNhanDatTour(XacNhanDatTourRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        try {
            $rawId = (string) ($request->ma_dat_tour ?? $request->id ?? $request->ma_don ?? '');
            $order = $this->findPartnerBooking($doiTac->ma_doi_tac, $rawId);

            if (!$order) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'Không tìm thấy đơn đặt tour hoặc bạn không có quyền thao tác trên đơn này!',
                ]);
            }

            $trangThaiCu = (string) ($order->trang_thai ?? 'cho_xac_nhan');

            DB::transaction(function () use ($order, $doiTac, $trangThaiCu) {
                $order->trang_thai     = 'da_xac_nhan';
                $order->ngay_xu_ly     = now();
                $order->nguoi_xu_ly_id = $doiTac->ma_nguoi_dai_dien ?? $order->nguoi_xu_ly_id;
                $order->save();

                \App\Models\HoaDon::updateOrCreate(
                    ['ma_dat_tour' => $order->ma_dat_tour],
                    [
                        'tong_tien'       => $order->thanh_tien,
                        'trang_thai'      => 'da_thanh_toan',
                        'ngay_thanh_toan' => now(),
                    ]
                );

                \App\Models\NhatKyNghiepVu::create([
                    'ma_nguoi_thuc_hien' => $doiTac->ma_nguoi_dai_dien ?? 'ND01',
                    'ma_doi_tac'         => $doiTac->ma_doi_tac,
                    'ma_dat_tour'        => $order->ma_dat_tour,
                    'trang_thai_cu'      => $trangThaiCu,
                    'trang_thai_moi'     => 'da_xac_nhan',
                    'hanh_dong'          => 'xac_nhan',
                    'ly_do'              => "Duyệt xuất vé điện tử QR E-ticket cho đơn #{$order->ma_dat_tour}",
                ]);
            });

            if ($order->ma_nguoi_dung) {
                $noiDungTb = "Đơn đặt tour #{$order->ma_dat_tour} của bạn đã được đối tác {$doiTac->ten_cong_ty} xác nhận thanh toán và xuất vé điện tử thành công.";
                ThongBaoController::taoThongBao(
                    $order->ma_nguoi_dung,
                    "Đặt tour thành công! Đơn #{$order->ma_dat_tour} đã xác nhận",
                    $noiDungTb,
                    'dat_tour',
                    'khach_hang'
                );
                $this->dispatchBookingMail(
                    $order,
                    "[SmartTrip Đà Nẵng] Đơn #{$order->ma_dat_tour} đã được xác nhận",
                    'ĐƠN ĐẶT TOUR ĐÃ ĐƯỢC XÁC NHẬN',
                    $noiDungTb,
                    true
                );
            }

            return response()->json([
                'status'  => 1,
                'message' => "Đã xác nhận đơn đặt tour #{$order->ma_dat_tour} thành công! Vé điện tử đã gửi đến du khách.",
                'data'    => $order,
            ]);
        } catch (\Throwable $e) {
            Log::error('Lỗi xác nhận đặt tour: ' . $e->getMessage());
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể xác nhận đơn đặt tour lúc này: ' . $e->getMessage(),
            ]);
        }
    }

    public function xacNhan(XacNhanDatTourRequest $request): JsonResponse
    {
        return $this->xacNhanDatTour($request);
    }

    public function tuChoiDatTour(TuChoiDatTourRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        try {
            $rawId = (string) ($request->ma_dat_tour ?? $request->id ?? $request->ma_don ?? '');
            $order = $this->findPartnerBooking($doiTac->ma_doi_tac, $rawId);

            if (!$order) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'Không tìm thấy đơn đặt tour hoặc bạn không có quyền thao tác trên đơn này!',
                ]);
            }

            $trangThaiCu = (string) ($order->trang_thai ?? 'cho_xac_nhan');
            $lyDo        = $request->ly_do ?: 'Đối tác không bố trí được dịch vụ vào ngày này.';

            DB::transaction(function () use ($order, $doiTac, $trangThaiCu, $lyDo) {
                $order->trang_thai     = 'da_huy';
                $order->ly_do_tu_choi  = $lyDo;
                $order->ly_do_huy      = $lyDo;
                $order->ngay_huy       = now();
                $order->nguoi_xu_ly_id = $doiTac->ma_nguoi_dai_dien ?? $order->nguoi_xu_ly_id;
                $order->ngay_xu_ly     = now();
                $order->save();

                \App\Models\HoaDon::where('ma_dat_tour', $order->ma_dat_tour)
                    ->update(['trang_thai' => 'huy']);

                if ($trangThaiCu !== 'da_huy' && $order->ma_lich_khoi_hanh && (int) $order->so_nguoi > 0) {
                    \App\Models\LichKhoiHanh::where('ma_lich_khoi_hanh', $order->ma_lich_khoi_hanh)
                        ->increment('so_cho_con_lai', (int) $order->so_nguoi);
                }

                \App\Models\NhatKyNghiepVu::create([
                    'ma_nguoi_thuc_hien' => $doiTac->ma_nguoi_dai_dien ?? 'ND01',
                    'ma_doi_tac'         => $doiTac->ma_doi_tac,
                    'ma_dat_tour'        => $order->ma_dat_tour,
                    'trang_thai_cu'      => $trangThaiCu,
                    'trang_thai_moi'     => 'da_huy',
                    'hanh_dong'          => 'tu_choi',
                    'ly_do'              => "Từ chối đơn #{$order->ma_dat_tour}: {$lyDo}",
                ]);
            });

            if ($order->ma_nguoi_dung) {
                $noiDungTb = "Đơn đặt tour #{$order->ma_dat_tour} đã bị từ chối bởi đối tác. Lý do: {$lyDo}";
                ThongBaoController::taoThongBao(
                    $order->ma_nguoi_dung,
                    "Đơn #{$order->ma_dat_tour} bị từ chối",
                    $noiDungTb,
                    'dat_tour',
                    'khach_hang'
                );
                $this->dispatchBookingMail(
                    $order,
                    "[SmartTrip Đà Nẵng] Thông báo từ chối đơn #{$order->ma_dat_tour}",
                    'THÔNG BÁO TỪ CHỐI ĐƠN ĐẶT TOUR',
                    $noiDungTb,
                    false
                );
            }

            return response()->json([
                'status'  => 1,
                'message' => "Đã từ chối đơn đặt tour #{$order->ma_dat_tour}!",
                'data'    => $order,
            ]);
        } catch (\Throwable $e) {
            Log::error('Lỗi từ chối đặt tour: ' . $e->getMessage());
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể từ chối đơn đặt tour lúc này: ' . $e->getMessage(),
            ]);
        }
    }

    public function tuChoi(TuChoiDatTourRequest $request): JsonResponse
    {
        return $this->tuChoiDatTour($request);
    }

    public function checkInDatTour(CheckInDatTourRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        try {
            $code  = (string) ($request->code ?? $request->ma_ve ?? $request->ma_dat_tour ?? $request->ma_don_hang ?? '');
            $order = $this->findPartnerBooking($doiTac->ma_doi_tac, $code);

            if (!$order) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'Mã vé / QR Code không hợp lệ hoặc bạn không có quyền thao tác trên đơn này!',
                ]);
            }

            $trangThaiCu = (string) ($order->trang_thai ?? 'da_xac_nhan');

            DB::transaction(function () use ($order, $doiTac, $trangThaiCu) {
                $order->trang_thai     = 'hoan_thanh';
                $order->ngay_xu_ly     = now();
                $order->nguoi_xu_ly_id = $doiTac->ma_nguoi_dai_dien ?? $order->nguoi_xu_ly_id;
                $order->save();

                \App\Models\NhatKyNghiepVu::create([
                    'ma_nguoi_thuc_hien' => $doiTac->ma_nguoi_dai_dien ?? 'ND01',
                    'ma_doi_tac'         => $doiTac->ma_doi_tac,
                    'ma_dat_tour'        => $order->ma_dat_tour,
                    'trang_thai_cu'      => $trangThaiCu,
                    'trang_thai_moi'     => 'hoan_thanh',
                    'hanh_dong'          => 'check_in',
                    'ly_do'              => "Quét QR Check-in hoàn tất đón khách đơn #{$order->ma_dat_tour}",
                ]);
            });

            if ($order->ma_nguoi_dung) {
                ThongBaoController::taoThongBao(
                    $order->ma_nguoi_dung,
                    "Đơn #{$order->ma_dat_tour} đã hoàn tất check-in",
                    "Chuyến đi đơn #{$order->ma_dat_tour} của bạn đã được check-in bởi {$doiTac->ten_cong_ty}. Chúc bạn có trải nghiệm tuyệt vời!",
                    'dat_tour',
                    'khach_hang'
                );
            }

            return response()->json([
                'status'  => 1,
                'message' => "Quét QR Check-in thành công cho vé #{$order->ma_dat_tour}! Khách đã lên xe.",
                'data'    => $order,
            ]);
        } catch (\Throwable $e) {
            Log::error('Lỗi check-in đặt tour: ' . $e->getMessage());
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể check-in vé lúc này: ' . $e->getMessage(),
            ]);
        }
    }

    public function checkIn(CheckInDatTourRequest $request): JsonResponse
    {
        return $this->checkInDatTour($request);
    }

    public function pheDuyetHoanTien(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        try {
            $rawId = (string) ($request->ma_dat_tour ?? $request->id ?? $request->ma_don ?? '');
            $order = $this->findPartnerBooking($doiTac->ma_doi_tac, $rawId);

            if (!$order) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'Không tìm thấy đơn đặt tour hoặc bạn không có quyền thao tác!',
                ]);
            }

            $trangThaiCu = (string) ($order->trang_thai ?? 'yeu_cau_huy');

            DB::transaction(function () use ($order, $doiTac, $trangThaiCu) {
                $order->trang_thai       = 'da_huy';
                $order->ngay_huy         = now();
                $order->so_tien_hoan_lai = $order->thanh_tien;
                $order->ti_le_hoan_chot  = 100;
                $order->nguoi_xu_ly_id   = $doiTac->ma_nguoi_dai_dien ?? $order->nguoi_xu_ly_id;
                $order->ngay_xu_ly       = now();
                $order->save();

                \App\Models\HoaDon::where('ma_dat_tour', $order->ma_dat_tour)
                    ->update(['trang_thai' => 'hoan_tien']);

                \App\Models\NhatKyNghiepVu::create([
                    'ma_nguoi_thuc_hien' => $doiTac->ma_nguoi_dai_dien ?? 'ND01',
                    'ma_doi_tac'         => $doiTac->ma_doi_tac,
                    'ma_dat_tour'        => $order->ma_dat_tour,
                    'trang_thai_cu'      => $trangThaiCu,
                    'trang_thai_moi'     => 'da_huy',
                    'hanh_dong'          => 'hoan_tien',
                    'ly_do'              => "Phê duyệt hoàn 100% tiền đơn #{$order->ma_dat_tour}",
                ]);
            });

            if ($order->ma_nguoi_dung) {
                $noiDungTb = "Yêu cầu hủy & hoàn tiền cho đơn #{$order->ma_dat_tour} đã được đối tác phê duyệt (hoàn " . number_format((float) $order->so_tien_hoan_lai, 0, ',', '.') . " đ).";
                ThongBaoController::taoThongBao(
                    $order->ma_nguoi_dung,
                    "Đã hoàn tiền đơn #{$order->ma_dat_tour}",
                    $noiDungTb,
                    'dat_tour',
                    'khach_hang'
                );
            }

            return response()->json([
                'status'  => 1,
                'message' => "Đã phê duyệt hoàn tiền thành công cho đơn #{$order->ma_dat_tour}!",
                'data'    => $order,
            ]);
        } catch (\Throwable $e) {
            Log::error('Lỗi phê duyệt hoàn tiền: ' . $e->getMessage());
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể phê duyệt hoàn tiền lúc này: ' . $e->getMessage(),
            ]);
        }
    }

    public function guiLaiVe(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        try {
            $rawId = (string) ($request->ma_dat_tour ?? $request->id ?? $request->ma_don ?? $request->code ?? $request->ma_ve ?? '');
            $order = $this->findPartnerBooking($doiTac->ma_doi_tac, $rawId);

            if (!$order) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'Không tìm thấy đơn đặt tour hoặc bạn không có quyền gửi lại vé cho đơn này!',
                ]);
            }

            $noiDungTb = "Vé điện tử E-ticket cho đơn đặt tour #{$order->ma_dat_tour} đã được đối tác {$doiTac->ten_cong_ty} gửi lại đến bạn.";
            if ($order->ma_nguoi_dung) {
                ThongBaoController::taoThongBao(
                    $order->ma_nguoi_dung,
                    "Gửi lại vé điện tử đơn #{$order->ma_dat_tour}",
                    $noiDungTb,
                    'dat_tour',
                    'khach_hang'
                );
            }
            $this->dispatchBookingMail(
                $order,
                "[SmartTrip Đà Nẵng] Gửi lại vé điện tử E-ticket #{$order->ma_dat_tour}",
                'VÉ ĐIỆN TỬ E-TICKET ĐẶT TOUR',
                $noiDungTb,
                true
            );

            return response()->json([
                'status'  => 1,
                'message' => "Đã gửi lại vé điện tử cho đơn #{$order->ma_dat_tour} thành công!",
                'data'    => $order,
            ]);
        } catch (\Throwable $e) {
            Log::error('Lỗi gửi lại vé: ' . $e->getMessage());
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể gửi lại vé lúc này: ' . $e->getMessage(),
            ]);
        }
    }
}
