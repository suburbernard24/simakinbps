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
        $validated = $request->validate([
            'publikasi_slug' => 'required|string|exists:publikasis,slug',
            'judul'          => 'required|string|max:255',
            'halaman'        => 'nullable|string|max:40',
            'link_url'       => 'nullable|string|max:500',
            'urutan'         => 'nullable|integer|min:0',
        ]);

        PublikasiTabel::create([
            'publikasi_slug' => $validated['publikasi_slug'],
            'judul'          => $validated['judul'],
            'halaman'        => $validated['halaman'] ?? null,
            'sudah_muncul'   => $request->boolean('sudah_muncul', false),
            'link_url'       => $validated['link_url'] ?? null,
            'urutan'         => $validated['urutan'] ?? 0,
        ]);

        return redirect()->route('admin.publikasi.index', ['tab' => 'tabel'])
            ->with('success', 'Tabel dinamis berhasil ditambahkan.');
    }

    public function updateTabel(Request $request, $id)
    {
        $tabel = PublikasiTabel::findOrFail($id);

        $validated = $request->validate([
            'publikasi_slug' => 'required|string|exists:publikasis,slug',
            'judul'          => 'required|string|max:255',
            'halaman'        => 'nullable|string|max:40',
            'link_url'       => 'nullable|string|max:500',
            'urutan'         => 'nullable|integer|min:0',
        ]);

        $tabel->update([
            'publikasi_slug' => $validated['publikasi_slug'],
            'judul'          => $validated['judul'],
            'halaman'        => $validated['halaman'] ?? null,
            'sudah_muncul'   => $request->boolean('sudah_muncul', false),
            'link_url'       => $validated['link_url'] ?? null,
            'urutan'         => $validated['urutan'] ?? $tabel->urutan,
        ]);

        return redirect()->route('admin.publikasi.index', ['tab' => 'tabel'])
            ->with('success', 'Tabel dinamis berhasil diperbarui.');
    }

    public function destroyTabel($id)
    {
        $tabel = PublikasiTabel::findOrFail($id);
        $tabel->delete();

        return redirect()->route('admin.publikasi.index', ['tab' => 'tabel'])
            ->with('success', 'Tabel dinamis berhasil dihapus.');
    }
}
