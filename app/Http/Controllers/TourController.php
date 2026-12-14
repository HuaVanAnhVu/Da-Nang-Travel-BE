<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiTourRequest;
use App\Http\Requests\UpdateTourRequest;
use App\Models\TourDuLich;
use App\Models\HoSoDoiTac;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TourController extends Controller
{
    /**
     * Lấy toàn bộ danh sách Tour du lịch
     */
    public function getData(Request $request)
    {
        $this->dongBoTrangThaiDatTour();

        $query = TourDuLich::leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->leftJoin('nguoi_dungs', 'ho_so_doi_tacs.ma_nguoi_dai_dien', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->select(
                'tour_du_lichs.ma_tour',
                'tour_du_lichs.ma_tour as id',
                'tour_du_lichs.ma_doi_tac',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.hinh_anh',
                'tour_du_lichs.hinh_anh as hinh_anh_dai_dien',
                'tour_du_lichs.mo_ta',
                'tour_du_lichs.so_ngay',
                'tour_du_lichs.gia_nguoi_lon',
                'tour_du_lichs.gia_nguoi_lon as gia_tour',
                'tour_du_lichs.gia_nguoi_lon as gia_khoi_diem',
                'tour_du_lichs.gia_nguoi_lon as gia_khoi_hanh',
                'tour_du_lichs.gia_tre_em',
                'tour_du_lichs.gia_em_be',
                'tour_du_lichs.diem_tap_trung',
                'tour_du_lichs.vi_tri_cu_the',
                'tour_du_lichs.noi_dung_bao_gom',
                'tour_du_lichs.noi_dung_khong_bao_gom',
                'tour_du_lichs.trang_thai_duyet',
                'tour_du_lichs.trang_thai',
                'tour_du_lichs.trang_thai as trang_thai_hien_thi',
                'tour_du_lichs.ly_do_tu_choi',
                'tour_du_lichs.created_at',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac',
                'ho_so_doi_tacs.ma_so_thue as mst_doi_tac',
                'ho_so_doi_tacs.email_lien_he as email_doi_tac',
                'ho_so_doi_tacs.so_dien_thoai as so_dien_thoai_doi_tac',
                'ho_so_doi_tacs.dia_chi as dia_chi_doi_tac',
                'nguoi_dungs.ho_va_ten as nguoi_dai_dien_doi_tac',
                'ho_so_doi_tacs.giay_phep_kinh_doanh_url as giay_phep_doi_tac'
            )
            ->orderBy('tour_du_lichs.created_at', 'desc');

        if ($request->has('trang_thai_duyet') && !empty($request->trang_thai_duyet)) {
            $query->where('tour_du_lichs.trang_thai_duyet', $request->trang_thai_duyet);
        }

        $data = $query->get();

        $tourIds = $data->pluck('ma_tour')->all();

        // Lấy dữ liệu tuyến điểm kết hợp OpenStreetMap (OSM) từ dia_diems
        $tuyenDiems = DB::table('tuyen_diem_tours')
            ->join('dia_diems', 'tuyen_diem_tours.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
            ->whereIn('tuyen_diem_tours.ma_tour', $tourIds)
            ->select(
                'tuyen_diem_tours.ma_tour',
                'tuyen_diem_tours.thu_tu',
                'dia_diems.ma_dia_diem',
                'dia_diems.ten_dia_diem',
                'dia_diems.dia_chi',
                'dia_diems.osm_id',
                'dia_diems.vi_do',
                'dia_diems.kinh_do',
                'dia_diems.thoi_luong_tham_quan',
                'dia_diems.gio_mo_cua',
                'dia_diems.gio_dong_cua',
                'dia_diems.gia_tham_khao'
            )
            ->orderBy('tuyen_diem_tours.thu_tu', 'asc')
            ->get()
            ->groupBy('ma_tour');

        // Lấy lịch khởi hành thực tế
        $lichKhoiHanhs = DB::table('lich_khoi_hanhs')
            ->whereIn('ma_tour', $tourIds)
            ->select('ma_tour', 'ma_lich_khoi_hanh', 'ngay_khoi_hanh', 'ngay_ket_thuc_du_kien', 'gio_khoi_hanh', 'tong_so_cho', 'so_cho_con_lai', 'trang_thai')
            ->orderBy('ngay_khoi_hanh', 'asc')
            ->get()
            ->groupBy('ma_tour');

        // Lấy chính sách hủy tour thực tế
        $chinhSachHuys = DB::table('chinh_sach_huy_tours')
            ->whereIn('ma_tour', $tourIds)
            ->select('ma_tour', 'ma_chinh_sach', 'so_gio_truoc_khoi_hanh', 'ti_le_hoan_tien')
            ->orderBy('so_gio_truoc_khoi_hanh', 'desc')
            ->get()
            ->groupBy('ma_tour');

        foreach ($data as $tour) {
            $tour->tuyen_diem = $tuyenDiems->get($tour->ma_tour, []);
            $tour->lich_khoi_hanh = $lichKhoiHanhs->get($tour->ma_tour, []);
            $tour->chinh_sach_huy = $chinhSachHuys->get($tour->ma_tour, []);
        }

        $doiTacList = HoSoDoiTac::select('ma_doi_tac', 'ten_cong_ty as ten_doi_tac')
            ->orderBy('ten_cong_ty', 'asc')
            ->get();

        $stats = [
            'tong_so'     => TourDuLich::count(),
            'da_duyet'    => TourDuLich::whereIn('trang_thai_duyet', ['da_duyet', 'DaDuyet', 'approved'])->count(),
            'cho_duyet'   => TourDuLich::whereIn('trang_thai_duyet', ['cho_duyet', 'ChoDuyet', 'pending'])->count(),
            'can_bo_sung' => TourDuLich::whereIn('trang_thai_duyet', ['can_bo_sung', 'CanBoSung', 'supplement'])->count(),
            'tu_choi'     => TourDuLich::whereIn('trang_thai_duyet', ['tu_choi', 'TuChoi', 'rejected'])->count(),
        ];

        return response()->json([
            'status'   => 1,
            'data'     => $data,
            'doi_tac'  => $doiTacList,
            'stats'    => $stats,
        ]);
    }

    /**
     * Thêm mới tour du lịch
     */
    public function store(ThemMoiTourRequest $request)
    {
        $ten_tour = $request->ten_tour ?? $request->name;
        if (!$ten_tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tên tour không được để trống!',
            ]);
        }

        $gia = $request->gia_nguoi_lon ?? $request->gia_tour ?? $request->gia_khoi_hanh ?? 0;

        $tour = TourDuLich::create([
            'ma_doi_tac'          => $request->ma_doi_tac ?? 'DT01',
            'ten_tour'            => $ten_tour,
            'mo_ta'               => $request->mo_ta ?? 'Tour khám phá Đà Nẵng chất lượng cao',
            'hinh_anh'            => $request->hinh_anh ?? $request->hinh_anh_dai_dien ?? 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b',
            'so_ngay'             => $request->so_ngay ?? 1,
            'gia_nguoi_lon'       => $gia,
            'gia_tre_em'          => $request->gia_tre_em ?? ($gia * 0.7),
            'gia_em_be'           => $request->gia_em_be ?? 0,
            'diem_tap_trung'      => $request->diem_tap_trung ?? 'Trung tâm TP Đà Nẵng',
            'vi_tri_cu_the'       => $request->vi_tri_cu_the ?? 'Đà Nẵng',
            'noi_dung_bao_gom'    => $request->noi_dung_bao_gom ?? 'Xe du lịch đời mới, HDV chuyên nghiệp, vé tham quan, bảo hiểm',
            'noi_dung_khong_bao_gom' => $request->noi_dung_khong_bao_gom ?? 'Chi phí cá nhân, tiền tip cho HDV',
            'trang_thai_duyet'    => $request->trang_thai_duyet ?? 'da_duyet',
            'trang_thai'          => $request->trang_thai ?? $request->trang_thai_hien_thi ?? 1,
            'ly_do_tu_choi'       => $request->ly_do_tu_choi,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Thêm mới tour du lịch thành công!',
            'data'    => $tour,
        ]);
    }

    public function create(ThemMoiTourRequest $request)
    {
        return $this->store($request);
    }

    /**
     * Cập nhật thông tin tour du lịch
     */
    public function update(UpdateTourRequest $request)
    {
        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::where('ma_tour', $id)->first();
        if (!$tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tour du lịch!',
            ]);
        }

        $dataUpdate = [
            'ten_tour'      => $request->ten_tour ?? $tour->ten_tour,
            'mo_ta'         => $request->mo_ta ?? $tour->mo_ta,
            'so_ngay'       => $request->so_ngay ?? $tour->so_ngay,
            'gia_nguoi_lon' => $request->gia_nguoi_lon ?? $request->gia_tour ?? $tour->gia_nguoi_lon,
            'gia_tre_em'    => $request->gia_tre_em ?? $tour->gia_tre_em,
            'gia_em_be'     => $request->gia_em_be ?? $tour->gia_em_be,
            'diem_tap_trung'=> $request->diem_tap_trung ?? $tour->diem_tap_trung,
            'vi_tri_cu_the' => $request->vi_tri_cu_the ?? $tour->vi_tri_cu_the,
        ];

        if ($request->filled('hinh_anh') || $request->filled('hinh_anh_dai_dien')) {
            $dataUpdate['hinh_anh'] = $request->hinh_anh ?? $request->hinh_anh_dai_dien;
        }

        if ($request->has('ma_doi_tac')) {
            $dataUpdate['ma_doi_tac'] = $request->ma_doi_tac;
        }

        if ($request->has('trang_thai') || $request->has('trang_thai_hien_thi')) {
            $dataUpdate['trang_thai'] = $request->trang_thai ?? $request->trang_thai_hien_thi;
        }

        if ($request->has('trang_thai_duyet')) {
            $dataUpdate['trang_thai_duyet'] = $request->trang_thai_duyet;
        }

        if ($request->has('ly_do_tu_choi')) {
            $dataUpdate['ly_do_tu_choi'] = $request->ly_do_tu_choi;
        }

        $tour->update($dataUpdate);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật tour du lịch thành công!',
            'data'    => $tour,
        ]);
    }

    /**
     * Xóa mềm tour du lịch
     */
    public function destroy(Request $request)
    {
        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::where('ma_tour', $id)->first();

        if ($tour) {
            $tour->delete();

            return response()->json([
                'status'  => 1,
                'message' => 'Đã xóa tour du lịch thành công!',
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy tour cần xóa!',
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }

    /**
     * Bật/tắt trạng thái hiển thị mở bán của tour
     */
    public function changeStatus(Request $request)
    {
        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::where('ma_tour', $id)->first();

        if ($tour) {
            $tour->trang_thai = $tour->trang_thai == 1 ? 0 : 1;
            $tour->save();

            return response()->json([
                'status'  => 1,
                'message' => 'Đổi trạng thái hiển thị tour thành công!',
                'data'    => $tour,
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy tour!',
        ]);
    }

    public function doiTrangThai(Request $request)
    {
        return $this->changeStatus($request);
    }

    /**
     * Xét duyệt tour du lịch (da_duyet, cho_duyet, can_bo_sung, tu_choi)
     */
    public function duyetTour(Request $request)
    {
        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::where('ma_tour', $id)->first();

        if ($tour) {
            $trang_thai = strtolower($request->trang_thai_duyet ?? 'da_duyet');
            if (in_array($trang_thai, ['approved', 'da_duyet', 'daduyet'])) {
                $trang_thai = 'da_duyet';
            } elseif (in_array($trang_thai, ['supplement', 'can_bo_sung', 'canbosung'])) {
                $trang_thai = 'can_bo_sung';
            } elseif (in_array($trang_thai, ['rejected', 'tu_choi', 'tuchoi'])) {
                $trang_thai = 'tu_choi';
            } elseif (in_array($trang_thai, ['pending', 'cho_duyet', 'choduyet'])) {
                $trang_thai = 'cho_duyet';
            }

            $tour->trang_thai_duyet = $trang_thai;
            if ($trang_thai === 'tu_choi') {
                $tour->ly_do_tu_choi = $request->ly_do_tu_choi ?? 'Lịch trình hoặc thông tin giá tour chưa đạt yêu cầu.';
                $tour->trang_thai = 0;
            } elseif ($trang_thai === 'can_bo_sung') {
                $tour->ly_do_tu_choi = $request->ly_do_tu_choi ?? 'Cần bổ sung thêm thông tin chi tiết lộ trình hoặc chính sách tour.';
                $tour->trang_thai = 0;
            } elseif ($trang_thai === 'da_duyet') {
                $tour->ly_do_tu_choi = null;
                $tour->trang_thai = 1;
            } else {
                $tour->trang_thai = 0;
            }

            $adminUser = Auth::guard('sanctum')->user();
            if ($adminUser) {
                $tour->nguoi_duyet_id = $adminUser->ma_nguoi_dung ?? $adminUser->ma_admin ?? null;
            }
            $tour->save();

            // Gửi thông báo đến Đối tác sở hữu tour
            $doiTac = \App\Models\HoSoDoiTac::find($tour->ma_doi_tac);
            if ($doiTac && $doiTac->ma_nguoi_dai_dien) {
                $statusMsg = match ($trang_thai) {
                    'da_duyet' => 'đã được Ban Quản Trị phê duyệt và chính thức mở bán!',
                    'tu_choi' => 'bị từ chối kiểm duyệt. Lý do: ' . ($tour->ly_do_tu_choi ?? 'Không đạt yêu cầu'),
                    'can_bo_sung' => 'cần bổ sung thêm thông tin. Lý do: ' . ($tour->ly_do_tu_choi ?? 'Cần hoàn thiện hồ sơ'),
                    default => 'vừa được cập nhật trạng thái kiểm duyệt.',
                };
                ThongBaoController::taoThongBao(
                    $doiTac->ma_nguoi_dai_dien,
                    "Kết quả kiểm duyệt tour: {$tour->ten_tour}",
                    "Tour '{$tour->ten_tour}' {$statusMsg}",
                    'kiem_duyet',
                    'doi_tac'
                );
            }

            $actionText = match ($trang_thai) {
                'da_duyet' => 'Phê duyệt',
                'tu_choi' => 'Từ chối / Thu hồi',
                'can_bo_sung' => 'Yêu cầu bổ sung',
                default => 'Cập nhật',
            };

            return response()->json([
                'status'  => 1,
                'message' => "{$actionText} tour {$tour->ten_tour} thành công!",
                'data'    => $tour,
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy tour cần kiểm duyệt!',
        ]);
    }

    /**
     * Lấy danh mục tour du lịch công khai cho khách hàng
     */
    public function getDataCongKhai(Request $request)
    {
        $this->dongBoTrangThaiDatTour();

        $query = TourDuLich::leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->where('tour_du_lichs.trang_thai_duyet', 'da_duyet')
            ->where('tour_du_lichs.trang_thai', 1);

        if ($request->has('key_search') && trim($request->key_search) !== '') {
            $kw = trim($request->key_search);
            $query->where(function ($q) use ($kw) {
                $q->where('tour_du_lichs.ten_tour', 'like', "%{$kw}%")
                  ->orWhere('tour_du_lichs.mo_ta', 'like', "%{$kw}%")
                  ->orWhere('ho_so_doi_tacs.ten_cong_ty', 'like', "%{$kw}%");
            });
        }

        if ($request->has('duration') && $request->duration !== 'all') {
            $dur = $request->duration;
            if ($dur === '1d') {
                $query->where('tour_du_lichs.so_ngay', 1);
            } elseif ($dur === '2d1n') {
                $query->where('tour_du_lichs.so_ngay', 2);
            } elseif ($dur === '3d2n') {
                $query->where('tour_du_lichs.so_ngay', 3);
            } elseif ($dur === '4d3n') {
                $query->where('tour_du_lichs.so_ngay', '>=', 4);
            }
        }

        if ($request->has('price') && $request->price !== 'all') {
            $pr = $request->price;
            if ($pr === 'under_1') {
                $query->where('tour_du_lichs.gia_nguoi_lon', '<', 1000000);
            } elseif ($pr === '1_2') {
                $query->whereBetween('tour_du_lichs.gia_nguoi_lon', [1000000, 2000000]);
            } elseif ($pr === 'over_2') {
                $query->where('tour_du_lichs.gia_nguoi_lon', '>', 2000000);
            }
        }

        $tours = $query->select(
            'tour_du_lichs.*',
            'ho_so_doi_tacs.ten_cong_ty',
            'ho_so_doi_tacs.so_dien_thoai as so_dien_thoai_doanh_nghiep'
        )->get();

        $tourIds = $tours->pluck('ma_tour')->toArray();

        $seatsMap = [];
        $stopsMap = [];
        $reviewsMap = [];
        $cancelMap = [];
        $upcomingDeparturesCount = 0;

        if (!empty($tourIds)) {
            $upcomingDeparturesCount = \App\Models\LichKhoiHanh::whereIn('ma_tour', $tourIds)
                ->whereIn('trang_thai', ['mo_ban', 'sap_khoi_hanh', 1, '1'])
                ->where('so_cho_con_lai', '>', 0)
                ->count();

            $seatRows = \App\Models\LichKhoiHanh::whereIn('ma_tour', $tourIds)
                ->whereIn('trang_thai', ['mo_ban', 'sap_khoi_hanh', 1, '1'])
                ->where('so_cho_con_lai', '>', 0)
                ->orderBy('ngay_khoi_hanh', 'asc')
                ->select('ma_tour', 'ngay_khoi_hanh', 'gio_khoi_hanh', 'so_cho_con_lai')
                ->get()
                ->groupBy('ma_tour');

            foreach ($seatRows as $mTourId => $rows) {
                $firstRow = $rows->first();
                $seatsMap[$mTourId] = [
                    'seats'           => (int)$rows->sum('so_cho_con_lai'),
                    'max_seats'       => (int)$rows->max('so_cho_con_lai'),
                    'next_date'       => $firstRow && $firstRow->ngay_khoi_hanh ? date('d/m/Y', strtotime($firstRow->ngay_khoi_hanh)) : null,
                    'next_time'       => $firstRow && $firstRow->gio_khoi_hanh ? substr($firstRow->gio_khoi_hanh, 0, 5) : '07:30',
                    'departure_dates' => $rows->pluck('ngay_khoi_hanh')->filter()->map(fn($d) => date('Y-m-d', strtotime($d)))->unique()->values()->toArray(),
                ];
            }

            $stopRows = \App\Models\TuyenDiemTour::join('dia_diems', 'tuyen_diem_tours.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
                ->whereIn('tuyen_diem_tours.ma_tour', $tourIds)
                ->orderBy('tuyen_diem_tours.thu_tu', 'asc')
                ->select('tuyen_diem_tours.ma_tour', 'dia_diems.ten_dia_diem', 'dia_diems.vi_do', 'dia_diems.kinh_do')
                ->get();
            foreach ($stopRows as $st) {
                $stopsMap[$st->ma_tour]['names'][] = $st->ten_dia_diem;
                if ($st->vi_do && $st->kinh_do) {
                    $stopsMap[$st->ma_tour]['coords'][] = [
                        'ten_dia_diem' => $st->ten_dia_diem,
                        'vi_do'        => (float)$st->vi_do,
                        'kinh_do'      => (float)$st->kinh_do,
                    ];
                }
            }

            $revRows = \App\Models\DanhGia::whereIn('ma_tour', $tourIds)
                ->where('trang_thai', 'hien_thi')
                ->selectRaw('ma_tour, AVG(so_sao) as avg_star, COUNT(*) as total_rev')
                ->groupBy('ma_tour')
                ->get();
            foreach ($revRows as $rv) {
                $reviewsMap[$rv->ma_tour] = [
                    'avg'   => round((float)$rv->avg_star, 1),
                    'count' => (int)$rv->total_rev,
                ];
            }

            $cancelRows = \App\Models\ChinhSachHuyTour::whereIn('ma_tour', $tourIds)
                ->orderBy('so_gio_truoc_khoi_hanh', 'desc')
                ->get();
            foreach ($cancelRows as $cr) {
                $pct = rtrim(rtrim((string)$cr->ti_le_hoan_tien, '0'), '.');
                $cancelMap[$cr->ma_tour][] = "Trước {$cr->so_gio_truoc_khoi_hanh}h: Hoàn {$pct}%";
            }
        }

        $formatted = $tours->map(function ($tour) use ($seatsMap, $stopsMap, $reviewsMap, $cancelMap) {
            $soNgay = (int)($tour->so_ngay ?? 1);
            $durationStr = match ($soNgay) {
                1       => '1 Ngày',
                2       => '2N1Đ',
                3       => '3N2Đ',
                4       => '4N3Đ',
                default => ($soNgay . ' Ngày'),
            };
            $thoiLuongLoai = $soNgay === 1 ? '1d' : ($soNgay === 2 ? '2d1n' : ($soNgay === 3 ? '3d2n' : '4d3n'));
            $seatInfo = $seatsMap[$tour->ma_tour] ?? ['seats' => 0, 'max_seats' => 0, 'next_date' => null, 'next_time' => '07:30', 'departure_dates' => []];
            $revInfo = $reviewsMap[$tour->ma_tour] ?? ['avg' => 4.8, 'count' => 0];
            $stopData = $stopsMap[$tour->ma_tour] ?? [];
            $stops = $stopData['names'] ?? ['Đà Nẵng Center', 'Bán đảo Sơn Trà'];
            $stopsCoords = $stopData['coords'] ?? [];
            $included = $tour->noi_dung_bao_gom
                ? array_values(array_filter(array_map('trim', explode("\n", $tour->noi_dung_bao_gom))))
                : ['Xe du lịch đời mới đưa đón tận nơi', 'Vé tham quan các điểm trong lịch trình', 'Hướng dẫn viên chuyên nghiệp', 'Bảo hiểm du lịch trọn tuyến'];
            $cancelPolicies = $cancelMap[$tour->ma_tour] ?? ['Trước 72h: Hoàn 100%', 'Trước 24h: Hoàn 70%', 'Dưới 24h: Không hoàn tiền'];

            return [
                'id'                   => $tour->ma_tour,
                'ma_tour'              => $tour->ma_tour,
                'ten_tour'             => $tour->ten_tour,
                'ten_rut_gon'          => mb_strlen($tour->ten_tour) > 32 ? mb_substr($tour->ten_tour, 0, 32) . '...' : $tour->ten_tour,
                'nha_to_chuc'          => $tour->ten_cong_ty ?: 'SmartTrip Partner Đà Nẵng',
                'kyc_badge'            => 'Đối tác KYC Verified',
                'sub_tag'              => 'Tour Đà Nẵng',
                'sub_tag_class'        => $soNgay >= 2 ? 'badge-purple-sub' : 'badge-pink-sub',
                'con_cho'              => $seatInfo['seats'] > 0 ? "Còn {$seatInfo['seats']} chỗ" : 'Liên hệ giữ chỗ',
                'so_cho_con_lai'       => (int)($seatInfo['max_seats'] ?: $seatInfo['seats']),
                'tong_cho_con_lai'     => (int)$seatInfo['seats'],
                'departure_dates'      => $seatInfo['departure_dates'] ?? [],
                'thoi_luong_khoi_hanh' => $seatInfo['next_date'] ? ($durationStr . ' • KH ' . $seatInfo['next_date']) : $durationStr,
                'gio_khoi_hanh'        => $seatInfo['next_time'],
                'thoi_luong_loai'      => $thoiLuongLoai,
                'so_ngay'              => $soNgay,
                'gia_ban'              => (float)$tour->gia_nguoi_lon,
                'gia_tre_em'           => (float)($tour->gia_tre_em ?? ($tour->gia_nguoi_lon * 0.7)),
                'gia_em_be'            => (float)($tour->gia_em_be ?? 0),
                'gia_goc'              => null,
                'diem_danh_gia'        => number_format($revInfo['avg'], 1),
                'luot_dat'             => $revInfo['count'] > 0 ? $revInfo['count'] . ' đánh giá' : 'Mới mở bán',
                'reviews_count'        => $revInfo['count'],
                'hinh_anh'             => $tour->hinh_anh ?: 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=700&auto=format&fit=crop&q=80',
                'mo_ta'                => $tour->mo_ta ?: 'Khám phá trọn vẹn cảnh sắc tuyệt mỹ và di sản văn hóa miền Trung.',
                'diem_tap_trung'       => $tour->diem_tap_trung ?: 'Khách sạn trung tâm hoặc Sân bay Quốc tế Đà Nẵng',
                'tags'                 => array_slice($stops, 0, 3),
                'stops'                => $stops,
                'stops_coords'         => $stopsCoords,
                'included'             => $included,
                'cancel_policies'      => $cancelPolicies,
            ];
        });

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy danh mục tour thành công.',
            'data'    => [
                'all_tours'          => $formatted,
                'total'              => $formatted->count(),
                'departures_count'   => $upcomingDeparturesCount,
            ],
        ], 200);
    }

    /**
     * Chi tiết 1 tour du lịch
     */
    public function chiTietTour(Request $request)
    {
        $this->dongBoTrangThaiDatTour();

        $id = $request->ma_tour ?? $request->id;
        $tour = TourDuLich::leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->where('tour_du_lichs.ma_tour', $id)
            ->select(
                'tour_du_lichs.*',
                'ho_so_doi_tacs.ten_cong_ty',
                'ho_so_doi_tacs.so_dien_thoai as so_dien_thoai_doanh_nghiep'
            )
            ->first();

        if (!$tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tour du lịch.',
            ], 200);
        }

        $schedules = \App\Models\LichKhoiHanh::where('ma_tour', $tour->ma_tour)
            ->whereIn('trang_thai', ['mo_ban', 'sap_khoi_hanh', 1, '1'])
            ->where('so_cho_con_lai', '>', 0)
            ->get();

        $cancellation = \App\Models\ChinhSachHuyTour::where('ma_tour', $tour->ma_tour)
            ->orderBy('so_gio_truoc_khoi_hanh', 'desc')
            ->get();

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy chi tiết tour thành công.',
            'data'    => [
                'tour'         => $tour,
                'schedules'    => $schedules,
                'cancellation' => $cancellation,
            ],
        ], 200);
    }
}
