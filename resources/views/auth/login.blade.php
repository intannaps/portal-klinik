@extends('layouts.app')

@section('title', 'Login Portal Pengelola — STIKes Harmoni Medika')

@section('content')
    <section class="mx-auto flex max-w-md px-6 py-16">
        <div class="w-full rounded-xl border border-outline-variant bg-surface-lowest p-8 shadow-sm">
            <span class="flex h-12 w-12 items-center justify-center rounded-md bg-primary text-on-primary">
                <span class="material-symbols-outlined" aria-hidden="true">lock</span>
            </span>
            <h1 class="mt-5 font-display text-2xl font-bold">Login Portal Pengelola</h1>
            <p class="mt-2 text-sm leading-6 text-on-surface-variant">Masuk dengan akun admin atau editor untuk mengelola konten portal institusi.</p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="text-sm font-semibold">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="mt-1.5 w-full rounded border border-outline-variant bg-surface-lowest px-3.5 py-2.5 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('email') <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="text-sm font-semibold">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="mt-1.5 w-full rounded border border-outline-variant bg-surface-lowest px-3.5 py-2.5 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('password') <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <label class="flex items-center gap-2 text-sm text-on-surface-variant">
                    <input type="checkbox" name="remember" value="1" class="rounded border-outline-variant text-primary focus:ring-primary"> Ingat saya
                </label>
                <button type="submit" class="w-full rounded bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">Masuk</button>
            </form>
        </div>
    </section>
@endsection
