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
        Schema::create('so_thich_du_khachs', function (Blueprint $table) {
            $table->string('ma_nguoi_dung', 50);
            $table->string('ma_the', 50);
            $table->integer('muc_do_uu_tien')->default(3)->comment('Mức ưu tiên từ 1 đến 5');
            $table->timestamps();

            $table->primary(['ma_nguoi_dung', 'ma_the']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('so_thich_du_khachs');
    }
};
