import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import { Calendar, FileCheck2, Check } from 'lucide-react';

export default function CkpNilai({
    ckp = [],
    ckp_tambahan = [],
    currentYear,
    currentMonth,
    daftarTahun = [],
    daftarBulan = {},
}) {
    const allItems = [...(Array.isArray(ckp) ? ckp : []), ...(Array.isArray(ckp_tambahan) ? ckp_tambahan : [])];
    const [scores, setScores] = useState({});

    const handleSaveScore = (id, currentVal) => {
        const nilai = scores[id] ?? currentVal ?? 100;
        router.post(`/ckp/nilai/${id}`, { nilai_kualitas: nilai }, { preserveScroll: true });
    };

    const handleFilter = (key, val) => {
        router.get(
            '/ckp/nilai',
            {
                tahun: key === 'tahun' ? val : currentYear,
                bulan: key === 'bulan' ? val : currentMonth,
            },
            { preserveState: true, replace: true }
        );
    };

    return (
        <AppLayout title="Penilaian Kinerja">
            <div className="space-y-5">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 className="text-lg font-bold text-slate-900">Penilaian Capaian Kinerja</h2>
                        <p className="text-xs text-slate-500">
                            Evaluasi dan berikan nilai kualitas terhadap realisasi pekerjaan pegawai.
                        </p>
                    </div>
                    <div className="flex items-center gap-2 bg-white border border-slate-200 rounded-lg px-3 py-1.5 self-start sm:self-auto">
                        <Calendar className="w-4 h-4 text-slate-400" />
                        <select
                            value={currentMonth}
                            onChange={(e) => handleFilter('bulan', Number(e.target.value))}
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
                            onChange={(e) => handleFilter('tahun', Number(e.target.value))}
                            className="text-xs font-semibold text-slate-800 bg-transparent focus:outline-none"
                        >
                            {daftarTahun.map((y) => (
                                <option key={y} value={y}>
                                    {y}
                                </option>
                            ))}
                        </select>
                    </div>
                </div>

                <div className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse">
                            <thead>
                                <tr className="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th className="px-4 py-3">Pegawai</th>
                                    <th className="px-4 py-3">Pekerjaan</th>
                                    <th className="px-4 py-3">Realisasi</th>
                                    <th className="px-4 py-3">Nilai Kualitas</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 text-xs">
                                {allItems.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="px-4 py-8 text-center text-slate-400">
                                            Belum ada pekerjaan yang perlu dinilai pada periode ini.
                                        </td>
                                    </tr>
                                ) : (
                                    allItems.map((item) => (
                                        <tr key={item.id} className="hover:bg-slate-50/70">
                                            <td className="px-4 py-3 font-medium text-slate-900">
                                                {item.pegawai?.name || '—'}
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="flex items-center gap-2">
                                                    <FileCheck2 className="w-4 h-4 text-[#1565C0] shrink-0" />
                                                    <span className="text-slate-800">
                                                        {item.nama_pekerjaan || item.kegiatan || '—'}
                                                    </span>
                                                </div>
                                            </td>
                                            <td className="px-4 py-3 text-slate-600">
                                                {item.realisasi ?? 0} / {item.target ?? 0} {item.satuan || ''}
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="flex items-center gap-2">
                                                    <input
                                                        type="number"
                                                        min="0"
                                                        max="100"
                                                        defaultValue={item.kualitas ?? item.nilai_kualitas ?? ''}
                                                        onChange={(e) => setScores({ ...scores, [item.id]: e.target.value })}
                                                        placeholder="0-100"
                                                        className="w-20 px-2 py-1 text-xs border border-slate-200 rounded-md focus:outline-none focus:border-[#1565C0]"
                                                    />
                                                    <button
                                                        type="button"
                                                        onClick={() => handleSaveScore(item.id, item.kualitas ?? item.nilai_kualitas)}
                                                        className="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-[#1565C0] hover:bg-[#0D47A1] text-white text-xs font-semibold"
                                                    >
                                                        <Check className="w-3 h-3" /> Simpan
                                                    </button>
                                                </div>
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
