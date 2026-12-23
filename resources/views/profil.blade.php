@extends('layouts.app')

@section('title', 'Profil & Visi Misi — STIKes Harmoni Medika')

@section('content')
    <section class="mx-auto max-w-7xl px-6 pt-12 pb-16 lg:px-8">
        <p class="text-xs font-bold tracking-widest text-secondary uppercase">Profil Institusi</p>
        <h1 class="mt-2 font-display text-3xl font-bold sm:text-4xl">Visi, Misi & Sambutan Pimpinan</h1>
        <p class="mt-4 max-w-3xl text-base leading-8 text-on-surface-variant">
            STIKes Harmoni Medika menyelenggarakan pendidikan tinggi kesehatan yang unggul, humanis, dan terintegrasi langsung dengan jejaring rumah sakit serta fasilitas layanan kesehatan primer.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-6 rounded-xl border border-outline-variant bg-surface-lowest p-6 sm:p-8 lg:grid-cols-[1fr_280px]">
            <div>
                <p class="text-xs font-bold tracking-widest text-secondary uppercase">Sambutan {{ $profile['leader_title'] }}</p>
                <blockquote class="mt-3 text-base leading-8 text-on-surface-variant sm:text-lg">
                    “{{ $profile['welcome'] }}”
                </blockquote>
                <p class="mt-6 font-display text-lg font-bold">{{ $profile['leader_name'] }}</p>
                <p class="text-sm text-on-surface-variant">{{ $profile['leader_title'] }}</p>
            </div>
            <div class="flex h-44 items-center justify-center rounded-lg bg-gradient-to-br from-primary to-secondary text-on-primary lg:h-auto" aria-hidden="true">
                <span class="material-symbols-outlined text-7xl">account_circle</span>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
            <article class="rounded-md border border-outline-variant bg-surface-lowest p-6 sm:p-8">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-surface-low text-primary">
                    <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                </span>
                <p class="mt-4 text-xs font-bold tracking-widest text-secondary uppercase">Visi 2030</p>
                <h2 class="mt-1 font-display text-xl font-bold">{{ $profile['vision_title'] }}</h2>
                <p class="mt-3 leading-7 text-on-surface-variant">{{ $profile['vision'] }}</p>
            </article>

            <article class="rounded-md border border-outline-variant bg-surface-lowest p-6 sm:p-8">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-surface-low text-primary">
                    <span class="material-symbols-outlined" aria-hidden="true">public</span>
                </span>
                <p class="mt-4 text-xs font-bold tracking-widest text-secondary uppercase">Misi Utama</p>
                <h2 class="mt-1 font-display text-xl font-bold">Sinergi Kampus & Rumah Sakit</h2>
                <ul class="mt-3 space-y-2.5 leading-7 text-on-surface-variant">
                    @foreach ($profile['missions'] as $mission)
                        <li class="flex gap-2">
                            <span class="material-symbols-outlined mt-1 text-base text-primary" aria-hidden="true">check_circle</span>
                            <span>{{ $mission }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>
        </div>

        <div class="mt-6 rounded-md border border-outline-variant bg-surface-low p-6 sm:p-8">
            <h2 class="font-display text-lg font-bold">Nilai Institusi</h2>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($profile['values'] as $value)
                    <span class="rounded-full bg-surface-lowest px-4 py-2 text-sm font-semibold text-secondary">{{ $value }}</span>
                @endforeach
            </div>
        </div>
    </section>
@endsection
