<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tim',
        'singkatan',
        'ketua_id',
        'keterangan',
        'is_active',
        'tahun',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'tahun'     => 'integer',
    ];

    // ─── Scopes ──────────────────────────────────────────────────────────────

    /**
     * Filter tim berdasarkan tahun.
     */
    public function scopeForYear($query, int $tahun)
    {
        return $query->where('tahun', $tahun);
    }

    /**
     * Filter tim yang aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    /**
     * Daftar tahun yang tersedia (dari data teams yang ada).
     */
    public static function getAvailableYears(): array
    {
        $years = static::selectRaw('DISTINCT tahun')
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->toArray();

        // Pastikan tahun berjalan selalu tersedia
        $currentYear = (int) date('Y');
        if (!in_array($currentYear, $years)) {
            array_unshift($years, $currentYear);
        }

        return $years;
    }

    /**
     * Cek apakah ada tim untuk tahun tertentu.
     */
    public static function hasTeamsForYear(int $tahun): bool
    {
        return static::where('tahun', $tahun)->exists();
    }

    // ─── Relations ───────────────────────────────────────────────────────────

    public function ketua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ketua_id');
    }

    /**
     * Anggota berdasarkan users.tim_id (kompatibilitas mundur).
     */
    public function pegawais(): HasMany
    {
        return $this->hasMany(User::class, 'tim_id');
    }

    /**
     * Keanggotaan berbasis tahun (via team_memberships).
     */
    public function memberships(): HasMany
    {
        return $this->hasMany(TeamMembership::class, 'team_id');
    }

    /**
     * Keanggotaan untuk tahun tertentu.
     */
    public function membershipsForYear(int $tahun): HasMany
    {
        return $this->hasMany(TeamMembership::class, 'team_id')
                    ->where('tahun', $tahun);
    }

    public function alokasiPekerjaans(): HasMany
    {
        return $this->hasMany(AlokasiPekerjaan::class, 'tim_id');
    }
}
