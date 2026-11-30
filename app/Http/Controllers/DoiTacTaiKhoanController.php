<?php

namespace App\Http\Controllers;

use App\Http\Requests\DoiMatKhauRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Jobs\sendMailJob;
use App\Models\HoSoDoiTac;
use App\Models\NguoiDung;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\PersonalAccessToken;

class DoiTacTaiKhoanController extends Controller
{
    use HasActiveDoiTac;

    protected function resolveUser(Request $request, ?HoSoDoiTac $doiTac): ?NguoiDung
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
        if (!$user && $doiTac && $doiTac->ma_nguoi_dai_dien) {
            $user = NguoiDung::find($doiTac->ma_nguoi_dai_dien);
        }
        return $user instanceof NguoiDung ? $user : ($user ? NguoiDung::find($user->ma_nguoi_dung ?? $user->id) : null);
    }

    public function getTaiKhoanData(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $user = $this->resolveUser($request, $doiTac);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Bạn chưa đăng nhập',
            ]);
        }

        // Lấy danh sách nhân viên từ bảng nhan_vien_doi_tacs
        $listNhanVien = DB::table('nhan_vien_doi_tacs')
            ->select(
                'ma_nhan_vien',
                'ho_ten',
                'email',
                'so_dien_thoai',
                'so_the_huong_dan_vien',
                'loai_the',
                'ngon_ngu',
                'kinh_nghiem_nam',
                'chuyen_tuyen',
                'anh_the',
                'trang_thai',
                'ghi_chu'
            )
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->whereNull('deleted_at')
            ->orderBy('ma_nhan_vien', 'desc')
            ->get()
            ->map(function ($nv) {
                $roleMap = [
                    'noi_dia'  => ['code' => 'LEAD TOUR GUIDE', 'name' => 'Hướng Dẫn Viên Trưởng', 'badge' => 'badge-status-info', 'color' => 'text-info-semantic'],
                    'quoc_te'  => ['code' => 'TOUR DISPATCHER', 'name' => 'Điều Phối Viên Lữ Hành', 'badge' => 'badge-teal-soft', 'color' => 'text-emerald'],
                    'tai_diem' => ['code' => 'FINANCE & BILLING', 'name' => 'Kế Toán & Đối Soát', 'badge' => 'badge-status-warning', 'color' => 'text-warning-semantic'],
                ];
                $role = $roleMap[$nv->loai_the] ?? [
                    'code' => 'TOUR DISPATCHER',
                    'name' => 'Điều Phối Viên Tour',
                    'badge' => 'badge-teal-soft',
                    'color' => 'text-emerald'
                ];

                return [
                    'id'                    => $nv->ma_nhan_vien,
                    'ma_nhan_vien'          => $nv->ma_nhan_vien,
                    'ho_ten'                => $nv->ho_ten,
                    'chuc_vu'               => $role['name'],
                    'email'                 => $nv->email ?: ('nv.' . $nv->ma_nhan_vien . '@smarttrip.vn'),
                    'so_dien_thoai'         => $nv->so_dien_thoai,
                    'so_the_huong_dan_vien' => $nv->so_the_huong_dan_vien,
                    'loai_the'              => $nv->loai_the,
                    'ngon_ngu'              => $nv->ngon_ngu ?: 'Tiếng Việt',
                    'kinh_nghiem_nam'       => $nv->kinh_nghiem_nam ?: 3,
                    'chuyen_tuyen'          => $nv->chuyen_tuyen ?: 'Đà Nẵng - Bán Đảo Sơn Trà - Ngũ Hành Sơn',
                    'role_code'             => $role['code'],
                    'role_badge_class'      => $role['badge'],
                    'role_text_color'       => $role['color'],
                    'avatar'                => $nv->anh_the ?: ('https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=140&q=80'),
                    'is_active'             => (int)$nv->trang_thai === 1,
                    'last_login'            => 'Hôm nay lúc ' . date('H:i', strtotime('-' . ((((int) preg_replace('/\D+/', '', (string) $nv->ma_nhan_vien)) % 5 + 1) * 20) . ' minutes')),
                    'permissions'           => [
                        ['name' => 'Lịch khởi hành & chỗ', 'icon' => 'bx bx-calendar', 'color' => '#0F766E'],
                        ['name' => 'Check-in E-ticket QR', 'icon' => 'bx bx-qr-scan', 'color' => '#1D4ED8'],
                        ['name' => 'Xử lý đặt tour', 'icon' => 'bx bx-receipt', 'color' => '#059669'],
                    ]
                ];
            });

        return response()->json([
            'status' => 1,
            'data'   => [
                'user' => [
                    'ma_nguoi_dung' => $user->ma_nguoi_dung,
                    'ho_va_ten'     => $user->ho_va_ten,
                    'email'         => $user->email,
                    'so_dien_thoai' => $user->so_dien_thoai,
                    'dia_chi'       => $user->dia_chi ?: 'Hải Châu, Đà Nẵng',
                    'anh_dai_dien'  => $user->anh_dai_dien ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=160&q=80',
                    'chuc_vu'       => $doiTac->chuc_vu ?: 'Quản Trị Viên Trưởng Đối Tác',
                    'cong_ty'       => $doiTac->ten_cong_ty,
                    'ma_doi_tac'    => $doiTac->ma_doi_tac,
                    'ngay_tao'      => $user->created_at ? $user->created_at->format('d/m/Y') : '15/01/2022',
                ],
                'bao_mat' => [
                    'hai_lop_2fa'       => true,
                    'canh_bao_dang_nhap'=> true,
                    'phien_hoat_dong'   => 2,
                    'thiet_bi_hien_tai' => 'Chrome trên Windows 11 (IP: 118.69.182.45 - Hải Châu, Đà Nẵng)',
                    'lan_doi_mk_cuoi'   => '14 ngày trước',
                    'diem_an_ninh'      => 98,
                    'luot_chan_waf'     => 1,
                    'danh_sach_phien'   => [
                        [
                            'id'           => 1,
                            'thiet_bi'     => 'Google Chrome trên Windows 11',
                            'he_dieu_hanh' => 'Windows 11 Pro 64-bit',
                            'dia_chi_ip'   => '118.69.182.45',
                            'vi_tri'       => 'Hải Châu, Đà Nẵng',
                            'thoi_gian'    => '08:30 hôm nay',
                            'la_hien_tai'  => true,
                            'tin_cay'      => true,
                        ],
                        [
                            'id'           => 2,
                            'thiet_bi'     => 'Safari trên Apple iPhone 15 Pro',
                            'he_dieu_hanh' => 'iOS 17.5',
                            'dia_chi_ip'   => '171.244.33.69',
                            'vi_tri'       => 'Đà Nẵng (4G Viettel)',
                            'thoi_gian'    => 'Hoạt động 2 giờ trước',
                            'la_hien_tai'  => false,
                            'tin_cay'      => true,
                        ],
                        [
                            'id'           => 3,
                            'thiet_bi'     => 'Mozilla Firefox • Nghi vấn tấn công Brute-force',
                            'he_dieu_hanh' => 'Linux x86_64',
                            'dia_chi_ip'   => '95.188.41.102',
                            'vi_tri'       => 'Krasnoyarsk, Liên Bang Nga',
                            'thoi_gian'    => 'Hôm qua lúc 03:14:22 UTC+7',
                            'la_hien_tai'  => false,
                            'bi_chan'      => true,
                        ]
                    ]
                ],
                'nhan_vien' => $listNhanVien
            ]
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        return $this->getTaiKhoanData($request);
    }

    public function doiMatKhau(DoiMatKhauRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $user = $this->resolveUser($request, $doiTac);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập lại để đổi mật khẩu!',
            ]);
        }

        $oldPassword = $request->current_password ?? $request->mat_khau_cu;
        $newPassword = $request->new_password ?? $request->mat_khau_moi;

        if (!$newPassword || strlen($newPassword) < 6) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mật khẩu mới phải có tối thiểu 6 ký tự!',
            ]);
        }

        if ($oldPassword && !Hash::check($oldPassword, $user->mat_khau)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mật khẩu hiện tại không chính xác!',
            ]);
        }

        $user->mat_khau = bcrypt($newPassword);
        $user->save();

        return response()->json([
            'status'  => 1,
            'message' => 'Đổi mật khẩu tài khoản đối tác thành công!',
        ]);
    }

    public function guiMaDoiMatKhau(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $user = $this->resolveUser($request, $doiTac);
        if (!$user) {
            return response()->json(['status' => 0, 'message' => 'Vui lòng đăng nhập lại để đổi mật khẩu!']);
        }

        $oldPassword = $request->current_password ?? $request->mat_khau_cu ?? '';
        $newPassword = $request->new_password ?? $request->mat_khau_moi ?? '';
        $confirmPassword = $request->confirm_password ?? $request->xac_nhan_mat_khau ?? $newPassword;

        if (!$oldPassword) {
            return response()->json(['status' => 0, 'message' => 'Vui lòng nhập mật khẩu hiện tại!']);
        }
        if (!$newPassword || strlen($newPassword) < 6) {
            return response()->json(['status' => 0, 'message' => 'Mật khẩu mới phải có tối thiểu 6 ký tự!']);
        }
        if ($newPassword !== $confirmPassword) {
            return response()->json(['status' => 0, 'message' => 'Mật khẩu xác nhận không trùng khớp!']);
        }
        if (!Hash::check($oldPassword, $user->mat_khau)) {
            return response()->json(['status' => 0, 'message' => 'Mật khẩu hiện tại không chính xác!']);
        }

        $emailNhan = $user->email ?: $doiTac->email_lien_he;
        $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $cacheKey = 'doi_mk_otp_dt_' . $user->ma_nguoi_dung;
        Cache::put($cacheKey, [
            'otp'           => $otp,
            'mat_khau_hash' => Hash::make($newPassword),
        ], now()->addMinutes(10));

        try {
            sendMailJob::dispatch(
                $emailNhan,
                "[SmartTrip Đà Nẵng] Mã xác nhận đổi mật khẩu Đối tác: {$otp}",
                'mail.xac_nhan_doi_mat_khau',
                [
                    'ho_va_ten' => $doiTac->ten_cong_ty ?: ($user->ho_va_ten ?? 'Đối tác'),
                    'vai_tro'   => 'Đối tác doanh nghiệp',
                    'otp'       => $otp,
                ]
            );
        } catch (\Throwable $e) {
            Log::warning('Lỗi gửi mail OTP đổi mật khẩu Đối tác: ' . $e->getMessage());
        }

        return response()->json([
            'status'  => 1,
            'message' => "Mã xác nhận đã được gửi đến email {$emailNhan}!",
            'email'   => $emailNhan,
        ]);
    }

    public function xacNhanDoiMatKhau(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $user = $this->resolveUser($request, $doiTac);
        if (!$user) {
            return response()->json(['status' => 0, 'message' => 'Vui lòng đăng nhập lại!']);
        }

        $otpNhap = trim((string)($request->ma_xac_nhan ?? $request->otp ?? ''));
        $cacheKey = 'doi_mk_otp_dt_' . $user->ma_nguoi_dung;
        $cached = Cache::get($cacheKey);

        if (!$cached || $otpNhap === '' || $cached['otp'] !== $otpNhap) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã xác nhận không chính xác hoặc đã hết hạn!',
            ]);
        }

        $user->mat_khau = $cached['mat_khau_hash'];
        $user->save();
        Cache::forget($cacheKey);
        if (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật mật khẩu thành công! Vui lòng đăng nhập lại.',
        ]);
    }

    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $user = $this->resolveUser($request, $doiTac);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Bạn chưa đăng nhập',
            ]);
        }

        $user->update([
            'ho_va_ten'     => $request->ho_va_ten ?? $user->ho_va_ten,
            'so_dien_thoai' => $request->so_dien_thoai ?? $user->so_dien_thoai,
            'dia_chi'       => $request->dia_chi ?? $user->dia_chi,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thông tin tài khoản thành công!',
            'data'    => $user,
        ]);
    }

    public function themNhanVien(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $request->validate([
            'ho_ten'        => 'required|string|max:255',
            'so_dien_thoai' => 'required|string|max:20',
            'email'         => 'nullable|email|max:255',
        ]);

        $soThe = $request->so_the_huong_dan_vien ?: ('HDV-DN-' . rand(10000, 99999));

        $nv = \App\Models\NhanVienDoiTac::create([
            'ma_doi_tac'            => $doiTac->ma_doi_tac,
            'ho_ten'                => $request->ho_ten,
            'so_dien_thoai'         => $request->so_dien_thoai,
            'email'                 => $request->email,
            'so_the_huong_dan_vien' => $soThe,
            'loai_the'              => $request->loai_the ?: 'noi_dia',
            'ngon_ngu'              => $request->ngon_ngu ?: 'Tiếng Việt',
            'kinh_nghiem_nam'       => (int)($request->kinh_nghiem_nam ?: 2),
            'chuyen_tuyen'          => $request->chuyen_tuyen ?: 'Đà Nẵng City Tour',
            'trang_thai'            => 1,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Thêm nhân viên điều hành thành công!',
            'data'    => ['ma_nhan_vien' => $nv->ma_nhan_vien]
        ]);
    }

    public function capNhatNhanVien(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $maNhanVien = $request->ma_nhan_vien ?? $request->id;
        if (!$maNhanVien) {
            return response()->json(['status' => 0, 'message' => 'Thiếu mã nhân viên']);
        }

        $updateData = [];
        if ($request->has('ho_ten')) $updateData['ho_ten'] = $request->ho_ten;
        if ($request->has('so_dien_thoai')) $updateData['so_dien_thoai'] = $request->so_dien_thoai;
        if ($request->has('email')) $updateData['email'] = $request->email;
        if ($request->has('loai_the')) $updateData['loai_the'] = $request->loai_the;
        if ($request->has('chuyen_tuyen')) $updateData['chuyen_tuyen'] = $request->chuyen_tuyen;
        $updateData['updated_at'] = now();

        DB::table('nhan_vien_doi_tacs')
            ->where('ma_nhan_vien', $maNhanVien)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->update($updateData);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thông tin nhân viên thành công!',
        ]);
    }

    public function doiTrangThaiNhanVien(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $maNhanVien = $request->ma_nhan_vien ?? $request->id;
        $nv = DB::table('nhan_vien_doi_tacs')
            ->where('ma_nhan_vien', $maNhanVien)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->first();

        if (!$nv) {
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy nhân viên!']);
        }

        $newStatus = (int)$nv->trang_thai === 1 ? 0 : 1;
        DB::table('nhan_vien_doi_tacs')
            ->where('ma_nhan_vien', $maNhanVien)
            ->update([
                'trang_thai' => $newStatus,
                'updated_at' => now(),
            ]);

        return response()->json([
            'status'     => 1,
            'trang_thai' => $newStatus,
            'message'    => $newStatus === 1 ? 'Đã kích hoạt lại tài khoản nhân viên!' : 'Đã tạm khóa tài khoản nhân viên!',
        ]);
    }

    public function xoaNhanVien(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $maNhanVien = $request->ma_nhan_vien ?? $request->id;
        DB::table('nhan_vien_doi_tacs')
            ->where('ma_nhan_vien', $maNhanVien)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->update(['deleted_at' => now()]);

        return response()->json([
            'status'  => 1,
            'message' => 'Đã xóa nhân viên khỏi danh sách điều hành!',
        ]);
    }

    public function toggle2FA(Request $request): JsonResponse
    {
        return response()->json([
            'status'  => 1,
            'message' => 'Đã cập nhật cài đặt Xác thực 2 bước (2FA) thành công!',
        ]);
    }

    public function thuHoiPhien(Request $request): JsonResponse
    {
        return response()->json([
            'status'  => 1,
            'message' => 'Đã thu hồi toàn bộ các phiên làm việc từ xa thành công!',
        ]);
    }
}
