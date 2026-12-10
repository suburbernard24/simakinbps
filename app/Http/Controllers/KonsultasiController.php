<?php

namespace App\Http\Controllers;

use App\Models\FrontendIndikator;
use App\Models\KonsultasiAnswer;
use App\Models\KonsultasiQuestion;
use App\Models\Publikasi;
use App\Models\PublikasiTabel;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public const KATEGORI_LIST = [
        'Data & Publikasi',
        'Metodologi',
        'Romantik',
        'Mikrodata',
        'Umum',
    ];

    public function index(Request $request)
    {
        $activeTab = $request->query('tab', 'qna');
        if (!in_array($activeTab, ['cara-kerja', 'tabel', 'qna'], true)) {
            $activeTab = 'qna';
        }

        $search   = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $filter   = trim((string) $request->query('filter', 'terbaru'));

        $query = KonsultasiQuestion::with('answers')
            ->withCount('answers')
            ->where('is_published', true);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('isi', 'like', "%{$search}%")
                    ->orWhere('penanya_nama', 'like', "%{$search}%");
            });
        }

        if ($kategori !== '' && in_array($kategori, self::KATEGORI_LIST, true)) {
            $query->where('kategori', $kategori);
        }

        switch ($filter) {
            case 'populer':
                $query->orderByDesc('views')->orderByDesc('created_at');
                break;
            case 'terjawab':
                $query->where('is_resolved', true)->orderByDesc('created_at');
                break;
            case 'belum_terjawab':
                $query->where('is_resolved', false)->orderByDesc('created_at');
                break;
            default:
                $query->orderByDesc('created_at');
                break;
        }

        $questions = $query->paginate(10)->withQueryString();

        $stats = [
            'total'          => KonsultasiQuestion::where('is_published', true)->count(),
            'terjawab'       => KonsultasiQuestion::where('is_published', true)->where('is_resolved', true)->count(),
            'belum_terjawab' => KonsultasiQuestion::where('is_published', true)->where('is_resolved', false)->count(),
            'total_jawaban'  => KonsultasiAnswer::whereHas('question', fn ($q) => $q->where('is_published', true))->count(),
        ];

        Publikasi::seedDefaultsIfEmpty();
        PublikasiTabel::seedDefaultsIfEmpty();

        $indikatorList = FrontendIndikator::where('is_active', true)->orderBy('urutan')->get();
        $publikasiList = Publikasi::with('tabels')
            ->where('is_active', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $allFaqForSearch = KonsultasiQuestion::with('answers')
            ->where('is_published', true)
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($q) {
                $firstAns = $q->answers->first();
                return [
                    'id'          => $q->id,
                    'judul'       => $q->judul,
                    'isi'         => $q->isi,
                    'kategori'    => $q->kategori,
                    'tanggal'     => $q->created_at->translatedFormat('d M Y, H:i'),
                    'url'         => route('konsultasi.show', $q->id),
                    'is_resolved' => $q->is_resolved,
                    'jawaban'     => $firstAns ? $firstAns->isi : null,
                ];
            })
            ->values();

        $allPubForSearch = $publikasiList->map(function ($p) {
            return [
                'judul'     => $p->judul,
                'sub_judul' => $p->sub_judul,
                'katalog'   => $p->katalog,
                'deskripsi' => $p->deskripsi,
                'url'       => route('publikasi.tabel', $p->slug),
                'tabels'    => $p->tabels->pluck('judul')->values()->all(),
            ];
        })->values();

        return view('frontend.konsultasi', [
            'activeTab'       => $activeTab,
            'questions'       => $questions,
            'stats'           => $stats,
            'kategoriList'    => self::KATEGORI_LIST,
            'indikatorList'   => $indikatorList,
            'publikasiList'   => $publikasiList,
            'allFaqForSearch' => $allFaqForSearch,
            'allPubForSearch' => $allPubForSearch,
            'search'          => $search,
            'kategori'        => $kategori,
            'filter'          => $filter,
        ]);
    }

    public function show($id)
    {
        $question = KonsultasiQuestion::with('answers')->findOrFail($id);
        if (!$question->is_published && !auth()->check()) {
            abort(404);
        }
        $question->increment('views');

        return view('frontend.konsultasi-show', [
            'question' => $question,
        ]);
    }

    public function storeQuestion(Request $request)
    {
        $validated = $request->validate([
            'judul'            => 'required|string|max:255',
            'isi'              => 'required|string|max:5000',
            'kategori'         => 'required|string|in:' . implode(',', self::KATEGORI_LIST),
            'penanya_nama'     => 'required|string|max:120',
            'penanya_instansi' => 'nullable|string|max:150',
            'penanya_kontak'   => 'nullable|string|max:60',
        ]);

        $question = KonsultasiQuestion::create($validated);

        return redirect()->route('konsultasi.show', $question->id)
            ->with('success', 'Pertanyaan Anda berhasil dipublikasikan di forum konsultasi.');
    }

    public function storeAnswer(Request $request, $id)
    {
        $question = KonsultasiQuestion::findOrFail($id);

        $validated = $request->validate([
            'isi' => 'required|string|max:5000',
        ]);

        $answer = KonsultasiAnswer::create([
            'question_id'   => $question->id,
            'user_id'       => auth()->id(),
            'penjawab_nama' => auth()->user()->name,
            'penjawab_role' => 'Admin / Petugas BPS Manggarai',
            'isi'           => $validated['isi'],
            'is_accepted'   => !$question->is_resolved,
        ]);

        if (!$question->is_resolved) {
            $question->update(['is_resolved' => true]);
        }

        return redirect()->route('konsultasi.show', $question->id)
            ->with('success', 'Jawaban resmi berhasil dipublikasikan.');
    }

    public function adminIndex(Request $request)
    {
        $status = $request->query('status', 'all');
        $query  = KonsultasiQuestion::with('answers');

        if ($status === 'pending') {
            $query->where('is_resolved', false);
        } elseif ($status === 'resolved') {
            $query->where('is_resolved', true);
        }

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('judul', 'like', "%{$s}%")
                  ->orWhere('isi', 'like', "%{$s}%")
                  ->orWhere('penanya_nama', 'like', "%{$s}%");
            });
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('published')) {
            $query->where('is_published', $request->published === '1');
        }

        $sortBy = $request->input('sort_by');
        $sortDir = strtolower((string) $request->input('sort_direction', ''));
        if (!in_array($sortDir, ['asc', 'desc'], true)) {
            $sortBy = null;
        }

        match ($sortBy) {
            'judul'     => $query->orderBy('judul', $sortDir),
            'penanya'   => $query->orderBy('penanya_nama', $sortDir),
            'status'    => $query->orderBy('is_resolved', $sortDir),
            'published' => $query->orderBy('is_published', $sortDir),
            default     => $query->orderBy('is_resolved')->orderByDesc('created_at'),
        };

        $questions = $query->paginate(15)->withQueryString();

        return view('admin.konsultasi.index', [
            'questions'    => $questions,
            'status'       => $status,
            'kategoriList' => self::KATEGORI_LIST,
            'sortBy'       => $sortBy,
            'sortDir'      => $sortDir,
            'stats'        => [
                'total'    => KonsultasiQuestion::count(),
                'pending'  => KonsultasiQuestion::where('is_resolved', false)->count(),
                'resolved' => KonsultasiQuestion::where('is_resolved', true)->count(),
            ],
        ]);
    }

    public function adminAnswer(Request $request, $id)
    {
        $question  = KonsultasiQuestion::findOrFail($id);
        $validated = $request->validate([
            'isi' => 'required|string|max:5000',
        ]);

        KonsultasiAnswer::where('question_id', $question->id)->update(['is_accepted' => false]);

        KonsultasiAnswer::create([
            'question_id'   => $question->id,
            'user_id'       => auth()->id(),
            'penjawab_nama' => auth()->user()->name,
            'penjawab_role' => 'Admin / Petugas BPS Manggarai',
            'isi'           => $validated['isi'],
            'is_accepted'   => true,
        ]);

        $question->update(['is_resolved' => true]);

        return redirect()->route('admin.konsultasi.index')
            ->with('success', "Pertanyaan \"{$question->judul}\" berhasil dijawab.");
    }

    public function adminTogglePublish($id)
    {
        $question = KonsultasiQuestion::findOrFail($id);
        $question->update(['is_published' => !$question->is_published]);

        $statusLabel = $question->is_published ? 'ditampilkan di forum publik' : 'disembunyikan dari forum publik';

        return redirect()->route('admin.konsultasi.index')
            ->with('success', "Pertanyaan \"{$question->judul}\" sekarang {$statusLabel}.");
    }

    public function adminDestroy($id)
    {
        $question = KonsultasiQuestion::findOrFail($id);
        $question->delete();

        return redirect()->route('admin.konsultasi.index')
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }

    public function voteQuestion(Request $request, $id)
    {
        $question  = KonsultasiQuestion::findOrFail($id);
        $direction = $request->input('direction', 'up');
        $sessionKey = "voted_question_{$question->id}";

        if (!$request->session()->has($sessionKey)) {
            $delta = $direction === 'down' ? -1 : 1;
            $question->increment('votes', $delta);
            $request->session()->put($sessionKey, $direction);
        }

        return back();
    }

    public function voteAnswer(Request $request, $id)
    {
        $answer     = KonsultasiAnswer::findOrFail($id);
        $direction  = $request->input('direction', 'up');
        $sessionKey = "voted_answer_{$answer->id}";

        if (!$request->session()->has($sessionKey)) {
            $delta = $direction === 'down' ? -1 : 1;
            $answer->increment('votes', $delta);
            $request->session()->put($sessionKey, $direction);
        }

        return back();
    }

    public function acceptAnswer($id)
    {
        $answer = KonsultasiAnswer::with('question')->findOrFail($id);

        KonsultasiAnswer::where('question_id', $answer->question_id)
            ->update(['is_accepted' => false]);

        $answer->update(['is_accepted' => true]);
        $answer->question->update(['is_resolved' => true]);

        return redirect()->route('konsultasi.show', $answer->question_id)
            ->with('success', 'Jawaban ditandai sebagai jawaban terbaik.');
    }
}
