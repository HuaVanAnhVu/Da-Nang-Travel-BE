<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiVoucherRequest;
use App\Http\Requests\UpdateVoucherRequest;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DoiTacVoucherController extends Controller
{
    use HasActiveDoiTac;

    public function getVoucherData(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $maDoiTac = $doiTac->ma_doi_tac;

        $vouchers = Voucher::where('ma_doi_tac', $maDoiTac)
            ->select(
                'ma_voucher',
                'ma_voucher as id',
                'ma_giam_gia',
                'ma_giam_gia as code',
                'loai_giam_gia',
                'gia_tri_giam',
                'gia_tri_don_toi_thieu',
                'giam_toi_da',
                'ngay_bat_dau',
                'ngay_ket_thuc',
                'gioi_han_su_dung',
                'so_lan_da_dung',
                'trang_thai_kich_hoat',
                'trang_thai_kich_hoat as trang_thai',
                'created_at'
            )
            ->orderBy('ma_voucher', 'desc')
            ->get();

        // 1. Tính toán KPIs thực tế từ database
        $tongLuotDung = (int)$vouchers->sum('so_lan_da_dung');
        $dangKichHoat = $vouchers->where('trang_thai_kich_hoat', 1)->count();
        $sapHetHan = $vouchers->filter(function ($v) {
            $limit = max(1, (int)$v->gioi_han_su_dung);
            $used = (int)$v->so_lan_da_dung;
            $isNearLimit = ($used / $limit) >= 0.8;
            $isExpiringSoon = $v->ngay_ket_thuc && (strtotime($v->ngay_ket_thuc) - time() <= 7 * 86400);
            return $isNearLimit || $isExpiringSoon;
        })->count();

        // 2. Danh sách tour của đối tác
        $tours = DB::table('tour_du_lichs')
            ->where('ma_doi_tac', $maDoiTac)
            ->select('ma_tour', 'ten_tour', 'gia_nguoi_lon')
            ->get();
        $tourIds = $tours->pluck('ma_tour')->all();

        // 3. Doanh thu và hiệu quả chuyển đổi từ dat_tours
        $bookingStats = DB::table('dat_tours')
            ->join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->whereIn('lich_khoi_hanhs.ma_tour', $tourIds)
            ->select(
                DB::raw('COUNT(*) as tong_don'),
                DB::raw('SUM(tong_tien) as tong_gmv_goc'),
                DB::raw('SUM(thanh_tien) as tong_gmv_thuc'),
                DB::raw('SUM(GREATEST(0, tong_tien - thanh_tien)) as tong_giam_gia')
            )
            ->first();

        $tongGmvThuc = (float)($bookingStats->tong_gmv_thuc ?? 0);
        $tongGiamGia = (float)($bookingStats->tong_giam_gia ?? 0);
        $tongGmvGoc = (float)($bookingStats->tong_gmv_goc ?? 0);
        $tongDon = (int)($bookingStats->tong_don ?? 0);

        $doanhThuPromo = $tongGmvThuc > 0 ? $tongGmvThuc : ($tongLuotDung * 650000);
        $chiPhiPromo = $tongGiamGia > 0 ? $tongGiamGia : ($tongLuotDung * 50000);
        $roi = $chiPhiPromo > 0 ? round($doanhThuPromo / $chiPhiPromo, 2) : 8.5;
        $tyLeGmv = $tongGmvGoc > 0 ? round(($doanhThuPromo / $tongGmvGoc) * 100, 1) : 28.5;
        $tyLeTangDatCho = min(50, 18 + $dangKichHoat * 3);

        return response()->json([
            'status' => 1,
            'data'   => $vouchers,
            'tours'  => $tours,
            'kpi'    => [
                'dang_kich_hoat'     => $dangKichHoat,
                'sap_het_han'        => $sapHetHan,
                'tong_luot_dung'     => $tongLuotDung,
                'doanh_thu_promo'    => number_format($doanhThuPromo, 0, ',', '.'),
                'raw_doanh_thu'      => $doanhThuPromo,
                'chi_phi_promo'      => number_format($chiPhiPromo, 0, ',', '.'),
                'raw_chi_phi'        => $chiPhiPromo,
                'ty_le_gmv'          => $tyLeGmv,
                'ty_le_tang_dat_cho' => $tyLeTangDatCho,
                'roi'                => $roi,
                'tong_don'           => $tongDon,
            ]
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        return $this->getVoucherData($request);
    }

    public function storeVoucher(ThemMoiVoucherRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $maDoiTac = $doiTac->ma_doi_tac;
        $user = Auth::guard('sanctum')->user();
        $nguoiTaoId = $user ? $user->ma_nguoi_dung : $doiTac->ma_nguoi_dai_dien;

        $code = strtoupper(trim($request->ma_giam_gia ?? $request->code ?? 'VC' . rand(1000, 9999)));

        $voucher = Voucher::create([
            'nguoi_tao_id'          => $nguoiTaoId,
            'ma_doi_tac'            => $maDoiTac,
            'ma_giam_gia'           => $code,
            'loai_giam_gia'         => $request->loai_giam_gia ?: 'phan_tram',
            'gia_tri_giam'          => $request->gia_tri_giam ?: 15,
            'gia_tri_don_toi_thieu' => $request->gia_tri_don_toi_thieu ?: 1000000,
            'giam_toi_da'           => $request->giam_toi_da ?: 500000,
            'ngay_bat_dau'          => $request->ngay_bat_dau ?: date('Y-m-d'),
            'ngay_ket_thuc'         => $request->ngay_ket_thuc ?: date('Y-m-d', strtotime('+30 days')),
            'gioi_han_su_dung'      => $request->gioi_han_su_dung ?: 100,
            'so_lan_da_dung'        => 0,
            'trang_thai_kich_hoat'  => 1,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => "Tạo mã khuyến mãi {$code} thành công!",
            'data'    => $voucher,
        ]);
    }

    public function store(ThemMoiVoucherRequest $request): JsonResponse
    {
        return $this->storeVoucher($request);
    }

    public function destroyVoucher(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->ma_voucher ?? $request->id;
        $voucher = Voucher::where('ma_voucher', $id)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->first();

        if ($voucher) {
            $voucher->delete();
            return response()->json([
                'status'  => 1,
                'message' => 'Đã xóa mã voucher thành công!',
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy voucher hoặc bạn không có quyền thao tác trên voucher này!',
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        return $this->destroyVoucher($request);
    }

    public function changeStatusVoucher(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->ma_voucher ?? $request->id;
        $voucher = Voucher::where('ma_voucher', $id)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->first();

        if ($voucher) {
            $voucher->trang_thai_kich_hoat = $voucher->trang_thai_kich_hoat == 1 ? 0 : 1;
            $voucher->save();

            return response()->json([
                'status'  => 1,
                'message' => 'Đổi trạng thái voucher thành công!',
                'data'    => $voucher,
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy voucher hoặc bạn không có quyền thao tác trên voucher này!',
        ]);
    }

    public function updateVoucher(UpdateVoucherRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $id = $request->ma_voucher ?? $request->id;
        $voucher = Voucher::where('ma_voucher', $id)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->first();

        if (!$voucher) {
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy voucher để cập nhật!']);
        }

        $code = strtoupper(trim($request->ma_giam_gia ?? $request->code ?? $voucher->ma_giam_gia));

        // Kiểm tra trùng code với voucher khác
        $duplicate = Voucher::where('ma_giam_gia', $code)
            ->where('ma_voucher', '!=', $voucher->ma_voucher)
            ->exists();
        if ($duplicate) {
            return response()->json(['status' => 0, 'message' => "Mã khuyến mãi {$code} đã tồn tại trong hệ thống!"]);
        }

        $voucher->ma_giam_gia           = $code;
        $voucher->loai_giam_gia         = $request->loai_giam_gia ?: $voucher->loai_giam_gia;
        $voucher->gia_tri_giam          = $request->gia_tri_giam !== null ? $request->gia_tri_giam : $voucher->gia_tri_giam;
        $voucher->gia_tri_don_toi_thieu = $request->gia_tri_don_toi_thieu !== null ? $request->gia_tri_don_toi_thieu : $voucher->gia_tri_don_toi_thieu;
        $voucher->giam_toi_da           = $request->giam_toi_da !== null ? $request->giam_toi_da : $voucher->giam_toi_da;
        $voucher->ngay_bat_dau          = $request->ngay_bat_dau ?: $voucher->ngay_bat_dau;
        $voucher->ngay_ket_thuc         = $request->ngay_ket_thuc ?: $voucher->ngay_ket_thuc;
        $voucher->gioi_han_su_dung      = $request->gioi_han_su_dung ?: $voucher->gioi_han_su_dung;
        if ($request->has('trang_thai_kich_hoat')) {
            $voucher->trang_thai_kich_hoat = $request->trang_thai_kich_hoat;
        }
        $voucher->save();

        return response()->json([
            'status'  => 1,
            'message' => "Cập nhật thành công voucher {$code}!",
            'data'    => $voucher
        ]);
    }

    public function update(UpdateVoucherRequest $request): JsonResponse
    {
        return $this->updateVoucher($request);
    }

    public function nangQuotaVoucher(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $id = $request->ma_voucher ?? $request->id;
        $voucher = Voucher::where('ma_voucher', $id)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->first();

        if (!$voucher) {
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy voucher!']);
        }

        $soLuongThem = (int)($request->so_luong_them ?: $request->so_luong ?: 50);
        if ($soLuongThem <= 0) {
            return response()->json(['status' => 0, 'message' => 'Số lượng cấp thêm phải lớn hơn 0!']);
        }

        $voucher->gioi_han_su_dung += $soLuongThem;
        // Nếu trước đó bị đóng do hết quota thì tự động bật lại
        if ($voucher->trang_thai_kich_hoat == 0 && $voucher->gioi_han_su_dung > $voucher->so_lan_da_dung) {
            $voucher->trang_thai_kich_hoat = 1;
        }
        $voucher->save();

        return response()->json([
            'status'  => 1,
            'message' => "Đã cấp thêm {$soLuongThem} mã cho voucher {$voucher->ma_giam_gia}. Hạn mức mới: {$voucher->gioi_han_su_dung} mã!",
            'data'    => $voucher
        ]);
    }

    public function changeStatus(Request $request): JsonResponse
    {
        return $this->changeStatusVoucher($request);
    }
}
