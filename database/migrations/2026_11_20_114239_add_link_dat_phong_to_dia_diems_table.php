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
        if (!Schema::hasColumn('dia_diems', 'link_dat_phong')) {
            Schema::table('dia_diems', function (Blueprint $table) {
                $table->text('link_dat_phong')->nullable()->after('gia_tham_khao')->comment('Đường dẫn đặt phòng hoặc website của khách sạn/resort');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('dia_diems', 'link_dat_phong')) {
            Schema::table('dia_diems', function (Blueprint $table) {
                $table->dropColumn('link_dat_phong');
            });
        }
    }
};
