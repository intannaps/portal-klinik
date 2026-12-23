<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        $sambutan = Page::active()->where('slug', 'sambutan-ketua')->first();
        $visiMisi = Page::active()->where('slug', 'visi-misi')->first();

        return view('profil', [
            'profile' => [
                'leader_name' => $sambutan->meta['leader_name'] ?? '',
                'leader_title' => $sambutan->meta['leader_title'] ?? '',
                'welcome' => $sambutan->content ?? '',
                'vision_title' => $visiMisi->meta['vision_title'] ?? '',
                'vision' => $visiMisi->meta['vision'] ?? ($visiMisi->content ?? ''),
                'missions' => $visiMisi->meta['missions'] ?? [],
                'values' => $visiMisi->meta['values'] ?? [],
            ],
            'programs' => StudyProgram::active()->ordered()->get(),
        ]);
    }
}
