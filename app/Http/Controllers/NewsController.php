<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PresentsPublicContent;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    use PresentsPublicContent;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));
        $category = (string) $request->query('kategori', 'semua');

        $categoryMap = [
            'berita' => 'Berita Kampus',
            'pengumuman' => 'Pengumuman Resmi',
            'praktik-klinik' => 'Praktik Klinik',
        ];

        $posts = Post::published()->with('author')
            ->when($category === 'pengumuman', fn ($q) => $q->ofType('pengumuman'))
            ->when(isset($categoryMap[$category]) && $category !== 'pengumuman', fn ($q) => $q->where('category', $categoryMap[$category]))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->whereLike('title', "%{$search}%")->orWhereLike('excerpt', "%{$search}%")))
            ->orderByRaw('COALESCE(published_at, created_at) DESC')->orderByDesc('created_at')->orderByDesc('id')
            ->get()
            ->map(fn (Post $post) => $this->presentedPost($post))
            ->all();

        return view('berita.index', [
            'posts' => $posts,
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
        $post = Post::published()->with('author')->where('slug', $slug)->first();
        abort_if($post === null, 404);

        $relatedPosts = Post::published()->with('author')
            ->where('slug', '!=', $slug)
            ->where('category', $post->category)
            ->orderByRaw('COALESCE(published_at, created_at) DESC')->orderByDesc('created_at')->orderByDesc('id')
            ->take(3)->get()
            ->map(fn (Post $item) => $this->presentedPost($item))
            ->all();

        if (count($relatedPosts) < 3) {
            $relatedPosts = Post::published()->with('author')
                ->where('slug', '!=', $slug)
                ->when($relatedPosts, fn ($q) => $q->whereNotIn('slug', array_column($relatedPosts, 'slug')))
                ->orderByRaw('COALESCE(published_at, created_at) DESC')->orderByDesc('created_at')->orderByDesc('id')
                ->take(3 - count($relatedPosts))->get()
                ->map(fn (Post $item) => $this->presentedPost($item))
                ->all() + $relatedPosts;
            $relatedPosts = array_values($relatedPosts);
        }

        return view('berita.show', [
            'post' => $this->presentedPost($post),
            'relatedPosts' => $relatedPosts,
        ]);
    }
}
