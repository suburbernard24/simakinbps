import React from 'react';
import { router } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import { Calendar, Printer, FileSpreadsheet } from 'lucide-react';

export default function CkpLaporan({
    kinerja = {},
    currentYear,
    currentMonth,
    daftarTahun = [],
    daftarBulan = {},
}) {
    const items = kinerja?.items || [];

    const handleFilter = (key, val) => {
        router.get(
            '/ckp/laporan',
            {
                tahun: key === 'tahun' ? val : currentYear,
                bulan: key === 'bulan' ? val : currentMonth,
            },
            { preserveState: true, replace: true }
        );
    };

    return (
        <AppLayout title="Laporan CKP">
            <div className="space-y-5">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 className="text-lg font-bold text-slate-900">Laporan Capaian Kinerja (CKP)</h2>
                        <p className="text-xs text-slate-500">
                            Rekapitulasi target, realisasi, dan nilai CKP untuk keperluan pencetakan laporan.
                        </p>
                    </div>
                    <div className="flex flex-wrap items-center gap-2">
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
                            href={`/ckp/export-excel?tahun=${currentYear}&bulan=${currentMonth}`}
                            className="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold"
                        >
                            <FileSpreadsheet className="w-4 h-4" /> Export Excel
                        </a>
                        <button
                            onClick={() => window.print()}
                            className="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-[#1565C0] hover:bg-[#0D47A1] text-white text-xs font-semibold"
                        >
                            <Printer className="w-4 h-4" /> Cetak
                        </button>
                    </div>
                </div>

                <div className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse">
                            <thead>
                                <tr className="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th className="px-4 py-3">Pegawai / Kegiatan</th>
                                    <th className="px-4 py-3">Target</th>
                                    <th className="px-4 py-3">Realisasi</th>
                                    <th className="px-4 py-3">Nilai CKP / Kualitas</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 text-xs">
                                {items.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="px-4 py-8 text-center text-slate-400">
                                            Belum ada data laporan CKP pada periode ini.
                                        </td>
                                    </tr>
                                ) : (
                                    items.map((item, idx) => (
                                        <tr key={item.id || item.pegawai?.id || idx} className="hover:bg-slate-50/70">
                                            <td className="px-4 py-3 font-semibold text-slate-900">
                                                {item.pegawai?.name || item.nama_pekerjaan || item.kegiatan || '—'}
                                            </td>
                                            <td className="px-4 py-3 text-slate-600">
                                                {item.kinerja?.total_target ?? item.target ?? 0} {item.satuan || ''}
                                            </td>
                                            <td className="px-4 py-3 text-slate-600">
                                                {item.kinerja?.total_realisasi ?? item.realisasi ?? 0} {item.satuan || ''}
                                            </td>
                                            <td className="px-4 py-3 font-semibold text-[#1565C0]">
                                                {item.kinerja?.nilai_ckp ?? item.kualitas ?? item.nilai_kualitas ?? '—'}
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
