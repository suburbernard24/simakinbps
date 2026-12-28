<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FrontendInfografis extends Model
{
    protected $table = 'frontend_infografis';

    protected $fillable = [
        'judul',
        'kategori',
        'badge_text',
        'bg_gradient',
        'icon',
        'data_points',
        'sumber',
        'tahun',
        'image_path',
        'link_url',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getDataPointsArrayAttribute(): array
    {
        if (empty($this->data_points)) {
            return [];
        }
        $decoded = json_decode($this->data_points, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function getImageUrlAttribute(): ?string
    {
        $path = trim((string) ($this->image_path ?? ''));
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
