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
        Schema::create('tour_du_lichs', function (Blueprint $table) {
            $table->string('ma_tour', 50)->primary();
            $table->string('ma_doi_tac', 50);
            $table->string('ten_tour', 255);
            $table->text('hinh_anh')->nullable()->comment('Hình ảnh đại diện của tour');
            $table->text('mo_ta')->nullable();
            $table->integer('so_ngay')->default(1);
            $table->decimal('gia_nguoi_lon', 12, 2)->comment('Giá người lớn');
            $table->decimal('gia_tre_em', 12, 2)->default(0);
            $table->decimal('gia_em_be', 12, 2)->default(0);
            $table->string('diem_tap_trung', 255)->comment('Tên điểm hẹn tập trung');
            $table->string('vi_tri_cu_the', 255)->nullable()->comment('Vị trí cụ thể: số nhà mấy đường nào, tăng lên theo cấp hành chính');
            $table->text('noi_dung_bao_gom')->nullable();
            $table->text('noi_dung_khong_bao_gom')->nullable();
            $table->string('trang_thai_duyet', 20)->default('cho_duyet')->comment('cho_duyet, da_duyet, tu_choi, tam_an');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái tour: 1: Hoạt động/Đang mở bán, 0: Tạm tắt');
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
        Schema::dropIfExists('tour_du_lichs');
    }
};
