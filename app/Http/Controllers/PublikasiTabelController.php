<?php

namespace App\Http\Controllers;

use App\Models\Publikasi;
use App\Models\PublikasiTabel;
use Illuminate\Http\Request;

class PublikasiTabelController extends Controller
{
    public function show(Request $request, ?string $kategori = null)
    {
        Publikasi::seedDefaultsIfEmpty();
        PublikasiTabel::ensureDataColumns();
        PublikasiTabel::seedDefaultsIfEmpty();

        $publikasiMap = Publikasi::where('is_active', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->pluck('judul', 'slug')
            ->toArray();

        if ($kategori !== null && !array_key_exists($kategori, $publikasiMap)) {
            abort(404);
        }

        $search = trim((string) $request->query('q', ''));
        $query  = PublikasiTabel::query()->orderBy('urutan')->orderBy('id');

        if ($kategori !== null) {
            $query->where('publikasi_slug', $kategori);
        } else {
            $query->whereIn('publikasi_slug', array_keys($publikasiMap));
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('nomor_tabel', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $tabels = $query->get();

        return view('frontend.publikasi-tabel', [
            'kategori'       => $kategori,
            'publikasiJudul' => $kategori ? $publikasiMap[$kategori] : 'Semua Tabel Dinamis Publikasi',
            'publikasiMap'   => $publikasiMap,
            'tabels'         => $tabels,
            'search'         => $search,
        ]);
    }
}
