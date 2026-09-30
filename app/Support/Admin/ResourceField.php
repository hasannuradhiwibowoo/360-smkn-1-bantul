<?php

namespace App\Support\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class ResourceField
{
    /**
     * @param  list<string>  $options
     * @param  list<string>  $help
     * @param  array<string, string>  $attributes
     */
    public function __construct(
        public string $name,
        public string $label,
        public string $type = 'text',
        public bool $required = false,
        public ?string $relation = null,
        public array $options = [],
        public bool $inTable = true,
        public ?int $width = null,
        public string $help = '',
        public array $attributes = [],
        public bool $filterable = false,
        public ?string $sortColumn = null,
        public bool $translatable = false,
        public ?string $slugSource = null,
    ) {}

    /* ------------------------------------------------------------------ */
    /* Factory helpers */
    /* ------------------------------------------------------------------ */

    /**
     * @param  array<string, mixed>  $options
     */
    public static function make(string $name, string $label, string $type = 'text', array $options = []): self
    {
        return new self(
            name: $name,
            label: $label,
            type: $type,
            required: (bool) ($options['required'] ?? false),
            relation: $options['relation'] ?? null,
            options: (array) ($options['options'] ?? []),
            inTable: (bool) ($options['inTable'] ?? true),
            slugSource: $options['slugSource'] ?? null,
            width: isset($options['width']) ? (int) $options['width'] : null,
            help: (string) ($options['help'] ?? ''),
            attributes: (array) ($options['attributes'] ?? []),
            filterable: (bool) ($options['filterable'] ?? false),
            sortColumn: $options['sortColumn'] ?? null,
        );
    }

    /**
     * @param  array<string, string>  $options
     */
    public static function select(string $name, string $label, array $options, ?string $relation = null, bool $required = false, bool $inTable = true): self
    {
        return self::make($name, $label, 'select', [
            'options' => $options,
            'relation' => $relation,
            'required' => $required,
            'inTable' => $inTable,
        ]);
    }

    /**
     * @param  array<string, string>  $options
     */
    public static function multiselect(string $name, string $label, string $relation, array $options, bool $inTable = false): self
    {
        return self::make($name, $label, 'multiselect', [
            'options' => $options,
            'relation' => $relation,
            'inTable' => $inTable,
        ]);
    }

    public static function checkbox(string $name, string $label, bool $default = true): self
    {
        return self::make($name, $label, 'checkbox', ['inTable' => false]);
    }

    public static function textarea(string $name, string $label, bool $rich = false, int $rows = 4): self
    {
        return self::make($name, $label, $rich ? 'richtext' : 'textarea', ['width' => 12, 'inTable' => false])
            ->withAttributes(['rows' => (string) $rows]);
    }

    public static function image(string $name, string $label, string $help = ''): self
    {
        return self::make($name, $label, 'image', ['inTable' => true, 'help' => $help]);
    }

    public static function file(string $name, string $label, string $accept = '', string $help = ''): self
    {
        return self::make($name, $label, 'file', [
            'accept' => $accept,
            'help' => $help,
            'inTable' => true,
        ]);
    }

    public function withAttributes(array $attributes): self
    {
        $this->attributes = array_merge($this->attributes, $attributes);

        return $this;
    }

    public function withHelp(string $help): self
    {
        $this->help = $help;

        return $this;
    }

    /* ------------------------------------------------------------------ */
    /* Behaviour */
    /* ------------------------------------------------------------------ */

    public function isFile(): bool
    {
        return in_array($this->type, ['image', 'file'], true);
    }

    public function isSluggable(): bool
    {
        return $this->name === 'slug';
    }

    public function firstNameForSlug(): string
    {
        return $this->slugSource ?? 'title';
    }

    public function isRichText(): bool
    {
        return $this->type === 'richtext';
    }

    public function hasOptions(): bool
    {
        return in_array($this->type, ['select', 'multiselect', 'checkbox-group', 'radio'], true);
    }

    public function isBoolean(): bool
    {
        return $this->type === 'checkbox';
    }

    public function isTranslatable(): bool
    {
        return $this->translatable;
    }

    public function sortColumn(): string
    {
        return $this->sortColumn ?? $this->name;
    }

    public function accept(): string
    {
        return (string) ($this->attributes['accept'] ?? '');
    }

    public function disk(): string
    {
        return (string) ($this->attributes['disk'] ?? 'public');
    }

    public function directory(): string
    {
        return (string) ($this->attributes['directory'] ?? $this->name);
    }

    public function maxKilobytes(): int
    {
        return (int) ($this->attributes['max_kb'] ?? ($this->type === 'image' ? 2048 : 10240));
    }

    public function mimeRules(): string
    {
        if ($this->type === 'image') {
            return 'mimes:jpg,jpeg,png,webp,avif';
        }

        $accept = $this->accept();

        if ($accept === '') {
            return 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar';
        }

        $extensions = collect(explode(',', $accept))
            ->map(fn (string $ext): string => trim($ext, ". \t"))
            ->filter()
            ->implode(',');

        return "mimes:{$extensions}";
    }

    /* ------------------------------------------------------------------ */
    /* Validation */
    /* ------------------------------------------------------------------ */

