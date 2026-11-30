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
        Schema::create('phan_quyens', function (Blueprint $table) {
            $table->string('ma_phan_quyen', 50)->primary();
            $table->string('ma_nguoi_dung', 50);
            $table->string('ma_chuc_vu', 50);
            $table->string('ma_chuc_nang', 50);
            $table->timestamps();

            $table->unique(['ma_nguoi_dung', 'ma_chuc_vu', 'ma_chuc_nang'], 'uq_pq_nd_cv_cn');
            $table->index(['ma_chuc_vu', 'ma_chuc_nang'], 'idx_pq_cv_cn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phan_quyens');
    }
};
