<?php

namespace Tests\Feature;

use App\Models\Publikasi;
use App\Models\PublikasiTabel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPublikasiCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_publikasi_and_tabel_dinamis(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $indexRes = $this->actingAs($admin)->get(route('admin.publikasi.index'));
        $indexRes->assertStatus(200);
        $indexRes->assertSee('Kabupaten Manggarai Dalam Angka 2024');

        // Create new publication
        $storeRes = $this->actingAs($admin)->post(route('admin.publikasi.store'), [
            'kategori'           => 'dda',
            'katalog'            => 'Katalog 9999.5310',
            'judul'              => 'Kecamatan Langke Rembong Dalam Angka 2025',
            'sub_judul'          => 'Edisi 2025',
            'tanggal_rilis'      => '10 Jan 2025',
            'deskripsi'          => 'Publikasi tingkat kecamatan.',
            'daftar_tabel_label' => 'Daftar Tabel Kecamatan',
            'urutan'             => 4,
            'is_active'          => '1',
        ]);
        $storeRes->assertRedirect(route('admin.publikasi.index'));

        $pub = Publikasi::where('judul', 'Kecamatan Langke Rembong Dalam Angka 2025')->firstOrFail();

        // Add table to new publication
        $tabelRes = $this->actingAs($admin)->post(route('admin.publikasi.tabel.store'), [
            'publikasi_slug' => $pub->slug,
            'judul'          => 'Tabel 1.1 Jumlah Kelurahan',
            'halaman'        => '5',
            'sudah_muncul'   => '1',
            'link_url'       => 'https://manggaraikab.bps.go.id/id/statistics-table',
            'urutan'         => 1,
        ]);
        $tabelRes->assertRedirect(route('admin.publikasi.index', ['tab' => 'tabel']));

        // Verify visible on /publikasi and /publikasi/tabel/{slug}
        $this->get('/publikasi')
            ->assertStatus(200)
            ->assertSee('Kecamatan Langke Rembong Dalam Angka 2025')
            ->assertSee('Tabel 1.1 Jumlah Kelurahan');

        $this->get(route('publikasi.tabel', $pub->slug))
            ->assertStatus(200)
            ->assertSee('Tabel 1.1 Jumlah Kelurahan')
            ->assertSee('Sudah Muncul')
            ->assertSee('Buka Tabel');

        // Clean up via delete
        $this->actingAs($admin)->delete(route('admin.publikasi.destroy', $pub->id))
            ->assertRedirect(route('admin.publikasi.index'));
        $this->assertNull(Publikasi::find($pub->id));
        $this->assertEquals(0, PublikasiTabel::where('publikasi_slug', $pub->slug)->count());
    }
}
