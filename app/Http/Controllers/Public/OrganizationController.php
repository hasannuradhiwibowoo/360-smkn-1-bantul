<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\SchoolContent;
use Illuminate\Contracts\View\View;

class OrganizationController extends Controller
{
    public function index(): View
    {
        // Sumber yang sama dengan kartu organisasi di halaman Join Us, supaya
        // editan dari admin.organizations langsung tampil di kedua tempat.
        return view('pages.lainnya.organisasi', [
            'organizations' => SchoolContent::joinUsOrganizations(),
        ]);
    }
}
