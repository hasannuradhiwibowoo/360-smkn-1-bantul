<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SpmbController extends Controller
{
    public function index(Request $request): View
    {
        $downloads = Download::query()
            ->published()
            ->where('category', 'Berkas SPMB')
            ->latest()
            ->paginate(15);

        return view('pages.informasi.spmb', [
            'downloads' => $downloads,
        ]);
    }
}
