<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiDiaDiemRequest;
use App\Http\Requests\UpdateDiaDiemRequest;
use App\Models\DiaDiem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DiaDiemController extends Controller
{
    /**
     * Lấy danh sách địa điểm du lịch (POI) phục vụ kiểm duyệt & quản trị
     */
    public function getData(Request $request)
    {
        $query = DiaDiem::leftJoin('ho_so_doi_tacs', 'dia_diems.nguoi_tao_id', '=', 'ho_so_doi_tacs.ma_nguoi_dai_dien')
            ->leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->leftJoin('nguoi_dungs', 'dia_diems.nguoi_tao_id', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->leftJoin('xa_phuongs', 'dia_diems.ma_xa', '=', 'xa_phuongs.ma_xa')
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ma_dia_diem as id',
                'dia_diems.ma_danh_muc',
                'danh_muc_dia_diems.ten_danh_muc',
                'dia_diems.ma_xa',
                'xa_phuongs.ten_xa as ten_phuong_xa',
                'dia_diems.nguoi_tao_id',
                'nguoi_dungs.ho_va_ten as ten_nguoi_tao',
                'dia_diems.ten_dia_diem',
                'dia_diems.hinh_anh',
                'dia_diems.hinh_anh as hinh_anh_dai_dien',
                'dia_diems.mo_ta',
                'dia_diems.dia_chi',
                'dia_diems.osm_id',
                'dia_diems.osm_id as ofm_id',
                'dia_diems.kinh_do',
                'dia_diems.vi_do',
                'dia_diems.gio_mo_cua',
                'dia_diems.gio_dong_cua',
                'dia_diems.gia_tham_khao',
                'dia_diems.link_dat_phong',
                'dia_diems.thoi_luong_tham_quan',
                'dia_diems.trang_thai_duyet',
                'dia_diems.nguoi_duyet_id',
                'dia_diems.ly_do_tu_choi',
                'dia_diems.created_at',
                'dia_diems.updated_at',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac',
                'ho_so_doi_tacs.so_dien_thoai as sdt_doi_tac',
                'ho_so_doi_tacs.email_lien_he as email_doi_tac'
            );

        if ($request->has('trang_thai_duyet') && !empty($request->trang_thai_duyet)) {
            $query->where('dia_diems.trang_thai_duyet', $request->trang_thai_duyet);
        }

        $list = $query->orderBy('dia_diems.created_at', 'desc')->get();

        $diaDiemIds = $list->pluck('ma_dia_diem')->all();

        // Lấy danh sách thẻ sở thích gắn liền với địa điểm
        $tags = DB::table('dia_diem_thes')
            ->join('the_so_thichs', 'dia_diem_thes.ma_the', '=', 'the_so_thichs.ma_the')
            ->whereIn('dia_diem_thes.ma_dia_diem', $diaDiemIds)
            ->select('dia_diem_thes.ma_dia_diem', 'the_so_thichs.ma_the', 'the_so_thichs.ten_the', 'the_so_thichs.nhom_the')
            ->get()
            ->groupBy('ma_dia_diem');

        foreach ($list as $item) {
            $item->the_so_thich = $tags->get($item->ma_dia_diem, []);
        }

        // Thống kê nhanh KPI
        $stats = [
            'tong_so'     => DiaDiem::count(),
            'da_duyet'    => DiaDiem::whereIn('trang_thai_duyet', ['da_duyet', 'DaDuyet', 'approved'])->count(),
            'cho_duyet'   => DiaDiem::whereIn('trang_thai_duyet', ['cho_duyet', 'ChoDuyet', 'pending'])->count(),
            'can_bo_sung' => DiaDiem::whereIn('trang_thai_duyet', ['can_bo_sung', 'CanBoSung', 'supplement'])->count(),
            'tu_choi'     => DiaDiem::whereIn('trang_thai_duyet', ['tu_choi', 'TuChoi', 'rejected'])->count(),
        ];

        $danhMucs = DB::table('danh_muc_dia_diems')->select('ma_danh_muc', 'ten_danh_muc', 'bieu_tuong')->get();
        $theSoThichs = DB::table('the_so_thichs')->select('ma_the', 'ten_the', 'nhom_the')->get();
        $quanHuyens = DB::table('quan_huyens')->select('ma_huyen', 'ten_huyen', 'loai_don_vi')->get();
        $xaPhuongs = DB::table('xa_phuongs')->select('ma_xa', 'ten_xa', 'loai_don_vi')->get();

        return response()->json([
            'status'        => true,
            'data'          => $list,
            'stats'         => $stats,
            'danh_mucs'     => $danhMucs,
            'the_so_thichs' => $theSoThichs,
            'quan_huyens'   => $quanHuyens,
            'xa_phuongs'    => $xaPhuongs,
        ]);
    }

    /**
     * Phê duyệt hoặc Từ chối địa điểm
     */
    public function duyetDiaDiem(Request $request)
    {
        $id = $request->ma_dia_diem ?? $request->id;
        $diaDiem = DiaDiem::where('ma_dia_diem', $id)->first();

        if (!$diaDiem) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy thông tin địa điểm cần kiểm duyệt!',
            ]);
        }

        $trang_thai = strtolower($request->trang_thai_duyet ?? 'da_duyet');
        if (in_array($trang_thai, ['approved', 'da_duyet', 'daduyet'])) {
            $trang_thai = 'da_duyet';
        } elseif (in_array($trang_thai, ['supplement', 'can_bo_sung', 'canbosung'])) {
            $trang_thai = 'can_bo_sung';
        } elseif (in_array($trang_thai, ['rejected', 'tu_choi', 'tuchoi'])) {
            $trang_thai = 'tu_choi';
        } elseif (in_array($trang_thai, ['pending', 'cho_duyet', 'choduyet'])) {
            $trang_thai = 'cho_duyet';
        }

        $user = Auth::guard('sanctum')->user();
        $adminId = $user ? ($user->ma_admin ?? ($user->ma_nguoi_dung ?? $user->id)) : ($request->nguoi_duyet_id ?? 'AD01');

        $diaDiem->trang_thai_duyet = $trang_thai;
        $diaDiem->nguoi_duyet_id = $adminId;
        if ($trang_thai === 'tu_choi') {
            $diaDiem->ly_do_tu_choi = $request->ly_do_tu_choi ?? 'Thông tin hồ sơ địa điểm chưa đầy đủ hoặc không đạt chuẩn.';
        } else if ($trang_thai === 'can_bo_sung') {
            $diaDiem->ly_do_tu_choi = $request->ly_do_tu_choi ?? 'Cần bổ sung thêm thông tin tọa độ OSM, ảnh thực tế hoặc giấy phép.';
        } else if ($trang_thai === 'da_duyet') {
            $diaDiem->ly_do_tu_choi = null;
        }
        $diaDiem->save();

        $actionText = match ($trang_thai) {
            'da_duyet' => 'Phê duyệt',
            'tu_choi' => 'Từ chối / Thu hồi',
            'can_bo_sung' => 'Yêu cầu bổ sung',
            default => 'Cập nhật',
        };

        $maNguoiNhan = $diaDiem->nguoi_tao_id ?? $diaDiem->ma_nguoi_de_xuat ?? null;
        if (!empty($maNguoiNhan)) {
            ThongBaoController::taoThongBao(
                (string) $maNguoiNhan,
                "{$actionText} đề xuất địa điểm: {$diaDiem->ten_dia_diem}",
                $diaDiem->ly_do_tu_choi
                    ? "Admin đã {$actionText} địa điểm '{$diaDiem->ten_dia_diem}'. Ghi chú: {$diaDiem->ly_do_tu_choi}"
                    : "Admin đã {$actionText} địa điểm '{$diaDiem->ten_dia_diem}' vào hệ thống.",
                'kiem_duyet',
                'doi_tac'
            );
        }

        return response()->json([
            'status'  => true,
            'message' => "{$actionText} địa điểm {$diaDiem->ten_dia_diem} thành công!",
            'data'    => $diaDiem,
        ]);
    }

    /**
     * Thêm mới địa điểm (POI)
     */
    public function store(ThemMoiDiaDiemRequest $request)
    {
        $user = Auth::guard('sanctum')->user();
        $nguoiTaoId = $user ? ($user->ma_admin ?? ($user->ma_nguoi_dung ?? $user->id)) : ($request->nguoi_tao_id ?? 'ND01');

        // Xác định trạng thái duyệt ban đầu
        $trangThaiDuyet = 'cho_duyet';
        if ($user instanceof \App\Models\Admin || ($user && isset($user->ma_admin))) {
            $trangThaiDuyet = $request->trang_thai_duyet ?? 'da_duyet';
        } elseif ($request->filled('trang_thai_duyet')) {
            $trangThaiDuyet = $request->trang_thai_duyet;
        }

        $hinhAnh = $request->hinh_anh ?? $request->image;
        if ($request->hasFile('file_hinh_anh') || $request->hasFile('hinh_anh')) {
            $file = $request->file('file_hinh_anh') ?? $request->file('hinh_anh');
            $uploadDir = public_path('uploads/dia_diem');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $fileName = 'diadiem_' . time() . '_' . \Illuminate\Support\Str::random(6) . '.' . $ext;
            $file->move($uploadDir, $fileName);
            $hinhAnh = $request->getSchemeAndHttpHost() . '/uploads/dia_diem/' . $fileName;
        }

        $diaDiem = DiaDiem::create([
            'ten_dia_diem'         => $request->ten_dia_diem ?? $request->name,
            'ma_danh_muc'          => $request->ma_danh_muc,
            'ma_xa'                => $request->ma_xa,
            'ma_huyen_cu'          => $request->ma_huyen_cu ?? $request->ma_huyen ?? null,
            'nguoi_tao_id'         => $nguoiTaoId,
            'hinh_anh'             => $hinhAnh,
            'mo_ta'                => $request->mo_ta ?? $request->subTag,
            'dia_chi'              => $request->dia_chi ?? $request->address,
            'kinh_do'              => $request->kinh_do,
            'vi_do'                => $request->vi_do,
            'osm_id'               => $request->osm_id ?? null,
            'gio_mo_cua'           => $request->gio_mo_cua ?? '07:00:00',
            'gio_dong_cua'         => $request->gio_dong_cua ?? '18:00:00',
            'gia_tham_khao'        => $request->gia_tham_khao ?? $request->price ?? 0,
            'link_dat_phong'       => $request->link_dat_phong ?? $request->booking_link ?? $request->hotel_link ?? null,
            'thoi_luong_tham_quan' => $request->thoi_luong_tham_quan ?? 60,
            'trang_thai_duyet'     => $trangThaiDuyet,
            'nguoi_duyet_id'       => ($trangThaiDuyet === 'da_duyet') ? $nguoiTaoId : null,
        ]);

        // Lưu thẻ sở thích gắn liền với địa điểm
        if ($request->has('the_so_thich')) {
            $tagsInput = $request->the_so_thich;
            $tagIds = is_array($tagsInput) ? $tagsInput : explode(',', $tagsInput);
            DB::table('dia_diem_thes')->where('ma_dia_diem', $diaDiem->ma_dia_diem)->delete();
            foreach ($tagIds as $tid) {
                $tid = intval(trim($tid));
                if ($tid > 0) {
                    DB::table('dia_diem_thes')->insert([
                        'ma_dia_diem' => $diaDiem->ma_dia_diem,
                        'ma_the'      => $tid,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            }
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo mới địa điểm thành công!',
            'data'    => $diaDiem,
        ]);
    }

    /**
     * Cập nhật địa điểm (POI)
     */
    public function update(UpdateDiaDiemRequest $request)
    {
        $id = $request->ma_dia_diem ?? $request->id;
        $diaDiem = DiaDiem::where('ma_dia_diem', $id)->first();
        if (!$diaDiem) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy địa điểm để cập nhật!',
            ]);
        }

        $updateData = [];

        if ($request->has('ten_dia_diem') || $request->has('name')) {
            $updateData['ten_dia_diem'] = $request->ten_dia_diem ?? $request->name;
        }
        if ($request->has('ma_danh_muc')) {
            $updateData['ma_danh_muc'] = $request->ma_danh_muc;
        }
        if ($request->has('ma_xa')) {
            $updateData['ma_xa'] = $request->ma_xa;
        }
        if ($request->has('ma_huyen_cu') || $request->has('ma_huyen')) {
            $updateData['ma_huyen_cu'] = $request->ma_huyen_cu ?? $request->ma_huyen;
        }
        if ($request->has('dia_chi') || $request->has('address')) {
            $updateData['dia_chi'] = $request->dia_chi ?? $request->address;
        }
        if ($request->has('mo_ta') || $request->has('subTag')) {
            $updateData['mo_ta'] = $request->mo_ta ?? $request->subTag;
        }
        if ($request->hasFile('file_hinh_anh') || $request->hasFile('hinh_anh')) {
            $file = $request->file('file_hinh_anh') ?? $request->file('hinh_anh');
            $uploadDir = public_path('uploads/dia_diem');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $fileName = 'diadiem_' . time() . '_' . \Illuminate\Support\Str::random(6) . '.' . $ext;
            $file->move($uploadDir, $fileName);
            $updateData['hinh_anh'] = $request->getSchemeAndHttpHost() . '/uploads/dia_diem/' . $fileName;
        } elseif ($request->has('hinh_anh') || $request->has('image')) {
            $updateData['hinh_anh'] = $request->hinh_anh ?? $request->image;
        }
        if ($request->has('kinh_do')) {
            $updateData['kinh_do'] = $request->kinh_do;
        }
        if ($request->has('vi_do')) {
            $updateData['vi_do'] = $request->vi_do;
        }
        if ($request->has('osm_id')) {
            $updateData['osm_id'] = $request->osm_id;
        }
        if ($request->has('gio_mo_cua')) {
            $updateData['gio_mo_cua'] = $request->gio_mo_cua;
        }
        if ($request->has('gio_dong_cua')) {
            $updateData['gio_dong_cua'] = $request->gio_dong_cua;
        }
        if ($request->has('gia_tham_khao') || $request->has('price')) {
            $updateData['gia_tham_khao'] = $request->gia_tham_khao ?? $request->price;
        }
        if ($request->has('link_dat_phong') || $request->has('booking_link') || $request->has('hotel_link')) {
            $updateData['link_dat_phong'] = $request->link_dat_phong ?? $request->booking_link ?? $request->hotel_link;
        }
        if ($request->has('thoi_luong_tham_quan')) {
            $updateData['thoi_luong_tham_quan'] = $request->thoi_luong_tham_quan;
        }
        if ($request->has('trang_thai_duyet')) {
            $updateData['trang_thai_duyet'] = $request->trang_thai_duyet;
        }

        $diaDiem->update($updateData);

        // Cập nhật thẻ sở thích
        if ($request->has('the_so_thich')) {
            $tagsInput = $request->the_so_thich;
            $tagIds = is_array($tagsInput) ? $tagsInput : explode(',', $tagsInput);
            DB::table('dia_diem_thes')->where('ma_dia_diem', $diaDiem->ma_dia_diem)->delete();
            foreach ($tagIds as $tid) {
                $tid = intval(trim($tid));
                if ($tid > 0) {
                    DB::table('dia_diem_thes')->insert([
                        'ma_dia_diem' => $diaDiem->ma_dia_diem,
                        'ma_the'      => $tid,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            }
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật thông tin địa điểm thành công!',
            'data'    => $diaDiem->fresh(),
        ]);
    }

    /**
     * Bật / Tắt trạng thái hiển thị địa điểm (1 <-> 0)
     */
    public function changeStatus(Request $request)
    {
        $id = $request->ma_dia_diem ?? $request->id;
        $diaDiem = DiaDiem::where('ma_dia_diem', $id)->first();

        if (!$diaDiem) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy địa điểm!',
            ]);
        }

        if ($request->has('trang_thai_duyet')) {
            $diaDiem->trang_thai_duyet = $request->trang_thai_duyet;
        } elseif ($request->has('trang_thai')) {
            $diaDiem->trang_thai_duyet = $request->trang_thai == 1 ? 'da_duyet' : 'cho_duyet';
        } else {
            // Đảo trạng thái: nếu đang là da_duyet thì chuyển sang cho_duyet (tạm ẩn), ngược lại duyệt
            $diaDiem->trang_thai_duyet = ($diaDiem->trang_thai_duyet === 'da_duyet') ? 'cho_duyet' : 'da_duyet';
        }

        $user = Auth::guard('sanctum')->user();
        if ($user) {
            $diaDiem->nguoi_duyet_id = $user->ma_admin ?? ($user->ma_nguoi_dung ?? $user->id);
        }
        $diaDiem->save();

        return response()->json([
            'status'  => true,
            'message' => "Cập nhật trạng thái địa điểm {$diaDiem->ten_dia_diem} thành công!",
            'data'    => $diaDiem,
        ]);
    }

    /**
     * Xóa địa điểm (Soft Delete)
     */
    public function destroy(Request $request)
    {
        $id = $request->ma_dia_diem ?? $request->id;
        $diaDiem = DiaDiem::where('ma_dia_diem', $id)->first();

        if (!$diaDiem) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy địa điểm để xóa!',
            ]);
        }

        $diaDiem->delete();

        return response()->json([
            'status'  => true,
            'message' => "Đã xóa địa điểm {$diaDiem->ten_dia_diem} thành công!",
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }

    /**
     * Lấy danh sách địa điểm công khai phục vụ khách hàng khám phá
     */
    public function getDataCongKhai(Request $request)
    {
        $query = DiaDiem::leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->leftJoin('xa_phuongs', 'dia_diems.ma_xa', '=', 'xa_phuongs.ma_xa')
            ->leftJoin('quan_huyens', 'xa_phuongs.ma_huyen', '=', 'quan_huyens.ma_huyen')
            ->where('dia_diems.trang_thai_duyet', 'da_duyet')
            ->whereNull('dia_diems.deleted_at');

        if ($request->has('key_search') && trim($request->key_search) !== '') {
            $kw = trim($request->key_search);
            $query->where(function ($q) use ($kw) {
                $q->where('dia_diems.ten_dia_diem', 'like', "%{$kw}%")
                  ->orWhere('dia_diems.dia_chi', 'like', "%{$kw}%")
                  ->orWhere('dia_diems.mo_ta', 'like', "%{$kw}%");
            });
        }

        if ($request->has('ma_danh_muc') && $request->ma_danh_muc !== 'all' && !empty($request->ma_danh_muc)) {
            $query->where('dia_diems.ma_danh_muc', $request->ma_danh_muc);
        }

        if ($request->has('ma_huyen') && $request->ma_huyen !== 'all' && !empty($request->ma_huyen)) {
            $query->where('xa_phuongs.ma_huyen', $request->ma_huyen);
        }

        if ($request->has('ma_xa') && $request->ma_xa !== 'all' && !empty($request->ma_xa)) {
            $query->where('dia_diems.ma_xa', $request->ma_xa);
        }

        $diaDiems = $query->select(
            'dia_diems.ma_dia_diem',
            'dia_diems.ma_dia_diem as id',
            'dia_diems.ten_dia_diem as name',
            'dia_diems.hinh_anh',
            'dia_diems.dia_chi',
            'dia_diems.mo_ta as description',
            'dia_diems.kinh_do',
            'dia_diems.vi_do',
            'dia_diems.osm_id',
            'dia_diems.gia_tham_khao',
            'dia_diems.gio_mo_cua',
            'dia_diems.gio_dong_cua',
            'dia_diems.thoi_luong_tham_quan',
            'dia_diems.ma_danh_muc',
            'dia_diems.ma_xa',
            'danh_muc_dia_diems.ten_danh_muc as category_name',
            'xa_phuongs.ten_xa',
            'xa_phuongs.ma_huyen',
            'quan_huyens.ten_huyen'
        )->get();

        $poiIds = $diaDiems->pluck('ma_dia_diem')->toArray();

        $ratingsMap = [];
        $tagsMap = [];
        if (!empty($poiIds)) {
            $ratingRows = \App\Models\DanhGia::whereIn('ma_dia_diem', $poiIds)
                ->where('trang_thai', 'hien_thi')
                ->selectRaw('ma_dia_diem, AVG(so_sao) as avg_star, COUNT(*) as total_rev')
                ->groupBy('ma_dia_diem')
                ->get();
            foreach ($ratingRows as $r) {
                $ratingsMap[$r->ma_dia_diem] = [
                    'avg'   => round((float)$r->avg_star, 1),
                    'count' => (int)$r->total_rev,
                ];
            }

            $tagRows = DB::table('dia_diem_thes')
                ->join('the_so_thichs', 'dia_diem_thes.ma_the', '=', 'the_so_thichs.ma_the')
                ->whereIn('dia_diem_thes.ma_dia_diem', $poiIds)
                ->select('dia_diem_thes.ma_dia_diem', 'the_so_thichs.ten_the', 'the_so_thichs.ma_the')
                ->get();
            $tagIdsMap = [];
            foreach ($tagRows as $tr) {
                $tagsMap[$tr->ma_dia_diem][] = $tr->ten_the;
                $tagIdsMap[$tr->ma_dia_diem][] = $tr->ma_the;
            }
        }

        // Lấy danh mục, toàn bộ quận huyện và xã phường từ DB (không giới hạn tỉnh thành)
        $categories = \App\Models\DanhMucDiaDiem::select('ma_danh_muc as id', 'ten_danh_muc as name')->get();
        $districts = \App\Models\QuanHuyen::select('ma_huyen as id', 'ten_huyen as name')
            ->orderBy('ten_huyen')
            ->get();
        $wards = \App\Models\XaPhuong::where('dang_hoat_dong', 1)
            ->select('ma_xa as id', 'ma_huyen', 'ten_xa as name')
            ->orderBy('ten_xa')
            ->get();
        $allTags = \App\Models\TheSoThich::select('ma_the', 'ten_the', 'nhom_the')->get();

        // Danh sách yêu thích của user hiện tại nếu đã đăng nhập
        $favoriteIds = [];
        $user = Auth::guard('sanctum')->user();
        if (!$user && $request->bearerToken()) {
            $tk = \Laravel\Sanctum\PersonalAccessToken::findToken($request->bearerToken());
            if ($tk) {
                $user = $tk->tokenable;
            }
        }
        if ($user) {
            $uid = $user->ma_nguoi_dung ?? $user->id;
            $favoriteIds = \App\Models\DiaDiemYeuThich::where('ma_nguoi_dung', $uid)
                ->pluck('ma_dia_diem')
                ->map(fn($x) => (string)$x)
                ->toArray();
        }

        // Tâm Đà Nẵng (Cầu Rồng / Hải Châu) để tính khoảng cách Haversine thật
        $centerLat = 16.0612;
        $centerLng = 108.2278;

        $formatted = $diaDiems->map(function ($item) use ($ratingsMap, $tagsMap, $tagIdsMap, $centerLat, $centerLng) {
            $districtText = trim(($item->ten_xa ? $item->ten_xa . ', ' : '') . ($item->ten_huyen ?? 'Đà Nẵng'));
            $gia = (float)($item->gia_tham_khao ?? 0);
            $isFree = $gia <= 0;
            $openStr = $item->gio_mo_cua ? substr($item->gio_mo_cua, 0, 5) : '07:00';
            $closeStr = $item->gio_dong_cua ? substr($item->gio_dong_cua, 0, 5) : '18:00';
            $hours = $openStr . ' – ' . $closeStr;

            $lat = (float)($item->vi_do ?: $centerLat);
            $lng = (float)($item->kinh_do ?: $centerLng);
            $distKm = $this->calcHaversineKm($centerLat, $centerLng, $lat, $lng);
            $driveMins = max(3, (int)round(($distKm / 32) * 60));

            $ratingInfo = $ratingsMap[$item->ma_dia_diem] ?? ['avg' => 4.8, 'count' => 0];
            $tags = $tagsMap[$item->ma_dia_diem] ?? array_filter([$item->category_name, $isFree ? 'Miễn phí' : 'Tham quan']);
            $tagIds = $tagIdsMap[$item->ma_dia_diem] ?? [];

            $poiId = (string)($item->ma_dia_diem ?? $item->id);

            return [
                'id'              => $poiId,
                'ma_dia_diem'     => $poiId,
                'slug'            => 'poi-' . $poiId,
                'name'            => $item->name,
                'district'        => $districtText,
                'ma_huyen'        => (string)$item->ma_huyen,
                'ma_xa'           => (string)$item->ma_xa,
                'rating'          => number_format($ratingInfo['avg'], 1),
                'review_count'    => $ratingInfo['count'],
                'description'     => $item->description ?: 'Địa điểm du lịch nổi tiếng tại thành phố Đà Nẵng.',
                'image'           => $item->hinh_anh ?: 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=700&auto=format&fit=crop&q=80',
                'gia_tham_khao'   => $gia,
                'priceBadgeText'  => $isFree ? 'MIỄN PHÍ' : number_format($gia, 0, ',', '.') . 'đ',
                'priceBadgeClass' => $isFree ? 'badge-pink' : 'badge-purple',
                'ticketPrice'     => $isFree ? 'Vé: Miễn phí (0đ)' : 'Vé: ' . number_format($gia, 0, ',', '.') . 'đ',
                'valhallaDriveTime' => "{$driveMins} phút lái xe",
                'distance'        => number_format($distKm, 1, '.', ''),
                'hours'           => $hours,
                'gio_mo_cua'      => $openStr,
                'gio_dong_cua'    => $closeStr,
                'category'        => (string)$item->ma_danh_muc,
                'category_name'   => $item->category_name ?? 'Khám phá',
                'lat'             => $lat,
                'lng'             => $lng,
                'tags'            => array_values(array_unique(array_slice($tags, 0, 4))),
                'tag_ids'         => $tagIds,
            ];
        });

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy danh sách địa điểm thành công.',
            'data'    => [
                'locations'    => $formatted,
                'categories'   => $categories,
                'districts'    => $districts,
                'wards'        => $wards,
                'tags'         => $allTags,
                'favorite_ids' => $favoriteIds,
            ],
        ], 200);
    }

    private function calcHaversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($earthRadius * $c, 1);
    }

    /**
     * Chi tiết 1 địa điểm du lịch kèm đánh giá & địa điểm lân cận
     */
    public function chiTietDiaDiem(Request $request)
    {
        $id = $request->ma_dia_diem ?? $request->id;
        $query = DiaDiem::leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->leftJoin('xa_phuongs', 'dia_diems.ma_xa', '=', 'xa_phuongs.ma_xa')
            ->leftJoin('quan_huyens', 'xa_phuongs.ma_huyen', '=', 'quan_huyens.ma_huyen')
            ->where('dia_diems.trang_thai_duyet', 'da_duyet')
            ->whereNull('dia_diems.deleted_at')
            ->select(
                'dia_diems.*',
                'danh_muc_dia_diems.ten_danh_muc',
                'xa_phuongs.ten_xa',
                'quan_huyens.ten_huyen'
            );

        $poi = $id ? (clone $query)->where('dia_diems.ma_dia_diem', $id)->first() : null;
        if (!$poi) {
            $poi = $query->first();
        }

        if (!$poi) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy địa điểm.',
            ], 200);
        }

        // Đánh giá đã duyệt
        $reviews = \App\Models\DanhGia::join('nguoi_dungs', 'danh_gias.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->where('danh_gias.ma_dia_diem', $poi->ma_dia_diem)
            ->where('danh_gias.trang_thai', 'hien_thi')
            ->select(
                'danh_gias.ma_danh_gia',
                'danh_gias.so_sao',
                'danh_gias.noi_dung',
                'danh_gias.created_at',
                'nguoi_dungs.ho_va_ten',
                'nguoi_dungs.anh_dai_dien',
                'nguoi_dungs.dia_chi as nguoi_dung_dia_chi'
            )
            ->orderBy('danh_gias.created_at', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    'ma_danh_gia' => $r->ma_danh_gia,
                    'so_sao'      => (int)$r->so_sao,
                    'noi_dung'    => $r->noi_dung,
                    'ho_va_ten'   => $r->ho_va_ten ?: 'Du khách SmartTrip',
                    'anh_dai_dien'=> $r->anh_dai_dien ?: ('https://ui-avatars.com/api/?name=' . urlencode($r->ho_va_ten ?: 'Du Khach') . '&background=126782&color=fff&size=128&bold=true'),
                    'nguon'       => $r->nguoi_dung_dia_chi ?: 'Du khách SmartTrip',
                    'ngay'        => $r->created_at ? date('d/m/Y', strtotime($r->created_at)) : '',
                ];
            });

        $totalRev = $reviews->count();
        $avgRating = $totalRev > 0 ? round($reviews->avg('so_sao'), 1) : 4.8;
        $star5 = $totalRev > 0 ? round(($reviews->where('so_sao', 5)->count() / $totalRev) * 100) : 85;
        $star4 = $totalRev > 0 ? round(($reviews->where('so_sao', 4)->count() / $totalRev) * 100) : 10;
        $starLow = max(0, 100 - $star5 - $star4);

        $tags = DB::table('dia_diem_thes')
            ->join('the_so_thichs', 'dia_diem_thes.ma_the', '=', 'the_so_thichs.ma_the')
            ->where('dia_diem_thes.ma_dia_diem', $poi->ma_dia_diem)
            ->pluck('the_so_thichs.ten_the')
            ->map(fn($t) => '#' . str_replace(' ', '', $t))
            ->values();

        // Trạng thái yêu thích nếu đã đăng nhập
        $isFavorited = false;
        $user = Auth::guard('sanctum')->user();
        if (!$user && $request->bearerToken()) {
            $tk = \Laravel\Sanctum\PersonalAccessToken::findToken($request->bearerToken());
            if ($tk) {
                $user = $tk->tokenable;
            }
        }
        if ($user) {
            $uid = $user->ma_nguoi_dung ?? $user->id;
            $isFavorited = \App\Models\DiaDiemYeuThich::where('ma_nguoi_dung', $uid)
                ->where('ma_dia_diem', $poi->ma_dia_diem)
                ->exists();
        }

        // Bộ ảnh chất lượng cao của địa điểm hiện tại
        $mainImg = $poi->hinh_anh ?: 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=1200&auto=format&fit=crop&q=85';
        $gallery = [
            [
                'url'   => $mainImg,
                'title' => 'Toàn cảnh - ' . $poi->ten_dia_diem,
                'tag'   => 'Ảnh chính',
            ],
        ];

        $extraPhotos = [
            'thien_nhien' => [
                'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=1000&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1000&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=1000&auto=format&fit=crop&q=80',
            ],
            'van_hoa' => [
                'https://images.unsplash.com/photo-1518998053901-5348d3961a04?w=1000&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1548013146-72479768bada?w=1000&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1000&auto=format&fit=crop&q=80',
            ],
            'check_in' => [
                'https://images.unsplash.com/photo-1557160854-e1e89fdd3286?w=1000&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?w=1000&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1508614589041-895b88991e3e?w=1000&auto=format&fit=crop&q=80',
            ],
            'default' => [
                'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=1000&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1000&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1570789210967-2cac24afeb00?w=1000&auto=format&fit=crop&q=80',
            ]
        ];

        $pool = $extraPhotos['default'];
        $nameLower = mb_strtolower($poi->ten_dia_diem);
        if (str_contains($nameLower, 'biển') || str_contains($nameLower, 'bãi') || str_contains($nameLower, 'suối') || str_contains($nameLower, 'rừng') || str_contains($nameLower, 'thác')) {
            $pool = $extraPhotos['thien_nhien'];
        } elseif (str_contains($nameLower, 'chùa') || str_contains($nameLower, 'bảo tàng') || str_contains($nameLower, 'di tích') || str_contains($nameLower, 'cổ') || str_contains($nameLower, 'làng nghề')) {
            $pool = $extraPhotos['van_hoa'];
        } elseif (str_contains($nameLower, 'cầu') || str_contains($nameLower, 'park') || str_contains($nameLower, 'chợ') || str_contains($nameLower, 'bà nà')) {
            $pool = $extraPhotos['check_in'];
        }

        $captions = ['Góc nhìn không gian', 'Góc check-in nghệ thuật', 'Cảnh quan đặc trưng'];
        foreach ($pool as $idx => $url) {
            $gallery[] = [
                'url'   => $url,
                'title' => ($captions[$idx] ?? 'Khung cảnh') . ' - ' . $poi->ten_dia_diem,
                'tag'   => $captions[$idx] ?? 'Trải nghiệm',
            ];
        }

        // Danh sách địa điểm lân cận gần nhất theo tọa độ
        $poiLat = (float)($poi->vi_do ?: 16.0612);
        $poiLng = (float)($poi->kinh_do ?: 108.2278);
        $nearbyPois = DiaDiem::where('trang_thai_duyet', 'da_duyet')
            ->whereNull('deleted_at')
            ->where('ma_dia_diem', '!=', $poi->ma_dia_diem)
            ->select('ma_dia_diem', 'ten_dia_diem', 'dia_chi', 'vi_do', 'kinh_do', 'hinh_anh', 'gia_tham_khao')
            ->get()
            ->map(function ($other) use ($poiLat, $poiLng) {
                $dist = $this->calcHaversineKm($poiLat, $poiLng, (float)$other->vi_do, (float)$other->kinh_do);
                $mins = max(3, (int)round(($dist / 32) * 60));
                return [
                    'ma_dia_diem'   => $other->ma_dia_diem,
                    'ten_dia_diem'  => $other->ten_dia_diem,
                    'dia_chi'       => $other->dia_chi,
                    'hinh_anh'      => $other->hinh_anh ?: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&auto=format&fit=crop&q=80',
                    'gia_tham_khao' => (float)($other->gia_tham_khao ?? 0),
                    'distance_km'   => $dist,
                    'duration_min'  => $mins,
                    'vi_do'         => (float)$other->vi_do,
                    'kinh_do'       => (float)$other->kinh_do,
                ];
            })
            ->sortBy('distance_km')
            ->take(5)
            ->values();

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy chi tiết địa điểm thành công.',
            'data'    => [
                'poi'              => $poi,
                'gallery'          => $gallery,
                'tags'             => $tags,
                'reviews'          => $reviews,
                'avg_rating'       => $avgRating,
                'total_review'     => $totalRev,
                'is_favorited'     => $isFavorited,
                'nearby_pois'      => $nearbyPois,
                'rating_breakdown' => [
                    'star5'    => $star5,
                    'star4'    => $star4,
                    'star_low' => $starLow,
                ],
            ],
        ], 200);
    }
}
