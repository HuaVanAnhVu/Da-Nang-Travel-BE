<?php

namespace App\Http\Controllers;

use App\Models\DanhGia;
use App\Models\DatTour;
use App\Models\DiaDiemYeuThich;
use App\Models\LichTrinh;
use App\Models\NguoiDung;
use App\Models\SoThichDuKhach;
use App\Models\TheSoThich;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class SoThichDuKhachController extends Controller
{
    protected function resolveKhachHang(Request $request): ?NguoiDung
    {
        $user = Auth::guard('sanctum')->user();
        if (!$user) {
            $token = $request->bearerToken();
            if ($token) {
                $accessToken = PersonalAccessToken::findToken($token);
                if ($accessToken && $accessToken->tokenable) {
                    $user = $accessToken->tokenable;
                }
            }
        }
        if ($user instanceof NguoiDung) {
            return $user;
        }
        if ($user) {
            return NguoiDung::find($user->ma_nguoi_dung ?? $user->id);
        }
        return null;
    }

    /**
     * Lấy toàn bộ thẻ sở thích, ma trận sở thích và thống kê hồ sơ khách hàng
     */
    public function getData(Request $request)
    {
        $user = $this->resolveKhachHang($request);

        $allTags = TheSoThich::select('ma_the', 'ten_the', 'nhom_the', 'mo_ta')
            ->orderBy('ma_the', 'asc')
            ->get();

        $userPreferences = [];
        $latestPrefUpdate = null;
        $stats = [
            'lich_trinh_count' => 0,
            'yeu_thich_count'  => 0,
            'dat_tour_count'   => 0,
            'danh_gia_count'   => 0,
        ];

        if ($user) {
            $prefRows = SoThichDuKhach::where('ma_nguoi_dung', $user->ma_nguoi_dung)->get();
            foreach ($prefRows as $row) {
                $userPreferences[$row->ma_the] = (int)$row->muc_do_uu_tien;
                if (!$latestPrefUpdate || ($row->updated_at && $row->updated_at->gt($latestPrefUpdate))) {
                    $latestPrefUpdate = $row->updated_at;
                }
            }

            $stats = [
                'lich_trinh_count' => LichTrinh::where('ma_nguoi_dung', $user->ma_nguoi_dung)->count(),
                'yeu_thich_count'  => DiaDiemYeuThich::where('ma_nguoi_dung', $user->ma_nguoi_dung)->count(),
                'dat_tour_count'   => DatTour::where('ma_nguoi_dung', $user->ma_nguoi_dung)->count(),
                'danh_gia_count'   => DanhGia::where('ma_nguoi_dung', $user->ma_nguoi_dung)->count(),
            ];
        }

        $tagsData = $allTags->map(function ($tag) use ($userPreferences) {
            return [
                'ma_the'         => $tag->ma_the,
                'ten_the'        => $tag->ten_the,
                'nhom_the'       => $tag->nhom_the ?: 'hoat_dong',
                'mo_ta'          => $tag->mo_ta,
                'muc_do_uu_tien' => isset($userPreferences[$tag->ma_the]) ? (int)$userPreferences[$tag->ma_the] : 3,
            ];
        });

        $grouped = $tagsData->groupBy('nhom_the');

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy dữ liệu sở thích thành công.',
            'data'    => [
                'tags'         => $tagsData,
                'grouped'      => $grouped,
                'stats'        => $stats,
                'last_updated' => $latestPrefUpdate ? $latestPrefUpdate->format('d/m/Y H:i') : 'Chưa cập nhật',
                'user'         => $user ? [
                    'ma_nguoi_dung' => $user->ma_nguoi_dung,
                    'ho_va_ten'     => $user->ho_va_ten,
                    'email'         => $user->email,
                    'so_dien_thoai' => $user->so_dien_thoai,
                    'anh_dai_dien'  => $user->anh_dai_dien,
                    'dia_chi'       => $user->dia_chi,
                    'ngay_sinh'     => $user->ngay_sinh,
                ] : null,
            ],
        ], 200);
    }

    /**
     * Lưu / Cập nhật ma trận hồ sơ sở thích du khách
     */
    public function luuSoThich(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để lưu sở thích cá nhân.',
            ], 200);
        }

        $preferences = $request->so_thich ?? $request->preferences ?? [];
        if (!is_array($preferences)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Dữ liệu sở thích không đúng định dạng.',
            ], 200);
        }

        $validTagIds = TheSoThich::pluck('ma_the')->toArray();

        foreach ($preferences as $item) {
            $maThe = isset($item['ma_the']) ? (string)$item['ma_the'] : null;
            $score = isset($item['muc_do_uu_tien']) ? (int)$item['muc_do_uu_tien'] : 3;

            if ($maThe && in_array($maThe, $validTagIds, true)) {
                SoThichDuKhach::where('ma_nguoi_dung', $user->ma_nguoi_dung)
                    ->where('ma_the', $maThe)
                    ->delete();

                SoThichDuKhach::create([
                    'ma_nguoi_dung'  => $user->ma_nguoi_dung,
                    'ma_the'         => $maThe,
                    'muc_do_uu_tien' => max(1, min(5, $score)),
                ]);
            }
        }

        if ($request->has('ho_va_ten') || $request->has('so_dien_thoai') || $request->has('dia_chi')) {
            $user->update([
                'ho_va_ten'     => $request->ho_va_ten ?? $user->ho_va_ten,
                'so_dien_thoai' => $request->so_dien_thoai ?? $user->so_dien_thoai,
                'dia_chi'       => $request->dia_chi ?? $user->dia_chi,
            ]);
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đã cập nhật hồ sơ sở thích du lịch thành công!',
        ], 200);
    }
}
