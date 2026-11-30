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
        Schema::create('danh_muc_dia_diems', function (Blueprint $table) {
            $table->string('ma_danh_muc', 50)->primary();
            $table->string('ten_danh_muc', 100);
            $table->string('bieu_tuong', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('danh_muc_dia_diems');
    }
};
