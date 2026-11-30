<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('dia_diems', 'tags')) {
            Schema::table('dia_diems', function (Blueprint $table) {
                $table->text('tags')->nullable()->after('mo_ta');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('dia_diems', 'tags')) {
            Schema::table('dia_diems', function (Blueprint $table) {
                $table->dropColumn('tags');
            });
        }
    }
};
