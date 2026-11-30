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
        Schema::create('chuc_vu_chuc_nangs', function (Blueprint $table) {
            $table->string('ma_chuc_vu', 50);
            $table->string('ma_chuc_nang', 50);
            $table->timestamps();

            $table->primary(['ma_chuc_vu', 'ma_chuc_nang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chuc_vu_chuc_nangs');
    }
};
