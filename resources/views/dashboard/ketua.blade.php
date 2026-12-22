@extends('layouts.app')

@section('title', 'Dashboard Ketua Tim')
@section('page_title', 'Dashboard Ketua Tim — ' . ($tim ? $tim->nama_tim : 'Manajemen Tim'))

@section('content')
<div class="space-y-6">

    @include('dashboard.partials.kipapp-hero', ['cards' => [
        ['value' => $pendingPenilaianKetua ?? 0, 'label' => 'Rencana kinerja perlu dinilai', 'href' => route('ckp.nilai'), 'tone' => ($pendingPenilaianKetua ?? 0) > 0 ? 'amber' : 'blue'],
        ['value' => $pekerjaanBerjalan ?? 0, 'label' => 'Pekerjaan tim sedang berjalan', 'href' => route('alokasi.tim'), 'tone' => ($pekerjaanBerjalan ?? 0) > 0 ? 'amber' : 'blue'],
        ['value' => $pekerjaanSelesai ?? 0, 'label' => 'Pekerjaan tim selesai', 'href' => route('alokasi.pegawai'), 'tone' => ($pekerjaanSelesai ?? 0) > 0 ? 'green' : 'blue'],
        ['value' => $kinerja['berjalan'] ?? 0, 'label' => 'Pekerjaan pribadi berjalan', 'href' => route('ckp.index'), 'tone' => ($kinerja['berjalan'] ?? 0) > 0 ? 'amber' : 'blue'],
        ['value' => '+', 'label' => 'Alokasikan pekerjaan tim', 'href' => route('alokasi.tim'), 'tone' => 'orange'],
    ]])

    @include('dashboard.partials.global-chart')

    @include('dashboard.partials.about-app')

    <!-- Calendar Section -->
    @include('dashboard.partials.global-calendar')

</div>
@endsection
