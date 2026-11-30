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
        Schema::create('lich_su_giao_dichs', function (Blueprint $table) {
            $table->string('ma_giao_dich', 50)->primary();
            $table->string('ma_hoa_don', 50)->index();
            $table->string('loai_giao_dich', 50)->comment('thanh_toan, hoan_tien');
            $table->string('phuong_thuc', 50)->comment('banking, tien_mat');
            $table->decimal('so_tien', 12, 2);
            $table->string('nguoi_xac_nhan', 50)->nullable()->comment('Người xác nhận giao dịch');
            $table->tinyInteger('trang_thai')->default(1)->comment('1: Thành công, 0: Thất bại / Đang xử lý');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lich_su_giao_dichs');
    }
};
