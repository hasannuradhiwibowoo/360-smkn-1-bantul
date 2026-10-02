<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\SchoolContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));

        $partners = SchoolContent::partnerDirectory();

        $filtered = collect($partners)
            ->when($category !== '', fn ($collection) => $collection->where('category', $category))
            ->when($search !== '', fn ($collection) => $collection->filter(
                fn (array $partner): bool => $this->matchesSearch($partner, $search),
            ))
            ->values()
            ->all();

        return view('pages.profil.kerja-sama', [
            'partners' => $filtered,
            'categories' => SchoolContent::partnerCategories(),
            'filters' => [
                'search' => $search,
                'category' => $category,
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $partner = SchoolContent::partner($slug);

        abort_unless($partner !== null, 404);

        return view('pages.profil.kerja-sama-detail', [
            'partner' => $partner,
        ]);
    }

    /**
     * Pencarian menyentuh nama, nama lengkap, kategori, dan layanan utama —
     * semuanya dari data yang sama dengan yang dirender ke kartu.
     */
    private function matchesSearch(array $partner, string $search): bool
    {
        $haystack = implode(' ', [
            $partner['name'],
            $partner['fullName'],
            $partner['category'],
            $partner['shortDescription'],
            $partner['mainService'],
        ]);

        return str_contains(mb_strtolower($haystack), mb_strtolower($search));
    }
}
