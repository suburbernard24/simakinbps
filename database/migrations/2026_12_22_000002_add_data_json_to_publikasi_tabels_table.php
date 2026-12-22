<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('publikasi_tabels', function (Blueprint $table) {
            if (!Schema::hasColumn('publikasi_tabels', 'tahun_data')) {
                $table->string('tahun_data', 20)->nullable()->after('link_url');
            }
            if (!Schema::hasColumn('publikasi_tabels', 'data_json')) {
                $table->longText('data_json')->nullable()->after('tahun_data');
            }
        });
    }

    public function down(): void
    {
        Schema::table('publikasi_tabels', function (Blueprint $table) {
            if (Schema::hasColumn('publikasi_tabels', 'data_json')) {
                $table->dropColumn('data_json');
            }
            if (Schema::hasColumn('publikasi_tabels', 'tahun_data')) {
                $table->dropColumn('tahun_data');
            }
        });
    }
};
