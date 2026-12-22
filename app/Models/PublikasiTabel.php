<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublikasiTabel extends Model
{
    protected $fillable = [
        'publikasi_slug',
        'judul',
        'halaman',
        'sudah_muncul',
        'link_url',
        'tahun_data',
        'data_json',
        'urutan',
    ];

    protected $casts = [
        'sudah_muncul' => 'boolean',
        'data_json'    => 'array',
        'urutan'       => 'integer',
    ];

    public static function ensureDataColumns(): void
    {
        if (
            !\Illuminate\Support\Facades\Schema::hasColumn('publikasi_tabels', 'tahun_data') ||
            !\Illuminate\Support\Facades\Schema::hasColumn('publikasi_tabels', 'data_json')
        ) {
            \Illuminate\Support\Facades\Schema::table('publikasi_tabels', function (\Illuminate\Database\Schema\Blueprint $table) {
                if (!\Illuminate\Support\Facades\Schema::hasColumn('publikasi_tabels', 'tahun_data')) {
                    $table->string('tahun_data', 20)->nullable()->after('link_url');
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('publikasi_tabels', 'data_json')) {
                    $table->longText('data_json')->nullable()->after('tahun_data');
                }
            });
        }
    }

    public static function seedDefaultsIfEmpty(): void
    {
        if (static::count() > 0) {
            return;
        }

        $rows = [
            ['publikasi_slug' => 'dda', 'judul' => 'Tabel 1.1 Luas Daerah dan Pembagian Wilayah Administrasi Menurut Kecamatan', 'halaman' => '4 - 7', 'sudah_muncul' => true, 'link_url' => 'https://manggaraikab.bps.go.id/id/statistics-table/1/population-density.html', 'urutan' => 1],
            ['publikasi_slug' => 'dda', 'judul' => 'Tabel 2.1 Jumlah Penduduk dan Laju Pertumbuhan Penduduk Menurut Kecamatan', 'halaman' => '32 - 35', 'sudah_muncul' => true, 'link_url' => 'https://manggaraikab.bps.go.id/id/statistics-table/1/population-density.html', 'urutan' => 2],
            ['publikasi_slug' => 'dda', 'judul' => 'Tabel 3.1 Produk Domestik Regional Bruto Atas Dasar Harga Berlaku', 'halaman' => '184 - 187', 'sudah_muncul' => true, 'link_url' => 'https://manggaraikab.bps.go.id/id/statistics-table/1/pdrb-adhb-lapangan-usaha.html', 'urutan' => 3],
            ['publikasi_slug' => 'dda', 'judul' => 'Tabel 4.1 Jumlah Sekolah, Guru, dan Murid Menurut Jenjang Pendidikan', 'halaman' => '72 - 78', 'sudah_muncul' => true, 'link_url' => 'https://manggaraikab.bps.go.id/id/statistics-table', 'urutan' => 4],
            ['publikasi_slug' => 'dda', 'judul' => 'Tabel 5.2 Luas Panen dan Produksi Tanaman Pangan Menurut Komoditas', 'halaman' => '112 - 118', 'sudah_muncul' => false, 'link_url' => null, 'urutan' => 5],

            ['publikasi_slug' => 'statda', 'judul' => 'Tabel 1. Indikator Kesejahteraan Rakyat Kabupaten Manggarai', 'halaman' => '14 - 16', 'sudah_muncul' => true, 'link_url' => 'https://manggaraikab.bps.go.id/id/statistics-table/1/makro-sosial-ekonomi.html', 'urutan' => 1],
            ['publikasi_slug' => 'statda', 'judul' => 'Tabel 2. Angka Harapan Hidup dan Komponen IPM Manggarai', 'halaman' => '21 - 24', 'sudah_muncul' => true, 'link_url' => 'https://manggaraikab.bps.go.id/id/statistics-table/1/ipm-manggarai-komponen.html', 'urutan' => 2],
            ['publikasi_slug' => 'statda', 'judul' => 'Tabel 3. Persentase Penduduk Miskin dan Rasio Gini', 'halaman' => '28 - 31', 'sudah_muncul' => true, 'link_url' => 'https://manggaraikab.bps.go.id/id/statistics-table/1/kemiskinan-manggarai-susenas.html', 'urutan' => 3],
            ['publikasi_slug' => 'statda', 'judul' => 'Tabel 4. Tingkat Partisipasi Angkatan Kerja dan Pengangguran Terbuka', 'halaman' => '35 - 38', 'sudah_muncul' => false, 'link_url' => null, 'urutan' => 4],

            ['publikasi_slug' => 'pdrb', 'judul' => 'Tabel 1. PDRB Atas Dasar Harga Berlaku Menurut Lapangan Usaha (Juta Rupiah)', 'halaman' => '45 - 48', 'sudah_muncul' => true, 'link_url' => 'https://manggaraikab.bps.go.id/id/statistics-table/1/pdrb-adhb-lapangan-usaha.html', 'urutan' => 1],
            ['publikasi_slug' => 'pdrb', 'judul' => 'Tabel 2. Laju Pertumbuhan PDRB Atas Dasar Harga Konstan 2010 (%)', 'halaman' => '52 - 55', 'sudah_muncul' => true, 'link_url' => 'https://manggaraikab.bps.go.id/id/statistics-table/1/laju-pertumbuhan-pdrb.html', 'urutan' => 2],
            ['publikasi_slug' => 'pdrb', 'judul' => 'Tabel 3. Distribusi Persentase PDRB Menurut Lapangan Usaha (%)', 'halaman' => '59 - 62', 'sudah_muncul' => true, 'link_url' => 'https://manggaraikab.bps.go.id/id/statistics-table/1/pdrb-adhb-lapangan-usaha.html', 'urutan' => 3],
            ['publikasi_slug' => 'pdrb', 'judul' => 'Tabel 4. Indeks Implisit dan Laju Pertumbuhan Implisit PDRB', 'halaman' => '66 - 69', 'sudah_muncul' => false, 'link_url' => null, 'urutan' => 4],
        ];

        $now = now();
        foreach ($rows as &$r) {
            $r['created_at'] = $now;
            $r['updated_at'] = $now;
        }

        static::insert($rows);
    }
}
