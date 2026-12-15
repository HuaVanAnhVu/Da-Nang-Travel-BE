<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiDoiTacRequest;
use App\Http\Requests\UpdateDoiTacRequest;
use App\Models\HoSoDoiTac;
use App\Models\NguoiDung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;

class DoiTacController extends Controller
{
    public function getData(Request $request)
    {
        $query = HoSoDoiTac::leftJoin('tour_du_lichs', function ($join) {
                $join->on('ho_so_doi_tacs.ma_doi_tac', '=', 'tour_du_lichs.ma_doi_tac')
                     ->whereNull('tour_du_lichs.deleted_at');
            })
            ->leftJoin('nguoi_dungs', 'ho_so_doi_tacs.ma_nguoi_dai_dien', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->select(
                'ho_so_doi_tacs.ma_doi_tac',
                'ho_so_doi_tacs.ma_doi_tac as id',
                'ho_so_doi_tacs.ten_cong_ty',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac',
                'ho_so_doi_tacs.ten_cong_ty as companyName',
                'ho_so_doi_tacs.ma_so_thue',
                'ho_so_doi_tacs.ma_nguoi_dai_dien',
                'nguoi_dungs.ho_va_ten as ten_nguoi_dai_dien',
                'ho_so_doi_tacs.email_lien_he',
                'ho_so_doi_tacs.email_lien_he as email',
                'ho_so_doi_tacs.so_dien_thoai',
                'ho_so_doi_tacs.dia_chi',
                'ho_so_doi_tacs.dia_chi as address',
                'ho_so_doi_tacs.giay_phep_kinh_doanh_url',
                'ho_so_doi_tacs.ngan_hang_ten',
                'ho_so_doi_tacs.ngan_hang_so_tk',
                'ho_so_doi_tacs.ngan_hang_chu_tk',
                'ho_so_doi_tacs.ngan_hang_chi_nhanh',
                'ho_so_doi_tacs.trang_thai',
                'ho_so_doi_tacs.trang_thai_duyet',
                'ho_so_doi_tacs.ly_do_tu_choi',
                'ho_so_doi_tacs.created_at',
                DB::raw('COUNT(tour_du_lichs.ma_tour) as so_luong_tour')
            )
            ->groupBy(
                'ho_so_doi_tacs.ma_doi_tac',
                'ho_so_doi_tacs.ten_cong_ty',
                'ho_so_doi_tacs.ma_so_thue',
                'ho_so_doi_tacs.ma_nguoi_dai_dien',
                'nguoi_dungs.ho_va_ten',
                'ho_so_doi_tacs.email_lien_he',
                'ho_so_doi_tacs.so_dien_thoai',
                'ho_so_doi_tacs.dia_chi',
                'ho_so_doi_tacs.giay_phep_kinh_doanh_url',
                'ho_so_doi_tacs.ngan_hang_ten',
                'ho_so_doi_tacs.ngan_hang_so_tk',
                'ho_so_doi_tacs.ngan_hang_chu_tk',
                'ho_so_doi_tacs.ngan_hang_chi_nhanh',
                'ho_so_doi_tacs.trang_thai',
                'ho_so_doi_tacs.trang_thai_duyet',
                'ho_so_doi_tacs.ly_do_tu_choi',
                'ho_so_doi_tacs.created_at'
            )
            ->orderBy('ho_so_doi_tacs.created_at', 'desc');

        if ($request->has('trang_thai_duyet') && !empty($request->trang_thai_duyet)) {
            $query->where('ho_so_doi_tacs.trang_thai_duyet', $request->trang_thai_duyet);
        }

        $data = $query->get();

        $stats = [
            'tong_so'     => HoSoDoiTac::count(),
            'da_duyet'    => HoSoDoiTac::whereIn('trang_thai_duyet', ['da_duyet', 'DaDuyet'])->count(),
            'cho_duyet'   => HoSoDoiTac::whereIn('trang_thai_duyet', ['cho_duyet', 'ChoDuyet'])->count(),
            'cho_bo_sung' => HoSoDoiTac::whereIn('trang_thai_duyet', ['cho_bo_sung', 'can_bo_sung', 'ChoBoSung'])->count(),
            'tu_choi'     => HoSoDoiTac::whereIn('trang_thai_duyet', ['tu_choi', 'TuChoi'])->count(),
        ];

        return response()->json([
            'status' => 1,
            'data'   => $data,
            'stats'  => $stats,
        ]);
    }

    public function store(ThemMoiDoiTacRequest $request)
    {
        $ten_cong_ty = $request->ten_cong_ty ?? $request->ten_doi_tac ?? $request->companyName;
        if (!$ten_cong_ty) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tên công ty / đối tác không được để trống!',
            ]);
        }

        $doiTac = HoSoDoiTac::create([
            'ten_cong_ty'              => $ten_cong_ty,
            'ma_so_thue'               => $request->ma_so_thue ?? '040' . rand(1000000, 9999999),
            'ma_nguoi_dai_dien'        => $request->ma_nguoi_dai_dien ?? 'ND01',
            'email_lien_he'            => $request->email_lien_he ?? $request->email ?? 'partner' . time() . '@smarttrip.vn',
            'so_dien_thoai'            => $request->so_dien_thoai ?? '0905' . rand(100000, 999999),
            'dia_chi'                  => $request->dia_chi ?? $request->address ?? 'Đà Nẵng',
            'giay_phep_kinh_doanh_url' => $request->giay_phep_kinh_doanh_url ?? 'https://smarttrip.vn/license/sample.pdf',
            'ngan_hang_ten'            => $request->ngan_hang_ten ?? 'MB Bank',
            'ngan_hang_so_tk'          => $request->ngan_hang_so_tk ?? '0762841204',
            'ngan_hang_chu_tk'         => $request->ngan_hang_chu_tk ?? strtoupper($ten_cong_ty),
            'ngan_hang_chi_nhanh'      => $request->ngan_hang_chi_nhanh ?? 'Chi nhánh Đà Nẵng',
            'trang_thai'               => $request->trang_thai ?? 1,
            'trang_thai_duyet'         => $request->trang_thai_duyet ?? 'cho_duyet',
            'ly_do_tu_choi'            => $request->ly_do_tu_choi,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo hồ sơ đối tác thành công!',
            'data'    => $doiTac,
        ]);
    }

    public function create(ThemMoiDoiTacRequest $request)
    {
        return $this->store($request);
    }

    public function update(UpdateDoiTacRequest $request)
    {
        $id = $request->ma_doi_tac ?? $request->id;
        $doiTac = HoSoDoiTac::where('ma_doi_tac', $id)->first();
        if (!$doiTac) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy hồ sơ đối tác!',
            ]);
        }

        $doiTac->update([
            'ten_cong_ty'         => $request->ten_cong_ty ?? $request->ten_doi_tac ?? $doiTac->ten_cong_ty,
            'ma_so_thue'          => $request->ma_so_thue ?? $doiTac->ma_so_thue,
            'email_lien_he'       => $request->email_lien_he ?? $request->email ?? $doiTac->email_lien_he,
            'so_dien_thoai'       => $request->so_dien_thoai ?? $doiTac->so_dien_thoai,
            'dia_chi'             => $request->dia_chi ?? $request->address ?? $doiTac->dia_chi,
            'ngan_hang_ten'       => $request->ngan_hang_ten ?? $doiTac->ngan_hang_ten,
            'ngan_hang_so_tk'     => $request->ngan_hang_so_tk ?? $doiTac->ngan_hang_so_tk,
            'ngan_hang_chu_tk'    => $request->ngan_hang_chu_tk ?? $doiTac->ngan_hang_chu_tk,
            'ngan_hang_chi_nhanh' => $request->ngan_hang_chi_nhanh ?? $doiTac->ngan_hang_chi_nhanh,
            'trang_thai'          => $request->has('trang_thai') ? $request->trang_thai : $doiTac->trang_thai,
        ]);

        if ($request->has('trang_thai_duyet')) {
            $doiTac->trang_thai_duyet = $request->trang_thai_duyet;
        }

        if ($request->has('ly_do_tu_choi')) {
            $doiTac->ly_do_tu_choi = $request->ly_do_tu_choi;
        }

        $doiTac->save();

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thông tin đối tác thành công!',
            'data'    => $doiTac,
        ]);
    }

    public function destroy(Request $request)
    {
        $id = $request->ma_doi_tac ?? $request->id;
        $doiTac = HoSoDoiTac::where('ma_doi_tac', $id)->first();

        if ($doiTac) {
            $doiTac->delete();

            return response()->json([
                'status'  => 1,
                'message' => 'Đã xóa hồ sơ đối tác thành công!',
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy đối tác để xóa!',
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }

    public function changeStatus(Request $request)
    {
        $id = $request->ma_doi_tac ?? $request->id;
        $doiTac = HoSoDoiTac::where('ma_doi_tac', $id)->first();

        if ($doiTac) {
            $doiTac->trang_thai = $doiTac->trang_thai == 1 ? 0 : 1;
            $doiTac->save();

            // Gửi thông báo đến Đại diện đối tác
            if ($doiTac->ma_nguoi_dai_dien) {
                $statusMsg = match ($doiTac->trang_thai_duyet) {
                    'da_duyet' => 'đã được Ban Quản Trị phê duyệt chính thức!',
                    'tu_choi' => 'bị từ chối phê duyệt. Lý do: ' . ($doiTac->ly_do_tu_choi ?? 'Không đạt yêu cầu'),
                    'cho_bo_sung' => 'cần bổ sung thông tin pháp lý. Lý do: ' . ($doiTac->ly_do_tu_choi ?? 'Vui lòng bổ sung giấy phép'),
                    default => 'vừa được cập nhật trạng thái xét duyệt.',
                };
                ThongBaoController::taoThongBao(
                    $doiTac->ma_nguoi_dai_dien,
                    "Kết quả xét duyệt hồ sơ đối tác",
                    "Hồ sơ doanh nghiệp '{$doiTac->ten_cong_ty}' {$statusMsg}",
                    'kiem_duyet',
                    'doi_tac'
                );
            }

            return response()->json([
                'status'  => 1,
                'message' => 'Đổi trạng thái hoạt động của đối tác thành công!',
                'data'    => $doiTac,
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy đối tác!',
        ]);
    }

    public function doiTrangThai(Request $request)
    {
        return $this->changeStatus($request);
    }

    public function duyetDoiTac(Request $request)
    {
        $id = $request->ma_doi_tac ?? $request->id;
        $doiTac = HoSoDoiTac::where('ma_doi_tac', $id)->first();

        if ($doiTac) {
            $trang_thai = strtolower(trim($request->trang_thai_duyet ?? 'da_duyet'));
            $lyDo = trim($request->ly_do_tu_choi ?? $request->noi_dung_bo_sung ?? $request->ly_do ?? '');

            if ($trang_thai === 'tu_choi' || $trang_thai === 'thu_hoi') {
                $doiTac->trang_thai_duyet = 'tu_choi';
                $doiTac->ly_do_tu_choi = $lyDo ?: 'Từ chối / thu hồi quyền hoạt động hồ sơ đối tác.';
                $doiTac->ngay_duyet = null;
                $actionText = 'Từ chối / Thu hồi';
            } else if ($trang_thai === 'cho_bo_sung' || $trang_thai === 'can_bo_sung') {
                $doiTac->trang_thai_duyet = 'cho_bo_sung';
                $doiTac->ly_do_tu_choi = $lyDo ?: 'Yêu cầu đối tác bổ sung thêm giấy tờ / thông tin pháp nhân.';
                $doiTac->ngay_duyet = null;
                $actionText = 'Gửi yêu cầu bổ sung thông tin cho';
            } else if ($trang_thai === 'da_duyet') {
                $doiTac->trang_thai_duyet = 'da_duyet';
                $doiTac->ly_do_tu_choi = null;
                $doiTac->ngay_duyet = now();
                $actionText = 'Phê duyệt';
            } else {
                $doiTac->trang_thai_duyet = $trang_thai;
                $actionText = 'Cập nhật trạng thái';
            }

            $doiTac->save();

            // Tự động cấp / thu hồi quyền Đối tác (CV02) trong bảng phan_quyens
            if ($doiTac->ma_nguoi_dai_dien) {
                if ($doiTac->trang_thai_duyet === 'da_duyet') {
                    $this->capQuyenDoiTac((string) $doiTac->ma_nguoi_dai_dien);
                } elseif ($doiTac->trang_thai_duyet === 'tu_choi') {
                    DB::table('phan_quyens')
                        ->where('ma_nguoi_dung', $doiTac->ma_nguoi_dai_dien)
                        ->where('ma_chuc_vu', 'CV02')
                        ->delete();
                }
            }

            // Gửi thông báo đến Đại diện đối tác
            if ($doiTac->ma_nguoi_dai_dien) {
                $statusMsg = match ($doiTac->trang_thai_duyet) {
                    'da_duyet' => 'đã được Ban Quản Trị phê duyệt chính thức!',
                    'tu_choi' => 'bị từ chối phê duyệt. Lý do: ' . ($doiTac->ly_do_tu_choi ?? 'Không đạt yêu cầu'),
                    'cho_bo_sung' => 'cần bổ sung thông tin pháp lý. Lý do: ' . ($doiTac->ly_do_tu_choi ?? 'Vui lòng bổ sung giấy phép'),
                    default => 'vừa được cập nhật trạng thái xét duyệt.',
                };
                ThongBaoController::taoThongBao(
                    $doiTac->ma_nguoi_dai_dien,
                    "Kết quả xét duyệt hồ sơ đối tác",
                    "Hồ sơ doanh nghiệp '{$doiTac->ten_cong_ty}' {$statusMsg}",
                    'kiem_duyet',
                    'doi_tac'
                );
            }

            return response()->json([
                'status'  => 1,
                'message' => "{$actionText} hồ sơ đối tác \"{$doiTac->ten_cong_ty}\" thành công!",
                'data'    => $doiTac,
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy hồ sơ đối tác!',
        ]);
    }

    /**
     * Lấy người dùng đang đăng nhập theo chuẩn Sanctum / Bearer token của hệ thống
     */
    private function resolveKhachHang(Request $request): ?NguoiDung
    {
        $user = Auth::guard('sanctum')->user() ?: $request->user();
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
     * Khách hàng kiểm tra trạng thái hồ sơ đăng ký đối tác của chính mình
     */
    public function trangThaiDangKyDoiTac(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status' => 1,
                'data'   => null,
            ]);
        }

        $hoSo = HoSoDoiTac::where('ma_nguoi_dai_dien', $user->ma_nguoi_dung)
            ->orderByDesc('created_at')
            ->first();

        return response()->json([
            'status' => 1,
            'data'   => $hoSo,
        ]);
    }

    /**
     * Khách hàng gửi hồ sơ đăng ký trở thành Đối tác (hoặc bổ sung & gửi duyệt lại)
     */
    public function dangKyDoiTacKhachHang(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để đăng ký làm đối tác.',
            ], 401);
        }

        $validated = $request->validate([
            'ten_cong_ty'              => 'required|string|max:255',
            'ma_so_thue'               => 'required|string|max:50',
            'email_lien_he'            => 'required|email|max:150',
            'so_dien_thoai'            => 'required|string|max:20',
            'dia_chi'                  => 'required|string|max:500',
            'ngan_hang_ten'            => 'nullable|string|max:100',
            'ngan_hang_so_tk'          => 'nullable|string|max:50',
            'ngan_hang_chu_tk'         => 'nullable|string|max:150',
            'ngan_hang_chi_nhanh'      => 'nullable|string|max:150',
            'website'                  => 'nullable|string|max:255',
            'gioi_thieu'               => 'nullable|string|max:1000',
            'giay_phep_kinh_doanh_url' => 'nullable|string|max:500',
            'giay_phep_kinh_doanh'     => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
        ], [
            'ten_cong_ty.required'       => 'Vui lòng nhập tên công ty / doanh nghiệp.',
            'ma_so_thue.required'        => 'Vui lòng nhập mã số thuế doanh nghiệp.',
            'email_lien_he.required'     => 'Vui lòng nhập email liên hệ doanh nghiệp.',
            'email_lien_he.email'        => 'Email liên hệ không đúng định dạng.',
            'so_dien_thoai.required'     => 'Vui lòng nhập số điện thoại doanh nghiệp.',
            'dia_chi.required'           => 'Vui lòng nhập địa chỉ trụ sở doanh nghiệp.',
            'giay_phep_kinh_doanh.mimes' => 'Giấy phép kinh doanh chỉ hỗ trợ PDF, JPG, PNG hoặc WEBP.',
            'giay_phep_kinh_doanh.max'   => 'File giấy phép kinh doanh không được vượt quá 5MB.',
        ]);

        $existing = HoSoDoiTac::where('ma_nguoi_dai_dien', $user->ma_nguoi_dung)
            ->orderByDesc('created_at')
            ->first();

        if ($existing && in_array($existing->trang_thai_duyet, ['da_duyet', 'DaDuyet'], true)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản của bạn đã được phê duyệt là Đối tác chính thức!',
                'data'    => $existing,
            ]);
        }

        if ($existing && in_array($existing->trang_thai_duyet, ['cho_duyet', 'ChoDuyet'], true)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Hồ sơ đối tác của bạn đang chờ Ban Quản Trị xét duyệt.',
                'data'    => $existing,
            ]);
        }

        // Xử lý tải lên file Giấy phép kinh doanh nếu có
        $gpkdUrl = $validated['giay_phep_kinh_doanh_url'] ?? ($existing?->giay_phep_kinh_doanh_url);
        if ($request->hasFile('giay_phep_kinh_doanh')) {
            $file = $request->file('giay_phep_kinh_doanh');
            $dir = public_path('uploads/giay-phep-kinh-doanh');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $filename = 'gpkd_' . $user->ma_nguoi_dung . '_' . time() . '.' . $ext;
            $file->move($dir, $filename);
            $gpkdUrl = asset('uploads/giay-phep-kinh-doanh/' . $filename);
        }

        $payload = [
            'ma_nguoi_dai_dien'        => $user->ma_nguoi_dung,
            'ten_cong_ty'              => trim($validated['ten_cong_ty']),
            'ma_so_thue'               => trim($validated['ma_so_thue']),
            'email_lien_he'            => trim($validated['email_lien_he']),
            'so_dien_thoai'            => trim($validated['so_dien_thoai']),
            'dia_chi'                  => trim($validated['dia_chi']),
            'ngan_hang_ten'            => trim($validated['ngan_hang_ten'] ?? '') ?: 'MB Bank',
            'ngan_hang_so_tk'          => trim($validated['ngan_hang_so_tk'] ?? '') ?: null,
            'ngan_hang_chu_tk'         => trim($validated['ngan_hang_chu_tk'] ?? '') ?: strtoupper(trim($validated['ten_cong_ty'])),
            'ngan_hang_chi_nhanh'      => trim($validated['ngan_hang_chi_nhanh'] ?? '') ?: 'Chi nhánh Đà Nẵng',
            'website'                  => trim($validated['website'] ?? '') ?: null,
            'gioi_thieu'               => trim($validated['gioi_thieu'] ?? '') ?: null,
            'giay_phep_kinh_doanh_url' => $gpkdUrl ?: 'https://storage.travel.vn/gp/cho_bo_sung_gpkd.pdf',
            'trang_thai'               => 1,
            'trang_thai_duyet'         => 'cho_duyet',
            'ly_do_tu_choi'            => null,
            'ngay_duyet'               => null,
        ];

        $isResubmit = false;
        if ($existing) {
            $existing->update($payload);
            $doiTac = $existing->fresh();
            $isResubmit = true;
        } else {
            $doiTac = HoSoDoiTac::create($payload);
        }

        // Gửi thông báo cho khách hàng vừa đăng ký
        ThongBaoController::taoThongBao(
            $user->ma_nguoi_dung,
            $isResubmit ? 'Đã gửi bổ sung hồ sơ đối tác' : 'Đã gửi hồ sơ đăng ký đối tác',
            "Hồ sơ doanh nghiệp '{$doiTac->ten_cong_ty}' (MST: {$doiTac->ma_so_thue}) đã được gửi thành công và đang chờ Quản trị viên xét duyệt.",
            'kiem_duyet',
            'doi_tac'
        );

        // Gửi thông báo cho Quản trị viên (AD01 -> ND01, AD03 -> ND03)
        $adminUserIds = DB::table('admins')
            ->where('tinh_trang', 1)
            ->whereIn('ma_chuc_vu', ['CV01', 'CV09'])
            ->pluck('ma_nguoi_dung')
            ->unique()
            ->values();

        foreach ($adminUserIds as $adminUid) {
            ThongBaoController::taoThongBao(
                (string) $adminUid,
                $isResubmit ? 'Đối tác đã bổ sung hồ sơ cần duyệt lại' : 'Hồ sơ đăng ký Đối tác mới cần xét duyệt',
                "Doanh nghiệp '{$doiTac->ten_cong_ty}' (MST: {$doiTac->ma_so_thue}, đại diện: {$user->ho_va_ten}) vừa gửi yêu cầu xét duyệt đối tác.",
                'kiem_duyet',
                'admin_doi_tac'
            );
        }

        return response()->json([
            'status'  => 1,
            'message' => $isResubmit
                ? 'Đã bổ sung và gửi lại hồ sơ đối tác để Ban Quản Trị xét duyệt!'
                : 'Gửi hồ sơ đăng ký đối tác thành công! Vui lòng chờ Ban Quản Trị xét duyệt.',
            'data'    => $doiTac,
        ]);
    }

    /**
     * Cấp đầy đủ 20 quyền Đối tác (CV02) trong bảng phan_quyens khi Admin phê duyệt
     */
    private function capQuyenDoiTac(string $maNguoiDung): void
    {
        $doiTacFuncs = [
            'CN15', 'CN16', 'CN17', 'CN18', 'CN21',
            'CN22', 'CN23',
            'CN27', 'CN28', 'CN29', 'CN31',
            'CN32', 'CN33', 'CN34', 'CN35', 'CN36',
            'CN37',
            'CN42', 'CN43', 'CN45',
        ];

        $existingFuncs = DB::table('phan_quyens')
            ->where('ma_nguoi_dung', $maNguoiDung)
            ->where('ma_chuc_vu', 'CV02')
            ->pluck('ma_chuc_nang')
            ->all();

        $missing = array_values(array_diff($doiTacFuncs, $existingFuncs));
        if (empty($missing)) {
            return;
        }

        // Tìm mã PQ lớn nhất hiện tại để sinh mã kế tiếp an toàn
        $maxNum = (int) DB::table('phan_quyens')
            ->selectRaw("MAX(CAST(SUBSTRING(ma_phan_quyen, 3) AS UNSIGNED)) as max_num")
            ->value('max_num');

        $rows = [];
        foreach ($missing as $cn) {
            $maxNum++;
            $rows[] = [
                'ma_phan_quyen' => 'PQ' . str_pad((string) $maxNum, 2, '0', STR_PAD_LEFT),
                'ma_nguoi_dung' => $maNguoiDung,
                'ma_chuc_vu'    => 'CV02',
                'ma_chuc_nang'  => $cn,
            ];
        }

        DB::table('phan_quyens')->insert($rows);
    }
}
