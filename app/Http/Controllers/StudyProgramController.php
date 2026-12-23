<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class StudyProgramController extends Controller
{
    public function __invoke(): View
    {
        return view('program-studi.index', [
            'programs' => StudyProgram::active()->ordered()->get(),
        ]);
    }
}
