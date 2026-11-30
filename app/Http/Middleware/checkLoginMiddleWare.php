<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Models\ChucVu;
use App\Models\ChucVuChucNang;
use App\Models\HoSoDoiTac;
use App\Models\NguoiDung;
use App\Models\PhanQuyen;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class checkLoginMiddleWare
{
    /**
     * Middleware kiểm tra đăng nhập và phân quyền RBAC dựa trên các Model chuẩn của hệ thống:
     * - Admin: bảng admins (ma_admin, ma_nguoi_dung, ma_chuc_vu, tinh_trang)
     * - NguoiDung: bảng nguoi_dungs (ma_nguoi_dung, trang_thai)
     * - HoSoDoiTac: bảng ho_so_doi_tacs (ma_doi_tac, ma_nguoi_dai_dien, trang_thai_duyet, trang_thai)
     * - ChucVu: bảng chuc_vus (ma_chuc_vu: int 1..10, ten_chuc_vu)
     * - ChucVuChucNang: bảng chuc_vu_chuc_nangs (ma_chuc_vu, ma_chuc_nang)
     * - PhanQuyen: bảng phan_quyens (ma_nguoi_dung, ma_chuc_vu, ma_chuc_nang)
     *
     * @param  mixed  ...$id_chuc_nang  ID chức năng phân quyền cần kiểm tra (1, 2, '6,1,11', ...)
     */
    public function handle(Request $request, Closure $next, ...$id_chuc_nang): Response
    {
        // 1. Xác thực người dùng qua Sanctum Guard
        $user = Auth::guard('sanctum')->user();

        // Dự phòng: Tự động resolve qua Bearer Token nếu Sanctum chưa gắn vào context
        if (! $user) {
            $bearerToken = $request->bearerToken();
            if ($bearerToken) {
                $accessToken = PersonalAccessToken::findToken($bearerToken);
                if ($accessToken && $accessToken->tokenable) {
                    $user = $accessToken->tokenable;
                }
            }
        }

        // 2. Chưa đăng nhập -> Trả về lỗi status = 0 theo quy chuẩn CODING_STYLE.md (HTTP 200)
        if (! $user) {
            return response()->json([
                'status' => 0,
                'message' => 'Bạn chưa đăng nhập',
                'messages' => 'Bạn chưa đăng nhập',
            ], 200);
        }

        // 3. Kiểm tra trạng thái hoạt động của tài khoản
        if ($user instanceof Admin && $user->tinh_trang === Admin::TRANG_THAI_TAM_TAT) {
            return response()->json([
                'status' => 0,
                'message' => 'Tài khoản quản trị viên của bạn đã bị tạm khóa. Vui lòng liên hệ ban quản trị!',
            ], 200);
        }

        if ($user instanceof NguoiDung && $user->trang_thai === NguoiDung::TRANG_THAI_TAM_TAT) {
            return response()->json([
                'status' => 0,
                'message' => 'Tài khoản của bạn đã bị tạm khóa. Vui lòng liên hệ ban quản trị!',
            ], 200);
        }

        // 4. Xác định mã chức vụ (ma_chuc_vu) theo cơ sở dữ liệu thực tế
        $maChucVu = null;
        if ($user instanceof Admin) {
            $maChucVu = $user->ma_chuc_vu !== null ? (string) $user->ma_chuc_vu : null;
        } elseif ($user instanceof NguoiDung) {
            // Tìm tài khoản Admin liên kết với người dùng này nếu có
            $adminLinked = Admin::where('ma_nguoi_dung', $user->ma_nguoi_dung)
                ->orWhere('email', $user->email)
                ->first();
            if ($adminLinked) {
                if ($adminLinked->tinh_trang === Admin::TRANG_THAI_TAM_TAT) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Tài khoản quản trị viên liên kết của bạn đã bị tạm khóa!',
                    ], 200);
                }
                $maChucVu = $adminLinked->ma_chuc_vu !== null ? (string) $adminLinked->ma_chuc_vu : null;
            } elseif (isset($user->id_chuc_vu) && $user->id_chuc_vu !== null) {
                $maChucVu = (string) $user->id_chuc_vu;
            } else {
                // Kiểm tra hồ sơ đối tác của người dùng
                $hoSoDoiTac = HoSoDoiTac::where('ma_nguoi_dai_dien', $user->ma_nguoi_dung)->first();
                if ($hoSoDoiTac) {
                    if ($hoSoDoiTac->trang_thai_duyet !== 'da_duyet' || (int) $hoSoDoiTac->trang_thai === 0) {
                        return response()->json([
                            'status' => 0,
                            'message' => 'Tài khoản đối tác chưa được phê duyệt hoặc đang bị tạm khóa',
                        ], 200);
                    }
                    $maChucVu = 'CV02'; // Chức vụ 'doi_tac' theo ChucVuSeeder
                }
            }
        } elseif (isset($user->ma_chuc_vu)) {
            $maChucVu = $user->ma_chuc_vu !== null ? (string) $user->ma_chuc_vu : null;
        }

        // 5. Chuẩn hóa danh sách mã chức năng yêu cầu (CN01..CN48 hoặc số legacy)
        $rawIds = [];
        foreach ($id_chuc_nang as $item) {
            if (is_string($item) && str_contains($item, ',')) {
                $rawIds = array_merge($rawIds, explode(',', $item));
            } elseif (is_array($item)) {
                $rawIds = array_merge($rawIds, $item);
            } elseif (! empty($item)) {
                $rawIds[] = $item;
            }
        }
        $requiredIds = [];
        foreach ($rawIds as $val) {
            $s = trim((string) $val);
            if ($s === '' || $s === '0') {
                continue;
            }
            if (ctype_digit($s)) {
                $requiredIds[] = 'CN' . str_pad($s, 2, '0', STR_PAD_LEFT);
                $requiredIds[] = $s;
            } else {
                $requiredIds[] = $s;
            }
        }
        $requiredIds = array_values(array_unique($requiredIds));

        $isAdminRole = in_array($maChucVu, ['CV01', '1', 1], true);
        $isPartnerRole = in_array($maChucVu, ['CV02', '2', 2], true);

        // 5.1. Kiểm tra bảo vệ route dành riêng cho Đối Tác (/api/doi-tac/*)
        $isPartnerRoute = $request->is('api/doi-tac*') || $request->is('doi-tac*');
        if ($isPartnerRoute) {
            // Cho phép cả Đối tác (CV02) và Admin (CV01) kiểm thử/quản trị portal
            $hasPartnerAccess = ($isPartnerRole || $isAdminRole || $user instanceof Admin);
            if (! $hasPartnerAccess && $user instanceof NguoiDung) {
                $doiTac = HoSoDoiTac::where('ma_nguoi_dai_dien', $user->ma_nguoi_dung)
                    ->where('trang_thai_duyet', 'da_duyet')
                    ->where('trang_thai', 1)
                    ->first();
                if ($doiTac) {
                    $hasPartnerAccess = true;
                }
            }

            if (! $hasPartnerAccess) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Bạn không có quyền đối tác hoặc hồ sơ đối tác chưa được kích hoạt!',
                ], 200);
            }
        }

        // Nếu route không yêu cầu mã chức năng cụ thể nào -> Chỉ cần đăng nhập hợp lệ là qua
        if (empty($requiredIds)) {
            return $next($request);
        }

        // 6. Kiểm tra quyền hạn RBAC dựa trên các Model
        $hasPermission = false;

        // Quản trị viên tối cao (CV01) có toàn quyền quản trị hệ thống
        if ($isAdminRole) {
            $hasPermission = true;
        }

        // 6.1. Kiểm tra quyền theo chức vụ qua Model ChucVuChucNang (Bảng RBAC chính của hệ thống)
        if (! $hasPermission && $maChucVu) {
            $hasPermission = ChucVuChucNang::where('ma_chuc_vu', $maChucVu)
                ->whereIn('ma_chuc_nang', $requiredIds)
                ->exists();
        }

        // 6.2. Kiểm tra bổ sung quyền trong bảng PhanQuyen nếu bảng ChucVuChucNang chưa có
        if (! $hasPermission && Schema::hasTable('phan_quyens')) {
            $maNguoiDung = $user->ma_nguoi_dung ?? (isset($user->ma_admin) ? $user->ma_admin : null);
            $query = PhanQuyen::whereIn('ma_chuc_nang', $requiredIds);

            if ($maChucVu && $maNguoiDung) {
                $query->where('ma_chuc_vu', $maChucVu)
                    ->where('ma_nguoi_dung', $maNguoiDung);
            } elseif ($maChucVu) {
                $query->where('ma_chuc_vu', $maChucVu);
            } elseif ($maNguoiDung) {
                $query->where('ma_nguoi_dung', $maNguoiDung);
            }

            $hasPermission = $query->exists();
        }

        // 7. Nếu không có quyền -> Trả về thông báo từ chối truy cập
        if (! $hasPermission) {
            return response()->json([
                'status' => 0,
                'message' => 'Bạn không có quyền thực hiện chức năng này',
            ], 200);
        }

        return $next($request);
    }
}
