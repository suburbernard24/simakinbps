<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('pendidikan_terakhir')->nullable()->after('golongan');
            $table->string('keterangan_kendaraan')->nullable()->after('pendidikan_terakhir');
            $table->string('nomor_rekening', 50)->nullable()->after('keterangan_kendaraan');
            $table->string('nama_rekening')->nullable()->after('nomor_rekening');
            $table->string('nama_bank', 100)->nullable()->after('nama_rekening');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'pendidikan_terakhir',
                'keterangan_kendaraan',
                'nomor_rekening',
                'nama_rekening',
                'nama_bank',
            ]);
        });
    }
};
