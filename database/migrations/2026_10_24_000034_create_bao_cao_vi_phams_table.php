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
        Schema::create('bao_cao_vi_phams', function (Blueprint $table) {
            $table->string('ma_bao_cao', 50)->primary();
            $table->string('nguoi_bao_cao_id', 50);
            $table->string('ma_dia_diem', 50)->nullable();
            $table->string('ma_tour', 50)->nullable();
            $table->string('ma_danh_gia', 50)->nullable();
            $table->string('loai_ly_do', 50)->comment('sai_thong_tin, spam, lua_dao, khong_phu_hop');
            $table->text('mo_ta')->nullable();
            $table->string('trang_thai_xu_ly', 20)->default('cho_xu_ly')->comment('cho_xu_ly, da_xu_ly, bac_bo');
            $table->string('nguoi_xu_ly_id', 50)->nullable();
            $table->text('ket_qua_xu_ly')->nullable();
            $table->timestamp('ngay_xu_ly')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bao_cao_vi_phams');
    }
};
