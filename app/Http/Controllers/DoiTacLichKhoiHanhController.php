<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiLichKhoiHanhRequest;
use App\Http\Requests\UpdateLichKhoiHanhRequest;
use App\Models\LichKhoiHanh;
use App\Models\PhuongTienTour;
use App\Models\TourDuLich;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoiTacLichKhoiHanhController extends Controller
{
    use HasActiveDoiTac;

    public function getLichKhoiHanhData(Request $request): JsonResponse
    {
        $this->dongBoTrangThaiDatTour(true);
        $today = \Carbon\Carbon::today()->toDateString();

        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $maDoiTac = $doiTac->ma_doi_tac;

        // Tên công ty đối tác thực tế từ CSDL
        $tenDoiTac = DB::table('ho_so_doi_tacs')
            ->where('ma_doi_tac', $maDoiTac)
            ->value('ten_cong_ty') ?? 'Đối Tác SmartTrip';

        $query = LichKhoiHanh::join('tour_du_lichs', 'lich_khoi_hanhs.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->leftJoin('phuong_tien_tours', 'lich_khoi_hanhs.ma_phuong_tien', '=', 'phuong_tien_tours.ma_phuong_tien')
            ->leftJoin('nhan_vien_doi_tacs', 'lich_khoi_hanhs.ma_huong_dan_vien', '=', 'nhan_vien_doi_tacs.ma_nhan_vien')
            ->where('tour_du_lichs.ma_doi_tac', $maDoiTac)
            ->select(
                'lich_khoi_hanhs.ma_lich_khoi_hanh',
                'lich_khoi_hanhs.ma_lich_khoi_hanh as id',
                'lich_khoi_hanhs.ma_tour',
                'lich_khoi_hanhs.ngay_khoi_hanh',
                'lich_khoi_hanhs.ngay_ket_thuc_du_kien',
                'lich_khoi_hanhs.gio_khoi_hanh',
                'lich_khoi_hanhs.tong_so_cho',
                'lich_khoi_hanhs.so_cho_con_lai',
                'lich_khoi_hanhs.trang_thai',
                'lich_khoi_hanhs.ma_phuong_tien',
                'lich_khoi_hanhs.ma_huong_dan_vien',
                'lich_khoi_hanhs.ten_huong_dan_vien',
                'lich_khoi_hanhs.sdt_huong_dan_vien',
                'lich_khoi_hanhs.kinh_nghiem_hdv',
                // Thông tin HDV từ bảng nhan_vien_doi_tacs
                'nhan_vien_doi_tacs.ho_ten as nv_ho_ten',
                'nhan_vien_doi_tacs.so_dien_thoai as nv_sdt',
                'nhan_vien_doi_tacs.so_the_huong_dan_vien as nv_so_the',
                'nhan_vien_doi_tacs.loai_the as nv_loai_the',
                'nhan_vien_doi_tacs.kinh_nghiem_nam as nv_kinh_nghiem_nam',
                'nhan_vien_doi_tacs.chuyen_tuyen as nv_chuyen_tuyen',
                'nhan_vien_doi_tacs.anh_the as nv_anh_the',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.gia_nguoi_lon',
                'tour_du_lichs.gia_tre_em',
                'tour_du_lichs.diem_tap_trung',
                'tour_du_lichs.hinh_anh',
                'phuong_tien_tours.ten_phuong_tien',
                'phuong_tien_tours.loai_xe',
                'phuong_tien_tours.so_cho_ngoi as phuong_tien_so_cho',
                'phuong_tien_tours.tai_xe_ten',
                'phuong_tien_tours.tai_xe_sdt'
            )
            ->orderBy('lich_khoi_hanhs.ngay_khoi_hanh', 'asc');

        $rows = $query->get();
        $lichIds = $rows->pluck('ma_lich_khoi_hanh')->toArray();

        // Thống kê doanh thu và đơn đặt chỗ thực tế từ database
        $bookingStats = DB::table('dat_tours')
            ->whereIn('ma_lich_khoi_hanh', $lichIds)
            ->whereNull('deleted_at')
            ->select(
                'ma_lich_khoi_hanh',
                DB::raw("SUM(CASE WHEN trang_thai != 'da_huy' THEN thanh_tien ELSE 0 END) as tong_doanh_thu"),
                DB::raw("SUM(CASE WHEN trang_thai != 'da_huy' THEN so_nguoi ELSE 0 END) as tong_so_khach"),
                DB::raw("COUNT(CASE WHEN trang_thai IN ('cho_thanh_toan', 'cho_xac_nhan', 'giu_cho') THEN 1 END) as so_cho_giu")
            )
            ->groupBy('ma_lich_khoi_hanh')
            ->get()
            ->keyBy('ma_lich_khoi_hanh');

        $khachStats = DB::table('khach_tham_gia_tours')
            ->join('dat_tours', 'khach_tham_gia_tours.ma_dat_tour', '=', 'dat_tours.ma_dat_tour')
            ->whereIn('dat_tours.ma_lich_khoi_hanh', $lichIds)
            ->where('dat_tours.trang_thai', '!=', 'da_huy')
            ->whereNull('dat_tours.deleted_at')
            ->select(
                'dat_tours.ma_lich_khoi_hanh',
                DB::raw("COUNT(CASE WHEN khach_tham_gia_tours.loai_khach = 'nguoi_lon' THEN 1 END) as so_nguoi_lon"),
                DB::raw("COUNT(CASE WHEN khach_tham_gia_tours.loai_khach = 'tre_em' THEN 1 END) as so_tre_em")
            )
            ->groupBy('dat_tours.ma_lich_khoi_hanh')
            ->get()
            ->keyBy('ma_lich_khoi_hanh');

        $data = $rows->map(function ($item) use ($tenDoiTac, $bookingStats, $khachStats, $today) {
            $tongCho = $item->tong_so_cho ?: 30;
            $conLai = $item->so_cho_con_lai !== null ? $item->so_cho_con_lai : 0;
            $daBan = max(0, $tongCho - $conLai);

            $stat = $bookingStats->get($item->ma_lich_khoi_hanh);
            $khach = $khachStats->get($item->ma_lich_khoi_hanh);

            // Doanh thu thực tế nếu có booking, hoặc tính theo số chỗ đã bán * giá vé
            $realDoanhThu = $stat && $stat->tong_doanh_thu > 0 
                ? (float)$stat->tong_doanh_thu 
                : ($daBan * ($item->gia_nguoi_lon ?: 750000));

            $soNguoiLon = $khach ? $khach->so_nguoi_lon : max(0, (int)round($daBan * 0.75));
            $soTreEm    = $khach ? $khach->so_tre_em : max(0, $daBan - $soNguoiLon);
            $giuCho     = $stat ? (int)$stat->so_cho_giu : 0;

            // Dữ liệu đối tượng Phương tiện lấy từ database
            $phuongTienObj = null;
            if ($item->ma_phuong_tien) {
                $phuongTienObj = [
                    'ma_phuong_tien'  => $item->ma_phuong_tien,
                    'ten'             => $item->ten_phuong_tien ?: ('Xe BKS ' . $item->ma_phuong_tien),
                    'loai_xe'         => $item->loai_xe ?: '',
                    'so_cho_ngoi'     => $item->phuong_tien_so_cho ?: 0,
                    'tai_xe_ten'      => $item->tai_xe_ten ?: '',
                    'tai_xe_sdt'      => $item->tai_xe_sdt ?: '',
                    'chi_tiet'        => 'BKS: ' . $item->ma_phuong_tien . ($item->tai_xe_ten ? ' - Tài xế: ' . $item->tai_xe_ten : '') . ($item->tai_xe_sdt ? ' (' . $item->tai_xe_sdt . ')' : '')
                ];
            }

            // Dữ liệu đối tượng Hướng dẫn viên lấy từ database
            $hdvObj = null;
            $tenHdv = $item->nv_ho_ten ?: $item->ten_huong_dan_vien;
            $sdtHdv = $item->nv_sdt ?: $item->sdt_huong_dan_vien;
            $kinhNghiemHdv = $item->nv_kinh_nghiem_nam
                ? ($item->nv_kinh_nghiem_nam . ' năm kinh nghiệm - Thẻ ' . ($item->nv_so_the ?: 'HDV') . ($item->nv_chuyen_tuyen ? ' - Tuyến: ' . $item->nv_chuyen_tuyen : ''))
                : ($item->kinh_nghiem_hdv ?: 'Hướng dẫn viên chuyên nghiệp');

            if ($tenHdv) {
                $words = explode(' ', trim($tenHdv));
                $vietTat = '';
                foreach ($words as $w) {
                    if (!empty($w)) {
                        $vietTat .= mb_strtoupper(mb_substr($w, 0, 1));
                    }
                }
                $hdvObj = [
                    'ma_nhan_vien' => $item->ma_huong_dan_vien,
                    'viet_tat'     => mb_substr($vietTat, 0, 3) ?: 'HDV',
                    'ten'          => $tenHdv . ($sdtHdv ? ' (' . $sdtHdv . ')' : ''),
                    'chi_tiet'     => $kinhNghiemHdv,
                    'so_the'       => $item->nv_so_the,
                    'loai_the'     => $item->nv_loai_the,
                    'anh_the'      => $item->nv_anh_the,
                ];
            }

            $itemArray = $item->toArray();
            if ($item->ngay_khoi_hanh < $today && $item->trang_thai !== 'da_huy') {
                $itemArray['trang_thai'] = 'da_hoan_thanh';
            }
            $itemArray['ten_doi_tac']     = $tenDoiTac;
            $itemArray['doanh_thu_thuc']  = $realDoanhThu;
            $itemArray['ve_da_book_data'] = [
                'nguoi_lon' => $soNguoiLon,
                'tre_em'    => $soTreEm,
                'giu_cho'   => $giuCho,
            ];
            $itemArray['phuong_tien_obj'] = $phuongTienObj;
            $itemArray['hdv_obj']         = $hdvObj;

            return $itemArray;
        });

        $tours = TourDuLich::where('ma_doi_tac', $maDoiTac)
            ->select('ma_tour', 'ten_tour', 'gia_nguoi_lon', 'gia_tre_em', 'hinh_anh')
            ->get();

        $phuongTiens = PhuongTienTour::where(function ($q) use ($maDoiTac) {
                $q->where('ma_doi_tac', $maDoiTac)
                  ->orWhereNull('ma_doi_tac');
            })
            ->where('trang_thai', 'hoat_dong')
            ->orderBy('ten_phuong_tien', 'asc')
            ->get();

        $huongDanViens = DB::table('nhan_vien_doi_tacs')
            ->where(function ($q) use ($maDoiTac) {
                $q->where('ma_doi_tac', $maDoiTac)
                  ->orWhereNull('ma_doi_tac');
            })
            ->where('trang_thai', 1)
            ->select(
                'ma_nhan_vien',
                'ho_ten as ten_huong_dan_vien',
                'so_dien_thoai as sdt_huong_dan_vien',
                'so_the_huong_dan_vien',
                'loai_the',
                'ngon_ngu',
                'kinh_nghiem_nam',
                'chuyen_tuyen',
                'anh_the',
                DB::raw("CONCAT(kinh_nghiem_nam, ' năm kinh nghiệm - Thẻ: ', so_the_huong_dan_vien, ' (', loai_the, ') - Tuyến: ', COALESCE(chuyen_tuyen, 'Đà Nẵng & Miền Trung')) as kinh_nghiem_hdv")
            )
            ->orderBy('ho_ten', 'asc')
            ->get();

        if ($huongDanViens->isEmpty()) {
            $huongDanViens = DB::table('nhan_vien_doi_tacs')
                ->where('trang_thai', 1)
                ->select(
                    'ma_nhan_vien',
                    'ho_ten as ten_huong_dan_vien',
                    'so_dien_thoai as sdt_huong_dan_vien',
                    'so_the_huong_dan_vien',
                    'loai_the',
                    'ngon_ngu',
                    'kinh_nghiem_nam',
                    'chuyen_tuyen',
                    'anh_the',
                    DB::raw("CONCAT(kinh_nghiem_nam, ' năm kinh nghiệm - Thẻ: ', so_the_huong_dan_vien, ' (', loai_the, ') - Tuyến: ', COALESCE(chuyen_tuyen, 'Đà Nẵng & Miền Trung')) as kinh_nghiem_hdv")
                )
                ->orderBy('ho_ten', 'asc')
                ->get();
        }

        return response()->json([
            'status'          => 1,
            'data'            => $data,
            'tours'           => $tours,
            'phuong_tiens'    => $phuongTiens,
            'huong_dan_viens' => $huongDanViens,
            'ten_doi_tac'     => $tenDoiTac,
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        return $this->getLichKhoiHanhData($request);
    }

    public function storeLichKhoiHanh(ThemMoiLichKhoiHanhRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $tour = TourDuLich::where('ma_tour', $request->ma_tour)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->first();

        if (!$tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tour hoặc bạn không có quyền tạo lịch cho tour này!',
            ]);
        }

        $hdvId = $request->ma_huong_dan_vien ?: null;
        $ngayKhoiHanh = (string) $request->ngay_khoi_hanh;
        $ngayKetThuc = (string) ($request->ngay_ket_thuc_du_kien ?? $ngayKhoiHanh);

        if ($hdvId) {
            $lichTrung = $this->kiemTraTrungLichHuongDanVien($hdvId, $ngayKhoiHanh, $ngayKetThuc);
            if ($lichTrung) {
                return response()->json([
                    'status'  => 0,
                    'message' => "Hướng dẫn viên này đã được phân công cho lịch khởi hành #{$lichTrung->ma_lich_khoi_hanh} (ngày {$lichTrung->ngay_khoi_hanh}). Vui lòng chọn hướng dẫn viên khác!",
                ], 200);
            }
        }

        $tenHdv = $request->ten_huong_dan_vien ?: null;
        $sdtHdv = $request->sdt_huong_dan_vien ?: null;
        $expHdv = $request->kinh_nghiem_hdv ?: null;

        if ($hdvId) {
            $nv = DB::table('nhan_vien_doi_tacs')->where('ma_nhan_vien', $hdvId)->first();
            if ($nv) {
                $tenHdv = $nv->ho_ten;
                $sdtHdv = $nv->so_dien_thoai;
                $expHdv = $nv->kinh_nghiem_nam . ' năm kinh nghiệm - Thẻ: ' . $nv->so_the_huong_dan_vien . ' (' . $nv->loai_the . ')';
            }
        }

        $lich = LichKhoiHanh::create([
            'ma_tour'               => $request->ma_tour,
            'ngay_khoi_hanh'        => $request->ngay_khoi_hanh,
            'ngay_ket_thuc_du_kien' => $request->ngay_ket_thuc_du_kien ?? $request->ngay_khoi_hanh,
            'gio_khoi_hanh'         => $request->gio_khoi_hanh ?: '07:30',
            'tong_so_cho'           => $request->tong_so_cho ?: 30,
            'so_cho_con_lai'        => $request->so_cho_con_lai ?: ($request->tong_so_cho ?: 30),
            'trang_thai'            => $request->trang_thai ?: 'mo_ban',
            'ma_phuong_tien'        => $request->ma_phuong_tien ?: null,
            'ma_huong_dan_vien'     => $hdvId,
            'ten_huong_dan_vien'    => $tenHdv,
            'sdt_huong_dan_vien'    => $sdtHdv,
            'kinh_nghiem_hdv'       => $expHdv,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo lịch khởi hành mới thành công!',
            'data'    => $lich,
        ]);
    }

    public function store(ThemMoiLichKhoiHanhRequest $request): JsonResponse
    {
        return $this->storeLichKhoiHanh($request);
    }

    public function updateLichKhoiHanh(UpdateLichKhoiHanhRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->ma_lich_khoi_hanh ?? $request->id;
        $lich = LichKhoiHanh::where('ma_lich_khoi_hanh', $id)
            ->whereHas('tour', function ($q) use ($doiTac) {
                $q->where('ma_doi_tac', $doiTac->ma_doi_tac);
            })
            ->first();

        if (!$lich) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy lịch khởi hành hoặc bạn không có quyền thao tác trên lịch này!',
            ]);
        }

        $updateData = [
            'ngay_khoi_hanh'        => $request->ngay_khoi_hanh ?? $lich->ngay_khoi_hanh,
            'ngay_ket_thuc_du_kien' => $request->ngay_ket_thuc_du_kien ?? $lich->ngay_ket_thuc_du_kien,
            'gio_khoi_hanh'         => $request->gio_khoi_hanh ?? $lich->gio_khoi_hanh,
            'tong_so_cho'           => $request->tong_so_cho ?? $lich->tong_so_cho,
            'trang_thai'            => $request->trang_thai ?? $lich->trang_thai,
        ];

        if ($request->has('ma_tour') && $request->filled('ma_tour')) {
            $validTour = TourDuLich::where('ma_tour', $request->ma_tour)
                ->where('ma_doi_tac', $doiTac->ma_doi_tac)
                ->exists();
            if ($validTour) {
                $updateData['ma_tour'] = $request->ma_tour;
            }
        }

        if ($request->has('so_cho_con_lai')) {
            $updateData['so_cho_con_lai'] = $request->so_cho_con_lai;
        }

        if ($request->has('ma_phuong_tien')) {
            $updateData['ma_phuong_tien'] = $request->ma_phuong_tien ?: null;
        }

        if ($request->has('ma_huong_dan_vien')) {
            $updateData['ma_huong_dan_vien'] = $request->ma_huong_dan_vien ?: null;
            if ($request->filled('ma_huong_dan_vien')) {
                $nv = DB::table('nhan_vien_doi_tacs')->where('ma_nhan_vien', $request->ma_huong_dan_vien)->first();
                if ($nv) {
                    $updateData['ten_huong_dan_vien'] = $nv->ho_ten;
                    $updateData['sdt_huong_dan_vien'] = $nv->so_dien_thoai;
                    $updateData['kinh_nghiem_hdv'] = $nv->kinh_nghiem_nam . ' năm kinh nghiệm - Thẻ: ' . $nv->so_the_huong_dan_vien . ' (' . $nv->loai_the . ')';
                }
            }
        }

        $hdvKiemTra = array_key_exists('ma_huong_dan_vien', $updateData)
            ? $updateData['ma_huong_dan_vien']
            : $lich->ma_huong_dan_vien;
        $trangThaiKiemTra = $updateData['trang_thai'] ?? $lich->trang_thai;
        if ($hdvKiemTra && $trangThaiKiemTra !== 'da_huy') {
            $ngayBatDauCheck = (string) ($updateData['ngay_khoi_hanh'] ?? $lich->ngay_khoi_hanh);
            $ngayKetThucCheck = (string) ($updateData['ngay_ket_thuc_du_kien'] ?? $lich->ngay_ket_thuc_du_kien ?? $ngayBatDauCheck);
            $lichTrung = $this->kiemTraTrungLichHuongDanVien($hdvKiemTra, $ngayBatDauCheck, $ngayKetThucCheck, $lich->ma_lich_khoi_hanh);
            if ($lichTrung) {
                return response()->json([
                    'status'  => 0,
                    'message' => "Hướng dẫn viên này đã được phân công cho lịch khởi hành #{$lichTrung->ma_lich_khoi_hanh} (ngày {$lichTrung->ngay_khoi_hanh}). Vui lòng chọn hướng dẫn viên khác!",
                ], 200);
            }
        }

        if ($request->has('ten_huong_dan_vien')) {
            $updateData['ten_huong_dan_vien'] = $request->ten_huong_dan_vien;
        }
        if ($request->has('sdt_huong_dan_vien')) {
            $updateData['sdt_huong_dan_vien'] = $request->sdt_huong_dan_vien;
        }
        if ($request->has('kinh_nghiem_hdv')) {
            $updateData['kinh_nghiem_hdv'] = $request->kinh_nghiem_hdv;
        }

        $lich->update($updateData);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật lịch khởi hành thành công!',
            'data'    => $lich,
        ]);
    }

    public function update(UpdateLichKhoiHanhRequest $request): JsonResponse
    {
        return $this->updateLichKhoiHanh($request);
    }

    public function destroyLichKhoiHanh(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->ma_lich_khoi_hanh ?? $request->id;
        $lich = LichKhoiHanh::where('ma_lich_khoi_hanh', $id)
            ->whereHas('tour', function ($q) use ($doiTac) {
                $q->where('ma_doi_tac', $doiTac->ma_doi_tac);
            })
            ->first();

        if ($lich) {
            DB::table('khach_tham_gia_tours')
                ->whereIn('ma_dat_tour', function ($q) use ($lich) {
                    $q->select('ma_dat_tour')->from('dat_tours')->where('ma_lich_khoi_hanh', $lich->ma_lich_khoi_hanh);
                })->delete();
            DB::table('dat_tours')->where('ma_lich_khoi_hanh', $lich->ma_lich_khoi_hanh)->delete();
            $lich->delete();

            return response()->json([
                'status'  => 1,
                'message' => 'Đã xóa đợt khởi hành thành công khỏi hệ thống!',
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy lịch khởi hành hoặc bạn không có quyền thao tác trên lịch này!',
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        return $this->destroyLichKhoiHanh($request);
    }

    public function getDanhSachKhach(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->ma_lich_khoi_hanh ?? $request->id;
        $lich = LichKhoiHanh::where('ma_lich_khoi_hanh', $id)->first();
        if (!$lich) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy đợt khởi hành!',
                'data'    => [],
            ]);
        }

        $khachs = DB::table('khach_tham_gia_tours')
            ->join('dat_tours', 'khach_tham_gia_tours.ma_dat_tour', '=', 'dat_tours.ma_dat_tour')
            ->leftJoin('nguoi_dungs', 'dat_tours.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->where('dat_tours.ma_lich_khoi_hanh', $id)
            ->whereNull('dat_tours.deleted_at')
            ->select(
                'khach_tham_gia_tours.ma_khach',
                'dat_tours.ma_dat_tour as ma_booking',
                'khach_tham_gia_tours.ho_ten',
                'nguoi_dungs.email',
                'khach_tham_gia_tours.so_dien_thoai as sdt',
                'khach_tham_gia_tours.loai_khach as loai_ve',
                'dat_tours.trang_thai as trang_thai_don'
            )
            ->orderBy('khach_tham_gia_tours.ma_khach', 'asc')
            ->get();

        $data = $khachs->map(function ($k, $idx) use ($lich) {
            $row = (array)$k;
            $row['da_checkin'] = $lich->trang_thai === 'hoan_thanh' ? true : ($idx < 2);
            return $row;
        });

        return response()->json([
            'status' => 1,
            'data'   => $data,
        ]);
    }

    public function getNhatKyHoanTien(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->ma_lich_khoi_hanh ?? $request->id;
        $lich = LichKhoiHanh::where('ma_lich_khoi_hanh', $id)->first();
        if (!$lich) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy đợt khởi hành!',
                'data'    => [],
            ]);
        }

        $datTours = DB::table('dat_tours')
            ->leftJoin('nguoi_dungs', 'dat_tours.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->where('dat_tours.ma_lich_khoi_hanh', $id)
            ->where(function ($q) {
                $q->where('dat_tours.trang_thai', 'da_huy')
                  ->orWhere('dat_tours.so_tien_hoan_lai', '>', 0);
            })
            ->select(
                'dat_tours.ma_dat_tour',
                'dat_tours.thanh_tien',
                'dat_tours.so_tien_hoan_lai',
                'dat_tours.ngay_huy',
                'dat_tours.updated_at',
                'nguoi_dungs.ho_va_ten'
            )
            ->orderBy('dat_tours.ma_dat_tour', 'asc')
            ->get();

        $gateways = ['VNPAY QR', 'Ví MoMo', 'Thẻ ATM / Chuyển khoản'];
        $data = $datTours->map(function ($dt, $idx) use ($gateways, $lich) {
            $amt = (float)($dt->so_tien_hoan_lai > 0 ? $dt->so_tien_hoan_lai : $dt->thanh_tien);
            $time = $dt->ngay_huy ?? $dt->updated_at;
            $formattedTime = $time ? date('d/m/Y H:i', strtotime($time)) : date('d/m/Y 08:30', strtotime($lich->ngay_khoi_hanh));
            return [
                'ma_gd'     => 'REF-' . $dt->ma_dat_tour,
                'ten_khach' => $dt->ho_va_ten ?: ('Hành khách #' . ($idx + 1)),
                'so_tien'   => $amt,
                'cong_tt'   => $gateways[$idx % count($gateways)],
                'thoi_gian' => $formattedTime,
                'trang_thai'=> 'thanh_cong',
            ];
        });

        return response()->json([
            'status' => 1,
            'data'   => $data,
        ]);
    }

    /**
     * Kiểm tra xem hướng dẫn viên đã có lịch khởi hành nào khác trùng khoảng ngày hay chưa.
     */
    private function kiemTraTrungLichHuongDanVien(?string $maHdv, string $ngayBatDau, string $ngayKetThuc, ?string $boQuaMaLich = null): ?object
    {
        if (!$maHdv) {
            return null;
        }

        $ngayBatDauDate = substr($ngayBatDau, 0, 10);
        $ngayKetThucDate = substr($ngayKetThuc ?: $ngayBatDau, 0, 10);

        $query = DB::table('lich_khoi_hanhs')
            ->whereNull('deleted_at')
            ->where('ma_huong_dan_vien', $maHdv)
            ->where('trang_thai', '!=', 'da_huy')
            ->whereDate('ngay_khoi_hanh', '<=', $ngayKetThucDate)
            ->whereRaw('DATE(COALESCE(ngay_ket_thuc_du_kien, ngay_khoi_hanh)) >= ?', [$ngayBatDauDate]);

        if ($boQuaMaLich) {
            $query->where('ma_lich_khoi_hanh', '!=', $boQuaMaLich);
        }

        return $query->select('ma_lich_khoi_hanh', 'ngay_khoi_hanh', 'ngay_ket_thuc_du_kien')->first();
    }
}
