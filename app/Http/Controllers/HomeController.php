<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ProvidesPublicData;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    use ProvidesPublicData;

    public function __invoke(): View
    {
        $posts = $this->posts();
        $programs = $this->studyPrograms();

        return view('home', [
            'slides' => $this->heroSlides(),
            'latestPosts' => array_slice($posts, 0, 3),
            'announcements' => array_values(array_filter($posts, fn ($post) => $post['type'] === 'pengumuman')),
            'practiceSites' => $this->sitesWithPrograms($this->practiceSites(), $programs),
            'programs' => $programs,
            'testimonials' => $this->testimonials(),
            'profile' => $this->profile(),
            'stats' => [
                ['icon' => 'school', 'value' => '4', 'label' => 'Program Studi Aktif'],
                ['icon' => 'domain_add', 'value' => '24', 'label' => 'Lahan Praktik Mitra'],
                ['icon' => 'groups', 'value' => '1.480', 'label' => 'Mahasiswa Terdaftar'],
                ['icon' => 'clinical_notes', 'value' => '96%', 'label' => 'Serapan Lulusan Klinik'],
            ],
        ]);
    }
}
