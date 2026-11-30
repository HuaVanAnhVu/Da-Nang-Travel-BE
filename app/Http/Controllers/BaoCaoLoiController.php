<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiBaoCaoLoiRequest;
use App\Http\Requests\UpdateBaoCaoLoiRequest;
use App\Models\BaoCaoViPham;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BaoCaoLoiController extends Controller
{
    public function getData()
    {
        $reports = BaoCaoViPham::leftJoin('nguoi_dungs', 'bao_cao_vi_phams.nguoi_bao_cao_id', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->leftJoin('dia_diems', 'bao_cao_vi_phams.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
            ->leftJoin('tour_du_lichs', 'bao_cao_vi_phams.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->leftJoin('admins', 'bao_cao_vi_phams.nguoi_xu_ly_id', '=', 'admins.ma_admin')
            ->select(
                'bao_cao_vi_phams.ma_bao_cao',
                'bao_cao_vi_phams.ma_bao_cao as id',
                'bao_cao_vi_phams.nguoi_bao_cao_id',
                'bao_cao_vi_phams.ma_dia_diem',
                'bao_cao_vi_phams.ma_tour',
                'bao_cao_vi_phams.ma_danh_gia',
                'bao_cao_vi_phams.loai_ly_do',
                'bao_cao_vi_phams.loai_ly_do as loai',
                'bao_cao_vi_phams.mo_ta',
                'bao_cao_vi_phams.trang_thai_xu_ly',
                'bao_cao_vi_phams.trang_thai_xu_ly as trang_thai',
                'bao_cao_vi_phams.nguoi_xu_ly_id',
                'bao_cao_vi_phams.ket_qua_xu_ly',
                'bao_cao_vi_phams.ket_qua_xu_ly as phan_hoi_admin',
                'bao_cao_vi_phams.ngay_xu_ly',
                'bao_cao_vi_phams.created_at',
                'nguoi_dungs.ho_va_ten as ten_nguoi_bao_cao',
                'nguoi_dungs.ho_va_ten as ten_khach_hang',
                'nguoi_dungs.email as email_khach_hang',
                'nguoi_dungs.so_dien_thoai',
                'nguoi_dungs.anh_dai_dien as avatar_khach_hang',
                'nguoi_dungs.anh_dai_dien as anh_dai_dien',
                'dia_diems.ten_dia_diem',
                'dia_diems.vi_do',
                'dia_diems.kinh_do',
                'dia_diems.dia_chi as dia_chi_dia_diem',
                'dia_diems.osm_id',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.diem_tap_trung',
                'tour_du_lichs.vi_tri_cu_the',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac',
                'admins.ho_ten as ten_admin_xu_ly'
            )
            ->orderBy('bao_cao_vi_phams.ma_bao_cao', 'desc')
            ->get();

        foreach ($reports as $r) {
            if (!$r->vi_do && $r->ma_tour) {
                $td = DB::table('tuyen_diem_tours')
                    ->join('dia_diems', 'tuyen_diem_tours.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
                    ->where('tuyen_diem_tours.ma_tour', $r->ma_tour)
                    ->orderBy('tuyen_diem_tours.thu_tu', 'asc')
                    ->first(['dia_diems.ten_dia_diem', 'dia_diems.vi_do', 'dia_diems.kinh_do', 'dia_diems.dia_chi']);
                if ($td) {
                    $r->vi_do = $td->vi_do;
                    $r->kinh_do = $td->kinh_do;
                    if (!$r->ten_dia_diem) {
                        $r->ten_dia_diem = $td->ten_dia_diem;
                    }
                    if (!$r->dia_chi_dia_diem) {
                        $r->dia_chi_dia_diem = $td->dia_chi;
                    }
                }
            }
        }

        // Tổng hợp danh sách các điểm nóng vi phạm thực tế có tọa độ và CHƯA xử lý xong
        $hotspots = $reports->filter(function ($r) {
            $isUnresolved = in_array($r->trang_thai_xu_ly, ['cho_xu_ly', 'dang_xu_ly', 'pending', 'processing']);
            return !empty($r->vi_do) && !empty($r->kinh_do) && $isUnresolved;
        })
            ->groupBy(fn($r) => $r->ten_dia_diem ?: ($r->ten_tour ?: 'Đà Nẵng'))
            ->map(function ($group, $name) {
                $first = $group->first();
                return [
                    'ten_diem'        => $name,
                    'vi_do'           => (float) $first->vi_do,
                    'kinh_do'         => (float) $first->kinh_do,
                    'dia_chi'         => $first->dia_chi_dia_diem ?: 'Đà Nẵng',
                    'so_vu'           => $group->count(),
                    'so_vu_cho_xu_ly' => $group->count(),
                ];
            })
            ->sortByDesc('so_vu')
            ->values();

        $totalReports = $reports->count();
        $pendingCount = $reports->filter(function ($r) {
            return $r->trang_thai_xu_ly === 'cho_xu_ly' || $r->trang_thai_xu_ly === 'pending';
        })->count();
        $investigatingCount = $reports->filter(function ($r) {
            return $r->trang_thai_xu_ly === 'dang_xu_ly' || $r->trang_thai_xu_ly === 'processing';
        })->count();
        $resolvedCount = $reports->filter(function ($r) {
            return $r->trang_thai_xu_ly === 'da_xu_ly' || $r->trang_thai_xu_ly === 'resolved';
        })->count();

        return response()->json([
            'status'    => true,
            'data'      => $reports,
            'diem_nong' => $hotspots,
            'stats'  => [
                'total'         => $totalReports,
                'pending'       => $pendingCount,
                'investigating' => $investigatingCount,
                'resolved'      => $resolvedCount,
            ]
        ]);
    }

    public function store(ThemMoiBaoCaoLoiRequest $request)
    {
        $admin = Auth::guard('sanctum')->user();
        $maAdmin = $admin ? $admin->ma_admin : null;

        $report = BaoCaoViPham::create([
            'nguoi_bao_cao_id' => $request->nguoi_bao_cao_id ?? ($admin ? $admin->ma_admin : 1),
            'ma_dia_diem'      => $request->ma_dia_diem,
            'ma_tour'          => $request->ma_tour,
            'ma_danh_gia'      => $request->ma_danh_gia,
            'loai_ly_do'       => $request->loai_ly_do ?? ($request->loai ?? 'sai_thong_tin'),
            'mo_ta'            => $request->mo_ta,
            'trang_thai_xu_ly' => $request->trang_thai_xu_ly ?? ($request->trang_thai ?? 'cho_xu_ly'),
            'nguoi_xu_ly_id'   => $maAdmin,
            'ket_qua_xu_ly'    => $request->ket_qua_xu_ly ?? $request->phan_hoi_admin,
            'ngay_xu_ly'       => null,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Tạo báo cáo vi phạm thành công!',
            'data'    => $report
        ]);
    }

    public function create(ThemMoiBaoCaoLoiRequest $request)
    {
        return $this->store($request);
    }

    public function update(UpdateBaoCaoLoiRequest $request)
    {
        $id = $request->ma_bao_cao ?? $request->id;
        $report = BaoCaoViPham::where('ma_bao_cao', $id)->first();

        if (!$report) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy báo cáo vi phạm!',
            ]);
        }

        $admin = Auth::guard('sanctum')->user();
        $maAdmin = $admin ? $admin->ma_admin : ($request->nguoi_xu_ly_id ?? $report->nguoi_xu_ly_id);

        $report->update([
            'trang_thai_xu_ly' => $request->trang_thai_xu_ly ?? ($request->trang_thai ?? $report->trang_thai_xu_ly),
            'ket_qua_xu_ly'    => $request->ket_qua_xu_ly ?? ($request->phan_hoi_admin ?? $report->ket_qua_xu_ly),
            'nguoi_xu_ly_id'   => $maAdmin,
            'ngay_xu_ly'       => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Cập nhật xử lý báo cáo vi phạm thành công!',
        ]);
    }

    public function changeStatus(Request $request)
    {
        $id = $request->ma_bao_cao ?? $request->id;
        $report = BaoCaoViPham::where('ma_bao_cao', $id)->first();

        if (!$report) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy báo cáo vi phạm!',
            ]);
        }

        $admin = Auth::guard('sanctum')->user();
        $newStatus = $request->trang_thai_xu_ly ?? $request->trang_thai;
        if (!$newStatus) {
            if ($report->trang_thai_xu_ly === 'cho_xu_ly' || $report->trang_thai_xu_ly === 'pending') {
                $newStatus = 'da_xu_ly';
            } else {
                $newStatus = 'cho_xu_ly';
            }
        }

        $report->trang_thai_xu_ly = $newStatus;
        $report->nguoi_xu_ly_id = $admin ? $admin->ma_admin : $report->nguoi_xu_ly_id;
        $report->ngay_xu_ly = now();
        $report->save();

        return response()->json([
            'status'     => true,
            'message'    => 'Cập nhật trạng thái báo cáo thành công!',
            'trang_thai' => $newStatus
        ]);
    }

    public function destroy(Request $request)
    {
        $id = $request->ma_bao_cao ?? $request->id;
        $report = BaoCaoViPham::where('ma_bao_cao', $id)->first();

        if (!$report) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy báo cáo để xóa!',
            ]);
        }

        $report->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Xóa báo cáo vi phạm thành công!',
        ]);
    }

    public function delete(Request $request)
    {
        return $this->destroy($request);
    }

    /**
     * Lấy danh sách báo cáo sự cố / vi phạm do chính khách hàng gửi + thông tin liên hệ & đơn gần đây
     */
    public function getDataKhachHang(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::guard('sanctum')->user();
        if (!$user) {
            $token = $request->bearerToken();
            if ($token) {
                $accessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);
                if ($accessToken && $accessToken->tokenable) {
                    $user = $accessToken->tokenable;
                }
            }
        }

        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để xem lịch sử báo cáo sự cố.',
            ], 200);
        }

        $userId = $user->ma_nguoi_dung ?? $user->id;
        $nguoiDung = \App\Models\NguoiDung::find($userId);

        $reports = BaoCaoViPham::where('nguoi_bao_cao_id', $userId)
            ->leftJoin('dia_diems', 'bao_cao_vi_phams.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
            ->leftJoin('tour_du_lichs', 'bao_cao_vi_phams.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->select(
                'bao_cao_vi_phams.*',
                'dia_diems.ten_dia_diem',
                'tour_du_lichs.ten_tour'
            )
            ->orderBy('bao_cao_vi_phams.created_at', 'desc')
            ->get();

        $formatted = $reports->map(function ($r) {
            $statusMap = [
                'cho_xu_ly' => ['text' => 'ĐANG XỬ LÝ', 'badge' => 'badge-warning', 'color' => '#E67E22', 'type' => 'processing'],
                'da_xu_ly'  => ['text' => 'ĐÃ GIẢI QUYẾT', 'badge' => 'badge-success', 'color' => '#27AE60', 'type' => 'resolved'],
                'bac_bo'    => ['text' => 'BÁC BỎ', 'badge' => 'badge-danger', 'color' => '#E74C3C', 'type' => 'resolved'],
            ];
            $st = $statusMap[$r->trang_thai_xu_ly] ?? ['text' => strtoupper($r->trang_thai_xu_ly), 'badge' => 'badge-info', 'color' => '#126782', 'type' => 'processing'];

            $targetName = $r->ten_dia_diem ?: ($r->ten_tour ?: 'Hệ thống SmartTrip');

            return [
                'id'               => $r->ma_bao_cao,
                'ma_bao_cao'       => $r->ma_bao_cao,
                'loai_ly_do'       => $r->loai_ly_do,
                'target_name'      => $targetName,
                'mo_ta'            => $r->mo_ta,
                'trang_thai'       => $r->trang_thai_xu_ly,
                'trang_thai_text'  => $st['text'],
                'status_type'      => $st['type'],
                'trang_thai_badge' => $st['badge'],
                'trang_thai_color' => $st['color'],
                'ket_qua_xu_ly'    => $r->ket_qua_xu_ly,
                'ngay_bao_cao'     => date('d/m/Y H:i', strtotime($r->created_at)),
            ];
        });

        // Đơn đặt tour gần đây của user để chọn liên kết báo cáo
        $recentOrders = \App\Models\DatTour::where('dat_tours.ma_nguoi_dung', $userId)
            ->join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->join('tour_du_lichs', 'lich_khoi_hanhs.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->select('tour_du_lichs.ma_tour', 'tour_du_lichs.ten_tour', 'dat_tours.ma_dat_tour', 'dat_tours.created_at')
            ->orderBy('dat_tours.created_at', 'desc')
            ->take(5)
            ->get()
            ->map(fn($o) => [
                'type'       => 'tour',
                'ma_tour'    => $o->ma_tour,
                'ma_dia_diem'=> null,
                'name'       => $o->ten_tour,
                'code'       => "#{$o->ma_dat_tour} - {$o->ten_tour}",
                'date'       => 'Đặt ngày ' . date('d/m/Y', strtotime($o->created_at)),
            ]);

        $samplePois = \App\Models\DiaDiem::where('trang_thai_duyet', 'da_duyet')
            ->select('ma_dia_diem', 'ten_dia_diem', 'dia_chi')
            ->take(5)
            ->get()
            ->map(fn($p) => [
                'type'       => 'dia_diem',
                'ma_tour'    => null,
                'ma_dia_diem'=> $p->ma_dia_diem,
                'name'       => $p->ten_dia_diem,
                'code'       => "#POI-{$p->ma_dia_diem} - {$p->ten_dia_diem}",
                'date'       => $p->dia_chi,
            ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy danh sách sự cố thành công.',
            'data'    => $formatted,
            'total'   => $formatted->count(),
            'user'    => $nguoiDung ? [
                'ho_va_ten'     => $nguoiDung->ho_va_ten,
                'so_dien_thoai' => $nguoiDung->so_dien_thoai ?: 'Chưa cập nhật',
                'email'         => $nguoiDung->email,
            ] : null,
            'recent_items' => $recentOrders->concat($samplePois)->values(),
        ], 200);
    }

    /**
     * Khách hàng gửi báo cáo sự cố / phản ánh dịch vụ mới
     */
    public function storeKhachHang(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::guard('sanctum')->user();
        if (!$user) {
            $token = $request->bearerToken();
            if ($token) {
                $accessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);
                if ($accessToken && $accessToken->tokenable) {
                    $user = $accessToken->tokenable;
                }
            }
        }

        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để gửi báo cáo sự cố.',
            ], 200);
        }

        $userId = $user->ma_nguoi_dung ?? $user->id;
        $loaiLyDo = $request->loai_ly_do ?? $request->category ?? 'sai_thong_tin';
        $moTa = trim($request->mo_ta ?? $request->description ?? '');
        $maDiaDiem = $request->ma_dia_diem ?? null;
        $maTour = $request->ma_tour ?? null;

        if (empty($moTa)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng cung cấp chi tiết sự cố cần báo cáo.',
            ], 200);
        }

        $report = BaoCaoViPham::create([
            'nguoi_bao_cao_id' => $userId,
            'ma_dia_diem'      => $maDiaDiem,
            'ma_tour'          => $maTour,
            'loai_ly_do'       => $loaiLyDo,
            'mo_ta'            => $moTa,
            'trang_thai_xu_ly' => 'cho_xu_ly',
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Báo cáo của bạn đã được ghi nhận. Đội ngũ kiểm soát viên sẽ liên hệ và xử lý trong thời gian sớm nhất!',
            'data'    => $report,
        ], 200);
    }
}
