<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('publikasi_tabels', 'tahun_data')) {
            Schema::table('publikasi_tabels', function (Blueprint $table) {
                $table->string('tahun_data', 120)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('publikasi_tabels', 'tahun_data')) {
            Schema::table('publikasi_tabels', function (Blueprint $table) {
                $table->string('tahun_data', 20)->nullable()->change();
            });
        }
    }
};
