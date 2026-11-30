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
        Schema::create('dia_diem_yeu_thichs', function (Blueprint $table) {
            $table->string('ma_nguoi_dung', 50);
            $table->string('ma_dia_diem', 50);
            $table->timestamps();

            $table->primary(['ma_nguoi_dung', 'ma_dia_diem']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dia_diem_yeu_thichs');
    }
};
