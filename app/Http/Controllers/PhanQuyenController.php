<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiPhanQuyenRequest;
use App\Models\PhanQuyen;
use App\Models\ChucVu;
use App\Models\ChucNang;
use App\Models\ChucVuChucNang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PhanQuyenController extends Controller
{
    /**
     * Lấy toàn bộ danh sách phân quyền kèm thông tin chức vụ và chức năng
     */
    public function getData()
    {
        if (Schema::hasTable('chuc_vu_chuc_nangs')) {
            $data = DB::table('chuc_vu_chuc_nangs')
                ->join('chuc_nangs', 'chuc_vu_chuc_nangs.ma_chuc_nang', '=', 'chuc_nangs.ma_chuc_nang')
                ->leftJoin('nhom_chuc_nangs', 'chuc_nangs.ma_nhom_chuc_nang', '=', 'nhom_chuc_nangs.ma_nhom_chuc_nang')
                ->leftJoin('chuc_vus', 'chuc_vu_chuc_nangs.ma_chuc_vu', '=', 'chuc_vus.ma_chuc_vu')
                ->select(
                    'chuc_vu_chuc_nangs.ma_chuc_nang as id',
                    'chuc_vu_chuc_nangs.ma_chuc_vu as id_chuc_vu',
                    'chuc_vu_chuc_nangs.ma_chuc_vu as id_quyen',
                    'chuc_vu_chuc_nangs.ma_chuc_vu',
                    'chuc_vu_chuc_nangs.ma_chuc_nang as id_chuc_nang',
                    'chuc_vu_chuc_nangs.ma_chuc_nang',
                    'chuc_nangs.ten_chuc_nang',
                    'nhom_chuc_nangs.ten_nhom_chuc_nang as nhom_chuc_nang',
                    'chuc_nangs.mo_ta as mo_ta_chuc_nang',
                    'chuc_nangs.mo_ta',
                    'chuc_vus.ten_chuc_vu as ten_quyen',
                    'chuc_vus.ten_chuc_vu'
                )
                ->distinct()
                ->orderBy('chuc_vu_chuc_nangs.ma_chuc_vu', 'asc')
                ->orderBy('chuc_vu_chuc_nangs.ma_chuc_nang', 'asc')
                ->get();
        } else {
            $data = PhanQuyen::leftJoin('chuc_nangs', 'phan_quyens.ma_chuc_nang', '=', 'chuc_nangs.ma_chuc_nang')
                ->leftJoin('nhom_chuc_nangs', 'chuc_nangs.ma_nhom_chuc_nang', '=', 'nhom_chuc_nangs.ma_nhom_chuc_nang')
                ->leftJoin('chuc_vus', 'phan_quyens.ma_chuc_vu', '=', 'chuc_vus.ma_chuc_vu')
                ->select(
                    'phan_quyens.ma_phan_quyen as id',
                    'phan_quyens.ma_phan_quyen',
                    'phan_quyens.ma_nguoi_dung',
                    'phan_quyens.ma_chuc_vu as id_chuc_vu',
                    'phan_quyens.ma_chuc_vu as id_quyen',
                    'phan_quyens.ma_chuc_vu',
                    'phan_quyens.ma_chuc_nang as id_chuc_nang',
                    'phan_quyens.ma_chuc_nang',
                    'chuc_nangs.ten_chuc_nang',
                    'nhom_chuc_nangs.ten_nhom_chuc_nang as nhom_chuc_nang',
                    'chuc_nangs.mo_ta as mo_ta_chuc_nang',
                    'chuc_nangs.mo_ta',
                    'chuc_vus.ten_chuc_vu as ten_quyen',
                    'chuc_vus.ten_chuc_vu'
                )
                ->distinct()
                ->orderBy('phan_quyens.ma_phan_quyen', 'desc')
                ->get();
        }

        return response()->json([
            'status' => 1,
            'data'   => $data,
        ]);
    }

    /**
     * Lấy danh sách các quyền đã cấp cho một chức vụ (theo chuẩn Seeder chuc_vu_chuc_nangs)
     */
    public function getQuyenDaCap(Request $request)
    {
        $idChucVu = $request->ma_chuc_vu ?? $request->id_chuc_vu ?? $request->id_quyen;

        if (!$idChucVu) {
            return response()->json([
                'status'  => 0,
                'message' => 'Chưa chọn chức vụ!',
                'data'    => [],
            ]);
        }

        $data = [];

        // 1. Ưu tiên lấy từ bảng chuc_vu_chuc_nangs (bảng RBAC chính của hệ thống)
        if (Schema::hasTable('chuc_vu_chuc_nangs')) {
            $data = DB::table('chuc_vu_chuc_nangs')
                ->join('chuc_nangs', 'chuc_vu_chuc_nangs.ma_chuc_nang', '=', 'chuc_nangs.ma_chuc_nang')
                ->leftJoin('nhom_chuc_nangs', 'chuc_nangs.ma_nhom_chuc_nang', '=', 'nhom_chuc_nangs.ma_nhom_chuc_nang')
                ->leftJoin('chuc_vus', 'chuc_vu_chuc_nangs.ma_chuc_vu', '=', 'chuc_vus.ma_chuc_vu')
                ->where('chuc_vu_chuc_nangs.ma_chuc_vu', $idChucVu)
                ->select(
                    'chuc_vu_chuc_nangs.ma_chuc_nang as id',
                    'chuc_vu_chuc_nangs.ma_chuc_vu as id_chuc_vu',
                    'chuc_vu_chuc_nangs.ma_chuc_vu as id_quyen',
                    'chuc_vu_chuc_nangs.ma_chuc_vu',
                    'chuc_vu_chuc_nangs.ma_chuc_nang as id_chuc_nang',
                    'chuc_vu_chuc_nangs.ma_chuc_nang',
                    'chuc_nangs.ten_chuc_nang',
                    'nhom_chuc_nangs.ten_nhom_chuc_nang as nhom_chuc_nang',
                    'chuc_nangs.mo_ta as mo_ta_chuc_nang',
                    'chuc_nangs.mo_ta',
                    'chuc_vus.ten_chuc_vu as ten_quyen',
                    'chuc_vus.ten_chuc_vu'
                )
                ->distinct()
                ->orderBy('chuc_vu_chuc_nangs.ma_chuc_nang', 'asc')
                ->get();
        }

        // 2. Nếu chuc_vu_chuc_nangs rỗng, lấy từ phan_quyens (loại bỏ trùng lặp distinct)
        if (count($data) === 0 && Schema::hasTable('phan_quyens')) {
            $data = PhanQuyen::leftJoin('chuc_nangs', 'phan_quyens.ma_chuc_nang', '=', 'chuc_nangs.ma_chuc_nang')
                ->leftJoin('nhom_chuc_nangs', 'chuc_nangs.ma_nhom_chuc_nang', '=', 'nhom_chuc_nangs.ma_nhom_chuc_nang')
                ->leftJoin('chuc_vus', 'phan_quyens.ma_chuc_vu', '=', 'chuc_vus.ma_chuc_vu')
                ->where('phan_quyens.ma_chuc_vu', $idChucVu)
                ->select(
                    'phan_quyens.ma_chuc_nang as id',
                    'phan_quyens.ma_chuc_vu as id_chuc_vu',
                    'phan_quyens.ma_chuc_vu as id_quyen',
                    'phan_quyens.ma_chuc_vu',
                    'phan_quyens.ma_chuc_nang as id_chuc_nang',
                    'phan_quyens.ma_chuc_nang',
                    'chuc_nangs.ten_chuc_nang',
                    'nhom_chuc_nangs.ten_nhom_chuc_nang as nhom_chuc_nang',
                    'chuc_nangs.mo_ta as mo_ta_chuc_nang',
                    'chuc_nangs.mo_ta',
                    'chuc_vus.ten_chuc_vu as ten_quyen',
                    'chuc_vus.ten_chuc_vu'
                )
                ->distinct()
                ->orderBy('phan_quyens.ma_chuc_nang', 'asc')
                ->get();
        }

        return response()->json([
            'status' => 1,
            'data'   => $data,
        ]);
    }

    /**
     * Cấp quyền cho chức vụ (hỗ trợ đơn lẻ hoặc mảng nhiều chức năng)
     */
    public function capQuyen(ThemMoiPhanQuyenRequest $request)
    {
        $idChucVu = $request->ma_chuc_vu ?? $request->id_chuc_vu ?? $request->id_quyen;
        $idChucNang = $request->list_chuc_nang ?? $request->ma_chuc_nang ?? $request->id_chuc_nang;
        $idNguoiDung = $request->ma_nguoi_dung ?? $request->id_nguoi_dung ?? 'ND01';

        if (!$idChucVu || !$idChucNang) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng chọn đầy đủ chức vụ và chức năng!',
            ]);
        }

        $listChucNang = is_array($idChucNang) ? $idChucNang : [$idChucNang];
        $count = 0;

        foreach ($listChucNang as $cnId) {
            $cnId = trim((string)$cnId);
            if ($cnId === '') continue;

            if (Schema::hasTable('chuc_vu_chuc_nangs')) {
                DB::table('chuc_vu_chuc_nangs')->updateOrInsert([
                    'ma_chuc_vu'   => (string)$idChucVu,
                    'ma_chuc_nang' => $cnId,
                ]);
            }

            if (Schema::hasTable('phan_quyens')) {
                $exists = PhanQuyen::where('ma_chuc_vu', $idChucVu)
                    ->where('ma_chuc_nang', $cnId)
                    ->exists();

                if (!$exists) {
                    PhanQuyen::create([
                        'ma_nguoi_dung' => $idNguoiDung,
                        'ma_chuc_vu'    => $idChucVu,
                        'ma_chuc_nang'  => $cnId,
                    ]);
                }
            }

            $count++;
        }

        return response()->json([
            'status'  => 1,
            'message' => $count > 0 ? "Phân quyền thành công cho {$count} chức năng!" : "Các quyền này đã được cấp trước đó!",
        ]);
    }

    // Alias cho store theo chuẩn REST/CODING_STYLE.md
    public function store(ThemMoiPhanQuyenRequest $request)
    {
        return $this->capQuyen($request);
    }

    /**
     * Thu hồi quyền của chức vụ (hỗ trợ đơn lẻ hoặc mảng nhiều chức năng)
     */
    public function xoaQuyen(Request $request)
    {
        $id = $request->ma_phan_quyen ?? $request->id ?? $request->list_chuc_nang ?? $request->ma_chuc_nang ?? $request->id_chuc_nang;
        $idChucVu = $request->ma_chuc_vu ?? $request->id_chuc_vu ?? $request->id_quyen;

        if (!empty($id)) {
            $ids = is_array($id) ? $id : [$id];

            if ($idChucVu) {
                if (((string)$idChucVu === 'CV01' || (int)$idChucVu === 1) && (in_array('CN01', $ids) || in_array('CN02', $ids) || in_array(1, $ids) || in_array(2, $ids))) {
                    return response()->json([
                        'status'  => 0,
                        'message' => 'Không thể thu hồi quyền Quản lý tài khoản và Phân quyền hệ thống của Quản Trị Viên!',
                    ]);
                }

                if (Schema::hasTable('chuc_vu_chuc_nangs')) {
                    DB::table('chuc_vu_chuc_nangs')
                        ->where('ma_chuc_vu', $idChucVu)
                        ->whereIn('ma_chuc_nang', $ids)
                        ->delete();
                }

                if (Schema::hasTable('phan_quyens')) {
                    PhanQuyen::where('ma_chuc_vu', $idChucVu)
                        ->where(function ($q) use ($ids) {
                            $q->whereIn('ma_chuc_nang', $ids)
                              ->orWhereIn('ma_phan_quyen', $ids);
                        })
                        ->delete();
                }

                return response()->json([
                    'status'  => 1,
                    'message' => 'Thu hồi quyền thành công!',
                ]);
            }

            // Nếu không truyền rõ idChucVu, tìm theo ma_phan_quyen
            $items = PhanQuyen::whereIn('ma_phan_quyen', $ids)->get();
            foreach ($items as $item) {
                if (Schema::hasTable('chuc_vu_chuc_nangs')) {
                    DB::table('chuc_vu_chuc_nangs')
                        ->where('ma_chuc_vu', $item->ma_chuc_vu)
                        ->where('ma_chuc_nang', $item->ma_chuc_nang)
                        ->delete();
                }
                $item->delete();
            }

            return response()->json([
                'status'  => 1,
                'message' => 'Thu hồi quyền thành công!',
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy dữ liệu quyền cần thu hồi!',
        ]);
    }

    // Alias cho destroy / delete theo chuẩn REST/CODING_STYLE.md
    public function destroy(Request $request)
    {
        return $this->xoaQuyen($request);
    }

    public function delete(Request $request)
    {
        return $this->xoaQuyen($request);
    }

    /**
     * Sao chép toàn bộ quyền từ một chức vụ nguồn sang chức vụ đích
     */
    public function saoChepQuyen(Request $request)
    {
        $idChucVuNguon = $request->id_chuc_vu_nguon ?? $request->ma_chuc_vu_nguon;
        $idChucVuDich = $request->id_chuc_vu_dich ?? $request->ma_chuc_vu_dich;
        $idNguoiDung = $request->ma_nguoi_dung ?? 'ND01';

        if (!$idChucVuNguon || !$idChucVuDich) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng chọn chức vụ nguồn và chức vụ đích!',
            ]);
        }

        $listQuyenNguon = [];
        if (Schema::hasTable('chuc_vu_chuc_nangs')) {
            $listQuyenNguon = DB::table('chuc_vu_chuc_nangs')
                ->where('ma_chuc_vu', $idChucVuNguon)
                ->pluck('ma_chuc_nang')
                ->toArray();
        }

        if (empty($listQuyenNguon) && Schema::hasTable('phan_quyens')) {
            $listQuyenNguon = PhanQuyen::where('ma_chuc_vu', $idChucVuNguon)
                ->pluck('ma_chuc_nang')
                ->unique()
                ->toArray();
        }

        $count = 0;

        foreach ($listQuyenNguon as $cnId) {
            if (Schema::hasTable('chuc_vu_chuc_nangs')) {
                DB::table('chuc_vu_chuc_nangs')->updateOrInsert([
                    'ma_chuc_vu'   => $idChucVuDich,
                    'ma_chuc_nang' => $cnId,
                ]);
            }

            if (Schema::hasTable('phan_quyens')) {
                $exists = PhanQuyen::where('ma_chuc_vu', $idChucVuDich)->where('ma_chuc_nang', $cnId)->exists();
                if (!$exists) {
                    PhanQuyen::create([
                        'ma_nguoi_dung' => $idNguoiDung,
                        'ma_chuc_vu'    => $idChucVuDich,
                        'ma_chuc_nang'  => $cnId,
                    ]);
                }
            }

            $count++;
        }

        return response()->json([
            'status'  => 1,
            'message' => "Sao chép thành công {$count} quyền hạn!",
        ]);
    }

    /**
     * Khôi phục quyền mặc định theo chuẩn Seeder (ChucVuChucNangSeeder)
     */
    public function khoiPhucMacDinh(Request $request)
    {
        $idChucVu = (string) ($request->ma_chuc_vu ?? $request->id_chuc_vu ?? $request->id_quyen);
        if (!$idChucVu) {
            return response()->json([
                'status'  => 0,
                'message' => 'Chưa chọn chức vụ cần khôi phục mặc định!',
            ]);
        }

        // Bản đồ quyền chuẩn theo Seeder ChucVuChucNangSeeder
        $defaultMap = [
            1  => range(1, 48),                                          // Quản trị viên (Toàn quyền 48 chức năng)
            2  => [15, 16, 17, 18, 21, 22, 23, 27, 28, 29, 31, 32, 33, 34, 35, 36, 37, 42, 43, 45], // Đối tác
            3  => [15, 22, 32],                                          // Du khách
            4  => [11, 12, 13, 14, 15, 19, 20, 22, 26, 37, 38, 39, 40, 41], // Kiểm duyệt viên
            5  => [15, 17, 21, 22, 27, 28, 29],                         // Điều hành tour
            6  => [1, 15, 27, 30, 37, 40, 41],                          // Chăm sóc khách hàng
            7  => [27, 31, 42, 43, 44, 45],                             // Kế toán tài chính
            8  => [15, 22, 27],                                          // Hướng dẫn viên
            9  => [11, 12, 13, 14, 22, 23, 24, 26, 44],                 // Quản lý đối tác / địa điểm
            10 => [15, 32, 33, 34, 35, 36, 42, 43, 45],                 // Chuyên viên marketing
        ];

        $targetFuncs = $defaultMap[$idChucVu] ?? [];

        // Xóa sạch quyền cũ của chức vụ này trong chuc_vu_chuc_nangs & phan_quyens
        if (Schema::hasTable('chuc_vu_chuc_nangs')) {
            DB::table('chuc_vu_chuc_nangs')->where('ma_chuc_vu', $idChucVu)->delete();
            $insertBatch = array_map(function($fId) use ($idChucVu) {
                return ['ma_chuc_vu' => $idChucVu, 'ma_chuc_nang' => $fId];
            }, $targetFuncs);
            if (!empty($insertBatch)) {
                DB::table('chuc_vu_chuc_nangs')->insert($insertBatch);
            }
        }

        if (Schema::hasTable('phan_quyens')) {
            PhanQuyen::where('ma_chuc_vu', $idChucVu)->delete();
            foreach ($targetFuncs as $fId) {
                PhanQuyen::create([
                    'ma_nguoi_dung' => 1,
                    'ma_chuc_vu'    => $idChucVu,
                    'ma_chuc_nang'  => $fId,
                ]);
            }
        }

        return response()->json([
            'status'  => 1,
            'message' => "Đã khôi phục quyền mặc định thành công theo Seeder hệ thống (" . count($targetFuncs) . " chức năng)!",
        ]);
    }
}
