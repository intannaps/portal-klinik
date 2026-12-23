<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PresentsPublicContent;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    use PresentsPublicContent;

    public function __invoke(): View
    {
        $sambutan = Page::active()->where('slug', 'sambutan-ketua')->first();

        return view('home', [
            'slides' => HeroSlide::active()->ordered()->get()->map(fn ($slide) => array_merge($slide->toArray(), [
                'image' => $this->publicImageUrl($slide->image),
            ]))->all(),
            'latestPosts' => Post::published()->with('author')->orderByDesc('published_at')->orderByDesc('created_at')->take(3)->get()
                ->map(fn (Post $post) => $this->presentedPost($post))->all(),
            'announcements' => Post::published()->ofType('pengumuman')->with('author')->orderByDesc('published_at')->orderByDesc('created_at')->take(3)->get()
                ->map(fn (Post $post) => $this->presentedPost($post))->all(),
            'practiceSites' => PracticeSite::active()->ordered()->with('studyPrograms')->get()
                ->map(fn (PracticeSite $site) => $this->presentedSite($site))->all(),
            'testimonials' => Testimonial::active()->ordered()->get(),
            'profile' => [
                'leader_name' => $sambutan->meta['leader_name'] ?? '',
                'leader_title' => $sambutan->meta['leader_title'] ?? '',
                'welcome' => $sambutan->content ?? '',
            ],
            'stats' => [
                ['icon' => 'school', 'value' => '4', 'label' => 'Program Studi Aktif'],
                ['icon' => 'domain_add', 'value' => '24', 'label' => 'Lahan Praktik Mitra'],
                ['icon' => 'groups', 'value' => '1.480', 'label' => 'Mahasiswa Terdaftar'],
                ['icon' => 'clinical_notes', 'value' => '96%', 'label' => 'Serapan Lulusan Klinik'],
            ],
        ]);
    }
}
