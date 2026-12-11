<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPageTest extends TestCase
{
    public static function pages(): array
    {
        return [
            'beranda' => ['/'],
            'tur 360' => ['/school-map'],
        ];
    }

    #[DataProvider('pages')]
    public function test_halaman_publik_merender(string $uri): void
    {
        $this->get($uri)->assertOk();
    }
}
