<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ho_so_doi_tacs', function (Blueprint $table) {
            if (!Schema::hasColumn('ho_so_doi_tacs', 'vi_do')) {
                $table->decimal('vi_do', 10, 7)->nullable()->after('dia_chi');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'kinh_do')) {
                $table->decimal('kinh_do', 10, 7)->nullable()->after('vi_do');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'website')) {
                $table->string('website', 255)->nullable()->after('email_lien_he');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'so_giay_phep')) {
                $table->string('so_giay_phep', 100)->nullable()->after('giay_phep_kinh_doanh_url');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'pham_vi_hoat_dong')) {
                $table->string('pham_vi_hoat_dong', 255)->nullable()->after('so_giay_phep');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'chuc_vu')) {
                $table->string('chuc_vu', 100)->nullable()->after('ma_nguoi_dai_dien');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'dien_thoai_ban')) {
                $table->string('dien_thoai_ban', 50)->nullable()->after('so_dien_thoai');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'hotline_dieu_hanh')) {
                $table->string('hotline_dieu_hanh', 50)->nullable()->after('dien_thoai_ban');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'ngan_hang_ten')) {
                $table->string('ngan_hang_ten', 100)->nullable()->after('hotline_dieu_hanh');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'ngan_hang_so_tk')) {
                $table->string('ngan_hang_so_tk', 50)->nullable()->after('ngan_hang_ten');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'ngan_hang_chu_tk')) {
                $table->string('ngan_hang_chu_tk', 255)->nullable()->after('ngan_hang_so_tk');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'ngan_hang_chi_nhanh')) {
                $table->string('ngan_hang_chi_nhanh', 255)->nullable()->after('ngan_hang_chu_tk');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'gio_mo_cua')) {
                $table->string('gio_mo_cua', 100)->nullable()->after('ngan_hang_chi_nhanh');
            }
            if (!Schema::hasColumn('ho_so_doi_tacs', 'gioi_thieu')) {
                $table->text('gioi_thieu')->nullable()->after('gio_mo_cua');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ho_so_doi_tacs', function (Blueprint $table) {
            $table->dropColumn([
                'vi_do',
                'kinh_do',
                'website',
                'so_giay_phep',
                'pham_vi_hoat_dong',
                'chuc_vu',
                'dien_thoai_ban',
                'hotline_dieu_hanh',
                'ngan_hang_ten',
                'ngan_hang_so_tk',
                'ngan_hang_chu_tk',
                'ngan_hang_chi_nhanh',
                'gio_mo_cua',
                'gioi_thieu',
            ]);
        });
    }
};
