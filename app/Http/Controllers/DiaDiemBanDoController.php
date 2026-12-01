<?php

namespace App\Http\Controllers;

use App\Models\DiaDiem;
use App\Models\DanhMucDiaDiem;
use App\Models\QuanHuyen;
use Illuminate\Http\JsonResponse;

class DiaDiemBanDoController extends Controller
{
    /**
     * Lấy danh sách địa điểm đã duyệt kèm danh mục và khu vực hành chính
     * để hiển thị trên bản đồ du lịch.
     */
    public function getData(): JsonResponse
    {
        $diaDiems = DiaDiem::leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->leftJoin('quan_huyens', 'dia_diems.ma_huyen_cu', '=', 'quan_huyens.ma_huyen')
            ->leftJoin('xa_phuongs', 'dia_diems.ma_xa', '=', 'xa_phuongs.ma_xa')
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ma_danh_muc',
                'dia_diems.ma_xa',
                'dia_diems.ma_huyen_cu',
                'dia_diems.ten_dia_diem',
                'dia_diems.hinh_anh',
                'dia_diems.mo_ta',
                'dia_diems.dia_chi',
                'dia_diems.vi_do',
                'dia_diems.kinh_do',
                'dia_diems.osm_id',
                'dia_diems.gio_mo_cua',
                'dia_diems.gio_dong_cua',
                'dia_diems.gia_tham_khao',
                'dia_diems.link_dat_phong',
                'dia_diems.thoi_luong_tham_quan',
                'xa_phuongs.ten_xa',
                'quan_huyens.ten_huyen',
                'danh_muc_dia_diems.ten_danh_muc',
                'danh_muc_dia_diems.bieu_tuong'
            )
            ->where('dia_diems.trang_thai_duyet', 'da_duyet')
            ->whereNotNull('dia_diems.vi_do')
            ->whereNotNull('dia_diems.kinh_do')
            ->whereBetween('dia_diems.vi_do', [-90, 90])
            ->whereBetween('dia_diems.kinh_do', [-180, 180])
            ->orderBy('dia_diems.ten_dia_diem')
            ->get()
            ->map(function ($diaDiem) {
                return [
                    'ma_dia_diem' => $diaDiem->ma_dia_diem,
                    'ma_danh_muc' => $diaDiem->ma_danh_muc,
                    'ma_xa' => $diaDiem->ma_xa,
                    'ten_xa' => $diaDiem->ten_xa,
                    'ma_huyen' => $diaDiem->ma_huyen_cu,
                    'ten_huyen' => $diaDiem->ten_huyen,
                    'ten_danh_muc' => $diaDiem->ten_danh_muc ?? 'Chưa phân loại',
                    'bieu_tuong' => $diaDiem->bieu_tuong,
                    'ten_dia_diem' => $diaDiem->ten_dia_diem,
                    'hinh_anh' => $diaDiem->hinh_anh,
                    'mo_ta' => $diaDiem->mo_ta,
                    'dia_chi' => $diaDiem->dia_chi,
                    'vi_do' => (float) $diaDiem->vi_do,
                    'kinh_do' => (float) $diaDiem->kinh_do,
                    'osm_id' => $diaDiem->osm_id,
                    'gio_mo_cua' => $diaDiem->gio_mo_cua,
                    'gio_dong_cua' => $diaDiem->gio_dong_cua,
                    'gia_tham_khao' => (float) $diaDiem->gia_tham_khao,
                    'link_dat_phong' => $diaDiem->link_dat_phong,
                    'thoi_luong_tham_quan' => (int) $diaDiem->thoi_luong_tham_quan,
                ];
            });

        $danhMucs = DanhMucDiaDiem::query()
            ->select('ma_danh_muc', 'ten_danh_muc', 'bieu_tuong')
            ->orderBy('ma_danh_muc')
            ->get();

        $quanHuyens = QuanHuyen::query()
            ->whereHas('diaDiems', function ($q) {
                $q->where('trang_thai_duyet', 'da_duyet');
            })
            ->orWhereNull('ngay_ngung_hoat_dong')
            ->select('ma_huyen', 'ten_huyen')
            ->orderBy('ma_huyen')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách địa điểm bản đồ thành công.',
            'tong_so' => $diaDiems->count(),
            'danh_muc' => $danhMucs,
            'quan_huyen' => $quanHuyens,
            'data' => $diaDiems,
        ]);
    }
}
