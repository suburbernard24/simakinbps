<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi_questions', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255);
            $table->text('isi');
            $table->string('kategori', 60)->default('Umum');
            $table->string('penanya_nama', 120);
            $table->string('penanya_instansi', 150)->nullable();
            $table->string('penanya_kontak', 60)->nullable();
            $table->integer('votes')->default(0);
            $table->unsignedInteger('views')->default(0);
            $table->boolean('is_resolved')->default(false);
            $table->timestamps();
        });

        Schema::create('konsultasi_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('konsultasi_questions')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('penjawab_nama', 120);
            $table->string('penjawab_role', 80)->nullable();
            $table->text('isi');
            $table->integer('votes')->default(0);
            $table->boolean('is_accepted')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi_answers');
        Schema::dropIfExists('konsultasi_questions');
    }
};
