<?php

namespace Tests\Unit;

use App\Support\RichTextSanitizer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RichTextSanitizerTest extends TestCase
{
    public static function payloads(): array
    {
        return [
            'script block' => [
                '<p>Halo</p><script>alert(1)</script>',
                '<p>Halo</p>',
            ],
            'event handler' => [
                '<p onclick="steal()">Teks</p>',
                '<p>Teks</p>',
            ],
            'image onerror' => [
                '<img src=x onerror=alert(1)>',
                '',
            ],
            'javascript link' => [
                '<a href="javascript:alert(1)">jahat</a>',
                '<a>jahat</a>',
            ],
            'mixed case javascript link' => [
                '<a href="  JaVaScRiPt:alert(1)">jahat</a>',
                '<a>jahat</a>',
            ],
            'safe link' => [
                '<a href="https://smknegeri1bantul.sch.id" target="_blank">aman</a>',
                '<a href="https://smknegeri1bantul.sch.id" target="_blank" rel="noopener noreferrer">aman</a>',
            ],
            'mailto link' => [
                '<a href="mailto:info@smk.test">email</a>',
                '<a href="mailto:info@smk.test">email</a>',
            ],
            'formatting kept' => [
                '<ul><li><strong>Penting</strong></li></ul>',
                '<ul><li><strong>Penting</strong></li></ul>',
            ],
            'blockquote attributes dropped' => [
                '<blockquote style="color:red">Kutipan</blockquote>',
                '<blockquote>Kutipan</blockquote>',
            ],
            'disallowed tag unwrapped' => [
                '<div class="x"><span>Teks</span></div>',
                'Teks',
            ],
        ];
    }

    #[DataProvider('payloads')]
    public function test_it_removes_unsafe_markup(string $html, string $expected): void
    {
        $this->assertSame($expected, RichTextSanitizer::clean($html));
    }

    public function test_it_keeps_null_and_blank_values(): void
    {
        $this->assertNull(RichTextSanitizer::clean(null));
        $this->assertSame('', RichTextSanitizer::clean(''));
        $this->assertSame('   ', RichTextSanitizer::clean('   '));
    }
}
