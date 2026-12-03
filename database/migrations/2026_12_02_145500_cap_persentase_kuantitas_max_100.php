<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Batasi persentase_kuantitas yang sudah tersimpan di database agar maksimal 100%
        DB::table('alokasi_pekerjaans')
            ->where('persentase_kuantitas', '>', 100)
            ->update([
                'persentase_kuantitas' => 100,
            ]);

        // Hitung ulang nilai_ckp untuk baris yang sudah dinilai (kualitas > 0)
        DB::statement('UPDATE alokasi_pekerjaans SET nilai_ckp = ROUND((persentase_kuantitas + kualitas) / 2, 2) WHERE kualitas > 0');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu mengembalikan nilai > 100% yang keliru
    }
};
