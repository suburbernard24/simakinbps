<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 32)->unique();
            $table->enum('jenis', ['pengaduan', 'aspirasi'])->default('pengaduan');
            $table->string('nama', 120)->nullable();
            $table->string('kontak', 100)->nullable();
            $table->boolean('is_anonim')->default(false);
            $table->string('judul', 255);
            $table->text('isi');
            $table->string('status', 30)->default('diterima');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
