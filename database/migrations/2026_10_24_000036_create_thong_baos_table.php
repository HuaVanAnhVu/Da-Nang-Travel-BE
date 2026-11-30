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
        Schema::create('thong_baos', function (Blueprint $table) {
            $table->string('ma_thong_bao', 50)->primary();
            $table->string('ma_nguoi_nhan', 50);
            $table->string('tieu_de', 255);
            $table->text('noi_dung');
            $table->string('loai_thong_bao', 50)->nullable()->comment('he_thong, dat_tour, kiem_duyet, nhac_nho');
            $table->tinyInteger('trang_thai')->default(0)->comment('0: Chưa đọc, 1: Đã đọc');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('thong_baos');
    }
};
