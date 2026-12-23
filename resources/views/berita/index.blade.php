@extends('layouts.app')

@section('title', 'Berita & Pengumuman — STIKes Harmoni Medika')

@section('content')
    <section class="mx-auto max-w-7xl px-6 pt-12 pb-16 lg:px-8">
        <p class="text-xs font-bold tracking-widest text-secondary uppercase">Arsip Publik · Berita & Pengumuman</p>
        <h1 class="mt-2 font-display text-3xl font-bold sm:text-4xl">Berita Kampus & Pengumuman Resmi</h1>

        <div class="mt-8 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <form method="GET" action="{{ route('berita.index') }}" class="w-full max-w-xl" role="search">
                @if ($category !== 'semua')
                    <input type="hidden" name="kategori" value="{{ $category }}">
                @endif
                <label for="cari-berita" class="sr-only">Cari berita atau pengumuman</label>
                <div class="relative">
                    <span class="material-symbols-outlined pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-on-surface-variant" aria-hidden="true">search</span>
                    <input id="cari-berita" type="search" name="cari" value="{{ $search }}" placeholder="Cari berita atau pengumuman"
                           class="w-full rounded border border-outline-variant bg-surface-lowest py-2.5 pr-24 pl-10 text-base placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    <button type="submit" class="absolute top-1/2 right-1.5 -translate-y-1/2 rounded bg-primary px-4 py-1.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">Cari</button>
                </div>
            </form>

            <nav class="flex flex-wrap gap-2" aria-label="Filter kategori berita">
                @foreach ($categories as $slug => $label)
                    <a href="{{ route('berita.index', array_filter(['kategori' => $slug !== 'semua' ? $slug : null, 'cari' => $search !== '' ? $search : null])) }}"
                       @class([
                           'rounded-full px-4 py-2 text-sm font-semibold transition',
                           'bg-primary text-on-primary' => $category === $slug,
                           'border border-outline-variant bg-surface-lowest text-on-surface-variant hover:border-primary hover:text-primary' => $category !== $slug,
                       ])
                       @if ($category === $slug) aria-current="true" @endif>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>

        <p class="mt-8 text-sm text-on-surface-variant">
            Menampilkan <strong class="font-mono text-on-surface tabular-nums">{{ count($posts) }}</strong> artikel
            @if ($search !== '')
                untuk pencarian “<strong class="text-on-surface">{{ $search }}</strong>”
                <a href="{{ route('berita.index', ['kategori' => $category !== 'semua' ? $category : null]) }}" class="ml-1 font-semibold text-secondary hover:text-primary">Bersihkan</a>
            @endif
        </p>

        @if ($posts)
            <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($posts as $post)
                    <x-news-card :post="$post" />
                @endforeach
            </div>
        @else
            <div class="mt-6 rounded-md border border-outline-variant bg-surface-low p-10 text-center">
                <span class="material-symbols-outlined text-4xl text-on-surface-variant" aria-hidden="true">search_off</span>
                <h2 class="mt-3 font-display text-lg font-bold">Artikel tidak ditemukan</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-on-surface-variant">Ubah kata kunci pencarian atau pilih kategori “Semua” untuk melihat seluruh berita dan pengumuman.</p>
                <a href="{{ route('berita.index') }}" class="mt-5 inline-flex rounded bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary-container">Lihat Semua Artikel</a>
            </div>
        @endif
    </section>
@endsection
