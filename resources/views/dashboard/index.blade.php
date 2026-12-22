@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Kinerja Pegawai')

@section('content')
@php
    $bulanNama = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $ckpStatus = $avgCkp >= 90 ? ['Sangat baik', 'ok'] : ($avgCkp >= 76 ? ['Baik', 'info'] : ['Cukup', 'warn']);
@endphp
<div class="space-y-6">

    @include('dashboard.partials.page-head', [
        'eyebrow' => 'SIMAKINBPS · BPS Kabupaten Manggarai',
        'greeting' => 'Selamat datang',
        'sub' => 'Ringkasan capaian target, alokasi beban kerja (IBK), dan kualitas capaian kinerja (CKP) periode berjalan.',
        'bulanList' => $bulanNama, 'tahunList' => range(date('Y') + 1, date('Y') - 3),
    ])

    @include('dashboard.partials.stat-strip', ['items' => [
        ['label' => 'Rata-rata CKP bulan ini', 'value' => number_format($avgCkp, 2, ',', '.'), 'unit' => '/ 100', 'note' => 'Kualitas: <span class="sk-pill '.$ckpStatus[1].'">'.$ckpStatus[0].'</span>', 'accent' => true],
        ['label' => 'Total IBK kantor', 'value' => number_format($totalIbkKantor, 2, ',', '.'), 'unit' => 'poin', 'note' => $bulanNama[$currentMonth].' '.$currentYear],
        ['label' => 'Total IBK lapangan', 'value' => number_format($totalIbkLapangan, 2, ',', '.'), 'unit' => 'poin', 'note' => $bulanNama[$currentMonth].' '.$currentYear],
    ]])

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Tren bulanan -->
        <section class="lg:col-span-2 sk-panel">
            <div class="sk-panel-head">
                <div>
                    <h3 class="sk-panel-title">Tren beban kerja dan kinerja {{ $currentYear }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">IBK kantor, IBK lapangan, dan skor CKP per bulan</p>
                </div>
                <div class="hidden sm:flex items-center gap-4 text-xs text-slate-600">
                    <span class="inline-flex items-center gap-1.5"><span style="width:10px;height:3px;background:#1D4F91;display:inline-block;border-radius:2px"></span>Kantor</span>
                    <span class="inline-flex items-center gap-1.5"><span style="width:10px;height:3px;background:#0F8B8D;display:inline-block;border-radius:2px"></span>Lapangan</span>
                    <span class="inline-flex items-center gap-1.5"><span style="width:10px;height:0;border-top:2px dashed #B7791F;display:inline-block"></span>CKP</span>
                </div>
            </div>
            <div class="sk-panel-body">
                <div class="relative h-72 sm:h-80 w-full"><canvas id="dashboardTrendChart"></canvas></div>
            </div>
        </section>

        <div class="space-y-6">
            <!-- Informasi satker -->
            <section class="sk-panel">
                <div class="sk-panel-head"><h3 class="sk-panel-title">Satuan kerja</h3></div>
                <ul class="sk-list">
                    <li><span class="text-sm text-slate-600 flex-1">Pegawai aktif</span><strong class="text-sm">{{ $totalPegawaiAktif }} orang</strong></li>
                    <li><span class="text-sm text-slate-600 flex-1">Kegiatan terdaftar</span><strong class="text-sm">{{ $totalKegiatan }} kegiatan</strong></li>
                </ul>
            </section>

            <!-- Standar kinerja -->
            <section class="sk-panel">
                <div class="sk-panel-head"><h3 class="sk-panel-title">Standar kinerja BPS</h3></div>
                <div class="sk-panel-body text-sm text-slate-600 leading-relaxed">
                    Target kuantitas minimal <strong class="text-slate-900">100 poin IBK</strong> per bulan, dengan standar kualitas CKP minimal <strong class="text-slate-900">80,00</strong>.
                </div>
            </section>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const trendData = @json($monthlyTrend);
        
        const labels = trendData.map(item => item.bulan);
        const dataKantor = trendData.map(item => item.kantor);
        const dataLapangan = trendData.map(item => item.lapangan);
        const dataCkp = trendData.map(item => item.ckp);

        const ctx = document.getElementById('dashboardTrendChart').getContext('2d');
        
        // Gradient fill for chart
        const gradientKantor = ctx.createLinearGradient(0, 0, 0, 300);
        gradientKantor.addColorStop(0, 'rgba(29, 79, 145, 0.18)');
        gradientKantor.addColorStop(1, 'rgba(29, 79, 145, 0.0)');

        const gradientLapangan = ctx.createLinearGradient(0, 0, 0, 300);
        gradientLapangan.addColorStop(0, 'rgba(15, 139, 141, 0.16)');
        gradientLapangan.addColorStop(1, 'rgba(15, 139, 141, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'IBK Kantor',
                        data: dataKantor,
                        borderColor: '#1D4F91',
                        backgroundColor: gradientKantor,
                        borderWidth: 2,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#1D4F91',
                        pointRadius: 2,
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'IBK Lapangan',
                        data: dataLapangan,
                        borderColor: '#0F8B8D',
                        backgroundColor: gradientLapangan,
                        borderWidth: 2,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#0F8B8D',
                        pointRadius: 2,
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'Skor CKP',
                        data: dataCkp,
                        borderColor: '#B7791F',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        pointBackgroundColor: '#B7791F',
                        pointRadius: 2,
                        yAxisID: 'yCkp',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        backgroundColor: 'rgba(11, 37, 69, 0.95)',
                        titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                        bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
                        padding: 10,
                        cornerRadius: 10,
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Plus Jakarta Sans', size: 11 } }
                    },
                    y: {
                        position: 'left',
                        grid: { color: '#f1f5f9' },
                        ticks: { font: { family: 'Plus Jakarta Sans', size: 10 } },
                        title: { display: true, text: 'Total Poin IBK', font: { size: 10 } }
                    },
                    yCkp: {
                        position: 'right',
                        grid: { display: false },
                        min: 0,
                        max: 100,
                        ticks: { font: { family: 'Plus Jakarta Sans', size: 10 } },
                        title: { display: true, text: 'Skor CKP (0-100)', font: { size: 10 } }
                    }
                }
            }
        });
    });
</script>
@endpush