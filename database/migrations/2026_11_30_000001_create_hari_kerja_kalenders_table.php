<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hari_kerja_kalenders', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->enum('status_hari', ['kerja', 'libur', 'kerja_khusus'])->default('libur');
            $table->string('jenis_libur', 50)->nullable();
            $table->string('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tanggal', 'status_hari']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hari_kerja_kalenders');
    }
};
