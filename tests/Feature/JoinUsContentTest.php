<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\JoinUsSetting;
use App\Support\SchoolContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JoinUsContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_memakai_nilai_config_bila_setting_kosong(): void
    {
        $content = SchoolContent::joinUs();

        $this->assertSame(
            config('school.join_us_content.hero_title'),
            $content['hero_title'],
        );
    }

    public function test_nilai_admin_menimpa_config(): void
    {
        Setting::put(
            JoinUsSetting::fullKey('hero_title'),
            'Judul Dari Admin',
            Setting::GROUP_JOIN_US,
        );

        $this->assertSame('Judul Dari Admin', SchoolContent::joinUs()['hero_title']);
    }

    public function test_mengembalikan_semua_key_yang_didefinisikan(): void
    {
        $content = SchoolContent::joinUs();

        foreach (JoinUsSetting::keys() as $key) {
            $this->assertArrayHasKey($key, $content);
        }
    }

    public function test_halaman_join_us_tetap_tampil_tanpa_setting(): void
    {
        $this->get(route('join-us'))
            ->assertOk()
            ->assertSee(config('school.join_us_content.hero_title_default'), escape: false);
    }

    public function test_teks_dari_setting_menimpa_config_di_halaman(): void
    {
        Setting::put(
            JoinUsSetting::fullKey('hero_title'),
            'Judul Dari Database',
            Setting::GROUP_JOIN_US,
        );

        $this->get(route('join-us'))
            ->assertOk()
            ->assertSee('Judul Dari Database');
    }

    public function test_statistik_berisi_empat_kartu(): void
    {
        $stats = SchoolContent::joinUsStats(SchoolContent::joinUs());

        $this->assertCount(4, $stats);
        $this->assertSame('8', $stats[0]['value']);
    }

    public function test_key_yang_tidak_dikenal_tidak_mencemari_hasil(): void
    {
        Setting::put('join_us.bukan_key_resmi', 'sampah', Setting::GROUP_JOIN_US);

        $this->assertArrayNotHasKey('bukan_key_resmi', SchoolContent::joinUs());
    }
}
