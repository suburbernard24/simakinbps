<?php

namespace App\Services;

use App\Models\CkpApproval;
use App\Models\CkpApprovalLog;
use App\Models\User;
use Carbon\Carbon;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\DB;

class CkpApprovalService
{
    /**
     * Susun snapshot deterministik dan hash SHA-256 untuk dokumen CKP-T atau CKP-R.
     */
    public static function buildSnapshot(User $pegawai, string $jenisDokumen, int $tahun, int $bulan): array
    {
        $kinerja = KinerjaService::hitungKinerjaPegawai($pegawai->id, $tahun, $bulan);
        $isTargetOnly = $jenisDokumen === CkpApproval::JENIS_CKP_T;

        $mapItems = function ($collection) use ($isTargetOnly) {
            return $collection->sortBy('id')->values()->map(function ($item) use ($isTargetOnly) {
                $base = [
                    'id'               => (int) $item->id,
                    'nama_kegiatan'    => (string) ($item->nama_kegiatan ?? ''),
                    'satuan'           => (string) ($item->satuan ?? ''),
                    'jenis_pekerjaan'  => (string) ($item->jenis_pekerjaan ?? 'utama'),
                    'target_kuantitas' => round((float) ($item->target_kuantitas ?? 0), 2),
                    'angka_kredit'     => round((float) ($item->angka_kredit ?? 0), 3),
                    'keterangan'       => (string) ($item->keterangan ?? ''),
                ];

                if (!$isTargetOnly) {
                    $base['realisasi_kuantitas'] = round((float) ($item->realisasi_kuantitas ?? 0), 2);
                    $base['persentase_kuantitas'] = min(round((float) ($item->persentase_kuantitas ?? 0), 2), 100.0);
                    $base['kualitas'] = round((float) ($item->kualitas ?? 0), 2);
                    $base['nilai_ckp'] = round((float) ($item->nilai_ckp ?? 0), 2);
                }

                return $base;
            })->toArray();
        };

        $utama = $mapItems($kinerja['utama']);
        $tambahan = $mapItems($kinerja['tambahan']);

        $payload = [
            'user_id'                  => (int) $pegawai->id,
            'nama'                     => $pegawai->name,
            'nip'                      => $pegawai->nip,
            'jabatan'                  => $pegawai->jabatan,
            'golongan'                 => $pegawai->golongan,
            'tim_kerja'                => $pegawai->getTimKerjaLabelForYear($tahun),
            'jenis_dokumen'            => $jenisDokumen,
            'tahun'                    => $tahun,
            'bulan'                    => $bulan,
            'utama'                    => $utama,
            'tambahan'                 => $tambahan,
            'total_target'             => round((float) $kinerja['total_target'], 2),
            'total_realisasi'          => $isTargetOnly ? 0.0 : round((float) $kinerja['total_realisasi'], 2),
            'avg_persentase_kuantitas' => $isTargetOnly ? 0.0 : round((float) $kinerja['avg_kuantitas'], 2),
            'avg_kualitas'             => $isTargetOnly ? 0.0 : round((float) $kinerja['avg_kualitas'], 2),
            'avg_nilai_ckp'            => $isTargetOnly ? 0.0 : round((float) $kinerja['nilai_ckp'], 2),
        ];

        $hashInput = [
            'user_id'       => $pegawai->id,
            'jenis_dokumen' => $jenisDokumen,
            'tahun'         => $tahun,
            'bulan'         => $bulan,
            'utama'         => $utama,
            'tambahan'      => $tambahan,
        ];

        $hash = hash('sha256', json_encode($hashInput, JSON_UNESCAPED_UNICODE));

        return [
            'hash'      => $hash,
            'payload'   => $payload,
            'tim_kerja' => $payload['tim_kerja'],
            'kinerja'   => $kinerja,
        ];
    }

