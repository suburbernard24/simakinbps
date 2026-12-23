<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Publikasi extends Model
{
    protected $fillable = [
        'slug',
        'kategori',
        'katalog',
        'cover_image',
        'judul',
        'sub_judul',
        'tanggal_rilis',
        'deskripsi',
        'daftar_tabel_label',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'urutan'    => 'integer',
        'is_active' => 'boolean',
    ];

    public function getCoverUrlAttribute(): ?string
    {
        $path = trim((string) ($this->cover_image ?? ''));
        if ($path === '') {
            return null;
        }
        $path = ltrim($path, '/');

        if (file_exists(public_path($path))) {
            return asset($path);
        }

        if (file_exists(public_path('storage/' . $path))) {
            return asset('storage/' . $path);
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        return null;
    }

    public function tabels(): HasMany
    {
        return $this->hasMany(PublikasiTabel::class, 'publikasi_slug', 'slug')
            ->orderBy('urutan')
            ->orderBy('id');
    }

    public static function ensureCoverColumn(): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasColumn('publikasis', 'cover_image')) {
            \Illuminate\Support\Facades\Schema::table('publikasis', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->string('cover_image', 255)->nullable()->after('katalog');
            });
        }
    }

    public static function seedDefaultsIfEmpty(): void
    {
        if (static::count() > 0) {
            return;
        }

        $now = now();
        static::insert([
            [
                'slug'               => 'dda',
                'kategori'           => 'dda',
                'katalog'            => 'Katalog 1102001.5310',
                'judul'              => 'Kabupaten Manggarai Dalam Angka 2024',
                'sub_judul'          => 'Manggarai Regency in Figures 2024',
                'tanggal_rilis'      => '28 Feb 2024',
                'deskripsi'          => 'Memuat data komprehensif geografi, iklim, pemerintahan, kependudukan, ketenagakerjaan, pertanian, dan perekonomian Kabupaten Manggarai.',
                'daftar_tabel_label' => 'Daftar Tabel Publikasi (142 Tabel)',
                'urutan'             => 1,
                'is_active'          => true,
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
            [
                'slug'               => 'statda',
                'kategori'           => 'statda',
                'katalog'            => 'Katalog 1101002.5310',
                'judul'              => 'Statistik Daerah Kabupaten Manggarai 2024',
                'sub_judul'          => 'Publikasi Tahun 2024',
                'tanggal_rilis'      => '26 Sep 2024',
                'deskripsi'          => 'Ulasan deskriptif populer dan indikator terpilih yang membedah dinamika pembangunan daerah secara ringkas dan informatif.',
                'daftar_tabel_label' => 'Daftar Tematik (58 Tabel)',
                'urutan'             => 2,
                'is_active'          => true,
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
            [
                'slug'               => 'pdrb',
                'kategori'           => 'pdrb',
                'katalog'            => 'Katalog 9302001.5310',
                'judul'              => 'PDRB Kabupaten Manggarai Menurut Lapangan Usaha 2019-2023',
                'sub_judul'          => 'Seri 2019 - 2023',
                'tanggal_rilis'      => '05 Apr 2024',
                'deskripsi'          => 'Menyajikan tabel-tabel PDRB ADHB dan ADHK 2010 beserta laju pertumbuhan sektor primer, sekunder, dan tersier di Manggarai.',
                'daftar_tabel_label' => 'Daftar Tabel Sektoral (34 Tabel)',
                'urutan'             => 3,
                'is_active'          => true,
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
        ]);
    }
}
