<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CKP-T {{ $pegawai->name ?? '' }} - {{ $namaBulan ?? '' }} {{ $tahun ?? '' }}</title>
    <style>
        @page { size: A4 portrait; margin: 14mm; }
        body { font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif; font-size: 11px; color: #1F2937; margin: 0; padding: 0; }
        .top-tag { text-align: right; font-weight: 800; font-size: 12px; color: #1D4F91; margin-bottom: 4px; letter-spacing: 0.04em; }
        .doc-title { text-align: center; font-weight: 800; font-size: 14px; color: #0B2545; margin-bottom: 14px; text-transform: uppercase; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 11px; }
        .meta-table td { padding: 3px 4px; vertical-align: top; }
        .meta-label { width: 110px; font-weight: 600; color: #374151; }
        .main-table { width: 100%; border-collapse: collapse; font-size: 10.5px; }
        .main-table th, .main-table td { border: 1px solid #334155; padding: 5px 7px; vertical-align: middle; }
        .main-table th { text-align: center; font-weight: 700; background-color: #EAF1F8; color: #0B2545; }
        .col-num-row th { font-size: 9.5px; font-weight: 600; background-color: #F8FAFC; color: #64748B; }
        .group-row td { font-weight: 700; background-color: #F1F5F9; color: #0B2545; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .sign-table { width: 100%; border-collapse: collapse; margin-top: 22px; font-size: 11px; page-break-inside: avoid; }
        .sign-table td { width: 50%; vertical-align: top; padding: 2px 8px; }
        .sign-space { height: 56px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 12px; text-align: right;">
        <button onclick="window.print()" style="padding: 6px 14px; background: #1D4F91; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Cetak / Simpan PDF</button>
    </div>

    <div class="top-tag">CKP-T</div>
    <div class="doc-title">Target Kinerja Pegawai Tahun {{ $tahun ?? date('Y') }}</div>

    <table class="meta-table">
        <tr><td class="meta-label">Tim Kerja</td><td>: {{ $pegawai->tim->nama_tim ?? '-' }}</td></tr>
        <tr><td class="meta-label">Nama</td><td>: {{ $pegawai->name ?? '-' }}</td></tr>
        <tr><td class="meta-label">Jabatan</td><td>: {{ $pegawai->jabatan ?? '-' }}</td></tr>
        <tr><td class="meta-label">Periode</td><td>: {{ $namaBulan ?? '' }} {{ $tahun ?? '' }}</td></tr>
    </table>

    @php
        $utamaItems = collect($kinerja['utama'] ?? $ckp ?? []);
        $tambahanItems = collect($kinerja['tambahan'] ?? $ckp_tambahan ?? []);
    @endphp

    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 34px;">No.</th>
                <th>Uraian Kegiatan</th>
                <th style="width: 75px;">Satuan</th>
                <th style="width: 75px;">Target Kuantitas</th>
                <th style="width: 95px;">Butir Kegiatan</th>
                <th style="width: 80px;">Capaian Angka Kredit</th>
                <th style="width: 95px;">Keterangan</th>
            </tr>
            <tr class="col-num-row">
                <th>(1)</th><th>(2)</th><th>(3)</th><th>(4)</th><th>(5)</th><th>(6)</th><th>(7)</th>
            </tr>
        </thead>
        <tbody>
            <tr class="group-row">
                <td></td>
                <td colspan="6">UTAMA</td>
            </tr>
            @forelse($utamaItems as $idx => $item)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $item->nama_kegiatan }}</td>
                    <td class="text-center">{{ $item->satuan }}</td>
                    <td class="text-center">{{ $item->target_kuantitas }}</td>
                    <td class="text-center">{{ $item->butir_kegiatan ?? '' }}</td>
                    <td class="text-center">{{ $item->angka_kredit ?? '' }}</td>
                    <td>{{ $item->keterangan ?? '' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">-</td></tr>
            @endforelse

            <tr class="group-row">
                <td></td>
                <td colspan="6">TAMBAHAN</td>
            </tr>
            @forelse($tambahanItems as $idx => $item)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $item->nama_kegiatan }}</td>
                    <td class="text-center">{{ $item->satuan }}</td>
                    <td class="text-center">{{ $item->target_kuantitas }}</td>
                    <td class="text-center">{{ $item->butir_kegiatan ?? '' }}</td>
                    <td class="text-center">{{ $item->angka_kredit ?? '' }}</td>
                    <td>{{ $item->keterangan ?? '' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">-</td></tr>
            @endforelse

            <tr class="group-row">
                <td colspan="5">JUMLAH</td>
                <td class="text-center">0</td>
                <td></td>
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
                <div>Ruteng, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
                <div>Pejabat Penilai</div>
                <div class="sign-space"></div>
                <div><strong>{{ $kepala->name ?? '-' }}</strong></div>
                <div>NIP. {{ $kepala->nip ?? '-' }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
