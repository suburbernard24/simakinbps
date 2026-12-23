<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublikasiTabel extends Model
{
    protected $fillable = [
        'publikasi_slug',
        'nomor_tabel',
        'judul',
        'halaman',
        'sudah_muncul',
        'link_url',
        'tahun_data',
        'metode_kompilasi',
        'wajib_dda',
        'entri_simdasi',
        'keterangan',
        'kondisi',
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
        $needed = [
            'tahun_data',
            'data_json',
            'nomor_tabel',
            'metode_kompilasi',
            'wajib_dda',
            'entri_simdasi',
            'keterangan',
            'kondisi',
        ];

        $missing = array_filter($needed, fn($col) => !\Illuminate\Support\Facades\Schema::hasColumn('publikasi_tabels', $col));
        if (!empty($missing)) {
            \Illuminate\Support\Facades\Schema::table('publikasi_tabels', function (\Illuminate\Database\Schema\Blueprint $table) use ($missing) {
                if (in_array('tahun_data', $missing, true)) {
                    $table->string('tahun_data', 120)->nullable()->after('link_url');
                }
                if (in_array('data_json', $missing, true)) {
                    $table->longText('data_json')->nullable()->after('tahun_data');
                }
                if (in_array('nomor_tabel', $missing, true)) {
                    $table->string('nomor_tabel', 40)->nullable()->after('publikasi_slug');
                }
                if (in_array('metode_kompilasi', $missing, true)) {
                    $table->string('metode_kompilasi', 60)->nullable()->after('tahun_data');
                }
                if (in_array('wajib_dda', $missing, true)) {
                    $table->string('wajib_dda', 10)->nullable()->after('metode_kompilasi');
                }
                if (in_array('entri_simdasi', $missing, true)) {
                    $table->string('entri_simdasi', 10)->nullable()->after('wajib_dda');
                }
                if (in_array('keterangan', $missing, true)) {
                    $table->text('keterangan')->nullable()->after('entri_simdasi');
                }
                if (in_array('kondisi', $missing, true)) {
                    $table->string('kondisi', 255)->nullable()->after('keterangan');
                }
            });
        }

        if (\Illuminate\Support\Facades\DB::getDriverName() === 'mysql') {
            $colInfo = \Illuminate\Support\Facades\DB::selectOne(
                "SELECT CHARACTER_MAXIMUM_LENGTH AS max_len FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'publikasi_tabels' AND COLUMN_NAME = 'tahun_data'"
            );
            if ($colInfo && (int) ($colInfo->max_len ?? 0) < 120) {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE publikasi_tabels MODIFY COLUMN tahun_data VARCHAR(120) NULL');
            }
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
