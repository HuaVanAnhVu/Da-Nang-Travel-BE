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
        Schema::create('dia_diems', function (Blueprint $table) {
            $table->string('ma_dia_diem', 50)->primary();
            $table->string('ma_danh_muc', 50);
            $table->string('ma_xa', 10);
            $table->string('ma_huyen_cu', 10)->nullable()->comment('Tuy chon; chi dung cho tra cuu dia danh quan/huyen truoc 01-07-2025');
            $table->string('nguoi_tao_id', 50)->comment('Admin hoặc Đối tác đề xuất');
            $table->string('ten_dia_diem', 255);
            $table->text('hinh_anh')->nullable()->comment('Hình ảnh đại diện của địa điểm');
            $table->text('mo_ta')->nullable();
            $table->string('dia_chi', 255);
            $table->decimal('vi_do', 10, 8);
            $table->decimal('kinh_do', 11, 8);
            $table->string('osm_id', 100)->nullable()->comment('ID OpenStreetMap nếu đồng bộ');
            $table->time('gio_mo_cua')->nullable()->comment('Giờ mở cửa để thuật toán kiểm tra ràng buộc');
            $table->time('gio_dong_cua')->nullable()->comment('Giờ đóng cửa');
            $table->decimal('gia_tham_khao', 12, 2)->default(0);
            $table->text('link_dat_phong')->nullable()->comment('Đường dẫn đặt phòng hoặc website của khách sạn/resort');
            $table->integer('thoi_luong_tham_quan')->default(60)->comment('Thời lượng tính theo phút');
            $table->string('trang_thai_duyet', 20)->default('cho_duyet')->comment('cho_duyet, da_duyet, tu_choi');
            $table->string('nguoi_duyet_id', 50)->nullable();
            $table->text('ly_do_tu_choi')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dia_diems');
    }
};
