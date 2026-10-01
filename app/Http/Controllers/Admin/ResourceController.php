<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Admin\ResourceField;
use App\Support\RichTextSanitizer;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

abstract class ResourceController extends Controller
{
    /**
     * @return class-string<Model>
     */
    abstract public function model(): string;

    abstract public function singular(): string;

    abstract public function plural(): string;

    /**
     * Prefix route segment, contoh: "study-programs".
     */
    abstract public function routePrefix(): string;

    /**
     * Nama route untuk daftar (index).
     */
    abstract public function indexRoute(): string;

    /**
     * Definisi field formulir. Contoh:
     * [['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true]]
     *
     * @return list<ResourceField>
     */
    abstract public function fields(): array;

    /**
     * Kolom yang dicari pada halaman index.
     *
     * @return list<string>
     */
    protected function searchable(): array
    {
        return [];
    }

    /**
     * Kolom yang bisa diurutkan pada halaman index.
     *
     * @return list<string>
     */
    protected function sortable(): array
    {
        return [];
    }

    /**
     * Arah urutan default untuk kolom pertama di sortable().
     *
     * Defaultnya menurun, cocok untuk kolom waktu seperti created_at
     * (yang terbaru di atas). Resource yang urutan tampilnya ditentukan
     * staf lewat kolom sort_order harus mengembalikan 'asc', supaya tabel
     * admin searah dengan halaman publik — keduanya sama-sama menaik,
     * sehingga "Urutan Tampil 1" tampil paling atas di kedua tempat.
     */
    protected function defaultSortDirection(): string
    {
        return 'desc';
    }

    /**
     * Query dasar dengan relasi yang dibutuhkan.
     */
    protected function query(): Builder
    {
        return $this->model()::query();
    }

    /**
     * Relasi yang di-eager load pada halaman index.
     *
     * @return list<string>
     */
    protected function indexRelations(): array
    {
        return [];
    }

    /**
     * Relasi yang di-eager load pada halaman form.
     *
     * @return list<string>
     */
    protected function formRelations(): array
    {
        return $this->indexRelations();
    }

    /**
     * Filter khusus yang ditambahkan ke $request ( overridable per resource).
     */
    protected function applyFilters(Builder $query, Request $request): void
    {
        //
    }

    /**
     * Jumlah item per halaman pada index.
     */
    protected function perPage(): int
    {
        return 15;
    }

    /**
     * Route model binding: gunakan kolom default model.
     */
    protected function findModel(string $id): Model
    {
        $modelClass = $this->model();
        $model = new $modelClass;

        return $modelClass::query()
            ->with($this->formRelations())
            ->where($model->getRouteKeyName(), $id)
            ->firstOrFail();
    }

    /* ------------------------------------------------------------------ */
    /* Actions */
    /* ------------------------------------------------------------------ */

