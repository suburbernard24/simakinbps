<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('surat_details', 'jenis_st')) {
            Schema::table('surat_details', function (Blueprint $table) {
                $table->string('jenis_st', 30)->nullable()->after('surat_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('surat_details', 'jenis_st')) {
            Schema::table('surat_details', function (Blueprint $table) {
                $table->dropColumn('jenis_st');
            });
        }
    }
};
