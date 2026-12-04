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
        Schema::table('alokasi_pekerjaans', function (Blueprint $table) {
            $table->decimal('estimasi_waktu', 8, 2)->comment('Estimasi dalam jam (mendukung desimal/menit)')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alokasi_pekerjaans', function (Blueprint $table) {
            $table->integer('estimasi_waktu')->change();
        });
    }
};
