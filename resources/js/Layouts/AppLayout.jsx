import React, { useState } from 'react';
import { Link, usePage, router } from '@inertiajs/react';
import {
    LayoutDashboard,
    Users,
    Building2,
    ClipboardList,
    CheckSquare,
    FileCheck2,
    Award,
    UserCircle,
    LogOut,
    Menu,
    X,
    ChevronRight,
    ChevronDown,
} from 'lucide-react';

export default function AppLayout({ title, children }) {
    const { auth } = usePage().props;
    const user = auth?.user;
    const [sidebarOpen, setSidebarOpen] = useState(false);
    const [alokasiOpen, setAlokasiOpen] = useState(true);
    const [ckpOpen, setCkpOpen] = useState(true);

    const role = user?.role || 'pegawai';
    const isAdmin = role === 'admin';
    const isKepala = role === 'kepala_bps' || user?.is_kepala_bps;
    const isKetua = role === 'ketua_tim' || user?.is_ketua_tim;

    const handleLogout = (e) => {
        e.preventDefault();
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/logout';
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (token) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = '_token';
            input.value = token;
            form.appendChild(input);
        }
        document.body.appendChild(form);
        form.submit();
    };

    const navGroups = [
        ...(isAdmin
            ? [
                  {
                      label: 'Utama',
                      items: [
                          { label: 'Dashboard Admin', href: '/admin/dashboard', icon: LayoutDashboard, inertia: true },
                      ],
                  },
                  {
                      label: 'Kelola Sistem',
                      items: [
                          { label: 'Kelola Pegawai', href: '/admin/pegawai', icon: Users, inertia: true },
                          { label: 'Kelola Tim BPS', href: '/admin/tim', icon: Building2, inertia: true },
                          { label: 'Hari Kerja Aktif', href: '/admin/hari-kerja', icon: ClipboardList, inertia: false },
                          { label: 'Pengaturan Honor Mitra', href: '/admin/honor-mitra', icon: Award, inertia: false },
                          { label: 'Pengaturan Tampilan', href: '/admin/tampilan', icon: FileCheck2, inertia: false },
                          { label: 'Pengumuman', href: '/admin/pengumuman', icon: FileCheck2, inertia: false },
                          { label: 'Front Office (NATAS)', href: '/admin/frontend', icon: Building2, inertia: false },
                          { label: 'Antrian PST', href: '/admin/antrian', icon: Users, inertia: false },
                          { label: 'Konsultasi Q&A', href: '/admin/konsultasi', icon: ClipboardList, inertia: false },
                          { label: 'Katalog Publikasi', href: '/admin/publikasi', icon: FileCheck2, inertia: false },
                      ],
                  },
                  {
                      label: 'Layanan Surat',
                      items: [
                          { label: 'e-Surat BPS', href: '/surat/dashboard', icon: FileCheck2, inertia: false },
                      ],
                  },
              ]
            : [
                  {
                      label: 'Utama',
                      items: [
                          { label: 'Dashboard', href: '/dashboard', icon: LayoutDashboard, inertia: true },
                      ],
                  },
                  {
                      label: 'Alokasi & Kinerja',
                      items: [
                          {
                              label: 'Alokasi Pekerjaan',
                              icon: ClipboardList,
                              isDropdown: true,
                              open: alokasiOpen,
                              onToggle: () => setAlokasiOpen(!alokasiOpen),
                              children: [
                                  { label: 'Alokasi Kinerja', href: '/alokasi/tim', inertia: true },
                                  { label: 'Rekap Kinerja', href: '/alokasi/pegawai', inertia: true },
                              ],
                          },
                          { label: 'Kalender Pekerjaan', href: '/alokasi/kalender', icon: ClipboardList, inertia: true },
                          {
                              label: 'Capaian Kinerja (CKP)',
                              icon: Award,
                              isDropdown: true,
                              open: ckpOpen,
                              onToggle: () => setCkpOpen(!ckpOpen),
                              children: [
                                  { label: 'CKP Saya', href: '/ckp', inertia: true },
                                  ...(isKepala || isKetua
                                      ? [{ label: 'Penilaian Kinerja', href: '/ckp/nilai', inertia: true }]
                                      : []),
                                  ...(isKepala
                                      ? [{ label: 'Approval CKP', href: '/ckp/approval', inertia: true }]
                                      : []),
                                  { label: 'Laporan CKP', href: '/ckp/laporan', inertia: true },
                              ],
                          },
                      ],
                  },
                  {
                      label: 'Menu Lainnya',
                      items: [
                          { label: 'Data Pegawai', href: '/admin/pegawai', icon: Users, inertia: false },
                          { label: 'Tim Kerja', href: '/admin/tim', icon: Building2, inertia: false },
                          { label: 'Mitra Statistik', href: '/mitra', icon: Users, inertia: true },
                          { label: 'e-Surat BPS', href: '/surat/dashboard', icon: FileCheck2, inertia: false },
                      ],
                  },
              ]),
        {
            label: 'Akun',
            items: [{ label: 'Profil Saya', href: '/profile', icon: UserCircle, inertia: true }],
        },
    ];

    const currentPath = typeof window !== 'undefined' ? window.location.pathname : '';

    return (
        <div className="min-h-screen bg-slate-50 flex">
            {sidebarOpen && (
                <div
                    className="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs lg:hidden"
                    onClick={() => setSidebarOpen(false)}
                />
            )}

            <aside
                className={`fixed inset-y-0 left-0 z-50 w-68 bg-white border-r border-slate-200/80 flex flex-col transition-transform duration-200 lg:translate-x-0 ${
                    sidebarOpen ? 'translate-x-0' : '-translate-x-full'
                }`}
            >
                <div className="h-16 px-5 flex items-center justify-between border-b border-slate-200/70">
                    <Link href="/dashboard" className="flex items-center gap-2.5">
                        <div className="w-8 h-8 rounded-lg bg-[#0A2540] text-white flex items-center justify-center font-bold text-sm">
                            S
                        </div>
                        <div className="leading-tight">
                            <span className="block text-sm font-bold text-slate-900 tracking-tight">SIMAKINBPS</span>
                            <span className="block text-[10px] font-medium text-slate-500">BPS Kab. Manggarai</span>
                        </div>
                    </Link>
                    <button
                        onClick={() => setSidebarOpen(false)}
                        className="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100"
                    >
                        <X className="w-5 h-5" />
                    </button>
                </div>

                <nav className="flex-1 overflow-y-auto px-3 py-4 space-y-6">
                    {navGroups.map((group) => (
                        <div key={group.label}>
                            <p className="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                {group.label}
                            </p>
                            <div className="space-y-1">
                                {group.items.map((item) => {
                                    if (item.isDropdown) {
                                        const Icon = item.icon;
                                        return (
                                            <div key={item.label} className="space-y-1">
                                                <button
                                                    type="button"
                                                    onClick={item.onToggle}
                                                    className="w-full flex items-center justify-between px-3 py-2 rounded-lg text-[13px] font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors"
                                                >
                                                    <span className="flex items-center gap-2.5">
                                                        <Icon className="w-4 h-4 shrink-0" />
                                                        <span>{item.label}</span>
                                                    </span>
                                                    {item.open ? (
                                                        <ChevronDown className="w-3.5 h-3.5 text-slate-400" />
                                                    ) : (
                                                        <ChevronRight className="w-3.5 h-3.5 text-slate-400" />
                                                    )}
                                                </button>
                                                {item.open && (
                                                    <div className="pl-7 space-y-1">
                                                        {item.children.map((sub) => {
                                                            const subActive = currentPath === sub.href;
                                                            return (
                                                                <Link
                                                                    key={sub.href}
                                                                    href={sub.href}
                                                                    className={`block px-3 py-1.5 rounded-lg text-xs font-medium transition-colors ${
                                                                        subActive
                                                                            ? 'bg-[#1565C0] text-white'
                                                                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
                                                                    }`}
                                                                >
                                                                    {sub.label}
                                                                </Link>
                                                            );
                                                        })}
                                                    </div>
                                                )}
                                            </div>
                                        );
                                    }

                                    const Icon = item.icon;
                                    const isActive = currentPath === item.href;
                                    const classes = `flex items-center justify-between px-3 py-2 rounded-lg text-[13px] font-medium transition-colors ${
                                        isActive
                                            ? 'bg-[#1565C0] text-white'
                                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
                                    }`;

                                    return item.inertia ? (
                                        <Link key={item.href} href={item.href} className={classes}>
                                            <span className="flex items-center gap-2.5">
                                                <Icon className="w-4 h-4 shrink-0" />
                                                <span>{item.label}</span>
                                            </span>
                                            {isActive && <ChevronRight className="w-3.5 h-3.5 opacity-80" />}
                                        </Link>
                                    ) : (
                                        <a key={item.href} href={item.href} className={classes}>
                                            <span className="flex items-center gap-2.5">
                                                <Icon className="w-4 h-4 shrink-0" />
                                                <span>{item.label}</span>
                                            </span>
                                            {isActive && <ChevronRight className="w-3.5 h-3.5 opacity-80" />}
                                        </a>
                                    );
                                })}
                            </div>
                        </div>
                    ))}
                </nav>

                <div className="p-3 border-t border-slate-200/70">
                    <div className="p-2.5 rounded-xl bg-slate-50 border border-slate-200/70 flex items-center justify-between gap-2">
                        <div className="min-w-0">
                            <p className="text-xs font-semibold text-slate-900 truncate">{user?.name || 'Pengguna'}</p>
                            <p className="text-[11px] text-slate-500 capitalize truncate">
                                {role.replace('_', ' ')}
                            </p>
                        </div>
                        <button
                            onClick={handleLogout}
                            title="Keluar"
                            className="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                        >
                            <LogOut className="w-4 h-4" />
                        </button>
                    </div>
                </div>
            </aside>

            <div className="flex-1 lg:pl-68 flex flex-col min-w-0">
                <header className="sticky top-0 z-30 h-16 bg-white/90 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-6 flex items-center justify-between">
                    <div className="flex items-center gap-3">
                        <button
                            onClick={() => setSidebarOpen(true)}
                            className="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100"
                        >
                            <Menu className="w-5 h-5" />
                        </button>
                        <h1 className="text-base sm:text-lg font-semibold text-slate-900 truncate">
                            {title || 'Dashboard'}
                        </h1>
                    </div>
                </header>

                <main className="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto">
                    {children}
                </main>
            </div>
        </div>
    );
}
