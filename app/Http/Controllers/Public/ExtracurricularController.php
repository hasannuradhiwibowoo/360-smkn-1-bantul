<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ExtracurricularController extends Controller
{
    public function index(): View
    {
        return view('pages.lainnya.ekstrakurikuler');
    }
}
