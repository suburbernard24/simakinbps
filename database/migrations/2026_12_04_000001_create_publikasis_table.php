<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publikasis', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('kategori', 40)->default('dda');
            $table->string('katalog', 80)->nullable();
            $table->string('judul', 255);
            $table->string('sub_judul', 255)->nullable();
            $table->string('tanggal_rilis', 60)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('daftar_tabel_label', 120)->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publikasis');
    }
};
