@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold sm:text-3xl">Manajemen Pengguna</h1>
            <p class="mt-1 text-sm text-on-surface-variant">Kelola akun admin dan editor portal.</p>
        </div>
        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="w-full max-w-xs" role="search">
            <label for="cari-pengguna" class="sr-only">Cari pengguna</label>
            <div class="relative">
                <span class="material-symbols-outlined pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-on-surface-variant" aria-hidden="true">search</span>
                <input id="cari-pengguna" type="search" name="cari" value="{{ $search }}" placeholder="Cari nama atau email"
                       class="w-full rounded border border-outline-variant bg-surface-lowest py-2.5 pr-20 pl-10 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                <button type="submit" class="absolute top-1/2 right-1.5 -translate-y-1/2 rounded bg-primary px-3.5 py-1.5 text-sm font-semibold text-on-primary hover:bg-primary-container">Cari</button>
            </div>
        </form>
    </div>

    <div class="mt-6 overflow-x-auto rounded-md border border-outline-variant bg-surface-lowest">
        <table class="w-full min-w-[520px] text-left text-sm">
            <thead>
                <tr class="border-b border-outline-variant bg-surface-low text-on-surface-variant">
                    <th class="px-5 py-3 font-semibold">Nama</th>
                    <th class="px-5 py-3 font-semibold">Email</th>
                    <th class="px-5 py-3 font-semibold">Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b border-outline-variant last:border-0">
                        <td class="px-5 py-3.5 font-semibold">{{ $user->name }}</td>
                        <td class="px-5 py-3.5 text-on-surface-variant">{{ $user->email }}</td>
                        <td class="px-5 py-3.5"><span class="rounded-full bg-surface-low px-2.5 py-1 text-xs font-semibold text-secondary capitalize">{{ $user->role }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-8 text-center text-on-surface-variant">Tidak ada pengguna ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
@endsection
