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
        // 1. Tạo bảng phương tiện tour (mã phương tiện chính là Biển Số Xe)
        if (!Schema::hasTable('phuong_tien_tours')) {
            Schema::create('phuong_tien_tours', function (Blueprint $table) {
                $table->string('ma_phuong_tien', 50)->primary()->comment('Biển kiểm soát xe (BKS), ví dụ: 43B-082.31');
                $table->string('ten_phuong_tien', 150)->comment('Ví dụ: Ford Transit 16 chỗ, Thaco Town 29 chỗ');
                $table->string('loai_xe', 50)->default('16 chỗ');
                $table->integer('so_cho_ngoi')->default(16);
                $table->string('tai_xe_ten', 100)->nullable();
                $table->string('tai_xe_sdt', 20)->nullable();
                $table->string('ma_doi_tac', 50)->nullable()->index();
                $table->string('trang_thai', 30)->default('hoat_dong')->comment('hoat_dong, bao_tri, ngung_hoat_dong');
                $table->text('ghi_chu')->nullable();
                $table->timestamps();
            });
        }

        // 2. Bổ sung liên kết phương tiện và thông tin hướng dẫn viên vào bảng lịch khởi hành
        if (Schema::hasTable('lich_khoi_hanhs')) {
            Schema::table('lich_khoi_hanhs', function (Blueprint $table) {
                if (!Schema::hasColumn('lich_khoi_hanhs', 'ma_phuong_tien')) {
                    $table->string('ma_phuong_tien', 50)->nullable()->after('ma_tour')->comment('Liên kết với phuong_tien_tours.ma_phuong_tien (BKS)');
                }
                if (!Schema::hasColumn('lich_khoi_hanhs', 'ten_huong_dan_vien')) {
                    $table->string('ten_huong_dan_vien', 100)->nullable()->after('trang_thai');
                }
                if (!Schema::hasColumn('lich_khoi_hanhs', 'sdt_huong_dan_vien')) {
                    $table->string('sdt_huong_dan_vien', 20)->nullable()->after('ten_huong_dan_vien');
                }
                if (!Schema::hasColumn('lich_khoi_hanhs', 'kinh_nghiem_hdv')) {
                    $table->string('kinh_nghiem_hdv', 150)->nullable()->after('sdt_huong_dan_vien');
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
                if (Schema::hasColumn('lich_khoi_hanhs', 'ma_phuong_tien')) {
                    $table->dropColumn('ma_phuong_tien');
                }
                if (Schema::hasColumn('lich_khoi_hanhs', 'ten_huong_dan_vien')) {
                    $table->dropColumn('ten_huong_dan_vien');
                }
                if (Schema::hasColumn('lich_khoi_hanhs', 'sdt_huong_dan_vien')) {
                    $table->dropColumn('sdt_huong_dan_vien');
                }
                if (Schema::hasColumn('lich_khoi_hanhs', 'kinh_nghiem_hdv')) {
                    $table->dropColumn('kinh_nghiem_hdv');
                }
            });
        }

        Schema::dropIfExists('phuong_tien_tours');
    }
};
