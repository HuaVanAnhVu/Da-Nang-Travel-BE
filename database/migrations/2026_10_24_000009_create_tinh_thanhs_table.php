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
        Schema::create('tinh_thanhs', function (Blueprint $table) {
            $table->string('ma_tinh', 10)->primary()->comment('Mã tỉnh/thành phố');
            $table->string('ten_tinh', 150);
            $table->string('loai_don_vi', 30)->comment('tinh, thanh_pho');
            $table->tinyInteger('trang_thai')->default(1)->comment('1: Hoạt động, 0: Tạm tắt');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tinh_thanhs');
    }
};
