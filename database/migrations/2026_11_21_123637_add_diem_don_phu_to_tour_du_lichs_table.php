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
        if (!Schema::hasColumn('tour_du_lichs', 'diem_don_phu')) {
            Schema::table('tour_du_lichs', function (Blueprint $table) {
                $table->text('diem_don_phu')->nullable()->after('vi_tri_cu_the')->comment('JSON danh sách các điểm đón trung chuyển / phụ');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('tour_du_lichs', 'diem_don_phu')) {
            Schema::table('tour_du_lichs', function (Blueprint $table) {
                $table->dropColumn('diem_don_phu');
            });
        }
    }
};
