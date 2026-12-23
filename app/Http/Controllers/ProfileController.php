<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ProvidesPublicData;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    use ProvidesPublicData;

    public function __invoke(): View
    {
        return view('profil', [
            'profile' => $this->profile(),
            'programs' => $this->studyPrograms(),
        ]);
    }
}
