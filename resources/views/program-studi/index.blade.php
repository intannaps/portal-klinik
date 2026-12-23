@extends('layouts.app')

@section('title', 'Program Studi — STIKes Harmoni Medika')

@section('content')
    <section class="mx-auto max-w-7xl px-6 pt-12 pb-16 lg:px-8">
        <p class="text-xs font-bold tracking-widest text-secondary uppercase">Akademik</p>
        <h1 class="mt-2 font-display text-3xl font-bold sm:text-4xl">Program Studi</h1>
        <p class="mt-4 max-w-3xl text-base leading-8 text-on-surface-variant">
            Empat program studi dengan pembelajaran berbasis praktik klinik terpadu di jejaring rumah sakit dan fasilitas kesehatan mitra.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach ($programs as $program)
                <article class="flex flex-col rounded-md border border-outline-variant bg-surface-lowest p-6 sm:p-8">
                    <div class="flex items-start justify-between gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-md bg-primary text-on-primary">
                            <span class="material-symbols-outlined" aria-hidden="true">{{ $program['icon'] }}</span>
                        </span>
                        <span class="rounded-full bg-surface-low px-3 py-1 font-mono text-xs font-semibold text-secondary tabular-nums">{{ $program['code'] }}</span>
                    </div>

                    <h2 class="mt-5 font-display text-xl font-bold">{{ $program['name'] }}</h2>
                    <p class="mt-3 text-sm leading-6 text-on-surface-variant">{{ $program['description'] }}</p>

                    <div class="mt-5">
                        <h3 class="text-xs font-bold tracking-wide text-on-surface uppercase">Kompetensi Utama</h3>
                        <div class="mt-2.5 flex flex-wrap gap-1.5">
                            @foreach ($program['competencies'] as $competency)
                                <span class="rounded-full border border-outline-variant bg-surface-low px-2.5 py-1 text-xs font-semibold text-on-surface-variant">{{ $competency }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5 border-t border-outline-variant pt-4">
                        <h3 class="text-xs font-bold tracking-wide text-on-surface uppercase">Prospek Karier</h3>
                        <p class="mt-1.5 text-sm text-on-surface-variant">{{ implode(' · ', $program['careers']) }}</p>
                    </div>

                    <a href="{{ route('lahan-praktik.index', ['prodi' => $program['slug']]) }}"
                       class="mt-auto inline-flex items-center gap-1 pt-6 text-sm font-semibold text-secondary hover:text-primary">
                        Lihat Detail Prodi & Lahan Praktik
                        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                    </a>
                </article>
            @endforeach
        </div>
    </section>
@endsection
