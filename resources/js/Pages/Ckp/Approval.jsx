import React from 'react';
import { router } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import { Calendar, CheckCircle2, XCircle, Clock } from 'lucide-react';

export default function CkpApproval({
    approvals = [],
    currentYear,
    currentMonth,
    daftarTahun = [],
    daftarBulan = {},
}) {
    const items = Array.isArray(approvals) ? approvals : approvals?.data || [];

    const handleFilter = (key, val) => {
        router.get(
            '/ckp/approval',
            {
                tahun: key === 'tahun' ? val : currentYear,
                bulan: key === 'bulan' ? val : currentMonth,
            },
            { preserveState: true, replace: true }
        );
    };

    const handleApprove = (id) => {
        router.post(`/ckp/approval/${id}/approve`, {}, { preserveScroll: true });
    };

    return (
        <AppLayout title="Approval CKP">
            <div className="space-y-5">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 className="text-lg font-bold text-slate-900">Persetujuan CKP Pegawai</h2>
                        <p className="text-xs text-slate-500">
                            Periksa dan setujui pengajuan CKP-T serta CKP-R pegawai.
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
                                    <th className="px-4 py-3">Jenis</th>
                                    <th className="px-4 py-3">Status</th>
                                    <th className="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 text-xs">
                                {items.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="px-4 py-8 text-center text-slate-400">
                                            Belum ada pengajuan CKP pada periode ini.
                                        </td>
                                    </tr>
                                ) : (
                                    items.map((item) => (
                                        <tr key={item.id} className="hover:bg-slate-50/70">
                                            <td className="px-4 py-3 font-semibold text-slate-900">
                                                {item.user?.name || item.pegawai?.name || '—'}
                                            </td>
                                            <td className="px-4 py-3 uppercase text-slate-600">
                                                {item.jenis || 'CKP'}
                                            </td>
                                            <td className="px-4 py-3">
                                                {item.status === 'approved' ? (
                                                    <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                                                        <CheckCircle2 className="w-3 h-3" /> Disetujui
                                                    </span>
                                                ) : item.status === 'rejected' ? (
                                                    <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700">
                                                        <XCircle className="w-3 h-3" /> Ditolak
                                                    </span>
                                                ) : (
                                                    <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">
                                                        <Clock className="w-3 h-3" /> Menunggu
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 text-right">
                                                {item.status !== 'approved' && (
                                                    <button
                                                        onClick={() => handleApprove(item.id)}
                                                        className="px-3 py-1 rounded-md bg-[#1565C0] hover:bg-[#0D47A1] text-white font-semibold"
                                                    >
                                                        Setujui
                                                    </button>
                                                )}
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
