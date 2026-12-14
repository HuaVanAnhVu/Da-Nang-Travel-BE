<?php

namespace App\Http\Controllers;

use App\Models\ChiTietLichTrinh;
use App\Models\DiaDiem;
use App\Models\LichTrinh;
use App\Models\NguoiDung;
use App\Models\SoThichDuKhach;
use App\Services\LoTrinhAiOptimizerService;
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
     * Thuật toán AI lập lịch trình du lịch thông minh qua LoTrinhAiOptimizerService (GA + Time-Window + Thời tiết + Ngân sách tổng)
     */
    public function goiYLichTrinh(Request $request)
    {
        $soNgayParam = max(1, min(14, (int) ($request->so_ngay ?? 3)));
        $soNguoi     = max(1, (int) ($request->so_nguoi_lon ?? $request->so_nguoi ?? 2));
        $phuongTien  = (string) ($request->phuong_tien ?? 'xe_may');
        $nhipDo      = (string) ($request->nhip_do ?? 'vua_phai');

        $cfgRows = DB::table('cau_hinh_he_thongs')->pluck('gia_tri', 'khoa_cau_hinh');
        $params  = array_merge($request->all(), [
            'so_ngay'           => $soNgayParam,
            'so_nguoi_lon'      => $soNguoi,
            'so_tre_em'         => max(0, (int) ($request->so_tre_em ?? 0)),
            'ngan_sach'         => (float) ($request->ngan_sach ?? 5000000),
            'phuong_tien'       => $phuongTien,
            'nhip_do'           => $nhipDo,
            'w_so_thich'        => $request->input('w_so_thich', round((float) ($cfgRows['TRONG_SO_SO_THICH'] ?? 0.35) * 100)),
            'w_khoang_cach'     => $request->input('w_khoang_cach', round((float) ($cfgRows['TRONG_SO_KHOANG_CACH'] ?? 0.25) * 100)),
            'w_thoi_tiet'       => $request->input('w_thoi_tiet', round((float) ($cfgRows['TRONG_SO_THOI_TIET'] ?? 0.15) * 100)),
            'w_chi_phi'         => $request->input('w_chi_phi', round((float) ($cfgRows['TRONG_SO_CHI_PHI'] ?? 0.15) * 100)),
            'w_danh_gia'        => $request->input('w_danh_gia', round((float) ($cfgRows['TRONG_SO_DANH_GIA'] ?? 0.10) * 100)),
            'quan_the'          => $request->input('quan_the', (int) ($cfgRows['GA_QUAN_THE'] ?? 100)),
            'the_he'            => $request->input('the_he', (int) ($cfgRows['GA_SO_THE_HE'] ?? 250)),
            'tiLeLaiGhep'       => $request->input('tiLeLaiGhep', (float) ($cfgRows['GA_TI_LE_LAI_GHEP'] ?? 0.85)),
            'tiLeDotBien'       => $request->input('tiLeDotBien', (float) ($cfgRows['GA_TI_LE_DOT_BIEN'] ?? 0.08)),
            'chienLuocChonLoc'  => $request->input('chienLuocChonLoc', (string) ($cfgRows['GA_CHIEN_LUOC'] ?? 'Tournament Selection')),
            'bao_toan_tot_nhat' => $request->has('bao_toan_tot_nhat')
                ? filter_var($request->input('bao_toan_tot_nhat'), FILTER_VALIDATE_BOOLEAN)
                : ((string) ($cfgRows['GA_ELITISM'] ?? '1') === '1'),
        ]);

        $optimizer = app(LoTrinhAiOptimizerService::class);
        $onlySelected = $request->boolean('only_selected') || ((string) $request->input('mode') === 'selected_only');
        $opt       = $onlySelected
            ? $optimizer->optimizeSelectedOnly($params)
            : $optimizer->optimize($params);

        if (empty($opt['status'])) {
            return response()->json([
                'status'  => 0,
                'message' => $opt['message'] ?? 'Hệ thống chưa có đủ địa điểm để tạo lịch trình.',
            ], 200);
        }

        $soNgay = (int) $opt['so_ngay'];
        $mappedDays = [];
        foreach (($opt['lich_trinh_chi_tiet'] ?? []) as $dayRow) {
            $mappedStops = [];
            foreach (($dayRow['stops'] ?? []) as $idx => $stop) {
                $travelMin = (int) ($stop['thoi_gian_di_chuyen_phut'] ?? 0);
                $mappedStops[] = [
                    'thu_tu'                   => $idx + 1,
                    'ma_dia_diem'              => (string) $stop['ma_dia_diem'],
                    'ten_dia_diem'             => (string) $stop['ten_dia_diem'],
                    'hinh_anh'                 => (string) $stop['hinh_anh'],
                    'dia_chi'                  => (string) $stop['dia_chi'],
                    'mo_ta'                    => (string) ($stop['mo_ta'] ?: 'Điểm dừng chân nổi bật tại Đà Nẵng.'),
                    'gio_den'                  => (string) $stop['gio_bat_dau'],
                    'gio_roi'                  => (string) $stop['gio_ket_thuc'],
                    'khung_gio_label'          => (string) ($stop['khop_the'] ?: $stop['ten_danh_muc']),
                    'khoang_cach_km'           => (float) ($stop['khoang_cach_km'] ?? 0),
                    'thoi_gian_di_chuyen'      => "{$travelMin} phút",
                    'thoi_gian_di_chuyen_phut' => $travelMin,
                    'chi_phi_uoc_tinh'         => (float) ($stop['tong_gia'] ?? 0),
                    'gia_tham_khao'            => (float) ($stop['gia_tham_khao'] ?? 0),
                    'gia_moi_nguoi'            => (float) ($stop['gia_moi_nguoi'] ?? 0),
                    'chi_phi_hien_thi_label'   => $stop['chi_phi_hien_thi_label'] ?? null,
                    'khoa_diem'                => (bool) ($stop['duoc_chon_thu_cong'] ?? false),
                    'ghi_chu'                  => (string) ($stop['mo_ta_vi_tri'] ?: 'Tuyến tối ưu GA + OpenFreeMap'),
                    'kinh_do'                  => (float) $stop['kinh_do'],
                    'vi_do'                    => (float) $stop['vi_do'],
                    'ten_danh_muc'             => (string) ($stop['ten_danh_muc'] ?? 'Danh thắng'),
                    'loai_diem_dung'           => (string) ($stop['loai_diem_dung'] ?? 'tham_quan'),
                    'loai_bua_an'              => $stop['loai_bua_an'] ?? null,
                    'badge_bua_an'             => $stop['badge_bua_an'] ?? null,
                    'la_diem_nghi_khach_san'   => (bool) ($stop['la_diem_nghi_khach_san'] ?? false),
                    'la_diem_nghi_tai_cho'     => (bool) ($stop['la_diem_nghi_tai_cho'] ?? false),
                    'la_dem_tinh_tien'         => (bool) ($stop['la_dem_tinh_tien'] ?? false),
                    'so_phong'                 => (int) ($stop['so_phong'] ?? 0),
                    'link_dat_phong'           => (string) ($stop['link_dat_phong'] ?? ''),
                    'the_khop_voi_nguoi_dung'  => $stop['the_khop_voi_nguoi_dung'] ?? [],
                    'khop_mua_label'           => $stop['khop_mua_label'] ?? null,
                    'scores_detail'            => $stop['scores_detail'] ?? null,
                    'la_su_kien_cau_rong'      => (bool) ($stop['la_su_kien_cau_rong'] ?? false),
                    'badge_su_kien'            => $stop['badge_su_kien'] ?? null,
                ];
            }

            $mappedDays[] = [
                'ngay_thu_may'           => (int) $dayRow['ngay_thu_may'],
                'ngay_thuc_te'           => $dayRow['ngay_thuc_te'] ?? null,
                'tieu_de_ngay'           => (string) $dayRow['tieu_de_ngay'],
                'chi_phi_ve_ngay'        => (float) ($dayRow['chi_phi_ve_ngay'] ?? 0),
                'chi_phi_an_uong_ngay'   => (float) ($dayRow['chi_phi_an_uong_ngay'] ?? 0),
                'chi_phi_luu_tru_ngay'   => (float) ($dayRow['chi_phi_luu_tru_ngay'] ?? 0),
                'chi_phi_di_chuyen_ngay' => (float) ($dayRow['chi_phi_di_chuyen_ngay'] ?? 0),
                'chi_phi_ngay'           => (float) ($dayRow['chi_phi_ngay'] ?? 0),
                'tong_km'                => (float) ($dayRow['tong_km'] ?? 0),
                'so_diem'                => count($mappedStops),
                'thoi_tiet'              => $dayRow['thoi_tiet'] ?? null,
                'co_su_kien_cau_rong'    => (bool) ($dayRow['co_su_kien_cau_rong'] ?? false),
                'stops'                  => $mappedStops,
            ];
        }

        return response()->json([
            'status'  => 1,
            'message' => $onlySelected
                ? 'Đã tối ưu lộ trình TSP / GA cho các điểm đã chọn và tính ngân sách dự kiến!'
                : 'Lập kế hoạch lịch trình thông minh thành công!',
            'data'    => [
                'che_do_toi_uu'         => $opt['che_do_toi_uu'] ?? 'full_planner',
                'ten_lich_trinh'        => $opt['ten_lich_trinh'] ?? ("Lịch trình Đà Nẵng {$soNgay}N" . ($soNgay > 1 ? ($soNgay - 1) . 'Đ' : '') . ' Thông Minh'),
                'ho_so_dau_vao'         => $opt['ho_so_dau_vao'] ?? null,
                'so_ngay'               => $soNgay,
                'ngay_khoi_hanh'        => $opt['ngay_khoi_hanh'] ?? null,
                'ngay_ket_thuc'         => $opt['ngay_ket_thuc'] ?? null,
                'ngan_sach'             => $opt['ngan_sach'],
                'so_nguoi'              => $opt['tong_nguoi'],
                'phuong_tien'           => $phuongTien,
                'nhip_do'               => $opt['nhip_do'],
                'tong_chi_phi_du_kien'  => $opt['tong_chi_phi'],
                'tong_quang_duong_km'   => $opt['tong_quang_duong_km'],
                'ti_le_phu_hop'         => $opt['fitness_tong_the'],
                'trong_ngan_sach'       => $opt['trong_ngan_sach'],
                'tien_du_phong_de_xuat' => $opt['tien_du_phong_de_xuat'],
                'chi_tiet_chi_phi'      => $opt['chi_tiet_chi_phi'],
                'khach_san_chon'        => $opt['khach_san_chon'],
                'goi_y_khach_san'       => $opt['goi_y_khach_san'],
                'phan_tich_mua'         => $opt['phan_tich_mua'] ?? null,
                'phan_tich_so_thich'    => $opt['phan_tich_so_thich'] ?? null,
                'phan_tich_thoi_tiet'   => $opt['phan_tich_thoi_tiet'],
                'thong_ke_ga'           => $opt['thong_ke_ga'],
                'days'                  => $mappedDays,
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
        $phuongTienMap = ['walk' => 'di_bo', 'di_bo' => 'di_bo', 'car' => 'o_to', 'o_to' => 'o_to', 'bike' => 'xe_may', 'xe_may' => 'xe_may'];
        $phuongTien = $phuongTienMap[(string) $request->phuong_tien] ?? 'xe_may';
        $nhipDoMap = ['thong_tha' => 'thu_tha', 'thu_tha' => 'thu_tha', 'vua_phai' => 'vua_phai', 'day_dac' => 'day_dac'];
        $nhipDo = $nhipDoMap[(string) $request->nhip_do] ?? 'vua_phai';
        $tongChiPhi = (float)($request->tong_chi_phi_du_kien ?? 0);
        $tiLePhuHop = (float)($request->ti_le_phu_hop ?? 95.0);
        $days = $request->days ?? [];

        $ngayBatDau = $request->ngay_bat_dau ?? date('Y-m-d');
        $ngayKetThuc = $request->ngay_ket_thuc ?? date('Y-m-d', strtotime('+' . ($soNgay - 1) . ' days'));

        $validPoiIds = DiaDiem::pluck('ma_dia_diem')->map(fn($v) => (string) $v)->toArray();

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

            $fallbackPoiId = $validPoiIds[0] ?? 'POI01';
            $validCatIds   = DB::table('danh_muc_dia_diems')->pluck('ma_danh_muc')->map(fn($v) => (string) $v)->toArray();
            $defaultWard   = DB::table('xa_phuongs')->select('ma_xa', 'ma_huyen')->first();
            $defaultMaXa   = $defaultWard ? (string) $defaultWard->ma_xa : '20203';
            $defaultMaHuyen = $defaultWard ? ($defaultWard->ma_huyen ?? null) : null;
            $customCache   = [];

            foreach ($days as $d) {
                $ngayThuMay = max(1, (int)($d['ngay_thu_may'] ?? 1));
                $stops = $d['stops'] ?? [];

                foreach ($stops as $idx => $stop) {
                    $maDiaDiem = trim((string) ($stop['ma_dia_diem'] ?? ''));
                    if ($maDiaDiem === '' || !in_array($maDiaDiem, $validPoiIds, true)) {
                        $tenCustom = trim((string) ($stop['ten_dia_diem'] ?? $stop['ten'] ?? ''));
                        $latCustom = $stop['vi_do'] ?? $stop['lat'] ?? null;
                        $lngCustom = $stop['kinh_do'] ?? $stop['lon'] ?? $stop['lng'] ?? null;

                        if ($tenCustom !== '' && is_numeric($latCustom) && is_numeric($lngCustom)) {
                            $latF     = (float) $latCustom;
                            $lngF     = (float) $lngCustom;
                            $cacheKey = mb_strtolower($tenCustom) . '|' . round($latF, 4) . '|' . round($lngF, 4);

                            if (isset($customCache[$cacheKey])) {
                                $maDiaDiem = $customCache[$cacheKey];
                            } else {
                                $matchedExisting = DiaDiem::where('ten_dia_diem', $tenCustom)
                                    ->whereBetween('vi_do', [$latF - 0.001, $latF + 0.001])
                                    ->whereBetween('kinh_do', [$lngF - 0.001, $lngF + 0.001])
                                    ->first();

                                if ($matchedExisting) {
                                    $maDiaDiem = (string) $matchedExisting->ma_dia_diem;
                                } else {
                                    $rawCat = trim((string) ($stop['ma_danh_muc'] ?? 'DM01'));
                                    $maDanhMuc = in_array($rawCat, $validCatIds, true) ? $rawCat : ($validCatIds[0] ?? 'DM01');
                                    $newPoi = DiaDiem::create([
                                        'ma_danh_muc'          => $maDanhMuc,
                                        'ma_xa'                => $defaultMaXa,
                                        'ma_huyen_cu'          => $defaultMaHuyen,
                                        'nguoi_tao_id'         => (string) $user->ma_nguoi_dung,
                                        'ten_dia_diem'         => mb_substr($tenCustom, 0, 255),
                                        'dia_chi'              => mb_substr(trim((string) ($stop['dia_chi'] ?? 'Đà Nẵng')) ?: 'Đà Nẵng', 0, 255),
                                        'vi_do'                => $latF,
                                        'kinh_do'              => $lngF,
                                        'osm_id'               => str_starts_with($maDiaDiem, 'EXT_') ? $maDiaDiem : null,
                                        'gio_mo_cua'           => '07:00:00',
                                        'gio_dong_cua'         => '22:00:00',
                                        'gia_tham_khao'        => max(0.0, (float) ($stop['gia_tham_khao'] ?? 0)),
                                        'thoi_luong_tham_quan' => max(15, (int) ($stop['thoi_luong_tham_quan'] ?? 60)),
                                        'mo_ta'                => (string) ($stop['mo_ta'] ?? 'Điểm dừng chân tùy chỉnh trên bản đồ.'),
                                        'trang_thai_duyet'     => 'cho_duyet',
                                    ]);
                                    $maDiaDiem = (string) $newPoi->ma_dia_diem;
                                }
                                $validPoiIds[]          = $maDiaDiem;
                                $customCache[$cacheKey] = $maDiaDiem;
                            }
                        } else {
                            $maDiaDiem = $fallbackPoiId;
                        }
                    }
                    [$gioDen, $gioRoi] = $this->chuanHoaGioDungLuu(
                        (string) ($stop['gio_den'] ?? $stop['gio_bat_dau'] ?? '08:00'),
                        (string) ($stop['gio_roi'] ?? $stop['gio_ket_thuc'] ?? '10:00')
                    );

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
                'dia_diems.ma_danh_muc',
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
                    $gioDen = substr((string) $s->gio_den_du_kien, 0, 5);
                    $gioRoi = substr((string) $s->gio_roi_du_kien, 0, 5);
                    $tenDanhMuc = (string) ($s->ten_danh_muc ?: 'Khám phá');
                    $isHotel = in_array((string) ($s->ma_danh_muc ?? ''), ['DM09', '9'], true)
                        || str_contains(mb_strtolower($tenDanhMuc), 'khách sạn')
                        || str_contains(mb_strtolower($tenDanhMuc), 'resort');
                    $isDragon = ((string) $s->ma_dia_diem === 'POI04' && $gioDen >= '19:30');

                    return [
                        'ma_chi_tiet'              => $s->ma_chi_tiet,
                        'ma_dia_diem'              => $s->ma_dia_diem,
                        'ma_danh_muc'              => $s->ma_danh_muc ?? null,
                        'ten_dia_diem'             => $s->ten_dia_diem,
                        'ten_danh_muc'             => $tenDanhMuc,
                        'hinh_anh'                 => $s->hinh_anh ?: 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=600&auto=format&fit=crop&q=80',
                        'dia_chi'                  => $s->dia_chi,
                        'mo_ta'                    => $s->poi_mo_ta ?: 'Điểm dừng chân hấp dẫn trong hành trình.',
                        'gio_den'                  => $gioDen,
                        'gio_roi'                  => $gioRoi,
                        'gio_bat_dau'              => $gioDen,
                        'gio_ket_thuc'             => $gioRoi,
                        'khung_gio'                => "{$gioDen} - {$gioRoi}",
                        'khoang_cach_km'           => round($s->khoang_cach_di_chuyen / 1000, 1),
                        'thoi_gian_di_chuyen'      => "{$s->thoi_gian_di_chuyen} phút",
                        'thoi_gian_di_chuyen_phut' => (int)$s->thoi_gian_di_chuyen,
                        'chi_phi_uoc_tinh'         => (float)$s->chi_phi_du_kien,
                        'gia_tham_khao'            => (float)($s->gia_tham_khao ?? 0),
                        'khoa_diem'                => (bool)$s->khoa_diem,
                        'la_diem_nghi_khach_san'   => $isHotel,
                        'la_su_kien_cau_rong'      => $isDragon,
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

    /**
     * Chuẩn hóa cặp giờ đến - giờ rời dạng HH:MM:SS và bảo đảm gio_den_du_kien < gio_roi_du_kien.
     */
    private function chuanHoaGioDungLuu(string $rawDen, string $rawRoi): array
    {
        $parseMinutes = static function (string $t, int $defaultMin): int {
            $clean = trim($t);
            $parts = explode(':', $clean);
            if (count($parts) < 2 || !is_numeric($parts[0]) || !is_numeric($parts[1])) {
                return $defaultMin;
            }
            $h = max(0, min(23, (int) $parts[0]));
            $m = max(0, min(59, (int) $parts[1]));
            return ($h * 60) + $m;
        };

        $denMin = $parseMinutes($rawDen, 480);
        $roiMin = $parseMinutes($rawRoi, 600);

        if ($roiMin <= $denMin) {
            if ($denMin <= 1424) {
                $roiMin = $denMin + 15;
            } else {
                $roiMin = 1439;
                $denMin = 1424;
            }
        }

        return [
            sprintf('%02d:%02d:00', intdiv($denMin, 60), $denMin % 60),
            sprintf('%02d:%02d:00', intdiv($roiMin, 60), $roiMin % 60),
        ];
    }
}
