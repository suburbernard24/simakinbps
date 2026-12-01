<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonsultasiAnswer extends Model
{
    protected $fillable = [
        'question_id',
        'user_id',
        'penjawab_nama',
        'penjawab_role',
        'isi',
        'votes',
        'is_accepted',
    ];

    protected $casts = [
        'votes'       => 'integer',
        'is_accepted' => 'boolean',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(KonsultasiQuestion::class, 'question_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
