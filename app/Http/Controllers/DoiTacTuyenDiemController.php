<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiTuyenDiemRequest;
use App\Models\DiaDiem;
use App\Models\TourDuLich;
use App\Models\TuyenDiemTour;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoiTacTuyenDiemController extends Controller
{
    use HasActiveDoiTac;

    public function getTuyenDiemData(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $maDoiTac = $doiTac->ma_doi_tac;
        $maTour = $request->input('ma_tour');

        $tours = TourDuLich::where('ma_doi_tac', $maDoiTac)
            ->select('ma_tour', 'ten_tour', 'diem_tap_trung', 'vi_tri_cu_the', 'diem_don_phu', 'hinh_anh', 'so_ngay', 'gia_nguoi_lon', 'trang_thai_duyet', 'trang_thai', 'ly_do_tu_choi')
            ->orderBy('ma_tour', 'asc')
            ->get();

        $selectedTour = null;
        if ($maTour) {
            $rawId = preg_replace('/[^0-9]/', '', (string)$maTour);
            $selectedTour = $tours->first(function ($t) use ($maTour, $rawId) {
                return (string)$t->ma_tour === (string)$maTour || ($rawId !== '' && (string)$t->ma_tour === (string)$rawId);
            });
        }

        if (!$selectedTour && $tours->isNotEmpty()) {
            $selectedTour = $tours->first();
        }

        $maTour = $selectedTour ? $selectedTour->ma_tour : null;

        // Xác định tọa độ điểm tập trung/khởi hành chính
        $hubLat = 16.0544;
        $hubLng = 108.2022;
        if ($selectedTour && $selectedTour->diem_tap_trung) {
            $hubPoi = DiaDiem::where('ten_dia_diem', 'like', '%' . trim($selectedTour->diem_tap_trung) . '%')
                ->orWhere('dia_chi', 'like', '%' . trim($selectedTour->diem_tap_trung) . '%')
                ->first();
            if ($hubPoi) {
                $hubLat = (float)$hubPoi->vi_do;
                $hubLng = (float)$hubPoi->kinh_do;
            }
        }

        // Lấy danh sách điểm dừng của tour
        $stops = collect();
        if ($maTour) {
            $stops = TuyenDiemTour::join('dia_diems', 'tuyen_diem_tours.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
                ->where('tuyen_diem_tours.ma_tour', $maTour)
                ->select(
                    'tuyen_diem_tours.id',
                    'tuyen_diem_tours.ma_tour',
                    'tuyen_diem_tours.ma_dia_diem',
                    'tuyen_diem_tours.thu_tu',
                    'dia_diems.ten_dia_diem',
                    'dia_diems.dia_chi',
                    'dia_diems.vi_do',
                    'dia_diems.kinh_do',
                    'dia_diems.hinh_anh',
                    'dia_diems.thoi_luong_tham_quan',
                    'dia_diems.gio_mo_cua',
                    'dia_diems.gio_dong_cua'
                )
                ->orderBy('tuyen_diem_tours.thu_tu', 'asc')
                ->get();
        }

        // Danh sách tất cả POI có sẵn để thêm / tìm kiếm gợi ý
        $allPlaces = DiaDiem::select('ma_dia_diem', 'ten_dia_diem', 'dia_chi', 'vi_do', 'kinh_do', 'thoi_luong_tham_quan', 'hinh_anh')
            ->orderBy('ten_dia_diem', 'asc')
            ->get();

        // Điểm đón phụ lưu trong CSDL
        $diemDonPhuList = [];
        if ($selectedTour) {
            if (is_array($selectedTour->diem_don_phu)) {
                $diemDonPhuList = $selectedTour->diem_don_phu;
            } elseif (!empty($selectedTour->diem_don_phu)) {
                $diemDonPhuList = json_decode($selectedTour->diem_don_phu, true) ?: [];
            }
        }

        return response()->json([
            'status' => 1,
            'data'   => [
                'tours'      => $tours,
                'tour_chon'  => $maTour,
                'tour_info'  => $selectedTour ? [
                    'ma_tour'          => $selectedTour->ma_tour,
                    'ten_tour'         => $selectedTour->ten_tour,
                    'diem_tap_trung'   => $selectedTour->diem_tap_trung,
                    'vi_tri_cu_the'    => $selectedTour->vi_tri_cu_the,
                    'diem_don_phu'     => $diemDonPhuList,
                    'vi_do'            => $hubLat,
                    'kinh_do'          => $hubLng,
                    'trang_thai_duyet' => $selectedTour->trang_thai_duyet,
                    'trang_thai'       => $selectedTour->trang_thai,
                    'ly_do_tu_choi'    => $selectedTour->ly_do_tu_choi,
                ] : null,
                'stops'      => $stops,
                'all_places' => $allPlaces,
            ]
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        return $this->getTuyenDiemData($request);
    }

    private function findPartnerTour(string $maDoiTac, mixed $maTour): ?TourDuLich
    {
        $maTourStr = trim((string) $maTour);
        if ($maTourStr === '') {
            return null;
        }
        $tour = TourDuLich::where('ma_doi_tac', $maDoiTac)
            ->where('ma_tour', $maTourStr)
            ->first();
        if ($tour) {
            return $tour;
        }
        $rawNum = preg_replace('/[^0-9]/', '', $maTourStr);
        if ($rawNum !== '') {
            return TourDuLich::where('ma_doi_tac', $maDoiTac)
                ->where(function ($q) use ($rawNum) {
                    $q->where('ma_tour', $rawNum)
                      ->orWhere('ma_tour', 'TOUR' . str_pad($rawNum, 2, '0', STR_PAD_LEFT));
                })
                ->first();
        }
        return null;
    }

    /**
     * Đưa tour về trạng thái chờ Admin kiểm duyệt lại sau khi đối tác chỉnh sửa lộ trình / điểm đón
     */
    private function guiLaiTourChoAdminKiemDuyet(TourDuLich $tour, \App\Models\HoSoDoiTac $doiTac, string $hanhDong): void
    {
        $tour->trang_thai_duyet = 'cho_duyet';
        $tour->trang_thai = 0;
        $tour->ly_do_tu_choi = null;
        $tour->save();

        ThongBaoController::taoThongBaoChoAdmin(
            'Yêu cầu kiểm duyệt lại lộ trình tour',
            "Đối tác '{$doiTac->ten_cong_ty}' vừa {$hanhDong} cho tour '{$tour->ten_tour}' và gửi lại để Ban Quản Trị kiểm duyệt.",
            'kiem_duyet'
        );
    }

    public function storeTuyenDiem(ThemMoiTuyenDiemRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $maDiaDiem = $request->ma_dia_diem;

        // Kiểm tra quyền sở hữu tour
        $tour = $this->findPartnerTour($doiTac->ma_doi_tac, $request->ma_tour);

        if (!$tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tour hoặc bạn không có quyền thêm điểm dừng cho tour này!',
            ]);
        }

        $existing = TuyenDiemTour::where('ma_tour', $tour->ma_tour)->where('ma_dia_diem', $maDiaDiem)->first();
        if ($existing) {
            return response()->json([
                'status'  => 0,
                'message' => 'Địa điểm này đã có trong lộ trình của tour!',
            ]);
        }

        $maxOrder = TuyenDiemTour::where('ma_tour', $tour->ma_tour)->max('thu_tu') ?? 0;

        $tuyenDiem = TuyenDiemTour::create([
            'ma_tour'     => $tour->ma_tour,
            'ma_dia_diem' => $maDiaDiem,
            'thu_tu'      => $request->thu_tu ?: ($maxOrder + 1),
        ]);

        $this->guiLaiTourChoAdminKiemDuyet($tour, $doiTac, 'thêm điểm dừng mới vào lộ trình');

        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm điểm dừng mới và gửi lại tour để Admin kiểm duyệt!',
            'data'    => $tuyenDiem,
        ]);
    }

    public function store(ThemMoiTuyenDiemRequest $request): JsonResponse
    {
        return $this->storeTuyenDiem($request);
    }

    public function updateTuyenDiem(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->input('id');
        $item = TuyenDiemTour::where('id', $id)
            ->whereHas('tour', function ($q) use ($doiTac) {
                $q->where('ma_doi_tac', $doiTac->ma_doi_tac);
            })
            ->first();

        if (!$item) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy điểm dừng!',
            ]);
        }

        // Đổi sang một POI khác từ gợi ý nếu được chọn
        if ($request->has('ma_dia_diem') && $request->ma_dia_diem && $request->ma_dia_diem != $item->ma_dia_diem) {
            $exist = TuyenDiemTour::where('ma_tour', $item->ma_tour)
                ->where('ma_dia_diem', $request->ma_dia_diem)
                ->where('id', '!=', $item->id)
                ->exists();
            if ($exist) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'Địa điểm này đã có trong lộ trình tour!',
                ]);
            }
            $item->ma_dia_diem = $request->ma_dia_diem;
        }

        $item->save();

        // Cập nhật thông tin chi tiết địa điểm vào bảng dia_diems (thời lượng tham quan, tên, tọa độ)
        $diaDiem = DiaDiem::find($item->ma_dia_diem);
        if ($diaDiem) {
            if ($request->has('thoi_luong') && (int)$request->thoi_luong > 0) {
                $diaDiem->thoi_luong_tham_quan = (int)$request->thoi_luong;
            }
            if ($request->has('vi_do') && $request->vi_do) {
                $diaDiem->vi_do = (float)$request->vi_do;
            }
            if ($request->has('kinh_do') && $request->kinh_do) {
                $diaDiem->kinh_do = (float)$request->kinh_do;
            }
            if ($request->has('ten_dia_diem') && trim($request->ten_dia_diem) !== '') {
                $diaDiem->ten_dia_diem = trim($request->ten_dia_diem);
            }
            if ($request->has('dia_chi') && trim($request->dia_chi) !== '') {
                $diaDiem->dia_chi = trim($request->dia_chi);
            }
            $diaDiem->save();
        }

        $tour = TourDuLich::where('ma_tour', $item->ma_tour)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->first();
        if ($tour) {
            $this->guiLaiTourChoAdminKiemDuyet($tour, $doiTac, 'cập nhật thông tin điểm dừng');
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đã cập nhật điểm dừng và gửi lại tour để Admin kiểm duyệt!',
            'data'    => $item
        ]);
    }

    public function capNhatThuTu(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $tour = $this->findPartnerTour($doiTac->ma_doi_tac, $request->input('ma_tour'));

        if (!$tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tour hoặc bạn không có quyền cập nhật lộ trình tour này!',
            ]);
        }

        $stops = $request->input('stops', []);
        if (empty($stops) || !is_array($stops)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Danh sách điểm dừng không hợp lệ!',
            ]);
        }

        DB::transaction(function () use ($tour, $stops) {
            // Bước 1: Gán thứ tự tạm âm để không bị vi phạm unique constraint ['ma_tour', 'thu_tu']
            foreach ($stops as $idx => $stop) {
                if (isset($stop['id'])) {
                    TuyenDiemTour::where('ma_tour', $tour->ma_tour)
                        ->where('id', $stop['id'])
                        ->update(['thu_tu' => -($idx + 1)]);
                }
            }

            // Bước 2: Cập nhật thứ tự dương chính thức 1..N
            foreach ($stops as $idx => $stop) {
                if (isset($stop['id'])) {
                    TuyenDiemTour::where('ma_tour', $tour->ma_tour)
                        ->where('id', $stop['id'])
                        ->update(['thu_tu' => $idx + 1]);
                }
            }
        });

        $this->guiLaiTourChoAdminKiemDuyet($tour, $doiTac, 'cập nhật cấu hình thứ tự tuyến điểm');

        return response()->json([
            'status'  => 1,
            'message' => 'Đã lưu cấu hình tuyến điểm và gửi lại tour để Admin kiểm duyệt!',
        ]);
    }

    public function updateHub(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $tour = $this->findPartnerTour($doiTac->ma_doi_tac, $request->input('ma_tour'));

        if (!$tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tour!',
            ]);
        }

        if ($request->has('diem_tap_trung')) {
            $tour->diem_tap_trung = $request->input('diem_tap_trung');
        }
        if ($request->has('vi_tri_cu_the')) {
            $tour->vi_tri_cu_the = $request->input('vi_tri_cu_the');
        }
        $tour->save();

        $this->guiLaiTourChoAdminKiemDuyet($tour, $doiTac, 'thay đổi điểm tập trung khởi hành');

        return response()->json([
            'status'  => 1,
            'message' => 'Đã cập nhật điểm tập trung và gửi lại tour để Admin kiểm duyệt!',
        ]);
    }

    public function themDiemDonPhu(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $tour = $this->findPartnerTour($doiTac->ma_doi_tac, $request->input('ma_tour'));

        if (!$tour) {
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy tour!']);
        }

        $currentList = is_array($tour->diem_don_phu) ? $tour->diem_don_phu : (json_decode($tour->diem_don_phu, true) ?: []);

        $newPoint = [
            'id'             => time() . rand(100, 999),
            'ten'            => $request->input('ten'),
            'dia_chi'        => $request->input('dia_chi') ?: $request->input('ten'),
            'thoi_gian_them' => $request->input('thoi_gian_them') ?: '+15 phút',
            'lat'            => (float)($request->input('lat') ?: 16.0544),
            'lng'            => (float)($request->input('lng') ?: 108.2022),
            'ma_dia_diem'    => $request->input('ma_dia_diem') ?: null,
        ];

        $currentList[] = $newPoint;
        $tour->diem_don_phu = $currentList;
        $tour->save();

        $this->guiLaiTourChoAdminKiemDuyet($tour, $doiTac, 'thêm điểm đón phụ');

        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm điểm đón trung chuyển và gửi lại tour để Admin kiểm duyệt!',
            'data'    => $currentList
        ]);
    }

    public function xoaDiemDonPhu(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->input('id');
        $index = $request->input('index');

        $tour = $this->findPartnerTour($doiTac->ma_doi_tac, $request->input('ma_tour'));

        if (!$tour) {
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy tour!']);
        }

        $currentList = is_array($tour->diem_don_phu) ? $tour->diem_don_phu : (json_decode($tour->diem_don_phu, true) ?: []);

        if ($id !== null) {
            $currentList = array_values(array_filter($currentList, function ($item) use ($id) {
                return (string)($item['id'] ?? '') !== (string)$id;
            }));
        } elseif ($index !== null && isset($currentList[$index])) {
            array_splice($currentList, $index, 1);
        }

        $tour->diem_don_phu = $currentList;
        $tour->save();

        $this->guiLaiTourChoAdminKiemDuyet($tour, $doiTac, 'xóa điểm đón phụ');

        return response()->json([
            'status'  => 1,
            'message' => 'Đã xóa điểm đón phụ và gửi lại tour để Admin kiểm duyệt!',
            'data'    => $currentList
        ]);
    }

    public function destroyTuyenDiem(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->id;
        $item = TuyenDiemTour::where('id', $id)
            ->whereHas('tour', function ($q) use ($doiTac) {
                $q->where('ma_doi_tac', $doiTac->ma_doi_tac);
            })
            ->first();

        if ($item) {
            $maTour = $item->ma_tour;
            $item->delete();

            // Sắp xếp lại thứ tự 1..N để không có khoảng trống
            $remaining = TuyenDiemTour::where('ma_tour', $maTour)->orderBy('thu_tu', 'asc')->get();
            DB::transaction(function () use ($remaining, $maTour) {
                foreach ($remaining as $idx => $r) {
                    $r->thu_tu = -($idx + 1);
                    $r->save();
                }
                foreach ($remaining as $idx => $r) {
                    $r->thu_tu = $idx + 1;
                    $r->save();
                }
            });

            $tour = TourDuLich::where('ma_tour', $maTour)
                ->where('ma_doi_tac', $doiTac->ma_doi_tac)
                ->first();
            if ($tour) {
                $this->guiLaiTourChoAdminKiemDuyet($tour, $doiTac, 'xóa điểm dừng khỏi lộ trình');
            }

            return response()->json([
                'status'  => 1,
                'message' => 'Đã xóa điểm dừng và gửi lại tour để Admin kiểm duyệt!',
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy điểm dừng hoặc bạn không có quyền thao tác trên điểm dừng này!',
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        return $this->destroyTuyenDiem($request);
    }
}
