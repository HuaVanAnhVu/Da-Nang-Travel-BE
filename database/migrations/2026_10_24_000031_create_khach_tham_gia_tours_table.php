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
        Schema::create('khach_tham_gia_tours', function (Blueprint $table) {
            $table->string('ma_khach', 50)->primary();
            $table->string('ma_dat_tour', 50)->index();
            $table->string('ho_ten', 255);
            $table->string('so_dien_thoai', 20)->nullable();
            $table->string('loai_khach', 20)->default('nguoi_lon')->comment('nguoi_lon, tre_em, em_be');
            $table->text('ghi_chu')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khach_tham_gia_tours');
    }
};
