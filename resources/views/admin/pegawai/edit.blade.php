@extends('layouts.app')

@section('title', 'Edit Pegawai')
@section('page_title', 'Edit Data Pegawai')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-black text-slate-900">Perbarui Data Pegawai: {{ $pegawai->name }}</h2>
            <p class="text-xs text-slate-500">Edit informasi dasar, role, jabatan, tim kerja, atau reset password</p>
        </div>
        <div class="flex items-center gap-2">
            @if($pegawai->id !== auth()->id())
                <form method="POST" action="{{ route('admin.pegawai.destroy', $pegawai->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pegawai \'{{ $pegawai->name }}\' secara permanen? Akun ini tidak akan dapat login kembali.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition flex items-center gap-1.5 border border-rose-200">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Hapus User</span>
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.pegawai.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
            <p class="font-bold flex items-center gap-1.5"><i class="fa-solid fa-circle-exclamation"></i> Terdapat kesalahan pengisian:</p>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.pegawai.update', $pegawai->id) }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap & Gelar <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $pegawai->name) }}" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Induk Pegawai (NIP)</label>
                    <input type="text" name="nip" value="{{ old('nip', $pegawai->nip) }}" class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Username Login <span class="text-rose-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $pegawai->username) }}" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email Resmi</label>
                    <input type="email" name="email" value="{{ old('email', $pegawai->email) }}" class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">No. Handphone / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $pegawai->no_hp ?? $pegawai->no_whatsapp) }}" placeholder="Contoh: 081234567890" class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}" class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Golongan / Pangkat</label>
                    <input type="text" name="golongan" value="{{ old('golongan', $pegawai->golongan) }}" class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div x-data="{ showPass: false }">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ganti Password (Kosongkan jika tidak diubah)</label>
                    <div class="relative">
                        <input :type="showPass ? 'text' : 'password'" name="password" placeholder="Biarkan kosong jika tidak ganti" class="w-full text-xs font-semibold px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-bps-blue transition focus:outline-none" title="Lihat / Sembunyikan Password">
                            <i class="fa-solid" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Role Akses Sistem <span class="text-rose-500">*</span></label>
                    <select name="role" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <option value="pegawai" {{ old('role', $pegawai->role) === 'pegawai' || old('role', $pegawai->role) === 'anggota_tim' ? 'selected' : '' }}>Anggota Tim</option>
                        <option value="ketua_tim" {{ old('role', $pegawai->role) === 'ketua_tim' ? 'selected' : '' }}>Ketua Tim</option>
                        <option value="kepala_bps" {{ old('role', $pegawai->role) === 'kepala_bps' ? 'selected' : '' }}>Kepala BPS</option>
                        <option value="admin" {{ old('role', $pegawai->role) === 'admin' ? 'selected' : '' }}>Administrator Sistem</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tim Kerja BPS</label>
                    <select name="tim_id" class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <option value="">-- Tanpa Tim (Lintas / Pimpinan) --</option>
                        @foreach($teams as $t)
                            <option value="{{ $t->id }}" {{ old('tim_id', $pegawai->tim_id) == $t->id ? 'selected' : '' }}>{{ $t->nama_tim }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col justify-center space-y-2 pt-4">
                    <p class="text-xs font-bold text-slate-700 uppercase tracking-wider">Status Akun</p>
                    <div class="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-slate-50">
                        <span class="w-2 h-2 rounded-full {{ $pegawai->is_active ? 'bg-emerald-500' : 'bg-red-400' }}"></span>
                        <span class="text-xs font-bold {{ $pegawai->is_active ? 'text-emerald-700' : 'text-red-600' }}">
                            {{ $pegawai->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <span class="text-[11px] text-slate-400 ml-1">— Ubah via tombol aksi di halaman Kelola Pegawai</span>
                    </div>
                </div>
            </div>

            <!-- Section: Data Pelengkap Pegawai -->
            <div class="pt-6 border-t border-slate-100" x-data="{ 
                pendidikan: '{{ in_array(old('pendidikan_terakhir', $pegawai->pendidikan_terakhir), ['SMA/SMK', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3']) ? old('pendidikan_terakhir', $pegawai->pendidikan_terakhir) : (old('pendidikan_terakhir', $pegawai->pendidikan_terakhir) ? 'Lainnya' : '') }}',
                pendidikanCustom: '{{ !in_array(old('pendidikan_terakhir', $pegawai->pendidikan_terakhir), ['', 'SMA/SMK', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3']) ? old('pendidikan_terakhir', $pegawai->pendidikan_terakhir) : '' }}',
                bank: '{{ in_array(old('nama_bank', $pegawai->nama_bank), ['BRI', 'BNI', 'Mandiri', 'BCA', 'BTN', 'BSI', 'Bank NTT']) ? old('nama_bank', $pegawai->nama_bank) : (old('nama_bank', $pegawai->nama_bank) ? 'Lainnya' : '') }}',
                bankCustom: '{{ !in_array(old('nama_bank', $pegawai->nama_bank), ['', 'BRI', 'BNI', 'Mandiri', 'BCA', 'BTN', 'BSI', 'Bank NTT']) ? old('nama_bank', $pegawai->nama_bank) : '' }}'
            }">
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs">
                        <i class="fa-solid fa-address-card"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Data Pelengkap Pegawai</h3>
                        <p class="text-[11px] text-slate-400">Pendidikan terakhir, kendaraan, dan rekening bank untuk administrasi (opsional)</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Pendidikan Terakhir -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pendidikan Terakhir</label>
                        <select x-model="pendidikan" class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none bg-white">
                            <option value="">-- Pilih Pendidikan --</option>
                            <option value="SMA/SMK">SMA / SMK / Sederajat</option>
                            <option value="D1">Diploma I (D1)</option>
                            <option value="D2">Diploma II (D2)</option>
                            <option value="D3">Diploma III (D3)</option>
                            <option value="D4">Diploma IV (D4)</option>
                            <option value="S1">Sarjana (S1)</option>
                            <option value="S2">Magister (S2)</option>
                            <option value="S3">Doktor (S3)</option>
                            <option value="Lainnya">Lainnya...</option>
                        </select>
                        <div x-show="pendidikan === 'Lainnya'" x-cloak class="mt-2">
                            <input type="text" x-model="pendidikanCustom" placeholder="Tuliskan pendidikan terakhir..."
                                   class="w-full text-xs font-semibold px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none bg-slate-50">
                        </div>
                        <input type="hidden" name="pendidikan_terakhir" :value="pendidikan === 'Lainnya' ? pendidikanCustom : pendidikan">
                    </div>

                    <!-- Keterangan Kendaraan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Keterangan Kendaraan</label>
                        <input type="text" name="keterangan_kendaraan" value="{{ old('keterangan_kendaraan', $pegawai->keterangan_kendaraan) }}" list="listKendaraan"
                               placeholder="Contoh: Sepeda Motor, Mobil, Tidak Ada"
                               class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <datalist id="listKendaraan">
                            <option value="Sepeda Motor">
                            <option value="Mobil">
                            <option value="Tidak Ada">
                            <option value="Sepeda Motor Pribadi">
                            <option value="Mobil Dinas">
                        </datalist>
                        <p class="text-[10px] text-slate-400 mt-1">Jenis atau keterangan kendaraan yang digunakan.</p>
                    </div>

                    <!-- Nama Bank -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Bank</label>
                        <select x-model="bank" class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none bg-white">
                            <option value="">-- Pilih Bank --</option>
                            <option value="BRI">Bank BRI</option>
                            <option value="BNI">Bank BNI</option>
                            <option value="Mandiri">Bank Mandiri</option>
                            <option value="BCA">Bank BCA</option>
                            <option value="BTN">Bank BTN</option>
                            <option value="BSI">Bank Syariah Indonesia (BSI)</option>
                            <option value="Bank NTT">Bank NTT</option>
                            <option value="Lainnya">Bank Lainnya...</option>
                        </select>
                        <div x-show="bank === 'Lainnya'" x-cloak class="mt-2">
                            <input type="text" x-model="bankCustom" placeholder="Ketik nama bank..."
                                   class="w-full text-xs font-semibold px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none bg-slate-50">
                        </div>
                        <input type="hidden" name="nama_bank" :value="bank === 'Lainnya' ? bankCustom : bank">
                    </div>

                    <!-- Nomor Rekening -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Rekening</label>
                        <input type="text" name="nomor_rekening" value="{{ old('nomor_rekening', $pegawai->nomor_rekening) }}" placeholder="Contoh: 012345678901234"
                               class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none font-mono">
                        <p class="text-[10px] text-slate-400 mt-1">Format teks agar angka nol di awal tidak terpotong.</p>
                    </div>

                    <!-- Nama Pemilik Rekening -->
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Pemilik Rekening (Sesuai Buku Tabungan)</label>
                        <input type="text" name="nama_rekening" value="{{ old('nama_rekening', $pegawai->nama_rekening) }}" placeholder="Contoh: Budi Santoso"
                               class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.pegawai.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-bps-blue hover:bg-bps-light text-white text-xs font-bold transition shadow-md shadow-bps-blue/20">
                    <i class="fa-solid fa-save mr-1.5"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
