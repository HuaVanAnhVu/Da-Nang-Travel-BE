<?php

namespace App\Http\Controllers;

use App\Models\HoSoDoiTac;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

trait HasActiveDoiTac
{
    /**
     * Lấy thông tin hồ sơ đối tác đang đăng nhập
     */
    protected function getActiveDoiTac(Request $request): ?HoSoDoiTac
    {
        $user = Auth::guard('sanctum')->user();
        if (!$user) {
            $bearerToken = $request->bearerToken();
            if ($bearerToken) {
                $accessToken = PersonalAccessToken::findToken($bearerToken);
                if ($accessToken && $accessToken->tokenable) {
                    $user = $accessToken->tokenable;
                }
            }
        }

        if ($user) {
            // 1. Nếu là đối tác đăng nhập trực tiếp theo mã người đại diện
            if (isset($user->ma_nguoi_dung)) {
                $doiTac = HoSoDoiTac::where('ma_nguoi_dai_dien', $user->ma_nguoi_dung)
                    ->where('trang_thai_duyet', 'da_duyet')
                    ->where('trang_thai', 1)
                    ->first();
                if ($doiTac) {
                    return $doiTac;
                }
            }

            // 2. Nếu là Admin hoặc có chỉ định mã đối tác qua query/header
            $maDoiTacChiDinh = $request->query('ma_doi_tac') ?? $request->header('X-Doi-Tac-Id') ?? $request->input('ma_doi_tac');
            if ($maDoiTacChiDinh) {
                $doiTac = HoSoDoiTac::where('ma_doi_tac', $maDoiTacChiDinh)->first();
                if ($doiTac) {
                    return $doiTac;
                }
            }

            // 3. Fallback cho tài khoản Admin kiểm thử portal đối tác
            $isAdmin = ($user instanceof \App\Models\Admin) || in_array((string) ($user->ma_chuc_vu ?? ''), ['CV01', '1'], true);
            if ($isAdmin) {
                return HoSoDoiTac::where('trang_thai_duyet', 'da_duyet')
                    ->where('trang_thai', 1)
                    ->first() ?? HoSoDoiTac::first();
            }
        }

        // 4. Fallback nếu có ma_doi_tac truyền qua request (tiện kiểm thử / preview)
        $maDoiTacChiDinh = $request->query('ma_doi_tac') ?? $request->header('X-Doi-Tac-Id') ?? $request->input('ma_doi_tac');
        if ($maDoiTacChiDinh) {
            $doiTac = HoSoDoiTac::where('ma_doi_tac', $maDoiTacChiDinh)->first();
            if ($doiTac) {
                return $doiTac;
            }
        }

        // 5. Fallback đối tác đầu tiên nếu môi trường local
        if (app()->environment('local')) {
            return HoSoDoiTac::where('trang_thai_duyet', 'da_duyet')->where('trang_thai', 1)->first() ?? HoSoDoiTac::first();
        }

        return null;
    }

    /**
     * Trả về JSON phản hồi khi không có quyền đối tác
     */
    protected function unauthorizedPartnerResponse(): JsonResponse
    {
        return response()->json([
            'status'  => 0,
            'message' => 'Bạn không có quyền đối tác hoặc hồ sơ đối tác chưa được kích hoạt!',
        ], 200);
    }
}
