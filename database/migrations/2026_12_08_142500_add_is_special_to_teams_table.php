<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            if (!Schema::hasColumn('teams', 'is_special')) {
                $table->boolean('is_special')->default(false)->after('is_active');
            }
            if (!Schema::hasColumn('teams', 'special_code')) {
                $table->string('special_code', 50)->nullable()->after('is_special')->index();
            }
        });

        $years = DB::table('teams')->whereNotNull('tahun')->distinct()->pluck('tahun')->toArray();
        $currentYear = (int) date('Y');
        if (!in_array($currentYear, $years, true)) {
            $years[] = $currentYear;
        }

        $kepalaId = DB::table('users')->where('role', 'kepala_bps')->where('is_active', true)->value('id');

        foreach ($years as $yr) {
            $exists = DB::table('teams')
                ->where('special_code', 'tim_kepala_bps')
                ->where('tahun', $yr)
                ->exists();

            if (!$exists) {
                DB::table('teams')->insert([
                    'nama_tim'     => 'Tim Kepala BPS',
                    'singkatan'    => 'KEPALA',
                    'ketua_id'     => $kepalaId,
                    'keterangan'   => 'Tim khusus Kepala BPS untuk alokasi tugas lintas tim dan pengawasan kinerja seluruh pegawai.',
                    'is_active'    => true,
                    'is_special'   => true,
                    'special_code' => 'tim_kepala_bps',
                    'tahun'        => $yr,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('teams')->where('special_code', 'tim_kepala_bps')->delete();

        Schema::table('teams', function (Blueprint $table) {
            if (Schema::hasColumn('teams', 'special_code')) {
                $table->dropColumn('special_code');
            }
            if (Schema::hasColumn('teams', 'is_special')) {
                $table->dropColumn('is_special');
            }
        });
    }
};
