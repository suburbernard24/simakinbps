<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'nip',
        'jabatan',
        'golongan',
        'email',
        'password',
        'role',
        'foto',
        'is_active',
        'tim_id',
        'is_ketua_tim',
        'is_public_user',
        // Kontak & e-Surat
        'no_hp',
        'no_whatsapp',
        'gelar',
        'pangkat',
        'unit_kerja_id',
        // Data Pelengkap Pegawai
        'pendidikan_terakhir',
        'keterangan_kendaraan',
        'nomor_rekening',
        'nama_rekening',
        'nama_bank',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'avatar_url',
    ];

    protected function casts(): array
    {
        return [
            'password'       => 'hashed',
            'is_active'      => 'boolean',
            'is_ketua_tim'   => 'boolean',
            'is_public_user' => 'boolean',
        ];
    }

    public function tim(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'tim_id');
    }

    public function teamMemberships(): HasMany
    {
        return $this->hasMany(TeamMembership::class, 'user_id');
    }

    /**
     * Dapatkan tim pegawai untuk tahun tertentu (dengan fallback ke tim saat ini).
     */
    public function getTimForYear(int $tahun): ?Team
    {
        $membership = $this->teamMemberships()->where('tahun', $tahun)->with('team')->first();
        if ($membership && $membership->team) {
            return $membership->team;
        }
        return $this->tim;
    }

    /**
     * Dapatkan label Tim Kerja pegawai sesuai data Kelola Tim pada tahun tertentu.
     */
    public function getTimKerjaLabelForYear(int $tahun): string
    {
        $teams = $this->teamMemberships()
            ->where('tahun', $tahun)
            ->with('team')
            ->get()
            ->pluck('team')
            ->filter(fn ($t) => $t && $t->is_active && ($t->tahun === null || (int) $t->tahun === $tahun));

        $leadTeams = Team::forYear($tahun)
            ->where('is_active', true)
            ->where('ketua_id', $this->id)
            ->get();

        $allTeams = $teams->merge($leadTeams)->unique('id')->values();
        if ($allTeams->isNotEmpty()) {
            return $allTeams->pluck('nama_tim')->implode(', ');
        }

        if (TeamMembership::where('tahun', $tahun)->doesntExist() && $this->tim) {
            return $this->tim->nama_tim;
        }

        return 'Belum ada tim';
    }

    /**
     * Cek apakah user adalah ketua tim untuk tahun tertentu.
     */
    public function isKetuaTimForYear(int $tahun): bool
    {
        $membership = $this->teamMemberships()->where('tahun', $tahun)->first();
        if ($membership) {
            return $membership->role_dalam_tim === 'ketua';
        }
        return (bool) $this->is_ketua_tim;
    }

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class, 'user_id');
    }

    public function suratTugas(): HasMany
    {
        return $this->hasMany(SuratPegawai::class, 'pegawai_id');
    }

    public function teamLeadOf(): HasOne
    {
        return $this->hasOne(Team::class, 'ketua_id');
    }

    public function alokasiPekerjaans(): HasMany
    {
        return $this->hasMany(AlokasiPekerjaan::class, 'pegawai_id');
    }

    public function alokasiDibuat(): HasMany
    {
        return $this->hasMany(AlokasiPekerjaan::class, 'created_by');
    }

    public function penilaianDiberikan(): HasMany
    {
        return $this->hasMany(AlokasiPekerjaan::class, 'penilai_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKepala(): bool
    {
        return $this->role === 'kepala_bps';
    }

    public function isKetuaTim(): bool
    {
        return $this->role === 'ketua_tim' || $this->is_ketua_tim;
    }

    public function isPegawai(): bool
    {
        return in_array($this->role, ['pegawai', 'anggota_tim']) && !$this->is_ketua_tim;
    }

    public function isVerifikatorRole(): bool
    {
        return false;
    }

    public function isVerifikator(): bool
    {
        return false;
    }

    public function isApprover(): bool
    {
        return in_array($this->role, ['kepala_bps', 'admin']);
    }

    /**
     * Admin dan Kepala Kantor tidak perlu membuat surat.
     * Hanya Pegawai dan Ketua Tim yang membuat naskah dinas / surat.
     */
    public function canCreateSurat(): bool
    {
        return !$this->isAdmin() && !$this->isKepala();
    }

    public function isNonAdmin(): bool
    {
        return $this->role !== 'admin';
    }

    /**
     * Cek apakah pegawai memiliki setidaknya salah satu data pelengkap.
     */
    public function hasDataPelengkap(): bool
    {
        return !empty($this->pendidikan_terakhir)
            || !empty($this->keterangan_kendaraan)
            || !empty($this->nomor_rekening)
            || !empty($this->nama_rekening)
            || !empty($this->nama_bank);
    }

    /**
     * Tampilkan nomor rekening tersamarkan untuk privasi tabel (misal: ••••1234).
     */
    public function getNomorRekeningMaskedAttribute(): string
    {
        if (empty($this->nomor_rekening)) {
            return '-';
        }

        $length = strlen($this->nomor_rekening);
        if ($length <= 4) {
            return str_repeat('•', max(0, $length - 1)) . substr($this->nomor_rekening, -1);
        }

        $lastFour = substr($this->nomor_rekening, -4);
        return str_repeat('•', max(4, $length - 4)) . $lastFour;
    }

    public function isLeadership(): bool
    {
        return in_array($this->role, ['kepala_bps', 'ketua_tim']) || $this->is_ketua_tim;
    }

    /**
     * Cek apakah user (Ketua Tim) boleh mengalokasikan pekerjaan utama kepada target user.
     * Aturan: Ketua Tim boleh mengalokasikan ke dirinya sendiri ATAU ke pegawai
     * dengan role 'pegawai' (Anggota Tim) dari tim manapun.
     * Ketua Tim lain dan Kepala BPS tidak termasuk.
     */
    public function canAllocateTo(User $target): bool
    {
        if ($this->isKepala()) {
            return $target->is_active && !$target->isAdmin() && !$target->isKepala();
        }

        if (!$this->isKetuaTim()) {
            return false;
        }

        // Boleh mengalokasikan ke diri sendiri
        if ($this->id === $target->id) {
            return true;
        }

        // Boleh mengalokasikan ke anggota tim aktif maupun Ketua Tim lain yang aktif
        if ($target->is_active && ($target->role === 'pegawai' || $target->role === 'anggota_tim' || $target->isKetuaTim())) {
            return true;
        }

        return false;
    }

    /**
     * Cek kewenangan penilaian:
     * 1. Pekerjaan utama pegawai biasa dinilai oleh Ketua Tim-nya.
     * 2. Ketua Tim dinilai oleh Kepala BPS.
     * 3. Pekerjaan tambahan seluruh pegawai dinilai oleh Kepala BPS.
     * 4. Admin dan Pegawai biasa TIDAK boleh menilai.
     */
    public function canRateTask(AlokasiPekerjaan $task): bool
    {
        if ($this->isAdmin() || $this->isPegawai()) {
            return false;
        }

        $assignedUser = $task->pegawai;
        if (!$assignedUser) {
            return false;
        }

        // 1. User pemberi pekerjaan berhak menilai penerima pekerjaan (kecuali dirinya sendiri)
        if ((int) $task->created_by === (int) $this->id && (int) $assignedUser->id !== (int) $this->id) {
            return true;
        }

        // Kepala BPS berwenang menilai:
        // - Pekerjaan Tambahan seluruh pegawai
        // - Pekerjaan Utama milik seluruh Ketua Tim
        if ($this->isKepala()) {
            if ($task->jenis_pekerjaan === 'tambahan') {
                return true;
            }
            if ($task->jenis_pekerjaan === 'utama' && $assignedUser->isKetuaTim()) {
                return true;
            }
            return false;
        }

        // Ketua Tim berwenang menilai:
        // - Pekerjaan Utama milik anggota timnya (BUKAN dirinya sendiri)
        if ($this->isKetuaTim()) {
            if ($task->jenis_pekerjaan === 'utama') {
                if ($assignedUser->id === $this->id) {
                    // Diri sendiri dinilai Kepala BPS
                    return false;
                }
                if ($this->tim_id && $assignedUser->tim_id === $this->tim_id) {
                    return true;
                }
            }
            return false;
        }

        return false;
    }

    public function canManageMasterMitra(): bool
    {
        return $this->isKetuaTim();
    }

    public function canManageAlokasiMitra(): bool
    {
        return $this->isKetuaTim();
    }

    public function canRateMitra(): bool
    {
        return $this->isKetuaTim() || $this->isPegawai();
    }

    public function canViewMitra(): bool
    {
        return $this->isNonAdmin();
    }

    public static function getKepala(): ?self
    {
        return static::where('role', 'kepala_bps')->where('is_active', true)->first();
    }

    public function getRoleDisplayAttribute(): string
    {
        if ($this->is_public_user) {
            return 'User Publik';
        }

        return match($this->role) {
            'admin'                  => 'Administrator',
            'kepala_bps'             => 'Kepala BPS',
            'ketua_tim'              => 'Ketua Tim',
            'anggota_tim', 'pegawai' => 'Anggota Tim',
            default                  => ucfirst(str_replace('_', ' ', $this->role)),
        };
    }

    public function getNoHpAttribute($value): ?string
    {
        return $value ?: ($this->attributes['no_whatsapp'] ?? null);
    }

    public function getNoWhatsappAttribute($value): ?string
    {
        return $value ?: ($this->attributes['no_hp'] ?? null);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('storage/' . $this->foto))) {
            return asset('storage/' . $this->foto);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=1565C0&color=ffffff&bold=true';
    }
}
