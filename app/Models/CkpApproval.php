<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CkpApproval extends Model
{
    use HasFactory;

    public const STATUS_BELUM_DIAJUKAN = 'belum_diajukan';
    public const STATUS_MENUNGGU = 'menunggu_persetujuan';
    public const STATUS_PERLU_PERBAIKAN = 'perlu_perbaikan';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_TIDAK_BERLAKU = 'tidak_berlaku';

    public const JENIS_CKP_T = 'CKP-T';
    public const JENIS_CKP_R = 'CKP-R';

    protected $fillable = [
        'user_id',
        'jenis_dokumen',
        'tahun',
        'bulan',
        'status',
        'tim_kerja_snapshot',
        'snapshot_hash',
        'snapshot_payload',
        'submitted_at',
        'submitted_by',
        'approved_by',
        'approved_at',
        'approver_name',
        'approver_nip',
        'approver_jabatan',
        'catatan_perbaikan',
        'verification_token',
        'verification_code',
        'is_valid',
        'invalidated_at',
        'invalidated_reason',
    ];

    protected $casts = [
        'tahun'          => 'integer',
        'bulan'          => 'integer',
        'snapshot_payload' => 'array',
        'submitted_at'   => 'datetime',
        'approved_at'    => 'datetime',
        'invalidated_at' => 'datetime',
        'is_valid'       => 'boolean',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(CkpApprovalLog::class, 'ckp_approval_id')->orderByDesc('action_at')->orderByDesc('id');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => [
                'label' => 'Menunggu Persetujuan',
                'class' => 'bg-amber-50 text-amber-700 border border-amber-200',
            ],
            self::STATUS_PERLU_PERBAIKAN => [
                'label' => 'Perlu Perbaikan',
                'class' => 'bg-rose-50 text-rose-700 border border-rose-200',
            ],
            self::STATUS_DISETUJUI => $this->is_valid
                ? [
                    'label' => 'Disetujui',
                    'class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                ]
                : [
                    'label' => 'Tidak Berlaku',
                    'class' => 'bg-slate-100 text-slate-600 border border-slate-300',
                ],
            self::STATUS_TIDAK_BERLAKU => [
                'label' => 'Tidak Berlaku (Perlu Ajukan Ulang)',
                'class' => 'bg-slate-100 text-slate-600 border border-slate-300',
            ],
            default => [
                'label' => 'Belum Diajukan',
                'class' => 'bg-slate-50 text-slate-500 border border-slate-200',
            ],
        };
    }

    public function isPrintable(): bool
    {
        return $this->status === self::STATUS_DISETUJUI && $this->is_valid && !empty($this->verification_token);
    }
}
