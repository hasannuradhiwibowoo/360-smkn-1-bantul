<?php

namespace App\Http\Controllers\Admin;

use App\Models\AlumniAchievement;
use App\Models\DistinguishedAlumni;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * CRUD pencapaian alumni, dikelompokkan di bawah satu alumni.
 *
 * Pencapaian adalah hasMany dari alumni, jadi ResourceController generik tidak
 * bisa dipakai apa adanya: ia tidak pernah membatasi query ke satu induk, dan
 * kolom distinguished_alumni_id tidak boleh diisi bebas dari form. Tanpa dua
 * penjaga itu, capaian satu alumni bisa diedit dari form alumni lain dan daftar
 * yang terbuka akan mencampur capaian semua orang.
 *
 * Induk datang dari route bersarang
 * (`/admin/distinguished-alumni/{alumni}/achievements`), bukan dari parameter
 * query, sehingga tidak bisa dilewati atau ditebak.
 */
class AlumniAchievementController extends ResourceController
{
    /**
     * Kategori yang juga dipakai halaman publik lewat
     * AlumniAchievement::CATEGORIES. Dideklarasikan ulang di sini supaya
     * pilihan pada form admin tidak bisa berbeda dari label yang tampil publik.
     */
    public const CATEGORIES = [
        'Karier' => 'Karier',
        'Prestasi' => 'Prestasi',
        'Kompetisi' => 'Kompetisi',
        'Teknologi' => 'Teknologi',
        'Wirausaha' => 'Wirausaha',
        'Akademik' => 'Akademik',
        'Kontribusi' => 'Kontribusi',
    ];

    public const LEVELS = [
        'Kecamatan' => 'Kecamatan',
        'Kabupaten' => 'Kabupaten',
        'Provinsi' => 'Provinsi',
        'Nasional' => 'Nasional',
        'Internasional' => 'Internasional',
    ];

    public function model(): string
    {
        return AlumniAchievement::class;
    }

    public function singular(): string
    {
        return 'Pencapaian';
    }

    public function plural(): string
    {
        return 'Pencapaian';
    }

    public function routePrefix(): string
    {
        return 'distinguished-alumni.achievements';
    }

    public function indexRoute(): string
    {
        return 'admin.distinguished-alumni.achievements';
    }

    protected function indexRelations(): array
    {
        return [];
    }

    protected function searchable(): array
    {
        return ['title', 'organization', 'category', 'level'];
    }

    protected function sortable(): array
    {
        return ['sort_order', 'created_at'];
    }

