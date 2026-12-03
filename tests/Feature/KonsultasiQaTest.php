<?php

namespace Tests\Feature;

use App\Models\KonsultasiAnswer;
use App\Models\KonsultasiQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KonsultasiQaTest extends TestCase
{
    use RefreshDatabase;

    public function test_konsultasi_index_renders_qa_forum(): void
    {
        $response = $this->get('/konsultasi');
        $response->assertStatus(200);
        $response->assertSee('Konsultasi &amp; Tanya Jawab Statistik', false);
        $response->assertSee('Ajukan Pertanyaan');
        $response->assertSee('Cara Kerja');
        $response->assertSee('Tabel Statistik');
        $response->assertSee('Jawaban QnA');
    }

    public function test_visitor_can_ask_view_vote_and_cannot_answer_without_login(): void
    {
        $postRes = $this->post('/konsultasi', [
            'judul'            => 'Dimana mengunduh data PDRB Manggarai 2024?',
            'kategori'         => 'Data & Publikasi',
            'isi'              => 'Saya membutuhkan data PDRB ADHB per lapangan usaha tahun 2024.',
            'penanya_nama'     => 'Budi Santoso',
            'penanya_instansi' => 'Universitas',
        ]);

        $question = KonsultasiQuestion::firstOrFail();
        $postRes->assertRedirect(route('konsultasi.show', $question->id));

        $showRes = $this->get(route('konsultasi.show', $question->id));
        $showRes->assertStatus(200);
        $showRes->assertSee('Dimana mengunduh data PDRB Manggarai 2024?');
        $showRes->assertSee('Jawaban Diberikan oleh Admin BPS');
        $showRes->assertDontSee('Vote naik');
        $this->assertEquals(1, $question->fresh()->views);

        // Guest cannot post answers
        $guestAnsRes = $this->post(route('konsultasi.answer', $question->id), [
            'isi' => 'Coba jawab sebagai tamu.',
        ]);
        $guestAnsRes->assertRedirect(route('login'));
        $this->assertEquals(0, KonsultasiAnswer::count());

        // Admin can answer via admin panel
        $admin = User::factory()->create(['role' => 'admin']);
        $adminIndex = $this->actingAs($admin)->get(route('admin.konsultasi.index'));
        $adminIndex->assertStatus(200);
        $adminIndex->assertSee('Dimana mengunduh data PDRB Manggarai 2024?');

        $adminAnsRes = $this->actingAs($admin)->post(route('admin.konsultasi.answer', $question->id), [
            'isi' => 'Silakan cek menu Publikasi -> PDRB Kabupaten Manggarai Menurut Lapangan Usaha.',
        ]);
        $adminAnsRes->assertRedirect(route('admin.konsultasi.index'));
        $this->assertDatabaseHas('konsultasi_answers', [
            'question_id'   => $question->id,
            'penjawab_nama' => $admin->name,
            'is_accepted'   => 1,
        ]);
        $this->assertTrue($question->fresh()->is_resolved);

        // Answer and formatted date appear directly below the question in /konsultasi list
        $listRes = $this->get('/konsultasi');
        $listRes->assertStatus(200);
        $listRes->assertSee('Silakan cek menu Publikasi -> PDRB Kabupaten Manggarai Menurut Lapangan Usaha.');
        $listRes->assertSee($question->created_at->translatedFormat('d M Y, H:i'));
    }

    public function test_authenticated_staff_can_accept_best_answer(): void
    {
        $staff = User::factory()->create(['role' => 'admin']);
        $question = KonsultasiQuestion::create([
            'judul'        => 'Bagaimana prosedur rekomendasi kegiatan statistik?',
            'kategori'     => 'Romantik',
            'isi'          => 'Mohon info alur pengajuan Romantik untuk OPD.',
            'penanya_nama' => 'Andi',
        ]);
        $answer = KonsultasiAnswer::create([
            'question_id'   => $question->id,
            'user_id'       => $staff->id,
            'penjawab_nama' => $staff->name,
            'penjawab_role' => 'Petugas BPS Manggarai',
            'isi'           => 'Ajukan melalui portal romantik.web.bps.go.id dengan melampirkan kuesioner.',
        ]);

        $res = $this->actingAs($staff)->post(route('konsultasi.answer.accept', $answer->id));
        $res->assertRedirect(route('konsultasi.show', $question->id));

        $this->assertTrue($answer->fresh()->is_accepted);
        $this->assertTrue($question->fresh()->is_resolved);

        // Admin can hide and show question on public forum
        $toggleHide = $this->actingAs($staff)->post(route('admin.konsultasi.toggle_publish', $question->id));
        $toggleHide->assertRedirect(route('admin.konsultasi.index'));
        $this->assertFalse($question->fresh()->is_published);

        auth()->logout();
        session()->forget('success');
        $hiddenList = $this->get('/konsultasi');
        $hiddenList->assertDontSee('Bagaimana prosedur rekomendasi kegiatan statistik?');
        $hiddenList->assertSee('Belum ada pertanyaan ditemukan');
        $this->get(route('konsultasi.show', $question->id))->assertStatus(404);

        $this->actingAs($staff)->post(route('admin.konsultasi.toggle_publish', $question->id));
        $this->assertTrue($question->fresh()->is_published);
        $this->get('/konsultasi')->assertSee('Bagaimana prosedur rekomendasi kegiatan statistik?');
    }
}
