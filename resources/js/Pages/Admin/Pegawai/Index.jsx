import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import { Search, Plus, UserCheck, UserX, Edit2 } from 'lucide-react';

export default function PegawaiIndex({ pegawais, teams = [], filters = {} }) {
    const [search, setSearch] = useState(filters.search || '');
    const [roleFilter, setRoleFilter] = useState(filters.role || '');

    const handleFilter = (e) => {
        e?.preventDefault();
        router.get(
            '/admin/pegawai',
            { search, role: roleFilter },
            { preserveState: true, replace: true }
        );
    };

    const items = pegawais?.data || [];
    const links = pegawais?.links || [];

    return (
        <AppLayout title="Data Pegawai">
            <div className="space-y-5">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 className="text-lg font-bold text-slate-900">Manajemen Data Pegawai</h2>
                        <p className="text-xs text-slate-500">
                            Kelola akun, role, tim kerja, dan status aktif pegawai BPS Kabupaten Manggarai.
                        </p>
                    </div>
                    <a
                        href="/admin/pegawai/create"
                        className="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-[#1565C0] hover:bg-[#0D47A1] text-white text-xs font-semibold transition-colors shrink-0"
                    >
                        <Plus className="w-4 h-4" />
                        Tambah Pegawai
                    </a>
                </div>

                <form
                    onSubmit={handleFilter}
                    className="bg-white border border-slate-200/80 rounded-xl p-4 flex flex-col sm:flex-row gap-3"
                >
                    <div className="relative flex-1">
                        <Search className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari nama, NIP, atau username..."
                            className="w-full pl-9 pr-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-[#1565C0]"
                        />
                    </div>
                    <select
                        value={roleFilter}
                        onChange={(e) => {
                            setRoleFilter(e.target.value);
                            router.get(
                                '/admin/pegawai',
                                { search, role: e.target.value },
                                { preserveState: true, replace: true }
                            );
                        }}
                        className="px-3 py-2 text-xs border border-slate-200 rounded-lg bg-white focus:outline-none focus:border-[#1565C0]"
                    >
                        <option value="">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="kepala_bps">Kepala BPS</option>
                        <option value="ketua_tim">Ketua Tim</option>
                        <option value="pegawai">Anggota Tim / Pegawai</option>
                    </select>
                    <button
                        type="submit"
                        className="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-colors"
                    >
                        Cari
                    </button>
                </form>

                <div className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse">
                            <thead>
                                <tr className="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th className="px-4 py-3">Pegawai</th>
                                    <th className="px-4 py-3">Username</th>
                                    <th className="px-4 py-3">Role</th>
                                    <th className="px-4 py-3">Tim Kerja</th>
                                    <th className="px-4 py-3">Status</th>
                                    <th className="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 text-xs">
                                {items.length === 0 ? (
                                    <tr>
                                        <td colSpan={6} className="px-4 py-8 text-center text-slate-400">
                                            Tidak ada data pegawai ditemukan.
                                        </td>
                                    </tr>
                                ) : (
                                    items.map((p) => (
                                        <tr key={p.id} className="hover:bg-slate-50/70">
                                            <td className="px-4 py-3">
                                                <p className="font-semibold text-slate-900">{p.name}</p>
                                                <p className="text-[11px] text-slate-500">{p.jabatan || '—'}</p>
                                            </td>
                                            <td className="px-4 py-3 font-mono text-slate-600">{p.username}</td>
                                            <td className="px-4 py-3">
                                                <span className="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#1565C0] capitalize">
                                                    {String(p.role || '').replace('_', ' ')}
                                                </span>
                                            </td>
                                            <td className="px-4 py-3 text-slate-600">{p.tim?.nama_tim || '—'}</td>
                                            <td className="px-4 py-3">
                                                {p.is_active ? (
                                                    <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                                                        <UserCheck className="w-3 h-3" /> Aktif
                                                    </span>
                                                ) : (
                                                    <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700">
                                                        <UserX className="w-3 h-3" /> Nonaktif
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 text-right">
                                                <a
                                                    href={`/admin/pegawai/${p.id}/edit`}
                                                    className="inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-100 font-medium"
                                                >
                                                    <Edit2 className="w-3 h-3" /> Edit
                                                </a>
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
                                Menampilkan {pegawais.from || 0}–{pegawais.to || 0} dari {pegawais.total || 0} pegawai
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
