<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\SchoolContent;
use Illuminate\Contracts\View\View;

class OrganizationController extends Controller
{
    public function index(): View
    {
        return view('pages.lainnya.organisasi', [
            'organizations' => SchoolContent::organizations(),
        ]);
    }
}
