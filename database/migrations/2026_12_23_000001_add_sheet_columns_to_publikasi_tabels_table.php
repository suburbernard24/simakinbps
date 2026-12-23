<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('publikasi_tabels', function (Blueprint $table) {
            if (!Schema::hasColumn('publikasi_tabels', 'nomor_tabel')) {
                $table->string('nomor_tabel', 40)->nullable()->after('publikasi_slug');
            }
            if (!Schema::hasColumn('publikasi_tabels', 'metode_kompilasi')) {
                $table->string('metode_kompilasi', 60)->nullable()->after('tahun_data');
            }
            if (!Schema::hasColumn('publikasi_tabels', 'wajib_dda')) {
                $table->string('wajib_dda', 10)->nullable()->after('metode_kompilasi');
            }
            if (!Schema::hasColumn('publikasi_tabels', 'entri_simdasi')) {
                $table->string('entri_simdasi', 10)->nullable()->after('wajib_dda');
            }
            if (!Schema::hasColumn('publikasi_tabels', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('entri_simdasi');
            }
            if (!Schema::hasColumn('publikasi_tabels', 'kondisi')) {
                $table->string('kondisi', 255)->nullable()->after('keterangan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('publikasi_tabels', function (Blueprint $table) {
            $cols = ['nomor_tabel', 'metode_kompilasi', 'wajib_dda', 'entri_simdasi', 'keterangan', 'kondisi'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('publikasi_tabels', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
