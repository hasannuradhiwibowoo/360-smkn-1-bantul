<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PklPartner;
use Illuminate\Contracts\View\View;

class PklPartnerController extends Controller
{
    /**
     * Direktori dudi PKL. Dibaca dari tabel pkl_partners supaya daftarnya
     * bisa disunting lewat admin, bukan dikunci di kode.
     */
    public function index(): View
    {
        return view('pages.informasi.pkl', [
            'partners' => PklPartner::query()->ordered()->get(),
        ]);
    }
}
