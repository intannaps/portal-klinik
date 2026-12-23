@extends('layouts.app')

@section('title', $site['name'].' — Lahan Praktik Klinik STIKes Harmoni Medika')
@section('meta_description', $site['description'])

@section('content')
    <article class="mx-auto max-w-5xl px-6 pt-12 pb-16">
        <nav aria-label="Breadcrumb" class="text-sm text-on-surface-variant">
            <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
            <span aria-hidden="true"> / </span>
            <a href="{{ route('lahan-praktik.index') }}" class="hover:text-primary">Lahan Praktik Klinik</a>
            <span aria-hidden="true"> / </span>
            <span aria-current="page" class="font-semibold text-on-surface">{{ $site['name'] }}</span>
        </nav>

        <div class="mt-6 flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-secondary-container px-3 py-1 text-xs font-semibold text-on-secondary-container">Aktif · Kuota {{ $site['quota'] }} Mhs</span>
            <span class="rounded-full bg-gold px-3 py-1 font-mono text-xs font-semibold text-on-gold tabular-nums">Kuota {{ $site['quota'] }} Mhs</span>
            <span class="font-mono text-xs font-semibold text-on-surface-variant">{{ $site['type'] }}</span>
        </div>

        <h1 class="mt-4 font-display text-3xl leading-tight font-bold sm:text-4xl">{{ $site['name'] }}</h1>
        <p class="mt-3 flex items-center gap-1.5 text-on-surface-variant">
            <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
            {{ $site['category'] }} · {{ $site['city'] }}
        </p>

        <dl class="mt-8 grid grid-cols-1 gap-px overflow-hidden rounded-md border border-outline-variant bg-outline-variant sm:grid-cols-3">
            <div class="bg-surface-lowest p-5">
                <dt class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-on-surface-variant uppercase">
                    <span class="material-symbols-outlined text-base text-primary" aria-hidden="true">groups</span> Kuota Mahasiswa
                </dt>
                <dd class="mt-2 font-display text-2xl font-bold tabular-nums">{{ $site['quota'] }} <span class="text-sm font-semibold text-on-surface-variant">Mhs / gelombang</span></dd>
            </div>
            <div class="bg-surface-lowest p-5">
                <dt class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-on-surface-variant uppercase">
                    <span class="material-symbols-outlined text-base text-primary" aria-hidden="true">handshake</span> Masa MoU
                </dt>
                <dd class="mt-2 font-display text-2xl font-bold">s.d. {{ $site['mou_label'] }}</dd>
            </div>
            <div class="bg-surface-lowest p-5">
                <dt class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-on-surface-variant uppercase">
                    <span class="material-symbols-outlined text-base text-primary" aria-hidden="true">verified</span> Status Kerja Sama
                </dt>
                <dd class="mt-2 font-display text-2xl font-bold">{{ $site['status'] }}</dd>
            </div>
        </dl>

        <div class="mt-10 space-y-8">
            <section aria-labelledby="tentang-heading">
                <h2 id="tentang-heading" class="font-display text-xl font-bold">Tentang Lahan Praktik</h2>
                <p class="mt-3 leading-8 text-on-surface-variant">{{ $site['description'] }}</p>
            </section>

            <section aria-labelledby="unit-heading">
                <h2 id="unit-heading" class="font-display text-xl font-bold">Unit Rotasi Utama</h2>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($site['units'] as $unit)
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant bg-surface-lowest px-3.5 py-1.5 text-sm font-semibold text-on-surface">
                            <span class="material-symbols-outlined text-base text-primary" aria-hidden="true">medical_services</span>
                            {{ $unit }}
                        </span>
                    @endforeach
                </div>
            </section>

            <section aria-labelledby="prodi-heading">
                <h2 id="prodi-heading" class="font-display text-xl font-bold">Program Studi Terkait</h2>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($site['program_details'] as $program)
                        <a href="{{ route('lahan-praktik.index', ['prodi' => $program['slug']]) }}"
                           class="inline-flex items-center gap-1.5 rounded-full bg-surface-low px-4 py-2 text-sm font-semibold text-secondary transition hover:text-primary">
                            <span class="material-symbols-outlined text-base" aria-hidden="true">{{ $program['icon'] }}</span>
                            {{ $program['name'] }}
                        </a>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="mt-10 border-t border-outline-variant pt-6">
            <a href="{{ route('lahan-praktik.index') }}" class="inline-flex items-center gap-2 rounded border border-outline-variant bg-surface-lowest px-5 py-2.5 text-sm font-semibold text-primary transition hover:bg-surface-low">
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                Kembali ke Daftar Lahan Praktik
            </a>
        </div>
    </article>

    @if ($relatedSites)
        <section class="mx-auto max-w-7xl px-6 pb-16 lg:px-8" aria-labelledby="lahan-terkait-heading">
            <x-section-heading eyebrow="Mitra Lain" title="Lahan Praktik Program Studi yang Sama" :href="route('lahan-praktik.index')" link-text="Semua Lahan Praktik" />
            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($relatedSites as $related)
                    <x-practice-site-card :site="$related" :programs="$related['program_details']" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
