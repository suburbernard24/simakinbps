import React from 'react';
import { router } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import { Calendar, Users } from 'lucide-react';

export default function AlokasiPegawai({
    rekapPegawai = [],
    currentYear,
    currentMonth,
    daftarTahun = [],
    daftarBulan = {},
}) {
    const handleFilter = (key, val) => {
        router.get(
            '/alokasi/pegawai',
            {
                tahun: key === 'tahun' ? val : currentYear,
                bulan: key === 'bulan' ? val : currentMonth,
            },
            { preserveState: true, replace: true }
        );
    };

    return (
        <AppLayout title="Alokasi Pegawai">
            <div className="space-y-5">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 className="text-lg font-bold text-slate-900">Rekap Alokasi Pekerjaan Pegawai</h2>
                        <p className="text-xs text-slate-500">
                            Ringkasan beban kerja dan realisasi per pegawai pada periode berjalan.
                        </p>
                    </div>
                    <div className="flex items-center gap-2 bg-white border border-slate-200 rounded-lg px-3 py-1.5 self-start sm:self-auto">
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
                </div>

                <div className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse">
                            <thead>
                                <tr className="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th className="px-4 py-3">Nama Pegawai</th>
                                    <th className="px-4 py-3">Total Pekerjaan</th>
                                    <th className="px-4 py-3">Selesai</th>
                                    <th className="px-4 py-3">Rata-rata Capaian</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 text-xs">
                                {rekapPegawai.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="px-4 py-8 text-center text-slate-400">
                                            Belum ada data alokasi pegawai pada periode ini.
                                        </td>
                                    </tr>
                                ) : (
                                    rekapPegawai.map((row, idx) => (
                                        <tr key={row.id || row.pegawai?.id || idx} className="hover:bg-slate-50/70">
                                            <td className="px-4 py-3">
                                                <div className="flex items-center gap-2">
                                                    <Users className="w-4 h-4 text-[#1565C0] shrink-0" />
                                                    <span className="font-semibold text-slate-900">
                                                        {row.pegawai?.name || row.name || row.nama || '—'}
                                                    </span>
                                                </div>
                                            </td>
                                            <td className="px-4 py-3 text-slate-700">{row.total_pekerjaan ?? row.total ?? 0}</td>
                                            <td className="px-4 py-3 text-slate-700">{row.selesai ?? row.pekerjaan_selesai ?? 0}</td>
                                            <td className="px-4 py-3 font-semibold text-[#1565C0]">
                                                {row.rata_rata_capaian ?? row.avg_capaian ?? row.nilai_ckp ?? '—'}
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
