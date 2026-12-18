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
        'is_special',
        'special_code',
        'tahun',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'is_special' => 'boolean',
        'tahun'      => 'integer',
    ];

    public static function ensureTimKepalaForYear(int $tahun): self
    {
        $kepalaId = User::where('role', 'kepala_bps')->where('is_active', true)->value('id');

        $team = static::firstOrCreate(
            [
                'special_code' => 'tim_kepala_bps',
                'tahun'        => $tahun,
            ],
            [
                'nama_tim'   => 'Tim Kepala BPS',
                'singkatan'  => 'KEPALA',
                'ketua_id'   => $kepalaId,
                'keterangan' => 'Tim khusus Kepala BPS untuk alokasi tugas lintas tim dan pengawasan kinerja seluruh pegawai.',
                'is_active'  => true,
                'is_special' => true,
            ]
        );

        if ($kepalaId && (int) $team->ketua_id !== (int) $kepalaId) {
            $team->update(['ketua_id' => $kepalaId]);
        }

        return $team;
    }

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
     * Daftar tahun yang tersedia (dari data teams yang ada + rentang waktu aktif).
     */
    public static function getAvailableYears(): array
    {
        $dbYears = static::whereNotNull('tahun')
            ->selectRaw('DISTINCT tahun')
            ->pluck('tahun')
            ->map(fn($y) => (int) $y)
            ->toArray();

        $currentYear = (int) date('Y');
        $defaultYears = range($currentYear + 2, $currentYear - 2);

        $merged = array_unique(array_merge($defaultYears, $dbYears));
        rsort($merged);

        return array_values($merged);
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
