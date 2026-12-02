<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->string('email', 120)->nullable()->after('nama');
            $table->boolean('kirim_email')->default(false)->after('email');
            $table->string('no_telepon', 50)->nullable()->after('kirim_email');
            $table->string('alamat_pelapor', 255)->nullable()->after('no_telepon');
            $table->string('materi_pengaduan', 80)->nullable()->after('alamat_pelapor');
            $table->date('tanggal_kejadian')->nullable()->after('materi_pengaduan');
            $table->string('terlapor', 150)->nullable()->after('tanggal_kejadian');
        });
    }

    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'kirim_email',
                'no_telepon',
                'alamat_pelapor',
                'materi_pengaduan',
                'tanggal_kejadian',
                'terlapor',
            ]);
        });
    }
};
