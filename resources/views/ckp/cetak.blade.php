<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CKP-R {{ $pegawai->name ?? '' }} - {{ $namaBulan ?? '' }} {{ $tahun ?? '' }}</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        body { font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif; font-size: 10.5px; color: #1F2937; margin: 0; padding: 0; }
        .top-tag { text-align: right; font-weight: 800; font-size: 12px; color: #1D4F91; margin-bottom: 4px; letter-spacing: 0.04em; }
        .doc-title { text-align: center; font-weight: 800; font-size: 14px; color: #0B2545; margin-bottom: 12px; text-transform: uppercase; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 10.5px; }
        .meta-table td { padding: 3px 4px; vertical-align: top; }
        .meta-label { width: 110px; font-weight: 600; color: #374151; }
        .main-table { width: 100%; border-collapse: collapse; font-size: 10px; }
        .main-table th, .main-table td { border: 1px solid #334155; padding: 5px 6px; vertical-align: middle; }
        .main-table th { text-align: center; font-weight: 700; background-color: #EAF1F8; color: #0B2545; }
        .col-num-row th { font-size: 9px; font-weight: 600; background-color: #F8FAFC; color: #64748B; }
        .group-row td { font-weight: 700; background-color: #F1F5F9; color: #0B2545; }
        .text-center { text-align: center; }
        .sign-table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 10.5px; page-break-inside: avoid; }
        .sign-table td { width: 50%; vertical-align: top; padding: 2px 8px; }
        .sign-space { height: 52px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 12px; text-align: right;">
        <button onclick="window.print()" style="padding: 6px 14px; background: #1D4F91; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Cetak / Simpan PDF</button>
    </div>

    <div class="top-tag">CKP-R</div>
    <div class="doc-title">Capaian Kinerja Pegawai (CKP) Tahun {{ $tahun ?? date('Y') }}</div>

    <table class="meta-table">
        <tr><td class="meta-label">Tim Kerja</td><td>: {{ $pegawai->tim->nama_tim ?? '-' }}</td></tr>
        <tr><td class="meta-label">Nama</td><td>: {{ $pegawai->name ?? '-' }}</td></tr>
        <tr><td class="meta-label">Jabatan</td><td>: {{ $pegawai->jabatan ?? '-' }}</td></tr>
        <tr><td class="meta-label">Periode</td><td>: {{ $namaBulan ?? '' }} {{ $tahun ?? '' }}</td></tr>
    </table>

    @php
        $utamaItems = collect($kinerja['utama'] ?? $ckp ?? []);
        $tambahanItems = collect($kinerja['tambahan'] ?? $ckp_tambahan ?? []);
        $avgKuantitas = $kinerja['avg_kuantitas'] ?? 0;
        $avgKualitas = $kinerja['avg_kualitas'] ?? 0;
        $nilaiCkp = $kinerja['nilai_ckp'] ?? 0;
    @endphp

    <table class="main-table">
        <thead>
            <tr>
                <th rowspan="2" style="width: 30px;">No.</th>
                <th rowspan="2">Uraian Kegiatan</th>
                <th rowspan="2" style="width: 65px;">Satuan</th>
                <th colspan="3">Kuantitas</th>
                <th rowspan="2" style="width: 65px;">Tingkat Kualitas</th>
                <th rowspan="2" style="width: 80px;">Butir Kegiatan</th>
                <th rowspan="2" style="width: 70px;">Capaian Angka Kredit</th>
                <th rowspan="2" style="width: 85px;">Keterangan</th>
            </tr>
            <tr>
                <th style="width: 55px;">Target</th>
                <th style="width: 55px;">Realisasi</th>
                <th style="width: 60px;">Persentase</th>
            </tr>
            <tr class="col-num-row">
                <th>(1)</th><th>(2)</th><th>(3)</th><th>(4)</th><th>(5)</th><th>(6)</th><th>(7)</th><th>(8)</th><th>(9)</th><th>(10)</th>
            </tr>
        </thead>
        <tbody>
            <tr class="group-row">
                <td></td>
                <td colspan="9">UTAMA</td>
            </tr>
            @forelse($utamaItems as $idx => $item)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $item->nama_kegiatan }}</td>
                    <td class="text-center">{{ $item->satuan }}</td>
                    <td class="text-center">{{ $item->target_kuantitas }}</td>
                    <td class="text-center">{{ $item->realisasi_kuantitas }}</td>
                    <td class="text-center">{{ number_format((float) ($item->persentase_kuantitas ?? 0), 2) }}</td>
                    <td class="text-center">{{ $item->kualitas !== null ? number_format((float) $item->kualitas, 2) : '-' }}</td>
                    <td class="text-center">{{ $item->butir_kegiatan ?? '' }}</td>
                    <td class="text-center">{{ $item->angka_kredit ?? '' }}</td>
                    <td>{{ $item->keterangan ?? '' }}</td>
                </tr>
            @empty
                <tr><td colspan="10" class="text-center">-</td></tr>
            @endforelse

            <tr class="group-row">
                <td></td>
                <td colspan="9">TAMBAHAN</td>
            </tr>
            @forelse($tambahanItems as $idx => $item)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $item->nama_kegiatan }}</td>
                    <td class="text-center">{{ $item->satuan }}</td>
                    <td class="text-center">{{ $item->target_kuantitas }}</td>
                    <td class="text-center">{{ $item->realisasi_kuantitas }}</td>
                    <td class="text-center">{{ number_format((float) ($item->persentase_kuantitas ?? 0), 2) }}</td>
                    <td class="text-center">{{ $item->kualitas !== null ? number_format((float) $item->kualitas, 2) : '-' }}</td>
                    <td class="text-center">{{ $item->butir_kegiatan ?? '' }}</td>
                    <td class="text-center">{{ $item->angka_kredit ?? '' }}</td>
                    <td>{{ $item->keterangan ?? '' }}</td>
                </tr>
            @empty
                <tr><td colspan="10" class="text-center">-</td></tr>
            @endforelse

            <tr class="group-row">
                <td colspan="8">JUMLAH</td>
                <td class="text-center">0</td>
                <td></td>
            </tr>
            <tr class="group-row">
                <td colspan="5">RATA-RATA</td>
                <td class="text-center">{{ number_format((float) $avgKuantitas, 2) }}</td>
                <td class="text-center">{{ number_format((float) $avgKualitas, 2) }}</td>
                <td colspan="3"></td>
            </tr>
            <tr class="group-row">
                <td colspan="5">CAPAIAN KINERJA PEGAWAI</td>
                <td colspan="2" class="text-center">{{ number_format((float) $nilaiCkp, 2) }}</td>
                <td colspan="3"></td>
            </tr>
        </tbody>
    </table>

    <table class="sign-table">
        <tr>
            <td>
                <div>Pegawai yang Dinilai</div>
                <div class="sign-space"></div>
                <div><strong>{{ $pegawai->name ?? '-' }}</strong></div>
                <div>NIP. {{ $pegawai->nip ?? '-' }}</div>
            </td>
            <td>
                <div>Pejabat Penilai</div>
                <div class="sign-space"></div>
                <div><strong>{{ $kepala->name ?? '-' }}</strong></div>
                <div>NIP. {{ $kepala->nip ?? '-' }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
