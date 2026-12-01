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
            // Chỉ cho phép tài khoản người đại diện đối tác đã được duyệt và đang hoạt động
            if (isset($user->ma_nguoi_dung)) {
                $doiTac = HoSoDoiTac::where('ma_nguoi_dai_dien', $user->ma_nguoi_dung)
                    ->where('trang_thai_duyet', 'da_duyet')
                    ->where('trang_thai', 1)
                    ->first();
                if ($doiTac) {
                    return $doiTac;
                }
            }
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