    /**
     * Ajukan persetujuan CKP-T atau CKP-R oleh Pegawai / Ketua Tim.
     */
    public static function submit(User $pegawai, string $jenisDokumen, int $tahun, int $bulan, User $actor): CkpApproval
    {
        $snapshot = static::buildSnapshot($pegawai, $jenisDokumen, $tahun, $bulan);

        return DB::transaction(function () use ($pegawai, $jenisDokumen, $tahun, $bulan, $actor, $snapshot) {
            $approval = CkpApproval::firstOrNew([
                'user_id'       => $pegawai->id,
                'jenis_dokumen' => $jenisDokumen,
                'tahun'         => $tahun,
                'bulan'         => $bulan,
            ]);

            $oldStatus = $approval->exists ? $approval->status : CkpApproval::STATUS_BELUM_DIAJUKAN;

            $approval->fill([
                'status'             => CkpApproval::STATUS_MENUNGGU,
                'tim_kerja_snapshot' => $snapshot['tim_kerja'],
                'snapshot_hash'      => $snapshot['hash'],
                'snapshot_payload'   => $snapshot['payload'],
                'submitted_at'       => Carbon::now(),
                'submitted_by'       => $actor->id,
                'approved_by'        => null,
                'approved_at'        => null,
                'approver_name'      => null,
                'approver_nip'       => null,
                'approver_jabatan'   => null,
                'catatan_perbaikan'  => null,
                'verification_token' => null,
                'verification_code'  => null,
                'is_valid'           => false,
                'invalidated_at'     => null,
                'invalidated_reason' => null,
            ]);
            $approval->save();

            static::recordLog($approval, $actor, $oldStatus, CkpApproval::STATUS_MENUNGGU, 'Pengajuan persetujuan dokumen CKP');

            return $approval;
        });
    }

    /**
     * Setujui dokumen CKP oleh Kepala BPS dan terbitkan token + QR verifikasi unik.
     */
    public static function approve(CkpApproval $approval, User $kepala): CkpApproval
    {
        if (!$kepala->isKepala()) {
            abort(403, 'Hanya Kepala BPS yang berwenang menyetujui dokumen CKP.');
        }

        $pegawai = $approval->pegawai;
        $liveSnapshot = static::buildSnapshot($pegawai, $approval->jenis_dokumen, $approval->tahun, $approval->bulan);

        if ($approval->snapshot_hash !== $liveSnapshot['hash']) {
            static::invalidateApproval($approval, 'Data CKP berubah sebelum persetujuan.', $kepala);
            throw new \RuntimeException('Data CKP pegawai telah berubah sejak pengajuan terakhir. Dokumen ditandai perlu pengajuan ulang.');
        }

        return DB::transaction(function () use ($approval, $kepala, $liveSnapshot) {
            $oldStatus = $approval->status;
            $token = bin2hex(random_bytes(24));
            $code = sprintf('CKP-%d%02d-%s', $approval->tahun, $approval->bulan, strtoupper(substr($token, 0, 8)));

            $approval->fill([
                'status'             => CkpApproval::STATUS_DISETUJUI,
                'tim_kerja_snapshot' => $liveSnapshot['tim_kerja'],
                'approved_by'        => $kepala->id,
                'approved_at'        => Carbon::now(),
                'approver_name'      => $kepala->name,
                'approver_nip'       => $kepala->nip ?? '-',
                'approver_jabatan'   => $kepala->jabatan ?: 'Kepala BPS Kabupaten Manggarai',
                'catatan_perbaikan'  => null,
                'verification_token' => $token,
                'verification_code'  => $code,
                'is_valid'           => true,
                'invalidated_at'     => null,
                'invalidated_reason' => null,
            ]);
            $approval->save();

            static::recordLog($approval, $kepala, $oldStatus, CkpApproval::STATUS_DISETUJUI, 'Disetujui secara digital oleh Kepala BPS', $kepala->id);

            return $approval;
        });
    }

    /**
     * Kembalikan dokumen untuk perbaikan oleh Kepala BPS.
     */
    public static function returnForRevision(CkpApproval $approval, User $kepala, string $catatan): CkpApproval
    {
        if (!$kepala->isKepala()) {
            abort(403, 'Hanya Kepala BPS yang berwenang mengembalikan dokumen CKP.');
        }

        return DB::transaction(function () use ($approval, $kepala, $catatan) {
            $oldStatus = $approval->status;

            $approval->fill([
                'status'             => CkpApproval::STATUS_PERLU_PERBAIKAN,
                'approved_by'        => null,
                'approved_at'        => null,
                'approver_name'      => null,
                'approver_nip'       => null,
                'approver_jabatan'   => null,
                'catatan_perbaikan'  => $catatan,
                'verification_token' => null,
                'verification_code'  => null,
                'is_valid'           => false,
                'invalidated_at'     => null,
                'invalidated_reason' => null,
            ]);
            $approval->save();

            static::recordLog($approval, $kepala, $oldStatus, CkpApproval::STATUS_PERLU_PERBAIKAN, $catatan);

            return $approval;
        });
    }

