<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_mengembalikan_null_bila_key_tidak_ada(): void
    {
        $this->assertNull(Setting::get('tidak-ada'));
    }

    public function test_get_mengembalikan_default_bila_key_tidak_ada(): void
    {
        $this->assertSame('cadangan', Setting::get('tidak-ada', 'cadangan'));
    }

    public function test_put_membuat_setting_baru(): void
    {
        Setting::put('join_us.title', 'Judul Baru', Setting::GROUP_JOIN_US, label: 'Judul');

        $this->assertDatabaseHas('settings', [
            'key' => 'join_us.title',
            'value' => 'Judul Baru',
            'group' => Setting::GROUP_JOIN_US,
            'label' => 'Judul',
        ]);
    }

    public function test_put_memperbarui_setting_yang_sama_tanpa_duplikat(): void
    {
        Setting::put('join_us.title', 'Lama');
        Setting::put('join_us.title', 'Baru');

        $this->assertSame(1, Setting::query()->where('key', 'join_us.title')->count());
        $this->assertSame('Baru', Setting::get('join_us.title'));
    }

    public function test_group_mengembalikan_map_key_value(): void
    {
        Setting::put('join_us.title', 'A', Setting::GROUP_JOIN_US);
        Setting::put('join_us.subtitle', 'B', Setting::GROUP_JOIN_US);
        Setting::put('lain.title', 'C', 'lain');

        $this->assertSame(
            ['join_us.title' => 'A', 'join_us.subtitle' => 'B'],
            Setting::group(Setting::GROUP_JOIN_US),
        );
    }

    public function test_get_mengembalikan_nilai_yang_disimpan(): void
    {
        Setting::put('join_us.hero_badge', 'Pendaftaran Siswa Baru');

        $this->assertSame('Pendaftaran Siswa Baru', Setting::get('join_us.hero_badge'));
    }
}
