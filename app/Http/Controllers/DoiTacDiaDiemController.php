<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiDeXuatDiaDiemRequest;
use App\Models\DanhMucDiaDiem;
use App\Models\DiaDiem;
use App\Models\DiaDiemThe;
use App\Models\QuanHuyen;
use App\Models\TheSoThich;
use App\Models\XaPhuong;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoiTacDiaDiemController extends Controller
{
    use HasActiveDoiTac;

    public function getDeXuatDiaDiemData(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $user = Auth::guard('sanctum')->user();
        $partnerUserIds = array_filter([$user?->ma_nguoi_dung, $doiTac->ma_nguoi_dai_dien]);

        // Prioritize proposals created by this partner, or proposals awaiting review / partner proposals
        $diaDiems = DiaDiem::leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ma_dia_diem as id',
                'dia_diems.ten_dia_diem',
                'dia_diems.ma_danh_muc',
                'dia_diems.ma_huyen_cu',
                'dia_diems.ma_xa',
                'dia_diems.dia_chi',
                'dia_diems.vi_do',
                'dia_diems.kinh_do',
                'dia_diems.hinh_anh',
                'dia_diems.mo_ta',
                'dia_diems.gio_mo_cua',
                'dia_diems.gio_dong_cua',
                'dia_diems.gia_tham_khao',
                'dia_diems.link_dat_phong',
                'dia_diems.thoi_luong_tham_quan',
                'dia_diems.trang_thai_duyet',
                'dia_diems.nguoi_tao_id',
                'dia_diems.created_at',
                'danh_muc_dia_diems.ten_danh_muc'
            )
            ->where(function ($query) use ($partnerUserIds) {
                $query->whereIn('dia_diems.nguoi_tao_id', $partnerUserIds)
                    ->orWhereIn('dia_diems.trang_thai_duyet', ['cho_duyet', 'can_bo_sung', 'tu_choi']);
            })
            ->orderBy('dia_diems.ma_dia_diem', 'desc')
            ->get();

        $maDiaDiems = $diaDiems->pluck('ma_dia_diem')->filter()->values();
        $thesByDiaDiem = $maDiaDiems->isEmpty()
            ? collect()
            : DiaDiemThe::join('the_so_thichs', 'dia_diem_thes.ma_the', '=', 'the_so_thichs.ma_the')
                ->whereIn('dia_diem_thes.ma_dia_diem', $maDiaDiems)
                ->select('dia_diem_thes.ma_dia_diem', 'the_so_thichs.ma_the', 'the_so_thichs.ten_the')
                ->get()
                ->groupBy('ma_dia_diem');

        $diaDiems->transform(function ($item) use ($thesByDiaDiem) {
            $item->thes = $thesByDiaDiem->get($item->ma_dia_diem, collect())->map(function ($t) {
                return [
                    'ma_the'  => $t->ma_the,
                    'ten_the' => $t->ten_the,
                ];
            })->values();
            return $item;
        });

        $danhMucs = DanhMucDiaDiem::select('ma_danh_muc', 'ten_danh_muc')->get();

        $quanHuyens = QuanHuyen::whereIn('ma_tinh', ['48', '49'])
            ->select('ma_huyen', 'ten_huyen', 'ma_tinh')
            ->orderBy('ma_tinh', 'asc')
            ->orderBy('ma_huyen', 'asc')
            ->get();

        $xaPhuongs = XaPhuong::whereIn('ma_tinh', ['48', '49'])
            ->select('ma_xa', 'ten_xa', 'ma_huyen', 'ma_tinh')
            ->orderBy('ten_xa', 'asc')
            ->get();

        $tags = TheSoThich::select('ma_the as id', 'ten_the as name', 'nhom_the')
            ->orderBy('ma_the', 'asc')
            ->get();

        return response()->json([
            'status'      => 1,
            'data'        => $diaDiems,
            'danh_mucs'   => $danhMucs,
            'quan_huyens' => $quanHuyens,
            'xa_phuongs'  => $xaPhuongs,
            'tags'        => $tags,
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        return $this->getDeXuatDiaDiemData($request);
    }

    public function storeDeXuatDiaDiem(ThemMoiDeXuatDiaDiemRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $user = Auth::guard('sanctum')->user();
        $nguoiTaoId = $user ? $user->ma_nguoi_dung : $doiTac->ma_nguoi_dai_dien;

        $diaDiem = DiaDiem::create([
            'ten_dia_diem'         => $request->ten_dia_diem,
            'ma_danh_muc'          => $request->ma_danh_muc ?: 1,
            'ma_huyen_cu'          => $request->ma_huyen_cu ?: null,
            'ma_xa'                => $request->ma_xa ?: '20198',
            'dia_chi'              => $request->dia_chi ?: 'Đà Nẵng',
            'vi_do'                => $request->vi_do ?: 16.0544,
            'kinh_do'              => $request->kinh_do ?: 108.2022,
            'hinh_anh'             => $request->hinh_anh ?: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
            'mo_ta'                => $request->mo_ta ?: 'Địa điểm du lịch trải nghiệm mới đề xuất tại Đà Nẵng.',
            'gio_mo_cua'           => $request->gio_mo_cua ?: '07:30',
            'gio_dong_cua'         => $request->gio_dong_cua ?: '18:00',
            'gia_tham_khao'        => $request->gia_tham_khao ?: 0,
            'link_dat_phong'       => $request->link_dat_phong ?: ($request->booking_link ?: null),
            'thoi_luong_tham_quan' => $request->thoi_luong_tham_quan ?: 60,
            'trang_thai_duyet'     => 'cho_duyet',
            'nguoi_tao_id'         => $nguoiTaoId,
        ]);

        // Save selected tags
        if ($request->filled('tags') && is_array($request->tags)) {
            foreach ($request->tags as $tagItem) {
                $tagId = null;
                $cleanTag = trim((string)$tagItem);
                $foundTag = TheSoThich::where('ma_the', $cleanTag)
                    ->orWhere('ten_the', $cleanTag)
                    ->first();
                if ($foundTag) {
                    $tagId = $foundTag->ma_the;
                } elseif (is_numeric($cleanTag)) {
                    $tagId = (int) $cleanTag;
                } else {
                    $tagId = $cleanTag;
                }

                if ($tagId) {
                    DiaDiemThe::firstOrCreate([
                        'ma_dia_diem' => $diaDiem->ma_dia_diem,
                        'ma_the'      => $tagId,
                    ]);
                }
            }
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đã gửi đề xuất địa điểm mới lên hệ thống thành công! Chờ ban quản trị thẩm định.',
            'data'    => $diaDiem,
        ]);
    }

    public function store(ThemMoiDeXuatDiaDiemRequest $request): JsonResponse
    {
        return $this->storeDeXuatDiaDiem($request);
    }

    public function destroyDeXuatDiaDiem(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $id = $request->input('ma_dia_diem') ?: $request->input('id');
        if (!$id) {
            return response()->json([
                'status'  => 0,
                'message' => 'Thiếu mã địa điểm cần xóa!',
            ]);
        }

        $diaDiem = DiaDiem::find($id);
        if (!$diaDiem) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy hồ sơ đề xuất địa điểm!',
            ]);
        }

        if ($diaDiem->trang_thai_duyet === 'da_duyet') {
            return response()->json([
                'status'  => 0,
                'message' => 'Địa điểm đã được ban quản trị phê duyệt chính thức, không thể xóa!',
            ]);
        }

        DiaDiemThe::where('ma_dia_diem', $id)->delete();
        $diaDiem->delete();

        return response()->json([
            'status'  => 1,
            'message' => 'Đã xóa và rút lại hồ sơ đề xuất địa điểm thành công!',
        ]);
    }
}
