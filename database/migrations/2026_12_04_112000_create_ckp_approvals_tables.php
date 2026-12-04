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
        Schema::create('ckp_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('jenis_dokumen', ['CKP-T', 'CKP-R']);
            $table->integer('tahun');
            $table->integer('bulan');
            $table->enum('status', [
                'belum_diajukan',
                'menunggu_persetujuan',
                'perlu_perbaikan',
                'disetujui',
                'tidak_berlaku',
            ])->default('belum_diajukan');

            $table->string('tim_kerja_snapshot')->nullable();
            $table->string('snapshot_hash', 64)->nullable();
            $table->longText('snapshot_payload')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->string('approver_name')->nullable();
            $table->string('approver_nip')->nullable();
            $table->string('approver_jabatan')->nullable();

            $table->text('catatan_perbaikan')->nullable();

            $table->string('verification_token', 64)->nullable()->unique();
            $table->string('verification_code', 32)->nullable();
            $table->boolean('is_valid')->default(false);
            $table->timestamp('invalidated_at')->nullable();
            $table->string('invalidated_reason')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'jenis_dokumen', 'tahun', 'bulan'], 'ckp_approvals_unique_doc');
            $table->index(['status', 'tahun', 'bulan']);
        });

        Schema::create('ckp_approval_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ckp_approval_id')->constrained('ckp_approvals')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('jenis_dokumen', 10);
            $table->integer('tahun');
            $table->integer('bulan');
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_role', 50)->nullable();
            $table->string('status_sebelumnya', 40)->nullable();
            $table->string('status_baru', 40);
            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('verification_token', 64)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamp('action_at');
            $table->timestamps();

            $table->index(['user_id', 'jenis_dokumen', 'tahun', 'bulan'], 'ckp_logs_doc_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ckp_approval_logs');
        Schema::dropIfExists('ckp_approvals');
    }
};