    /**
     * Urutan sesuai kolom sort_order, sama seperti induknya.
     */
    protected function defaultSortDirection(): string
    {
        return 'asc';
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::make('title', 'Judul Pencapaian', 'text', [
                'required' => true,
                'width' => 12,
            ]),
            ResourceField::select('category', 'Kategori', self::CATEGORIES, null, true),
            ResourceField::select('level', 'Tingkat', self::LEVELS, null, true),
            ResourceField::make('organization', 'Penyelenggara / Perusahaan', 'text', [
                'required' => false,
                'width' => 6,
            ]),
            ResourceField::make('year', 'Tahun', 'text', [
                'required' => false,
                'width' => 6,
                'help' => 'Contoh: 2024.',
            ]),
            ResourceField::make('period', 'Periode', 'text', [
                'required' => false,
                'width' => 6,
                'help' => 'Untuk capaian yang masih berjalan, contoh: 2025 - Sekarang.',
            ]),
            // Kolom description NOT NULL, jadi wajib diisi. Field-nya dibuat
            // lewat make() + withAttributes(), bukan shortcut textarea(),
            // karena shortcut itu tidak pernah menandai field sebagai wajib —
            // membiarkannya opsional membuat form lolos validasi lalu gagal
            // dengan error database saat disimpan.
            ResourceField::make('description', 'Penjelasan', 'textarea', [
                'required' => true,
                'width' => 12,
                'inTable' => false,
            ])->withAttributes(['rows' => '4']),
            ResourceField::textarea('extra_info', 'Keterangan Tambahan', false, 2)
                ->withHelp('Catatan kecil, contoh: "Juara 1 TIM Presisi".'),
            ResourceField::make('sort_order', 'Urutan Tampil', 'integer', [
                'required' => false,
                'width' => 6,
                'help' => 'Angka paling kecil tampil paling dulu.',
            ]),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function options(): array
    {
        return [
            'category' => self::CATEGORIES,
            'level' => self::LEVELS,
        ];
    }

    public function describe(Model $record): string
    {
        return (string) ($record->title ?: 'ID '.$record->getKey());
    }

    /* ------------------------------------------------------------------ */
    /* Batasan ke satu alumni */
    /* ------------------------------------------------------------------ */

    /**
     * Induk aktif, diambil dari route bersarang.
     *
     * Diambil manual, bukan lewat type-hint pada tanda tangan method.
     * Laravel hanya menjalankan implicit route model binding untuk parameter
     * yang benar-benar ada di tanda tangan method, dan method store()/update()
     * di ResourceController hanya menerima $request dan $id — menambah
     * parameter baru di sini juga melanggar aturan kompatibilitas tanda
     * tangan PHP. Hasilnya: tanpa pencarian manual, route('alumni') selalu
     * berupa string dan setiap halaman pencapaian langsung 404.
     */
    private function parentAlumni(): ?DistinguishedAlumni
    {
        $alumni = request()->route('alumni');

        if ($alumni instanceof DistinguishedAlumni) {
            return $alumni;
        }

        return DistinguishedAlumni::query()->find($alumni);
    }

    /**
     * Tanpa ini, daftar pencapaian akan menampilkan capaian semua alumni.
     */
    protected function query(): Builder
    {
        $alumni = $this->parentAlumni();

        return $alumni === null
            ? parent::query()->whereRaw('1 = 0')
            : parent::query()->forAlumni($alumni->getKey());
    }

    /**
     * Menyisipkan alumni ke setiap URL resource ini.
     *
     * Tanpa ini, halaman detail pencapaian tidak punya cara kembali ke daftar
     * pencapaian milik alumni yang sama.
     *
     * @return array<string, mixed>
     */
    public function extraRouteParameters(): array
    {
        $alumni = $this->parentAlumni();

        return $alumni === null ? [] : ['alumni' => $alumni->getKey()];
    }

    /**
     * Capaian milik alumni lain harus 404, bukan sekadar tidak tampil.
     *
     * Route bersarang membuat URL milik orang lain tidak bisa ditebak, tapi
     * id-nya masih bisa disisipkan ke URL milik sendiri. Tanpa penjaga ini,
     * menukar dua angka cukup untuk mengedit capaian alumni lain.
     */
    protected function findModel(string $id): Model
    {
        $record = parent::findModel($id);

        $alumni = $this->parentAlumni();

        abort_if(
            $alumni !== null
            && (int) $record->getAttribute('distinguished_alumni_id') !== (int) $alumni->getKey(),
            404
        );

        return $record;
    }

    public function store(Request $request): RedirectResponse
    {
        $alumni = $this->parentAlumni();

        abort_if($alumni === null, 404);

        Gate::forUser($request->user())->authorize('create', $this->model());

        $data = $this->validated($request, null);

        // Diisi server dari route, bukan dibaca dari form.
        $data['distinguished_alumni_id'] = $alumni->getKey();

        $record = AlumniAchievement::query()->create($data);

        $this->afterWrite($record, $request);

        $route = $request->input('action') === 'save-add'
            ? $this->indexRoute().'.create'
            : $this->indexRoute().'.index';

        return redirect()
            ->route($route, $this->extraRouteParameters())
            ->with('success', $this->singular().' berhasil ditambahkan.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $record = $this->findModel($id);

        Gate::forUser($request->user())->authorize('update', $record);

        $record->fill($this->validated($request, $record))->save();

        $this->afterWrite($record, $request);

        return redirect()
            ->route($this->indexRoute().'.index', $this->extraRouteParameters())
            ->with('success', $this->singular().' berhasil diperbarui.');
    }
}
