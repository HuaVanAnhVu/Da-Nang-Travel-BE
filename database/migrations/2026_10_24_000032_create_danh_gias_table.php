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
        Schema::create('danh_gias', function (Blueprint $table) {
            $table->string('ma_danh_gia', 50)->primary();
            $table->string('ma_nguoi_dung', 50);
            $table->string('ma_dia_diem', 50)->nullable()->comment('Chỉ điền khi đánh giá địa điểm');
            $table->string('ma_tour', 50)->nullable()->comment('Chỉ điền khi đánh giá tour');
            $table->integer('so_sao')->comment('CHECK so_sao BETWEEN 1 AND 5');
            $table->text('noi_dung')->nullable();
            $table->string('trang_thai', 20)->default('hien_thi')->comment('hien_thi, bi_an');
            $table->string('nguoi_kiem_duyet_id', 50)->nullable();
            $table->timestamp('ngay_kiem_duyet')->nullable();
            $table->text('ly_do_an')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('danh_gias');
    }
};
