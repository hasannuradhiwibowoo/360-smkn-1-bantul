<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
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
        $program = StudyProgram::query()
            ->where('slug', $studyProgram)
            ->first();

        if ($program !== null) {
            return view('pages.program-keahlian.show', [
                'program' => $program,
            ]);
        }

        // Fallback ke data config kalau jurusan belum ada di database
        // (misalnya sebelum seeder dijalankan) supaya tautan tetap hidup.
        $fallback = SchoolContent::program($studyProgram);

        abort_if($fallback === null, 404);

        return view('pages.program-keahlian.show-classic', [
            'program' => $fallback,
        ]);
    }
}
