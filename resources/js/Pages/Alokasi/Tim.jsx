import React, { useState } from 'react';
import { router, useForm } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import { Calendar, ClipboardList, Plus, X } from 'lucide-react';

export default function AlokasiTim({
    alokasi = [],
    pegawais = [],
    currentYear,
    currentMonth,
    daftarTahun = [],
    daftarBulan = {},
}) {
    const items = Array.isArray(alokasi) ? alokasi : alokasi?.data || [];
    const [showModal, setShowModal] = useState(false);
    const { data, setData, post, processing, reset } = useForm({
        user_id: '',
        nama_pekerjaan: '',
        target: 1,
        satuan: 'Dokumen',
        tahun: currentYear,
        bulan: currentMonth,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/alokasi', {
            onSuccess: () => {
                reset();
                setShowModal(false);
            },
        });
    };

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
                        <button
                            type="button"
                            onClick={() => setShowModal(true)}
                            className="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-[#1565C0] hover:bg-[#0D47A1] text-white text-xs font-semibold"
                        >
                            <Plus className="w-4 h-4" /> Alokasikan Pekerjaan
                        </button>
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

            {showModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
                    <div className="bg-white rounded-xl border border-slate-200 w-full max-w-md p-5 space-y-4">
                        <div className="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h3 className="text-sm font-bold text-slate-900">Alokasikan Pekerjaan</h3>
                            <button onClick={() => setShowModal(false)} className="text-slate-400 hover:text-slate-600">
                                <X className="w-4 h-4" />
                            </button>
                        </div>
                        <form onSubmit={handleSubmit} className="space-y-3">
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">Pegawai</label>
                                <select
                                    required
                                    value={data.user_id}
                                    onChange={(e) => setData('user_id', e.target.value)}
                                    className="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg"
                                >
                                    <option value="">Pilih Pegawai...</option>
                                    {pegawais.map((p) => (
                                        <option key={p.id} value={p.id}>
                                            {p.name}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">Nama Pekerjaan</label>
                                <input
                                    type="text"
                                    required
                                    value={data.nama_pekerjaan}
                                    onChange={(e) => setData('nama_pekerjaan', e.target.value)}
                                    className="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg"
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label className="block text-xs font-semibold text-slate-700 mb-1">Target</label>
                                    <input
                                        type="number"
                                        min="1"
                                        required
                                        value={data.target}
                                        onChange={(e) => setData('target', e.target.value)}
                                        className="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-semibold text-slate-700 mb-1">Satuan</label>
                                    <input
                                        type="text"
                                        required
                                        value={data.satuan}
                                        onChange={(e) => setData('satuan', e.target.value)}
                                        className="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg"
                                    />
                                </div>
                            </div>
                            <div className="flex justify-end gap-2 pt-2">
                                <button
                                    type="button"
                                    onClick={() => setShowModal(false)}
                                    className="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={processing}
                                    className="px-4 py-2 rounded-lg bg-[#1565C0] hover:bg-[#0D47A1] text-white text-xs font-semibold disabled:opacity-50"
                                >
                                    {processing ? 'Menyimpan...' : 'Simpan'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
