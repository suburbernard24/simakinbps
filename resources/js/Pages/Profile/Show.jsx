import React from 'react';
import { useForm, usePage } from '@inertiajs/react';
import AppLayout from '../../Layouts/AppLayout';
import { Save, UserCircle } from 'lucide-react';

export default function ProfileShow({ user }) {
    const { flash } = usePage().props;
    const { data, setData, post, processing, errors } = useForm({
        name: user?.name || '',
        jabatan: user?.jabatan || '',
        golongan: user?.golongan || '',
        email: user?.email || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/profile/update');
    };

    return (
        <AppLayout title="Profil Saya">
            <div className="max-w-3xl space-y-6">
                {flash?.success && (
                    <div className="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                        {flash.success}
                    </div>
                )}

                <div className="bg-white border border-slate-200/80 rounded-xl p-6 flex items-center gap-4">
                    <div className="w-14 h-14 rounded-xl bg-[#0A2540] text-white flex items-center justify-center shrink-0">
                        <UserCircle className="w-8 h-8" />
                    </div>
                    <div>
                        <h2 className="text-lg font-bold text-slate-900">{user?.name}</h2>
                        <p className="text-xs text-slate-500 capitalize">
                            {String(user?.role || '').replace('_', ' ')} • @{user?.username}
                        </p>
                    </div>
                </div>

                <form onSubmit={handleSubmit} className="bg-white border border-slate-200/80 rounded-xl p-6 space-y-4">
                    <h3 className="text-sm font-semibold text-slate-900 border-b border-slate-100 pb-3">
                        Edit Informasi Profil
                    </h3>

                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                            <input
                                type="text"
                                value={data.name}
                                onChange={(e) => setData('name', e.target.value)}
                                className="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-[#1565C0]"
                            />
                            {errors.name && <p className="text-[11px] text-rose-600 mt-1">{errors.name}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                            <input
                                type="email"
                                value={data.email}
                                onChange={(e) => setData('email', e.target.value)}
                                className="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-[#1565C0]"
                            />
                            {errors.email && <p className="text-[11px] text-rose-600 mt-1">{errors.email}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Jabatan</label>
                            <input
                                type="text"
                                value={data.jabatan}
                                onChange={(e) => setData('jabatan', e.target.value)}
                                className="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-[#1565C0]"
                            />
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Golongan / Pangkat</label>
                            <input
                                type="text"
                                value={data.golongan}
                                onChange={(e) => setData('golongan', e.target.value)}
                                className="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-[#1565C0]"
                            />
                        </div>
                    </div>

                    <div className="pt-2 flex justify-end">
                        <button
                            type="submit"
                            disabled={processing}
                            className="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#1565C0] hover:bg-[#0D47A1] text-white text-xs font-semibold disabled:opacity-50"
                        >
                            <Save className="w-4 h-4" />
                            {processing ? 'Menyimpan...' : 'Simpan Perubahan'}
                        </button>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}
