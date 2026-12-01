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
        $response->assertSee('Pengaduan');
        $response->assertSee('Aspirasi');
    }

    public function test_visitor_can_submit_pengaduan_and_aspirasi(): void
    {
        $res1 = $this->post('/pengaduan', [
            'jenis'     => 'pengaduan',
            'is_anonim' => '1',
            'judul'     => 'Laporan Keterlambatan Respon',
            'isi'       => 'Mohon percepatan respon layanan data.',
        ]);
        $res1->assertRedirect(route('pengaduan'));
        $this->assertDatabaseHas('pengaduans', [
            'jenis'     => 'pengaduan',
            'nama'      => 'Anonim',
            'is_anonim' => 1,
            'judul'     => 'Laporan Keterlambatan Respon',
        ]);

        $res2 = $this->post('/pengaduan', [
            'jenis'  => 'aspirasi',
            'nama'   => 'Rina',
            'kontak' => '081234567890',
            'judul'  => 'Saran Tambahan Infografis',
            'isi'    => 'Sebaiknya ditambahkan infografis kecamatan.',
        ]);
        $res2->assertRedirect(route('pengaduan'));
        $this->assertDatabaseHas('pengaduans', [
            'jenis' => 'aspirasi',
            'nama'  => 'Rina',
            'judul' => 'Saran Tambahan Infografis',
        ]);
        $this->assertEquals(2, Pengaduan::count());
    }
}
