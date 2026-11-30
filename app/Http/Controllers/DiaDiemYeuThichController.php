<?php

namespace App\Http\Controllers;

use App\Models\DanhGia;
use App\Models\DiaDiem;
use App\Models\DiaDiemYeuThich;
use App\Models\NguoiDung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;

class DiaDiemYeuThichController extends Controller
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
     * Lấy danh sách địa điểm yêu thích của khách hàng
     */
    public function getData(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để xem danh sách yêu thích.',
            ], 200);
        }

        $favorites = DiaDiemYeuThich::where('dia_diem_yeu_thichs.ma_nguoi_dung', $user->ma_nguoi_dung)
            ->join('dia_diems', 'dia_diem_yeu_thichs.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
            ->leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->leftJoin('xa_phuongs', 'dia_diems.ma_xa', '=', 'xa_phuongs.ma_xa')
            ->leftJoin('quan_huyens', 'xa_phuongs.ma_huyen', '=', 'quan_huyens.ma_huyen')
            ->whereNull('dia_diems.deleted_at')
            ->select(
                'dia_diems.ma_dia_diem as id',
                'dia_diems.ma_dia_diem',
                'dia_diems.ma_danh_muc',
                'dia_diems.ten_dia_diem as name',
                'dia_diems.hinh_anh',
                'dia_diems.dia_chi',
                'dia_diems.mo_ta as description',
                'dia_diems.kinh_do',
                'dia_diems.vi_do',
                'dia_diems.gia_tham_khao',
                'dia_diems.gio_mo_cua',
                'dia_diems.gio_dong_cua',
                'dia_diems.thoi_luong_tham_quan',
                'danh_muc_dia_diems.ten_danh_muc as category_name',
                'xa_phuongs.ten_xa',
                'quan_huyens.ma_huyen',
                'quan_huyens.ten_huyen',
                'dia_diem_yeu_thichs.created_at as saved_at'
            )
            ->orderBy('dia_diem_yeu_thichs.created_at', 'desc')
            ->get();

        $poiIds = $favorites->pluck('ma_dia_diem')->toArray();

        $ratingsMap = [];
        $tagsMap = [];
        if (!empty($poiIds)) {
            $ratingRows = DanhGia::whereIn('ma_dia_diem', $poiIds)
                ->where('trang_thai', 'hien_thi')
                ->selectRaw('ma_dia_diem, AVG(so_sao) as avg_star, COUNT(*) as total_rev')
                ->groupBy('ma_dia_diem')
                ->get();
            foreach ($ratingRows as $r) {
                $ratingsMap[$r->ma_dia_diem] = [
                    'avg'   => round((float)$r->avg_star, 1),
                    'count' => (int)$r->total_rev,
                ];
            }

            $tagRows = DB::table('dia_diem_thes')
                ->join('the_so_thichs', 'dia_diem_thes.ma_the', '=', 'the_so_thichs.ma_the')
                ->whereIn('dia_diem_thes.ma_dia_diem', $poiIds)
                ->select('dia_diem_thes.ma_dia_diem', 'the_so_thichs.ten_the')
                ->get();
            foreach ($tagRows as $tr) {
                $tagsMap[$tr->ma_dia_diem][] = '#' . str_replace(' ', '', $tr->ten_the);
            }
        }

        $formatted = $favorites->map(function ($item) use ($ratingsMap, $tagsMap) {
            $districtText = trim(($item->ten_xa ? $item->ten_xa . ', ' : '') . ($item->ten_huyen ?? 'Đà Nẵng'));
            $gia = (float)($item->gia_tham_khao ?? 0);
            $isFree = $gia <= 0;
            $ratingInfo = $ratingsMap[$item->ma_dia_diem] ?? ['avg' => 4.8, 'count' => 0];
            $tags = $tagsMap[$item->ma_dia_diem] ?? ['#' . str_replace(' ', '', $item->category_name ?? 'KhámPhá'), $isFree ? '#MiễnPhí' : '#ThamQuan'];

            $openStr = $item->gio_mo_cua ? substr($item->gio_mo_cua, 0, 5) : '07:00';
            $closeStr = $item->gio_dong_cua ? substr($item->gio_dong_cua, 0, 5) : '18:00';

            $poiId = (string)($item->ma_dia_diem ?? $item->id);

            return [
                'id'              => $poiId,
                'ma_dia_diem'     => $poiId,
                'ma_danh_muc'     => $item->ma_danh_muc,
                'ma_huyen'        => $item->ma_huyen,
                'ten_huyen'       => $item->ten_huyen ?: 'Đà Nẵng',
                'name'            => $item->name,
                'image'           => $item->hinh_anh ?: 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=700&auto=format&fit=crop&q=80',
                'district'        => $districtText,
                'dia_chi'         => $item->dia_chi,
                'rating'          => number_format($ratingInfo['avg'], 1),
                'review_count'    => $ratingInfo['count'],
                'description'     => $item->description ?: 'Điểm tham quan nổi bật tại thành phố Đà Nẵng.',
                'gia_tham_khao'   => $gia,
                'priceBadgeText'  => $isFree ? 'MIỄN PHÍ' : number_format($gia, 0, ',', '.') . 'đ',
                'ticketPrice'     => $isFree ? 'Vé: Miễn phí (0đ)' : 'Vé: ' . number_format($gia, 0, ',', '.') . 'đ',
                'hours'           => $openStr . ' – ' . $closeStr,
                'thoi_luong'      => (int)($item->thoi_luong_tham_quan ?? 60),
                'category'        => $item->category_name ?? 'Khám phá',
                'tags'            => array_slice($tags, 0, 3),
                'lat'             => (float)$item->vi_do,
                'lng'             => (float)$item->kinh_do,
                'saved_at'        => $item->saved_at ? date('d/m/Y', strtotime($item->saved_at)) : '',
            ];
        });

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy danh sách yêu thích thành công.',
            'data'    => $formatted,
            'total'   => $formatted->count(),
        ], 200);
    }

    /**
     * Bật / Tắt trạng thái yêu thích của 1 địa điểm
     */
    public function toggle(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để lưu địa điểm yêu thích.',
            ], 200);
        }

        $maDiaDiem = $request->ma_dia_diem ?? $request->id;
        if (!$maDiaDiem) {
            return response()->json([
                'status'  => 0,
                'message' => 'Thiếu thông tin mã địa điểm.',
            ], 200);
        }

        $diaDiem = DiaDiem::find($maDiaDiem);
        if (!$diaDiem) {
            return response()->json([
                'status'  => 0,
                'message' => 'Địa điểm không tồn tại trên hệ thống.',
            ], 200);
        }

        $deleted = DiaDiemYeuThich::where('ma_nguoi_dung', $user->ma_nguoi_dung)
            ->where('ma_dia_diem', $maDiaDiem)
            ->delete();

        if ($deleted > 0) {
            return response()->json([
                'status'       => 1,
                'is_favorited' => false,
                'message'      => 'Đã bỏ lưu "' . $diaDiem->ten_dia_diem . '" khỏi danh sách yêu thích.',
            ], 200);
        }

        DiaDiemYeuThich::create([
            'ma_nguoi_dung' => $user->ma_nguoi_dung,
            'ma_dia_diem'   => $maDiaDiem,
        ]);

        return response()->json([
            'status'       => 1,
            'is_favorited' => true,
            'message'      => 'Đã lưu "' . $diaDiem->ten_dia_diem . '" vào danh sách yêu thích!',
        ], 200);
    }

    /**
     * Xóa 1 địa điểm khỏi danh sách yêu thích
     */
    public function destroy(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập.',
            ], 200);
        }

        $maDiaDiem = $request->ma_dia_diem ?? $request->id;
        DiaDiemYeuThich::where('ma_nguoi_dung', $user->ma_nguoi_dung)
            ->where('ma_dia_diem', $maDiaDiem)
            ->delete();

        return response()->json([
            'status'  => 1,
            'message' => 'Đã xóa khỏi danh sách yêu thích thành công.',
        ], 200);
    }
}
