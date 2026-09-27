<?php

namespace Tests\Unit;

use App\Support\Assistant\KnowledgeBase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class KnowledgeBaseTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = storage_path('framework/testing/knowledge-'.uniqid());
        File::ensureDirectoryExists($this->root.'/tree/faq');

        File::put($this->root.'/tree/README.md', "# Panduan\n\nJangan dibaca.");
        File::put($this->root.'/tree/faq/sejarah.md', <<<'MD'
        ---
        title: Sejarah Sekolah
        source: https://contoh.test/sejarah
        retrieved: 2026-09-25
        ---

        Sekolah berdiri pada 1968.
        MD);
        File::put($this->root.'/supplement.md', "# Tambahan\n\n> panduan\n\nHotline 123.");
        config([
            'assistant.knowledge.path' => $this->root,
            'assistant.knowledge.tree' => 'tree',
            'assistant.knowledge.supplement' => 'supplement.md',
            'assistant.knowledge.cache_key' => 'assistant.knowledge.test',
        ]);

        KnowledgeBase::flush();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->root);

        parent::tearDown();
    }

    public function test_memuat_dokumen_dan_menyertakan_sumber(): void
    {
        $text = KnowledgeBase::text();

        $this->assertStringContainsString('## Dokumen: Sejarah Sekolah', $text);
        $this->assertStringContainsString('Sumber: https://contoh.test/sejarah', $text);
        $this->assertStringContainsString('Sekolah berdiri pada 1968.', $text);
        $this->assertStringNotContainsString('retrieved:', $text);
    }

    public function test_melewati_readme(): void
    {
        $this->assertStringNotContainsString('Jangan dibaca.', KnowledgeBase::text());
    }

    public function test_menyertakan_tambahan_admin(): void
    {
        $text = KnowledgeBase::text();

        $this->assertStringContainsString('Informasi Tambahan dari Admin', $text);
        $this->assertStringContainsString('Hotline 123.', $text);
    }

    public function test_jumlah_dokumen_mengabaikan_readme(): void
    {
        $this->assertSame(2, KnowledgeBase::documentCount());
    }

    public function test_hasil_diambil_dari_cache(): void
    {
        KnowledgeBase::text();

        $this->assertTrue(Cache::has('assistant.knowledge.test'));

        File::put($this->root.'/tree/faq/sejarah.md', 'Isi baru.');

        $this->assertStringContainsString('Sekolah berdiri pada 1968.', KnowledgeBase::text());
    }

    public function test_cache_diperbarui_saat_berkas_berubah(): void
    {
        $this->assertStringContainsString('Sekolah berdiri pada 1968.', KnowledgeBase::text());

        File::put($this->root.'/tree/faq/sejarah.md', "Isi baru yang segar.\n");
        touch($this->root.'/tree/faq/sejarah.md', time() + 5);

        $this->assertStringContainsString('Isi baru yang segar.', KnowledgeBase::text());
        $this->assertStringNotContainsString('Sekolah berdiri pada 1968.', KnowledgeBase::text());
    }

    public function test_folder_tidak_ada_tidak_menyebabkan_error(): void
    {
        config(['assistant.knowledge.path' => $this->root.'/tidak-ada']);
        KnowledgeBase::flush();

        $this->assertSame('', KnowledgeBase::text());
        $this->assertSame(0, KnowledgeBase::documentCount());
    }
}
