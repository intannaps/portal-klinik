@props([])

@php
    $links = [
        ['label' => 'Beranda', 'route' => 'home', 'pattern' => 'home'],
        ['label' => 'Profil', 'route' => 'profil', 'pattern' => 'profil'],
        ['label' => 'Program Studi', 'route' => 'program-studi.index', 'pattern' => 'program-studi.*'],
        ['label' => 'Lahan Praktik', 'route' => 'lahan-praktik.index', 'pattern' => 'lahan-praktik.*'],
        ['label' => 'Fasilitas', 'route' => 'fasilitas.index', 'pattern' => 'fasilitas.*'],
        ['label' => 'Berita & Pengumuman', 'route' => 'berita.index', 'pattern' => 'berita.*'],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-outline-variant bg-surface-lowest/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-primary text-on-primary">
                <span class="material-symbols-outlined" aria-hidden="true">local_hospital</span>
            </span>
            <span class="min-w-0">
                <span class="block truncate font-display text-base font-bold text-primary sm:text-lg">STIKes Harmoni Medika</span>
                <span class="block text-[11px] font-semibold tracking-widest text-on-surface-variant uppercase">Portal Institusi Resmi</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   @class([
                       'rounded px-3 py-2 text-sm font-semibold transition hover:text-primary',
                       'text-primary' => request()->routeIs($link['pattern']),
                       'text-on-surface-variant' => ! request()->routeIs($link['pattern']),
                   ])
                   @if (request()->routeIs($link['pattern'])) aria-current="page" @endif>
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="ml-2 inline-flex items-center gap-1.5 rounded bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">
                <span class="material-symbols-outlined text-base" aria-hidden="true">lock</span>
                Portal Admin
            </a>
        </nav>

        <div class="lg:hidden" x-data="{ open: false }">
            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Buka menu navigasi"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-outline-variant bg-surface-lowest text-on-surface">
                <span class="material-symbols-outlined" aria-hidden="true" x-show="!open">menu</span>
                <span class="material-symbols-outlined" aria-hidden="true" x-show="open" x-cloak>close</span>
            </button>

            <nav x-show="open" x-cloak @click.away="open = false"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="absolute inset-x-4 top-20 rounded-lg border border-outline-variant bg-surface-lowest p-3 shadow-sm" aria-label="Navigasi mobile">
                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}"
                       @class([
                           'flex items-center justify-between rounded px-3 py-2.5 text-sm font-semibold',
                           'bg-surface-low text-primary' => request()->routeIs($link['pattern']),
                           'text-on-surface' => ! request()->routeIs($link['pattern']),
                       ])
                       @if (request()->routeIs($link['pattern'])) aria-current="page" @endif>
                        {{ $link['label'] }}
                        @if (request()->routeIs($link['pattern']))
                            <span class="material-symbols-outlined text-base" aria-hidden="true">check</span>
                        @endif
                    </a>
                @endforeach
                <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="mt-2 flex items-center justify-center gap-1.5 rounded bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">lock</span>
                    Portal Admin
                </a>
            </nav>
        </div>
    </div>
</header>
