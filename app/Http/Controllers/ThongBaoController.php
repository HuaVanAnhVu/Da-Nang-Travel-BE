<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\HoSoDoiTac;
use App\Models\NguoiDung;
use App\Models\ThongBao;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class ThongBaoController extends Controller
{
    /**
     * Helper tạo thông báo mới trong hệ thống
     */
    public static function taoThongBao(
        int|string $maNguoiNhan,
        string $tieuDe,
        string $noiDung,
        string $loaiThongBao = 'he_thong',
        string $vaiTroNhan = 'khach_hang'
    ): ?ThongBao {
        try {
            if ($maNguoiNhan === '' || $maNguoiNhan === 0 || $maNguoiNhan === '0') {
                return null;
            }
            return ThongBao::create([
                'ma_nguoi_nhan'  => (string) $maNguoiNhan,
                'tieu_de'        => $tieuDe,
                'noi_dung'       => $noiDung,
                'loai_thong_bao' => $loaiThongBao,
                'trang_thai'     => 0,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Lỗi tạo thông báo: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Gửi thông báo đến toàn bộ Quản trị viên / Kiểm duyệt viên đang hoạt động
     */
    public static function taoThongBaoChoAdmin(
        string $tieuDe,
        string $noiDung,
        string $loaiThongBao = 'kiem_duyet'
    ): void {
        try {
            $adminUserIds = Admin::where('tinh_trang', 1)
                ->whereNotNull('ma_nguoi_dung')
                ->pluck('ma_nguoi_dung')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            if (empty($adminUserIds)) {
                $adminUserIds = ['ND01'];
            }

            foreach ($adminUserIds as $maNguoiNhan) {
                self::taoThongBao($maNguoiNhan, $tieuDe, $noiDung, $loaiThongBao, 'admin');
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Lỗi tạo thông báo cho Admin: ' . $e->getMessage());
        }
    }

    /**
     * Resolve người dùng hiện tại từ Sanctum hoặc Bearer Token
     */
    private function resolveCurrentUser(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if ($user) {
            return $user;
        }

        $bearerToken = $request->bearerToken();
        if ($bearerToken) {
            $accessToken = PersonalAccessToken::findToken($bearerToken);
            if ($accessToken && $accessToken->tokenable) {
                return $accessToken->tokenable;
            }
        }

        return null;
    }

    /**
     * Lấy danh sách thông báo theo vai trò và ID người dùng đăng nhập
     */
    public function getData(Request $request)
    {
        $this->dongBoTrangThaiDatTour();

        $user = $this->resolveCurrentUser($request);
        if (!$user) {
            return response()->json([
                'status'      => 1,
                'data'        => [],
                'so_chua_doc' => 0,
            ]);
        }

        $query = ThongBao::query();
        $maNguoiDung = $user->ma_nguoi_dung;
        $isAdmin = Admin::where('ma_nguoi_dung', $maNguoiDung)
            ->orWhere('email', $user->email)
            ->exists() || str_contains(strtolower($user->email), 'admin');

        $isDoiTac = HoSoDoiTac::where('ma_nguoi_dai_dien', $maNguoiDung)
            ->exists() || str_contains(strtolower($user->email), 'doitac');

        // Bảng thong_baos dùng cột ma_nguoi_nhan để định danh người nhận theo mã (ND01, ND11, ND21...)
        if ($isAdmin) {
            $query->whereIn('ma_nguoi_nhan', [(string) $maNguoiDung, (string) $user->id]);
        } else {
            $query->where('ma_nguoi_nhan', $maNguoiDung);
        }

        // Lấy tối đa 50 thông báo mới nhất
        $thongBaos = $query->select(
                'ma_thong_bao',
                'ma_nguoi_nhan',
                'tieu_de',
                'noi_dung',
                'loai_thong_bao',
                'trang_thai',
                'created_at'
            )
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get();

        $now = Carbon::now();
        $thongBaosMapped = $thongBaos->map(function ($tb) use ($now, $isAdmin, $isDoiTac) {
            $createdAt = $tb->created_at ? Carbon::parse($tb->created_at) : $now;
            
            // Tính khoảng thời gian thân thiện (human readable)
            $diffInMinutes = $now->diffInMinutes($createdAt);
            if ($diffInMinutes < 1) {
                $thoiGianText = 'Vừa xong';
            } elseif ($diffInMinutes < 60) {
                $thoiGianText = $diffInMinutes . ' phút trước';
            } elseif ($diffInMinutes < 1440) {
                $thoiGianText = round($diffInMinutes / 60) . ' giờ trước';
            } else {
                $thoiGianText = round($diffInMinutes / 1440) . ' ngày trước';
            }

            $dieuHuong = $this->xacDinhDieuHuongThongBao($tb, $isAdmin, $isDoiTac);

            return [
                'ma_thong_bao'   => $tb->ma_thong_bao,
                'id'             => $tb->ma_thong_bao,
                'tieu_de'        => $tb->tieu_de,
                'noi_dung'       => $tb->noi_dung,
                'loai_thong_bao' => $tb->loai_thong_bao,
                'loai_nhan'      => $dieuHuong['loai_nhan'],
                'trang_thai'     => (int) $tb->trang_thai,
                'is_chua_doc'    => (int) $tb->trang_thai === 0,
                'thoi_gian'      => $thoiGianText,
                'ngay_tao'       => $createdAt->format('H:i d/m/Y'),
                'icon'           => $dieuHuong['icon'],
                'icon_bg'        => $dieuHuong['icon_bg'],
                'link'           => $dieuHuong['link'],
                'link_label'     => $dieuHuong['link_label'],
            ];
        });

        $soChuaDoc = $thongBaosMapped->where('trang_thai', 0)->count();

        return response()->json([
            'status'      => 1,
            'message'     => 'Lấy danh sách thông báo thành công',
            'so_chua_doc' => $soChuaDoc,
            'data'        => $thongBaosMapped->values(),
        ]);
    }

    /**
     * Xác định icon, nhãn loại, đường dẫn đích và nhãn nút điều hướng khớp đúng nội dung thông báo theo vai trò
     */
    private function xacDinhDieuHuongThongBao($tb, bool $isAdmin, bool $isDoiTac): array
    {
        $noiDungGop = mb_strtolower(($tb->tieu_de ?? '') . ' ' . ($tb->noi_dung ?? ''));
        $containsAny = static function (string $haystack, array $needles): bool {
            foreach ($needles as $needle) {
                if (str_contains($haystack, $needle)) {
                    return true;
                }
            }
            return false;
        };

        $vaiTro = $isAdmin ? 'admin' : ($isDoiTac ? 'doi_tac' : 'client');

        // Ưu tiên nhận diện theo ngữ cảnh cụ thể trước (tránh bị gộp sai vào he_thong)
        if ($containsAny($noiDungGop, ['voucher', 'ưu đãi', 'mã giảm', 'giảm giá', 'khuyến mãi'])) {
            return match ($vaiTro) {
                'admin'   => ['icon' => 'bx bx-purchase-tag-alt', 'icon_bg' => 'bg-amber-50 text-amber-600', 'loai_nhan' => 'Ưu đãi & Voucher', 'link' => '/admin/voucher', 'link_label' => 'Quản lý voucher'],
                'doi_tac' => ['icon' => 'bx bx-purchase-tag-alt', 'icon_bg' => 'bg-amber-50 text-amber-600', 'loai_nhan' => 'Ưu đãi & Voucher', 'link' => '/doitac/voucher', 'link_label' => 'Quản lý voucher'],
                default   => ['icon' => 'bx bx-gift', 'icon_bg' => 'bg-amber-50 text-amber-600', 'loai_nhan' => 'Ưu đãi & Voucher', 'link' => '/client/danh-muc-tour', 'link_label' => 'Xem tour & dùng voucher'],
            };
        }

        if ($containsAny($noiDungGop, ['đánh giá', 'nhận xét'])) {
            return match ($vaiTro) {
                'admin'   => ['icon' => 'bx bx-star', 'icon_bg' => 'bg-amber-50 text-amber-600', 'loai_nhan' => 'Đánh giá', 'link' => '/admin/danh-gia', 'link_label' => 'Quản lý đánh giá'],
                'doi_tac' => ['icon' => 'bx bx-star', 'icon_bg' => 'bg-amber-50 text-amber-600', 'loai_nhan' => 'Đánh giá', 'link' => '/doitac/danh-gia', 'link_label' => 'Xem đánh giá khách hàng'],
                default   => ['icon' => 'bx bx-star', 'icon_bg' => 'bg-amber-50 text-amber-600', 'loai_nhan' => 'Đánh giá', 'link' => '/client/quan-ly-don-dat-tour', 'link_label' => 'Đánh giá chuyến đi'],
            };
        }

        if ($containsAny($noiDungGop, ['vi phạm', 'báo cáo', 'sự cố', 'sai lệch'])) {
            return match ($vaiTro) {
                'admin'   => ['icon' => 'bx bx-error-alt', 'icon_bg' => 'bg-red-50 text-red-600', 'loai_nhan' => 'Báo cáo vi phạm', 'link' => '/admin/bao-cao-vi-pham', 'link_label' => 'Xử lý báo cáo vi phạm'],
                'doi_tac' => ['icon' => 'bx bx-error-alt', 'icon_bg' => 'bg-red-50 text-red-600', 'loai_nhan' => 'Cảnh báo', 'link' => '/doitac/xu-ly-dat-tour', 'link_label' => 'Xem xử lý đơn đặt'],
                default   => ['icon' => 'bx bx-error-alt', 'icon_bg' => 'bg-red-50 text-red-600', 'loai_nhan' => 'Sự cố', 'link' => '/client/bao-cao-su-co', 'link_label' => 'Xem báo cáo sự cố'],
            };
        }

        switch ($tb->loai_thong_bao) {
            case 'dat_tour':
                if ($vaiTro === 'client' && $containsAny($noiDungGop, ['chờ đối tác xác nhận', 'chờ thanh toán'])) {
                    return [
                        'icon'       => 'bx bx-time-five',
                        'icon_bg'    => 'bg-amber-50 text-amber-600',
                        'loai_nhan'  => 'Chờ xác nhận',
                        'link'       => '/client/quan-ly-don-dat-tour',
                        'link_label' => 'Kiểm tra trạng thái đơn',
                    ];
                }
                if ($vaiTro === 'client' && $containsAny($noiDungGop, ['thanh toán thành công', 'giao dịch qua ví'])) {
                    return [
                        'icon'       => 'bx bx-credit-card',
                        'icon_bg'    => 'bg-emerald-50 text-emerald-600',
                        'loai_nhan'  => 'Thanh toán',
                        'link'       => '/client/quan-ly-don-dat-tour',
                        'link_label' => 'Xem đơn đặt tour',
                    ];
                }
                return match ($vaiTro) {
                    'admin'   => ['icon' => 'bx bx-receipt', 'icon_bg' => 'bg-emerald-50 text-emerald-600', 'loai_nhan' => 'Đặt tour', 'link' => '/admin/thong-ke', 'link_label' => 'Xem thống kê đơn'],
                    'doi_tac' => ['icon' => 'bx bx-receipt', 'icon_bg' => 'bg-emerald-50 text-emerald-600', 'loai_nhan' => 'Đặt tour', 'link' => '/doitac/xu-ly-dat-tour', 'link_label' => 'Xử lý đơn đặt tour'],
                    default   => ['icon' => 'bx bx-receipt', 'icon_bg' => 'bg-emerald-50 text-emerald-600', 'loai_nhan' => 'Đơn đặt tour', 'link' => '/client/quan-ly-don-dat-tour', 'link_label' => 'Xem đơn đặt tour'],
                };

            case 'kiem_duyet':
                if ($containsAny($noiDungGop, ['địa điểm', 'đề xuất địa điểm'])) {
                    return match ($vaiTro) {
                        'admin'   => ['icon' => 'bx bx-map-pin', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Kiểm duyệt địa điểm', 'link' => '/admin/de-xuat-dia-diem', 'link_label' => 'Duyệt đề xuất địa điểm'],
                        'doi_tac' => ['icon' => 'bx bx-map-pin', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Kiểm duyệt địa điểm', 'link' => '/doitac/de-xuat-dia-diem', 'link_label' => 'Xem đề xuất địa điểm'],
                        default   => ['icon' => 'bx bx-map-pin', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Địa điểm', 'link' => '/client/kham-pha-dia-diem', 'link_label' => 'Khám phá địa điểm'],
                    };
                }
                if ($containsAny($noiDungGop, ['hồ sơ doanh nghiệp', 'hồ sơ đối tác', 'hồ sơ pháp lý'])) {
                    return match ($vaiTro) {
                        'admin'   => ['icon' => 'bx bx-buildings', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Kiểm duyệt đối tác', 'link' => '/admin/doi-tac', 'link_label' => 'Quản lý đối tác'],
                        'doi_tac' => ['icon' => 'bx bx-buildings', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Hồ sơ doanh nghiệp', 'link' => '/doitac/ho-so-doanh-nghiep', 'link_label' => 'Xem hồ sơ doanh nghiệp'],
                        default   => ['icon' => 'bx bx-shield-check', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Kiểm duyệt', 'link' => '/client/home', 'link_label' => 'Về trang chủ'],
                    };
                }
                if (preg_match('/\btour\b/u', $noiDungGop) === 1) {
                    return match ($vaiTro) {
                        'admin'   => ['icon' => 'bx bx-shield-check', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Kiểm duyệt tour', 'link' => '/admin/tour', 'link_label' => 'Kiểm duyệt tour'],
                        'doi_tac' => ['icon' => 'bx bx-shield-check', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Kiểm duyệt tour', 'link' => '/doitac/tour-du-lich', 'link_label' => 'Quản lý tour du lịch'],
                        default   => ['icon' => 'bx bx-compass', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Tour du lịch', 'link' => '/client/danh-muc-tour', 'link_label' => 'Xem danh mục tour'],
                    };
                }
                return match ($vaiTro) {
                    'admin'   => ['icon' => 'bx bx-buildings', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Kiểm duyệt đối tác', 'link' => '/admin/doi-tac', 'link_label' => 'Quản lý đối tác'],
                    'doi_tac' => ['icon' => 'bx bx-buildings', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Hồ sơ doanh nghiệp', 'link' => '/doitac/ho-so-doanh-nghiep', 'link_label' => 'Xem hồ sơ doanh nghiệp'],
                    default   => ['icon' => 'bx bx-shield-check', 'icon_bg' => 'bg-blue-50 text-blue-600', 'loai_nhan' => 'Kiểm duyệt', 'link' => '/client/home', 'link_label' => 'Về trang chủ'],
                };

            case 'nhac_nho':
                return match ($vaiTro) {
                    'admin'   => ['icon' => 'bx bx-time', 'icon_bg' => 'bg-amber-50 text-amber-600', 'loai_nhan' => 'Nhắc nhở', 'link' => '/admin/thong-ke', 'link_label' => 'Xem tổng quan'],
                    'doi_tac' => ['icon' => 'bx bx-time', 'icon_bg' => 'bg-amber-50 text-amber-600', 'loai_nhan' => 'Nhắc nhở', 'link' => '/doitac/lich-khoi-hanh', 'link_label' => 'Xem lịch khởi hành'],
                    default   => ['icon' => 'bx bx-time', 'icon_bg' => 'bg-amber-50 text-amber-600', 'loai_nhan' => 'Nhắc nhở đơn tour', 'link' => '/client/quan-ly-don-dat-tour', 'link_label' => 'Xem đơn đặt tour'],
                };

            case 'canh_bao':
                return match ($vaiTro) {
                    'admin'   => ['icon' => 'bx bx-error-alt', 'icon_bg' => 'bg-red-50 text-red-600', 'loai_nhan' => 'Cảnh báo', 'link' => '/admin/bao-cao-vi-pham', 'link_label' => 'Xem báo cáo vi phạm'],
                    'doi_tac' => ['icon' => 'bx bx-error-alt', 'icon_bg' => 'bg-red-50 text-red-600', 'loai_nhan' => 'Cảnh báo', 'link' => '/doitac/xu-ly-dat-tour', 'link_label' => 'Xem xử lý đơn đặt'],
                    default   => ['icon' => 'bx bx-error-alt', 'icon_bg' => 'bg-red-50 text-red-600', 'loai_nhan' => 'Cảnh báo', 'link' => '/client/bao-cao-su-co', 'link_label' => 'Xem báo cáo sự cố'],
                };

            case 'he_thong':
            default:
                if ($vaiTro === 'client') {
                    if ($containsAny($noiDungGop, ['lịch trình', 'kế hoạch', 'ai cá nhân hóa'])) {
                        return [
                            'icon'       => 'bx bx-map-alt',
                            'icon_bg'    => 'bg-cyan-50 text-cyan-600',
                            'loai_nhan'  => 'Lịch trình AI',
                            'link'       => '/client/lich-trinh-toi-uu',
                            'link_label' => 'Xem lịch trình AI',
                        ];
                    }
                    if ($containsAny($noiDungGop, ['chào mừng', 'địa điểm', 'khám phá'])) {
                        return [
                            'icon'       => 'bx bx-compass',
                            'icon_bg'    => 'bg-cyan-50 text-cyan-600',
                            'loai_nhan'  => 'Khám phá',
                            'link'       => '/client/kham-pha-dia-diem',
                            'link_label' => 'Khám phá địa điểm',
                        ];
                    }
                    if ($containsAny($noiDungGop, ['tour'])) {
                        return [
                            'icon'       => 'bx bx-trip',
                            'icon_bg'    => 'bg-cyan-50 text-cyan-600',
                            'loai_nhan'  => 'Tour gợi ý',
                            'link'       => '/client/danh-muc-tour',
                            'link_label' => 'Xem danh mục tour',
                        ];
                    }
                }

                return match ($vaiTro) {
                    'admin'   => ['icon' => 'bx bx-bot', 'icon_bg' => 'bg-cyan-50 text-cyan-600', 'loai_nhan' => 'Hệ thống', 'link' => '/admin/thong-ke', 'link_label' => 'Xem bảng điều khiển'],
                    'doi_tac' => ['icon' => 'bx bx-bot', 'icon_bg' => 'bg-cyan-50 text-cyan-600', 'loai_nhan' => 'Hệ thống', 'link' => '/doitac/thong-ke', 'link_label' => 'Xem bảng điều khiển'],
                    default   => ['icon' => 'bx bx-bot', 'icon_bg' => 'bg-cyan-50 text-cyan-600', 'loai_nhan' => 'Hệ thống', 'link' => '/client/home', 'link_label' => 'Về trang chủ'],
                };
        }
    }

    /**
     * Đánh dấu 1 thông báo là đã đọc (trang_thai = 1)
     */
    public function danhDauDaDoc(Request $request)
    {
        $maThongBao = $request->ma_thong_bao ?? $request->id;
        if (!$maThongBao) {
            return response()->json([
                'status'  => 0,
                'message' => 'Thiếu mã thông báo cần cập nhật.',
            ], 200);
        }

        $thongBao = ThongBao::find($maThongBao);
        if ($thongBao) {
            $thongBao->trang_thai = 1;
            $thongBao->save();
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đã đánh dấu thông báo là đã đọc.',
        ]);
    }

    /**
     * Đánh dấu toàn bộ thông báo là đã đọc (trang_thai = 1)
     */
    public function danhDauTatCaDaDoc(Request $request)
    {
        $user = $this->resolveCurrentUser($request);
        if ($user) {
            $isAdmin = Admin::where('ma_nguoi_dung', $user->ma_nguoi_dung)
                ->orWhere('email', $user->email)
                ->exists() || str_contains(strtolower($user->email), 'admin');

            $query = ThongBao::where('trang_thai', 0);
            if ($isAdmin) {
                $query->whereIn('ma_nguoi_nhan', [(string) $user->ma_nguoi_dung, (string) $user->id]);
            } else {
                $query->where('ma_nguoi_nhan', $user->ma_nguoi_dung);
            }
            $query->update(['trang_thai' => 1]);
        } else {
            ThongBao::where('trang_thai', 0)->update(['trang_thai' => 1]);
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đã đánh dấu toàn bộ thông báo là đã đọc.',
        ]);
    }

    /**
     * Xóa thông báo
     */
    public function destroy(Request $request)
    {
        $maThongBao = $request->ma_thong_bao ?? $request->id;
        if (!$maThongBao) {
            return response()->json([
                'status'  => 0,
                'message' => 'Thiếu mã thông báo cần xóa.',
            ], 200);
        }

        $thongBao = ThongBao::find($maThongBao);
        if ($thongBao) {
            $thongBao->delete();
            return response()->json([
                'status'  => 1,
                'message' => 'Đã xóa thông báo thành công.',
            ]);
        }

        return response()->json([
            'status'  => 0,
            'message' => 'Không tìm thấy thông báo cần xóa.',
        ], 200);
    }
}
