<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Tắt Foreign Key Checks để truncate an toàn
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('nhat_ky_nghiep_vus')->truncate();
        DB::table('admins')->truncate();
        DB::table('thong_baos')->truncate();
        DB::table('cau_hinh_he_thongs')->truncate();
        DB::table('bot_knowledges')->truncate();
        DB::table('bao_cao_vi_phams')->truncate();
        DB::table('danh_gias')->truncate();
        DB::table('khach_tham_gia_tours')->truncate();
        DB::table('lich_su_giao_dichs')->truncate();
        DB::table('chi_tiet_hoa_dons')->truncate();
        DB::table('hoa_dons')->truncate();
        DB::table('dat_tours')->truncate();
        DB::table('voucher_tours')->truncate();
        DB::table('vouchers')->truncate();
        DB::table('chinh_sach_huy_tours')->truncate();
        DB::table('phuong_tien_tours')->truncate();
        DB::table('lich_khoi_hanhs')->truncate();
        DB::table('nhan_vien_doi_tacs')->truncate();
        DB::table('tuyen_diem_tours')->truncate();
        DB::table('tour_du_lichs')->truncate();
        DB::table('chi_tiet_lich_trinhs')->truncate();
        DB::table('lich_trinhs')->truncate();
        DB::table('ma_tran_khoang_cachs')->truncate();
        DB::table('dia_diem_yeu_thichs')->truncate();
        DB::table('so_thich_du_khachs')->truncate();
        DB::table('dia_diem_thes')->truncate();
        DB::table('dia_diems')->truncate();
        DB::table('the_so_thichs')->truncate();
        DB::table('danh_muc_dia_diems')->truncate();
        DB::table('xa_phuongs')->truncate();
        DB::table('quan_huyens')->truncate();
        DB::table('tinh_thanhs')->truncate();
        DB::table('phien_dang_nhaps')->truncate();
        DB::table('ho_so_doi_tacs')->truncate();
        DB::table('phan_quyens')->truncate();
        DB::table('chuc_vu_chuc_nangs')->truncate();
        DB::table('chuc_nangs')->truncate();
        DB::table('nhom_chuc_nangs')->truncate();
        DB::table('chuc_vus')->truncate();
        DB::table('nguoi_dungs')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Chạy lần lượt các Seeder theo thứ tự phụ thuộc dữ liệu
        $this->call([
            NguoiDungSeeder::class,
            ChucVuSeeder::class,
            NhomChucNangSeeder::class,
            ChucNangSeeder::class,
            ChucVuChucNangSeeder::class,
            PhanQuyenSeeder::class,
            HoSoDoiTacSeeder::class,
            NhanVienDoiTacSeeder::class,
            PhienDangNhapSeeder::class,
            TinhThanhSeeder::class,
            QuanHuyenSeeder::class,
            XaPhuongSeeder::class,
            DanhMucDiaDiemSeeder::class,
            TheSoThichSeeder::class,
            DiaDiemSeeder::class,
            DiaDiemTheSeeder::class,
            SoThichDuKhachSeeder::class,
            DiaDiemYeuThichSeeder::class,
            MaTranKhoangCachSeeder::class,
            LichTrinhSeeder::class,
            ChiTietLichTrinhSeeder::class,
            TourDuLichSeeder::class,
            TuyenDiemTourSeeder::class,
            LichKhoiHanhSeeder::class,
            PhuongTienTourSeeder::class,
            ChinhSachHuyTourSeeder::class,
            VoucherSeeder::class,
            VoucherTourSeeder::class,
            DatTourSeeder::class,
            HoaDonSeeder::class,
            ChiTietHoaDonSeeder::class,
            LichSuGiaoDichSeeder::class,
            KhachThamGiaTourSeeder::class,
            DanhGiaSeeder::class,
            BaoCaoViPhamSeeder::class,
            CauHinhHeThongSeeder::class,
            ThongBaoSeeder::class,
            NhatKyNghiepVuSeeder::class,
            AdminSeeder::class,
            BotKnowledgeSeeder::class,
        ]);
    }
}
