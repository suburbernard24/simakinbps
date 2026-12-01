<?php

namespace App\Http\Controllers;

use Carbon\Carbon;

abstract class Controller
{
    /**
     * Daftar nama bulan dalam Bahasa Indonesia (index 1–12).
     */
    protected function getDaftarBulan(): array
    {
        return [
            1  => 'Januari',  2  => 'Februari', 3  => 'Maret',
            4  => 'April',    5  => 'Mei',       6  => 'Juni',
            7  => 'Juli',     8  => 'Agustus',   9  => 'September',
            10 => 'Oktober',  11 => 'November',  12 => 'Desember',
        ];
    }

    /**
     * Daftar tahun: dinamis menggabungkan rentang tahun standar serta seluruh tahun
     * yang telah dimasukkan oleh Admin pada struktur tim maupun alokasi.
     */
    protected function getDaftarTahun(): array
    {
        $currentYear = (int) Carbon::now()->year;
        // Rentang default: 3 tahun ke depan sampai 4 tahun ke belakang
        $defaultYears = range($currentYear + 3, $currentYear - 4);

        try {
            $dbYears = \Illuminate\Support\Facades\DB::table('teams')
                ->whereNotNull('tahun')
                ->distinct()
                ->pluck('tahun')
                ->map(fn($y) => (int) $y)
                ->toArray();
        } catch (\Throwable $e) {
            $dbYears = [];
        }

        $merged = array_unique(array_merge($defaultYears, $dbYears));
        rsort($merged);
        return array_values($merged);
    }
}

