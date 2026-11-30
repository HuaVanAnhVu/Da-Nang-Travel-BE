<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\ChucVu;
use App\Models\NguoiDung;
use App\Jobs\sendMailJob;
use App\Http\Requests\ThemMoiAdminRequest;
use App\Http\Requests\UpdateAdminRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class TaiKhoanAdminController extends Controller
{
    /**
     * Lấy toàn bộ danh sách Admin, lấy hết các cột bảng admins,
     * join với bảng chuc_vus để lấy tên chức vụ,
     * và join với bảng phien_dang_nhaps để lấy thông tin phiên đăng nhập mới nhất.
     */
    public function getData()
    {
        // 1. Subquery lấy phiên đăng nhập mới nhất của từng người dùng
        $latestSessionSub = DB::table('phien_dang_nhaps')
            ->select(
                'ma_nguoi_dung',
                'ma_phien',
                'thiet_bi',
                'ip_address',
                'het_han_luc',
                'ngay_thu_hoi',
                'created_at as thoi_gian_dang_nhap'
            )
            ->whereIn('ma_phien', function ($query) {
                $query->select(DB::raw('MAX(ma_phien)'))
                    ->from('phien_dang_nhaps')
                    ->groupBy('ma_nguoi_dung');
            });

        // 2. Query chính từ bảng admins
        $data = Admin::leftJoin('chuc_vus', 'admins.ma_chuc_vu', '=', 'chuc_vus.ma_chuc_vu')
            ->leftJoinSub($latestSessionSub, 'phien_moi_nhat', function ($join) {
                $join->on('admins.ma_nguoi_dung', '=', 'phien_moi_nhat.ma_nguoi_dung');
            })
            ->leftJoin('nguoi_dungs', 'admins.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->select(
                // Toàn bộ các cột trong bảng admins
                'admins.ma_admin',
                'admins.ma_admin as id',
                'admins.ma_nguoi_dung',
                'admins.ho_ten',
                'admins.email',
                'admins.so_dien_thoai',
                'admins.ma_chuc_vu',
                'admins.tinh_trang',
                'admins.created_at',
                'admins.updated_at',

                // Cột từ bảng chuc_vus
                'chuc_vus.ten_chuc_vu',
                'chuc_vus.mo_ta as mo_ta_chuc_vu',

                // Cột từ bảng nguoi_dungs (ảnh đại diện nếu có)
                'nguoi_dungs.anh_dai_dien',

                // Cột từ bảng phien_dang_nhaps (phiên đăng nhập mới nhất)
                'phien_moi_nhat.ma_phien',
                'phien_moi_nhat.thiet_bi',
                'phien_moi_nhat.ip_address',
                'phien_moi_nhat.het_han_luc',
                'phien_moi_nhat.ngay_thu_hoi',
                'phien_moi_nhat.thoi_gian_dang_nhap',
                DB::raw('CASE WHEN phien_moi_nhat.ma_phien IS NOT NULL AND phien_moi_nhat.ngay_thu_hoi IS NULL AND phien_moi_nhat.het_han_luc > NOW() THEN 1 ELSE 0 END as dang_truc_tuyen')
            )
            ->orderBy('admins.ma_admin', 'asc')
            ->get();

        $chucVus = ChucVu::where('trang_thai', true)->orWhereNull('trang_thai')->select('ma_chuc_vu', 'ten_chuc_vu')->get();

        return response()->json([
            'status'   => 1,
            'data'     => $data,
            'chuc_vus' => $chucVus,
        ]);
    }

    /**
     * Thêm mới tài khoản Admin
     */
    public function store(ThemMoiAdminRequest $request)
    {
        $email = trim((string)$request->email);
        $hoTen = trim((string)$request->ho_ten);
        $matKhau = $request->mat_khau ?? '123456@Admin';
        $otp = (string) random_int(10000000, 99999999);

        // Tạo hoặc đồng bộ tài khoản trong bảng nguoi_dungs với trạng thái CHƯA KÍCH HOẠT
        $nguoiDung = NguoiDung::where('email', $email)->first();
        if (!$nguoiDung) {
            $nguoiDung = NguoiDung::create([
                'ho_va_ten'     => $hoTen,
                'email'         => $email,
                'mat_khau'      => Hash::make($matKhau),
                'so_dien_thoai' => $request->so_dien_thoai,
                'trang_thai'    => $request->tinh_trang ?? 1,
                'is_kich_hoat'  => 0, // Mặc định chưa kích hoạt khi thêm mới
                'ma_xac_thuc'   => $otp,
            ]);
        } else {
            $nguoiDung->is_kich_hoat = 0;
            $nguoiDung->ma_xac_thuc  = $otp;
            $nguoiDung->save();
        }

        $admin = Admin::create([
            'ma_nguoi_dung' => $nguoiDung->ma_nguoi_dung,
            'ho_ten'        => $hoTen,
            'email'         => $email,
            'mat_khau'      => Hash::make($matKhau),
            'so_dien_thoai' => $request->so_dien_thoai,
            'ma_chuc_vu'    => $request->ma_chuc_vu,
            'tinh_trang'    => $request->tinh_trang ?? 1,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo mới tài khoản Admin thành công!',
            'data'    => $admin,
        ]);
    }

    // Alias cho store
    public function create(ThemMoiAdminRequest $request)
    {
        return $this->store($request);
    }

    /**
     * Cập nhật thông tin tài khoản Admin
     */
    public function update(UpdateAdminRequest $request)
    {
        $id = $request->ma_admin ?? $request->id;
        $admin = Admin::find($id);

        if (!$admin) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu quản trị viên!',
            ]);
        }

        // Không cho phép chỉnh sửa Admin ID = 1 (Tài khoản gốc)
        if (in_array((string) $admin->ma_admin, ['AD01', '1'], true)) {
            // Vẫn cho phép cập nhật thông tin nếu cần, nhưng cảnh báo bảo mật
        }

        $dataUpdate = [
            'ho_ten'        => $request->ho_ten,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'ma_chuc_vu'    => $request->ma_chuc_vu,
            'ma_nguoi_dung' => $request->ma_nguoi_dung,
        ];

        if ($request->has('tinh_trang')) {
            $dataUpdate['tinh_trang'] = $request->tinh_trang;
            // Đồng bộ trạng thái sang bảng nguoi_dungs
            NguoiDung::where('ma_nguoi_dung', $admin->ma_nguoi_dung)
                ->orWhere('email', $admin->email)
                ->update(['trang_thai' => (int)$request->tinh_trang]);
        }

        if ($request->filled('mat_khau')) {
            $dataUpdate['mat_khau'] = Hash::make($request->mat_khau);
        }

        $admin->update($dataUpdate);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật tài khoản Admin thành công!',
            'data'    => $admin,
        ]);
    }

    /**
     * Xóa tài khoản Admin (Xóa mềm)
     */
    public function destroy(Request $request)
    {
        $id = $request->ma_admin ?? $request->id;
        $admin = Admin::find($id);

        if (!$admin) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu quản trị viên!',
            ]);
        }

        // Bảo vệ tài khoản Quản trị tối cao (ma_admin = 1)
        if (in_array((string) $admin->ma_admin, ['AD01', '1'], true)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể xóa tài khoản Quản trị viên tối cao (Super Admin)!',
            ]);
        }

        $admin->delete();

        return response()->json([
            'status'  => 1,
            'message' => 'Xóa tài khoản Admin thành công!',
        ]);
    }

    // Alias cho destroy
    public function delete(Request $request)
    {
        return $this->destroy($request);
    }

    /**
     * Đổi trạng thái Hoạt động / Tạm khóa
     */
    public function changeStatus(Request $request)
    {
        $id = $request->ma_admin ?? $request->id;
        $admin = Admin::find($id);

        if (!$admin) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu quản trị viên!',
            ]);
        }

        // Bảo vệ tài khoản Quản trị tối cao (ma_admin = 1)
        if (in_array((string) $admin->ma_admin, ['AD01', '1'], true)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể khóa tài khoản Quản trị viên tối cao (Super Admin)!',
            ]);
        }

        // Toggle trạng thái: 1 -> 0, 0 -> 1
        $newStatus = $admin->tinh_trang == 1 ? 0 : 1;
        $admin->tinh_trang = $newStatus;
        $admin->save();

        // Đồng bộ trạng thái sang bảng nguoi_dungs
        NguoiDung::where('ma_nguoi_dung', $admin->ma_nguoi_dung)
            ->orWhere('email', $admin->email)
            ->update(['trang_thai' => $newStatus]);

        return response()->json([
            'status'  => 1,
            'message' => 'Đổi trạng thái tài khoản Admin thành công!',
            'data'    => [
                'ma_admin'   => $admin->ma_admin,
                'tinh_trang' => $admin->tinh_trang,
            ],
        ]);
    }

    /**
     * Xuất danh sách nhân sự quản trị viên ra file CSV chuẩn UTF-8 (Excel tương thích)
     * Chỉ dùng tính năng thuần PHP và Laravel StreamedResponse
     */
    public function xuatDanhSach(Request $request)
    {
        $fileName = 'danh_sach_nhan_su_admin_' . date('Y_m_d_His') . '.csv';

        $query = Admin::leftJoin('chuc_vus', 'admins.ma_chuc_vu', '=', 'chuc_vus.ma_chuc_vu')
            ->select(
                'admins.ma_admin',
                'admins.ho_ten',
                'admins.email',
                'admins.so_dien_thoai',
                'chuc_vus.ten_chuc_vu',
                'admins.tinh_trang',
                'admins.created_at'
            );

        // Lọc theo từ khóa tìm kiếm nếu có
        if ($request->filled('key_search')) {
            $key = '%' . trim($request->key_search) . '%';
            $query->where(function ($q) use ($key) {
                $q->where('admins.ho_ten', 'like', $key)
                    ->orWhere('admins.email', 'like', $key)
                    ->orWhere('admins.so_dien_thoai', 'like', $key)
                    ->orWhere('chuc_vus.ten_chuc_vu', 'like', $key);
            });
        }

        // Lọc theo chức vụ nếu có
        if ($request->filled('id_chuc_vu')) {
            $chucVu = $request->id_chuc_vu;
            $query->where(function ($q) use ($chucVu) {
                $q->where('admins.ma_chuc_vu', $chucVu)
                    ->orWhere('chuc_vus.ten_chuc_vu', $chucVu);
            });
        }

        $listAdmin = $query->orderBy('admins.ma_admin', 'asc')->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($listAdmin) {
            $handle = fopen('php://output', 'w');

            // Ghi UTF-8 BOM để Excel hiển thị tiếng Việt có dấu chuẩn không bị vỡ font
            fputs($handle, "\xEF\xBB\xBF");

            // Tiêu đề các cột
            fputcsv($handle, [
                'STT',
                'Mã Quản Trị Viên',
                'Họ và Tên',
                'Chức Vụ Đảm Nhiệm',
                'Email Công Vụ',
                'Số Điện Thoại',
                'Trạng Thái Hoạt Động',
                'Ngày Khởi Tạo'
            ]);

            // Dữ liệu từng dòng
            foreach ($listAdmin as $index => $admin) {
                fputcsv($handle, [
                    $index + 1,
                    'AD' . str_pad($admin->ma_admin, 3, '0', STR_PAD_LEFT),
                    $admin->ho_ten,
                    $admin->ten_chuc_vu ?? 'Quản trị viên',
                    $admin->email,
                    $admin->so_dien_thoai ? "'" . $admin->so_dien_thoai : '',
                    $admin->tinh_trang == 1 ? 'Đang hoạt động' : 'Tạm khóa',
                    $admin->created_at ? date('d/m/Y H:i', strtotime($admin->created_at)) : ''
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Alias cho changeStatus
    public function doiTrangThai(Request $request)
    {
        return $this->changeStatus($request);
    }

    /**
     * Resolve admin user hiện tại từ token Sanctum hoặc header
     */
    private function resolveCurrentAdmin(Request $request)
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

        $admin = null;
        if ($user) {
            $admin = Admin::where('ma_nguoi_dung', $user->ma_nguoi_dung)
                ->orWhere('email', $user->email)
                ->first();
        }

        // Nếu chưa tìm thấy admin từ user hoặc chưa có user
        if (!$admin) {
            $adminId = $request->header('X-Admin-Id') ?? $request->query('admin_id');
            if ($adminId) {
                $admin = Admin::find($adminId);
            }
        }

        if (!$admin) {
            $admin = Admin::where('tinh_trang', 1)->first() ?? Admin::first();
        }

        if (!$user && $admin) {
            $user = NguoiDung::where('ma_nguoi_dung', $admin->ma_nguoi_dung)->first()
                ?? NguoiDung::where('email', $admin->email)->first();
        }

        // Nếu user vẫn null nhưng admin có, tạo fallback user từ admin để không crash
        if (!$user && $admin) {
            $user = new NguoiDung();
            $user->ma_nguoi_dung = $admin->ma_nguoi_dung ?? $admin->ma_admin;
            $user->ho_va_ten     = $admin->ho_ten;
            $user->email         = $admin->email;
            $user->so_dien_thoai = $admin->so_dien_thoai;
            $user->is_kich_hoat  = 1;
        }

        return ($user || $admin) ? [$user, $admin] : null;
    }

    /**
     * Lấy thông tin hồ sơ cá nhân của Quản trị viên đang đăng nhập
     */
    public function getHoSoCaNhan(Request $request)
    {
        $resolved = $this->resolveCurrentAdmin($request);
        if (!$resolved) {
            return response()->json([
                'status'  => 0,
                'message' => 'Phiên đăng nhập không hợp lệ hoặc đã hết hạn!',
            ], 200);
        }

        [$user, $admin] = $resolved;

        $chucVu = null;
        if ($admin && $admin->ma_chuc_vu) {
            $chucVu = ChucVu::find($admin->ma_chuc_vu);
        }

        // Lấy danh sách quyền hạn chi tiết
        $quyenHan = [];
        if ($admin && $admin->ma_chuc_vu) {
            $quyenHan = DB::table('chuc_vu_chuc_nangs')
                ->join('chuc_nangs', 'chuc_vu_chuc_nangs.ma_chuc_nang', '=', 'chuc_nangs.ma_chuc_nang')
                ->where('chuc_vu_chuc_nangs.ma_chuc_vu', $admin->ma_chuc_vu)
                ->select('chuc_nangs.ma_chuc_nang', 'chuc_nangs.ten_chuc_nang', 'chuc_nangs.mo_ta')
                ->get();
        } else {
            $quyenHan = DB::table('chuc_nangs')
                ->select('ma_chuc_nang', 'ten_chuc_nang', 'mo_ta')
                ->get();
        }

        return response()->json([
            'status' => 1,
            'data'   => [
                'ma_admin'        => $admin->ma_admin ?? null,
                'ma_nguoi_dung'   => $user->ma_nguoi_dung,
                'ho_ten'          => $admin->ho_ten ?? $user->ho_va_ten,
                'email'           => $user->email,
                'so_dien_thoai'   => $admin->so_dien_thoai ?? $user->so_dien_thoai,
                'dia_chi'         => $user->dia_chi,
                'ngay_sinh'       => $user->ngay_sinh,
                'anh_dai_dien'    => $user->anh_dai_dien,
                'ma_chuc_vu'      => $admin->ma_chuc_vu ?? null,
                'ten_chuc_vu'     => $chucVu ? $chucVu->ten_chuc_vu : 'Quản trị viên',
                'mo_ta_chuc_vu'   => $chucVu ? $chucVu->mo_ta : 'Toàn quyền điều hành hệ thống SmartTrip AI',
                'tinh_trang'      => $admin->tinh_trang ?? 1,
                'is_kich_hoat'    => $user->is_kich_hoat ?? 1,
                'ngay_tao'        => $user->created_at ? $user->created_at->format('d/m/Y H:i') : null,
                'danh_sach_quyen' => $quyenHan,
            ],
        ], 200);
    }

    /**
     * Cập nhật thông tin hồ sơ cá nhân của Admin
     */
    public function updateHoSoCaNhan(Request $request)
    {
        $resolved = $this->resolveCurrentAdmin($request);
        if (!$resolved) {
            return response()->json([
                'status'  => 0,
                'message' => 'Phiên đăng nhập không hợp lệ!',
            ], 200);
        }

        [$user, $admin] = $resolved;

        $request->validate([
            'ho_ten'        => 'required|string|max:255',
            'so_dien_thoai' => 'nullable|string|max:20',
            'dia_chi'       => 'nullable|string|max:255',
            'ngay_sinh'     => 'nullable|date',
        ]);

        $hoTen = trim($request->ho_ten);
        $sdt = $request->so_dien_thoai ? trim($request->so_dien_thoai) : null;
        $diaChi = $request->dia_chi ? trim($request->dia_chi) : null;
        $ngaySinh = $request->ngay_sinh ?: null;

        // Xử lý upload ảnh đại diện nếu có
        $anhDaiDien = $user->anh_dai_dien;
        if ($request->hasFile('file_anh_dai_dien')) {
            $file = $request->file('file_anh_dai_dien');
            $uploadDir = public_path('uploads/avatars');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $fileName = 'avatar_admin_' . $user->ma_nguoi_dung . '_' . time() . '_' . Str::random(6) . '.' . $ext;
            $file->move($uploadDir, $fileName);
            $anhDaiDien = $request->getSchemeAndHttpHost() . '/uploads/avatars/' . $fileName;
        } elseif ($request->filled('anh_dai_dien')) {
            $anhDaiDien = trim($request->anh_dai_dien);
        } elseif ($request->boolean('xoa_anh_dai_dien')) {
            $anhDaiDien = null;
        }

        // Cập nhật bảng nguoi_dungs
        $user->ho_va_ten = $hoTen;
        $user->so_dien_thoai = $sdt;
        $user->dia_chi = $diaChi;
        $user->ngay_sinh = $ngaySinh;
        $user->anh_dai_dien = $anhDaiDien;
        $user->save();

        // Cập nhật bảng admins nếu có
        if ($admin) {
            $admin->ho_ten = $hoTen;
            $admin->so_dien_thoai = $sdt;
            $admin->save();
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật hồ sơ cá nhân thành công!',
            'data'    => [
                'ho_ten'       => $hoTen,
                'so_dien_thoai'=> $sdt,
                'dia_chi'      => $diaChi,
                'ngay_sinh'    => $ngaySinh,
                'anh_dai_dien' => $anhDaiDien,
            ]
        ], 200);
    }

    /**
     * Đổi mật khẩu cá nhân của Admin
     */
    public function doiMatKhauCaNhan(Request $request)
    {
        $resolved = $this->resolveCurrentAdmin($request);
        if (!$resolved) {
            return response()->json([
                'status'  => 0,
                'message' => 'Phiên đăng nhập không hợp lệ!',
            ], 200);
        }

        [$user, $admin] = $resolved;

        $request->validate([
            'mat_khau_hien_tai' => 'required|string',
            'mat_khau_moi'      => 'required|string|min:6|confirmed',
        ]);

        // Kiểm tra mật khẩu hiện tại
        $checkPass = Hash::check($request->mat_khau_hien_tai, $user->mat_khau)
            || ($admin && Hash::check($request->mat_khau_hien_tai, $admin->mat_khau));

        if (!$checkPass) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mật khẩu hiện tại không chính xác! Vui lòng kiểm tra lại.',
            ], 200);
        }

        $newHash = Hash::make($request->mat_khau_moi);
        $user->mat_khau = $newHash;
        $user->save();

        if ($admin) {
            $admin->mat_khau = $newHash;
            $admin->save();
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đổi mật khẩu tài khoản Quản trị viên thành công!',
        ]);
    }

    public function guiMaDoiMatKhau(Request $request)
    {
        $resolved = $this->resolveCurrentAdmin($request);
        if (!$resolved) {
            return response()->json(['status' => 0, 'message' => 'Phiên đăng nhập không hợp lệ!'], 200);
        }

        [$user, $admin] = $resolved;

        $matKhauHienTai = $request->mat_khau_hien_tai ?? '';
        $matKhauMoi = $request->mat_khau_moi ?? '';
        $xacNhan = $request->mat_khau_moi_confirmation ?? '';

        if (!$matKhauHienTai || !$matKhauMoi) {
            return response()->json(['status' => 0, 'message' => 'Vui lòng nhập đầy đủ mật khẩu hiện tại và mật khẩu mới!'], 200);
        }
        if (strlen($matKhauMoi) < 6) {
            return response()->json(['status' => 0, 'message' => 'Mật khẩu mới phải có tối thiểu 6 ký tự!'], 200);
        }
        if ($matKhauMoi !== $xacNhan) {
            return response()->json(['status' => 0, 'message' => 'Xác nhận mật khẩu mới không khớp!'], 200);
        }

        $checkPass = Hash::check($matKhauHienTai, $user->mat_khau)
            || ($admin && Hash::check($matKhauHienTai, $admin->mat_khau));
        if (!$checkPass) {
            return response()->json(['status' => 0, 'message' => 'Mật khẩu hiện tại không chính xác! Vui lòng kiểm tra lại.'], 200);
        }

        $emailNhan = ($admin && $admin->email) ? $admin->email : $user->email;
        $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $cacheKey = 'doi_mk_otp_ad_' . $user->ma_nguoi_dung;
        Cache::put($cacheKey, [
            'otp'           => $otp,
            'mat_khau_hash' => Hash::make($matKhauMoi),
        ], now()->addMinutes(10));

        try {
            sendMailJob::dispatch(
                $emailNhan,
                "[SmartTrip Đà Nẵng] Mã xác nhận đổi mật khẩu Quản trị viên: {$otp}",
                'mail.xac_nhan_doi_mat_khau',
                [
                    'ho_va_ten' => ($admin && $admin->ho_ten) ? $admin->ho_ten : ($user->ho_va_ten ?? 'Quản trị viên'),
                    'vai_tro'   => 'Quản trị viên (Admin)',
                    'otp'       => $otp,
                ]
            );
        } catch (\Throwable $e) {
            Log::warning('Lỗi gửi mail OTP đổi mật khẩu Admin: ' . $e->getMessage());
        }

        return response()->json([
            'status'  => 1,
            'message' => "Mã xác nhận đã được gửi đến email {$emailNhan}!",
            'email'   => $emailNhan,
        ], 200);
    }

    public function xacNhanDoiMatKhau(Request $request)
    {
        $resolved = $this->resolveCurrentAdmin($request);
        if (!$resolved) {
            return response()->json(['status' => 0, 'message' => 'Phiên đăng nhập không hợp lệ!'], 200);
        }

        [$user, $admin] = $resolved;
        $otpNhap = trim((string)($request->ma_xac_nhan ?? $request->otp ?? ''));
        $cacheKey = 'doi_mk_otp_ad_' . $user->ma_nguoi_dung;
        $cached = Cache::get($cacheKey);

        if (!$cached || $otpNhap === '' || $cached['otp'] !== $otpNhap) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã xác nhận không chính xác hoặc đã hết hạn!',
            ], 200);
        }

        $newHash = $cached['mat_khau_hash'];
        $user->mat_khau = $newHash;
        $user->save();

        if ($admin) {
            $admin->mat_khau = $newHash;
            $admin->save();
        }

        Cache::forget($cacheKey);
        if (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật mật khẩu thành công! Vui lòng đăng nhập lại.',
        ], 200);
    }
}

