@extends('layouts.app')

@section('title', 'Lahan Praktik Klinik — STIKes Harmoni Medika')

@section('content')
    <section class="mx-auto max-w-7xl px-6 pt-12 pb-16 lg:px-8">
        <p class="text-xs font-bold tracking-widest text-secondary uppercase">Direktori Resmi</p>
        <h1 class="mt-2 font-display text-3xl font-bold sm:text-4xl">Sebaran Lahan Praktik Klinik per Program Studi</h1>
        <p class="mt-4 max-w-3xl text-base leading-8 text-on-surface-variant">
            Rumah sakit, puskesmas, dan klinik mitra resmi beserta unit rotasi, kuota mahasiswa, dan masa berlaku MoU untuk setiap program studi.
        </p>

        <div class="mt-8 rounded-md border border-outline-variant bg-surface-low p-4 sm:p-5">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <nav class="flex flex-wrap gap-2" aria-label="Filter program studi">
                    <a href="{{ route('lahan-praktik.index', array_filter(['cari' => $search !== '' ? $search : null])) }}"
                       @class([
                           'rounded-full px-4 py-2 text-sm font-semibold transition',
                           'bg-primary text-on-primary' => $selectedProgram === 'semua',
                           'border border-outline-variant bg-surface-lowest text-on-surface-variant hover:border-primary hover:text-primary' => $selectedProgram !== 'semua',
                       ])
                       @if ($selectedProgram === 'semua') aria-current="true" @endif>
                        Semua Prodi
                    </a>
                    @foreach ($programs as $program)
                        <a href="{{ route('lahan-praktik.index', array_filter(['prodi' => $program['slug'], 'cari' => $search !== '' ? $search : null])) }}"
                           @class([
                               'rounded-full px-4 py-2 text-sm font-semibold transition',
                               'bg-primary text-on-primary' => $selectedProgram === $program['slug'],
                               'border border-outline-variant bg-surface-lowest text-on-surface-variant hover:border-primary hover:text-primary' => $selectedProgram !== $program['slug'],
                           ])
                           @if ($selectedProgram === $program['slug']) aria-current="true" @endif>
                            {{ $program['short_name'] }}
                        </a>
                    @endforeach
                </nav>

                <form method="GET" action="{{ route('lahan-praktik.index') }}" class="w-full max-w-sm shrink-0" role="search">
                    @if ($selectedProgram !== 'semua')
                        <input type="hidden" name="prodi" value="{{ $selectedProgram }}">
                    @endif
                    <label for="cari-lahan" class="sr-only">Cari nama lahan praktik</label>
                    <div class="relative">
                        <span class="material-symbols-outlined pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-on-surface-variant" aria-hidden="true">search</span>
                        <input id="cari-lahan" type="search" name="cari" value="{{ $search }}" placeholder="Nama Lahan Praktik"
                               class="w-full rounded border border-outline-variant bg-surface-lowest py-2.5 pr-20 pl-10 text-base placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        <button type="submit" class="absolute top-1/2 right-1.5 -translate-y-1/2 rounded bg-primary px-3.5 py-1.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <p class="mt-6 text-sm text-on-surface-variant">
            Menampilkan <strong class="font-mono text-on-surface tabular-nums">{{ count($sites) }}</strong> dari
            <strong class="font-mono text-on-surface tabular-nums">{{ $totalSites }}</strong> lahan praktik
            @if ($selectedProgram !== 'semua')
                untuk program studi terpilih
            @endif
        </p>

        @if ($sites)
            <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($sites as $site)
                    <x-practice-site-card :site="$site" :programs="$site['program_details']" />
                @endforeach
            </div>
        @else
            <div class="mt-6 rounded-md border border-outline-variant bg-surface-low p-10 text-center">
                <span class="material-symbols-outlined text-4xl text-on-surface-variant" aria-hidden="true">search_off</span>
                <h2 class="mt-3 font-display text-lg font-bold">Lahan praktik tidak ditemukan</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-on-surface-variant">Ubah kata kunci pencarian atau pilih tab “Semua Prodi” untuk melihat seluruh mitra.</p>
                <a href="{{ route('lahan-praktik.index') }}" class="mt-5 inline-flex rounded bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary-container">Lihat Semua Lahan Praktik</a>
            </div>
        @endif
    </section>
@endsection
