<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    public const MATERI_LIST = [
        'Fraud',
        'Kepegawaian',
        'Layanan Statistik',
        'Pelayanan Umum',
    ];

    public function index()
    {
        return view('frontend.pengaduan', [
            'materiList' => self::MATERI_LIST,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis'            => 'required|in:pengaduan,aspirasi',
            'nama'             => 'nullable|string|max:120',
            'email'            => 'nullable|email|max:120',
            'kirim_email'      => 'nullable|boolean',
            'no_telepon'       => 'nullable|string|max:50',
            'alamat_pelapor'   => 'nullable|string|max:255',
            'materi_pengaduan' => 'nullable|string|max:80',
            'tanggal_kejadian' => 'nullable|date',
            'terlapor'         => 'nullable|string|max:150',
            'judul'            => 'nullable|string|max:255',
            'isi'              => 'required|string|max:5000',
        ]);

        $prefix = $validated['jenis'] === 'aspirasi' ? 'ASP' : 'WBS';
        $kode   = $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        $materi = $validated['materi_pengaduan'] ?? null;
        $judul  = ($validated['judul'] ?? null)
            ?: ($materi
                ? ($validated['jenis'] === 'aspirasi' ? 'Aspirasi: ' : 'Pengaduan: ') . $materi
                : ($validated['jenis'] === 'aspirasi' ? 'Aspirasi Layanan' : 'Pengaduan Layanan'));

        Pengaduan::create([
            'kode_tiket'       => $kode,
            'jenis'            => $validated['jenis'],
            'nama'             => ($validated['nama'] ?? null) ?: 'Anonim',
            'email'            => $validated['email'] ?? null,
            'kirim_email'      => $request->boolean('kirim_email'),
            'no_telepon'       => $validated['no_telepon'] ?? null,
            'alamat_pelapor'   => $validated['alamat_pelapor'] ?? null,
            'materi_pengaduan' => $validated['materi_pengaduan'] ?? null,
            'tanggal_kejadian' => $validated['tanggal_kejadian'] ?? null,
            'terlapor'         => $validated['terlapor'] ?? null,
            'kontak'           => $validated['no_telepon'] ?? ($validated['email'] ?? null),
            'is_anonim'        => empty($validated['nama']),
            'judul'            => $judul,
            'isi'              => $validated['isi'],
            'status'           => 'diterima',
        ]);

        $label = $validated['jenis'] === 'aspirasi' ? 'Aspirasi' : 'Pengaduan';

        return redirect()->route('pengaduan')
            ->with('wbs_success', "{$label} Anda berhasil dikirim dengan nomor tiket {$kode}. Terima kasih atas partisipasi Anda.");
    }
}
