<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_details', function (Blueprint $table) {
            if (!Schema::hasColumn('surat_details', 'sppd_data')) {
                $table->text('sppd_data')->nullable()->after('jenis_st');
            }
        });
    }

    public function down(): void
    {
        Schema::table('surat_details', function (Blueprint $table) {
            if (Schema::hasColumn('surat_details', 'sppd_data')) {
                $table->dropColumn('sppd_data');
            }
        });
    }
};
