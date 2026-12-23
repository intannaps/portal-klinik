<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ProvidesPublicData;
use Illuminate\Contracts\View\View;

class StudyProgramController extends Controller
{
    use ProvidesPublicData;

    public function __invoke(): View
    {
        return view('program-studi.index', [
            'programs' => $this->studyPrograms(),
        ]);
    }
}
