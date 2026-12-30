<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FrontendQuote extends Model
{
    protected $table = 'frontend_quotes';

    protected $fillable = [
        'nama',
        'jabatan',
        'quote',
        'foto',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getFotoUrlAttribute(): ?string
    {
        $path = trim((string) ($this->foto ?? ''));
        if ($path === '') {
            return null;
        }
        $path = ltrim($path, '/');

        if (file_exists(public_path($path))) {
            return asset($path);
        }

        if (file_exists(public_path('uploads/' . $path))) {
            return asset('uploads/' . $path);
        }

        if (file_exists(public_path('storage/' . $path))) {
            return asset('storage/' . $path);
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        return null;
    }
}
