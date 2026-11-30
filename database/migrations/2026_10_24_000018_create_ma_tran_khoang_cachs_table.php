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
        Schema::create('ma_tran_khoang_cachs', function (Blueprint $table) {
            $table->string('ma_khoang_cach', 50)->primary();
            $table->string('dia_diem_xuat_phat_id', 50);
            $table->string('dia_diem_dich_den_id', 50);
            $table->integer('khoang_cach_met')->comment('Khoảng cách đường đi thực tế (mét)');
            $table->integer('thoi_gian_giay')->comment('Thời gian di chuyển ước tính (giây)');
            $table->string('loai_phuong_tien', 20)->default('xe_may')->comment('di_bo, xe_may, o_to');
            $table->string('nguon_du_lieu', 50)->nullable()->comment('OSRM, Valhalla hoặc dịch vụ khác');
            $table->timestamps();

            $table->unique(['dia_diem_xuat_phat_id', 'dia_diem_dich_den_id', 'loai_phuong_tien'], 'uq_mtkc_xuat_dich_pt');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ma_tran_khoang_cachs');
    }
};
