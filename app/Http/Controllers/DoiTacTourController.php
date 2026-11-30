<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiTourRequest;
use App\Http\Requests\UpdateTourRequest;
use App\Models\ChinhSachHuyTour;
use App\Models\DanhGia;
use App\Models\DatTour;
use App\Models\LichKhoiHanh;
use App\Models\TourDuLich;
use App\Models\TuyenDiemTour;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoiTacTourController extends Controller
{
    use HasActiveDoiTac;

    public function getTourData(Request $request): JsonResponse
    {
        \App\Services\BookingStatusSyncService::syncByToday();

        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $maDoiTac = $doiTac->ma_doi_tac;

        $tours = TourDuLich::leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->select(
                'tour_du_lichs.ma_tour',
                'tour_du_lichs.ma_tour as id',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.hinh_anh',
                'tour_du_lichs.mo_ta',
                'tour_du_lichs.so_ngay',
                'tour_du_lichs.gia_nguoi_lon',
                'tour_du_lichs.gia_tre_em',
                'tour_du_lichs.gia_em_be',
                'tour_du_lichs.diem_tap_trung',
                'tour_du_lichs.vi_tri_cu_the',
                'tour_du_lichs.noi_dung_bao_gom',
                'tour_du_lichs.noi_dung_khong_bao_gom',
                'tour_du_lichs.trang_thai_duyet',
                'tour_du_lichs.trang_thai',
                'tour_du_lichs.ly_do_tu_choi',
                'tour_du_lichs.created_at',
                'ho_so_doi_tacs.ten_cong_ty'
            )
            ->where('tour_du_lichs.ma_doi_tac', $maDoiTac)
            ->orderBy('tour_du_lichs.ma_tour', 'desc')
            ->get();

        $today = Carbon::today()->toDateString();
        \App\Services\BookingStatusSyncService::syncByToday(true);

        // Gắn số lượng lịch khởi hành và điểm dừng cho mỗi tour
        $tours->transform(function ($tour) use ($today) {
            $danhSachLich = LichKhoiHanh::where('ma_tour', $tour->ma_tour)
                ->orderBy('ngay_khoi_hanh', 'asc')
                ->orderBy('gio_khoi_hanh', 'asc')
                ->get();

            $tour->danh_sach_lich_khoi_hanh = $danhSachLich->map(function ($lkh) use ($today) {
                $daQua = $lkh->ngay_khoi_hanh < $today;
                return [
                    'ma_lich_khoi_hanh'     => $lkh->ma_lich_khoi_hanh,
                    'ngay_khoi_hanh'        => $lkh->ngay_khoi_hanh,
                    'gio_khoi_hanh'         => $lkh->gio_khoi_hanh,
                    'ngay_ket_thuc_du_kien' => $lkh->ngay_ket_thuc_du_kien,
                    'tong_so_cho'           => $lkh->tong_so_cho ?: 30,
                    'so_cho_con_lai'        => $lkh->so_cho_con_lai !== null ? $lkh->so_cho_con_lai : 0,
                    'trang_thai'            => ($daQua && $lkh->trang_thai !== 'da_huy') ? 'da_hoan_thanh' : $lkh->trang_thai,
                    'ten_huong_dan_vien'    => $lkh->ten_huong_dan_vien,
                ];
            });

            $tour->so_lich_tong = $danhSachLich->count();
            // Số lịch khởi hành đang mở: ngày khởi hành >= today và trạng thái là 'mo_ban'
            $tour->so_lich_khoi_hanh = $danhSachLich->filter(function ($lkh) use ($today) {
                return $lkh->ngay_khoi_hanh >= $today && $lkh->trang_thai === 'mo_ban';
            })->count();

            $tour->so_diem_dung = TuyenDiemTour::where('ma_tour', $tour->ma_tour)->count();
            $tour->stops = TuyenDiemTour::join('dia_diems', 'tuyen_diem_tours.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
                ->where('tuyen_diem_tours.ma_tour', $tour->ma_tour)
                ->select(
                    'tuyen_diem_tours.id',
                    'tuyen_diem_tours.ma_tour',
                    'tuyen_diem_tours.ma_dia_diem',
                    'tuyen_diem_tours.thu_tu',
                    'dia_diems.ten_dia_diem',
                    'dia_diems.dia_chi',
                    'dia_diems.vi_do',
                    'dia_diems.kinh_do',
                    'dia_diems.hinh_anh'
                )
                ->orderBy('tuyen_diem_tours.thu_tu', 'asc')
                ->get();
            $tour->so_don_dat = DatTour::join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
                ->where('lich_khoi_hanhs.ma_tour', $tour->ma_tour)
                ->count();

            $bookingStats = DatTour::join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
                ->where('lich_khoi_hanhs.ma_tour', $tour->ma_tour)
                ->where('dat_tours.trang_thai', '!=', 'da_huy')
                ->select(
                    DB::raw('COALESCE(SUM(dat_tours.so_nguoi), 0) as tong_khach'),
                    DB::raw('COALESCE(SUM(dat_tours.thanh_tien), 0) as tong_doanh_thu')
                )
                ->first();
            $tour->tong_khach = (int)($bookingStats->tong_khach ?? 0);
            $tour->doanh_thu_thuc = (float)($bookingStats->tong_doanh_thu ?? 0);

            $reviewStats = DanhGia::where('ma_tour', $tour->ma_tour)
                ->select(
                    DB::raw('COUNT(*) as so_luot'),
                    DB::raw('ROUND(AVG(so_sao), 2) as diem_tb')
                )
                ->first();
            $tour->so_luot_danh_gia = (int)($reviewStats->so_luot ?? 0);
            $tour->danh_gia = $tour->so_luot_danh_gia > 0 ? (float)($reviewStats->diem_tb ?? 0) : 0;

            $tour->chinh_sach_huy = ChinhSachHuyTour::where('ma_tour', $tour->ma_tour)
                ->orderBy('so_gio_truoc_khoi_hanh', 'desc')
                ->get();

            $poiIds = $tour->stops->pluck('ma_dia_diem')->filter()->unique()->values()->toArray();
            $tour->cac_the = !empty($poiIds)
                ? DB::table('dia_diem_thes')
                    ->join('the_so_thichs', 'dia_diem_thes.ma_the', '=', 'the_so_thichs.ma_the')
                    ->whereIn('dia_diem_thes.ma_dia_diem', $poiIds)
                    ->distinct()
                    ->pluck('the_so_thichs.ten_the')
                    ->take(4)
                    ->values()
                    ->toArray()
                : [];
            return $tour;
        });

        return response()->json([
            'status' => 1,
            'data'   => $tours,
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        return $this->getTourData($request);
    }

    public function storeTour(ThemMoiTourRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $maDoiTac = $doiTac->ma_doi_tac;

        $tour = TourDuLich::create([
            'ma_doi_tac'             => $maDoiTac,
            'ten_tour'               => $request->ten_tour,
            'hinh_anh'               => $request->hinh_anh ?: 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?auto=format&fit=crop&w=800&q=80',
            'mo_ta'                  => $request->mo_ta ?: 'Tour du lịch khám phá miền di sản Đà Nẵng chuyên nghiệp.',
            'so_ngay'                => $request->so_ngay ?: 1,
            'gia_nguoi_lon'          => $request->gia_nguoi_lon ?: 850000,
            'gia_tre_em'             => $request->gia_tre_em ?: 450000,
            'gia_em_be'              => $request->gia_em_be ?: 0,
            'diem_tap_trung'         => $request->diem_tap_trung ?: 'Công viên Biển Đông, Đà Nẵng',
            'vi_tri_cu_the'          => $request->vi_tri_cu_the ?: 'Võ Nguyên Giáp, Sơn Trà, Đà Nẵng',
            'noi_dung_bao_gom'       => $request->noi_dung_bao_gom ?: 'Xe du lịch đời mới, HDV suốt tuyến, vé tham quan, nước suối.',
            'noi_dung_khong_bao_gom' => $request->noi_dung_khong_bao_gom ?: 'Chi phí cá nhân ngoài chương trình, tiền tip.',
            'trang_thai_duyet'       => 'cho_duyet',
            'trang_thai'             => 0,
        ]);

        // Đồng bộ danh sách điểm dừng lộ trình tour nếu có
        if ($request->has('stops') && is_array($request->stops)) {
            $order = 1;
            $seenDiaDiem = [];
            foreach ($request->stops as $stop) {
                $maDiaDiem = is_array($stop) ? ($stop['ma_dia_diem'] ?? null) : $stop;
                if (!$maDiaDiem && is_array($stop)) {
                    $tenDiem = trim($stop['ten_diem'] ?? $stop['ten_dia_diem'] ?? '');
                    if (!empty($tenDiem)) {
                        $maDiaDiem = \App\Models\DiaDiem::where('ten_dia_diem', $tenDiem)
                            ->orWhere('ten_dia_diem', 'like', "%{$tenDiem}%")
                            ->value('ma_dia_diem');
                    }
                }
                if ($maDiaDiem && !in_array($maDiaDiem, $seenDiaDiem)) {
                    $seenDiaDiem[] = $maDiaDiem;
                    TuyenDiemTour::create([
                        'ma_tour'     => $tour->ma_tour,
                        'ma_dia_diem' => $maDiaDiem,
                        'thu_tu'      => $order++,
                    ]);
                }
            }
        }

        // Gửi thông báo đến Ban Quản Trị Admin
        ThongBaoController::taoThongBaoChoAdmin(
            'Đề xuất duyệt tour mới từ Đối tác',
            "Đối tác '{$doiTac->ten_cong_ty}' vừa gửi đề xuất duyệt tour mới: '{$tour->ten_tour}'.",
            'kiem_duyet'
        );

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo tour du lịch mới thành công! Hồ sơ đã gửi đến ban quản trị để phê duyệt.',
            'data'    => $tour,
        ]);
    }

    public function store(ThemMoiTourRequest $request): JsonResponse
    {
        return $this->storeTour($request);
    }

    public function updateTour(UpdateTourRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::where('ma_tour', $id)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->first();

        if (!$tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tour du lịch hoặc bạn không có quyền thao tác trên tour này!',
            ]);
        }

        $tour->update([
            'ten_tour'               => $request->ten_tour ?? $tour->ten_tour,
            'hinh_anh'               => $request->hinh_anh ?? $tour->hinh_anh,
            'mo_ta'                  => $request->mo_ta ?? $tour->mo_ta,
            'so_ngay'                => $request->so_ngay ?? $tour->so_ngay,
            'gia_nguoi_lon'          => $request->gia_nguoi_lon ?? $tour->gia_nguoi_lon,
            'gia_tre_em'             => $request->gia_tre_em ?? $tour->gia_tre_em,
            'gia_em_be'              => $request->gia_em_be ?? $tour->gia_em_be,
            'diem_tap_trung'         => $request->diem_tap_trung ?? $tour->diem_tap_trung,
            'vi_tri_cu_the'          => $request->vi_tri_cu_the ?? $tour->vi_tri_cu_the,
            'noi_dung_bao_gom'       => $request->noi_dung_bao_gom ?? $tour->noi_dung_bao_gom,
            'noi_dung_khong_bao_gom' => $request->noi_dung_khong_bao_gom ?? $tour->noi_dung_khong_bao_gom,
            // Mọi cập nhật từ đối tác đều phải chuyển về chờ Admin kiểm duyệt lại và tạm ngưng mở bán
            'trang_thai_duyet'       => 'cho_duyet',
            'trang_thai'             => 0,
            'ly_do_tu_choi'          => null,
        ]);

        // Đồng bộ danh sách điểm dừng lộ trình tour nếu có
        if ($request->has('stops') && is_array($request->stops)) {
            TuyenDiemTour::where('ma_tour', $tour->ma_tour)->delete();
            $order = 1;
            $seenDiaDiem = [];
            foreach ($request->stops as $stop) {
                $maDiaDiem = is_array($stop) ? ($stop['ma_dia_diem'] ?? null) : $stop;
                if (!$maDiaDiem && is_array($stop)) {
                    $tenDiem = trim($stop['ten_diem'] ?? $stop['ten_dia_diem'] ?? '');
                    if (!empty($tenDiem)) {
                        $maDiaDiem = \App\Models\DiaDiem::where('ten_dia_diem', $tenDiem)
                            ->orWhere('ten_dia_diem', 'like', "%{$tenDiem}%")
                            ->value('ma_dia_diem');
                    }
                }
                if ($maDiaDiem && !in_array($maDiaDiem, $seenDiaDiem)) {
                    $seenDiaDiem[] = $maDiaDiem;
                    TuyenDiemTour::create([
                        'ma_tour'     => $tour->ma_tour,
                        'ma_dia_diem' => $maDiaDiem,
                        'thu_tu'      => $order++,
                    ]);
                }
            }
        }

        ThongBaoController::taoThongBaoChoAdmin(
            'Yêu cầu kiểm duyệt lại tour từ Đối tác',
            "Đối tác '{$doiTac->ten_cong_ty}' vừa cập nhật/bổ sung thông tin tour '{$tour->ten_tour}' và gửi lại để Ban Quản Trị kiểm duyệt.",
            'kiem_duyet'
        );

        return response()->json([
            'status'  => 1,
            'message' => 'Đã cập nhật thông tin tour và gửi lại Ban Quản Trị kiểm duyệt!',
            'data'    => $tour,
        ]);
    }

    public function update(UpdateTourRequest $request): JsonResponse
    {
        return $this->updateTour($request);
    }

    public function destroyTour(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::where('ma_tour', $id)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->first();

        if ($tour) {
            $tour->delete();
            return response()->json([
                'status'  => 1,
                'message' => 'Xoá tour du lịch thành công!',
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy tour hoặc bạn không có quyền thao tác trên tour này!',
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        return $this->destroyTour($request);
    }

    public function changeStatusTour(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::where('ma_tour', $id)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->first();

        if ($tour) {
            if ($tour->trang_thai_duyet !== 'da_duyet') {
                return response()->json([
                    'status'  => 0,
                    'message' => 'Tour chưa được Ban Quản Trị phê duyệt nên chưa thể bật/tắt trạng thái mở bán!',
                ]);
            }

            $tour->trang_thai = $tour->trang_thai == 1 ? 0 : 1;
            $tour->save();

            return response()->json([
                'status'  => 1,
                'message' => 'Đổi trạng thái tour thành công!',
                'data'    => $tour,
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy tour hoặc bạn không có quyền thao tác trên tour này!',
        ]);
    }

    public function changeStatus(Request $request): JsonResponse
    {
        return $this->changeStatusTour($request);
    }
}
