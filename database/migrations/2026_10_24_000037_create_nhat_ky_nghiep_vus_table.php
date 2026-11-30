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
        Schema::create('nhat_ky_nghiep_vus', function (Blueprint $table) {
            $table->string('ma_nhat_ky', 50)->primary();
            $table->string('ma_nguoi_thuc_hien', 50)->nullable()->comment('Co the NULL khi he thong tu dong chuyen trang thai');
            $table->string('ma_doi_tac', 50)->nullable();
            $table->string('ma_dia_diem', 50)->nullable();
            $table->string('ma_tour', 50)->nullable();
            $table->string('ma_danh_gia', 50)->nullable();
            $table->string('ma_dat_tour', 50)->nullable();
            $table->string('trang_thai_cu', 30)->nullable();
            $table->string('trang_thai_moi', 30)->nullable();
            $table->string('hanh_dong', 30)->comment('phe_duyet, tu_choi, an, bo_an, tao_don, doi_trang_thai');
            $table->text('ly_do')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nhat_ky_nghiep_vus');
    }
};
