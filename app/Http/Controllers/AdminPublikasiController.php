<?php

namespace App\Http\Controllers;

use App\Models\Publikasi;
use App\Models\PublikasiTabel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPublikasiController extends Controller
{
    public function index()
    {
        Publikasi::ensureCoverColumn();
        PublikasiTabel::ensureDataColumns();
        Publikasi::seedDefaultsIfEmpty();
        PublikasiTabel::seedDefaultsIfEmpty();

        $publikasis = Publikasi::withCount('tabels')->orderBy('urutan')->orderBy('id')->get();
        $tabels     = PublikasiTabel::orderBy('publikasi_slug')->orderBy('urutan')->orderBy('id')->get();

        return view('admin.publikasi.index', [
            'publikasis' => $publikasis,
            'tabels'     => $tabels,
        ]);
    }

    private function storeCoverImage(\Illuminate\Http\UploadedFile $file, ?string $oldPath = null): string
    {
        $this->deleteCoverImage($oldPath);

        $uploadDir = public_path('uploads/publikasi');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = 'pub_' . time() . '_' . Str::random(8) . '.' . $ext;
        $file->move($uploadDir, $filename);

        return 'uploads/publikasi/' . $filename;
    }

    private function deleteCoverImage(?string $path): void
    {
        $clean = ltrim(trim((string) ($path ?? '')), '/');
        if ($clean === '') {
            return;
        }

        if (file_exists(public_path($clean))) {
            @unlink(public_path($clean));
        } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($clean)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($clean);
        }
    }

    public function storePublikasi(Request $request)
    {
        Publikasi::ensureCoverColumn();
        $validated = $request->validate([
            'kategori'           => 'required|string|max:40',
            'katalog'            => 'nullable|string|max:80',
            'cover_image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'judul'              => 'required|string|max:255',
            'sub_judul'          => 'nullable|string|max:255',
            'tanggal_rilis'      => 'nullable|string|max:60',
            'deskripsi'          => 'nullable|string|max:2000',
            'daftar_tabel_label' => 'nullable|string|max:120',
            'urutan'             => 'nullable|integer|min:0',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $this->storeCoverImage($request->file('cover_image'));
        }

        $baseSlug = Str::slug($validated['judul']);
        $slug     = $baseSlug !== '' ? substr($baseSlug, 0, 45) : 'publikasi';
        $origSlug = $slug;
        $counter  = 1;
        while (Publikasi::where('slug', $slug)->exists()) {
            $slug = $origSlug . '-' . $counter++;
        }

        Publikasi::create([
            'slug'               => $slug,
            'kategori'           => strtolower($validated['kategori']),
            'katalog'            => $validated['katalog'] ?? null,
            'cover_image'        => $coverPath,
            'judul'              => $validated['judul'],
            'sub_judul'          => $validated['sub_judul'] ?? null,
            'tanggal_rilis'      => $validated['tanggal_rilis'] ?? null,
            'deskripsi'          => $validated['deskripsi'] ?? null,
            'daftar_tabel_label' => $validated['daftar_tabel_label'] ?? 'Daftar Tabel Publikasi',
            'urutan'             => $validated['urutan'] ?? (Publikasi::max('urutan') + 1),
            'is_active'          => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.publikasi.index')
            ->with('success', "Publikasi \"{$validated['judul']}\" berhasil ditambahkan.");
    }

    public function updatePublikasi(Request $request, $id)
    {
        Publikasi::ensureCoverColumn();
        $pub = Publikasi::findOrFail($id);

        $validated = $request->validate([
            'kategori'           => 'required|string|max:40',
            'katalog'            => 'nullable|string|max:80',
            'cover_image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'judul'              => 'required|string|max:255',
            'sub_judul'          => 'nullable|string|max:255',
            'tanggal_rilis'      => 'nullable|string|max:60',
            'deskripsi'          => 'nullable|string|max:2000',
            'daftar_tabel_label' => 'nullable|string|max:120',
            'urutan'             => 'nullable|integer|min:0',
        ]);

        $coverPath = $pub->cover_image;
        if ($request->boolean('remove_cover')) {
            $this->deleteCoverImage($coverPath);
            $coverPath = null;
        }
        if ($request->hasFile('cover_image')) {
            $coverPath = $this->storeCoverImage($request->file('cover_image'), $coverPath);
        }

        $pub->update([
            'kategori'           => strtolower($validated['kategori']),
            'katalog'            => $validated['katalog'] ?? null,
            'cover_image'        => $coverPath,
            'judul'              => $validated['judul'],
            'sub_judul'          => $validated['sub_judul'] ?? null,
            'tanggal_rilis'      => $validated['tanggal_rilis'] ?? null,
            'deskripsi'          => $validated['deskripsi'] ?? null,
            'daftar_tabel_label' => $validated['daftar_tabel_label'] ?? 'Daftar Tabel Publikasi',
            'urutan'             => $validated['urutan'] ?? $pub->urutan,
            'is_active'          => $request->boolean('is_active', false),
        ]);

        return redirect()->route('admin.publikasi.index')
            ->with('success', "Publikasi \"{$pub->judul}\" berhasil diperbarui.");
    }

    public function destroyPublikasi($id)
    {
        $pub = Publikasi::findOrFail($id);
        $this->deleteCoverImage($pub->cover_image);
        PublikasiTabel::where('publikasi_slug', $pub->slug)->delete();
        $pub->delete();

        return redirect()->route('admin.publikasi.index')
            ->with('success', 'Publikasi beserta daftar tabelnya berhasil dihapus.');
    }

    public function storeTabel(Request $request)
    {
        PublikasiTabel::ensureDataColumns();

        $validated = $request->validate([
            'publikasi_slug'   => 'required|string|exists:publikasis,slug',
            'nomor_tabel'      => 'nullable|string|max:40',
            'judul'            => 'required|string|max:255',
            'halaman'          => 'nullable|string|max:40',
            'link_url'         => 'nullable|string|max:500',
            'tahun_data'       => 'nullable|string|max:120',
            'metode_kompilasi' => 'nullable|string|max:60',
            'wajib_dda'        => 'nullable|string|max:10',
            'entri_simdasi'    => 'nullable|string|max:10',
            'keterangan'       => 'nullable|string|max:1000',
            'kondisi'          => 'nullable|string|max:255',
            'urutan'           => 'nullable|integer|min:0',
        ]);

        PublikasiTabel::create([
            'publikasi_slug'   => $validated['publikasi_slug'],
            'nomor_tabel'      => $validated['nomor_tabel'] ?? null,
            'judul'            => $validated['judul'],
            'halaman'          => $validated['halaman'] ?? null,
            'sudah_muncul'     => $request->boolean('sudah_muncul', false),
            'link_url'         => $validated['link_url'] ?? null,
            'tahun_data'       => $validated['tahun_data'] ?? null,
            'metode_kompilasi' => $validated['metode_kompilasi'] ?? null,
            'wajib_dda'        => $validated['wajib_dda'] ?? null,
            'entri_simdasi'    => $validated['entri_simdasi'] ?? null,
            'keterangan'       => $validated['keterangan'] ?? null,
            'kondisi'          => $validated['kondisi'] ?? null,
            'urutan'           => $validated['urutan'] ?? 0,
        ]);

        return redirect()->route('admin.publikasi.index', ['tab' => 'tabel'])
            ->with('success', 'Tabel dinamis berhasil ditambahkan.');
    }

    public function updateTabel(Request $request, $id)
    {
        PublikasiTabel::ensureDataColumns();
        $tabel = PublikasiTabel::findOrFail($id);

        $validated = $request->validate([
            'publikasi_slug'   => 'required|string|exists:publikasis,slug',
            'nomor_tabel'      => 'nullable|string|max:40',
            'judul'            => 'required|string|max:255',
            'halaman'          => 'nullable|string|max:40',
            'link_url'         => 'nullable|string|max:500',
            'tahun_data'       => 'nullable|string|max:120',
            'metode_kompilasi' => 'nullable|string|max:60',
            'wajib_dda'        => 'nullable|string|max:10',
            'entri_simdasi'    => 'nullable|string|max:10',
            'keterangan'       => 'nullable|string|max:1000',
            'kondisi'          => 'nullable|string|max:255',
            'urutan'           => 'nullable|integer|min:0',
        ]);

        $tabel->update([
            'publikasi_slug'   => $validated['publikasi_slug'],
            'nomor_tabel'      => $validated['nomor_tabel'] ?? null,
            'judul'            => $validated['judul'],
            'halaman'          => $validated['halaman'] ?? null,
            'sudah_muncul'     => $request->boolean('sudah_muncul', false),
            'link_url'         => $validated['link_url'] ?? null,
            'tahun_data'       => $validated['tahun_data'] ?? null,
            'metode_kompilasi' => $validated['metode_kompilasi'] ?? null,
            'wajib_dda'        => $validated['wajib_dda'] ?? null,
            'entri_simdasi'    => $validated['entri_simdasi'] ?? null,
            'keterangan'       => $validated['keterangan'] ?? null,
            'kondisi'          => $validated['kondisi'] ?? null,
            'urutan'           => $validated['urutan'] ?? $tabel->urutan,
        ]);

        return redirect()->route('admin.publikasi.index', ['tab' => 'tabel'])
            ->with('success', 'Tabel dinamis berhasil diperbarui.');
    }

    public function bulkEditTabel(Request $request)
    {
        Publikasi::ensureCoverColumn();
        PublikasiTabel::ensureDataColumns();
        Publikasi::seedDefaultsIfEmpty();
        PublikasiTabel::seedDefaultsIfEmpty();

        $publikasis   = Publikasi::orderBy('urutan')->orderBy('id')->get();
        $selectedSlug = (string) $request->query('slug', $publikasis->first()->slug ?? 'dda');
        if ($publikasis->isNotEmpty() && !$publikasis->contains('slug', $selectedSlug)) {
            $selectedSlug = $publikasis->first()->slug;
        }

        $tabels = PublikasiTabel::where('publikasi_slug', $selectedSlug)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $rowsData = $tabels->map(fn($t) => [
            'id'               => $t->id,
            'nomor_tabel'      => $t->nomor_tabel ?? '',
            'judul'            => $t->judul ?? '',
            'sudah_label'      => $t->sudah_muncul ? 'Sudah' : 'Belum',
            'tahun_data'       => $t->tahun_data ?? '',
            'metode_kompilasi' => $t->metode_kompilasi ?? '',
            'wajib_dda'        => $t->wajib_dda ?? '',
            'entri_simdasi'    => $t->entri_simdasi ?? '',
            'keterangan'       => $t->keterangan ?? '',
            'kondisi'          => $t->kondisi ?? '',
            'link_url'         => $t->link_url ?? '',
        ])->values()->all();

        return view('admin.publikasi.tabel-bulk-edit', [
            'publikasis'   => $publikasis,
            'selectedSlug' => $selectedSlug,
            'rowsData'     => $rowsData,
        ]);
    }

    public function bulkSaveTabel(Request $request)
    {
        PublikasiTabel::ensureDataColumns();

        $validated = $request->validate([
            'publikasi_slug' => 'required|string|exists:publikasis,slug',
            'rows_json'      => 'required|string',
        ]);

        $decoded = json_decode($validated['rows_json'], true);
        if (!is_array($decoded)) {
            return back()->withErrors(['rows_json' => 'Format data tabel tidak valid.']);
        }

        $slug    = $validated['publikasi_slug'];
        $keptIds = [];
        $order   = 1;

        foreach ($decoded as $row) {
            $judul = trim((string) ($row['judul'] ?? ''));
            if ($judul === '') {
                continue;
            }

            $sudahRaw    = strtolower(trim((string) ($row['sudah_label'] ?? '')));
            $sudahMuncul = in_array($sudahRaw, ['sudah', 'ya', 'yes', '1', 'true', 'v', 'ada'], true);

            $payload = [
                'publikasi_slug'   => $slug,
                'nomor_tabel'      => trim((string) ($row['nomor_tabel'] ?? '')) ?: null,
                'judul'            => mb_substr($judul, 0, 255),
                'sudah_muncul'     => $sudahMuncul,
                'tahun_data'       => mb_substr(trim((string) ($row['tahun_data'] ?? '')), 0, 120) ?: null,
                'metode_kompilasi' => mb_substr(trim((string) ($row['metode_kompilasi'] ?? '')), 0, 60) ?: null,
                'wajib_dda'        => mb_substr(trim((string) ($row['wajib_dda'] ?? '')), 0, 10) ?: null,
                'entri_simdasi'    => mb_substr(trim((string) ($row['entri_simdasi'] ?? '')), 0, 10) ?: null,
                'keterangan'       => trim((string) ($row['keterangan'] ?? '')) ?: null,
                'kondisi'          => mb_substr(trim((string) ($row['kondisi'] ?? '')), 0, 255) ?: null,
                'link_url'         => mb_substr(trim((string) ($row['link_url'] ?? '')), 0, 500) ?: null,
                'urutan'           => $order++,
            ];

            $existingId = !empty($row['id']) ? (int) $row['id'] : null;
            if ($existingId) {
                $existing = PublikasiTabel::where('id', $existingId)->where('publikasi_slug', $slug)->first();
                if ($existing) {
                    $existing->update($payload);
                    $keptIds[] = $existing->id;
                    continue;
                }
            }

            $created = PublikasiTabel::create($payload);
            $keptIds[] = $created->id;
        }

        PublikasiTabel::where('publikasi_slug', $slug)
            ->when(!empty($keptIds), fn($q) => $q->whereNotIn('id', $keptIds))
            ->delete();

        return redirect()->route('admin.publikasi.tabel.bulk_edit', ['slug' => $slug])
            ->with('success', 'Seluruh daftar tabel dinamis berhasil disimpan.');
    }

    public function editTabelMatrix($id)
    {
        PublikasiTabel::ensureDataColumns();
        $tabel = PublikasiTabel::findOrFail($id);

        $defaultKecamatan = [
            'Satar Mese',
            'Satar Mese Barat',
            'Satar Mese Utara',
            'Langke Rembong',
            'Ruteng',
            'Wae Rii',
            'Lelak',
            'Rahong Utara',
            'Cibal',
            'Cibal Barat',
            'Reok',
            'Reok Barat',
            'Kab. Manggarai',
        ];

        $matrixData = $tabel->data_json;
        if (!is_array($matrixData) || empty($matrixData['columns']) || empty($matrixData['rows'])) {
            $matrixData = [
                'row_header' => 'Kecamatan di Kabupaten Manggarai',
                'sub_header' => 'Tahun',
                'columns'    => ['Kolom 1', 'Kolom 2', 'Kolom 3', 'Kolom 4'],
                'rows'       => array_map(fn($name) => [
                    'label' => $name,
                    'cells' => ['', '', '', ''],
                ], $defaultKecamatan),
            ];
        }

        return view('admin.publikasi.tabel-edit', [
            'tabel'      => $tabel,
            'tahunData'  => $tabel->tahun_data ?: date('Y'),
            'matrixData' => $matrixData,
        ]);
    }

    public function saveTabelMatrix(Request $request, $id)
    {
        PublikasiTabel::ensureDataColumns();
        $tabel = PublikasiTabel::findOrFail($id);

        $validated = $request->validate([
            'tahun_data'  => 'nullable|string|max:20',
            'matrix_json' => 'required|string',
        ]);

        $decoded = json_decode($validated['matrix_json'], true);
        if (!is_array($decoded) || !isset($decoded['columns'], $decoded['rows']) || !is_array($decoded['columns']) || !is_array($decoded['rows'])) {
            return back()->withErrors(['matrix_json' => 'Format data tabel tidak valid.']);
        }

        $cleanColumns = array_values(array_map(fn($c) => (string) $c, $decoded['columns']));
        $colCount     = count($cleanColumns);
        $cleanRows    = [];

        foreach ($decoded['rows'] as $row) {
            $cells = is_array($row['cells'] ?? null) ? array_values($row['cells']) : [];
            while (count($cells) < $colCount) {
                $cells[] = '';
            }
            $cleanRows[] = [
                'label' => (string) ($row['label'] ?? ''),
                'cells' => array_slice(array_map(fn($v) => (string) $v, $cells), 0, $colCount),
            ];
        }

        $tabel->update([
            'tahun_data' => $validated['tahun_data'] ?: null,
            'data_json'  => [
                'row_header' => (string) ($decoded['row_header'] ?? 'Kecamatan di Kabupaten Manggarai'),
                'sub_header' => (string) ($decoded['sub_header'] ?? 'Tahun'),
                'columns'    => $cleanColumns,
                'rows'       => $cleanRows,
            ],
        ]);

        return redirect()->route('admin.publikasi.tabel.edit', $tabel->id)
            ->with('success', 'Data tabel dinamis berhasil disimpan.');
    }

    public function clearTabelMatrix($id)
    {
        PublikasiTabel::ensureDataColumns();
        $tabel = PublikasiTabel::findOrFail($id);
        $tabel->update([
            'data_json' => null,
        ]);

        return redirect()->route('admin.publikasi.tabel.edit', $tabel->id)
            ->with('success', 'Isi data tabel dinamis berhasil dikosongkan.');
    }

    public function destroyTabel($id)
    {
        $tabel = PublikasiTabel::findOrFail($id);
        $tabel->delete();

        return redirect()->route('admin.publikasi.index', ['tab' => 'tabel'])
            ->with('success', 'Tabel dinamis berhasil dihapus.');
    }
}
