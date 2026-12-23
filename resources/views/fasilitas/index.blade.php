@extends('layouts.app')

@section('title', 'Fasilitas Kampus — STIKes Harmoni Medika')

@section('content')
    <section class="mx-auto max-w-7xl px-6 pt-12 pb-16 lg:px-8">
        <p class="text-xs font-bold tracking-widest text-secondary uppercase">Fasilitas Pendukung</p>
        <h1 class="mt-2 font-display text-3xl font-bold sm:text-4xl">Laboratorium & Sarana Pembelajaran</h1>
        <p class="mt-4 max-w-3xl text-base leading-8 text-on-surface-variant">
            Sarana pembelajaran yang menyerupai kondisi nyata rumah sakit pendidikan untuk mendukung keterampilan klinik mahasiswa sebelum rotasi di lahan praktik.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($facilities as $facility)
                <article class="rounded-md border border-outline-variant bg-surface-lowest p-6 transition hover:border-primary">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-surface-low text-primary">
                        <span class="material-symbols-outlined" aria-hidden="true">{{ $facility['icon'] }}</span>
                    </span>
                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <h2 class="font-display text-lg font-bold">{{ $facility['name'] }}</h2>
                    </div>
                    <p class="mt-1 font-mono text-xs font-semibold text-secondary">{{ $facility['meta'] }}</p>
                    <p class="mt-3 text-sm leading-6 text-on-surface-variant">{{ $facility['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
