@php
    $initialVal = (float) old('estimasi_waktu', $value ?? 10);
    $initialJam = (int) floor($initialVal);
    $initialMenit = (int) round(($initialVal - $initialJam) * 60);
@endphp
<div x-data="{
    estimasi: '{{ old('estimasi_waktu', $value ?? 10) }}',
    jam: {{ $initialJam }},
    menit: {{ $initialMenit }},
    fromDecimal() {
        const val = parseFloat(String(this.estimasi).replace(',', '.'));
        if (isNaN(val) || val < 0) return;
        const totalM = Math.round(val * 60);
        this.jam = Math.floor(totalM / 60);
        this.menit = totalM % 60;
    },
    fromJamMenit() {
        const j = Math.max(0, parseFloat(this.jam || 0));
        const m = Math.max(0, parseFloat(this.menit || 0));
        const dec = Number((j + m / 60).toFixed(2));
        this.estimasi = dec > 0 ? String(dec) : '';
    },
    get durasiLabel() {
        const val = parseFloat(String(this.estimasi).replace(',', '.'));
        if (isNaN(val) || val <= 0) return 'Masukkan jam desimal atau menit';
        const totalM = Math.round(val * 60);
        const j = Math.floor(totalM / 60);
        const m = totalM % 60;
        if (j > 0 && m > 0) return `≈ ${j} jam ${m} menit`;
        if (j > 0) return `≈ ${j} jam`;
        return `≈ ${m} menit`;
    }
}">
    <label class="block text-xs font-bold {{ $labelSpacing ?? 'mb-1' }}">Estimasi Waktu (Jam) <span class="text-rose-500">*</span></label>
    <input type="number" step="any" min="0.01" name="estimasi_waktu" x-model="estimasi" @input="fromDecimal()" required
           placeholder="Contoh: 1.5 atau 0.5"
           class="w-full {{ $inputPadding ?? 'px-3 py-2' }} border border-slate-200 {{ $inputRadius ?? 'rounded-lg' }} outline-none focus:border-bps-blue">
    <p class="text-[10px] font-semibold text-bps-blue mt-1" x-text="durasiLabel"></p>
    <div class="mt-1.5 grid grid-cols-2 gap-1.5">
        <div class="relative">
            <input type="number" min="0" step="1" x-model="jam" @input="fromJamMenit()"
                   class="w-full px-2 py-1 pr-7 text-[11px] font-semibold border border-slate-200 rounded-md outline-none focus:border-bps-blue bg-slate-50" title="Jam">
            <span class="absolute right-2 top-1/2 -translate-y-1/2 text-[9px] font-bold text-slate-400">Jam</span>
        </div>
        <div class="relative">
            <input type="number" min="0" step="1" x-model="menit" @input="fromJamMenit()"
                   class="w-full px-2 py-1 pr-8 text-[11px] font-semibold border border-slate-200 rounded-md outline-none focus:border-bps-blue bg-slate-50" title="Menit">
            <span class="absolute right-1.5 top-1/2 -translate-y-1/2 text-[9px] font-bold text-slate-400">Mnt</span>
        </div>
    </div>
</div>
