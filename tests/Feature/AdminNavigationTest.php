<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kemudahan navigasi di panel admin.
 *
 * Kerusakan yang diuji di sini tidak terlihat dari tes render lain: sidebar
 * yang disembunyikan ekspresi x-show selalu salah tetap ter-render rapi dan
 * tetap lolos semua tes render — yang gagal hanya staf yang mengkliknya.
 */
class AdminNavigationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    /**
     * Sidebar tidak boleh disembunyikan oleh ekspresi x-show yang selalu salah.
     *
     * Ini pernah terjadi: `x-show="sidebar || undefined"` — `undefined` itu
     * falsy, jadi Alpine menulis display:none pada sidebar di SEMUA lebar
     * layar. Di desktop menu admin jadi tidak bisa dijangkau sama sekali,
     * karena tombol pembukanya `lg:hidden` sementara layout tetap
     * menyisakan ruangnya (`lg:pl-72`) — jadi halaman tampak baik-baik saja,
     * hanya menunya yang hilang. Tidak ada tes render yang bisa menangkapnya;
     * yang menangkap hanya pemeriksaan ekspresinya, seperti di bawah.
     */
    public function test_sidebar_tidak_memakai_ekspresi_tampil_yang_selalu_salah(): void
    {
        $html = $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->getContent();

        $this->assertStringNotContainsString(
            'sidebar || undefined',
            $html,
            'Ekspresi ini selalu falsy, sehingga sidebar hilang di desktop.',
        );

        // Sidebar harus terbuka bila state drawer aktif ATAU layar selebar
        // desktop. `wide` disediakan layout lewat x-data.
        $this->assertStringContainsString('x-show="sidebar || wide"', $html);
        $this->assertStringContainsString('wide:', $html);
    }

    /**
     * Overlay drawer harus tunduk pada lebar layar, bukan hanya state.
     *
     * x-show menulis display:block sebagai inline style, dan inline style
     * mengalahkan kelas `lg:hidden`. Tanpa penjaga `!wide`, membuka menu di
     * layar sempit lalu melebarkan jendela ke desktop meninggalkan lapisan
     * gelap yang menutupi seluruh halaman admin.
     */
    public function test_overlay_drawer_hanya_untuk_layar_sempit(): void
    {
        $html = $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('x-show="sidebar && !wide"', $html);
    }
}
