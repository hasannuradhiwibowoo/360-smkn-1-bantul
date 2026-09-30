<?php

namespace App\Http\Controllers\Admin;

use App\Models\Subject;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Model;

/**
 * CRUD mata pelajaran.
 *
 * Tabel `subjects` sudah lama ada dan dipakai guru normada lewat kolom
 * subject_id, tapi tidak punya menu admin sama sekali: satu-satunya cara
 * menambah mapel baru adalah lewat database. Akibatnya guru normada baru
 * terpaksa memakai salah satu dari delapan mapel hasil seeder, dan karena
 * chip filter di halaman Join Us ditulis tetap, mapel baru itu tidak akan
 * pernah punya chip sendiri — gurunya hanya muncul di bawah "Semua Guru".
 *
 * Controller ini menutup celah itu. Kolom sort_order, icon, dan chip_label
 * yang dibacanya ditambahkan di migrasi
 * 2026_09_30_000200_add_display_columns_to_subjects_table.php.
 */
class SubjectController extends ResourceController
{
    public function model(): string
    {
        return Subject::class;
    }

    public function singular(): string
    {
        return 'Mata Pelajaran';
    }

    public function plural(): string
    {
        return 'Mata Pelajaran';
    }

    public function routePrefix(): string
    {
        return 'subjects';
    }

    public function indexRoute(): string
    {
        return 'admin.subjects';
    }

    protected function searchable(): array
    {
        return ['name', 'slug'];
    }

    protected function sortable(): array
    {
        return ['sort_order', 'name', 'created_at'];
    }

    /**
     * Urutan tampil ditentukan staf lewat kolom sort_order, jadi arah
     * bawaannya menaik — sama seperti StudyProgramController.
     */
    protected function defaultSortDirection(): string
    {
        return 'asc';
    }

    protected function slugSource(): string
    {
        return 'name';
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::make('name', 'Nama Mata Pelajaran', 'text', [
                'required' => true,
                'width' => 8,
                'help' => 'Tulis persis seperti yang ingin tampil di chip filter halaman Join Us, contoh: Bahasa Indonesia.',
            ]),
            ResourceField::make('chip_label', 'Teks Singkat di Chip', 'text', [
                'required' => false,
                'width' => 4,
                'help' => 'Kosongkan bila namanya sudah cukup pendek. Diisi hanya bila chip perlu teks lebih pendek — contoh: "IPAS & Seni Budaya" tampil sebagai "IPAS & Seni".',
            ]),
            ResourceField::make('slug', 'Slug URL', 'slug', [
                'required' => false,
                'width' => 6,
                'help' => 'Kosongkan untuk otomatis dari nama.',
            ]),
            ResourceField::make('sort_order', 'Urutan Chip Filter', 'integer', [
                'required' => false,
                'width' => 6,
                'help' => 'Chip di halaman Join Us diurutkan dari angka terkecil. Chip "Semua Guru" selalu paling kiri dan tidak dihitung di sini.',
            ]),
            // inTable dimatikan: halaman daftar admin tidak memuat Font Awesome,
            // jadi ikonnya tidak akan terlihat dan nama ikonnya hanya tercetak
            // sebagai teks mentah di kolom.
            ResourceField::make('icon', 'Ikon Chip', 'icon', [
                'inTable' => false,
                'help' => 'Ikon di chip filter mata pelajaran pada halaman Join Us.',
            ]),
        ];
    }

    /**
     * Cegah menghapus mapel yang masih dipakai guru.
     *
     * Kolom teachers.subject_id memakai nullOnDelete, jadi tanpa penjaga ini
     * menghapus mapel akan diam-diam melepas mapel dari guru-gurunya: kartunya
     * tetap tampil di halaman publik, tapi badge mapelnya hilang dan kartu itu
     * tidak lagi cocok dengan chip mana pun. Kerusakan itu tidak terlihat
     * sama sekali dari panel admin — hanya dari halaman publik.
     *
     * Diblokir, bukan sekadar diperingatkan: tidak ada keadaan "guru normada
     * tanpa mata pelajaran" yang bermakna, dan membiarkan tombol hapusnya
     * tetap bekerja membuat jalur merusaknya berjarak satu klik.
     */
    protected function beforeDelete(Model $record): void
    {
        $dipakai = $record->teachers()->count();

        if ($dipakai > 0) {
            abort(redirect()
                ->back()
                ->with('error', "Mata pelajaran \"{$record->name}\" masih dipakai {$dipakai} guru. "
                    .'Pindahkan guru-guru itu ke mata pelajaran lain dulu sebelum menghapusnya.'));
        }
    }
}
