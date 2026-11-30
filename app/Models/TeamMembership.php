<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamMembership extends Model
{
    use HasFactory;

    protected $table = 'team_memberships';

    protected $fillable = [
        'team_id',
        'user_id',
        'tahun',
        'role_dalam_tim',
    ];

    protected $casts = [
        'tahun' => 'integer',
    ];

    // ─── Relations ───────────────────────────────────────────────────────────

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    /**
     * Cek apakah membership ini adalah ketua tim.
     */
    public function isKetua(): bool
    {
        return $this->role_dalam_tim === 'ketua';
    }

    /**
     * Dapatkan tim user untuk tahun tertentu.
     */
    public static function getUserTeamForYear(int $userId, int $tahun): ?Team
    {
        $membership = static::where('user_id', $userId)
            ->where('tahun', $tahun)
            ->first();

        return $membership?->team;
    }

    /**
     * Dapatkan semua user dalam tim tertentu untuk tahun tertentu.
     */
    public static function getTeamMembersForYear(int $teamId, int $tahun)
    {
        return static::where('team_id', $teamId)
            ->where('tahun', $tahun)
            ->with('user')
            ->get();
    }
}
