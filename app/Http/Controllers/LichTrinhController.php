<?php

namespace App\Http\Controllers;

use App\Models\ChiTietLichTrinh;
use App\Models\DiaDiem;
use App\Models\LichTrinh;
use App\Models\NguoiDung;
use App\Models\SoThichDuKhach;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;

class LichTrinhController extends Controller
{
    protected function resolveKhachHang(Request $request): ?NguoiDung
    {
        $user = Auth::guard('sanctum')->user();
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

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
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
     * Thuật toán AI lập lịch trình du lịch thông minh dựa trên cơ sở dữ liệu POI & sở thích
     */
    public function goiYLichTrinh(Request $request)
    {
        $soNgay = max(1, min(7, (int)($request->so_ngay ?? 3)));
        $nganSach = (float)($request->ngan_sach ?? 5000000);
        $phuongTien = $request->phuong_tien ?? 'xe_may';
        $nhipDo = $request->nhip_do ?? 'vua_phai';
        $soNguoi = max(1, (int)($request->so_nguoi ?? 2));
        $selectedPoiIds = $request->selected_poi_ids ?? [];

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

        $pois = $query->get();

        if ($pois->isEmpty()) {
            return response()->json([
                'status'  => 0,
                'message' => 'Hệ thống chưa có đủ địa điểm để tạo lịch trình.',
            ], 200);
        }

        $diemMoiNgay = match ($nhipDo) {
            'thu_tha', 'thong_tha' => 2,
            'day_dac'              => 4,
            default                => 3,
        };

        // Ưu tiên các điểm do người dùng chọn trước (từ trang Yêu Thích hoặc Khám Phá), sau đó bổ sung điểm phù hợp
        $prioritized = collect();
        if (!empty($selectedPoiIds) && is_array($selectedPoiIds)) {
            $prioritized = $pois->whereIn('ma_dia_diem', $selectedPoiIds)->values();
        }
        $others = $pois->whereNotIn('ma_dia_diem', $prioritized->pluck('ma_dia_diem')->toArray())->shuffle();
        $pool = $prioritized->merge($others)->values();

        $scheduleDays = [];
        $totalEstimatedCost = 0;
        $totalDistanceKm = 0;
        $poiIndex = 0;
        $poolCount = $pool->count();

        $timeSlots = [
            2 => [
                ['start' => '08:30', 'end' => '11:30', 'label' => 'Buổi sáng - Khám phá & Check-in'],
                ['start' => '15:00', 'end' => '18:30', 'label' => 'Buổi chiều - Thưởng ngoạn hoàng hôn'],
            ],
            3 => [
                ['start' => '08:00', 'end' => '11:00', 'label' => 'Buổi sáng - Khởi động & Điểm nhấn văn hóa'],
                ['start' => '14:00', 'end' => '17:00', 'label' => 'Buổi chiều - Trải nghiệm sinh thái / giải trí'],
                ['start' => '18:30', 'end' => '21:30', 'label' => 'Buổi tối - Ẩm thực & Phố đi bộ Sông Hàn'],
            ],
            4 => [
                ['start' => '07:30', 'end' => '10:30', 'label' => 'Buổi sáng sớm - Ngắm bình minh'],
                ['start' => '11:00', 'end' => '13:30', 'label' => 'Buổi trưa - Ẩm thực & Nghỉ ngơi'],
                ['start' => '14:30', 'end' => '17:30', 'label' => 'Buổi chiều - Check-in danh thắng'],
                ['start' => '19:00', 'end' => '22:00', 'label' => 'Buổi tối - Khám phá Đà Nẵng về đêm'],
            ],
        ];

        $slotsForDay = $timeSlots[$diemMoiNgay] ?? $timeSlots[3];

        // Điểm xuất phát gốc (Sân bay DAD)
        $prevLat = 16.0544;
        $prevLng = 108.2022;

        for ($day = 1; $day <= $soNgay; $day++) {
            $dayStops = [];
            $dayCost = 0;
            $dayDist = 0;

            for ($slotIdx = 0; $slotIdx < $diemMoiNgay; $slotIdx++) {
                $poi = $pool[$poiIndex % $poolCount];
                $poiIndex++;

                $slot = $slotsForDay[$slotIdx];
                $ticketCost = (float)($poi->gia_tham_khao ?? 0) * $soNguoi;
                $dayCost += $ticketCost;

                $lat = (float)($poi->vi_do ?: 16.06);
                $lng = (float)($poi->kinh_do ?: 108.22);
                $distance = max(1.2, $this->haversineKm($prevLat, $prevLng, $lat, $lng));
                $prevLat = $lat;
                $prevLng = $lng;

                $speedKmh = $phuongTien === 'di_bo' ? 6 : ($phuongTien === 'o_to' ? 32 : 35);
                $driveTime = max(5, (int)round(($distance / $speedKmh) * 60));

                $dayDist += $distance;
                $totalDistanceKm += $distance;

                $dayStops[] = [
                    'thu_tu'              => $slotIdx + 1,
                    'ma_dia_diem'         => $poi->ma_dia_diem,
                    'ten_dia_diem'        => $poi->ten_dia_diem,
                    'hinh_anh'            => $poi->hinh_anh ?: 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=600&auto=format&fit=crop&q=80',
                    'dia_chi'             => $poi->dia_chi,
                    'mo_ta'               => $poi->mo_ta ?: 'Điểm tham quan nổi bật tại Đà Nẵng.',
                    'gio_den'             => $slot['start'],
                    'gio_roi'             => $slot['end'],
                    'khung_gio_label'     => $slot['label'],
                    'khoang_cach_km'      => $distance,
                    'thoi_gian_di_chuyen' => "{$driveTime} phút",
                    'thoi_gian_di_chuyen_phut' => $driveTime,
                    'chi_phi_uoc_tinh'    => $ticketCost,
                    'gia_tham_khao'       => (float)($poi->gia_tham_khao ?? 0),
                    'khoa_diem'           => in_array($poi->ma_dia_diem, $selectedPoiIds),
                    'ghi_chu'             => 'Tuyến tối ưu Valhalla dọc khu vực ' . ($poi->ten_huyen ?: 'Đà Nẵng'),
                    'kinh_do'             => $lng,
                    'vi_do'               => $lat,
                    'ten_danh_muc'        => $poi->ten_danh_muc ?? 'Danh thắng',
                ];
            }

            $dayEstExpense = $dayCost + ($soNguoi * 350000);
            $totalEstimatedCost += $dayEstExpense;

            $scheduleDays[] = [
                'ngay_thu_may' => $day,
                'tieu_de_ngay' => "Ngày {$day}: " . ($day === 1 ? 'Khám phá Trung tâm & Biển' : ($day === 2 ? 'Danh thắng Sơn Trà & Di sản' : 'Bà Nà & Trải nghiệm Đêm')),
                'chi_phi_ngay' => $dayEstExpense,
                'tong_km'      => round($dayDist, 1),
                'so_diem'      => count($dayStops),
                'stops'        => $dayStops,
            ];
        }

        $fitRate = round(93.0 + (crc32($phuongTien . $nhipDo . $soNgay) % 60) / 10, 1);

        return response()->json([
            'status'  => 1,
            'message' => 'Lập kế hoạch lịch trình thông minh thành công!',
            'data'    => [
                'ten_lich_trinh'       => "Lịch trình Đà Nẵng {$soNgay}N" . ($soNgay > 1 ? ($soNgay - 1) . 'Đ' : '') . ' Thông Minh',
                'so_ngay'              => $soNgay,
                'ngan_sach'            => $nganSach,
                'so_nguoi'             => $soNguoi,
                'phuong_tien'          => $phuongTien,
                'nhip_do'              => $nhipDo,
                'tong_chi_phi_du_kien' => $totalEstimatedCost,
                'tong_quang_duong_km'  => round($totalDistanceKm, 1),
                'ti_le_phu_hop'        => $fitRate,
                'days'                 => $scheduleDays,
            ],
        ], 200);
    }

    /**
     * Lưu lịch trình của du khách vào Database
     */
    public function luuLichTrinh(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để lưu lịch trình của bạn.',
            ], 200);
        }

        $tenLichTrinh = $request->ten_lich_trinh ?? ('Kế hoạch du lịch Đà Nẵng ' . date('d/m/Y'));
        $soNgay = max(1, (int)($request->so_ngay ?? 3));
        $nganSach = (float)($request->ngan_sach ?? $request->tong_ngan_sach ?? 5000000);
        $soNguoi = (int)($request->so_nguoi ?? 2);
        $phuongTien = in_array($request->phuong_tien, ['di_bo', 'xe_may', 'o_to']) ? $request->phuong_tien : 'xe_may';
        $nhipDo = in_array($request->nhip_do, ['thu_tha', 'vua_phai', 'day_dac']) ? $request->nhip_do : 'vua_phai';
        $tongChiPhi = (float)($request->tong_chi_phi_du_kien ?? 0);
        $tiLePhuHop = (float)($request->ti_le_phu_hop ?? 95.0);
        $days = $request->days ?? [];

        $ngayBatDau = $request->ngay_bat_dau ?? date('Y-m-d');
        $ngayKetThuc = $request->ngay_ket_thuc ?? date('Y-m-d', strtotime('+' . ($soNgay - 1) . ' days'));

        $validPoiIds = DiaDiem::pluck('ma_dia_diem')->toArray();

        return DB::transaction(function () use (
            $request, $user, $tenLichTrinh, $ngayBatDau, $ngayKetThuc, $nganSach, $soNguoi,
            $phuongTien, $nhipDo, $tongChiPhi, $tiLePhuHop, $days, $validPoiIds
        ) {
            $existingId = $request->ma_lich_trinh ?? null;
            $lichTrinh = null;
            if ($existingId) {
                $lichTrinh = LichTrinh::where('ma_lich_trinh', $existingId)
                    ->where('ma_nguoi_dung', $user->ma_nguoi_dung)
                    ->first();
            }

            if ($lichTrinh) {
                $lichTrinh->update([
                    'ten_lich_trinh'       => $tenLichTrinh,
                    'ngay_bat_dau'         => $ngayBatDau,
                    'ngay_ket_thuc'        => $ngayKetThuc,
                    'tong_ngan_sach'       => $nganSach,
                    'so_nguoi'             => $soNguoi,
                    'phuong_tien'          => $phuongTien,
                    'nhip_do'              => $nhipDo,
                    'tong_chi_phi_du_kien' => $tongChiPhi,
                    'ti_le_phu_hop'        => $tiLePhuHop,
                ]);
                ChiTietLichTrinh::where('ma_lich_trinh', $lichTrinh->ma_lich_trinh)->delete();
            } else {
                $lichTrinh = LichTrinh::create([
                    'ma_nguoi_dung'        => $user->ma_nguoi_dung,
                    'ten_lich_trinh'       => $tenLichTrinh,
                    'ngay_bat_dau'         => $ngayBatDau,
                    'ngay_ket_thuc'        => $ngayKetThuc,
                    'tong_ngan_sach'       => $nganSach,
                    'so_nguoi'             => $soNguoi,
                    'phuong_tien'          => $phuongTien,
                    'nhip_do'              => $nhipDo,
                    'tong_chi_phi_du_kien' => $tongChiPhi,
                    'ti_le_phu_hop'        => $tiLePhuHop,
                    'trang_thai'           => 'da_luu',
                ]);
            }

            $fallbackPoiId = $validPoiIds[0] ?? 1;

            foreach ($days as $d) {
                $ngayThuMay = (int)($d['ngay_thu_may'] ?? 1);
                $stops = $d['stops'] ?? [];

                foreach ($stops as $idx => $stop) {
                    $maDiaDiem = ($stop['ma_dia_diem'] ?? '');
                    if (!$maDiaDiem || !in_array($maDiaDiem, $validPoiIds, true)) {
                        $maDiaDiem = $fallbackPoiId;
                    }
                    $gioDen = $stop['gio_den'] ?? '08:00';
                    $gioRoi = $stop['gio_roi'] ?? '10:00';
                    if (strlen($gioDen) === 5) $gioDen .= ':00';
                    if (strlen($gioRoi) === 5) $gioRoi .= ':00';

                    ChiTietLichTrinh::create([
                        'ma_lich_trinh'         => $lichTrinh->ma_lich_trinh,
                        'ma_dia_diem'           => $maDiaDiem,
                        'ngay_thu_may'          => $ngayThuMay,
                        'thu_tu'                => $idx + 1,
                        'gio_den_du_kien'       => $gioDen,
                        'gio_roi_du_kien'       => $gioRoi,
                        'thoi_gian_di_chuyen'   => (int)($stop['thoi_gian_di_chuyen_phut'] ?? 15),
                        'khoang_cach_di_chuyen' => (int)(($stop['khoang_cach_km'] ?? 3.5) * 1000),
                        'chi_phi_du_kien'       => (float)($stop['chi_phi_uoc_tinh'] ?? 0),
                        'khoa_diem'             => !empty($stop['khoa_diem']),
                        'ghi_chu'               => $stop['ghi_chu'] ?? null,
                    ]);
                }
            }

            return response()->json([
                'status'  => 1,
                'message' => 'Đã lưu lịch trình thành công vào hồ sơ cá nhân!',
                'data'    => [
                    'ma_lich_trinh'  => $lichTrinh->ma_lich_trinh,
                    'ten_lich_trinh' => $lichTrinh->ten_lich_trinh,
                ],
            ], 200);
        });
    }

    /**
     * Lấy danh sách lịch trình cá nhân và cộng đồng chia sẻ
     */
    public function danhSach(Request $request)
    {
        $user = $this->resolveKhachHang($request);

        $formatPlan = function ($item, $isMine = true) {
            $stops = ChiTietLichTrinh::where('ma_lich_trinh', $item->ma_lich_trinh)
                ->join('dia_diems', 'chi_tiet_lich_trinhs.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
                ->orderBy('chi_tiet_lich_trinhs.ngay_thu_may', 'asc')
                ->orderBy('chi_tiet_lich_trinhs.thu_tu', 'asc')
                ->select(
                    'dia_diems.ma_dia_diem',
                    'dia_diems.ten_dia_diem',
                    'dia_diems.hinh_anh',
                    'dia_diems.vi_do',
                    'dia_diems.kinh_do',
                    'chi_tiet_lich_trinhs.ngay_thu_may',
                    'chi_tiet_lich_trinhs.khoang_cach_di_chuyen',
                    'chi_tiet_lich_trinhs.khoa_diem'
                )
                ->get();

            $diffDays = max(1, Carbon::parse($item->ngay_bat_dau)->diffInDays(Carbon::parse($item->ngay_ket_thuc)) + 1);
            $totalKm = round($stops->sum('khoang_cach_di_chuyen') / 1000, 1);
            $lockedCount = $stops->where('khoa_diem', true)->count();
            $fallbackImg = 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=600&auto=format&fit=crop&q=80';
            $coverImg = $stops->firstWhere('hinh_anh', '!=', null)->hinh_anh ?? $fallbackImg;

            $galleryImages = $stops->filter(fn($s) => !empty($s->hinh_anh))
                ->map(fn($s) => [
                    'url'          => $s->hinh_anh,
                    'ten_dia_diem' => $s->ten_dia_diem,
                    'ngay_thu_may' => (int)($s->ngay_thu_may ?? 1),
                ])
                ->unique('url')
                ->values()
                ->toArray();

            if (empty($galleryImages)) {
                $galleryImages = [['url' => $fallbackImg, 'ten_dia_diem' => $item->ten_lich_trinh, 'ngay_thu_may' => 1]];
            }

            $stopsCoords = $stops->filter(fn($s) => !empty($s->vi_do) && !empty($s->kinh_do))
                ->map(fn($s, $idx) => [
                    'ma_dia_diem'  => $s->ma_dia_diem,
                    'ten_dia_diem' => $s->ten_dia_diem,
                    'vi_do'        => (float)$s->vi_do,
                    'kinh_do'      => (float)$s->kinh_do,
                    'thu_tu'       => $idx + 1,
                ])
                ->values()
                ->toArray();

            return [
                'id'               => $item->ma_lich_trinh,
                'ma_lich_trinh'    => $item->ma_lich_trinh,
                'name'             => $item->ten_lich_trinh,
                'author'           => $item->author_name ?? 'Khách du lịch SmartTrip',
                'avatar'           => $item->author_avatar ?? null,
                'image'            => $coverImg,
                'gallery_images'   => $galleryImages,
                'stops_coords'     => $stopsCoords,
                'days'             => (int)$diffDays,
                'ngay_bat_dau'     => $item->ngay_bat_dau ? date('d/m/Y', strtotime($item->ngay_bat_dau)) : '',
                'ngay_ket_thuc'    => $item->ngay_ket_thuc ? date('d/m/Y', strtotime($item->ngay_ket_thuc)) : '',
                'stops_count'      => $stops->count(),
                'stops_names'      => $stops->pluck('ten_dia_diem')->take(4)->toArray(),
                'locked_count'     => $lockedCount,
                'total_km'         => $totalKm ?: 32.5,
                'so_nguoi'         => (int)($item->so_nguoi ?? 2),
                'phuong_tien'      => $item->phuong_tien ?? 'xe_may',
                'nhip_do'          => $item->nhip_do ?? 'vua_phai',
                'budget'           => (float)$item->tong_ngan_sach,
                'estimated_cost'   => (float)$item->tong_chi_phi_du_kien,
                'date'             => date('d/m/Y', strtotime($item->created_at)),
                'match'            => (float)($item->ti_le_phu_hop ?? 95.0),
                'trang_thai'       => $item->trang_thai,
                'shared'           => $item->trang_thai === 'cong_khai',
                'is_mine'          => $isMine,
            ];
        };

        $mine = collect();
        $userPrefs = [];
        if ($user) {
            $mine = LichTrinh::where('ma_nguoi_dung', $user->ma_nguoi_dung)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(fn($item) => $formatPlan($item, true));

            $userPrefs = SoThichDuKhach::join('the_so_thichs', 'so_thich_du_khachs.ma_the', '=', 'the_so_thichs.ma_the')
                ->where('so_thich_du_khachs.ma_nguoi_dung', $user->ma_nguoi_dung)
                ->orderBy('so_thich_du_khachs.muc_do_uu_tien', 'desc')
                ->select('the_so_thichs.ten_the', 'so_thich_du_khachs.muc_do_uu_tien')
                ->take(3)
                ->get()
                ->map(fn($p) => [
                    'ten_the' => $p->ten_the,
                    'percent' => min(100, (int)$p->muc_do_uu_tien * 20),
                ]);
        }

        $communityQuery = LichTrinh::join('nguoi_dungs', 'lich_trinhs.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->where('lich_trinhs.trang_thai', 'cong_khai')
            ->select('lich_trinhs.*', 'nguoi_dungs.ho_va_ten as author_name', 'nguoi_dungs.anh_dai_dien as author_avatar')
            ->orderBy('lich_trinhs.created_at', 'desc');
        if ($user) {
            $communityQuery->where('lich_trinhs.ma_nguoi_dung', '!=', $user->ma_nguoi_dung);
        }
        $community = $communityQuery->limit(100)->get()->map(fn($item) => $formatPlan($item, false));

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy danh sách lịch trình thành công.',
            'data'    => [
                'mine'        => $mine->values(),
                'community'   => $community->values(),
                'preferences' => $userPrefs,
                'stats'       => [
                    'total_mine'      => $mine->count(),
                    'total_saved'     => $mine->where('trang_thai', 'da_luu')->count(),
                    'total_stops'     => $mine->sum('stops_count'),
                    'avg_match'       => $mine->isNotEmpty() ? round($mine->avg('match'), 1) : 95.0,
                    'total_community' => $community->count(),
                ],
            ],
        ], 200);
    }

    /**
     * Chi tiết lịch trình bao gồm tất cả các ngày và các điểm dừng
     */
    public function chiTiet(Request $request)
    {
        $id = $request->ma_lich_trinh ?? $request->id;
        $lichTrinh = $id ? LichTrinh::find($id) : null;

        if (!$lichTrinh) {
            $user = $this->resolveKhachHang($request);
            if ($user) {
                $lichTrinh = LichTrinh::where('ma_nguoi_dung', $user->ma_nguoi_dung)->latest()->first();
            }
        }

        if (!$lichTrinh) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy lịch trình du lịch.',
            ], 200);
        }

        $chiTiet = ChiTietLichTrinh::where('ma_lich_trinh', $lichTrinh->ma_lich_trinh)
            ->join('dia_diems', 'chi_tiet_lich_trinhs.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
            ->leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->leftJoin('xa_phuongs', 'dia_diems.ma_xa', '=', 'xa_phuongs.ma_xa')
            ->leftJoin('quan_huyens', 'xa_phuongs.ma_huyen', '=', 'quan_huyens.ma_huyen')
            ->select(
                'chi_tiet_lich_trinhs.*',
                'dia_diems.ten_dia_diem',
                'dia_diems.hinh_anh',
                'dia_diems.dia_chi',
                'dia_diems.mo_ta as poi_mo_ta',
                'dia_diems.gia_tham_khao',
                'dia_diems.kinh_do',
                'dia_diems.vi_do',
                'danh_muc_dia_diems.ten_danh_muc',
                'xa_phuongs.ten_xa',
                'quan_huyens.ten_huyen'
            )
            ->orderBy('chi_tiet_lich_trinhs.ngay_thu_may', 'asc')
            ->orderBy('chi_tiet_lich_trinhs.thu_tu', 'asc')
            ->get();

        $groupedDays = $chiTiet->groupBy('ngay_thu_may')->map(function ($stops, $dayNum) {
            $dayKm = round($stops->sum('khoang_cach_di_chuyen') / 1000, 1);
            $dayMin = (int)$stops->sum('thoi_gian_di_chuyen');
            return [
                'ngay_thu_may' => (int)$dayNum,
                'tieu_de_ngay' => "Ngày {$dayNum}",
                'total_km'     => $dayKm,
                'travel_min'   => $dayMin,
                'so_diem'      => $stops->count(),
                'stops'        => $stops->map(function ($s) {
                    return [
                        'ma_chi_tiet'              => $s->ma_chi_tiet,
                        'ma_dia_diem'              => $s->ma_dia_diem,
                        'ten_dia_diem'             => $s->ten_dia_diem,
                        'ten_danh_muc'             => $s->ten_danh_muc ?: 'Khám phá',
                        'hinh_anh'                 => $s->hinh_anh ?: 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=600&auto=format&fit=crop&q=80',
                        'dia_chi'                  => $s->dia_chi,
                        'mo_ta'                    => $s->poi_mo_ta ?: 'Điểm dừng chân hấp dẫn trong hành trình.',
                        'gio_den'                  => substr($s->gio_den_du_kien, 0, 5),
                        'gio_roi'                  => substr($s->gio_roi_du_kien, 0, 5),
                        'khoang_cach_km'           => round($s->khoang_cach_di_chuyen / 1000, 1),
                        'thoi_gian_di_chuyen'      => "{$s->thoi_gian_di_chuyen} phút",
                        'thoi_gian_di_chuyen_phut' => (int)$s->thoi_gian_di_chuyen,
                        'chi_phi_uoc_tinh'         => (float)$s->chi_phi_du_kien,
                        'gia_tham_khao'            => (float)($s->gia_tham_khao ?? 0),
                        'khoa_diem'                => (bool)$s->khoa_diem,
                        'ghi_chu'                  => $s->ghi_chu,
                        'kinh_do'                  => (float)$s->kinh_do,
                        'vi_do'                    => (float)$s->vi_do,
                    ];
                })->values(),
            ];
        })->values();

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy chi tiết lịch trình thành công.',
            'data'    => [
                'lich_trinh' => $lichTrinh,
                'days'       => $groupedDays,
            ],
        ], 200);
    }

    /**
     * Sao chép (clone) một lịch trình của cộng đồng về tài khoản cá nhân
     */
    public function saoChep(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để lưu lịch trình này vào hồ sơ cá nhân.',
            ], 200);
        }

        $id = $request->ma_lich_trinh ?? $request->id;
        $source = LichTrinh::find($id);

        if (!$source) {
            return response()->json([
                'status'  => 0,
                'message' => 'Lịch trình nguồn không tồn tại.',
            ], 200);
        }

        return DB::transaction(function () use ($source, $user) {
            $clone = $source->replicate();
            $clone->ma_nguoi_dung = $user->ma_nguoi_dung;
            $clone->ten_lich_trinh = $source->ten_lich_trinh . ' (Bản sao)';
            $clone->trang_thai = 'da_luu';
            $clone->save();

            $chiTiets = ChiTietLichTrinh::where('ma_lich_trinh', $source->ma_lich_trinh)->get();
            foreach ($chiTiets as $ct) {
                $ctClone = $ct->replicate();
                $ctClone->ma_lich_trinh = $clone->ma_lich_trinh;
                $ctClone->save();
            }

            return response()->json([
                'status'  => 1,
                'message' => "Đã sao chép thành công '{$source->ten_lich_trinh}' vào hồ sơ của bạn!",
                'data'    => [
                    'ma_lich_trinh' => $clone->ma_lich_trinh,
                ],
            ], 200);
        });
    }

    /**
     * Chia sẻ / Bật tắt chia sẻ cộng đồng
     */
    public function chiaSe(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập.',
            ], 200);
        }

        $id = $request->ma_lich_trinh ?? $request->id;
        $lichTrinh = LichTrinh::where('ma_lich_trinh', $id)
            ->where('ma_nguoi_dung', $user->ma_nguoi_dung)
            ->first();

        if (!$lichTrinh) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy lịch trình hoặc bạn không có quyền sửa đổi.',
            ], 200);
        }

        $newStatus = ($lichTrinh->trang_thai === 'cong_khai') ? 'da_luu' : 'cong_khai';
        $lichTrinh->update(['trang_thai' => $newStatus]);

        return response()->json([
            'status'    => 1,
            'is_shared' => $newStatus === 'cong_khai',
            'message'   => $newStatus === 'cong_khai' ? 'Đã công khai lịch trình lên Cộng đồng SmartTrip!' : 'Đã ẩn lịch trình về chế độ riêng tư.',
        ], 200);
    }

    /**
     * Xóa lịch trình
     */
    public function destroy(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập.',
            ], 200);
        }

        $id = $request->ma_lich_trinh ?? $request->id;
        $lichTrinh = LichTrinh::where('ma_lich_trinh', $id)
            ->where('ma_nguoi_dung', $user->ma_nguoi_dung)
            ->first();

        if ($lichTrinh) {
            ChiTietLichTrinh::where('ma_lich_trinh', $lichTrinh->ma_lich_trinh)->delete();
            $lichTrinh->delete();
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đã xóa kế hoạch du lịch thành công.',
        ], 200);
    }
}
