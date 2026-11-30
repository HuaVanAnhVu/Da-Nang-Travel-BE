<?php

namespace App\Http\Controllers;

use App\Models\ChucVu;
use App\Http\Requests\ThemMoiChucVuRequest;
use App\Http\Requests\UpdateChucVuRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChucVuController extends Controller
{
    /**
     * Lấy danh sách chức vụ kèm số lượng nhân sự
     */
    public function getData()
    {
        $data = ChucVu::leftJoin('admins', function ($join) {
                $join->on('chuc_vus.ma_chuc_vu', '=', 'admins.ma_chuc_vu')
                     ->whereNull('admins.deleted_at');
            })
            ->select(
                'chuc_vus.ma_chuc_vu',
                'chuc_vus.ma_chuc_vu as id',
                'chuc_vus.ten_chuc_vu',
                'chuc_vus.mo_ta',
                'chuc_vus.trang_thai',
                'chuc_vus.created_at',
                DB::raw('COUNT(admins.ma_admin) as so_nhan_su')
            )
            ->groupBy('chuc_vus.ma_chuc_vu', 'chuc_vus.ten_chuc_vu', 'chuc_vus.mo_ta', 'chuc_vus.trang_thai', 'chuc_vus.created_at')
            ->orderBy('chuc_vus.ma_chuc_vu', 'asc')
            ->get();

        return response()->json([
            'status' => 1,
            'data'   => $data,
        ]);
    }

    /**
     * Thêm mới chức vụ
     */
    public function store(ThemMoiChucVuRequest $request)
    {
        // Kiểm tra trùng tên chức vụ
        $exists = ChucVu::where('ten_chuc_vu', trim($request->ten_chuc_vu))->first();
        if ($exists) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tên chức vụ này đã tồn tại trong hệ thống!',
            ]);
        }

        $dataCreate = [
            'ten_chuc_vu' => trim($request->ten_chuc_vu),
            'mo_ta'       => $request->mo_ta,
            'trang_thai'  => $request->has('trang_thai') ? (int) $request->trang_thai : 1,
        ];

        if ($request->filled('ma_chuc_vu')) {
            $dataCreate['ma_chuc_vu'] = trim((string) $request->ma_chuc_vu);
        }

        $chucVu = ChucVu::create($dataCreate);

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo chức vụ thành công',
            'data'    => $chucVu,
        ]);
    }

    // Alias cho store
    public function create(ThemMoiChucVuRequest $request)
    {
        return $this->store($request);
    }

    /**
     * Cập nhật chức vụ
     */
    public function update(UpdateChucVuRequest $request)
    {
        $id = $request->ma_chuc_vu ?? $request->id;
        $chucVu = ChucVu::where('ma_chuc_vu', $id)->first();
        if (!$chucVu) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu chức vụ!',
            ]);
        }

        // Kiểm tra trùng tên chức vụ khác
        $checkDup = ChucVu::where('ten_chuc_vu', trim($request->ten_chuc_vu))
            ->where('ma_chuc_vu', '<>', $id)
            ->first();
        if ($checkDup) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tên chức vụ này đã được sử dụng bởi chức vụ khác!',
            ]);
        }

        $dataUpdate = [
            'ten_chuc_vu' => trim($request->ten_chuc_vu),
            'mo_ta'       => $request->mo_ta,
        ];

        if ($request->has('trang_thai')) {
            $dataUpdate['trang_thai'] = (int) $request->trang_thai;
        }

        $chucVu->update($dataUpdate);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật chức vụ thành công',
            'data'    => $chucVu,
        ]);
    }

    /**
     * Xóa chức vụ
     */
    public function destroy(Request $request)
    {
        $id = $request->ma_chuc_vu ?? $request->id;
        $chucVu = ChucVu::where('ma_chuc_vu', $id)->first();

        if (!$chucVu) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu chức vụ!',
            ]);
        }

        // Không cho phép xóa Quản trị viên tối cao (CV01)
        if (in_array((string) $chucVu->ma_chuc_vu, ['CV01', '1'], true)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể xóa chức vụ Quản trị viên tối cao (quan_tri_vien)!',
            ]);
        }

        $chucVu->delete();

        return response()->json([
            'status'  => 1,
            'message' => 'Xóa chức vụ thành công',
        ]);
    }

    // Alias cho destroy
    public function delete(Request $request)
    {
        return $this->destroy($request);
    }

    /**
     * Đổi trạng thái hoạt động của chức vụ
     */
    public function changeStatus(Request $request)
    {
        $id = $request->ma_chuc_vu ?? $request->id;
        $chucVu = ChucVu::where('ma_chuc_vu', $id)->first();

        if (!$chucVu) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy dữ liệu chức vụ!',
            ]);
        }

        // Không cho phép khóa chức vụ Quản trị viên tối cao (CV01)
        if (in_array((string) $chucVu->ma_chuc_vu, ['CV01', '1'], true) && $chucVu->trang_thai == 1) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không thể tạm ngưng chức vụ Quản trị viên tối cao!',
            ]);
        }

        $chucVu->trang_thai = $chucVu->trang_thai == 1 ? 0 : 1;
        $chucVu->save();

        return response()->json([
            'status'     => 1,
            'message'    => 'Đổi trạng thái thành công',
            'trang_thai' => $chucVu->trang_thai,
        ]);
    }

    // Alias cho changeStatus
    public function doiTrangThai(Request $request)
    {
        return $this->changeStatus($request);
    }
}
