<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiDanhMucDiaDiemRequest;
use App\Http\Requests\UpdateDanhMucDiaDiemRequest;
use App\Models\DanhMucDiaDiem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DanhMucDiaDiemController extends Controller
{
    public function getData()
    {
        $categories = DanhMucDiaDiem::select(
            'danh_muc_dia_diems.ma_danh_muc',
            'danh_muc_dia_diems.ma_danh_muc as id',
            'danh_muc_dia_diems.ten_danh_muc',
            'danh_muc_dia_diems.bieu_tuong',
            'danh_muc_dia_diems.created_at',
            'danh_muc_dia_diems.updated_at',
            DB::raw('(select count(*) from dia_diems where dia_diems.ma_danh_muc = danh_muc_dia_diems.ma_danh_muc and dia_diems.deleted_at is null) as total_poi')
        )
        ->orderBy('danh_muc_dia_diems.ma_danh_muc', 'asc')
        ->get();

        $totalPoi = DB::table('dia_diems')->whereNull('deleted_at')->count();

        $diaDiems = DB::table('dia_diems')
            ->whereNull('deleted_at')
            ->select('ma_dia_diem as id', 'ma_danh_muc', 'ten_dia_diem as name', 'hinh_anh as image', 'dia_chi as address', 'gia_tham_khao as price', 'vi_do', 'kinh_do')
            ->orderBy('ma_dia_diem', 'asc')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $categories,
            'dia_diems' => $diaDiems,
            'stats'  => [
                'total_categories' => $categories->count(),
                'total_poi'        => $totalPoi,
                'standard_ai'      => 98,
            ]
        ]);
    }

    public function store(ThemMoiDanhMucDiaDiemRequest $request)
    {
        if (!$request->filled('ten_danh_muc')) {
            return response()->json([
                'status'  => false,
                'message' => 'Tên danh mục không được để trống!',
            ]);
        }

        $cat = DanhMucDiaDiem::create([
            'ten_danh_muc' => $request->ten_danh_muc,
            'bieu_tuong'   => $request->bieu_tuong ?? 'bx-folder',
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Tạo danh mục địa điểm thành công!',
            'data'    => $cat
        ]);
    }

    public function create(ThemMoiDanhMucDiaDiemRequest $request)
    {
        return $this->store($request);
    }

    public function update(UpdateDanhMucDiaDiemRequest $request)
    {
        $id = $request->ma_danh_muc ?? $request->id;
        $cat = DanhMucDiaDiem::where('ma_danh_muc', $id)->first();

        if (!$cat) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy danh mục để cập nhật!',
            ]);
        }

        if ($request->filled('ten_danh_muc')) {
            $cat->ten_danh_muc = $request->ten_danh_muc;
        }
        if ($request->filled('bieu_tuong')) {
            $cat->bieu_tuong = $request->bieu_tuong;
        }

        $cat->save();

        return response()->json([
            'status'  => true,
            'message' => 'Cập nhật danh mục thành công!',
            'data'    => $cat
        ]);
    }

    public function destroy(Request $request)
    {
        $id = $request->ma_danh_muc ?? $request->id;
        $cat = DanhMucDiaDiem::where('ma_danh_muc', $id)->first();

        if (!$cat) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy danh mục để xóa!',
            ]);
        }

        // Reassign or keep POIs safe
        DB::table('dia_diems')->where('ma_danh_muc', $id)->update(['ma_danh_muc' => 1]);

        $cat->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Xóa danh mục thành công! Các POI đã được điều chuyển về danh mục mặc định.',
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }
}

