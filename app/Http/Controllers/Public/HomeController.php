<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return $this->index();
    }

    public function index(): View
    {
        return view('pages.home', [
            'hero' => config('school.hero'),
        ]);
    }

    public function schoolMap(): View
    {
        return view('pages.school-map');
    }
}
