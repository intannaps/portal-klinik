@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="font-display text-2xl font-bold sm:text-3xl">Dashboard</h1>
    <p class="mt-2 text-on-surface-variant">Selamat datang, {{ auth()->user()->name }} ({{ auth()->user()->role }}).</p>

    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
        @foreach ($stats as $label => $value)
            <div class="rounded-md border border-outline-variant bg-surface-lowest p-6">
                <p class="font-display text-3xl font-bold tabular-nums">{{ $value }}</p>
                <p class="mt-1 text-sm text-on-surface-variant">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    @if ($isAdmin)
        <p class="mt-6 text-sm leading-6 text-on-surface-variant">Sebagai admin, Anda dapat mengelola seluruh konten dan pengguna melalui menu di samping.</p>
    @else
        <p class="mt-6 text-sm leading-6 text-on-surface-variant">Sebagai editor, Anda mengelola berita dan pengumuman.</p>
    @endif
@endsection
