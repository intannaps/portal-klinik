<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $isAdmin = auth()->user()->isAdmin();

        return view('admin.dashboard', [
            'isAdmin' => $isAdmin,
            'stats' => [
                'Berita & Pengumuman' => Post::count(),
                'Terbit' => Post::published()->count(),
                'Draf' => Post::where('status', 'draft')->count(),
            ],
        ]);
    }
}
