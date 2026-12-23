<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Admin') — STIKes Harmoni Medika</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fragment+Mono&family=Instrument+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface font-sans text-on-surface">
    <header class="sticky top-0 z-40 border-b border-outline-variant bg-surface-lowest">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-6 lg:px-8">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-md bg-primary text-on-primary">
                    <span class="material-symbols-outlined" aria-hidden="true">admin_panel_settings</span>
                </span>
                <span>
                    <span class="block font-display font-bold text-primary">Portal Admin</span>
                    <span class="block text-xs text-on-surface-variant">STIKes Harmoni Medika</span>
                </span>
            </a>
            <div class="flex items-center gap-3">
                <span class="hidden text-right sm:block">
                    <span class="block text-sm font-semibold">{{ auth()->user()?->name }}</span>
                    <span class="block text-xs text-on-surface-variant capitalize">{{ auth()->user()?->role }}</span>
                </span>
                <a href="{{ route('home') }}" class="rounded border border-outline-variant px-3 py-2 text-sm font-semibold text-secondary hover:border-primary hover:text-primary">Lihat Situs</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded bg-primary px-3 py-2 text-sm font-semibold text-on-primary hover:bg-primary-container">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">logout</span>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6 px-6 py-8 lg:flex-row lg:px-8">
        <aside class="shrink-0 lg:w-56">
            <nav class="flex gap-2 overflow-x-auto lg:flex-col" aria-label="Menu admin">
                <a href="{{ route('admin.dashboard') }}" @class(['flex items-center gap-2 rounded px-3 py-2.5 text-sm font-semibold whitespace-nowrap', 'bg-primary text-on-primary' => request()->routeIs('admin.dashboard'), 'bg-surface-lowest border border-outline-variant text-on-surface-variant hover:text-primary' => ! request()->routeIs('admin.dashboard')])>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">dashboard</span> Dashboard
                </a>
                <a href="{{ route('admin.berita.index') }}" @class(['flex items-center gap-2 rounded px-3 py-2.5 text-sm font-semibold whitespace-nowrap', 'bg-primary text-on-primary' => request()->routeIs('admin.berita.*'), 'bg-surface-lowest border border-outline-variant text-on-surface-variant hover:text-primary' => ! request()->routeIs('admin.berita.*')])>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">newspaper</span> Berita & Pengumuman
                </a>
                @if (auth()->user()?->isAdmin())
                    @foreach ([
                        ['admin.slide-hero.index', 'slideshow', 'Hero Slider', 'admin.slide-hero.*'],
                        ['admin.halaman.index', 'description', 'Sambutan & Visi Misi', 'admin.halaman.*'],
                        ['admin.program-studi.index', 'school', 'Program Studi', 'admin.program-studi.*'],
                        ['admin.lahan-praktik.index', 'local_hospital', 'Lahan Praktik', 'admin.lahan-praktik.*'],
                        ['admin.fasilitas.index', 'apartment', 'Fasilitas', 'admin.fasilitas.*'],
                        ['admin.testimoni.index', 'format_quote', 'Testimoni', 'admin.testimoni.*'],
                        ['admin.tautan.index', 'link', 'Tautan', 'admin.tautan.*'],
                        ['admin.pengguna.index', 'group', 'Pengguna', 'admin.pengguna.*'],
                    ] as [$route, $icon, $label, $pattern])
                        <a href="{{ route($route) }}" @class(['flex items-center gap-2 rounded px-3 py-2.5 text-sm font-semibold whitespace-nowrap', 'bg-primary text-on-primary' => request()->routeIs($pattern), 'bg-surface-lowest border border-outline-variant text-on-surface-variant hover:text-primary' => ! request()->routeIs($pattern)])>
                            <span class="material-symbols-outlined text-base" aria-hidden="true">{{ $icon }}</span> {{ $label }}
                        </a>
                    @endforeach
                @endif
            </nav>
        </aside>

        <main class="min-w-0 flex-1">
            @if (session('success'))
                <p class="mb-6 rounded-md border border-outline-variant bg-surface-low px-4 py-3 text-sm font-semibold text-tertiary">{{ session('success') }}</p>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
