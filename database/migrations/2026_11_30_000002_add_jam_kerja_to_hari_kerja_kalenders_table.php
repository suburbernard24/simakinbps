<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hari_kerja_kalenders', function (Blueprint $table) {
            $table->decimal('jam_kerja', 4, 2)->nullable()->after('status_hari');
        });
    }

    public function down(): void
    {
        Schema::table('hari_kerja_kalenders', function (Blueprint $table) {
            $table->dropColumn('jam_kerja');
        });
    }
};
