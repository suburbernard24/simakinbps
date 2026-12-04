<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CkpApprovalLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'ckp_approval_id',
        'user_id',
        'jenis_dokumen',
        'tahun',
        'bulan',
        'actor_id',
        'actor_role',
        'status_sebelumnya',
        'status_baru',
        'approver_id',
        'verification_token',
        'catatan',
        'action_at',
    ];

    protected $casts = [
        'tahun'     => 'integer',
        'bulan'     => 'integer',
        'action_at' => 'datetime',
    ];

    public function approval(): BelongsTo
    {
        return $this->belongsTo(CkpApproval::class, 'ckp_approval_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
