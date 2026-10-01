<?php

namespace Tests\Feature;

use App\Models\News;
use App\Support\Admin\ResourceField;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

/**
 * Field bertipe `url` pada CRUD admin.
 *
 * Aturan `url` bawaan Laravel menolak path relatif ("/kontak") dan anchor
 * ("#bagian"), padahal keduanya tautan sah yang dipakai tombol di halaman
 * publik. Karena field ini dirender sebagai input teks biasa, penolakan di
 * server tampak sebagai kegagalan simpan tanpa sebab. Tes ini mengunci
 * perilaku yang benar: ketiga bentuk tautan diterima, sampah ditolak.
 */
class ResourceFieldLinkTest extends TestCase
{
    private function rules(bool $required = false): array
    {
        return ResourceField::make('tautan', 'Tautan', 'url', ['required' => $required])
            ->rules(null, News::class);
    }

    public function test_url_lengkap_diterima(): void
    {
        $this->assertTrue(ResourceField::isValidLink('https://spmb.jogjaprov.go.id'));
        $this->assertTrue(ResourceField::isValidLink('http://example.test/halaman'));
    }

    public function test_path_relatif_diterima(): void
    {
        $this->assertTrue(ResourceField::isValidLink('/kontak'));
        $this->assertTrue(ResourceField::isValidLink('/informasi/prestasi'));
    }

    public function test_anchor_dalam_halaman_diterima(): void
    {
        $this->assertTrue(ResourceField::isValidLink('#join-jurusan'));
        $this->assertTrue(ResourceField::isValidLink('#bagian'));
    }

    public function test_tautan_tidak_valid_ditolak(): void
    {
        $this->assertFalse(ResourceField::isValidLink('bukan-url'));
        $this->assertFalse(ResourceField::isValidLink('ht!tp://rusak'));
    }

    public function test_aturan_menerima_ketiga_bentuk_tautan(): void
    {
        foreach (['https://spmb.jogjaprov.go.id', '/kontak', '#join-jurusan'] as $value) {
            $validator = Validator::make(['tautan' => $value], ['tautan' => $this->rules()]);

            $this->assertFalse(
                $validator->fails(),
                "Tautan '{$value}' seharusnya diterima, tapi ditolak: ".$validator->errors()->first('tautan'),
            );
        }
    }

    public function test_aturan_menolak_tautan_rusak(): void
    {
        $validator = Validator::make(['tautan' => 'bukan-url'], ['tautan' => $this->rules()]);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('tautan', $validator->errors()->toArray());
    }

    public function test_field_kosong_tetap_boleh_saat_tidak_wajib(): void
    {
        $validator = Validator::make(['tautan' => ''], ['tautan' => $this->rules()]);

        $this->assertFalse($validator->fails());
    }

    /**
     * Input type="url" memblokir submit SELURUH formulir saat isinya anchor
     * atau path relatif, tanpa pesan apa pun. Komponen wajib memakai
     * type="text" untuk field tautan.
     */
    public function test_komponen_tidak_merender_input_type_url(): void
    {
        // Komponen memakai direktif @error, yang butuh view bag $errors.
        // Di luar HTTP request bag itu belum ada, jadi disuntik dulu.
        $this->withViewErrors([]);

        $html = view('components.resource-field', [
            'field' => ResourceField::make('tautan', 'Tautan', 'url'),
            'value' => '#join-jurusan',
            'id' => 'field-tautan',
        ])->render();

        $this->assertStringNotContainsString('type="url"', $html);
        $this->assertStringContainsString('inputmode="url"', $html);
    }
}
