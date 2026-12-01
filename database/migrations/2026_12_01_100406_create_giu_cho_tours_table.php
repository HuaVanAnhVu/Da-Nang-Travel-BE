<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('giu_cho_tours', function (Blueprint $table) {
            $table->id();
            $table->string('ma_lich_khoi_hanh', 50)->index();
            $table->string('ma_nguoi_dung', 50)->index();
            $table->integer('so_cho_giu')->default(1);
            $table->timestamp('het_han_luc')->index();
            $table->string('trang_thai', 30)->default('dang_giu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('giu_cho_tours');
    }
};
