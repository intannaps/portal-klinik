@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold sm:text-3xl">{{ $title }}</h1>
            <p class="mt-1 text-sm text-on-surface-variant">Kelola data {{ $title }}.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route($routeName.'.index') }}" class="w-full max-w-xs" role="search">
                <label for="cari-data" class="sr-only">Cari {{ $title }}</label>
                <div class="relative">
                    <span class="material-symbols-outlined pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-on-surface-variant" aria-hidden="true">search</span>
                    <input id="cari-data" type="search" name="cari" value="{{ $search }}" placeholder="Cari..."
                           class="w-full rounded border border-outline-variant bg-surface-lowest py-2.5 pr-20 pl-10 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    <button type="submit" class="absolute top-1/2 right-1.5 -translate-y-1/2 rounded bg-primary px-3.5 py-1.5 text-sm font-semibold text-on-primary hover:bg-primary-container">Cari</button>
                </div>
            </form>
            <a href="{{ route($routeName.'.create') }}" class="inline-flex items-center gap-1.5 rounded bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary-container">
                <span class="material-symbols-outlined text-base" aria-hidden="true">add</span> Tambah
            </a>
        </div>
    </div>

    <div class="mt-6 overflow-x-auto rounded-md border border-outline-variant bg-surface-lowest">
        <table class="w-full min-w-[560px] text-left text-sm">
            <thead>
                <tr class="border-b border-outline-variant bg-surface-low text-on-surface-variant">
                    @foreach ($columns as $column)
                        <th class="px-5 py-3 font-semibold">{{ $column['label'] }}</th>
                    @endforeach
                    <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr class="border-b border-outline-variant last:border-0">
                        @foreach ($columns as $column)
                            <td class="px-5 py-3.5">
                                @php $value = data_get($row, $column['key']); @endphp
                                @if (is_bool($value))
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $value ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-high text-on-surface-variant' }}">{{ $value ? 'Ya' : 'Tidak' }}</span>
                                @else
                                    {{ is_array($value) ? implode(', ', $value) : $value }}
                                @endif
                            </td>
                        @endforeach
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route($routeName.'.edit', $row) }}" class="rounded border border-outline-variant px-3 py-1.5 text-xs font-semibold text-secondary hover:border-primary hover:text-primary">Ubah</a>
                                <form method="POST" action="{{ route($routeName.'.destroy', $row) }}" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded border border-outline-variant px-3 py-1.5 text-xs font-semibold text-red-700 hover:border-red-700">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($columns) + 1 }}" class="px-5 py-8 text-center text-on-surface-variant">Tidak ada data ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $rows->links() }}</div>
@endsection
