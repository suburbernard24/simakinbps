import React from 'react';
import { router, usePage } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import {
    ClipboardCheck,
    FileCheck2,
    TrendingUp,
    Users,
    ArrowRight,
    Calendar,
} from 'lucide-react';

const MONTHS = [
    { value: 1, label: 'Januari' },
    { value: 2, label: 'Februari' },
    { value: 3, label: 'Maret' },
    { value: 4, label: 'April' },
    { value: 5, label: 'Mei' },
    { value: 6, label: 'Juni' },
    { value: 7, label: 'Juli' },
    { value: 8, label: 'Agustus' },
    { value: 9, label: 'September' },
    { value: 10, label: 'Oktober' },
    { value: 11, label: 'November' },
    { value: 12, label: 'Desember' },
];

export default function DashboardIndex({
    currentMonth = new Date().getMonth() + 1,
    currentYear = new Date().getFullYear(),
    stats = {},
    shortcuts = [],
    rekapPegawai = [],
}) {
    const { auth } = usePage().props;
    const user = auth?.user;

    const handlePeriodChange = (key, value) => {
        router.get(
            '/dashboard',
            {
                bulan: key === 'bulan' ? value : currentMonth,
                tahun: key === 'tahun' ? value : currentYear,
            },
            { preserveState: true }
        );
    };

    const years = Array.from({ length: 5 }, (_, i) => new Date().getFullYear() + 1 - i);

    const kpis = [
        {
            label: 'Rata-rata CKP',
            value: stats.avgCkp ?? '—',
            icon: TrendingUp,
            tone: 'text-blue-600 bg-blue-50 border-blue-200/70',
        },
        {
            label: 'Total Pekerjaan',
            value: stats.totalTasks ?? 0,
            icon: ClipboardCheck,
            tone: 'text-teal-600 bg-teal-50 border-teal-200/70',
        },
        {
            label: 'Menunggu Persetujuan',
            value: stats.pendingApprovals ?? 0,
            icon: FileCheck2,
            tone: 'text-amber-600 bg-amber-50 border-amber-200/70',
        },
        {
            label: 'Anggota Aktif',
            value: stats.activeUsers ?? '—',
            icon: Users,
            tone: 'text-slate-700 bg-slate-100 border-slate-200',
        },
    ];

    return (
        <AppLayout title="Dashboard">
            <div className="space-y-6">
                <section className="rounded-xl bg-gradient-to-r from-[#0A2540] to-[#1565C0] p-5 sm:p-6 text-white">
                    <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div className="space-y-1">
                            <p className="text-[11px] font-semibold uppercase tracking-wider text-blue-200">
                                SIMAKINBPS • BPS Kabupaten Manggarai
                            </p>
                            <h2 className="text-xl sm:text-2xl font-bold tracking-tight">
                                Halo, {user?.name || 'Pengguna'}
                            </h2>
                            <p className="text-xs sm:text-sm text-blue-100/90 max-w-2xl">
                                Ringkasan capaian kinerja, alokasi pekerjaan, dan persetujuan CKP periode berjalan.
                            </p>
                        </div>

                        <div className="flex items-center gap-2 bg-white/10 p-2 rounded-xl border border-white/15 shrink-0">
                            <Calendar className="w-4 h-4 text-blue-200 ml-1" />
                            <select
                                value={currentMonth}
                                onChange={(e) => handlePeriodChange('bulan', Number(e.target.value))}
                                className="bg-[#0A2540]/80 text-white text-xs font-semibold rounded-lg px-2.5 py-1.5 border border-white/20 focus:outline-none"
                            >
                                {MONTHS.map((m) => (
                                    <option key={m.value} value={m.value}>
                                        {m.label}
                                    </option>
                                ))}
                            </select>
                            <select
                                value={currentYear}
                                onChange={(e) => handlePeriodChange('tahun', Number(e.target.value))}
                                className="bg-[#0A2540]/80 text-white text-xs font-semibold rounded-lg px-2.5 py-1.5 border border-white/20 focus:outline-none"
                            >
                                {years.map((y) => (
                                    <option key={y} value={y}>
                                        {y}
                                    </option>
                                ))}
                            </select>
                        </div>
                    </div>
                </section>

                <section className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    {kpis.map((kpi) => {
                        const Icon = kpi.icon;
                        return (
                            <div
                                key={kpi.label}
                                className="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center justify-between gap-3"
                            >
                                <div>
                                    <p className="text-xs font-medium text-slate-500">{kpi.label}</p>
                                    <p className="text-2xl font-bold text-slate-900 mt-1">{kpi.value}</p>
                                </div>
                                <div className={`w-10 h-10 rounded-lg border flex items-center justify-center ${kpi.tone}`}>
                                    <Icon className="w-5 h-5" />
                                </div>
                            </div>
                        );
                    })}
                </section>

                {shortcuts.length > 0 && (
                    <section className="space-y-3">
                        <h3 className="text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Akses Cepat
                        </h3>
                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            {shortcuts.map((item) => (
                                <a
                                    key={item.href + item.title}
                                    href={item.href}
                                    className="bg-white border border-slate-200/80 hover:border-[#1565C0]/50 rounded-xl p-4 flex items-center justify-between gap-3 transition-colors group"
                                >
                                    <div className="min-w-0">
                                        <p className="text-sm font-semibold text-slate-900 group-hover:text-[#1565C0] truncate">
                                            {item.title}
                                        </p>
                                        <p className="text-xs text-slate-500 mt-0.5 truncate">
                                            {item.description}
                                        </p>
                                    </div>
                                    <ArrowRight className="w-4 h-4 text-slate-400 group-hover:text-[#1565C0] shrink-0" />
                                </a>
                            ))}
                        </div>
                    </section>
                )}
                {rekapPegawai.length > 0 && (
                    <section className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                        <div className="px-5 py-4 border-b border-slate-200/70">
                            <h3 className="text-sm font-semibold text-slate-900">Rekap Kinerja Pegawai</h3>
                        </div>
                        <div className="overflow-x-auto">
                            <table className="w-full text-left border-collapse">
                                <thead>
                                    <tr className="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                        <th className="px-4 py-3">Pegawai</th>
                                        <th className="px-4 py-3">Skor Kinerja</th>
                                        <th className="px-4 py-3">Nilai CKP</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100 text-xs">
                                    {rekapPegawai.map((row, idx) => (
                                        <tr key={row.pegawai?.id || idx} className="hover:bg-slate-50/70">
                                            <td className="px-4 py-3 font-semibold text-slate-900">
                                                {row.pegawai?.name || row.nama || '—'}
                                            </td>
                                            <td className="px-4 py-3 text-slate-600">{row.skor_kinerja ?? '—'}</td>
                                            <td className="px-4 py-3 font-semibold text-[#1565C0]">
                                                {row.nilai_ckp ?? '—'}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </section>
                )}
            </div>
        </AppLayout>
    );
}
