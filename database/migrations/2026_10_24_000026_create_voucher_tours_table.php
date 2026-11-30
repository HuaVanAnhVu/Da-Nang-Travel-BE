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
        Schema::create('voucher_tours', function (Blueprint $table) {
            $table->string('ma_voucher', 50);
            $table->string('ma_tour', 50);
            $table->timestamps();

            $table->primary(['ma_voucher', 'ma_tour']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voucher_tours');
    }
};
