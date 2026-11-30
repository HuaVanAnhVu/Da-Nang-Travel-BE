<?php

namespace App\Http\Controllers;

use App\Http\Requests\PhanHoiDanhGiaRequest;
use App\Models\DanhGia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DoiTacDanhGiaController extends Controller
{
    use HasActiveDoiTac;

    public function getDanhGiaData(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $maDoiTac = $doiTac->ma_doi_tac;

        $reviews = DanhGia::leftJoin('nguoi_dungs', 'danh_gias.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->join('tour_du_lichs', 'danh_gias.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->where('tour_du_lichs.ma_doi_tac', $maDoiTac)
            ->select(
                'danh_gias.ma_danh_gia',
                'danh_gias.ma_danh_gia as id',
                'danh_gias.so_sao',
                'danh_gias.so_sao as sao',
                'danh_gias.noi_dung',
                'danh_gias.ly_do_an as phan_hoi',
                'danh_gias.created_at',
                'danh_gias.created_at as ngay',
                'nguoi_dungs.ho_va_ten as ten_khach',
                'nguoi_dungs.ho_va_ten as khach',
                'nguoi_dungs.anh_dai_dien',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.ten_tour as tour'
            )
            ->orderBy('danh_gias.created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 1,
            'data'   => $reviews,
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        return $this->getDanhGiaData($request);
    }

    public function phanHoiDanhGia(PhanHoiDanhGiaRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->ma_danh_gia ?? $request->id;
        $danhGia = DanhGia::where('ma_danh_gia', $id)
            ->whereHas('tour', function ($q) use ($doiTac) {
                $q->where('ma_doi_tac', $doiTac->ma_doi_tac);
            })
            ->first();

        if (!$danhGia) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy đánh giá hoặc bạn không có quyền phản hồi đánh giá này!',
            ]);
        }

        $danhGia->ly_do_an = $request->phan_hoi ?? $request->noi_dung_phan_hoi ?? 'Cảm ơn quý khách đã tin tưởng trải nghiệm!';
        $danhGia->save();

        return response()->json([
            'status'  => 1,
            'message' => 'Đã gửi phản hồi đến du khách thành công!',
            'data'    => $danhGia,
        ]);
    }

    public function phanHoi(PhanHoiDanhGiaRequest $request): JsonResponse
    {
        return $this->phanHoiDanhGia($request);
    }
}
