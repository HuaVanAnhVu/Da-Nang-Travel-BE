<?php

namespace App\Http\Controllers;

use App\Models\HoSoDoiTac;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DoiTacHuongDanVienController extends Controller
{
    use HasActiveDoiTac;

    public function getData(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        // Lấy danh sách hướng dẫn viên
        $guides = DB::table('nhan_vien_doi_tacs')
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->whereNull('deleted_at')
            ->orderBy('ma_nhan_vien', 'desc')
            ->get()
            ->map(function ($nv) {
                $roleMap = [
                    'noi_dia'  => ['code' => 'LEAD TOUR GUIDE', 'name' => 'Hướng Dẫn Viên Trưởng', 'badge' => 'badge-status-info', 'color' => '#0284C7'],
                    'quoc_te'  => ['code' => 'TOUR DISPATCHER', 'name' => 'Điều Phối Viên Lữ Hành', 'badge' => 'badge-teal-soft', 'color' => '#0F766E'],
                    'tai_diem' => ['code' => 'LOCAL TOUR GUIDE', 'name' => 'Hướng Dẫn Viên Tại Điểm', 'badge' => 'badge-emerald-soft', 'color' => '#059669'],
                ];
                $role = $roleMap[$nv->loai_the] ?? ['code' => 'TOUR GUIDE', 'name' => 'Hướng Dẫn Viên Du Lịch', 'badge' => 'badge-teal-soft', 'color' => '#0F766E'];

                return [
                    'id'                    => $nv->ma_nhan_vien,
                    'ma_nhan_vien'          => $nv->ma_nhan_vien,
                    'ho_ten'                => $nv->ho_ten,
                    'chuc_vu'               => $role['name'],
                    'email'                 => $nv->email ?: ('hdv.' . $nv->ma_nhan_vien . '@smarttrip.vn'),
                    'so_dien_thoai'         => $nv->so_dien_thoai,
                    'so_the_huong_dan_vien' => $nv->so_the_huong_dan_vien,
                    'loai_the'              => $nv->loai_the,
                    'ngon_ngu'              => $nv->ngon_ngu ?: 'Tiếng Việt',
                    'kinh_nghiem_nam'       => $nv->kinh_nghiem_nam ?: 3,
                    'chuyen_tuyen'          => $nv->chuyen_tuyen ?: 'Đà Nẵng - Hội An - Bà Nà',
                    'role_code'             => $role['code'],
                    'role_badge'            => $role['badge'],
                    'role_color'            => $role['color'],
                    'avatar'                => $nv->anh_the ?: ('https://ui-avatars.com/api/?name=' . urlencode($nv->ho_ten) . '&background=0f766e&color=fff&size=200'),
                    'is_active'             => (int)$nv->trang_thai === 1,
                    'trang_thai'            => (int)$nv->trang_thai,
                    'last_login'            => 'Hôm nay lúc ' . date('H:i', strtotime('-' . ((((int) preg_replace('/\D+/', '', (string) $nv->ma_nhan_vien)) % 5 + 1) * 20) . ' minutes')),
                    'ghi_chu'               => $nv->ghi_chu,
                    'permissions'           => [
                        ['name' => 'Lịch khởi hành & chỗ', 'icon' => 'bx bx-calendar', 'color' => '#0F766E'],
                        ['name' => 'Check-in E-ticket QR', 'icon' => 'bx bx-qr-scan', 'color' => '#1D4ED8'],
                        ['name' => 'Xử lý đặt tour', 'icon' => 'bx bx-receipt', 'color' => '#059669'],
                    ]
                ];
            });

        // Thống kê nhanh
        $stats = [
            'total'          => $guides->count(),
            'active'         => $guides->where('is_active', true)->count(),
            'inactive'       => $guides->where('is_active', false)->count(),
            'lead_guides'    => $guides->where('role_code', 'LEAD TOUR GUIDE')->count(),
            'dispatchers'    => $guides->where('role_code', 'TOUR DISPATCHER')->count(),
            'local_guides'   => $guides->where('role_code', 'LOCAL TOUR GUIDE')->count(),
        ];

        // Tuyến tour của đối tác để chọn gán tuyến
        $tours = DB::table('tour_du_lichs')
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->where('trang_thai', 1)
            ->select('ma_tour', 'ten_tour')
            ->get();

        return response()->json([
            'status' => 1,
            'data'   => $guides,
            'stats'  => $stats,
            'tours'  => $tours,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $validator = Validator::make($request->all(), [
            'ho_ten'        => 'required|string|max:255',
            'so_dien_thoai' => 'required|string|max:20',
        ], [
            'ho_ten.required'        => 'Vui lòng nhập họ và tên hướng dẫn viên!',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại liên hệ!',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'message' => $validator->errors()->first()]);
        }

        $soThe = $request->so_the_huong_dan_vien;
        if (!$soThe) {
            $loaiPrefix = $request->loai_the === 'quoc_te' ? 'HDV-QT-' : 'HDV-ND-';
            $soThe = $loaiPrefix . date('Y') . '-' . str_pad(rand(10, 999), 3, '0', STR_PAD_LEFT);
        }

        // Kiểm tra trùng số thẻ
        $exists = DB::table('nhan_vien_doi_tacs')
            ->where('so_the_huong_dan_vien', $soThe)
            ->whereNull('deleted_at')
            ->exists();
        if ($exists) {
            $soThe .= '-' . rand(1, 99);
        }

        $nv = \App\Models\NhanVienDoiTac::create([
            'ma_doi_tac'            => $doiTac->ma_doi_tac,
            'ho_ten'                => trim($request->ho_ten),
            'so_dien_thoai'         => trim($request->so_dien_thoai),
            'email'                 => $request->email ? trim($request->email) : null,
            'so_the_huong_dan_vien' => $soThe,
            'loai_the'              => $request->loai_the ?: 'noi_dia',
            'ngon_ngu'              => $request->ngon_ngu ?: 'Tiếng Việt',
            'kinh_nghiem_nam'       => (int)($request->kinh_nghiem_nam ?: 2),
            'chuyen_tuyen'          => $request->chuyen_tuyen ?: null,
            'anh_the'               => $request->avatar ?: null,
            'trang_thai'            => $request->has('trang_thai') ? (int)$request->trang_thai : 1,
            'ghi_chu'               => $request->ghi_chu ?: null,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Thêm mới hướng dẫn viên thành công!',
            'id'      => $nv->ma_nhan_vien,
        ]);
    }

    public function update(Request $request): JsonResponse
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
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy thông tin hướng dẫn viên!']);
        }

        $updateData = [];
        if ($request->has('ho_ten')) $updateData['ho_ten'] = trim($request->ho_ten);
        if ($request->has('so_dien_thoai')) $updateData['so_dien_thoai'] = trim($request->so_dien_thoai);
        if ($request->has('email')) $updateData['email'] = trim($request->email);
        if ($request->has('so_the_huong_dan_vien')) $updateData['so_the_huong_dan_vien'] = trim($request->so_the_huong_dan_vien);
        if ($request->has('loai_the')) $updateData['loai_the'] = $request->loai_the;
        if ($request->has('ngon_ngu')) $updateData['ngon_ngu'] = $request->ngon_ngu;
        if ($request->has('kinh_nghiem_nam')) $updateData['kinh_nghiem_nam'] = (int)$request->kinh_nghiem_nam;
        if ($request->has('chuyen_tuyen')) $updateData['chuyen_tuyen'] = $request->chuyen_tuyen;
        if ($request->has('avatar')) $updateData['anh_the'] = $request->avatar;
        if ($request->has('trang_thai')) $updateData['trang_thai'] = (int)$request->trang_thai;
        if ($request->has('ghi_chu')) $updateData['ghi_chu'] = $request->ghi_chu;
        $updateData['updated_at'] = now();

        DB::table('nhan_vien_doi_tacs')
            ->where('ma_nhan_vien', $maNhanVien)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->update($updateData);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thông tin hướng dẫn viên thành công!',
        ]);
    }

    public function changeStatus(Request $request): JsonResponse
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
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy hướng dẫn viên!']);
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
            'message'    => $newStatus === 1 ? 'Đã kích hoạt trạng thái sẵn sàng nhận tour!' : 'Đã tạm ngưng hoạt động của HDV!',
            'trang_thai' => $newStatus,
        ]);
    }

    public function destroy(Request $request): JsonResponse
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
            'message' => 'Đã xóa hướng dẫn viên khỏi danh sách đối tác!',
        ]);
    }
}
