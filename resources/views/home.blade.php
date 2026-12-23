@extends('layouts.app')

@section('title', 'Beranda — Portal Institusi STIKes Harmoni Medika')

@section('content')
    {{-- Hero slider --}}
    <section class="mx-auto max-w-7xl px-6 pt-6 lg:px-8" aria-label="Sorotan kampus">
        <div class="relative overflow-hidden rounded-xl bg-primary text-on-primary"
             x-data="{
                 active: 0,
                 total: {{ count($slides) }},
                 timer: null,
                 next() { this.active = (this.active + 1) % this.total; },
                 prev() { this.active = (this.active - 1 + this.total) % this.total; },
                 start() { this.stop(); this.timer = setInterval(() => this.next(), 6000); },
                 stop() { if (this.timer) clearInterval(this.timer); }
             }"
             x-init="start()"
             @mouseenter="stop()" @mouseleave="start()">
            <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary-container to-secondary" aria-hidden="true"></div>

            @foreach ($slides as $i => $slide)
                <div x-show="active === {{ $i }}" x-cloak
                     x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="relative px-6 py-14 sm:px-10 lg:px-14 lg:py-20">
                    <p class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">verified</span>
                        Portal Institusi Resmi · Tahun Akademik 2026/2027
                    </p>
                    <h1 class="mt-5 max-w-3xl font-display text-3xl leading-tight font-bold sm:text-4xl lg:text-[44px] lg:leading-[52px]">{{ $slide['title'] }}</h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-on-primary-container sm:text-lg sm:leading-8">{{ $slide['description'] }}</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ $slide['primary_url'] }}" class="inline-flex items-center gap-2 rounded bg-surface-lowest px-5 py-2.5 text-sm font-semibold text-primary transition hover:bg-surface-low">
                            {{ $slide['primary_text'] }}
                            <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a href="{{ $slide['secondary_url'] }}" class="inline-flex items-center gap-2 rounded border border-white/50 px-5 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-white/10">
                            {{ $slide['secondary_text'] }}
                        </a>
                    </div>
                </div>
            @endforeach

            <div class="relative flex items-center justify-between px-6 pb-6 sm:px-10 lg:px-14">
                <div class="flex gap-2">
                    @foreach ($slides as $i => $slide)
                        <button type="button" @click="active = {{ $i }}; start()" aria-label="Slide {{ $i + 1 }}"
                                class="h-2 rounded-full transition-all" :class="active === {{ $i }} ? 'w-8 bg-gold' : 'w-2 bg-white/50 hover:bg-white/80'"></button>
                    @endforeach
                </div>
                <div class="flex gap-2">
                    <button type="button" @click="prev(); start()" aria-label="Slide sebelumnya"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-white/40 text-on-primary transition hover:bg-white/15">
                        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
                    </button>
                    <button type="button" @click="next(); start()" aria-label="Slide berikutnya"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-white/40 text-on-primary transition hover:bg-white/15">
                        <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Statistik cepat --}}
        <dl class="relative z-10 mx-auto -mt-2 grid max-w-5xl grid-cols-2 gap-px overflow-hidden rounded-md border border-outline-variant bg-outline-variant shadow-sm lg:grid-cols-4">
            @foreach ($stats as $stat)
                <div class="flex min-w-0 items-center gap-3 bg-surface-lowest px-4 py-4 sm:px-5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-surface-low text-primary">
                        <span class="material-symbols-outlined" aria-hidden="true">{{ $stat['icon'] }}</span>
                    </span>
                    <span class="min-w-0">
                        <dd class="font-display text-lg leading-6 font-bold tabular-nums">{{ $stat['value'] }}</dd>
                        <dt class="text-xs text-on-surface-variant">{{ $stat['label'] }}</dt>
                    </span>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- Lahan praktik --}}
    <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8" aria-labelledby="lahan-heading">
        <x-section-heading eyebrow="Fitur Khas · Kemitraan Klinik" title="Informasi Lahan Praktik Klinik per Program Studi"
            description="Saring rumah sakit, puskesmas, dan klinik mitra resmi berdasarkan program studi untuk melihat unit rotasi dan kuota mahasiswa per gelombang."
            :href="route('lahan-praktik.index')" link-text="Semua Lahan Praktik" />

        <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($practiceSites as $site)
                <x-practice-site-card :site="$site" :programs="$site['program_details']" />
            @endforeach
        </div>
    </section>

    {{-- Sambutan pimpinan --}}
    <section class="bg-surface-low" aria-labelledby="sambutan-heading">
        <div class="mx-auto grid grid-cols-1 max-w-7xl items-center gap-8 px-6 py-16 lg:grid-cols-[1fr_320px] lg:px-8">
            <div>
                <p class="text-xs font-bold tracking-widest text-secondary uppercase">Sambutan Pimpinan</p>
                <h2 id="sambutan-heading" class="mt-2 font-display text-2xl font-bold sm:text-3xl">Sambutan {{ $profile['leader_title'] }}</h2>
                <blockquote class="mt-4 max-w-3xl text-base leading-8 text-on-surface-variant sm:text-lg">
                    “{{ $profile['welcome'] }}”
                </blockquote>
                <p class="mt-5 font-display font-bold text-on-surface">{{ $profile['leader_name'] }}</p>
                <a href="{{ route('profil') }}" class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-secondary hover:text-primary">
                    Visi, Misi & Profil Kampus
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="flex h-48 items-center justify-center rounded-xl bg-gradient-to-br from-primary to-secondary text-on-primary lg:h-72" aria-hidden="true">
                <span class="material-symbols-outlined text-7xl">account_circle</span>
            </div>
        </div>
    </section>

    {{-- Berita terbaru --}}
    <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8" aria-labelledby="berita-heading">
        <x-section-heading eyebrow="Kabar Kampus" title="Berita Terbaru"
            description="Berita, pengumuman resmi, dan informasi praktik klinik terbaru dari STIKes Harmoni Medika."
            :href="route('berita.index')" link-text="Semua Berita" />

        <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($latestPosts as $post)
                <x-news-card :post="$post" />
            @endforeach
        </div>
    </section>

    {{-- Pengumuman + testimoni --}}
    <section class="mx-auto grid grid-cols-1 max-w-7xl gap-12 px-6 pb-16 lg:grid-cols-2 lg:px-8">
        <div class="min-w-0" aria-labelledby="pengumuman-heading">
            <x-section-heading eyebrow="Pengumuman Akademik" title="Pengumuman Resmi" :href="route('berita.index', ['kategori' => 'pengumuman'])" link-text="Arsip Pengumuman" />
            <ul class="mt-6 divide-y divide-outline-variant rounded-md border border-outline-variant bg-surface-lowest">
                @forelse ($announcements as $post)
                    <li>
                        <a href="{{ route('berita.show', $post['slug']) }}" class="group flex items-center gap-4 px-5 py-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-surface-low text-primary">
                                <span class="material-symbols-outlined" aria-hidden="true">campaign</span>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-semibold group-hover:text-primary">{{ $post['title'] }}</span>
                                <span class="mt-0.5 block font-mono text-xs text-on-surface-variant tabular-nums">{{ $post['date_label'] }}</span>
                            </span>
                            <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary" aria-hidden="true">chevron_right</span>
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-6 text-sm text-on-surface-variant">Belum ada pengumuman resmi.</li>
                @endforelse
            </ul>
        </div>

        <div class="min-w-0" aria-labelledby="testimoni-heading">
            <x-section-heading eyebrow="Testimoni" title="Kata Mereka" />
            <div class="mt-6 space-y-4">
                @foreach ($testimonials as $testimonial)
                    <figure class="rounded-md border border-outline-variant bg-surface-lowest p-6">
                        <span class="material-symbols-outlined text-primary" aria-hidden="true">format_quote</span>
                        <blockquote class="mt-2 text-sm leading-6 text-on-surface-variant">“{{ $testimonial['quote'] }}”</blockquote>
                        <figcaption class="mt-3">
                            <span class="block text-sm font-bold">{{ $testimonial['name'] }}</span>
                            <span class="block text-xs text-on-surface-variant">{{ $testimonial['role'] }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endsection
