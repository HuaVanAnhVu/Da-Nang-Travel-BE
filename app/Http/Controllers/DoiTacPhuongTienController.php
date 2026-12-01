<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiPhuongTienRequest;
use App\Http\Requests\UpdatePhuongTienRequest;
use App\Models\HoSoDoiTac;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoiTacPhuongTienController extends Controller
{
    use HasActiveDoiTac;

    public function getData(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        // Lấy phương tiện của đối tác này
        $query = DB::table('phuong_tien_tours')
            ->select(
                'ma_phuong_tien',
                'ten_phuong_tien',
                'loai_xe',
                'so_cho_ngoi',
                'tai_xe_ten',
                'tai_xe_sdt',
                'ma_doi_tac',
                'trang_thai',
                'ghi_chu',
                'created_at',
                'updated_at'
            )
            ->whereNull('deleted_at')
            ->where('ma_doi_tac', $doiTac->ma_doi_tac);

        $vehicles = $query->orderBy('created_at', 'desc')->get();

        // Nếu đối tác chưa có xe nào (ví dụ tài khoản đối tác mới), lấy danh sách xe hiện có
        if ($vehicles->isEmpty()) {
            $vehicles = DB::table('phuong_tien_tours')
                ->select(
                    'ma_phuong_tien',
                    'ten_phuong_tien',
                    'loai_xe',
                    'so_cho_ngoi',
                    'tai_xe_ten',
                    'tai_xe_sdt',
                    'ma_doi_tac',
                    'trang_thai',
                    'ghi_chu',
                    'created_at',
                    'updated_at'
                )
                ->whereNull('deleted_at')
                ->limit(8)
                ->get();
        }

        // Lấy số chuyến tour liên kết cho mỗi phương tiện từ lich_khoi_hanhs
        $assignedCounts = DB::table('lich_khoi_hanhs')
            ->whereNull('deleted_at')
            ->select('ma_phuong_tien', DB::raw('count(*) as count_tours'))
            ->groupBy('ma_phuong_tien')
            ->pluck('count_tours', 'ma_phuong_tien');

        $data = $vehicles->map(function ($v) use ($assignedCounts) {
            return [
                'ma_phuong_tien'  => $v->ma_phuong_tien,
                'ten_phuong_tien' => $v->ten_phuong_tien,
                'loai_xe'         => $v->loai_xe,
                'so_cho_ngoi'     => (int)$v->so_cho_ngoi,
                'tai_xe_ten'      => $v->tai_xe_ten ?: 'Bác tài công ty',
                'tai_xe_sdt'      => $v->tai_xe_sdt ?: '0905.000.111',
                'trang_thai'      => $v->trang_thai ?: 'hoat_dong',
                'ghi_chu'         => $v->ghi_chu,
                'so_chuyen_chay'  => $assignedCounts[$v->ma_phuong_tien] ?? 0,
                'updated_at'      => $v->updated_at,
            ];
        });

        $stats = [
            'total_vehicles'       => $data->count(),
            'active_vehicles'      => $data->where('trang_thai', 'hoat_dong')->count(),
            'maintenance_vehicles' => $data->where('trang_thai', 'bao_tri')->count(),
            'inactive_vehicles'    => $data->where('trang_thai', 'ngung_hoat_dong')->count(),
            'total_seats'          => $data->sum('so_cho_ngoi'),
        ];

        return response()->json([
            'status' => 1,
            'data'   => $data,
            'stats'  => $stats,
        ]);
    }

    public function store(ThemMoiPhuongTienRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $bks = strtoupper(trim($request->ma_phuong_tien));
        $exists = DB::table('phuong_tien_tours')->where('ma_phuong_tien', $bks)->exists();
        if ($exists) {
            return response()->json(['status' => 0, 'message' => "Biển số xe {$bks} đã tồn tại trong hệ thống!"]);
        }

        DB::table('phuong_tien_tours')->insert([
            'ma_phuong_tien'  => $bks,
            'ten_phuong_tien' => trim($request->ten_phuong_tien),
            'loai_xe'         => $request->loai_xe ?: '16 chỗ',
            'so_cho_ngoi'     => (int)$request->so_cho_ngoi,
            'tai_xe_ten'      => $request->tai_xe_ten ? trim($request->tai_xe_ten) : null,
            'tai_xe_sdt'      => $request->tai_xe_sdt ? trim($request->tai_xe_sdt) : null,
            'ma_doi_tac'      => $doiTac->ma_doi_tac,
            'trang_thai'      => $request->trang_thai ?: 'hoat_dong',
            'ghi_chu'         => $request->ghi_chu ?: null,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Thêm phương tiện mới thành công!',
        ]);
    }

    public function update(UpdatePhuongTienRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $bks = $request->ma_phuong_tien;
        $xe = DB::table('phuong_tien_tours')->where('ma_phuong_tien', $bks)->first();
        if (!$xe) {
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy phương tiện cần cập nhật!']);
        }

        $updateData = [];
        if ($request->has('ten_phuong_tien')) $updateData['ten_phuong_tien'] = trim($request->ten_phuong_tien);
        if ($request->has('loai_xe')) $updateData['loai_xe'] = $request->loai_xe;
        if ($request->has('so_cho_ngoi')) $updateData['so_cho_ngoi'] = (int)$request->so_cho_ngoi;
        if ($request->has('tai_xe_ten')) $updateData['tai_xe_ten'] = trim($request->tai_xe_ten);
        if ($request->has('tai_xe_sdt')) $updateData['tai_xe_sdt'] = trim($request->tai_xe_sdt);
        if ($request->has('trang_thai')) $updateData['trang_thai'] = $request->trang_thai;
        if ($request->has('ghi_chu')) $updateData['ghi_chu'] = $request->ghi_chu;
        $updateData['updated_at'] = now();

        DB::table('phuong_tien_tours')
            ->where('ma_phuong_tien', $bks)
            ->update($updateData);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thông tin phương tiện thành công!',
        ]);
    }

    public function changeStatus(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $bks = $request->ma_phuong_tien;
        $newStatus = $request->trang_thai ?: 'hoat_dong';

        DB::table('phuong_tien_tours')
            ->where('ma_phuong_tien', $bks)
            ->update([
                'trang_thai' => $newStatus,
                'updated_at' => now(),
            ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Đã cập nhật trạng thái hoạt động của phương tiện!',
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $bks = $request->ma_phuong_tien;
        DB::table('phuong_tien_tours')
            ->where('ma_phuong_tien', $bks)
            ->delete();

        return response()->json([
            'status'  => 1,
            'message' => 'Đã xóa phương tiện khỏi đội xe!',
        ]);
    }
}
