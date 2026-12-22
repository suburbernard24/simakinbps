<!-- resources/views/dashboard/partials/global-chart.blade.php -->
<div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col h-full saas-card">
    <div class="p-5 sm:p-6 border-b border-slate-100 dark:border-slate-800 flex flex-wrap gap-3 items-center justify-between">
        <h3 class="sk-panel-title">
            Grafik Total Pekerjaan &amp; Skor Kinerja
        </h3>

        @if(isset($daftarBulan) && isset($daftarTahun))
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2">
            <select name="bulan" onchange="this.form.submit()" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-slate-50 text-slate-800 border border-slate-200 outline-none focus:ring-2 focus:ring-bps-blue cursor-pointer">
                @foreach($daftarBulan as $blnNum => $blnName)
                    <option value="{{ $blnNum }}" {{ ($currentMonth ?? '') == $blnNum ? 'selected' : '' }}>{{ $blnName }}</option>
                @endforeach
            </select>
            <select name="tahun" onchange="this.form.submit()" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-slate-50 text-slate-800 border border-slate-200 outline-none focus:ring-2 focus:ring-bps-blue cursor-pointer">
                @foreach($daftarTahun as $th)
                    <option value="{{ $th }}" {{ ($currentYear ?? '') == $th ? 'selected' : '' }}>{{ $th }}</option>
                @endforeach
            </select>
        </form>
        @endif
    </div>

    <div class="p-6 flex-1 relative min-h-[340px]">
        <canvas id="globalChart"></canvas>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('globalChart')) {
            const ctxGlobal = document.getElementById('globalChart').getContext('2d');
            
            // Check if dark mode is active
            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(51, 65, 85, 0.4)' : '#F1F5F9';
            const textColor = isDark ? '#94A3B8' : '#64748B';

            new Chart(ctxGlobal, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($globalChartLabels ?? []) !!},
                    datasets: [
                        {
                            label: 'Total Pekerjaan',
                            data: {!! json_encode($globalChartPekerjaan ?? []) !!},
                            backgroundColor: '#1D4F91',
                            borderRadius: 4,
                            barPercentage: 0.75,
                            categoryPercentage: 0.8,
                        },
                        {
                            label: 'Skor Kinerja (%)',
                            data: {!! json_encode($globalChartKinerja ?? []) !!},
                            backgroundColor: '#0F8B8D',
                            borderRadius: 4,
                            barPercentage: 0.75,
                            categoryPercentage: 0.8,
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
                            position: 'top', 
                            align: 'end',
                            labels: { 
                                boxWidth: 12,
                                boxHeight: 12,
                                useBorderRadius: true,
                                borderRadius: 4,
                                font: { family: 'Plus Jakarta Sans', size: 11, weight: '700' },
                                color: textColor,
                                padding: 16
                            } 
                        },
                        tooltip: {
                            backgroundColor: isDark ? '#1E293B' : '#0F172A',
                            titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                            bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
                            padding: 12,
                            cornerRadius: 8,
                            boxPadding: 6,
                        }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            grid: { color: gridColor },
                            ticks: { 
                                font: { family: 'Plus Jakarta Sans', size: 11 },
                                color: textColor
                            } 
                        },
                        x: { 
                            grid: { display: false }, 
                            ticks: { 
                                maxRotation: 45, 
                                minRotation: 30,
                                font: { family: 'Plus Jakarta Sans', size: 10, weight: '600' },
                                color: textColor
                            } 
                        }
                    }
                }
            });
        }
    });
</script>
@endpush