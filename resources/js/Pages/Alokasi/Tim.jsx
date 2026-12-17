import React from 'react';
import { router } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import { Calendar, ClipboardList } from 'lucide-react';

export default function AlokasiTim({
    alokasi = [],
    currentYear,
    currentMonth,
    daftarTahun = [],
    daftarBulan = {},
}) {
    const items = Array.isArray(alokasi) ? alokasi : alokasi?.data || [];

    const handleFilter = (key, val) => {
        router.get(
            '/alokasi/tim',
            {
                tahun: key === 'tahun' ? val : currentYear,
                bulan: key === 'bulan' ? val : currentMonth,
            },
            { preserveState: true, replace: true }
        );
    };

    return (
        <AppLayout title="Alokasi Tim">
            <div className="space-y-5">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 className="text-lg font-bold text-slate-900">Alokasi Pekerjaan Tim</h2>
                        <p className="text-xs text-slate-500">
                            Daftar pekerjaan yang dialokasikan kepada anggota tim pada periode berjalan.
                        </p>
                    </div>
                    <div className="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                        <div className="flex items-center gap-2 bg-white border border-slate-200 rounded-lg px-3 py-1.5">
                            <Calendar className="w-4 h-4 text-slate-400" />
                            <select
                                value={currentMonth}
                                onChange={(e) => handleFilter('bulan', e.target.value)}
                                className="text-xs font-semibold text-slate-800 bg-transparent focus:outline-none"
                            >
                                {Object.entries(daftarBulan).map(([num, nama]) => (
                                    <option key={num} value={num}>
                                        {nama}
                                    </option>
                                ))}
                            </select>
                            <select
                                value={currentYear}
                                onChange={(e) => handleFilter('tahun', e.target.value)}
                                className="text-xs font-semibold text-slate-800 bg-transparent focus:outline-none"
                            >
                                {daftarTahun.map((y) => (
                                    <option key={y} value={y}>
                                        {y}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <a
                            href="/alokasi/template"
                            className="px-3 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold"
                        >
                            Download Template
                        </a>
                    </div>
                </div>

                <div className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse">
                            <thead>
                                <tr className="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th className="px-4 py-3">Kegiatan / Pekerjaan</th>
                                    <th className="px-4 py-3">Pegawai</th>
                                    <th className="px-4 py-3">Target</th>
                                    <th className="px-4 py-3">Realisasi</th>
                                    <th className="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 text-xs">
                                {items.length === 0 ? (
                                    <tr>
                                        <td colSpan={5} className="px-4 py-8 text-center text-slate-400">
                                            Belum ada alokasi pekerjaan pada periode ini.
                                        </td>
                                    </tr>
                                ) : (
                                    items.map((item) => (
                                        <tr key={item.id} className="hover:bg-slate-50/70">
                                            <td className="px-4 py-3">
                                                <div className="flex items-center gap-2">
                                                    <ClipboardList className="w-4 h-4 text-[#1565C0] shrink-0" />
                                                    <span className="font-semibold text-slate-900">
                                                        {item.nama_pekerjaan || item.kegiatan || '—'}
                                                    </span>
                                                </div>
                                            </td>
                                            <td className="px-4 py-3 text-slate-700">{item.pegawai?.name || '—'}</td>
                                            <td className="px-4 py-3 text-slate-600">
                                                {item.target ?? 0} {item.satuan || ''}
                                            </td>
                                            <td className="px-4 py-3 text-slate-600">
                                                {item.realisasi ?? 0} {item.satuan || ''}
                                            </td>
                                            <td className="px-4 py-3">
                                                <span className="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 capitalize">
                                                    {item.status || 'berjalan'}
                                                </span>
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
