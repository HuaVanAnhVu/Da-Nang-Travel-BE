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
        Schema::create('admins', function (Blueprint $table) {
            $table->string('ma_admin', 50)->primary();
            $table->string('ma_nguoi_dung', 50)->nullable()->comment('Liên kết tài khoản người dùng nếu có');
            $table->string('ho_ten', 255);
            $table->string('email', 255)->unique();
            $table->string('mat_khau', 255);
            $table->string('so_dien_thoai', 20)->nullable();
            $table->string('ma_chuc_vu', 50)->nullable()->comment('Mã chức vụ phân quyền RBAC');
            $table->integer('tinh_trang')->default(1)->comment('1: Hoạt động, 0: Tạm khóa');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
