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
        Schema::create('lich_trinhs', function (Blueprint $table) {
            $table->string('ma_lich_trinh', 50)->primary();
            $table->string('ma_nguoi_dung', 50);
            $table->string('ten_lich_trinh', 255);
            $table->date('ngay_bat_dau');
            $table->date('ngay_ket_thuc');
            $table->decimal('tong_ngan_sach', 12, 2);
            $table->integer('so_nguoi')->default(1);
            $table->string('phuong_tien', 20)->default('xe_may')->comment('di_bo, xe_may, o_to');
            $table->string('nhip_do', 20)->default('vua_phai')->comment('thu_tha, vua_phai, day_dac');
            $table->decimal('tong_chi_phi_du_kien', 12, 2)->default(0)->comment('Gia tri tong hop cache tu chi tiet lich trinh; cap nhat dong bo');
            $table->decimal('ti_le_phu_hop', 5, 2)->nullable()->comment('Mức độ phù hợp với sở thích tính theo %');
            $table->string('trang_thai', 20)->default('da_luu')->comment('nhap, da_luu, hoan_thanh');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lich_trinhs');
    }
};
