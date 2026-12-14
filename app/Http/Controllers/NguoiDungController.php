<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiNguoiDungRequest;
use App\Http\Requests\UpdateNguoiDungRequest;
use App\Http\Requests\DangKyRequest;
use App\Http\Requests\DangNhapRequest;
use App\Jobs\sendMailJob;
use App\Models\NguoiDung;
use App\Models\Admin;
use App\Models\HoSoDoiTac;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class NguoiDungController extends Controller
{
    /**
     * Lấy danh sách toàn bộ người dùng (kèm thống kê chi tiêu xếp hạng thành viên)
     */
    public function getData()
    {
        $datTourStats = DB::table('dat_tours')
            ->select(
                'ma_nguoi_dung',
                DB::raw('COALESCE(SUM(thanh_tien), 0) as tong_chi_tieu'),
                DB::raw('COUNT(ma_dat_tour) as so_don_dat')
            )
            ->where(function ($q) {
                $q->whereNull('ngay_huy')
                  ->where('trang_thai', '<>', 'da_huy');
            })
            ->groupBy('ma_nguoi_dung');

        $data = NguoiDung::leftJoinSub($datTourStats, 'stats', function ($join) {
                $join->on('nguoi_dungs.ma_nguoi_dung', '=', 'stats.ma_nguoi_dung');
            })
            ->select(
                'nguoi_dungs.ma_nguoi_dung as id',
                'nguoi_dungs.ma_nguoi_dung',
                'nguoi_dungs.ho_va_ten',
                'nguoi_dungs.ho_va_ten as ho_ten',
                'nguoi_dungs.email',
                'nguoi_dungs.so_dien_thoai',
                'nguoi_dungs.dia_chi',
                'nguoi_dungs.ngay_sinh',
                'nguoi_dungs.anh_dai_dien',
                'nguoi_dungs.is_kich_hoat',
                'nguoi_dungs.is_kich_hoat as is_xac_thuc',
                'nguoi_dungs.trang_thai',
                'nguoi_dungs.created_at',
                'nguoi_dungs.updated_at',
                DB::raw('COALESCE(stats.tong_chi_tieu, 0) as tong_chi_tieu'),
                DB::raw('COALESCE(stats.so_don_dat, 0) as so_don_dat')
            )
            ->orderBy('nguoi_dungs.ma_nguoi_dung', 'asc')
            ->get();

        // Lấy danh sách ID và email của Admin và Đối tác để phân định vai trò chính xác
        $adminUserIds = Admin::whereNotNull('ma_nguoi_dung')->pluck('ma_nguoi_dung')->toArray();
        $adminEmails  = Admin::whereNotNull('email')->pluck('email')->map(fn($e) => strtolower(trim($e)))->toArray();

        $partnerUserIds = HoSoDoiTac::whereNotNull('ma_nguoi_dai_dien')->pluck('ma_nguoi_dai_dien')->toArray();
        $partnerEmails  = HoSoDoiTac::whereNotNull('email_lien_he')->pluck('email_lien_he')->map(fn($e) => strtolower(trim($e)))->toArray();

        $data->transform(function ($item) use ($adminUserIds, $adminEmails, $partnerUserIds, $partnerEmails) {
            $spent = (float) $item->tong_chi_tieu;
            $item->tong_chi_tieu = $spent;
            $item->so_don_dat = (int) $item->so_don_dat;

            // Phân loại vai trò theo database
            $emailLower = strtolower(trim((string)$item->email));
            $isAdm = in_array($item->ma_nguoi_dung, $adminUserIds) || in_array($emailLower, $adminEmails);
            $isPartner = in_array($item->ma_nguoi_dung, $partnerUserIds) || in_array($emailLower, $partnerEmails);

            if ($isAdm) {
                $item->vai_tro_he_thong = 'admin';
                $item->ten_chuc_vu      = 'ADMIN';
                $item->ten_vai_tro      = 'ADMIN';
            } elseif ($isPartner) {
                $item->vai_tro_he_thong = 'doi_tac';
                $item->ten_chuc_vu      = 'Đại diện của đối tác';
                $item->ten_vai_tro      = 'Đại diện của đối tác';
            } else {
                $item->vai_tro_he_thong = 'du_khach';
                $item->ten_chuc_vu      = 'Du khách';
                $item->ten_vai_tro      = 'Du khách';
            }

            // Xếp hạng thành viên dựa trên tổng chi tiêu tích lũy thực tế
            if ($spent >= 30000000) {
                $item->hang_thanh_vien = 'diamond';
                $item->ten_hang = 'Kim Cương';
                $item->icon_hang = 'bx bxs-diamond';
                $item->color_hang = '#6D28D9';
                $item->bg_hang = '#EDE9FE';
                $item->border_hang = '#DDD6FE';
                $item->mo_ta_hang = 'Chi tiêu ≥ 30.000.000đ';
            } elseif ($spent >= 10000000) {
                $item->hang_thanh_vien = 'gold';
                $item->ten_hang = 'Vàng';
                $item->icon_hang = 'bx bxs-crown';
                $item->color_hang = '#B45309';
                $item->bg_hang = '#FEF3C7';
                $item->border_hang = '#FDE68A';
                $item->mo_ta_hang = 'Chi tiêu 10.000.000đ - 30.000.000đ';
            } elseif ($spent >= 2000000) {
                $item->hang_thanh_vien = 'silver';
                $item->ten_hang = 'Bạc';
                $item->icon_hang = 'bx bxs-medal';
                $item->color_hang = '#475569';
                $item->bg_hang = '#F1F5F9';
                $item->border_hang = '#CBD5E1';
                $item->mo_ta_hang = 'Chi tiêu 2.000.000đ - 10.000.000đ';
            } else {
                $item->hang_thanh_vien = 'bronze';
                $item->ten_hang = 'Đồng';
                $item->icon_hang = 'bx bx-award';
                $item->color_hang = '#C2410C';
                $item->bg_hang = '#FFEDD5';
                $item->border_hang = '#FED7AA';
                $item->mo_ta_hang = 'Chi tiêu dưới 2.000.000đ';
            }

            return $item;
        });

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy dữ liệu người dùng thành công',
            'data'    => $data
        ]);
    }

    /**
     * Lấy danh sách người dùng đang hoạt động (dùng cho Select box)
     */
    public function getSelect()
    {
        $data = NguoiDung::select(
                'ma_nguoi_dung as id',
                'ma_nguoi_dung',
                'ho_va_ten',
                'email'
            )
            ->where('trang_thai', 1)
            ->orderBy('ho_va_ten', 'asc')
            ->get();

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy danh sách người dùng thành công',
            'data'    => $data
        ]);
    }

    /**
     * Thêm mới người dùng từ trang quản trị
     */
    public function create(ThemMoiNguoiDungRequest $request)
    {
        $hoTen = $request->ho_va_ten ?? $request->ho_ten;
        $otp = (string) random_int(10000000, 99999999);
        $user = NguoiDung::create([
            'ho_va_ten'     => $hoTen,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi'       => $request->dia_chi,
            'ngay_sinh'     => $request->ngay_sinh,
            'mat_khau'      => Hash::make($request->mat_khau),
            'anh_dai_dien'  => $request->anh_dai_dien,
            'trang_thai'    => $request->filled('trang_thai') ? (int)$request->trang_thai : 1,
            'is_kich_hoat'  => 0, // Mặc định chưa kích hoạt khi Admin tạo mới
            'ma_xac_thuc'   => $otp,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo người dùng thành công!',
            'data'    => $user
        ], 200);
    }

    public function store(ThemMoiNguoiDungRequest $request)
    {
        return $this->create($request);
    }

    /**
     * Cập nhật thông tin người dùng
     */
    public function capNhat(UpdateNguoiDungRequest $request)
    {
        $id = $request->id ?? $request->ma_nguoi_dung;
        $user = NguoiDung::find($id);

        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Người dùng không tồn tại!',
            ], 200);
        }

        $hoTen = $request->ho_va_ten ?? $request->ho_ten;
        $updateData = [
            'ho_va_ten'     => $hoTen,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi'       => $request->dia_chi,
            'ngay_sinh'     => $request->ngay_sinh,
        ];

        if ($request->has('trang_thai')) {
            $newStatus = (int)$request->trang_thai;
            $updateData['trang_thai'] = $newStatus;

            // Đồng bộ trạng thái sang bảng admins & ho_so_doi_tacs
            Admin::where('ma_nguoi_dung', $user->ma_nguoi_dung)
                ->orWhere('email', $user->email)
                ->update(['tinh_trang' => $newStatus]);

            HoSoDoiTac::where('ma_nguoi_dai_dien', $user->ma_nguoi_dung)
                ->orWhere('email_lien_he', $user->email)
                ->update(['trang_thai' => $newStatus]);
        }

        if ($request->has('is_kich_hoat')) {
            $updateData['is_kich_hoat'] = (int)$request->is_kich_hoat;
        } elseif ($request->has('is_xac_thuc')) {
            $updateData['is_kich_hoat'] = (int)$request->is_xac_thuc;
        }

        if ($request->hasFile('anh_dai_dien')) {
            $file = $request->file('anh_dai_dien');
            $uploadDir = public_path('uploads/avatars');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $fileName = 'avatar_' . $user->ma_nguoi_dung . '_' . time() . '_' . Str::random(6) . '.' . $ext;
            $file->move($uploadDir, $fileName);

            $this->xoaAnhDaiDienCu($user->anh_dai_dien);
            $updateData['anh_dai_dien'] = $request->getSchemeAndHttpHost() . '/uploads/avatars/' . $fileName;
        } elseif ($request->boolean('xoa_anh_dai_dien')) {
            $this->xoaAnhDaiDienCu($user->anh_dai_dien);
            $updateData['anh_dai_dien'] = null;
        } elseif ($request->filled('anh_dai_dien')) {
            $anhMoi = trim((string) $request->anh_dai_dien);
            if ($anhMoi !== $user->anh_dai_dien) {
                $this->xoaAnhDaiDienCu($user->anh_dai_dien);
            }
            $updateData['anh_dai_dien'] = $anhMoi;
        }

        if ($request->filled('mat_khau')) {
            $updateData['mat_khau'] = Hash::make($request->mat_khau);
        }

        $user->update($updateData);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật người dùng thành công',
            'data'    => $user->fresh(),
        ], 200);
    }

    /**
     * Xóa tệp ảnh đại diện cục bộ cũ trong public/uploads/avatars nếu tồn tại
     */
    private function xoaAnhDaiDienCu(?string $duongDanAnh): void
    {
        if (!$duongDanAnh) {
            return;
        }

        $path = parse_url($duongDanAnh, PHP_URL_PATH) ?: $duongDanAnh;
        $prefix = '/uploads/avatars/';
        if (!str_contains($path, $prefix)) {
            return;
        }

        $tenTep = basename($path);
        if (!$tenTep) {
            return;
        }

        $duongDanThucTe = public_path('uploads/avatars' . DIRECTORY_SEPARATOR . $tenTep);
        if (is_file($duongDanThucTe)) {
            @unlink($duongDanThucTe);
        }
    }

    public function update(UpdateNguoiDungRequest $request)
    {
        return $this->capNhat($request);
    }

    /**
     * Xóa vĩnh viễn người dùng khỏi cơ sở dữ liệu (Hard Delete)
     */
    public function destroy(Request $request)
    {
        $id = $request->id ?? $request->ma_nguoi_dung;
        $user = NguoiDung::withTrashed()->find($id);

        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Người dùng không tồn tại hoặc đã bị xóa!',
            ], 200);
        }

        // Xóa token đăng nhập liên quan nếu có
        try {
            $user->tokens()->delete();
        } catch (\Throwable $e) {
            // Bỏ qua nếu bảng token không có
        }

        // Xóa tệp ảnh đại diện vật lý trên ổ đĩa
        if ($user->anh_dai_dien) {
            $this->xoaAnhDaiDienCu($user->anh_dai_dien);
        }

        // Xóa vĩnh viễn khỏi database (biến mất hoàn toàn trong Navicat)
        $user->forceDelete();

        return response()->json([
            'status'  => 1,
            'message' => 'Xóa vĩnh viễn người dùng thành công!'
        ], 200);
    }

    /**
     * Bật / tắt trạng thái hoạt động của người dùng (1 <-> 0)
     */
    public function doiTrangThai(Request $request)
    {
        $id = $request->id ?? $request->ma_nguoi_dung;
        $nguoiDung = NguoiDung::find($id);

        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy người dùng!',
            ], 200);
        }

        // Không cho phép tạm dừng tài khoản Quản trị viên tối cao
        if (in_array((string) $nguoiDung->ma_nguoi_dung, ['ND01', '1'], true) || strtolower(trim((string)$nguoiDung->email)) === 'admin@gmail.com') {
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể tạm khóa tài khoản Quản trị viên tối cao!',
            ], 200);
        }

        $currentStatus = ((int) $nguoiDung->trang_thai === 1) ? 1 : 0;
        $newStatus = $currentStatus === 1 ? 0 : 1;
        $nguoiDung->trang_thai = $newStatus;
        $nguoiDung->save();

        // Đồng bộ trạng thái sang bảng admins nếu người dùng này là Admin
        Admin::where('ma_nguoi_dung', $nguoiDung->ma_nguoi_dung)
            ->orWhere('email', $nguoiDung->email)
            ->update(['tinh_trang' => $newStatus]);

        // Đồng bộ trạng thái sang bảng ho_so_doi_tacs nếu người dùng này là đại diện đối tác
        HoSoDoiTac::where('ma_nguoi_dai_dien', $nguoiDung->ma_nguoi_dung)
            ->orWhere('email_lien_he', $nguoiDung->email)
            ->update(['trang_thai' => $newStatus]);

        return response()->json([
            'status'  => 1,
            'message' => 'Đổi trạng thái thành công'
        ], 200);
    }

    public function changeStatus(Request $request)
    {
        return $this->doiTrangThai($request);
    }

    /**
     * Gửi email OTP an toàn và trả về true nếu gửi thành công, false nếu SMTP lỗi/timeout.
     */
    private function guiEmailAnToan(string $email, string $subject, string $view, array $dataMail): bool
    {
        try {
            sendMailJob::dispatchSync($email, $subject, $view, $dataMail);
            return true;
        } catch (\Throwable $e) {
            Log::error("Lỗi gửi mail [{$view}] tới {$email}: " . $e->getMessage());
            return false;
        }
    }

    // ─── ĐĂNG KÝ ─────────────────────────────────────────────────
    public function dangKy(DangKyRequest $request)
    {
        $data  = $request->validated();
        $email = mb_strtolower(trim($data['email']));

        // Kiểm tra email trên cả bản ghi đang hoạt động lẫn bản ghi đã xóa mềm (SoftDeletes)
        $nguoiDungTonTai = NguoiDung::withTrashed()->where('email', $email)->first();

        if ($nguoiDungTonTai && !$nguoiDungTonTai->trashed() && (int) $nguoiDungTonTai->is_kich_hoat === 1) {
            return response()->json([
                'status'             => 0,
                'already_registered' => true,
                'message'            => 'Địa chỉ email này đã được đăng ký! Vui lòng sử dụng email khác hoặc chuyển sang Đăng nhập.',
            ], 200);
        }

        $otp        = (string) random_int(10000000, 99999999);
        $hashedPass = bcrypt($data['mat_khau']);

        if ($nguoiDungTonTai) {
            // Tài khoản cũ bị xóa mềm hoặc đăng ký dở dang chưa kích hoạt (is_kich_hoat = 0) -> khôi phục & cập nhật lại
            if ($nguoiDungTonTai->trashed()) {
                $nguoiDungTonTai->restore();
            }
            $nguoiDungTonTai->update([
                'ho_va_ten'     => $data['ho_va_ten'],
                'so_dien_thoai' => $data['so_dien_thoai'] ?? $nguoiDungTonTai->so_dien_thoai,
                'ngay_sinh'     => $data['ngay_sinh'] ?? $nguoiDungTonTai->ngay_sinh,
                'mat_khau'      => $hashedPass,
                'trang_thai'    => 1,
                'is_kich_hoat'  => 0,
                'ma_xac_thuc'   => $otp,
            ]);
            $nguoiDung = $nguoiDungTonTai->fresh();
        } else {
            $nguoiDung = NguoiDung::create([
                'ho_va_ten'     => $data['ho_va_ten'],
                'email'         => $email,
                'so_dien_thoai' => $data['so_dien_thoai'] ?? null,
                'ngay_sinh'     => $data['ngay_sinh'] ?? null,
                'mat_khau'      => $hashedPass,
                'is_kich_hoat'  => 0,
                'trang_thai'    => 1,
                'ma_xac_thuc'   => $otp,
            ]);
        }

        $dataMail = [
            'ho_va_ten'   => $nguoiDung->ho_va_ten,
            'ma_xac_thuc' => $otp,
        ];

        $daGuiMail = $this->guiEmailAnToan(
            $nguoiDung->email,
            "[Đà Nẵng Smart Travel] Mã Xác Thực Kích Hoạt Tài Khoản: {$otp}",
            'mail.xac_thuc_tai_khoan',
            $dataMail
        );

        // Nếu máy chủ SMTP trên môi trường deploy bị chặn cổng 587 hoặc lỗi xác thực mail,
        // tự động kích hoạt tài khoản để người dùng đăng nhập được ngay (vẫn tuyệt đối không lộ OTP ra JSON).
        if (!$daGuiMail) {
            $nguoiDung->update([
                'is_kich_hoat' => 1,
                'ma_xac_thuc'  => null,
            ]);

            return response()->json([
                'status'               => 1,
                'auto_activated'       => true,
                'require_verification' => false,
                'message'              => 'Đăng ký tài khoản thành công! Tài khoản đã được kích hoạt sẵn sàng, bạn có thể đăng nhập ngay.',
                'email'                => $nguoiDung->email,
            ], 200);
        }

        return response()->json([
            'status'               => 1,
            'auto_activated'       => false,
            'require_verification' => true,
            'message'              => 'Đăng ký tài khoản thành công! Mã xác thực 8 chữ số đã được gửi đến email của bạn. Vui lòng kiểm tra hộp thư để kích hoạt tài khoản.',
            'email'                => $nguoiDung->email,
        ], 200);
    }

    // ─── XÁC THỰC ────────────────────────────────────────────────
    public function xacThuc(Request $request)
    {
        $ma = trim($request->input('ma_xac_thuc') ?? $request->input('otp') ?? '');
        $email = trim($request->input('email') ?? '');

        if (!$ma) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng nhập mã xác thực gồm 8 chữ số từ email.',
            ]);
        }

        $query = NguoiDung::where('ma_xac_thuc', $ma);
        if ($email) {
            $query->where('email', $email);
        }
        $nguoiDung = $query->first();

        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã xác thực không chính xác hoặc email không khớp. Vui lòng kiểm tra lại email!',
            ]);
        }

        if ($nguoiDung->is_kich_hoat == 1) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản này đã được xác thực trước đó. Bạn có thể đăng nhập ngay.',
            ]);
        }

        $nguoiDung->update([
            'is_kich_hoat' => 1,
            'ma_xac_thuc'  => null,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Xác thực tài khoản thành công! Bạn có thể đăng nhập ngay.',
        ]);
    }

    // ─── ĐĂNG NHẬP ───────────────────────────────────────────────
    public function dangNhap(DangNhapRequest $request)
    {
        $data = $request->validated();
        $email = trim($data['email']);
        $password = $data['mat_khau'];
        $cacheKey = 'login_attempts_' . md5(strtolower($email));
        $lockKey = 'login_locked_' . md5(strtolower($email));

        // Bước 1: Tìm người dùng theo email trong nguoi_dungs hoặc admins
        $user = NguoiDung::where('email', $email)->first();
        $admin = Admin::where('email', $email)->first();

        if (!$user && $admin && $admin->ma_nguoi_dung) {
            $user = NguoiDung::find($admin->ma_nguoi_dung);
        }

        // Kiểm tra nếu tài khoản không tồn tại trong database
        if (!$user && !$admin) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản không tồn tại trên hệ thống.',
            ]);
        }

        // Bước 2: Kiểm tra nếu tài khoản đang bị tạm khóa (do nhập sai quá 5 lần hoặc bị vô hiệu hóa)
        $isAttemptsLocked = Cache::get($lockKey, false) || ((int) Cache::get($cacheKey, 0) >= 5);
        $isUserDisabled = ($user && isset($user->trang_thai) && (int) $user->trang_thai === 0);
        $isAdminDisabled = ($admin && isset($admin->tinh_trang) && (int) $admin->tinh_trang === 0);

        if ($isAttemptsLocked) {
            return response()->json([
                'status'    => 0,
                'is_locked' => true,
                'message'   => 'Tài khoản của bạn đã bị tạm khóa do nhập sai mật khẩu quá 5 lần. Vui lòng liên hệ quản trị viên hoặc sử dụng tính năng Quên mật khẩu để lấy lại quyền truy cập!',
            ]);
        }

        if ($isUserDisabled || $isAdminDisabled) {
            return response()->json([
                'status'    => 0,
                'is_locked' => true,
                'message'   => 'Tài khoản của bạn đã bị tạm khóa. Vui lòng liên hệ Quản trị viên hoặc sử dụng tính năng Quên mật khẩu để khôi phục!',
            ]);
        }

        // Bước 3: Kiểm tra mật khẩu (hỗ trợ cả mật khẩu bảng nguoi_dungs và bảng admins)
        $passwordValid = false;
        if ($user && isset($user->mat_khau)) {
            $passwordValid = Hash::check($password, $user->mat_khau);
        }
        if (!$passwordValid && $admin && isset($admin->mat_khau)) {
            $passwordValid = Hash::check($password, $admin->mat_khau);
        }

        if (!$passwordValid) {
            $attempts = (int) Cache::get($cacheKey, 0) + 1;
            Cache::put($cacheKey, $attempts, now()->addHours(2));

            if ($attempts >= 5) {
                // Đăng nhập sai quá/đạt 5 lần -> Tạm khóa tài khoản
                Cache::put($lockKey, true, now()->addHours(2));
                if ($user) {
                    $user->update(['trang_thai' => 0]);
                }
                if ($admin) {
                    $admin->update(['tinh_trang' => 0]);
                }

                return response()->json([
                    'status'    => 0,
                    'is_locked' => true,
                    'attempts'  => $attempts,
                    'message'   => 'Tài khoản của bạn đã bị tạm khóa do nhập sai mật khẩu quá 5 lần. Vui lòng sử dụng tính năng Quên mật khẩu để mở khóa hoặc liên hệ Quản trị viên!',
                ]);
            }

            $conLai = 5 - $attempts;
            return response()->json([
                'status'    => 0,
                'attempts'  => $attempts,
                'remaining' => $conLai,
                'message'   => "Mật khẩu không chính xác. Bạn đã nhập sai {$attempts}/5 lần. Còn {$conLai} lần thử trước khi tài khoản bị tạm khóa!",
            ]);
        }

        // Đăng nhập đúng -> Xóa bộ nhớ đếm sai và cờ khóa
        Cache::forget($cacheKey);
        Cache::forget($lockKey);

        // Bước 4: Kiểm tra đã xác thực email chưa
        if ($user && isset($user->is_kich_hoat) && (int) $user->is_kich_hoat === 0) {
            // Tự động làm mới mã OTP 8 chữ số và gửi lại email kích hoạt
            $otp = (string) random_int(10000000, 99999999);
            $user->ma_xac_thuc = $otp;
            $user->save();

            $daGuiMail = $this->guiEmailAnToan(
                $user->email,
                "[Đà Nẵng Smart Travel] Mã Xác Thực Kích Hoạt Tài Khoản: {$otp}",
                'mail.xac_thuc_tai_khoan',
                [
                    'ho_va_ten'   => $user->ho_va_ten,
                    'ma_xac_thuc' => $otp,
                ]
            );

            if ($daGuiMail) {
                return response()->json([
                    'status'       => 0,
                    'not_verified' => true,
                    'email'        => $user->email,
                    'message'      => 'Tài khoản chưa được kích hoạt. Mã xác thực 8 số mới đã được gửi về email của bạn, vui lòng nhập mã để kích hoạt!',
                ]);
            }

            // Nếu dịch vụ SMTP tạm gián đoạn mà người dùng đã nhập đúng mật khẩu ở Bước 3, kích hoạt luôn để không bị khóa kẹt
            $user->update([
                'is_kich_hoat' => 1,
                'ma_xac_thuc'  => null,
            ]);
        }

        // Bước 5: Tạo Sanctum token
        $token = $user->createToken('nguoi_dung_token')->plainTextToken;

        // Bước 5: Nhận diện vai trò hệ thống & URL trang đích
        $adminLinked = $admin ?: Admin::where('ma_nguoi_dung', $user->ma_nguoi_dung)
            ->orWhere('email', $user->email)
            ->first();

        $doiTacLinked = HoSoDoiTac::where('ma_nguoi_dai_dien', $user->ma_nguoi_dung)->first();

        $vaiTro = 'khach_hang';
        $redirectUrl = '/client/home';
        $isAdmin = false;
        $isDoiTac = false;

        if ($adminLinked || str_contains(strtolower($user->email), 'admin')) {
            $vaiTro = 'admin';
            $redirectUrl = '/admin/thong-ke';
            $isAdmin = true;
        } elseif ($doiTacLinked || str_contains(strtolower($user->email), 'doitac')) {
            $vaiTro = 'doitac';
            $redirectUrl = '/doitac/thong-ke';
            $isDoiTac = true;
        }

        $maChucVuResolved = $adminLinked->ma_chuc_vu ?? null;
        $danhSachChucNang = [];
        if ($maChucVuResolved) {
            $danhSachChucNang = DB::table('chuc_vu_chuc_nangs')
                ->where('ma_chuc_vu', $maChucVuResolved)
                ->pluck('ma_chuc_nang')
                ->map(fn($id) => (string) $id)
                ->toArray();
        } elseif ($isAdmin) {
            $danhSachChucNang = DB::table('chuc_nangs')->pluck('ma_chuc_nang')->map(fn($id) => (string) $id)->toArray();
        }

        $tenChucVu = 'SUPER ADMIN';
        if ($adminLinked && $adminLinked->ma_chuc_vu) {
            $cvRecord = DB::table('chuc_vus')->where('ma_chuc_vu', $adminLinked->ma_chuc_vu)->first();
            if ($cvRecord && !empty($cvRecord->ten_chuc_vu)) {
                $tenChucVu = $cvRecord->ten_chuc_vu;
            }
        }

        $doiTacData = $doiTacLinked ? [
            'ma_doi_tac'        => $doiTacLinked->ma_doi_tac,
            'ma_nguoi_dai_dien' => $doiTacLinked->ma_nguoi_dai_dien,
            'ten_cong_ty'       => $doiTacLinked->ten_cong_ty,
            'ma_so_thue'        => $doiTacLinked->ma_so_thue,
            'dia_chi'           => $doiTacLinked->dia_chi,
            'email_lien_he'     => $doiTacLinked->email_lien_he,
            'so_dien_thoai'     => $doiTacLinked->so_dien_thoai,
            'trang_thai_duyet'  => $doiTacLinked->trang_thai_duyet,
        ] : null;

        return response()->json([
            'status'              => 1,
            'message'             => $isAdmin ? 'Đăng nhập thành công với vai trò Quản trị viên!' : 'Đăng nhập thành công!',
            'token'               => $token,
            'vai_tro'             => $vaiTro,
            'is_admin'            => $isAdmin,
            'is_doi_tac'          => $isDoiTac,
            'redirect'            => $redirectUrl,
            'danh_sach_chuc_nang' => $danhSachChucNang,
            'permissions'         => $danhSachChucNang,
            'nguoi_dung' => [
                'id'                  => $user->ma_nguoi_dung,
                'ma_nguoi_dung'       => $user->ma_nguoi_dung,
                'ho_va_ten'           => $user->ho_va_ten,
                'ho_ten'              => $user->ho_va_ten,
                'email'               => $user->email,
                'ngay_sinh'           => $user->ngay_sinh,
                'vai_tro'             => $vaiTro,
                'is_admin'            => $isAdmin,
                'is_doi_tac'          => $isDoiTac,
                'id_chuc_vu'          => $maChucVuResolved,
                'ma_chuc_vu'          => $maChucVuResolved,
                'anh_dai_dien'        => $user->anh_dai_dien,
                'danh_sach_chuc_nang' => $danhSachChucNang,
            ],
            'admin' => $adminLinked ? [
                'ma_admin'      => $adminLinked->ma_admin,
                'ma_nguoi_dung' => $user->ma_nguoi_dung,
                'ho_ten'        => $adminLinked->ho_ten ?? $user->ho_va_ten,
                'ho_va_ten'     => $adminLinked->ho_ten ?? $user->ho_va_ten,
                'email'         => $adminLinked->email,
                'ma_chuc_vu'    => $adminLinked->ma_chuc_vu,
                'ten_chuc_vu'   => $tenChucVu,
                'anh_dai_dien'  => $user->anh_dai_dien,
            ] : null,
            'doi_tac' => $doiTacData,
        ]);
    }

    // ─── KIỂM TRA ĐĂNG NHẬP ──────────────────────────────────────
    public function kiemTraDangNhap(Request $request)
    {
        $bearerToken = $request->bearerToken();

        if (!$bearerToken) {
            return response()->json([
                'status'  => 0,
                'message' => 'Chưa có token.',
            ]);
        }

        // Tìm token trong database
        $accessToken = PersonalAccessToken::findToken($bearerToken);

        if (!$accessToken || !$accessToken->tokenable) {
            return response()->json([
                'status'  => 0,
                'message' => 'Token không hợp lệ hoặc đã hết hạn.',
            ]);
        }

        $user = $accessToken->tokenable;

        // Kiểm tra lại trạng thái tài khoản
        if ((isset($user->is_kich_hoat) && (int) $user->is_kich_hoat === 0) || (int) $user->trang_thai === 0) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản không hợp lệ hoặc đã bị tạm khoá.',
            ]);
        }

        $adminLinked = Admin::where('ma_nguoi_dung', $user->ma_nguoi_dung)
            ->orWhere('email', $user->email)
            ->first();

        $doiTacLinked = HoSoDoiTac::where('ma_nguoi_dai_dien', $user->ma_nguoi_dung)->first();

        $vaiTro = 'khach_hang';
        $isAdmin = false;
        $isDoiTac = false;

        if ($adminLinked || str_contains(strtolower($user->email), 'admin')) {
            $vaiTro = 'admin';
            $isAdmin = true;
        } elseif ($doiTacLinked || str_contains(strtolower($user->email), 'doitac')) {
            $vaiTro = 'doitac';
            $isDoiTac = true;
        }

        $maChucVuResolved = $adminLinked->ma_chuc_vu ?? null;
        $danhSachChucNang = [];
        if ($maChucVuResolved) {
            $danhSachChucNang = DB::table('chuc_vu_chuc_nangs')
                ->where('ma_chuc_vu', $maChucVuResolved)
                ->pluck('ma_chuc_nang')
                ->map(fn($id) => (string) $id)
                ->toArray();
        } elseif ($isAdmin) {
            $danhSachChucNang = DB::table('chuc_nangs')->pluck('ma_chuc_nang')->map(fn($id) => (string) $id)->toArray();
        }

        $tenChucVu = 'SUPER ADMIN';
        if ($adminLinked && $adminLinked->ma_chuc_vu) {
            $cvRecord = DB::table('chuc_vus')->where('ma_chuc_vu', $adminLinked->ma_chuc_vu)->first();
            if ($cvRecord && !empty($cvRecord->ten_chuc_vu)) {
                $tenChucVu = $cvRecord->ten_chuc_vu;
            }
        }

        $doiTacData = $doiTacLinked ? [
            'ma_doi_tac'        => $doiTacLinked->ma_doi_tac,
            'ma_nguoi_dai_dien' => $doiTacLinked->ma_nguoi_dai_dien,
            'ten_cong_ty'       => $doiTacLinked->ten_cong_ty,
            'ma_so_thue'        => $doiTacLinked->ma_so_thue,
            'dia_chi'           => $doiTacLinked->dia_chi,
            'email_lien_he'     => $doiTacLinked->email_lien_he,
            'so_dien_thoai'     => $doiTacLinked->so_dien_thoai,
            'trang_thai_duyet'  => $doiTacLinked->trang_thai_duyet,
        ] : null;

        return response()->json([
            'status'              => 1,
            'message'             => 'Đã đăng nhập.',
            'vai_tro'             => $vaiTro,
            'is_admin'            => $isAdmin,
            'is_doi_tac'          => $isDoiTac,
            'danh_sach_chuc_nang' => $danhSachChucNang,
            'permissions'         => $danhSachChucNang,
            'nguoi_dung' => [
                'id'                  => $user->ma_nguoi_dung,
                'ma_nguoi_dung'       => $user->ma_nguoi_dung,
                'ho_va_ten'           => $user->ho_va_ten,
                'ho_ten'              => $user->ho_va_ten,
                'email'               => $user->email,
                'ngay_sinh'           => $user->ngay_sinh,
                'vai_tro'             => $vaiTro,
                'is_admin'            => $isAdmin,
                'is_doi_tac'          => $isDoiTac,
                'id_chuc_vu'          => $maChucVuResolved,
                'ma_chuc_vu'          => $maChucVuResolved,
                'anh_dai_dien'        => $user->anh_dai_dien,
                'danh_sach_chuc_nang' => $danhSachChucNang,
            ],
            'admin' => $adminLinked ? [
                'ma_admin'      => $adminLinked->ma_admin,
                'ma_nguoi_dung' => $user->ma_nguoi_dung,
                'ho_ten'        => $adminLinked->ho_ten ?? $user->ho_va_ten,
                'ho_va_ten'     => $adminLinked->ho_ten ?? $user->ho_va_ten,
                'email'         => $adminLinked->email,
                'ma_chuc_vu'    => $adminLinked->ma_chuc_vu,
                'ten_chuc_vu'   => $tenChucVu,
                'anh_dai_dien'  => $user->anh_dai_dien,
            ] : null,
            'doi_tac' => $doiTacData,
        ]);
    }

    // ─── GỬI LẠI MÃ XÁC THỰC ─────────────────────────────────────
    public function guiLaiMa(Request $request)
    {
        $email = trim($request->email ?? '');
        if (!$email) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng cung cấp địa chỉ email.',
            ]);
        }

        $nguoiDung = NguoiDung::where('email', $email)->first();
        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tài khoản với email này.',
            ]);
        }

        if ($nguoiDung->is_kich_hoat == 1) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản này đã được xác thực hoàn tất trước đó.',
            ]);
        }

        $newOtp = (string) random_int(10000000, 99999999);
        $nguoiDung->update(['ma_xac_thuc' => $newOtp]);

        $daGuiMail = $this->guiEmailAnToan(
            $nguoiDung->email,
            "[Đà Nẵng Smart Travel] Mã Xác Thực Kích Hoạt Tài Khoản: {$newOtp}",
            'mail.xac_thuc_tai_khoan',
            [
                'ho_va_ten'   => $nguoiDung->ho_va_ten,
                'ma_xac_thuc' => $newOtp,
            ]
        );

        if (!$daGuiMail) {
            $nguoiDung->update([
                'is_kich_hoat' => 1,
                'ma_xac_thuc'  => null,
            ]);

            return response()->json([
                'status'         => 1,
                'auto_activated' => true,
                'message'        => 'Dịch vụ gửi mail đang tạm gián đoạn nên hệ thống đã kích hoạt trực tiếp tài khoản cho bạn. Vui lòng đăng nhập!',
                'email'          => $nguoiDung->email,
            ]);
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đã gửi lại mã xác thực 8 chữ số thành công. Vui lòng mở hộp thư email để kiểm tra!',
            'email'   => $nguoiDung->email,
        ]);
    }

    // ─── QUÊN MẬT KHẨU (GỬI MÃ OTP 8 SỐ) ─────────────────────────
    public function quenMatKhau(Request $request)
    {
        $email = trim($request->email ?? '');
        if (!$email) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng cung cấp địa chỉ email.',
            ]);
        }

        $nguoiDung = NguoiDung::where('email', $email)->first();
        $admin = Admin::where('email', $email)->first();

        if (!$nguoiDung && !$admin) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản không tồn tại trên hệ thống.',
            ]);
        }

        if (!$nguoiDung && $admin && $admin->ma_nguoi_dung) {
            $nguoiDung = NguoiDung::find($admin->ma_nguoi_dung);
        }

        $otp = (string) random_int(10000000, 99999999);
        if ($nguoiDung) {
            $nguoiDung->update(['ma_xac_thuc' => $otp]);
        }

        $hoVaTen = $nguoiDung ? $nguoiDung->ho_va_ten : ($admin ? $admin->ho_ten : 'Quý khách');
        $targetEmail = $nguoiDung ? $nguoiDung->email : $admin->email;

        $dataMail = [
            'ho_va_ten'   => $hoVaTen,
            'ma_xac_thuc' => $otp,
        ];

        try {
            sendMailJob::dispatch(
                $targetEmail,
                "[Đà Nẵng Smart Travel] Mã Xác Thực Đặt Lại Mật Khẩu: {$otp}",
                'mail.quen_mat_khau',
                $dataMail
            );
        } catch (\Throwable $e) {
            Log::error('Lỗi gửi mail quên mật khẩu: ' . $e->getMessage());
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đã gửi mã xác thực 8 chữ số đến email của bạn. Vui lòng mở hộp thư email để kiểm tra!',
            'email'   => $targetEmail,
        ]);
    }

    // ─── ĐẶT MẬT KHẨU MỚI BẰNG MÃ 8 SỐ ───────────────────────────
    public function datMatKhauMoi(Request $request)
    {
        $email      = trim($request->email ?? '');
        $maXacThuc  = trim($request->ma_xac_thuc ?? $request->otp ?? '');
        $matKhauMoi = $request->mat_khau_moi ?? $request->newPassword ?? $request->mat_khau ?? '';

        if (!$email) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng cung cấp địa chỉ email.',
            ]);
        }

        if (!$maXacThuc) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng nhập mã xác thực 8 chữ số từ email.',
            ]);
        }

        if (strlen($matKhauMoi) < 6) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            ]);
        }

        $nguoiDung = NguoiDung::where('email', $email)
            ->where('ma_xac_thuc', $maXacThuc)
            ->first();

        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã xác thực không chính xác hoặc đã hết hạn. Vui lòng kiểm tra lại!',
            ]);
        }

        $nguoiDung->update([
            'mat_khau'     => bcrypt($matKhauMoi),
            'ma_xac_thuc'  => null,
            'is_kich_hoat' => 1,
            'trang_thai'   => 1, // Kích hoạt / mở khóa lại tài khoản
        ]);

        // Mở khóa và cập nhật mật khẩu cho Admin nếu có liên kết
        $admin = Admin::where('email', $email)->orWhere('ma_nguoi_dung', $nguoiDung->ma_nguoi_dung)->first();
        if ($admin) {
            $admin->update([
                'mat_khau'   => bcrypt($matKhauMoi),
                'tinh_trang' => 1,
            ]);
        }

        // Xóa bộ nhớ đếm sai và cờ tạm khóa
        Cache::forget('login_attempts_' . md5(strtolower($email)));
        Cache::forget('login_locked_' . md5(strtolower($email)));

        return response()->json([
            'status'  => 1,
            'message' => 'Đặt lại mật khẩu thành công! Tài khoản đã được mở khóa và sẵn sàng đăng nhập.',
        ]);
    }

    // ─── ĐĂNG XUẤT ───────────────────────────────────────────────
    public function dangXuat(Request $request)
    {
        $bearerToken = $request->bearerToken();
        if ($bearerToken) {
            $accessToken = PersonalAccessToken::findToken($bearerToken);
            if ($accessToken) {
                $accessToken->delete();
            }
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đăng xuất thành công!',
        ]);
    }

    /**
     * Lấy thông tin hồ sơ khách hàng hiện tại
     */
    public function getHoSoKhachHang(Request $request)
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

        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để xem thông tin hồ sơ.',
            ], 200);
        }

        if ($user instanceof Admin) {
            $user = NguoiDung::find($user->ma_nguoi_dung ?? $user->id);
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy thông tin hồ sơ thành công.',
            'data'    => [
                'ma_nguoi_dung' => $user->ma_nguoi_dung,
                'ho_va_ten'     => $user->ho_va_ten,
                'email'         => $user->email,
                'so_dien_thoai' => $user->so_dien_thoai,
                'anh_dai_dien'  => $user->anh_dai_dien,
                'dia_chi'       => $user->dia_chi,
                'ngay_sinh'     => $user->ngay_sinh,
            ],
        ], 200);
    }

    /**
     * Cập nhật thông tin hồ sơ khách hàng
     */
    public function capNhatHoSoKhachHang(Request $request)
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

        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để cập nhật hồ sơ.',
            ], 200);
        }

        $nguoiDung = $user instanceof NguoiDung ? $user : NguoiDung::find($user->ma_nguoi_dung ?? $user->id);

        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy hồ sơ người dùng.',
            ], 200);
        }

        // Kiểm tra dữ liệu đầu vào đầy đủ (trừ mật khẩu) và giới hạn ảnh đại diện <= 2MB
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ho_va_ten'     => 'required|string|max:255',
            'email'         => 'nullable|email|max:255',
            'so_dien_thoai' => 'nullable|string|max:20',
            'ngay_sinh'     => 'nullable|date|before_or_equal:today|after:1900-01-01',
            'dia_chi'       => 'nullable|string|max:255',
            'file_anh_dai_dien' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'ho_va_ten.required'        => 'Họ và tên không được để trống.',
            'email.email'               => 'Địa chỉ email không đúng định dạng.',
            'ngay_sinh.date'            => 'Ngày sinh không hợp lệ.',
            'ngay_sinh.before_or_equal' => 'Ngày sinh không được lớn hơn ngày hiện tại.',
            'file_anh_dai_dien.image'   => 'Tệp tải lên phải là hình ảnh hợp lệ.',
            'file_anh_dai_dien.mimes'   => 'Ảnh đại diện chỉ hỗ trợ định dạng JPG, PNG hoặc WEBP.',
            'file_anh_dai_dien.max'     => 'Dung lượng ảnh đại diện không được vượt quá 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 0,
                'message' => $validator->errors()->first(),
            ], 200);
        }

        $updateData = [
            'ho_va_ten' => trim((string) $request->input('ho_va_ten')),
        ];

        if ($request->filled('email')) {
            $emailMoi = mb_strtolower(trim((string) $request->input('email')));
            if ($emailMoi !== mb_strtolower((string) $nguoiDung->email)) {
                $emailTrung = NguoiDung::withTrashed()
                    ->where('email', $emailMoi)
                    ->where('ma_nguoi_dung', '!=', $nguoiDung->ma_nguoi_dung)
                    ->exists();
                if ($emailTrung) {
                    return response()->json([
                        'status'  => 0,
                        'message' => 'Địa chỉ email này đã được sử dụng bởi tài khoản khác!',
                    ], 200);
                }
                $updateData['email'] = $emailMoi;
            }
        }

        if ($request->has('so_dien_thoai')) {
            $sdt = preg_replace('/\s+/', '', trim((string) $request->input('so_dien_thoai', '')));
            $updateData['so_dien_thoai'] = $sdt !== '' ? $sdt : null;
        }

        if ($request->has('ngay_sinh')) {
            $ngaySinh = trim((string) $request->input('ngay_sinh', ''));
            $updateData['ngay_sinh'] = $ngaySinh !== '' ? $ngaySinh : null;
        }

        if ($request->has('dia_chi')) {
            $diaChi = trim((string) $request->input('dia_chi', ''));
            $updateData['dia_chi'] = ($diaChi !== '' && $diaChi !== 'Chưa cập nhật') ? $diaChi : null;
        }

        // Hỗ trợ tải tệp ảnh đại diện lên trực tiếp (tối đa 2MB, JPG/PNG/WEBP)
        $avatarFile = $request->file('file_anh_dai_dien') ?? ($request->hasFile('anh_dai_dien') ? $request->file('anh_dai_dien') : null);
        if ($avatarFile) {
            if ($avatarFile->getSize() > 2 * 1024 * 1024) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'Dung lượng ảnh đại diện không được vượt quá 2MB.',
                ], 200);
            }
            $ext = strtolower($avatarFile->getClientOriginalExtension() ?: 'jpg');
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'Ảnh đại diện chỉ hỗ trợ định dạng JPG, PNG hoặc WEBP.',
                ], 200);
            }
            $uploadDir = public_path('uploads/avatars');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileName = 'avatar_' . $nguoiDung->ma_nguoi_dung . '_' . time() . '_' . Str::random(6) . '.' . $ext;
            $avatarFile->move($uploadDir, $fileName);

            $this->xoaAnhDaiDienCu($nguoiDung->anh_dai_dien);
            $updateData['anh_dai_dien'] = $request->getSchemeAndHttpHost() . '/uploads/avatars/' . $fileName;
        } elseif ($request->boolean('xoa_anh_dai_dien')) {
            $this->xoaAnhDaiDienCu($nguoiDung->anh_dai_dien);
            $updateData['anh_dai_dien'] = null;
        }

        $nguoiDung->update($updateData);
        $nguoiDung = $nguoiDung->fresh();

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thông tin hồ sơ thành công!',
            'data'    => [
                'ma_nguoi_dung' => $nguoiDung->ma_nguoi_dung,
                'ho_va_ten'     => $nguoiDung->ho_va_ten,
                'email'         => $nguoiDung->email,
                'so_dien_thoai' => $nguoiDung->so_dien_thoai,
                'ngay_sinh'     => $nguoiDung->ngay_sinh,
                'dia_chi'       => $nguoiDung->dia_chi,
                'anh_dai_dien'  => $nguoiDung->anh_dai_dien,
            ],
        ], 200);
    }

    /**
     * Lấy thông tin bảo mật & danh sách phiên đăng nhập của khách hàng
     */
    public function getBaoMatKhachHang(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        $currentTokenId = null;
        if ($request->bearerToken()) {
            $tk = PersonalAccessToken::findToken($request->bearerToken());
            if ($tk) {
                $currentTokenId = $tk->id;
                if (!$user) {
                    $user = $tk->tokenable;
                }
            }
        }

        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập.',
            ], 200);
        }

        $nguoiDung = $user instanceof NguoiDung ? $user : NguoiDung::find($user->ma_nguoi_dung ?? $user->id);
        $userId = $nguoiDung->ma_nguoi_dung;

        $phienLogs = \App\Models\PhienDangNhap::where('ma_nguoi_dung', $userId)
            ->whereNull('ngay_thu_hoi')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($p, $idx) {
                return [
                    'id'          => $p->ma_phien,
                    'source'      => 'phien_dang_nhap',
                    'thiet_bi'    => $p->thiet_bi ?: 'Trình duyệt Web',
                    'ip_address'  => $p->ip_address ?: '127.0.0.1',
                    'thoi_gian'   => $p->created_at ? date('d/m/Y H:i', strtotime($p->created_at)) : 'Đang hoạt động',
                    'la_hien_tai' => $idx === 0,
                ];
            });

        $sanctumTokens = PersonalAccessToken::where('tokenable_id', $userId)
            ->where('tokenable_type', NguoiDung::class)
            ->orderBy('last_used_at', 'desc')
            ->get()
            ->map(function ($t) use ($currentTokenId) {
                return [
                    'id'          => (int)$t->id,
                    'source'      => 'sanctum',
                    'thiet_bi'    => ($t->name ?: 'Web Session') . ($t->id === $currentTokenId ? ' (Thiết bị này)' : ''),
                    'ip_address'  => request()->ip(),
                    'thoi_gian'   => $t->last_used_at ? date('d/m/Y H:i', strtotime($t->last_used_at)) : ($t->created_at ? date('d/m/Y H:i', strtotime($t->created_at)) : 'Vừa đăng nhập'),
                    'la_hien_tai' => $t->id === $currentTokenId,
                ];
            });

        $sessions = $sanctumTokens->isNotEmpty() ? $sanctumTokens : $phienLogs;

        return response()->json([
            'status' => 1,
            'data'   => [
                'email'        => $nguoiDung->email,
                'ho_va_ten'    => $nguoiDung->ho_va_ten,
                'is_kich_hoat' => (bool)$nguoiDung->is_kich_hoat,
                'sessions'     => $sessions->values(),
            ],
        ], 200);
    }

    /**
     * Đổi mật khẩu khách hàng
     */
    public function doiMatKhauKhachHang(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if (!$user && $request->bearerToken()) {
            $tk = PersonalAccessToken::findToken($request->bearerToken());
            if ($tk) {
                $user = $tk->tokenable;
            }
        }
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để đổi mật khẩu.',
            ], 200);
        }

        $nguoiDung = $user instanceof NguoiDung ? $user : NguoiDung::find($user->ma_nguoi_dung ?? $user->id);

        $matKhauCu = $request->mat_khau_cu ?? '';
        $matKhauMoi = $request->mat_khau_moi ?? '';
        $xacNhan = $request->xac_nhan ?? $request->xac_nhan_mat_khau ?? $matKhauMoi;

        if (!$matKhauCu || !$matKhauMoi) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng nhập đầy đủ mật khẩu hiện tại và mật khẩu mới.',
            ], 200);
        }
        if (strlen($matKhauMoi) < 6) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mật khẩu mới phải có tối thiểu 6 ký tự.',
            ], 200);
        }
        if ($matKhauMoi !== $xacNhan) {
            return response()->json([
                'status'  => 0,
                'message' => 'Xác nhận mật khẩu mới không khớp.',
            ], 200);
        }
        if (!Hash::check($matKhauCu, $nguoiDung->mat_khau)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mật khẩu hiện tại không chính xác!',
            ], 200);
        }

        $nguoiDung->mat_khau = bcrypt($matKhauMoi);
        $nguoiDung->save();

        return response()->json([
            'status'  => 1,
            'message' => 'Đã cập nhật mật khẩu mới thành công!',
        ], 200);
    }

    /**
     * Bước 1: Kiểm tra mật khẩu hiện tại, mật khẩu mới và gửi mã OTP qua mail (Khách hàng)
     */
    public function guiMaDoiMatKhauKhachHang(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if (!$user && $request->bearerToken()) {
            $tk = PersonalAccessToken::findToken($request->bearerToken());
            if ($tk) {
                $user = $tk->tokenable;
            }
        }
        if (!$user) {
            return response()->json(['status' => 0, 'message' => 'Vui lòng đăng nhập để thực hiện.'], 200);
        }

        $nguoiDung = $user instanceof NguoiDung ? $user : NguoiDung::find($user->ma_nguoi_dung ?? $user->id);
        $matKhauCu = $request->mat_khau_cu ?? '';
        $matKhauMoi = $request->mat_khau_moi ?? '';
        $xacNhan = $request->xac_nhan ?? $request->xac_nhan_mat_khau ?? '';

        if (!$matKhauCu || !$matKhauMoi) {
            return response()->json(['status' => 0, 'message' => 'Vui lòng nhập đầy đủ mật khẩu hiện tại và mật khẩu mới.'], 200);
        }
        if (strlen($matKhauMoi) < 6) {
            return response()->json(['status' => 0, 'message' => 'Mật khẩu mới phải có tối thiểu 6 ký tự.'], 200);
        }
        if ($matKhauMoi !== $xacNhan) {
            return response()->json(['status' => 0, 'message' => 'Xác nhận mật khẩu mới không khớp.'], 200);
        }
        if (!Hash::check($matKhauCu, $nguoiDung->mat_khau)) {
            return response()->json(['status' => 0, 'message' => 'Mật khẩu hiện tại không chính xác!'], 200);
        }

        $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $cacheKey = 'doi_mk_otp_kh_' . $nguoiDung->ma_nguoi_dung;
        Cache::put($cacheKey, [
            'otp'           => $otp,
            'mat_khau_hash' => Hash::make($matKhauMoi),
        ], now()->addMinutes(10));

        try {
            sendMailJob::dispatch(
                $nguoiDung->email,
                "[SmartTrip Đà Nẵng] Mã xác nhận đổi mật khẩu: {$otp}",
                'mail.xac_nhan_doi_mat_khau',
                [
                    'ho_va_ten' => $nguoiDung->ho_va_ten ?? 'Quý khách',
                    'vai_tro'   => 'Khách hàng',
                    'otp'       => $otp,
                ]
            );
        } catch (\Throwable $e) {
            Log::warning('Lỗi gửi mail OTP đổi mật khẩu KH: ' . $e->getMessage());
        }

        return response()->json([
            'status'  => 1,
            'message' => "Mã xác nhận đã được gửi đến email {$nguoiDung->email}!",
            'email'   => $nguoiDung->email,
        ], 200);
    }

    /**
     * Bước 2: Xác nhận mã OTP từ mail và cập nhật mật khẩu (Khách hàng)
     */
    public function xacNhanDoiMatKhauKhachHang(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if (!$user && $request->bearerToken()) {
            $tk = PersonalAccessToken::findToken($request->bearerToken());
            if ($tk) {
                $user = $tk->tokenable;
            }
        }
        if (!$user) {
            return response()->json(['status' => 0, 'message' => 'Vui lòng đăng nhập lại.'], 200);
        }

        $nguoiDung = $user instanceof NguoiDung ? $user : NguoiDung::find($user->ma_nguoi_dung ?? $user->id);
        $otpNhap = trim((string)($request->ma_xac_nhan ?? $request->otp ?? ''));
        $cacheKey = 'doi_mk_otp_kh_' . $nguoiDung->ma_nguoi_dung;
        $cached = Cache::get($cacheKey);

        if (!$cached || $otpNhap === '' || $cached['otp'] !== $otpNhap) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã xác nhận không chính xác hoặc đã hết hạn!',
            ], 200);
        }

        $nguoiDung->mat_khau = $cached['mat_khau_hash'];
        $nguoiDung->save();
        Cache::forget($cacheKey);
        if (method_exists($nguoiDung, 'tokens')) {
            $nguoiDung->tokens()->delete();
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật mật khẩu thành công! Vui lòng đăng nhập lại.',
        ], 200);
    }

    /**
     * Thu hồi một phiên đăng nhập
     */
    public function thuHoiPhienKhachHang(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if (!$user && $request->bearerToken()) {
            $tk = PersonalAccessToken::findToken($request->bearerToken());
            if ($tk) {
                $user = $tk->tokenable;
            }
        }
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập.',
            ], 200);
        }

        $userId = $user->ma_nguoi_dung ?? $user->id;
        $id = $request->id;
        $source = $request->source ?? 'sanctum';

        if ($source === 'phien_dang_nhap') {
            \App\Models\PhienDangNhap::where('ma_phien', $id)
                ->where('ma_nguoi_dung', $userId)
                ->update(['ngay_thu_hoi' => now()]);
        } else {
            PersonalAccessToken::where('id', $id)
                ->where('tokenable_id', $userId)
                ->delete();
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đã thu hồi phiên đăng nhập thành công!',
        ], 200);
    }
}
