<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    public function index()
    {
        return view('frontend.pengaduan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis'     => 'required|in:pengaduan,aspirasi',
            'nama'      => 'nullable|string|max:120',
            'kontak'    => 'nullable|string|max:100',
            'is_anonim' => 'nullable|boolean',
            'judul'     => 'required|string|max:255',
            'isi'       => 'required|string|max:5000',
        ]);

        $isAnonim = $request->boolean('is_anonim');
        $prefix   = $validated['jenis'] === 'aspirasi' ? 'ASP' : 'WBS';
        $kode     = $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        Pengaduan::create([
            'kode_tiket' => $kode,
            'jenis'      => $validated['jenis'],
            'nama'       => $isAnonim ? 'Anonim' : ($validated['nama'] ?: 'Masyarakat'),
            'kontak'     => $isAnonim ? null : ($validated['kontak'] ?? null),
            'is_anonim'  => $isAnonim,
            'judul'      => $validated['judul'],
            'isi'        => $validated['isi'],
            'status'     => 'diterima',
        ]);

        $label = $validated['jenis'] === 'aspirasi' ? 'Aspirasi' : 'Pengaduan';

        return redirect()->route('pengaduan')
            ->with('wbs_success', "{$label} Anda berhasil dikirim dengan nomor tiket {$kode}. Terima kasih atas partisipasi Anda.");
    }
}
