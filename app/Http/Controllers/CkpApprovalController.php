<?php

namespace App\Http\Controllers;

use App\Models\CkpApproval;
use App\Models\Team;
use App\Models\User;
use App\Services\CkpApprovalService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CkpApprovalController extends Controller
{
    /**
     * Ajukan persetujuan CKP-T atau CKP-R oleh Pegawai / Ketua Tim.
     */
    public function submit(Request $request)
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            abort(403, 'Administrator tidak mengajukan CKP.');
        }

        $validated = $request->validate([
            'jenis_dokumen' => 'required|in:CKP-T,CKP-R',
            'tahun'         => 'required|integer|min:2020|max:2100',
            'bulan'         => 'required|integer|min:1|max:12',
            'user_id'       => 'nullable|integer|exists:users,id',
            'action'        => 'nullable|string',
        ]);

        // Jika Kepala BPS menekan Approve / Unapprove dari Rekapan CKP
        if ($user->isKepala() && !empty($validated['user_id'])) {
            $targetUser = User::findOrFail($validated['user_id']);
            $tahun = (int) $validated['tahun'];
            $bulan = (int) $validated['bulan'];

            if (($validated['action'] ?? '') === 'unapprove') {
                CkpApproval::where('user_id', $targetUser->id)
                    ->where('tahun', $tahun)
                    ->where('bulan', $bulan)
                    ->update(['status' => 'perlu_perbaikan']);

                return redirect()->back()->with('success', "Persetujuan CKP {$targetUser->name} berhasil dibatalkan (Unapprove).");
            }

            foreach ([CkpApproval::JENIS_CKP_T, CkpApproval::JENIS_CKP_R] as $jenis) {
                $doc = CkpApprovalService::submit($targetUser, $jenis, $tahun, $bulan, $targetUser);
                CkpApprovalService::approve($doc, $user);
            }

            return redirect()->back()->with('success', "CKP-T & CKP-R milik {$targetUser->name} berhasil disetujui.");
        }

        CkpApprovalService::submit(
            $user,
            $validated['jenis_dokumen'],
            (int) $validated['tahun'],
            (int) $validated['bulan'],
            $user
        );

        $daftarBulan = $this->getDaftarBulan();
        $namaBulan = $daftarBulan[(int) $validated['bulan']] ?? $validated['bulan'];

        return redirect()->back()->with(
            'success',
            "Pengajuan persetujuan {$validated['jenis_dokumen']} periode {$namaBulan} {$validated['tahun']} berhasil dikirim ke Kepala BPS."
        );
    }

    /**
     * Submenu Persetujuan CKP (Kepala BPS).
     */
    public function index(Request $request)
    {
        // Sinkronisasi validitas data disetujui/menunggu terbaru
        CkpApproval::with('pegawai')
            ->whereIn('status', [CkpApproval::STATUS_DISETUJUI, CkpApproval::STATUS_MENUNGGU])
            ->get()
            ->each(fn ($a) => CkpApprovalService::syncValidity($a));

        $query = $this->buildApprovalQuery($request, false);

        // Sorting whitelist
        $sortBy = $request->input('sort_by');
        $sortDir = strtolower((string) $request->input('sort_direction', ''));
        if (!in_array($sortDir, ['asc', 'desc'], true)) {
            $sortBy = null;
        }

        $this->applySorting($query, $sortBy, $sortDir, false);

        $approvals = $query->paginate(15)->withQueryString();

        $summary = [
            'menunggu'        => CkpApproval::where('status', CkpApproval::STATUS_MENUNGGU)->count(),
            'perlu_perbaikan' => CkpApproval::where('status', CkpApproval::STATUS_PERLU_PERBAIKAN)->count(),
            'disetujui'       => CkpApproval::where('status', CkpApproval::STATUS_DISETUJUI)->where('is_valid', true)->count(),
            'tidak_berlaku'   => CkpApproval::where('status', CkpApproval::STATUS_TIDAK_BERLAKU)->count(),
        ];

        $daftarTahun = $this->getDaftarTahun();
        $daftarBulan = $this->getDaftarBulan();
        $daftarTim = Team::where('is_active', true)->orderBy('nama_tim')->pluck('nama_tim')->unique()->values();
        $daftarJabatan = User::where('is_active', true)->whereNotIn('role', ['admin', 'kepala_bps'])
            ->whereNotNull('jabatan')->where('jabatan', '!=', '')
            ->distinct()->orderBy('jabatan')->pluck('jabatan');

        return view('ckp.approval.index', compact(
            'approvals',
            'summary',
            'daftarTahun',
            'daftarBulan',
            'daftarTim',
            'daftarJabatan',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Submenu Rekap CKP Disetujui (Kepala BPS).
     */
    public function rekap(Request $request)
    {
        CkpApproval::with('pegawai')
            ->where('status', CkpApproval::STATUS_DISETUJUI)
            ->get()
            ->each(fn ($a) => CkpApprovalService::syncValidity($a));

        $query = $this->buildApprovalQuery($request, true);

        $sortBy = $request->input('sort_by');
        $sortDir = strtolower((string) $request->input('sort_direction', ''));
        if (!in_array($sortDir, ['asc', 'desc'], true)) {
            $sortBy = null;
        }

        $this->applySorting($query, $sortBy, $sortDir, true);

        $approvals = $query->paginate(15)->withQueryString();

        $daftarTahun = $this->getDaftarTahun();
        $daftarBulan = $this->getDaftarBulan();
        $daftarTim = Team::where('is_active', true)->orderBy('nama_tim')->pluck('nama_tim')->unique()->values();
        $daftarJabatan = User::where('is_active', true)->whereNotIn('role', ['admin', 'kepala_bps'])
            ->whereNotNull('jabatan')->where('jabatan', '!=', '')
            ->distinct()->orderBy('jabatan')->pluck('jabatan');

        return view('ckp.approval.rekap', compact(
            'approvals',
            'daftarTahun',
            'daftarBulan',
            'daftarTim',
            'daftarJabatan',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Approve dokumen CKP oleh Kepala BPS.
     */
    public function approve($id)
    {
        $kepala = Auth::user();
        $approval = CkpApproval::with('pegawai')->findOrFail($id);

        try {
            CkpApprovalService::approve($approval, $kepala);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with(
            'success',
            "Dokumen {$approval->jenis_dokumen} milik {$approval->pegawai->name} berhasil disetujui dan QR Code verifikasi telah diterbitkan."
        );
    }

    /**
     * Kembalikan dokumen untuk perbaikan oleh Kepala BPS.
     */
    public function returnForRevision(Request $request, $id)
    {
        $kepala = Auth::user();
        $approval = CkpApproval::with('pegawai')->findOrFail($id);

        $request->validate([
            'catatan_perbaikan' => 'required|string|max:1000',
        ], [
            'catatan_perbaikan.required' => 'Catatan perbaikan wajib diisi saat mengembalikan dokumen.',
        ]);

        CkpApprovalService::returnForRevision($approval, $kepala, $request->catatan_perbaikan);

        return redirect()->back()->with(
            'success',
            "Dokumen {$approval->jenis_dokumen} milik {$approval->pegawai->name} dikembalikan untuk perbaikan."
        );
    }

    /**
     * Hapus data Rekap CKP Disetujui oleh Kepala BPS.
     */
    public function destroy($id)
    {
        $kepala = Auth::user();
        if (!$kepala->isKepala()) {
            abort(403, 'Hanya Kepala BPS yang berwenang menghapus data Rekap CKP Disetujui.');
        }

        $approval = CkpApproval::with('pegawai')->findOrFail($id);
        $jenis = $approval->jenis_dokumen;
        $nama = $approval->pegawai?->name ?? 'Pegawai';
        $approval->delete();

        return redirect()->back()->with(
            'success',
            "Data persetujuan {$jenis} milik {$nama} berhasil dihapus dari Rekap CKP Disetujui."
        );
    }

    /**
     * Halaman Verifikasi QR Code Publik (Tanpa Login).
     */
    public function verify(string $token)
    {
        $approval = CkpApproval::with(['pegawai.tim', 'approver'])
            ->where('verification_token', $token)
            ->first();

        if ($approval) {
            $approval = CkpApprovalService::syncValidity($approval);
        }

        $verifyState = 'not_found';
        if ($approval) {
            if ($approval->status === CkpApproval::STATUS_DISETUJUI && $approval->is_valid) {
                $verifyState = 'valid';
            } elseif ($approval->status === CkpApproval::STATUS_TIDAK_BERLAKU || !$approval->is_valid) {
                $verifyState = 'invalidated';
            } else {
                $verifyState = 'unapproved';
            }
        }

        $pegawai = $approval?->pegawai;
        $timKerja = $approval?->tim_kerja_snapshot ?: ($pegawai ? $pegawai->getTimKerjaLabelForYear($approval->tahun) : '-');
        $maskedEmail = $pegawai ? CkpApprovalService::maskEmail($pegawai->email) : '-';
        $maskedPhone = $pegawai ? CkpApprovalService::maskPhone($pegawai->no_hp ?: $pegawai->no_whatsapp) : '-';
        $daftarBulan = $this->getDaftarBulan();

        return view('ckp.verify', compact(
            'approval',
            'verifyState',
            'pegawai',
            'timKerja',
            'maskedEmail',
            'maskedPhone',
            'daftarBulan'
        ));
    }

    private function buildApprovalQuery(Request $request, bool $approvedOnly)
    {
        $query = CkpApproval::query()
            ->select('ckp_approvals.*')
            ->join('users', 'users.id', '=', 'ckp_approvals.user_id')
            ->with(['pegawai.tim', 'approver', 'logs.actor']);

        if ($approvedOnly) {
            $query->where('ckp_approvals.status', CkpApproval::STATUS_DISETUJUI)
                  ->where('ckp_approvals.is_valid', true);
        }

        if ($request->filled('tahun')) {
            $query->where('ckp_approvals.tahun', (int) $request->tahun);
        }

        if ($request->filled('bulan')) {
            $query->where('ckp_approvals.bulan', (int) $request->bulan);
        }

        if ($request->filled('tim_kerja')) {
            $tim = trim((string) $request->tim_kerja);
            $query->where('ckp_approvals.tim_kerja_snapshot', 'like', "%{$tim}%");
        }

        if ($request->filled('jabatan')) {
            $query->where('users.jabatan', $request->jabatan);
        }

        if ($request->filled('jenis_dokumen')) {
            $query->where('ckp_approvals.jenis_dokumen', $request->jenis_dokumen);
        }

        if ($request->filled('status') && !$approvedOnly) {
            $query->where('ckp_approvals.status', $request->status);
        }

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('users.name', 'like', "%{$s}%")
                  ->orWhere('users.nip', 'like', "%{$s}%")
                  ->orWhere('users.jabatan', 'like', "%{$s}%")
                  ->orWhere('ckp_approvals.tim_kerja_snapshot', 'like', "%{$s}%");
            });
        }

        if ($request->filled('nip')) {
            $nip = trim((string) $request->nip);
            $query->where('users.nip', 'like', "%{$nip}%");
        }

        if ($request->filled('pejabat')) {
            $pej = trim((string) $request->pejabat);
            $query->where('ckp_approvals.approver_name', 'like', "%{$pej}%");
        }

        if ($request->filled('start_date')) {
            $dateCol = $approvedOnly ? 'ckp_approvals.approved_at' : 'ckp_approvals.submitted_at';
            $query->whereDate($dateCol, '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $dateCol = $approvedOnly ? 'ckp_approvals.approved_at' : 'ckp_approvals.submitted_at';
            $query->whereDate($dateCol, '<=', $request->end_date);
        }

        return $query;
    }

    private function applySorting($query, ?string $sortBy, string $sortDir, bool $approvedOnly): void
    {
        if (!$sortBy || !in_array($sortDir, ['asc', 'desc'], true)) {
            if ($approvedOnly) {
                $query->orderByDesc('ckp_approvals.approved_at')->orderByDesc('ckp_approvals.id');
            } else {
                $query->orderByRaw("CASE ckp_approvals.status WHEN 'menunggu_persetujuan' THEN 1 WHEN 'perlu_perbaikan' THEN 2 WHEN 'tidak_berlaku' THEN 3 WHEN 'disetujui' THEN 4 ELSE 5 END")
                      ->orderByDesc('ckp_approvals.submitted_at')
                      ->orderByDesc('ckp_approvals.id');
            }
            return;
        }

        switch ($sortBy) {
            case 'nama':
                $query->orderBy('users.name', $sortDir);
                break;
            case 'nip':
                $query->orderByRaw("COALESCE(users.nip, '') {$sortDir}");
                break;
            case 'jabatan':
                $query->orderBy('users.jabatan', $sortDir);
                break;
            case 'tim_kerja':
                $query->orderBy('ckp_approvals.tim_kerja_snapshot', $sortDir);
                break;
            case 'periode':
                $query->orderBy('ckp_approvals.tahun', $sortDir)->orderBy('ckp_approvals.bulan', $sortDir);
                break;
            case 'jenis_dokumen':
                $query->orderBy('ckp_approvals.jenis_dokumen', $sortDir);
                break;
            case 'submitted_at':
                $query->orderBy('ckp_approvals.submitted_at', $sortDir);
                break;
            case 'approved_at':
                $query->orderBy('ckp_approvals.approved_at', $sortDir);
                break;
            case 'pejabat':
                $query->orderBy('ckp_approvals.approver_name', $sortDir);
                break;
            case 'status':
                $query->orderByRaw("CASE ckp_approvals.status WHEN 'menunggu_persetujuan' THEN 1 WHEN 'perlu_perbaikan' THEN 2 WHEN 'disetujui' THEN 3 WHEN 'tidak_berlaku' THEN 4 ELSE 5 END {$sortDir}");
                break;
            default:
                $query->orderByDesc('ckp_approvals.id');
        }
    }
}
