{{-- Header halaman dashboard (seragam untuk semua role). Variabel: $eyebrow, $sub, $bulanList, $tahunList, $currentMonth, $currentYear --}}
<div class="sk-page-head">
    <div>
        <p class="sk-eyebrow">{{ $eyebrow }}</p>
        <h2 class="sk-greeting">{{ $greeting ?? 'Halo' }}, {{ Auth::user()->name }}</h2>
        <p class="sk-sub">{{ $sub }}</p>
    </div>
    <form method="GET" action="{{ route('dashboard') }}" class="sk-filter">
        <div>
            <label for="flt-bulan">Bulan</label>
            <select id="flt-bulan" name="bulan" onchange="this.form.submit()" class="ui-input">
                @foreach($bulanList as $num => $nama)
                    <option value="{{ $num }}" {{ $currentMonth == $num ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="flt-tahun">Tahun</label>
            <select id="flt-tahun" name="tahun" onchange="this.form.submit()" class="ui-input">
                @foreach($tahunList as $th)
                    <option value="{{ $th }}" {{ $currentYear == $th ? 'selected' : '' }}>{{ $th }}</option>
                @endforeach
            </select>
        </div>
    </form>
</div>