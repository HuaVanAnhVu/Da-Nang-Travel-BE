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
        // 1. Tạo bảng nhân viên đối tác (Hướng dẫn viên Tour của Đối Tác)
        if (!Schema::hasTable('nhan_vien_doi_tacs')) {
            Schema::create('nhan_vien_doi_tacs', function (Blueprint $table) {
                $table->string('ma_nhan_vien', 50)->primary();
                $table->string('ma_doi_tac', 50)->comment('Mã đối tác sở hữu/quản lý nhân viên');
                $table->string('ma_nguoi_dung', 50)->nullable()->comment('Tài khoản người dùng đăng nhập hệ thống (nếu có)');
                $table->string('ho_ten', 255)->comment('Họ và tên hướng dẫn viên');
                $table->string('so_dien_thoai', 20);
                $table->string('email', 255)->nullable();
                $table->date('ngay_sinh')->nullable();
                $table->string('gioi_tinh', 10)->default('nam')->comment('nam, nu, khac');
                $table->string('so_the_huong_dan_vien', 50)->unique()->comment('Số thẻ hành nghề HDV du lịch do Sở Du Lịch cấp');
                $table->string('loai_the', 50)->default('noi_dia')->comment('noi_dia: Thẻ nội địa, quoc_te: Thẻ quốc tế, tai_diem: Thẻ tại điểm');
                $table->string('ngon_ngu', 255)->default('Tiếng Việt')->comment('Ngôn ngữ hướng dẫn chuyên môn');
                $table->integer('kinh_nghiem_nam')->default(2)->comment('Số năm kinh nghiệm dẫn đoàn');
                $table->string('chuyen_tuyen', 255)->nullable()->comment('Các tuyến điểm tour sở trường');
                $table->string('anh_the', 255)->nullable()->comment('Ảnh đại diện / Ảnh thẻ HDV');
                $table->tinyInteger('trang_thai')->default(1)->comment('1: Sẵn sàng nhận tour/Hoạt động, 0: Tạm nghỉ/Bận');
                $table->text('ghi_chu')->nullable();
                $table->timestamps();
                $table->softDeletes();

                // Ràng buộc khóa ngoại
                $table->foreign('ma_doi_tac')->references('ma_doi_tac')->on('ho_so_doi_tacs')->onDelete('cascade');
                $table->foreign('ma_nguoi_dung')->references('ma_nguoi_dung')->on('nguoi_dungs')->onDelete('set null');
            });
        }

        // 2. Bổ sung ràng buộc khóa ngoại hướng dẫn viên vào bảng lịch khởi hành
        if (Schema::hasTable('lich_khoi_hanhs')) {
            Schema::table('lich_khoi_hanhs', function (Blueprint $table) {
                if (!Schema::hasColumn('lich_khoi_hanhs', 'ma_huong_dan_vien')) {
                    $table->string('ma_huong_dan_vien', 50)->nullable()->after('ma_tour')->comment('Liên kết với nhan_vien_doi_tacs.ma_nhan_vien');
                    $table->foreign('ma_huong_dan_vien')->references('ma_nhan_vien')->on('nhan_vien_doi_tacs')->onDelete('set null');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('lich_khoi_hanhs')) {
            Schema::table('lich_khoi_hanhs', function (Blueprint $table) {
                if (Schema::hasColumn('lich_khoi_hanhs', 'ma_huong_dan_vien')) {
                    $table->dropForeign(['ma_huong_dan_vien']);
                    $table->dropColumn('ma_huong_dan_vien');
                }
            });
        }

        Schema::dropIfExists('nhan_vien_doi_tacs');
    }
};