    /**
     * @param  class-string<Model>  $model
     * @return array<int, mixed>|string
     */
    public function rules(?Model $record, string $model): array|string
    {
        $required = $this->required ? 'required' : 'nullable';

        return match ($this->type) {
            'image', 'file' => array_filter([
                $this->presence($record),
                $this->mimeRules(),
                "max:{$this->maxKilobytes()}",
            ]),
            'checkbox' => ['nullable', 'boolean'],
            'number' => [$required, 'numeric'],
            'integer' => [$required, 'integer'],
            'color' => [$required, 'regex:/^#[0-9a-fA-F]{6}$/'],
            'email' => [$required, 'email', 'max:255'],
            'url' => $this->linkRule($required),
            'slug' => [$required, 'max:255', $this->uniqueRule($record, $this->table($model), 'slug')],
            'datetime' => [$required, 'date'],
            'date' => [$required, 'date'],
            'richtext' => [$required, 'string', 'max:20000'],
            'textarea' => [$required, 'string', 'max:5000'],
            'select' => array_filter([$required, $this->optionsRule()]),
            'multiselect' => ['nullable', 'array'],
            'multiselect.*' => [$this->optionsRule()],
            default => [$required, 'string', 'max:255'],
        };
    }

    /**
     * Aturan untuk field bertipe `url`.
     *
     * Sengaja TIDAK memakai aturan `url` bawaan Laravel. Aturan itu menolak
     * path relatif ("/kontak") dan anchor dalam halaman ("#bagian"), padahal
     * keduanya tautan yang sah dan sering dipakai tombol di halaman publik.
     * Karena field ini juga dirender sebagai input teks biasa, penolakan di
     * server akan tampak sebagai kegagalan simpan tanpa sebab yang jelas.
     * Dipakai isValidLink() supaya URL lengkap, path relatif, dan anchor
     * sama-sama diterima.
     *
     * @return array<int, mixed>
     */
    protected function linkRule(string $required): array
    {
        return [$required, 'string', 'max:255', function (string $attribute, mixed $value, \Closure $fail): void {
            if (is_string($value) && $value !== '' && ! static::isValidLink($value)) {
                $fail('Isi dengan URL lengkap (https://…), path seperti /kontak, atau anchor seperti #bagian.');
            }
        }];
    }

    /**
     * Tautan yang boleh disimpan: URL lengkap, path relatif, atau anchor.
     */
    public static function isValidLink(string $value): bool
    {
        if (str_starts_with($value, '#') || str_starts_with($value, '/')) {
            return true;
        }

        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Select dengan opsi eksplisit divalidasi terhadap key-nya. Select yang
     * opsinya berasal dari relasi (foreign key) divalidasi sebagai id integer.
     *
     * @return array<int, mixed>|string
     */
    protected function optionsRule(): array|string
    {
        if ($this->options !== []) {
            return Rule::in(array_keys($this->options));
        }

        if ($this->relation !== null) {
            return 'integer';
        }

        return 'string';
    }

    /**
     * @param  class-string<Model>  $model
     */
    protected function uniqueRule(?Model $record, string $table, string $column): Unique
    {
        return Rule::unique($table, $column)->ignore($record?->getKey());
    }

    /**
     * @param  class-string<Model>  $model
     */
    protected function table(string $model): string
    {
        return (new $model)->getTable();
    }

    /**
     * Berkas wajib diisi saat membuat, opsional saat record sudah punya berkas.
     */
    protected function presence(?Model $record): string
    {
        if ($record !== null && filled($record->{$this->name})) {
            return 'nullable';
        }

        return $this->required ? 'required' : 'nullable';
    }

    /* ------------------------------------------------------------------ */
    /* Values */
    /* ------------------------------------------------------------------ */

    public function currentValue(?Model $record): mixed
    {
        if ($record === null) {
            return $this->type === 'checkbox' ? false : null;
        }

        if ($this->type === 'multiselect' && $this->relation !== null) {
            return $record->{$this->relation}->pluck($record->{$this->relation}->first()?->getKeyName() ?? 'id')
                ->all();
        }

        $value = $record->getAttribute($this->name);

        if ($value instanceof \DateTimeInterface && in_array($this->type, ['date', 'datetime'], true)) {
            return $this->type === 'date' ? $value->format('Y-m-d') : $value->format('Y-m-d\TH:i');
        }

        return $value;
    }

    /**
     * Simpan hasil upload dan kembalikan path di database.
     */
    public function storeUpload(Request $request, ?Model $record): ?string
    {
        if (! $request->hasFile($this->name)) {
            $existing = $record?->getAttribute($this->name);

            if ($request->boolean($this->name.'_remove')) {
                if ($existing && Storage::disk('public')->exists($existing)) {
                    Storage::disk('public')->delete($existing);
                }

                return null;
            }

            return $existing;
        }

        /** @var UploadedFile $file */
        $file = $request->file($this->name);

        $existing = $record?->getAttribute($this->name);

        $path = $file->store($this->directory(), $this->disk());

        if ($existing && Storage::disk($this->disk())->exists($existing)) {
            Storage::disk($this->disk())->delete($existing);
        }

        return $path;
    }

    public function storageUrl(?string $path): ?string
    {
        return $path ? Storage::disk('public')->url($path) : null;
    }

    public function isImagePath(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        return Str::of($path)->lower()->match('/\.(jpg|jpeg|png|webp|avif|gif)$/') !== null
            || Str::of($path)->lower()->match('/\.(svg)$/') !== null;
    }
}
