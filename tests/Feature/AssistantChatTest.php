<?php

namespace Tests\Feature;

use App\Support\Assistant\KnowledgeBase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AssistantChatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'assistant.enabled' => true,
            'assistant.api.base_url' => 'https://kenari.test/v1',
            'assistant.api.key' => 'kunci-uji',
            'assistant.api.model' => 'model-uji',
            'assistant.limits.per_minute' => 5,
            'assistant.limits.per_day' => 40,
            'assistant.limits.global_per_day' => 400,
        ]);

        RateLimiter::clear('assistant:global:'.now()->toDateString());
        KnowledgeBase::flush();
        Cache::flush();
    }

    public function test_widget_tampil_di_halaman_publik(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('data-assistant', false)
            ->assertSee('gambar/gambarchatbot.png', false)
            ->assertSee(route('asisten.chat'), false)
            ->assertSee('Asisten SKANSABA');
    }

    public function test_widget_tidak_tampil_saat_asisten_nonaktif(): void
    {
        config(['assistant.enabled' => false]);

        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-assistant', false);
    }

    /**
     * Panel asisten harus kecil di HP tanpa mengubah tampilan desktop.
     *
     * Dijaga di sini karena rusaknya tidak terlihat dari tes mana pun: kalau
     * penimpa `sm:` ikut terhapus, panel jadi kecil juga di desktop — dan
     * seluruh tes render tetap lolos, karena tes hanya memeriksa HTML, bukan
     * CSS. Yang menangkap hanya pemeriksaan kelas seperti di bawah.
     *
     * Kelasnya dibaca dari tag pembuka panel, bukan dari seluruh halaman:
     * `h-24` dan `w-24` juga dipakai elemen lain (avatar header memakai
     * `h-10`, jadi substring polos pada seluruh HTML akan lolos palsu).
     */
    public function test_panel_asisten_kecil_di_hp_tapi_tetap_seperti_semula_di_desktop(): void
    {
        $this->seed();

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertMatchesRegularExpression(
            '/<section id="assistant-panel".*?>/s',
            $html,
            'Tag pembuka panel asisten tidak ditemukan.',
        );

        preg_match('/<section id="assistant-panel".*?>/s', $html, $cocok);
        $panel = $cocok[0];

        // Ukuran dasar = HP: lebih kecil dari sebelumnya.
        $this->assertStringContainsString('max-w-[85vw]', $panel, 'Panel harus dibatasi 85% lebar layar di HP.');
        $this->assertStringContainsString('calc(100dvh-9rem)', $panel, 'Panel harus ikut mengecil di HP pendek.');

        // Penimpa desktop: harus ada, kalau tidak panel mengecil juga di desktop.
        $this->assertStringContainsString('sm:h-[34rem]', $panel, 'Tinggi panel di desktop harus tetap 34rem.');
        $this->assertStringContainsString('sm:w-[24rem]', $panel, 'Lebar panel di desktop harus tetap 24rem.');
        $this->assertStringContainsString('sm:max-w-none', $panel, 'Batas 85vw harus dilepas di desktop.');
    }

    public function test_pertanyaan_kosong_ditolak_validasi(): void
    {
        $this->postJson(route('asisten.chat'), ['message' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors('message');
    }

    public function test_pertanyaan_terlalu_panjang_ditolak_validasi(): void
    {
        $this->postJson(route('asisten.chat'), ['message' => str_repeat('a', 401)])
            ->assertStatus(422)
            ->assertJsonValidationErrors('message');
    }

    public function test_asisten_nonaktif_mengirim_pesan_sse(): void
    {
        config(['assistant.enabled' => false]);

        Http::fake();

        $body = $this->streamedBody($this->post(route('asisten.chat'), ['message' => 'Halo']));

        $this->assertStringContainsString('tidak aktif', $body);
        $this->assertStringContainsString('event: update', $body);
        Http::assertNothingSent();
    }

    public function test_pertanyaan_di_luar_topik_dijawab_tanpa_memanggil_model_utama(): void
    {
        Http::fake([
            'kenari.test/v1/chat/completions' => Http::sequence()
                ->push($this->gateResponse('OFF'))
                ->push(['choices' => [['delta' => ['content' => 'Tidak boleh muncul']]]]),
        ]);

        $body = $this->streamedBody($this->post(route('asisten.chat'), ['message' => 'Siapa presiden Indonesia?']));

        $this->assertStringContainsString('hanya dapat membantu', $body);
        $this->assertStringNotContainsString('Tidak boleh muncul', $body);
        Http::assertSentCount(1);
    }

    public function test_pertanyaan_tentang_sekolah_dijawab_dengan_streaming(): void
    {
        Http::fake([
            'kenari.test/v1/chat/completions' => Http::sequence()
                ->push($this->gateResponse('ON'))
                ->push($this->streamBody(['Halo ', 'dari SKANSABA'])),
        ]);

        $body = $this->streamedBody($this->post(route('asisten.chat'), ['message' => 'Apa saja jurusannya?']));

        $this->assertStringContainsString('Halo', $body);
        $this->assertStringContainsString('dari SKANSABA', $body);
        Http::assertSentCount(2);
    }

    public function test_rate_limit_per_menit_menghentikan_permintaan_berikutnya(): void
    {
        Http::fake(fn ($request) => ($request['stream'] ?? false)
            ? Http::response($this->streamBody([]))
            : Http::response($this->gateResponse('ON')));

        for ($i = 0; $i < 5; $i++) {
            $this->streamedBody($this->post(route('asisten.chat'), ['message' => 'Halo '.$i]));
        }

        $body = $this->streamedBody($this->post(route('asisten.chat'), ['message' => 'Halo lagi']));

        $this->assertStringContainsString('Terlalu banyak pertanyaan', $body);
        Http::assertSentCount(10);
    }

    public function test_prompt_utama_memuat_pengetahuan_sekolah(): void
    {
        Http::fake([
            'kenari.test/v1/chat/completions' => Http::sequence()
                ->push($this->gateResponse('ON'))
                ->push($this->streamBody([])),
        ]);

        $this->streamedBody($this->post(route('asisten.chat'), ['message' => 'Halo']));

        Http::assertSent(function ($request): bool {
            $system = $request['messages'][0]['content'] ?? '';

            if (str_contains($system, 'penjaga topik')) {
                return false;
            }

            return str_contains($system, 'PANDUAN SEKOLAH')
                && str_contains($system, 'SMK Negeri 1 Bantul')
                && str_contains($system, 'School Map')
                && str_contains($system, 'BLUD');
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function gateResponse(string $verdict): array
    {
        return ['choices' => [['message' => ['content' => $verdict]]]];
    }

    /**
     * Body tiruan berformat SSE seperti balasan Kenari.
     *
     * @param  list<string>  $chunks
     */
    private function streamBody(array $chunks): string
    {
        $body = '';

        foreach ($chunks as $chunk) {
            $body .= 'data: '.json_encode(['choices' => [['delta' => ['content' => $chunk]]]])."\n\n";
        }

        return $body."data: [DONE]\n\n";
    }

    private function streamedBody(TestResponse $response): string
    {
        return $response->streamedContent();
    }
}
