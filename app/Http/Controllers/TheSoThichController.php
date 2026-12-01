<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\TheSoThich;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TheSoThichController extends Controller
{
    public function getData()
    {
        $tags = TheSoThich::select(
            'the_so_thichs.ma_the',
            'the_so_thichs.ma_the as id',
            'the_so_thichs.ma_the as ma_tag',
            'the_so_thichs.ten_the',
            'the_so_thichs.ten_the as ten_tag',
            'the_so_thichs.ten_the as name',
            'the_so_thichs.nhom_the',
            'the_so_thichs.nhom_the as category',
            'the_so_thichs.mo_ta',
            'the_so_thichs.created_at',
            DB::raw('(SELECT COUNT(*) FROM dia_diem_thes WHERE dia_diem_thes.ma_the = the_so_thichs.ma_the) as poiCount'),
            DB::raw('(SELECT COUNT(*) FROM so_thich_du_khachs WHERE so_thich_du_khachs.ma_the = the_so_thichs.ma_the) as interactCount')
        )->orderBy('the_so_thichs.ma_the', 'asc')->get();

        return response()->json([
            'status' => 1,
            'data'   => $tags,
        ]);
    }

    public function store(ThemMoiTagRequest $request)
    {
        $ten_the = $request->ten_the ?? $request->ten_tag ?? $request->name;
        if (!$ten_the) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tên thẻ sở thích không được để trống!',
            ]);
        }

        $tag = TheSoThich::create([
            'ten_the'  => $ten_the,
            'nhom_the' => $request->nhom_the ?? $request->category ?? 'Trải nghiệm',
            'mo_ta'    => $request->mo_ta ?? 'Thẻ phân loại sở thích du lịch AI',
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Thêm mới thẻ sở thích thành công!',
            'data'    => $tag,
        ]);
    }

    public function create(ThemMoiTagRequest $request)
    {
        return $this->store($request);
    }

    public function update(UpdateTagRequest $request)
    {
        $id = $request->ma_the ?? $request->ma_tag ?? $request->id;
        $tag = TheSoThich::where('ma_the', $id)->first();

        if (!$tag) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy thẻ sở thích cần cập nhật!',
            ]);
        }

        $tag->update([
            'ten_the'  => $request->ten_the ?? $request->ten_tag ?? $request->name ?? $tag->ten_the,
            'nhom_the' => $request->nhom_the ?? $request->category ?? $tag->nhom_the,
            'mo_ta'    => $request->mo_ta ?? $tag->mo_ta,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thẻ sở thích thành công!',
            'data'    => $tag,
        ]);
    }

    public function destroy(Request $request)
    {
        $id = $request->ma_the ?? $request->ma_tag ?? $request->id;
        $tag = TheSoThich::where('ma_the', $id)->first();

        if ($tag) {
            $tag->delete();
            return response()->json([
                'status'  => 1,
                'message' => 'Xóa thẻ sở thích thành công!',
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy thẻ sở thích để xóa!',
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }
}
