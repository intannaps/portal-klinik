@extends('layouts.app')

@section('title', $post['title'].' — STIKes Harmoni Medika')
@section('meta_description', $post['excerpt'])

@section('content')
    <article class="mx-auto max-w-4xl px-6 pt-12 pb-16">
        <nav aria-label="Breadcrumb" class="text-sm text-on-surface-variant">
            <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
            <span aria-hidden="true"> / </span>
            <a href="{{ route('berita.index') }}" class="hover:text-primary">Berita & Pengumuman</a>
            <span aria-hidden="true"> / </span>
            <span aria-current="page" class="font-semibold text-on-surface">{{ $post['category'] }}</span>
        </nav>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <span class="rounded-full bg-secondary-container px-3 py-1 text-xs font-semibold text-on-secondary-container">{{ $post['category'] }}</span>
            <time class="font-mono text-xs text-on-surface-variant tabular-nums" datetime="{{ $post['date'] }}">{{ $post['date_label'] }}</time>
            <span class="text-xs text-on-surface-variant">Oleh {{ $post['author'] }}</span>
        </div>

        <h1 class="mt-4 font-display text-3xl leading-tight font-bold sm:text-4xl">{{ $post['title'] }}</h1>

        @if (! empty($post['image']))
            <img src="{{ $post['image'] }}" alt="" class="mt-8 aspect-[16/9] w-full rounded-lg object-cover">
        @endif

        <div class="mt-8 space-y-5 text-base leading-8 text-on-surface-variant sm:text-lg sm:leading-9">
            @foreach ($post['content'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        <div class="mt-10 flex flex-wrap gap-3 border-t border-outline-variant pt-6">
            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 rounded border border-outline-variant bg-surface-lowest px-5 py-2.5 text-sm font-semibold text-primary transition hover:bg-surface-low">
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                Kembali ke Daftar Berita
            </a>
            <a href="{{ route('lahan-praktik.index') }}" class="inline-flex items-center gap-2 rounded bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">
                Lihat Daftar Lahan Praktik Mitra
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </article>

    @if ($relatedPosts)
        <section class="mx-auto max-w-7xl px-6 pb-16 lg:px-8" aria-labelledby="terkait-heading">
            <x-section-heading eyebrow="Baca Juga" title="Berita Terkait" :href="route('berita.index')" link-text="Semua Berita" />
            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($relatedPosts as $related)
                    <x-news-card :post="$related" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
