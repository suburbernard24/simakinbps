@extends('layouts.app')

@section('title', 'Dashboard Pegawai')
@section('page_title', 'Dashboard Kinerja Pribadi')

@section('content')
<div class="space-y-6">

    @include('dashboard.partials.kipapp-hero', ['cards' => [
        ['value' => $kinerja['berjalan'] ?? 0, 'label' => 'Pekerjaan Anda sedang berjalan', 'href' => route('ckp.index'), 'tone' => ($kinerja['berjalan'] ?? 0) > 0 ? 'amber' : 'blue'],
        ['value' => $kinerja['selesai'] ?? 0, 'label' => 'Pekerjaan Anda telah selesai', 'href' => route('ckp.index'), 'tone' => ($kinerja['selesai'] ?? 0) > 0 ? 'green' : 'blue'],
        ['value' => $kinerja['jumlah_utama'] ?? 0, 'label' => 'Total pekerjaan utama', 'href' => route('ckp.index'), 'tone' => ($kinerja['jumlah_utama'] ?? 0) > 0 ? 'amber' : 'blue'],
        ['value' => $kinerja['jumlah_tambahan'] ?? 0, 'label' => 'Total pekerjaan tambahan', 'href' => route('ckp.index'), 'tone' => ($kinerja['jumlah_tambahan'] ?? 0) > 0 ? 'amber' : 'blue'],
        ['value' => '+', 'label' => 'Tambah kegiatan hari ini', 'href' => route('ckp.tambah'), 'tone' => 'orange'],
    ]])

    @include('dashboard.partials.global-chart')

    @include('dashboard.partials.about-app')

    @include('dashboard.partials.global-calendar')

</div>
@endsection
