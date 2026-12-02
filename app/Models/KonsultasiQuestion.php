<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KonsultasiQuestion extends Model
{
    protected $fillable = [
        'judul',
        'isi',
        'kategori',
        'penanya_nama',
        'penanya_instansi',
        'penanya_kontak',
        'votes',
        'views',
        'is_resolved',
        'is_published',
    ];

    protected $casts = [
        'votes'        => 'integer',
        'views'        => 'integer',
        'is_resolved'  => 'boolean',
        'is_published' => 'boolean',
    ];

    public function answers(): HasMany
    {
        return $this->hasMany(KonsultasiAnswer::class, 'question_id')
            ->orderByDesc('is_accepted')
            ->orderByDesc('votes')
            ->orderBy('created_at');
    }
}
