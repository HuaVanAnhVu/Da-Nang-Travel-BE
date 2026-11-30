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
        Schema::create('ho_so_doi_tacs', function (Blueprint $table) {
            $table->string('ma_doi_tac', 50)->primary();
            $table->string('ma_nguoi_dai_dien', 50)->nullable()->comment('Mã người đại diện pháp luật');
            $table->string('ten_cong_ty', 255);
            $table->string('ma_so_thue', 50)->unique();
            $table->string('giay_phep_kinh_doanh_url', 255)->nullable();
            $table->string('dia_chi', 255);
            $table->string('email_lien_he', 255)->nullable();
            $table->string('so_dien_thoai', 20)->nullable();
            $table->string('trang_thai_duyet', 20)->default('cho_duyet')->comment('cho_duyet, da_duyet, tu_choi');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái hoạt động: 1: Hoạt động, 0: Tạm tắt');
            $table->timestamp('ngay_duyet')->nullable();
            $table->text('ly_do_tu_choi')->nullable();
            $table->string('nguoi_duyet_id', 50)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ho_so_doi_tacs');
    }
};
