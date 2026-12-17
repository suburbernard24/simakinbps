import React from 'react';
import { router } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import { Award, Calendar, CheckCircle2, Clock } from 'lucide-react';

export default function CkpIndex({
    ckp = [],
    ckp_tambahan = [],
    currentYear,
    currentMonth,
    avgNilaiCkp = 0,
    totalTarget = 0,
    totalRealisasi = 0,
}) {
    const months = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    const years = Array.from({ length: 5 }, (_, i) => new Date().getFullYear() + 1 - i);

    const handleFilter = (key, val) => {
        router.get(
            '/ckp',
            {
                tahun: key === 'tahun' ? val : currentYear,
                bulan: key === 'bulan' ? val : currentMonth,
            },
            { preserveState: true, replace: true }
        );
    };

    const allItems = [...(Array.isArray(ckp) ? ckp : []), ...(Array.isArray(ckp_tambahan) ? ckp_tambahan : [])];

    return (
        <AppLayout title="Capaian Kinerja (CKP)">
            <div className="space-y-5">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 className="text-lg font-bold text-slate-900">Capaian Kinerja Pegawai (CKP)</h2>
                        <p className="text-xs text-slate-500">
                            Daftar pekerjaan utama dan tambahan serta realisasi capaian kinerja Anda.
                        </p>
                    </div>
                    <div className="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                        <div className="flex items-center gap-2 bg-white border border-slate-200 rounded-lg px-3 py-1.5">
                            <Calendar className="w-4 h-4 text-slate-400" />
                            <select
                                value={currentMonth}
                                onChange={(e) => handleFilter('bulan', Number(e.target.value))}
                                className="text-xs font-semibold text-slate-800 bg-transparent focus:outline-none"
                            >
                                {months.map((m, idx) => (
                                    <option key={idx + 1} value={idx + 1}>
                                        {m}
                                    </option>
                                ))}
                            </select>
                            <select
                                value={currentYear}
                                onChange={(e) => handleFilter('tahun', Number(e.target.value))}
                                className="text-xs font-semibold text-slate-800 bg-transparent focus:outline-none"
                            >
                                {years.map((y) => (
                                    <option key={y} value={y}>
                                        {y}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <a
                            href={`/ckp/tambah-tambahan?tahun=${currentYear}&bulan=${currentMonth}`}
                            className="px-3 py-2 rounded-lg bg-[#1565C0] hover:bg-[#0D47A1] text-white text-xs font-semibold"
                        >
                            + Pekerjaan Tambahan
                        </a>
                        <a
                            href={`/ckp/cetak?tahun=${currentYear}&bulan=${currentMonth}`}
                            target="_blank"
                            rel="noreferrer"
                            className="px-3 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold"
                        >
                            Cetak CKP
                        </a>
                    </div>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div className="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center justify-between">
                        <div>
                            <p className="text-xs text-slate-500">Rata-rata Nilai CKP</p>
                            <p className="text-2xl font-bold text-[#1565C0] mt-1">{Number(avgNilaiCkp || 0).toFixed(2)}</p>
                        </div>
                        <Award className="w-8 h-8 text-[#1565C0]/30" />
                    </div>
                    <div className="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center justify-between">
                        <div>
                            <p className="text-xs text-slate-500">Total Target</p>
                            <p className="text-2xl font-bold text-slate-900 mt-1">{totalTarget}</p>
                        </div>
                        <Clock className="w-8 h-8 text-slate-300" />
                    </div>
                    <div className="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center justify-between">
                        <div>
                            <p className="text-xs text-slate-500">Total Realisasi</p>
                            <p className="text-2xl font-bold text-emerald-600 mt-1">{totalRealisasi}</p>
                        </div>
                        <CheckCircle2 className="w-8 h-8 text-emerald-500/30" />
                    </div>
                </div>

                <div className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse">
                            <thead>
                                <tr className="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th className="px-4 py-3">Kegiatan</th>
                                    <th className="px-4 py-3">Jenis</th>
                                    <th className="px-4 py-3">Target</th>
                                    <th className="px-4 py-3">Realisasi</th>
                                    <th className="px-4 py-3">Nilai Kualitas</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 text-xs">
                                {allItems.length === 0 ? (
                                    <tr>
                                        <td colSpan={5} className="px-4 py-8 text-center text-slate-400">
                                            Belum ada data CKP pada periode ini.
                                        </td>
                                    </tr>
                                ) : (
                                    allItems.map((item) => (
                                        <tr key={item.id} className="hover:bg-slate-50/70">
                                            <td className="px-4 py-3 font-semibold text-slate-900">
                                                {item.nama_pekerjaan || item.kegiatan || '—'}
                                            </td>
                                            <td className="px-4 py-3">
                                                <span className="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 capitalize">
                                                    {item.jenis_pekerjaan || 'utama'}
                                                </span>
                                            </td>
                                            <td className="px-4 py-3 text-slate-600">
                                                {item.target ?? 0} {item.satuan || ''}
                                            </td>
                                            <td className="px-4 py-3 text-slate-600">
                                                {item.realisasi ?? 0} {item.satuan || ''}
                                            </td>
                                            <td className="px-4 py-3 font-semibold text-[#1565C0]">
                                                {item.kualitas ?? item.nilai_kualitas ?? '—'}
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
