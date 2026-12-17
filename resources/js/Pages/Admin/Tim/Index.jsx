import React from 'react';
import { router } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import { Building2, Users, Calendar } from 'lucide-react';

export default function TimIndex({
    teams = [],
    selectedTahun,
    availableYears = [],
}) {
    const handleYearChange = (tahun) => {
        router.get('/admin/tim', { tahun }, { preserveState: true, replace: true });
    };

    return (
        <AppLayout title="Tim Kerja">
            <div className="space-y-5">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 className="text-lg font-bold text-slate-900">Manajemen Tim Kerja</h2>
                        <p className="text-xs text-slate-500">
                            Daftar tim kerja, ketua tim, dan jumlah anggota pada tahun {selectedTahun}.
                        </p>
                    </div>

                    {availableYears.length > 0 && (
                        <div className="flex items-center gap-2 bg-white border border-slate-200 rounded-lg px-3 py-1.5 self-start sm:self-auto">
                            <Calendar className="w-4 h-4 text-slate-400" />
                            <select
                                value={selectedTahun}
                                onChange={(e) => handleYearChange(Number(e.target.value))}
                                className="text-xs font-semibold text-slate-800 bg-transparent focus:outline-none"
                            >
                                {availableYears.map((y) => (
                                    <option key={y} value={y}>
                                        Tahun {y}
                                    </option>
                                ))}
                            </select>
                        </div>
                    )}
                </div>

                <div className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse">
                            <thead>
                                <tr className="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th className="px-5 py-3">Nama Tim</th>
                                    <th className="px-5 py-3">Ketua Tim</th>
                                    <th className="px-5 py-3">Anggota</th>
                                    <th className="px-5 py-3">Status</th>
                                    <th className="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 text-xs">
                                {teams.length === 0 ? (
                                    <tr>
                                        <td colSpan={5} className="px-5 py-8 text-center text-slate-400">
                                            Belum ada tim kerja pada tahun {selectedTahun}.
                                        </td>
                                    </tr>
                                ) : (
                                    teams.map((t) => (
                                        <tr key={t.id} className="hover:bg-slate-50/70">
                                            <td className="px-5 py-3.5">
                                                <div className="flex items-center gap-2.5">
                                                    <div className="w-8 h-8 rounded-lg bg-blue-50 text-[#1565C0] flex items-center justify-center shrink-0">
                                                        <Building2 className="w-4 h-4" />
                                                    </div>
                                                    <span className="font-semibold text-slate-900">{t.nama_tim}</span>
                                                </div>
                                            </td>
                                            <td className="px-5 py-3.5 text-slate-700">
                                                {t.ketua?.name || '—'}
                                            </td>
                                            <td className="px-5 py-3.5">
                                                <span className="inline-flex items-center gap-1 text-slate-600 font-medium">
                                                    <Users className="w-3.5 h-3.5 text-slate-400" />
                                                    {t.pegawais_count ?? t.memberships_count ?? 0} orang
                                                </span>
                                            </td>
                                            <td className="px-5 py-3.5">
                                                <span
                                                    className={`inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold ${
                                                        t.is_active
                                                            ? 'bg-emerald-50 text-emerald-700'
                                                            : 'bg-slate-100 text-slate-500'
                                                    }`}
                                                >
                                                    {t.is_active ? 'Aktif' : 'Nonaktif'}
                                                </span>
                                            </td>
                                            <td className="px-5 py-3.5 text-right">
                                                <a
                                                    href={`/admin/tim/${t.id}/anggota`}
                                                    className="inline-flex items-center px-3 py-1 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-100 font-medium"
                                                >
                                                    Kelola Anggota
                                                </a>
                                            </td>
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
