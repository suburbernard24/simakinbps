import React from 'react';
import { router } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import { Users, Building2, CalendarDays, ShieldCheck, ArrowRight } from 'lucide-react';

export default function AdminDashboard({
    totalPegawai = 0,
    totalTim = 0,
    hariKerjaBulanIni = 0,
    recentUsers = [],
    teams = [],
    currentYear,
    currentMonth,
    availableYears = [],
}) {
    const handleYearChange = (year) => {
        router.get('/admin/dashboard', { tahun: year, bulan: currentMonth }, { preserveState: true });
    };

    const hariKerjaValue =
        typeof hariKerjaBulanIni === 'object' && hariKerjaBulanIni !== null
            ? hariKerjaBulanIni.jumlah_hari_kerja ?? 0
            : hariKerjaBulanIni ?? 0;

    const kpis = [
        { label: 'Total Pegawai', value: totalPegawai, icon: Users, tone: 'text-blue-600 bg-blue-50 border-blue-200/70' },
        { label: 'Total Tim Kerja', value: totalTim, icon: Building2, tone: 'text-teal-600 bg-teal-50 border-teal-200/70' },
        { label: 'Hari Kerja Bulan Ini', value: hariKerjaValue, icon: CalendarDays, tone: 'text-amber-600 bg-amber-50 border-amber-200/70' },
        { label: 'Status Sistem', value: 'Aktif', icon: ShieldCheck, tone: 'text-emerald-600 bg-emerald-50 border-emerald-200/70' },
    ];

    return (
        <AppLayout title="Dashboard Admin">
            <div className="space-y-6">
                <section className="rounded-xl bg-gradient-to-r from-[#0A2540] to-[#1565C0] p-5 sm:p-6 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p className="text-[11px] font-semibold uppercase tracking-wider text-blue-200">
                            Panel Administrator • SIMAKINBPS
                        </p>
                        <h2 className="text-xl sm:text-2xl font-bold tracking-tight mt-1">
                            Ringkasan Administrasi Sistem
                        </h2>
                        <p className="text-xs sm:text-sm text-blue-100/90 mt-1">
                            Kelola data pegawai, tim kerja, hari kerja aktif, dan konfigurasi aplikasi.
                        </p>
                    </div>

                    {availableYears.length > 0 && (
                        <select
                            value={currentYear}
                            onChange={(e) => handleYearChange(Number(e.target.value))}
                            className="bg-[#0A2540]/80 text-white text-xs font-semibold rounded-lg px-3 py-2 border border-white/20 focus:outline-none self-start sm:self-auto"
                        >
                            {availableYears.map((y) => (
                                <option key={y} value={y}>
                                    Tahun {y}
                                </option>
                            ))}
                        </select>
                    )}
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

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <section className="lg:col-span-2 bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                        <div className="px-5 py-4 border-b border-slate-200/70 flex items-center justify-between">
                            <h3 className="text-sm font-semibold text-slate-900">Pegawai Terbaru</h3>
                            <a href="/admin/pegawai" className="text-xs font-semibold text-[#1565C0] hover:underline flex items-center gap-1">
                                Kelola Pegawai <ArrowRight className="w-3.5 h-3.5" />
                            </a>
                        </div>
                        <div className="overflow-x-auto">
                            <table className="w-full text-left border-collapse">
                                <thead>
                                    <tr className="bg-slate-50 border-b border-slate-200/70 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                        <th className="px-5 py-3">Nama</th>
                                        <th className="px-5 py-3">Username</th>
                                        <th className="px-5 py-3">Role</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100 text-sm">
                                    {recentUsers.length === 0 ? (
                                        <tr>
                                            <td colSpan={3} className="px-5 py-6 text-center text-slate-400 text-xs">
                                                Belum ada data pegawai.
                                            </td>
                                        </tr>
                                    ) : (
                                        recentUsers.map((u) => (
                                            <tr key={u.id} className="hover:bg-slate-50/70">
                                                <td className="px-5 py-3 font-medium text-slate-900">{u.name}</td>
                                                <td className="px-5 py-3 text-slate-500 font-mono text-xs">{u.username}</td>
                                                <td className="px-5 py-3">
                                                    <span className="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 capitalize">
                                                        {String(u.role || '').replace('_', ' ')}
                                                    </span>
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                        <div className="px-5 py-4 border-b border-slate-200/70 flex items-center justify-between">
                            <h3 className="text-sm font-semibold text-slate-900">Tim Kerja</h3>
                            <a href="/admin/tim" className="text-xs font-semibold text-[#1565C0] hover:underline flex items-center gap-1">
                                Lihat Semua <ArrowRight className="w-3.5 h-3.5" />
                            </a>
                        </div>
                        <div className="divide-y divide-slate-100">
                            {teams.length === 0 ? (
                                <p className="px-5 py-6 text-center text-slate-400 text-xs">Belum ada tim kerja.</p>
                            ) : (
                                teams.slice(0, 6).map((t) => (
                                    <div key={t.id} className="px-5 py-3 flex items-center justify-between text-sm">
                                        <span className="font-medium text-slate-800 truncate">{t.nama_tim}</span>
                                        <span className="text-xs text-slate-500 shrink-0">{t.pegawais_count ?? 0} org</span>
                                    </div>
                                ))
                            )}
                        </div>
                    </section>
                </div>
            </div>
        </AppLayout>
    );
}
