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
        Schema::create('chuc_nangs', function (Blueprint $table) {
            $table->string('ma_chuc_nang', 50)->primary();
            $table->string('ten_chuc_nang', 100)->unique();
            $table->string('ma_nhom_chuc_nang', 50)->comment('Liên kết với nhóm chức năng theo mã nhóm');
            $table->string('mo_ta', 255)->nullable();
            $table->string('duong_dan', 255)->nullable();
            $table->tinyInteger('trang_thai')->default(1)->comment('1: Hoạt động, 0: Tạm tắt');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chuc_nangs');
    }
};
