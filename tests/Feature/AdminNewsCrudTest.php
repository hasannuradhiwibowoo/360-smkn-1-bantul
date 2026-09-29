<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNewsCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    /**
     * @return array<string, string>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Penerbitan deepened',
            'description' => 'Ringkasan singkat berita.',
            'location' => 'Bantul',
            'event_date' => '2026-09-29',
            'involved' => 'Tim Jurnalistik',
            'content' => '<p>Isi berita</p>',
        ], $overrides);
    }

    public function test_it_generates_a_unique_slug_from_the_title(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.news.store'), $this->payload())->assertRedirect(route('admin.news.index'));

        $this->post(route('admin.news.store'), $this->payload())->assertRedirect(route('admin.news.index'));

        $this->assertSame(
            ['penerbitan-deepened', 'penerbitan-deepened-2'],
            News::orderBy('id')->pluck('slug')->all(),
        );
    }

    public function test_it_sanitizes_rich_text_content(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.news.store'), $this->payload([
            'content' => '<p>Halo <strong>sekolah</strong></p><script>alert(1)</script><img src=x onerror=alert(2)>',
        ]))->assertRedirect(route('admin.news.index'));

        $content = News::firstOrFail()->content;

        $this->assertStringContainsString('<strong>sekolah</strong>', $content);
        $this->assertStringNotContainsString('script', $content);
        $this->assertStringNotContainsString('onerror', $content);
    }

    public function test_it_stores_the_5w1h_fields(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.news.store'), $this->payload([
            'title' => 'Kerja Sama Industri',
            'description' => 'Mengapa berita ini penting.',
            'location' => 'Yogyakarta',
            'event_date' => '2026-09-28',
            'involved' => 'Kelas XI RPL',
            'content' => '<p>Bagaimana kegiatan berlangsung.</p>',
        ]))->assertRedirect(route('admin.news.index'));

        $news = News::firstOrFail();

        $this->assertSame('Mengapa berita ini penting.', $news->description);
        $this->assertSame('Yogyakarta', $news->location);
        $this->assertSame('2026-09-28', $news->event_date->toDateString());
        $this->assertSame('Kelas XI RPL', $news->involved);
    }

    public function test_it_resolves_models_by_their_route_key(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.news.store'), $this->payload())->assertRedirect(route('admin.news.index'));

        $news = News::firstOrFail();

        $this->get(route('admin.news.edit', $news->getRouteKey()))->assertOk();
        $this->get(route('admin.news.index'))->assertOk()->assertSee('penerbitan-deepened');
    }

    public function test_it_deletes_records_by_route_key(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.news.store'), $this->payload())->assertRedirect(route('admin.news.index'));

        $news = News::firstOrFail();

        $this->delete(route('admin.news.destroy', $news->getRouteKey()))
            ->assertRedirect();

        $this->assertSame(0, News::count());
    }

    public function test_form_berita_tidak_lagi_menampilkan_field_publikasi(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.news.create'))
            ->assertOk()
            ->assertSee('Judul Berita')
            ->assertSee('Mengapa / Ringkasan')
            ->assertSee('Lokasi')
            ->assertSee('Siapa yang Terlibat')
            ->assertSee('Isi Berita')
            ->assertDontSee('name="author"', false)
            ->assertDontSee('name="status"', false)
            ->assertDontSee('name="category"', false)
            ->assertDontSee('name="published_at"', false)
            ->assertDontSee('Penulis');
    }
}
