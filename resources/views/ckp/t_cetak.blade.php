<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CKP-T {{ $pegawai->name ?? '' }} - {{ $namaBulan ?? '' }} {{ $tahun ?? '' }}</title>
    <style>
        @page { size: A4 portrait; margin: 14mm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; margin: 0; padding: 0; }
        .top-tag { text-align: right; font-weight: bold; font-size: 12px; margin-bottom: 4px; }
        .doc-title { text-align: center; font-weight: bold; font-size: 13px; margin-bottom: 12px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 11px; }
        .meta-table td { padding: 2px 4px; vertical-align: top; }
        .meta-label { width: 110px; }
        .main-table { width: 100%; border-collapse: collapse; font-size: 10.5px; }
        .main-table th, .main-table td { border: 1px solid #000; padding: 4px 6px; vertical-align: middle; }
        .main-table th { text-align: center; font-weight: bold; background-color: #f3f4f6; }
        .col-num-row th { font-size: 9.5px; font-weight: normal; background-color: #fff; }
        .group-row td { font-weight: bold; background-color: #f9fafb; }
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
