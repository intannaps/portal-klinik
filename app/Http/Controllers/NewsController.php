<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ProvidesPublicData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    use ProvidesPublicData;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));
        $category = (string) $request->query('kategori', 'semua');

        $posts = collect($this->posts())
            ->filter(fn ($post) => $category === 'semua' || $post['category_slug'] === $category)
            ->filter(fn ($post) => $search === '' || stripos($post['title'].' '.$post['excerpt'], $search) !== false)
            ->values();

        return view('berita.index', [
            'posts' => $posts->all(),
            'search' => $search,
            'category' => $category,
            'categories' => [
                'semua' => 'Semua',
                'berita' => 'Berita Kampus',
                'pengumuman' => 'Pengumuman Resmi',
                'praktik-klinik' => 'Praktik Klinik',
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $post = collect($this->posts())->firstWhere('slug', $slug);
        abort_if($post === null, 404);

        $related = collect($this->posts())
            ->where('slug', '!=', $slug)
            ->sortByDesc(fn ($item) => $item['category_slug'] === $post['category_slug'] ? 1 : 0)
            ->take(3)
            ->values()
            ->all();

        return view('berita.show', [
            'post' => $post,
            'relatedPosts' => $related,
        ]);
    }
}
