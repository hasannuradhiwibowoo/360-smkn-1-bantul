<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\SchoolContent;
use Illuminate\Contracts\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        return view('pages.program-keahlian.index', [
            'programs' => SchoolContent::programs(),
        ]);
    }

    public function show(string $studyProgram): View
    {
        $program = SchoolContent::program($studyProgram);

        abort_if($program === null, 404);

        return view('pages.program-keahlian.show', [
            'program' => $program,
        ]);
    }
}
