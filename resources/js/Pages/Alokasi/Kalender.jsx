import React from 'react';
import AppLayout from '../../Layouts/AppLayout';
import { CalendarDays } from 'lucide-react';

export default function AlokasiKalender({ alokasi = [] }) {
    const items = Array.isArray(alokasi) ? alokasi : alokasi?.data || [];

    return (
        <AppLayout title="Kalender Pekerjaan">
            <div className="space-y-5">
                <div>
                    <h2 className="text-lg font-bold text-slate-900">Kalender Pekerjaan</h2>
                    <p className="text-xs text-slate-500">
                        Jadwal pelaksanaan pekerjaan utama dan tambahan di BPS Kabupaten Manggarai.
                    </p>
                </div>

                <div className="bg-white border border-slate-200/80 rounded-xl overflow-hidden">
                    <div className="divide-y divide-slate-100">
                        {items.length === 0 ? (
                            <p className="px-5 py-8 text-center text-slate-400 text-xs">
                                Belum ada jadwal pekerjaan.
                            </p>
                        ) : (
                            items.map((item) => (
                                <div key={item.id} className="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-slate-50/70">
                                    <div className="flex items-center gap-3 min-w-0">
                                        <div className="w-9 h-9 rounded-lg bg-blue-50 text-[#1565C0] flex items-center justify-center shrink-0">
                                            <CalendarDays className="w-4 h-4" />
                                        </div>
                                        <div className="min-w-0">
                                            <p className="text-xs font-semibold text-slate-900 truncate">
                                                {item.nama_pekerjaan || item.kegiatan || '—'}
                                            </p>
                                            <p className="text-[11px] text-slate-500">
                                                {item.pegawai?.name || '—'} • {item.tanggal_mulai || '—'} s/d {item.tanggal_selesai || '—'}
                                            </p>
                                        </div>
                                    </div>
                                    <span className="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 capitalize shrink-0">
                                        {item.jenis_pekerjaan || 'utama'}
                                    </span>
                                </div>
                            ))
                        )}
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
