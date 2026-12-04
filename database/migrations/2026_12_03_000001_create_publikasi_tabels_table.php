<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publikasi_tabels', function (Blueprint $table) {
            $table->id();
            $table->string('publikasi_slug', 40)->index();
            $table->string('judul', 255);
            $table->string('halaman', 40)->nullable();
            $table->boolean('sudah_muncul')->default(true);
            $table->string('link_url', 500)->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publikasi_tabels');
    }
};
