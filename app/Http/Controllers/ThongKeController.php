<?php

namespace App\Http\Controllers;

use App\Models\TourDuLich;
use App\Models\HoSoDoiTac;
use App\Models\NguoiDung;
use App\Models\DatTour;
use App\Models\DanhMucDiaDiem;
use App\Models\DiaDiem;
use App\Models\DanhGia;
use App\Models\LichTrinh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ThongKeController extends Controller
{
    public function getData(Request $request)
    {
        $this->dongBoTrangThaiDatTour();

        $period = $request->period ?? 'all';
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        // --- 1. QUERY BẢNG ĐẶT TOUR (DAT_TOURS) KÈM BỘ LỌC NGÀY ---
        $bookingBase = DB::table('dat_tours')->whereNull('dat_tours.deleted_at');
        if ($dateFrom) {
            $bookingBase->whereDate('dat_tours.created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $bookingBase->whereDate('dat_tours.created_at', '<=', $dateTo);
        }

        // Clone query để tính toán các chỉ số
        $allBookings = (clone $bookingBase)
            ->leftJoin('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->leftJoin('tour_du_lichs', 'lich_khoi_hanhs.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->leftJoin('nguoi_dungs', 'dat_tours.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->select(
                'dat_tours.ma_dat_tour',
                'dat_tours.ma_nguoi_dung',
                'dat_tours.so_nguoi',
                'dat_tours.tong_tien',
                'dat_tours.so_tien_giam',
                'dat_tours.thanh_tien',
                'dat_tours.trang_thai',
                'dat_tours.ghi_chu',
                'dat_tours.created_at',
                'tour_du_lichs.ma_tour',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.hinh_anh as tour_hinh_anh',
                'tour_du_lichs.gia_nguoi_lon',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac',
                'nguoi_dungs.ho_va_ten as ten_khach_hang',
                'nguoi_dungs.email as email_khach_hang',
                'nguoi_dungs.so_dien_thoai as sdt_khach_hang'
            )
            ->orderBy('dat_tours.created_at', 'desc')
            ->get();

        $totalBookings = $allBookings->count();
        $totalGMVNum = (float) $allBookings->sum('thanh_tien');
        $totalOriginalRevenue = (float) $allBookings->sum('tong_tien');
        $totalDiscount = (float) $allBookings->sum('so_tien_giam');
        $platformFeeNum = $totalGMVNum * 0.10; // Phí hoa hồng sàn 10%
        $totalTourists = (int) $allBookings->sum('so_nguoi');

        // --- 2. BIỂU ĐỒ 1: DOANH THU & ĐƠN ĐẶT THEO THỜI GIAN (TIMELINE) ---
        $timelineGrouped = $allBookings->groupBy(function ($item) {
            return date('d/m', strtotime($item->created_at));
        });

        $timelineRevenue = [];
        foreach ($timelineGrouped as $dateKey => $items) {
            $dayRev = (float) $items->sum('thanh_tien');
            $dayCount = $items->count();
            $dayTourists = (int) $items->sum('so_nguoi');
            $timelineRevenue[] = [
                'label'    => $dateKey,
                'revenue'  => $dayRev,
                'val'      => round($dayRev / 1000000, 2), // Triệu đồng
                'orders'   => $dayCount,
                'tourists' => $dayTourists
            ];
        }

        // Nhóm theo tháng
        $monthlyRevenue = [];
        $byMonthGroup = $allBookings->groupBy(function ($item) {
            return 'T' . date('m', strtotime($item->created_at));
        });
        foreach ($byMonthGroup as $mKey => $items) {
            $mRev = (float) $items->sum('thanh_tien');
            $monthlyRevenue[] = [
                'month'   => $mKey,
                'val'     => round($mRev / 1000000, 2),
                'revenue' => $mRev,
                'orders'  => $items->count()
            ];
        }

        // --- 3. BIỂU ĐỒ 2: CƠ CẤU TRẠNG THÁI ĐƠN HÀNG (DAT_TOURS) ---
        $statusLabels = [
            'da_xac_nhan'  => 'Đã xác nhận',
            'hoan_thanh'   => 'Hoàn thành',
            'cho_xac_nhan' => 'Chờ xác nhận',
            'da_huy'       => 'Đã hủy',
            'tu_choi'      => 'Từ chối'
        ];
        $statusColors = [
            'da_xac_nhan'  => '#126782',
            'hoan_thanh'   => '#15803D',
            'cho_xac_nhan' => '#B45309',
            'da_huy'       => '#B91C1C',
            'tu_choi'      => '#64748B'
        ];

        $statusGrouped = $allBookings->groupBy('trang_thai');
        $statusDistribution = [];
        foreach ($statusGrouped as $stKey => $items) {
            $count = $items->count();
            $pct = $totalBookings > 0 ? round(($count / $totalBookings) * 100, 1) : 0;
            $statusDistribution[] = [
                'key'         => $stKey,
                'label'       => $statusLabels[$stKey] ?? ucfirst($stKey),
                'count'       => $count,
                'percentage'  => $pct,
                'revenue'     => (float) $items->sum('thanh_tien'),
                'revenue_str' => number_format((float) $items->sum('thanh_tien'), 0, ',', '.') . ' đ',
                'color'       => $statusColors[$stKey] ?? '#126782'
            ];
        }

        // --- 4. BIỂU ĐỒ 3: PHÂN BỔ ĐỊA ĐIỂM THEO DANH MỤC & OSM (DANH_MUC_DIA_DIEMS & DIA_DIEMS) ---
        $categories = DB::table('danh_muc_dia_diems')
            ->leftJoin('dia_diems', 'danh_muc_dia_diems.ma_danh_muc', '=', 'dia_diems.ma_danh_muc')
            ->select(
                'danh_muc_dia_diems.ma_danh_muc',
                'danh_muc_dia_diems.ten_danh_muc',
                DB::raw('count(dia_diems.ma_dia_diem) as count_poi'),
                DB::raw('count(case when dia_diems.osm_id is not null then 1 end) as osm_linked_count')
            )
            ->groupBy('danh_muc_dia_diems.ma_danh_muc', 'danh_muc_dia_diems.ten_danh_muc')
            ->orderBy('count_poi', 'desc')
            ->get();

        $totalPois = (int) DB::table('dia_diems')->whereNull('deleted_at')->count();
        $totalOsmLinked = (int) DB::table('dia_diems')->whereNull('deleted_at')->whereNotNull('osm_id')->count();
        $categoryDistribution = [];
        $catColors = ['#126782', '#17BEBB', '#102A43', '#1D4ED8', '#FFB454', '#15803D', '#B45309', '#C2410C', '#64748B', '#0284C7'];

        foreach ($categories as $idx => $cat) {
            $pct = $totalPois > 0 ? round(($cat->count_poi / $totalPois) * 100, 1) : 0;
            $categoryDistribution[] = [
                'id'               => $cat->ma_danh_muc,
                'name'             => $cat->ten_danh_muc,
                'count'            => (int) $cat->count_poi,
                'osm_linked'       => (int) $cat->osm_linked_count,
                'percentage'       => $pct,
                'color'            => $catColors[$idx % count($catColors)]
            ];
        }

        // --- 5. BIỂU ĐỒ 4: PHÂN TÍCH ĐÁNH GIÁ & SAO TRẢI NGHIỆM (DANH_GIAS) ---
        $reviews = DB::table('danh_gias')->whereNull('deleted_at')->get();
        $totalReviews = $reviews->count();
        $avgScore = $totalReviews > 0 ? round($reviews->avg('so_sao'), 1) : 5.0;

        $starCounts = [
            5 => $reviews->where('so_sao', 5)->count(),
            4 => $reviews->where('so_sao', 4)->count(),
            3 => $reviews->where('so_sao', 3)->count(),
            2 => $reviews->where('so_sao', 2)->count(),
            1 => $reviews->where('so_sao', 1)->count()
        ];
        $positiveCount = $starCounts[5] + $starCounts[4];
        $neutralCount = $starCounts[3];
        $negativeCount = $starCounts[2] + $starCounts[1];

        $reviewDistribution = [
            'total'          => $totalReviews,
            'avg_score'      => $avgScore,
            'positive_pct'   => $totalReviews > 0 ? round(($positiveCount / $totalReviews) * 100, 1) : 100,
            'neutral_pct'    => $totalReviews > 0 ? round(($neutralCount / $totalReviews) * 100, 1) : 0,
            'negative_pct'   => $totalReviews > 0 ? round(($negativeCount / $totalReviews) * 100, 1) : 0,
            'positive_count' => $positiveCount,
            'neutral_count'  => $neutralCount,
            'negative_count' => $negativeCount,
            'stars'          => [
                ['star' => 5, 'count' => $starCounts[5], 'pct' => $totalReviews > 0 ? round(($starCounts[5] / $totalReviews) * 100, 1) : 0],
                ['star' => 4, 'count' => $starCounts[4], 'pct' => $totalReviews > 0 ? round(($starCounts[4] / $totalReviews) * 100, 1) : 0],
                ['star' => 3, 'count' => $starCounts[3], 'pct' => $totalReviews > 0 ? round(($starCounts[3] / $totalReviews) * 100, 1) : 0],
                ['star' => 2, 'count' => $starCounts[2], 'pct' => $totalReviews > 0 ? round(($starCounts[2] / $totalReviews) * 100, 1) : 0],
                ['star' => 1, 'count' => $starCounts[1], 'pct' => $totalReviews > 0 ? round(($starCounts[1] / $totalReviews) * 100, 1) : 0],
            ]
        ];

        // --- 6. BIỂU ĐỒ 5: THỐNG KÊ LỊCH TRÌNH AI TRAVEL PLANNER (LICH_TRINHS) ---
        $itineraries = DB::table('lich_trinhs')->whereNull('deleted_at')->get();
        $totalItineraries = $itineraries->count();
        $avgAiBudget = (float) ($itineraries->avg('tong_ngan_sach') ?? 0);
        $avgMatchRate = (float) ($itineraries->avg('ti_le_phu_hop') ?? 95.0);

        $transportGrouped = $itineraries->groupBy('phuong_tien');
        $transportStats = [];
        $vehicleNames = [
            'xe_may' => 'Xe máy du lịch',
            'o_to'   => 'Ô tô / Xe riêng',
            'xe_bus' => 'Xe bus công cộng',
            'di_bo'  => 'Đi bộ dạo phố'
        ];
        foreach ($transportGrouped as $vKey => $vItems) {
            $vCount = $vItems->count();
            $transportStats[] = [
                'vehicle'    => $vKey,
                'name'       => $vehicleNames[$vKey] ?? ucfirst($vKey),
                'count'      => $vCount,
                'percentage' => $totalItineraries > 0 ? round(($vCount / $totalItineraries) * 100, 1) : 0,
                'avg_budget' => number_format((float)$vItems->avg('tong_ngan_sach'), 0, ',', '.') . ' đ'
            ];
        }

        // --- 7. BẢNG XẾP HẠNG TOP TOUR THEO DOANH THU THỰC TẾ ---
        $tourBookingsGroup = $allBookings->groupBy('ma_tour');
        $topTours = [];

        $allTours = TourDuLich::leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->select(
                'tour_du_lichs.ma_tour',
                'tour_du_lichs.ten_tour as name',
                'tour_du_lichs.gia_nguoi_lon as price',
                'tour_du_lichs.hinh_anh',
                'ho_so_doi_tacs.ten_cong_ty as agency'
            )
            ->get();

        foreach ($allTours as $t) {
            $tBookings = $tourBookingsGroup->get($t->ma_tour, collect());
            $tRevenue = (float) $tBookings->sum('thanh_tien');
            $tSeats = (int) $tBookings->sum('so_nguoi');
            $tCount = $tBookings->count();

            $topTours[] = [
                'ma_tour'     => $t->ma_tour,
                'name'        => $t->name,
                'agency'      => $t->agency ?? 'Doanh nghiệp Lữ Hành Đà Nẵng',
                'price'       => (float) $t->price,
                'price_str'   => number_format((float) $t->price, 0, ',', '.') . ' đ',
                'sold_seats'  => $tSeats,
                'orders_count'=> $tCount,
                'revenue'     => $tRevenue,
                'revenue_str' => number_format($tRevenue, 0, ',', '.') . ' đ',
                'image'       => $t->hinh_anh ?? 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?auto=format&fit=crop&w=400&q=80'
            ];
        }

        usort($topTours, function ($a, $b) {
            return $b['revenue'] <=> $a['revenue'];
        });

        $rank = 1;
        foreach ($topTours as &$tt) {
            $tt['rank'] = $rank++;
        }
        unset($tt);

        // --- 8. BIỂU ĐỒ 6: TĂNG TRƯỞNG NGƯỜI DÙNG ĐĂNG KÝ MỚI (NGUOI_DUNGS) ---
        $allUsersList = DB::table('nguoi_dungs')->whereNull('deleted_at')->orderBy('created_at', 'asc')->get();
        $totalRegisteredUsers = $allUsersList->count();
        $activeUsersCount = $allUsersList->where('trang_thai', 1)->count();
        $lockedUsersCount = $allUsersList->where('trang_thai', 0)->count();
        $verifiedUsersCount = $allUsersList->where('is_kich_hoat', 1)->count();
        $unverifiedUsersCount = $totalRegisteredUsers - $verifiedUsersCount;

        // Nhóm đăng ký người dùng theo tháng
        $usersByMonth = $allUsersList->groupBy(function ($u) {
            return date('m/Y', strtotime($u->created_at));
        });

        $userGrowthTimeline = [];
        $cumulativeUsers = 0;
        foreach ($usersByMonth as $mKey => $uList) {
            $monthCount = $uList->count();
            $cumulativeUsers += $monthCount;
            $userGrowthTimeline[] = [
                'period'           => 'T' . $mKey,
                'month_name'       => 'Tháng ' . $mKey,
                'new_users'        => $monthCount,
                'cumulative_users' => $cumulativeUsers,
            ];
        }

        // --- 9. BIỂU ĐỒ 7: THẺ SỞ THÍCH DU KHÁCH (SO_THICH_DU_KHACHS + THE_SO_THICHS) ---
        $rawInterests = DB::table('so_thich_du_khachs')
            ->leftJoin('the_so_thichs', 'so_thich_du_khachs.ma_the', '=', 'the_so_thichs.ma_the')
            ->select('the_so_thichs.ten_the', DB::raw('count(*) as count'))
            ->groupBy('the_so_thichs.ten_the')
            ->orderBy('count', 'desc')
            ->get();

        $totalInterestTags = $rawInterests->sum('count');
        $tagPalette = ['#126782', '#17BEBB', '#102A43', '#1D4ED8', '#FFB454', '#15803D', '#B45309', '#C2410C', '#64748B', '#0284C7'];
        $interestsDistribution = [];
        foreach ($rawInterests as $tIdx => $tRow) {
            $tCount = (int) $tRow->count;
            $interestsDistribution[] = [
                'name'       => $tRow->ten_the ?? 'Chưa xác định',
                'count'      => $tCount,
                'percentage' => $totalInterestTags > 0 ? round(($tCount / $totalInterestTags) * 100, 1) : 0,
                'color'      => $tagPalette[$tIdx % count($tagPalette)]
            ];
        }

        // --- 10. BIỂU ĐỒ 8: TOP ĐỊA ĐIỂM YÊU THÍCH / WISHLIST (DIA_DIEM_YEU_THICHS) ---
        $rawFavorites = DB::table('dia_diem_yeu_thichs')
            ->leftJoin('dia_diems', 'dia_diem_yeu_thichs.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
            ->leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ten_dia_diem',
                'dia_diems.osm_id',
                'danh_muc_dia_diems.ten_danh_muc',
                DB::raw('count(*) as fav_count')
            )
            ->groupBy('dia_diems.ma_dia_diem', 'dia_diems.ten_dia_diem', 'dia_diems.osm_id', 'danh_muc_dia_diems.ten_danh_muc')
            ->orderBy('fav_count', 'desc')
            ->get();

        $totalWishlists = $rawFavorites->sum('fav_count');
        $favoritedPois = [];
        foreach ($rawFavorites as $fRow) {
            $favoritedPois[] = [
                'id'         => $fRow->ma_dia_diem,
                'name'       => $fRow->ten_dia_diem,
                'category'   => $fRow->ten_danh_muc ?? 'Thắng cảnh',
                'osm_id'     => $fRow->osm_id,
                'count'      => (int) $fRow->fav_count,
                'percentage' => $totalWishlists > 0 ? round(($fRow->fav_count / $totalWishlists) * 100, 1) : 0
            ];
        }

        // --- 11. BIỂU ĐỒ 9: THIẾT BỊ & NỀN TẢNG TRUY CẬP (PHIEN_DANG_NHAPS) ---
        $sessions = DB::table('phien_dang_nhaps')->get();
        $totalSessions = $sessions->count();
        $osCounts = [];
        $browserCounts = [];
        $deviceTypes = ['Desktop' => 0, 'Mobile' => 0, 'Tablet' => 0];

        foreach ($sessions as $s) {
            $dev = $s->thiet_bi ?? 'Khác';
            // Phân loại Hệ điều hành & Loại thiết bị
            if (stripos($dev, 'Windows') !== false) {
                $osCounts['Windows'] = ($osCounts['Windows'] ?? 0) + 1;
                $deviceTypes['Desktop']++;
            } elseif (stripos($dev, 'macOS') !== false) {
                $osCounts['macOS'] = ($osCounts['macOS'] ?? 0) + 1;
                $deviceTypes['Desktop']++;
            } elseif (stripos($dev, 'iPhone') !== false) {
                $osCounts['iOS (iPhone)'] = ($osCounts['iOS (iPhone)'] ?? 0) + 1;
                $deviceTypes['Mobile']++;
            } elseif (stripos($dev, 'iPad') !== false) {
                $osCounts['iPadOS'] = ($osCounts['iPadOS'] ?? 0) + 1;
                $deviceTypes['Tablet']++;
            } elseif (stripos($dev, 'Android') !== false) {
                $osCounts['Android'] = ($osCounts['Android'] ?? 0) + 1;
                $deviceTypes['Mobile']++;
            } elseif (stripos($dev, 'Ubuntu') !== false || stripos($dev, 'Linux') !== false) {
                $osCounts['Linux'] = ($osCounts['Linux'] ?? 0) + 1;
                $deviceTypes['Desktop']++;
            } else {
                $osCounts['Khác'] = ($osCounts['Khác'] ?? 0) + 1;
                $deviceTypes['Desktop']++;
            }

            // Phân loại Trình duyệt
            if (stripos($dev, 'Chrome') !== false) {
                $browserCounts['Google Chrome'] = ($browserCounts['Google Chrome'] ?? 0) + 1;
            } elseif (stripos($dev, 'Safari') !== false) {
                $browserCounts['Apple Safari'] = ($browserCounts['Apple Safari'] ?? 0) + 1;
            } elseif (stripos($dev, 'Edge') !== false) {
                $browserCounts['Microsoft Edge'] = ($browserCounts['Microsoft Edge'] ?? 0) + 1;
            } elseif (stripos($dev, 'Firefox') !== false) {
                $browserCounts['Mozilla Firefox'] = ($browserCounts['Mozilla Firefox'] ?? 0) + 1;
            } else {
                $browserCounts['Trình duyệt khác'] = ($browserCounts['Trình duyệt khác'] ?? 0) + 1;
            }
        }

        $osStats = [];
        $osPalette = ['#126782', '#17BEBB', '#102A43', '#1D4ED8', '#FFB454', '#64748B'];
        $idxOs = 0;
        foreach ($osCounts as $osName => $cnt) {
            $osStats[] = [
                'name'       => $osName,
                'count'      => $cnt,
                'percentage' => $totalSessions > 0 ? round(($cnt / $totalSessions) * 100, 1) : 0,
                'color'      => $osPalette[$idxOs % count($osPalette)]
            ];
            $idxOs++;
        }

        $browserStats = [];
        $idxBr = 0;
        foreach ($browserCounts as $brName => $bCnt) {
            $browserStats[] = [
                'name'       => $brName,
                'count'      => $bCnt,
                'percentage' => $totalSessions > 0 ? round(($bCnt / $totalSessions) * 100, 1) : 0,
                'color'      => $catColors[$idxBr % count($catColors)]
            ];
            $idxBr++;
        }

        // --- 12. BIỂU ĐỒ 10: CƠ CẤU ĐỘ TUỔI KHÁCH THAM GIA TOUR (KHACH_THAM_GIA_TOURS) ---
        $guestRows = DB::table('khach_tham_gia_tours')->get();
        $totalGuests = $guestRows->count();
        $adultCount = $guestRows->where('loai_khach', 'nguoi_lon')->count();
        $childCount = $guestRows->where('loai_khach', 'tre_em')->count();

        $guestDemographics = [
            'total'          => $totalGuests,
            'adult_count'    => $adultCount,
            'child_count'    => $childCount,
            'adult_pct'      => $totalGuests > 0 ? round(($adultCount / $totalGuests) * 100, 1) : 0,
            'child_pct'      => $totalGuests > 0 ? round(($childCount / $totalGuests) * 100, 1) : 0,
        ];

        // --- 13. BIỂU ĐỒ 11: AN TOÀN & BÁO CÁO VI PHẠM (BAO_CAO_VI_PHAMS) ---
        $reportRows = DB::table('bao_cao_vi_phams')->whereNull('deleted_at')->get();
        $totalReports = $reportRows->count();
        $resolvedReports = $reportRows->where('trang_thai_xu_ly', 'da_xu_ly')->count();
        $pendingReports = $reportRows->where('trang_thai_xu_ly', 'cho_xu_ly')->count();
        $rejectedReports = $reportRows->where('trang_thai_xu_ly', 'bac_bo')->count();

        $reasonNames = [
            'sai_thong_tin' => 'Sai lệch thông tin',
            'khong_phu_hop' => 'Nội dung không phù hợp',
            'spam'          => 'Spam & Quảng cáo',
        ];
        $reportsByReason = [];
        foreach ($reportRows->groupBy('loai_ly_do') as $rKey => $rGroup) {
            $reportsByReason[] = [
                'key'        => $rKey,
                'label'      => $reasonNames[$rKey] ?? ucfirst($rKey),
                'count'      => $rGroup->count(),
                'percentage' => $totalReports > 0 ? round(($rGroup->count() / $totalReports) * 100, 1) : 0
            ];
        }

        $safetyStats = [
            'total'           => $totalReports,
            'resolved'        => $resolvedReports,
            'pending'         => $pendingReports,
            'rejected'        => $rejectedReports,
            'resolution_rate' => $totalReports > 0 ? round(($resolvedReports / $totalReports) * 100, 1) : 100,
            'by_reason'       => $reportsByReason
        ];

        // --- 14. DỮ LIỆU DRILL-DOWN CHI TIẾT ---
        $detailedBookings = $allBookings->map(function ($b) use ($statusLabels) {
            return [
                'id'              => $b->ma_dat_tour,
                'code'            => $b->ma_dat_tour,
                'tour_name'       => $b->ten_tour ?? 'Tour Khám Phá Đà Nẵng',
                'customer_name'   => $b->ten_khach_hang ?? 'Khách vãng lai',
                'customer_email'  => $b->email_khach_hang ?? 'N/A',
                'customer_phone'  => $b->sdt_khach_hang ?? 'N/A',
                'partner_name'    => $b->ten_doi_tac ?? 'Trung tâm Du Lịch Đà Nẵng',
                'guests'          => $b->so_nguoi,
                'original_amount' => number_format($b->tong_tien, 0, ',', '.') . ' đ',
                'discount_amount' => number_format($b->so_tien_giam, 0, ',', '.') . ' đ',
                'final_amount'    => number_format($b->thanh_tien, 0, ',', '.') . ' đ',
                'raw_final'       => (float) $b->thanh_tien,
                'status'          => $b->trang_thai,
                'status_label'    => $statusLabels[$b->trang_thai] ?? $b->trang_thai,
                'notes'           => $b->ghi_chu ?? 'Không có ghi chú thêm',
                'created_at'      => date('d/m/Y H:i', strtotime($b->created_at))
            ];
        });

        $detailedPois = DB::table('dia_diems')
            ->leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ten_dia_diem',
                'dia_diems.dia_chi',
                'dia_diems.vi_do',
                'dia_diems.kinh_do',
                'dia_diems.osm_id',
                'dia_diems.gia_tham_khao',
                'dia_diems.thoi_luong_tham_quan',
                'danh_muc_dia_diems.ten_danh_muc'
            )
            ->whereNull('dia_diems.deleted_at')
            ->get()
            ->map(function ($p) {
                return [
                    'id'            => $p->ma_dia_diem,
                    'name'          => $p->ten_dia_diem,
                    'category'      => $p->ten_danh_muc ?? 'Chưa phân loại',
                    'address'       => $p->dia_chi ?? 'Đà Nẵng',
                    'osm_id'        => $p->osm_id,
                    'coordinates'   => ($p->vi_do && $p->kinh_do) ? "{$p->vi_do}, {$p->kinh_do}" : 'Chưa có',
                    'price'         => number_format($p->gia_tham_khao, 0, ',', '.') . ' đ',
                    'duration'      => $p->thoi_luong_tham_quan ? "{$p->thoi_luong_tham_quan} phút" : '60 phút'
                ];
            });

        $detailedItineraries = DB::table('lich_trinhs')
            ->leftJoin('nguoi_dungs', 'lich_trinhs.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->select(
                'lich_trinhs.ma_lich_trinh',
                'lich_trinhs.ten_lich_trinh',
                'lich_trinhs.tong_ngan_sach',
                'lich_trinhs.so_nguoi',
                'lich_trinhs.phuong_tien',
                'lich_trinhs.ti_le_phu_hop',
                'lich_trinhs.created_at',
                'nguoi_dungs.ho_va_ten as creator_name'
            )
            ->whereNull('lich_trinhs.deleted_at')
            ->get()
            ->map(function ($it) {
                return [
                    'id'         => $it->ma_lich_trinh,
                    'title'      => $it->ten_lich_trinh,
                    'creator'    => $it->creator_name ?? 'Du khách',
                    'budget'     => number_format($it->tong_ngan_sach, 0, ',', '.') . ' đ',
                    'guests'     => $it->so_nguoi,
                    'vehicle'    => $it->phuong_tien === 'xe_may' ? 'Xe máy' : 'Ô tô riêng',
                    'match_rate' => $it->ti_le_phu_hop ? "{$it->ti_le_phu_hop}%" : '98%',
                    'created_at' => date('d/m/Y', strtotime($it->created_at))
                ];
            });

        $detailedUsers = $allUsersList->map(function ($u) {
            return [
                'id'          => $u->ma_nguoi_dung,
                'name'        => $u->ho_va_ten,
                'email'       => $u->email,
                'phone'       => $u->so_dien_thoai ?? 'N/A',
                'address'     => $u->dia_chi ?? 'Đà Nẵng',
                'avatar'      => $u->anh_dai_dien ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80',
                'status'      => $u->trang_thai == 1 ? 'Hoạt động' : 'Tạm khóa',
                'is_active'   => (bool) $u->trang_thai,
                'is_verified' => (bool) $u->is_kich_hoat,
                'created_at'  => date('d/m/Y H:i', strtotime($u->created_at))
            ];
        });

        $detailedReports = DB::table('bao_cao_vi_phams')
            ->leftJoin('nguoi_dungs as reporters', 'bao_cao_vi_phams.nguoi_bao_cao_id', '=', 'reporters.ma_nguoi_dung')
            ->leftJoin('dia_diems', 'bao_cao_vi_phams.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
            ->select(
                'bao_cao_vi_phams.ma_bao_cao',
                'bao_cao_vi_phams.loai_ly_do',
                'bao_cao_vi_phams.mo_ta',
                'bao_cao_vi_phams.trang_thai_xu_ly',
                'bao_cao_vi_phams.ket_qua_xu_ly',
                'bao_cao_vi_phams.created_at',
                'reporters.ho_va_ten as reporter_name',
                'dia_diems.ten_dia_diem as target_name'
            )
            ->whereNull('bao_cao_vi_phams.deleted_at')
            ->get()
            ->map(function ($rep) use ($reasonNames) {
                return [
                    'id'          => $rep->ma_bao_cao,
                    'reporter'    => $rep->reporter_name ?? 'Người dùng',
                    'target'      => $rep->target_name ?? 'Địa điểm du lịch',
                    'reason'      => $reasonNames[$rep->loai_ly_do] ?? $rep->loai_ly_do,
                    'description' => $rep->mo_ta,
                    'status'      => $rep->trang_thai_xu_ly,
                    'result'      => $rep->ket_qua_xu_ly ?? 'Chờ thẩm tra',
                    'created_at'  => date('d/m/Y H:i', strtotime($rep->created_at))
                ];
            });

        $totalPartners = (int) DB::table('ho_so_doi_tacs')->whereNull('deleted_at')->count();
        $totalTours = (int) DB::table('tour_du_lichs')->whereNull('deleted_at')->count();
        $totalCategories = (int) DB::table('danh_muc_dia_diems')->count();

        return response()->json([
            'status'               => true,
            'period'               => $period,
            'stats'                => [
                'gmv'                  => number_format($totalGMVNum, 0, ',', '.'),
                'gmv_raw'              => $totalGMVNum,
                'original_revenue'     => number_format($totalOriginalRevenue, 0, ',', '.'),
                'total_discount'       => number_format($totalDiscount, 0, ',', '.'),
                'platform_fee'         => number_format($platformFeeNum, 0, ',', '.'),
                'platform_fee_raw'     => $platformFeeNum,
                'total_bookings'       => $totalBookings,
                'total_tourists'       => $totalTourists,
                'total_users'          => $totalRegisteredUsers,
                'active_users_pct'     => $totalRegisteredUsers > 0 ? round(($activeUsersCount / $totalRegisteredUsers) * 100, 1) : 100,
                'total_partners'       => $totalPartners,
                'total_tours'          => $totalTours,
                'total_pois'           => $totalPois,
                'total_osm_linked'     => $totalOsmLinked,
                'total_categories'     => $totalCategories,
                'total_itineraries'    => $totalItineraries,
                'avg_ai_budget'        => number_format($avgAiBudget, 0, ',', '.') . ' đ',
                'avg_match_rate'       => round($avgMatchRate, 1) . '%',
                'avg_score'            => $avgScore,
                'total_reviews'        => $totalReviews,
                'total_wishlists'      => $totalWishlists,
                'total_tags'           => $totalInterestTags,
                'total_reports'        => $totalReports,
                'resolution_rate'      => $safetyStats['resolution_rate']
            ],
            // Bộ biểu đồ kinh doanh & tài chính
            'timelineRevenue'      => $timelineRevenue,
            'monthlyRevenue'       => $monthlyRevenue,
            'statusDistribution'   => $statusDistribution,
            'topTours'             => $topTours,
            // Bộ biểu đồ người dùng & hệ thống chung
            'userGrowthTimeline'   => $userGrowthTimeline,
            'userStatusStats'      => [
                'active'     => $activeUsersCount,
                'locked'     => $lockedUsersCount,
                'verified'   => $verifiedUsersCount,
                'unverified' => $unverifiedUsersCount
            ],
            'osStats'              => $osStats,
            'browserStats'         => $browserStats,
            'deviceTypes'          => $deviceTypes,
            'guestDemographics'    => $guestDemographics,
            // Bộ biểu đồ sở thích & điểm đến
            'interestsDistribution'=> $interestsDistribution,
            'favoritedPois'        => $favoritedPois,
            'categoryDistribution' => $categoryDistribution,
            'reviewDistribution'   => $reviewDistribution,
            'transportStats'       => $transportStats,
            'safetyStats'          => $safetyStats,
            // Dữ liệu chi tiết cho modal drill-down
            'details'              => [
                'bookings'    => $detailedBookings,
                'tours'       => $topTours,
                'pois'        => $detailedPois,
                'itineraries' => $detailedItineraries,
                'users'       => $detailedUsers,
                'reports'     => $detailedReports,
                'favorites'   => $favoritedPois,
                'interests'   => $interestsDistribution
            ]
        ]);
    }

    /**
     * Số liệu thực tế hiển thị ở chân trang Admin Portal
     */
    public function chanTrangAdmin()
    {
        $soDoiTac = DB::table('ho_so_doi_tacs')
            ->whereNull('deleted_at')
            ->where('trang_thai_duyet', 'da_duyet')
            ->count();

        $soTourHoatDong = DB::table('tour_du_lichs')
            ->whereNull('deleted_at')
            ->where('trang_thai', 1)
            ->where('trang_thai_duyet', 'da_duyet')
            ->count();

        $adminIds = DB::table('admins')
            ->whereNull('deleted_at')
            ->whereNotNull('ma_nguoi_dung')
            ->pluck('ma_nguoi_dung')
            ->all();

        $adminEmails = DB::table('admins')
            ->whereNull('deleted_at')
            ->whereNotNull('email')
            ->pluck('email')
            ->all();

        $daiDienDoiTacIds = DB::table('ho_so_doi_tacs')
            ->whereNull('deleted_at')
            ->whereNotNull('ma_nguoi_dai_dien')
            ->pluck('ma_nguoi_dai_dien')
            ->all();

        $loaiTruIds = array_values(array_unique(array_merge($adminIds, $daiDienDoiTacIds)));

        $khachHangQuery = DB::table('nguoi_dungs')->whereNull('deleted_at');
        if (!empty($loaiTruIds)) {
            $khachHangQuery->whereNotIn('ma_nguoi_dung', $loaiTruIds);
        }
        if (!empty($adminEmails)) {
            $khachHangQuery->whereNotIn('email', $adminEmails);
        }
        $soKhachHang = $khachHangQuery->count();

        return response()->json([
            'status' => 1,
            'data'   => [
                'so_doi_tac'        => (int) $soDoiTac,
                'so_tour_hoat_dong' => (int) $soTourHoatDong,
                'so_khach_hang'     => (int) $soKhachHang,
            ],
        ]);
    }
}
