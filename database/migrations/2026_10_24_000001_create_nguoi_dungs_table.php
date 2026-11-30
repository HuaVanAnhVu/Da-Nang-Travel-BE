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
        Schema::create('nguoi_dungs', function (Blueprint $table) {
            $table->string('ma_nguoi_dung', 50)->primary();
            $table->string('ho_va_ten', 255);
            $table->string('email', 255)->unique();
            $table->string('mat_khau', 255);
            $table->string('so_dien_thoai', 20)->nullable();
            $table->date('ngay_sinh')->nullable()->comment('Ngày tháng năm sinh');
            $table->string('dia_chi', 255)->nullable();
            $table->string('anh_dai_dien', 255)->nullable();
            $table->tinyInteger('trang_thai')->default(1)->comment('1: Hoạt động, 0: Tạm khóa / Ngưng');
            $table->tinyInteger('is_kich_hoat')->default(1)->comment('1: Đã kích hoạt, 0: Chưa kích hoạt');
            $table->string('ma_xac_thuc', 255)->nullable()->comment('Mã xác thực tài khoản qua email');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nguoi_dungs');
    }
};