    public function index(Request $request): View
    {
        Gate::forUser($request->user())->authorize('viewAny', $this->model());

        $query = $this->query()->with($this->indexRelations());

        $this->applyFilters($query, $request);

        $search = trim((string) $request->query('q', ''));

        if ($search !== '' && $this->searchable() !== []) {
            $query->where(function (Builder $inner) use ($search): void {
                foreach ($this->searchable() as $index => $column) {
                    $index === 0
                        ? $inner->where($column, 'like', "%{$search}%")
                        : $inner->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        $items = $query
            ->when(
                $this->sortable() !== [],
                fn (Builder $q) => $q->when(
                    $request->query('sort'),
                    fn (Builder $inner, string $sort) => $inner->orderBy(
                        in_array($sort, $this->sortable(), true) ? $sort : ($this->sortable()[0] ?? 'id'),
                        $request->query('dir') === 'asc' ? 'asc' : 'desc',
                    ),
                    fn (Builder $inner) => $inner->orderBy(
                        $this->sortable()[0] ?? 'id',
                        $this->defaultSortDirection(),
                    ),
                ),
            )
            ->paginate($this->perPage())
            ->withQueryString();

        return view('admin.resources.index', [
            'controller' => $this,
            'items' => $items,
            'search' => $search,
            'sort' => (string) $request->query('sort', ''),
            'direction' => (string) $request->query('dir', $this->defaultSortDirection()),
        ]);
    }

    public function create(): View
    {
        return view('admin.resources.create', [
            'controller' => $this,
            'record' => null,
            'form' => $this->formPayload(null),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $modelClass = $this->model();

        Gate::forUser($request->user())->authorize('create', $modelClass);

        $data = $this->validated($request, null);

        $record = $modelClass::query()->create($data);

        $this->afterWrite($record, $request);

        if ($request->input('action') === 'save-add') {
            return redirect()
                ->route($this->indexRoute().'.create')
                ->with('success', $this->singular().' berhasil ditambahkan.');
        }

        return redirect()
            ->route($this->indexRoute().'.index')
            ->with('success', $this->singular().' berhasil ditambahkan.');
    }

    public function edit(string $id): View
    {
        $record = $this->findModel($id);

        Gate::forUser(request()->user())->authorize('update', $record);

        return view('admin.resources.edit', [
            'controller' => $this,
            'record' => $record,
            'form' => $this->formPayload($record),
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $record = $this->findModel($id);

        Gate::forUser($request->user())->authorize('update', $record);

        $data = $this->validated($request, $record);

        $record->fill($data)->save();

        $this->afterWrite($record, $request);

        return redirect()
            ->route($this->indexRoute().'.index')
            ->with('success', $this->singular().' berhasil diperbarui.');
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $record = $this->findModel($id);

        Gate::forUser($request->user())->authorize('delete', $record);

        $this->beforeDelete($record);

        $record->delete();

        return back()->with('success', $this->singular().' berhasil dihapus.');
    }

    /* ------------------------------------------------------------------ */
    /* Validation */
    /* ------------------------------------------------------------------ */

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?Model $record): array
    {
        $data = $request->validate(
            $this->rules($record),
            $this->messages(),
            $this->attributes(),
        );

        foreach ($this->fields() as $field) {
            if ($field->isFile()) {
                $data[$field->name] = $field->storeUpload($request, $record);
            }

            if ($field->type === 'checkbox' && ! array_key_exists($field->name, $data)) {
                $data[$field->name] = false;
            }

            if ($field->isRichText() && filled($data[$field->name] ?? null)) {
                $data[$field->name] = RichTextSanitizer::clean($data[$field->name]);
            }

            // Field `combobox` menerima teks bebas dari staf, jadi spasi ganda
            // dan spasi di ujung harus diratakan lebih dulu. Tanpa ini kategori
            // "  Ruang  kelas " tersimpan apa adanya dan tidak akan cocok dengan
            // filter "Ruang kelas" yang sudah ada.
            if ($field->type === 'combobox') {
                $data[$field->name] = ResourceField::normalizeLooseValue($data[$field->name] ?? null);
            }

            // Field `list` disunting sebagai textarea (satu baris per item)
            // tetapi kolomnya menyimpan array. Diubah di sini supaya model
            // cukup memberi cast 'array' dan view tinggal meloopnya.
            if ($field->type === 'list') {
                $data[$field->name] = ResourceField::stringToList($data[$field->name] ?? null);
            }

            if ($field->isSluggable() && blank($data[$field->name] ?? null)) {
                $data[$field->name] = $this->uniqueSlug(
                    Str::slug($data[$field->firstNameForSlug()] ?? $data[$this->slugSource()] ?? ''),
                    $record,
                );
            }
        }

        return array_filter(
            $data,
            fn (string $key): bool => ! str_ends_with($key, '_removed') || ($data[$key] ?? false) === false,
            ARRAY_FILTER_USE_KEY,
        ) + $this->booleans($request);
    }

    /**
     * Kolom sumber slug otomatis untuk model tanpa kolom `title`.
     */
    protected function slugSource(): string
    {
        return 'title';
    }

    /**
     * Pastikan slug tetap unik dengan menambahkan sufix angka bila perlu.
     */
    protected function uniqueSlug(string $base, ?Model $record): string
    {
        $base = $base !== '' ? $base : 'item';
        $modelClass = $this->model();
        $slug = $base;
        $suffix = 2;

        while ($modelClass::query()
            ->where('slug', $slug)
            ->when($record, fn ($query) => $query->whereKeyNot($record->getKey()))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(?Model $record = null): array
    {
        $rules = [];

        foreach ($this->fields() as $field) {
            $fieldRules = $field->rules($record, $this->model());

            if ($existsRule = $this->relationExistsRule($field)) {
                $fieldRules = array_merge((array) $fieldRules, $existsRule);
            }

            $rules[$field->name] = $fieldRules;
        }

        return $rules;
    }

    /**
     * Pastikan id yang dipilih benar-benar ada pada tabel relasi.
     *
     * @return list<string>
     */
    protected function relationExistsRule(ResourceField $field): array
    {
        if ($field->relation === null || ! in_array($field->type, ['select', 'multiselect'], true)) {
            return [];
        }

        $instance = new ($this->model());

        if (! method_exists($instance, $field->relation)) {
            return [];
        }

        $related = $instance->{$field->relation}();

        if (! $related instanceof BelongsTo && ! $related instanceof BelongsToMany) {
            return [];
        }

        $relatedModel = $related->getRelated();

        return ['exists:'.$relatedModel->getTable().','.$relatedModel->getKeyName()];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        $messages = [];

        foreach ($this->fields() as $field) {
            $messages[$field->name.'.required'] = $field->label.' wajib diisi.';
        }

        return $messages;
    }

    /**
     * @return array<string, string>
     */
    protected function attributes(): array
    {
        $attributes = [];

        foreach ($this->fields() as $field) {
            $attributes[$field->name] = Str::lower($field->label);
        }

        return $attributes;
    }

    /**
     * @return array<string, bool>
     */
    protected function booleans(Request $request): array
    {
        $values = [];

        foreach ($this->fields() as $field) {
            if ($field->type === 'checkbox') {
                $values[$field->name] = $request->boolean($field->name);
            }
        }

        return $values;
    }

    /* ------------------------------------------------------------------ */
    /* Options & form values */
    /* ------------------------------------------------------------------ */

    /**
     * @return array<string, mixed>
     */
    public function formPayload(?Model $record): array
    {
        $payload = [];

        foreach ($this->fields() as $field) {
            $value = $field->currentValue($record);

            $payload[$field->name] = $field->isRichText() ? RichTextSanitizer::clean($value) : $value;
        }

        return $payload;
    }

    /**
     * Opsi untuk field select/checkbox/radio.
     *
     * @return array<string, string>
     */
    public function options(): array
    {
        return [];
    }

    /**
     * Field yang ditampilkan sebagai kolom pada halaman index.
     * Default: field dengan inTable = true.
     *
     * @return list<ResourceField>
     */
    public function tableFields(): array
    {
        return array_values(array_filter(
            $this->fields(),
            fn (ResourceField $field): bool => $field->inTable,
        ));
    }

    /**
     * Opsi select untuk sebuah field (mengarenessi relasi).
     *
     * @return array<string|int, string>
     */
    public function optionsFor(ResourceField $field): array
    {
        if ($field->relation !== null && $field->options === []) {
            return $this->relationOptions($field->relation);
        }

        return $field->options;
    }

    /**
     * Aksi tambahan per baris (lihat, dst).
     *
     * @return list<array{url: string, icon: string, title: string, class: string, target?: string}>
     */
    public function rowActions(Model $record): array
    {
        return [];
    }

    /**
     * Parameter route tambahan untuk semua URL resource ini.
     *
     * Hanya dibutuhkan resource yang bersarang, misalnya Pencapaian yang URL-nya
     * harus selalu menyebut alumni induknya. Resource biasa membiarkan kosong,
     * sehingga view admin tetap bisa memakai route() tanpa parameter tambahan.
     *
     * @return array<string, mixed>
     */
    public function extraRouteParameters(): array
    {
        return [];
    }

    /**
     * Deskripsi singkat record untuk subtitle halaman edit.
     */
    public function describe(Model $record): string
    {
        foreach (['title', 'name', 'statement', 'label', 'key'] as $attribute) {
            if (filled($record->getAttribute($attribute))) {
                return (string) $record->getAttribute($attribute);
            }
        }

        return 'ID '.$record->getKey();
    }

    /**
     * Tombol aksi tambahan di area submit (mis. "Simpan & tambah lagi").
     *
     * @return list<array{value: string, label: string, icon: string, class: string}>
     */
    public function submitOptions(): array
    {
        return [
            ['value' => 'save-add', 'label' => 'Simpan & tambah lagi', 'icon' => 'plus', 'class' => 'btn-outline'],
        ];
    }

    /**
     * Opsi relasi untuk field select dengan sumber model lain.
     *
     * @return array<string, string>
     */
    protected function relationOptions(string $relation, ?string $labelColumn = null): array
    {
        $instance = new ($this->model());

        if (! method_exists($instance, $relation)) {
            return [];
        }

        $related = $instance->{$relation}();

        $relatedModel = $related instanceof BelongsTo || $related instanceof BelongsToMany
            ? $related->getRelated()
            : null;

        if ($relatedModel === null) {
            return [];
        }

        return $relatedModel::query()
            ->orderBy($labelColumn ?? $this->labelColumnFor($relatedModel))
            ->pluck($labelColumn ?? $this->labelColumnFor($relatedModel), $relatedModel->getKeyName())
            ->all();
    }

    /**
     * Pilih kolom label yang tersedia pada model terkait.
     */
    private function labelColumnFor(Model $model): string
    {
        foreach (['name', 'title', 'label', 'period', 'statement', 'code', 'key'] as $candidate) {
            if (Schema::hasColumn($model->getTable(), $candidate)) {
                return $candidate;
            }
        }

        return $model->getKeyName();
    }

    /* ------------------------------------------------------------------ */
    /* Hooks */
    /* ------------------------------------------------------------------ */

    protected function afterWrite(Model $record, Request $request): void
    {
        $this->syncManyToMany($record, $request);
    }

    protected function beforeDelete(Model $record): void
    {
        //
    }

    /**
     * Sinkronkan input "name[]" (multi-select) ke relasi many-to-many.
     *
     * Relasi harus diambil dari $record, bukan dari instance baru. Instance baru
     * belum punya primary key, jadi sync() menulis foreign key null dan gagal
     * dengan NOT NULL constraint instead of menyimpan pilihan staf.
     */
    protected function syncManyToMany(Model $record, Request $request): void
    {
        foreach ($this->fields() as $field) {
            if ($field->type !== 'multiselect' || $field->relation === null) {
                continue;
            }

            $related = $record->{$field->relation}();

            if ($related instanceof BelongsToMany) {
                $related->sync($request->input($field->name, []));
            }
        }
    }
}
