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
        Publikasi::seedDefaultsIfEmpty();
        PublikasiTabel::seedDefaultsIfEmpty();

        $publikasis = Publikasi::withCount('tabels')->orderBy('urutan')->orderBy('id')->get();
        $tabels     = PublikasiTabel::orderBy('publikasi_slug')->orderBy('urutan')->orderBy('id')->get();

        return view('admin.publikasi.index', [
            'publikasis' => $publikasis,
            'tabels'     => $tabels,
        ]);
    }

    public function storePublikasi(Request $request)
    {
        $validated = $request->validate([
            'kategori'           => 'required|string|max:40',
            'katalog'            => 'nullable|string|max:80',
            'judul'              => 'required|string|max:255',
            'sub_judul'          => 'nullable|string|max:255',
            'tanggal_rilis'      => 'nullable|string|max:60',
            'deskripsi'          => 'nullable|string|max:2000',
            'daftar_tabel_label' => 'nullable|string|max:120',
            'urutan'             => 'nullable|integer|min:0',
        ]);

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
        $pub = Publikasi::findOrFail($id);

        $validated = $request->validate([
            'kategori'           => 'required|string|max:40',
            'katalog'            => 'nullable|string|max:80',
            'judul'              => 'required|string|max:255',
            'sub_judul'          => 'nullable|string|max:255',
            'tanggal_rilis'      => 'nullable|string|max:60',
            'deskripsi'          => 'nullable|string|max:2000',
            'daftar_tabel_label' => 'nullable|string|max:120',
            'urutan'             => 'nullable|integer|min:0',
        ]);

        $pub->update([
            'kategori'           => strtolower($validated['kategori']),
            'katalog'            => $validated['katalog'] ?? null,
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
