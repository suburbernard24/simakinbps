<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaduanWbsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengaduan_page_renders_wbs_manggarai_hero(): void
    {
        $response = $this->get('/pengaduan');
        $response->assertStatus(200);
        $response->assertSee('Pengaduan &amp; Aspirasi Layanan Statistik', false);
        $response->assertDontSee('WHISTLE-BLOWING SYSTEM');
        $response->assertSee('Materi');
        $response->assertSee('Layanan Statistik');
        $response->assertSee('Tanggal');
        $response->assertSee('Kronologis');
    }

    public function test_visitor_can_submit_pengaduan_and_aspirasi(): void
    {
        $res1 = $this->post('/pengaduan', [
            'jenis'            => 'pengaduan',
            'email'            => 'pelapor@example.com',
            'kirim_email'      => '1',
            'no_telepon'       => '08123456789',
            'alamat_pelapor'   => 'Ruteng',
            'materi_pengaduan' => 'Layanan Statistik',
            'tanggal_kejadian' => '2026-12-01',
            'terlapor'         => 'Petugas X',
            'isi'              => 'Mohon percepatan respon layanan data.',
        ]);
        $res1->assertRedirect(route('pengaduan'));
        $this->assertDatabaseHas('pengaduans', [
            'jenis'            => 'pengaduan',
            'nama'             => 'Anonim',
            'email'            => 'pelapor@example.com',
            'kirim_email'      => 1,
            'materi_pengaduan' => 'Layanan Statistik',
            'terlapor'         => 'Petugas X',
        ]);

        $res2 = $this->post('/pengaduan', [
            'jenis'      => 'aspirasi',
            'nama'       => 'Rina',
            'no_telepon' => '081234567890',
            'isi'        => 'Sebaiknya ditambahkan infografis kecamatan.',
        ]);
        $res2->assertRedirect(route('pengaduan'));
        $this->assertDatabaseHas('pengaduans', [
            'jenis'      => 'aspirasi',
            'nama'       => 'Rina',
            'no_telepon' => '081234567890',
        ]);
        $this->assertEquals(2, Pengaduan::count());
    }
}
