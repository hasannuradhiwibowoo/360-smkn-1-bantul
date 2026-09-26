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
            'category' => 'Umum',
            'content' => '<p>Isi berita</p>',
            'status' => 'draft',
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

    public function test_it_resolves_models_by_their_route_key(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.news.store'), $this->payload())->assertRedirect(route('admin.news.index'));

        $news = News::firstOrFail();

        $this->get(route('admin.news.edit', $news->getRouteKey()))->assertOk();
        $this->get(route('admin.news.index'))->assertOk()->assertSee('penerbitan-deepened');
    }

    public function test_it_rejects_duplicate_slugs(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.news.store'), $this->payload(['slug' => 'berita-utama']))->assertRedirect(route('admin.news.index'));

        $this->post(route('admin.news.store'), $this->payload(['slug' => 'berita-utama']))
            ->assertSessionHasErrors('slug');

        $this->assertSame(1, News::count());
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

    public function test_news_accepts_a_category_label(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.news.store'), $this->payload(['category' => 'Prestasi']))
            ->assertRedirect(route('admin.news.index'));

        $this->assertSame('Prestasi', News::firstOrFail()->category);
    }
}
