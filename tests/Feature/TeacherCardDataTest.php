<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Turunan data untuk kartu guru di halaman Join Us.
 *
 * Kartu menampilkan pendidikan dan lama pengalaman, padahal tabel teachers
 * tidak punya kolom khusus untuk keduanya. Nilainya diturunkan dari kolom
 * yang ada, jadi tes ini mengunci hasil turunannya terhadap data sungguhan.
 */
class TeacherCardDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_pendidikan_diambil_dari_bagian_setelah_jabatan(): void
    {
        $subject = Subject::create(['name' => 'Matematika']);
        $teacher = Teacher::create([
            'name' => 'Dra. Tri Wahyuni, M.Pd.',
            'subject_id' => $subject->id,
            'position' => 'Guru Matematika — S2 Pendidikan Matematika, UNY',
        ]);

        $this->assertSame('S2 Pendidikan Matematika, UNY', $teacher->education());
    }

    public function test_pendidikan_kembali_utuh_bila_pola_tidak_dikenal(): void
    {
        $teacher = Teacher::create([
            'name' => 'Tanpa Mapel',
            'position' => 'Kepala Sekolah',
        ]);

        $this->assertSame('Kepala Sekolah', $teacher->education());
    }

    /**
     * Nama mata pelajaran pada data sekolah ini tidak selalu sama persis
     * dengan teks di kolom position. Dua kasus nyata:
     *   "Guru PJOK — S1 ..."                   mapelnya "Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)"
     *   "Guru Pendidikan Agama Islam — S2 ..." mapelnya "Pendidikan Agama dan Budi Pekerti"
     * Kalau pemotongan bersandar pada nama mapel, keduanya salah potong.
     */
    public function test_pendidikan_benar_saat_nama_mapel_tidak_sama_persis(): void
    {
        $pjok = Subject::create(['name' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)']);
        $agama = Subject::create(['name' => 'Pendidikan Agama dan Budi Pekerti']);

        $this->assertSame(
            'S1 Pendidikan Jasmani & Kesehatan, UNY',
            Teacher::create([
                'name' => 'Agus Setiawan, S.Pd.',
                'subject_id' => $pjok->id,
                'position' => 'Guru PJOK — S1 Pendidikan Jasmani & Kesehatan, UNY',
            ])->education(),
        );

        $this->assertSame(
            'S2 Pendidikan Islam, UIN Sunan Kalijaga',
            Teacher::create([
                'name' => 'H. Muhammad Arifin, S.Ag., M.Pd.I.',
                'subject_id' => $agama->id,
                'position' => 'Guru Pendidikan Agama Islam — S2 Pendidikan Islam, UIN Sunan Kalijaga',
            ])->education(),
        );
    }

    public function test_pendidikan_kosong_bila_position_kosong(): void
    {
        $this->assertNull(Teacher::create(['name' => 'Tanpa Jabatan'])->education());
    }

    public function test_pengalaman_diambil_dari_kalimat_deskripsi(): void
    {
        $teacher = Teacher::create([
            'name' => 'Guru Berpengalaman',
            'description' => 'Pembimbing olimpiade. Pengalaman mengajar 15 tahun.',
        ]);

        $this->assertSame(15, $teacher->experience());
    }

    public function test_pengalaman_null_bila_tidak_disebut(): void
    {
        $teacher = Teacher::create([
            'name' => 'Guru Baru',
            'description' => 'Baru bergabung tahun ini.',
        ]);

        $this->assertNull($teacher->experience());
    }

    public function test_foto_memakai_url_penuh_apa_adanya(): void
    {
        $url = 'https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?auto=format&fit=crop&w=350&q=80';
        $teacher = Teacher::create(['name' => 'Pakai Foto Unsplash', 'photo' => $url]);

        $this->assertSame($url, $teacher->photoUrl());
    }

    public function test_foto_path_storage_dijadikan_url_publik(): void
    {
        $teacher = Teacher::create(['name' => 'Pakai Foto Unggahan', 'photo' => 'teachers/abc.jpg']);

        $this->assertStringContainsString('teachers/abc.jpg', $teacher->photoUrl());
        $this->assertStringStartsWith('http', $teacher->photoUrl());
    }

    public function test_foto_kosong_memakai_fallback_yang_diberikan(): void
    {
        $teacher = Teacher::create(['name' => 'Tanpa Foto']);

        $this->assertSame('/gambar/contoh.jpg', $teacher->photoUrl('/gambar/contoh.jpg'));
        $this->assertStringContainsString('placeholder', $teacher->photoUrl());
    }

    /**
     * Seluruh guru normada hasil seeding harus menghasilkan pendidikan dan
     * mata pelajaran yang terisi. Kalau salah satu null, kartunya kehilangan
     * baris di halaman publik tanpa ada yang menyadari.
     *
     * Baris pengalaman tidak diwajibkan: deskripsi lima guru asli saat ini
     * tidak memuat kalimat "pengalaman N tahun", dan itu keadaan yang sah —
     * kartu hanya menampilkan baris itu kalau datanya memang ada.
     */
    public function test_seluruh_guru_normada_hasil_seeding_punya_pendidikan_dan_mapel(): void
    {
        $this->seed();

        $teachers = Teacher::query()->normada()->ordered()->with('subject')->get();

        $this->assertCount(5, $teachers);

        foreach ($teachers as $teacher) {
            $this->assertNotNull(
                $teacher->education(),
                "Pendidikan guru '{$teacher->name}' kosong.",
            );

            $this->assertNotNull(
                $teacher->subject?->name,
                "Mata pelajaran guru '{$teacher->name}' kosong.",
            );
        }
    }
}
