<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom tahun ke tabel teams
        Schema::table('teams', function (Blueprint $table) {
            $table->integer('tahun')->default(2026)->after('id');
        });

        // 2. Set tahun existing teams ke tahun saat ini
        $tahunSekarang = (int) date('Y');
        DB::table('teams')->update(['tahun' => $tahunSekarang]);

        // 3. Buat tabel team_memberships untuk tracking keanggotaan per tahun
        Schema::create('team_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->integer('tahun');
            // role_dalam_tim: 'ketua' atau 'anggota'
            $table->string('role_dalam_tim')->default('anggota');
            $table->timestamps();
            $table->unique(['team_id', 'user_id', 'tahun']);
        });

        // 4. Seed team_memberships dari users.tim_id yang ada (sebagai data historis)
        $users = DB::table('users')
            ->whereNotNull('tim_id')
            ->select('id', 'tim_id', 'is_ketua_tim')
            ->get();

        foreach ($users as $user) {
            // Cek apakah team masih ada
            $team = DB::table('teams')->where('id', $user->tim_id)->first();
            if (!$team) continue;

            $role = $user->is_ketua_tim ? 'ketua' : 'anggota';

            // Insert membership, ignore duplicate
            DB::table('team_memberships')->insertOrIgnore([
                'team_id'        => $user->tim_id,
                'user_id'        => $user->id,
                'tahun'          => $tahunSekarang,
                'role_dalam_tim' => $role,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        // 5. Seed membership untuk ketua_id di tabel teams (yang mungkin bukan anggota aktif di users)
        $teams = DB::table('teams')->whereNotNull('ketua_id')->get();
        foreach ($teams as $team) {
            DB::table('team_memberships')->insertOrIgnore([
                'team_id'        => $team->id,
                'user_id'        => $team->ketua_id,
                'tahun'          => $tahunSekarang,
                'role_dalam_tim' => 'ketua',
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_memberships');

        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn('tahun');
        });
    }
};
