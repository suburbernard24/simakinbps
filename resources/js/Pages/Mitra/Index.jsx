import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import { Search, Users } from 'lucide-react';

export default function MitraIndex({ mitras, filters = {} }) {
    const [search, setSearch] = useState(filters.search || '');
    const items = mitras?.data || [];
    const links = mitras?.links || [];

    const handleSearch = (e) => {
        e.preventDefault();
        router.get('/mitra', { search }, { preserveState: true, replace: true });
    };

    return (
        <AppLayout title="Mitra Statistik">
            <div className="space-y-5">
                <div>
                    <h2 className="text-lg font-bold text-slate-900">Data Mitra Statistik</h2>
                    <p className="text-xs text-slate-500">
                        Daftar mitra statistik BPS Kabupaten Manggarai beserta informasi kontak dan status keaktifan.
                    </p>
                </div>

                <form
                    onSubmit={handleSearch}
                    className="bg-white border border-slate-200/80 rounded-xl p-4 flex flex-col sm:flex-row gap-3"
                >
                    <div className="relative flex-1">
                        <Search className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari nama atau ID Sobat mitra..."
                            className="w-full pl-9 pr-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-[#1565C0]"
                        />
                    </div>
                    <button
                        type="submit"
                        className="px-4 py-2 rounded-lg bg-[#1565C0] hover:bg-[#0D47A1] text-white text-xs font-semibold"
                    >
                        Cari
                    </button>
                </form>

                <div className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse">
                            <thead>
                                <tr className="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th className="px-4 py-3">Nama Mitra</th>
                                    <th className="px-4 py-3">ID Sobat / NIK</th>
                                    <th className="px-4 py-3">Kecamatan</th>
                                    <th className="px-4 py-3">No. HP</th>
                                    <th className="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 text-xs">
                                {items.length === 0 ? (
                                    <tr>
                                        <td colSpan={5} className="px-4 py-8 text-center text-slate-400">
                                            Belum ada data mitra statistik.
                                        </td>
                                    </tr>
                                ) : (
                                    items.map((m) => (
                                        <tr key={m.id} className="hover:bg-slate-50/70">
                                            <td className="px-4 py-3">
                                                <div className="flex items-center gap-2">
                                                    <Users className="w-4 h-4 text-[#1565C0] shrink-0" />
                                                    <span className="font-semibold text-slate-900">{m.nama}</span>
                                                </div>
                                            </td>
                                            <td className="px-4 py-3 font-mono text-slate-600">{m.id_sobat || m.nik || '—'}</td>
                                            <td className="px-4 py-3 text-slate-600">{m.kecamatan || '—'}</td>
                                            <td className="px-4 py-3 text-slate-600">{m.no_hp || '—'}</td>
                                            <td className="px-4 py-3">
                                                <span
                                                    className={`inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold ${
                                                        m.is_active
                                                            ? 'bg-emerald-50 text-emerald-700'
                                                            : 'bg-slate-100 text-slate-500'
                                                    }`}
                                                >
                                                    {m.is_active ? 'Aktif' : 'Nonaktif'}
                                                </span>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    {links.length > 3 && (
                        <div className="px-4 py-3 border-t border-slate-200/70 flex flex-wrap items-center justify-between gap-2">
                            <p className="text-xs text-slate-500">
                                Menampilkan {mitras.from || 0}–{mitras.to || 0} dari {mitras.total || 0} mitra
                            </p>
                            <div className="flex flex-wrap gap-1">
                                {links.map((link, idx) => (
                                    <button
                                        key={idx}
                                        disabled={!link.url}
                                        onClick={() => link.url && router.visit(link.url, { preserveState: true })}
                                        dangerouslySetInnerHTML={{ __html: link.label }}
                                        className={`px-2.5 py-1 rounded text-xs font-medium border ${
                                            link.active
                                                ? 'bg-[#1565C0] text-white border-[#1565C0]'
                                                : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50 disabled:opacity-40'
                                        }`}
                                    />
                                ))}
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}
