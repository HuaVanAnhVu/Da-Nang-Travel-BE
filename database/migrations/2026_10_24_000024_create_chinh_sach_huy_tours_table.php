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
        Schema::create('chinh_sach_huy_tours', function (Blueprint $table) {
            $table->string('ma_chinh_sach', 50)->primary();
            $table->string('ma_tour', 50);
            $table->integer('phien_ban')->default(1);
            $table->integer('so_gio_truoc_khoi_hanh');
            $table->decimal('ti_le_hoan_tien', 5, 2);
            $table->timestamps();

            $table->unique(['ma_tour', 'phien_ban', 'so_gio_truoc_khoi_hanh'], 'uq_csht_tour_pb_gio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chinh_sach_huy_tours');
    }
};
