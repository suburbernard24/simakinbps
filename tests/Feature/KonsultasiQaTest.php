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
        $response->assertSee('Publikasi');
        $response->assertSee('Infografik');
        $response->assertSee('Tabel Statistik');
        $response->assertSee('Jawaban QnA');
    }

    public function test_visitor_can_ask_view_vote_and_answer_question(): void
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
        $this->assertEquals(1, $question->fresh()->views);

        $this->post(route('konsultasi.vote', $question->id), ['direction' => 'up']);
        $this->assertEquals(1, $question->fresh()->votes);

        $ansRes = $this->post(route('konsultasi.answer', $question->id), [
            'penjawab_nama' => 'Maria',
            'isi'           => 'Silakan cek menu Publikasi -> PDRB Kabupaten Manggarai Menurut Lapangan Usaha.',
        ]);
        $ansRes->assertRedirect(route('konsultasi.show', $question->id));
        $this->assertDatabaseHas('konsultasi_answers', [
            'question_id'   => $question->id,
            'penjawab_nama' => 'Maria',
        ]);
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
    }
}