    /**
     * Sinkronkan validitas persetujuan terhadap data CKP aktual saat ini.
     */
    public static function syncValidity(?CkpApproval $approval): ?CkpApproval
    {
        if (!$approval) {
            return null;
        }

        if (!in_array($approval->status, [CkpApproval::STATUS_DISETUJUI, CkpApproval::STATUS_MENUNGGU], true)) {
            return $approval;
        }

        $pegawai = $approval->pegawai;
        if (!$pegawai) {
            return static::invalidateApproval($approval, 'Data pegawai tidak ditemukan.');
        }

        $liveSnapshot = static::buildSnapshot($pegawai, $approval->jenis_dokumen, $approval->tahun, $approval->bulan);
        if ($approval->snapshot_hash !== $liveSnapshot['hash']) {
            return static::invalidateApproval($approval, 'Data CKP telah diubah setelah pengajuan/persetujuan.');
        }

        return $approval;
    }

    /**
     * Periksa & nonaktifkan persetujuan bila ada perubahan alokasi/realisasi/penilaian CKP.
     */
    public static function invalidateIfChanged(int $userId, ?int $tahun, ?int $bulan, string $reason = 'Data CKP diperbarui setelah pengajuan/persetujuan.', ?User $actor = null): void
    {
        if (!$userId || !$tahun || !$bulan) {
            return;
        }

        $approvals = CkpApproval::with('pegawai')
            ->where('user_id', $userId)
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->whereIn('status', [CkpApproval::STATUS_DISETUJUI, CkpApproval::STATUS_MENUNGGU])
            ->get();

        foreach ($approvals as $approval) {
            $pegawai = $approval->pegawai;
            if (!$pegawai) {
                continue;
            }
            $liveSnapshot = static::buildSnapshot($pegawai, $approval->jenis_dokumen, $tahun, $bulan);
            if ($approval->snapshot_hash !== $liveSnapshot['hash']) {
                static::invalidateApproval($approval, $reason, $actor);
            }
        }
    }

    public static function invalidateApproval(CkpApproval $approval, string $reason, ?User $actor = null): CkpApproval
    {
        $oldStatus = $approval->status;
        if ($oldStatus === CkpApproval::STATUS_TIDAK_BERLAKU && !$approval->is_valid) {
            return $approval;
        }

        $approval->fill([
            'status'             => CkpApproval::STATUS_TIDAK_BERLAKU,
            'is_valid'           => false,
            'invalidated_at'     => Carbon::now(),
            'invalidated_reason' => $reason,
        ]);
        $approval->save();

        static::recordLog($approval, $actor, $oldStatus, CkpApproval::STATUS_TIDAK_BERLAKU, $reason);

        return $approval;
    }

    public static function recordLog(
        CkpApproval $approval,
        ?User $actor,
        ?string $oldStatus,
        string $newStatus,
        ?string $catatan = null,
        ?int $approverId = null
    ): void {
        CkpApprovalLog::create([
            'ckp_approval_id'    => $approval->id,
            'user_id'            => $approval->user_id,
            'jenis_dokumen'      => $approval->jenis_dokumen,
            'tahun'              => $approval->tahun,
            'bulan'              => $approval->bulan,
            'actor_id'           => $actor?->id,
            'actor_role'         => $actor?->role ?? 'system',
            'status_sebelumnya'  => $oldStatus,
            'status_baru'        => $newStatus,
            'approver_id'        => $approverId ?? $approval->approved_by,
            'verification_token' => $approval->verification_token,
            'catatan'            => $catatan,
            'action_at'          => Carbon::now(),
        ]);
    }

    /**
     * Buat QR Code SVG base64 data URI agar tajam saat cetak CKP-T / CKP-R.
     */
    public static function makeQrDataUri(string $url): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel'        => EccLevel::M,
            'outputBase64'    => true,
        ]);

        return (new QRCode($options))->render($url);
    }

    public static function maskEmail(?string $email): string
    {
        if (!$email || !str_contains($email, '@')) {
            return '-';
        }
        [$local, $domain] = explode('@', $email, 2);
        $visible = mb_substr($local, 0, min(2, mb_strlen($local)));
        return $visible . str_repeat('*', max(3, mb_strlen($local) - mb_strlen($visible))) . '@' . $domain;
    }

    public static function maskPhone(?string $phone): string
    {
        $clean = trim((string) $phone);
        if ($clean === '') {
            return '-';
        }
        $len = mb_strlen($clean);
        if ($len <= 6) {
            return mb_substr($clean, 0, 2) . str_repeat('*', max(2, $len - 2));
        }
        return mb_substr($clean, 0, 4) . str_repeat('*', $len - 7) . mb_substr($clean, -3);
    }
}
