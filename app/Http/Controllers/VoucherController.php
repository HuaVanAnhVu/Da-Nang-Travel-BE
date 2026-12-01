<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\HoSoDoiTac;
use App\Http\Requests\ThemMoiVoucherRequest;
use App\Http\Requests\UpdateVoucherRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoucherController extends Controller
{
    /**
     * Lấy danh sách voucher kèm thông tin đối tác
     */
    public function getData()
    {
        $vouchers = Voucher::select(
                'ma_voucher',
                'nguoi_tao_id',
                'ma_doi_tac',
                'ma_giam_gia',
                'loai_giam_gia',
                'gia_tri_giam',
                'gia_tri_don_toi_thieu',
                'giam_toi_da',
                'ngay_bat_dau',
                'ngay_ket_thuc',
                'gioi_han_su_dung',
                'so_lan_da_dung',
                'trang_thai_kich_hoat',
                'created_at'
            )
            ->orderBy('created_at', 'desc')
            ->get();

        $doiTacMap = HoSoDoiTac::select('ma_doi_tac', 'ten_cong_ty')
            ->get()
            ->keyBy('ma_doi_tac');

        $vouchers->transform(function ($v) use ($doiTacMap) {
            $v->doi_tac = $v->ma_doi_tac ? ($doiTacMap->get($v->ma_doi_tac) ?: null) : null;
            return $v;
        });

        // Lấy danh sách đối tác đang hoạt động để phục vụ form tạo/sửa
        $doiTacs = HoSoDoiTac::select('ma_doi_tac', 'ten_cong_ty')
            ->where('trang_thai_duyet', 'da_duyet')
            ->orWhereNull('trang_thai_duyet')
            ->get();

        return response()->json([
            'status'   => true,
            'data'     => $vouchers,
            'doi_tacs' => $doiTacs,
        ]);
    }

    /**
     * Tạo mới voucher
     */
    public function store(ThemMoiVoucherRequest $request)
    {
        $adminId = Auth::id() ?? 'ND01';

        $voucher = Voucher::create([
            'nguoi_tao_id'          => $adminId,
            'ma_doi_tac'            => !empty($request->ma_doi_tac) ? $request->ma_doi_tac : null,
            'ma_giam_gia'           => strtoupper(trim($request->ma_giam_gia)),
            'loai_giam_gia'         => $request->loai_giam_gia,
            'gia_tri_giam'          => $request->gia_tri_giam,
            'gia_tri_don_toi_thieu' => $request->gia_tri_don_toi_thieu ?? 0,
            'giam_toi_da'           => $request->giam_toi_da ?? null,
            'ngay_bat_dau'          => $request->ngay_bat_dau ?? now(),
            'ngay_ket_thuc'         => $request->ngay_ket_thuc ?? now()->addDays(30),
            'gioi_han_su_dung'      => $request->gioi_han_su_dung ?? 100,
            'so_lan_da_dung'        => 0,
            'trang_thai_kich_hoat'  => $request->has('trang_thai_kich_hoat') ? (bool)$request->trang_thai_kich_hoat : true,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Tạo mới và phát hành mã voucher thành công!',
            'data'    => $voucher,
        ]);
    }

    public function create(ThemMoiVoucherRequest $request)
    {
        return $this->store($request);
    }

    /**
     * Cập nhật thông tin voucher
     */
    public function update(UpdateVoucherRequest $request)
    {
        $voucher = null;
        if ($request->has('ma_voucher')) {
            $voucher = Voucher::find($request->ma_voucher);
        }
        if (!$voucher && $request->has('id')) {
            $voucher = Voucher::find($request->id);
        }
        if (!$voucher && $request->has('ma_giam_gia')) {
            $voucher = Voucher::where('ma_giam_gia', $request->ma_giam_gia)->first();
        }

        if (!$voucher) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy voucher để cập nhật!',
            ]);
        }

        $voucher->update([
            'ma_giam_gia'           => strtoupper(trim($request->ma_giam_gia ?? $voucher->ma_giam_gia)),
            'ma_doi_tac'            => $request->has('ma_doi_tac') ? ($request->ma_doi_tac ?: null) : $voucher->ma_doi_tac,
            'loai_giam_gia'         => $request->loai_giam_gia ?? $voucher->loai_giam_gia,
            'gia_tri_giam'          => $request->gia_tri_giam ?? $voucher->gia_tri_giam,
            'gia_tri_don_toi_thieu' => $request->has('gia_tri_don_toi_thieu') ? ($request->gia_tri_don_toi_thieu ?? 0) : $voucher->gia_tri_don_toi_thieu,
            'giam_toi_da'           => $request->has('giam_toi_da') ? $request->giam_toi_da : $voucher->giam_toi_da,
            'gioi_han_su_dung'      => $request->gioi_han_su_dung ?? $voucher->gioi_han_su_dung,
            'ngay_bat_dau'          => $request->ngay_bat_dau ?? $voucher->ngay_bat_dau,
            'ngay_ket_thuc'         => $request->ngay_ket_thuc ?? $voucher->ngay_ket_thuc,
            'trang_thai_kich_hoat'  => $request->has('trang_thai_kich_hoat') ? (bool)$request->trang_thai_kich_hoat : $voucher->trang_thai_kich_hoat,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Cập nhật voucher thành công!',
            'data'    => $voucher,
        ]);
    }

    /**
     * Bật/tắt trạng thái kích hoạt voucher
     */
    public function changeStatus(Request $request)
    {
        $voucher = null;
        if ($request->has('ma_voucher')) {
            $voucher = Voucher::find($request->ma_voucher);
        } elseif ($request->has('id')) {
            $voucher = Voucher::find($request->id);
        } elseif ($request->has('ma_giam_gia')) {
            $voucher = Voucher::where('ma_giam_gia', $request->ma_giam_gia)->first();
        }

        if ($voucher) {
            $voucher->trang_thai_kich_hoat = !$voucher->trang_thai_kich_hoat;
            $voucher->save();

            $statusText = $voucher->trang_thai_kich_hoat ? 'Kích hoạt' : 'Tạm dừng';

            return response()->json([
                'status'               => true,
                'trang_thai_kich_hoat' => $voucher->trang_thai_kich_hoat,
                'message'              => "Đã {$statusText} voucher '{$voucher->ma_giam_gia}' thành công!",
            ]);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Không tìm thấy voucher!',
        ]);
    }

    /**
     * Xóa voucher (Soft delete)
     */
    public function destroy(Request $request)
    {
        $voucher = null;
        if ($request->has('ma_voucher')) {
            $voucher = Voucher::find($request->ma_voucher);
        } elseif ($request->has('id')) {
            $voucher = Voucher::find($request->id);
        } elseif ($request->has('ma_giam_gia')) {
            $voucher = Voucher::where('ma_giam_gia', $request->ma_giam_gia)->first();
        }

        if ($voucher) {
            $code = $voucher->ma_giam_gia;
            $voucher->delete();
            return response()->json([
                'status'  => true,
                'message' => "Đã xóa voucher '{$code}' thành công!",
            ]);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Không tìm thấy voucher để xóa!',
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }
}
