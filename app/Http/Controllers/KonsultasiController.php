<?php

namespace App\Http\Controllers;

use App\Models\FrontendIndikator;
use App\Models\FrontendInfografis;
use App\Models\KonsultasiAnswer;
use App\Models\KonsultasiQuestion;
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
        if (!in_array($activeTab, ['publikasi', 'infografik', 'tabel', 'qna'], true)) {
            $activeTab = 'qna';
        }

        $search   = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $filter   = trim((string) $request->query('filter', 'terbaru'));

        $query = KonsultasiQuestion::withCount('answers');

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
                $query->orderByDesc('votes')->orderByDesc('views')->orderByDesc('created_at');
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
            'total'          => KonsultasiQuestion::count(),
            'terjawab'       => KonsultasiQuestion::where('is_resolved', true)->count(),
            'belum_terjawab' => KonsultasiQuestion::where('is_resolved', false)->count(),
            'total_jawaban'  => KonsultasiAnswer::count(),
        ];

        $infografisList = FrontendInfografis::where('is_active', true)->orderBy('urutan')->take(9)->get();
        $indikatorList  = FrontendIndikator::where('is_active', true)->orderBy('urutan')->get();

        return view('frontend.konsultasi', [
            'activeTab'      => $activeTab,
            'questions'      => $questions,
            'stats'          => $stats,
            'kategoriList'   => self::KATEGORI_LIST,
            'infografisList' => $infografisList,
            'indikatorList'  => $indikatorList,
            'search'         => $search,
            'kategori'       => $kategori,
            'filter'         => $filter,
        ]);
    }

    public function show($id)
    {
        $question = KonsultasiQuestion::with('answers')->findOrFail($id);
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

        $rules = [
            'isi' => 'required|string|max:5000',
        ];
        if (!auth()->check()) {
            $rules['penjawab_nama'] = 'required|string|max:120';
        }

        $validated = $request->validate($rules);

        KonsultasiAnswer::create([
            'question_id'   => $question->id,
            'user_id'       => auth()->id(),
            'penjawab_nama' => auth()->check() ? auth()->user()->name : $validated['penjawab_nama'],
            'penjawab_role' => auth()->check() ? 'Petugas BPS Manggarai' : 'Pengunjung',
            'isi'           => $validated['isi'],
        ]);

        return redirect()->route('konsultasi.show', $question->id)
            ->with('success', 'Jawaban Anda berhasil dikirim.');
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
