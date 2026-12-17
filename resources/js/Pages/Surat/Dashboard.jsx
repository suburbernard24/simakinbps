import React from 'react';
import AppLayout from '../../Layouts/AppLayout';
import { Mail, FileText, Send, Inbox } from 'lucide-react';

export default function SuratDashboard({ stats = {}, recentSurats = [] }) {
    const kpis = [
        { label: 'Total Surat', value: stats.total ?? 0, icon: Mail, tone: 'text-blue-600 bg-blue-50 border-blue-200/70' },
        { label: 'Surat Masuk', value: stats.masuk ?? 0, icon: Inbox, tone: 'text-teal-600 bg-teal-50 border-teal-200/70' },
        { label: 'Surat Keluar', value: stats.keluar ?? 0, icon: Send, tone: 'text-amber-600 bg-amber-50 border-amber-200/70' },
        { label: 'Draft / Proses', value: stats.draft ?? 0, icon: FileText, tone: 'text-slate-700 bg-slate-100 border-slate-200' },
    ];

    return (
        <AppLayout title="e-Surat BPS">
            <div className="space-y-6">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 className="text-lg font-bold text-slate-900">Dashboard e-Surat BPS</h2>
                        <p className="text-xs text-slate-500">
                            Ringkasan pengelolaan surat masuk, surat keluar, dan penomoran surat.
                        </p>
                    </div>
                    <a
                        href="/surat/create"
                        className="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#1565C0] hover:bg-[#0D47A1] text-white text-xs font-semibold shrink-0"
                    >
                        + Buat Surat Baru
                    </a>
                </div>

                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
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
                </div>

                <div className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                    <div className="px-5 py-4 border-b border-slate-200/70 flex items-center justify-between">
                        <h3 className="text-sm font-semibold text-slate-900">Surat Terbaru</h3>
                        <a href="/surat" className="text-xs font-semibold text-[#1565C0] hover:underline">
                            Lihat Semua
                        </a>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse">
                            <thead>
                                <tr className="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th className="px-4 py-3">Nomor Surat</th>
                                    <th className="px-4 py-3">Perihal</th>
                                    <th className="px-4 py-3">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 text-xs">
                                {recentSurats.length === 0 ? (
                                    <tr>
                                        <td colSpan={3} className="px-4 py-8 text-center text-slate-400">
                                            Belum ada data surat.
                                        </td>
                                    </tr>
                                ) : (
                                    recentSurats.map((s) => (
                                        <tr key={s.id} className="hover:bg-slate-50/70">
                                            <td className="px-4 py-3 font-mono text-slate-700">{s.nomor_surat || '—'}</td>
                                            <td className="px-4 py-3 font-semibold text-slate-900">{s.perihal || '—'}</td>
                                            <td className="px-4 py-3 text-slate-500">{s.tanggal_surat || '—'}</td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
