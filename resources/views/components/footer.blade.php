@props([])

<footer class="border-t border-outline-variant bg-surface-lowest">
    <div class="mx-auto grid grid-cols-1 max-w-7xl gap-10 px-6 py-12 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div>
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-md bg-primary text-on-primary">
                    <span class="material-symbols-outlined" aria-hidden="true">local_hospital</span>
                </span>
                <span class="font-display text-lg font-bold text-primary">STIKes Harmoni Medika</span>
            </div>
            <address class="mt-4 text-sm leading-6 text-on-surface-variant not-italic">
                Jl. Kesehatan Harmoni No. 48, Surabaya, Jawa Timur 60285<br>
                Telp <a href="tel:+62315550194" class="font-semibold text-secondary hover:text-primary">(031) 555-0194</a><br>
                <a href="mailto:info@harmoni-medika.ac.id" class="font-semibold text-secondary hover:text-primary">info@harmoni-medika.ac.id</a>
            </address>
        </div>

        <nav aria-label="Informasi publik">
            <h2 class="font-display text-sm font-bold tracking-wide text-on-surface uppercase">Informasi Publik</h2>
            <ul class="mt-4 space-y-2.5 text-sm text-on-surface-variant">
                <li><a class="hover:text-primary" href="{{ route('profil') }}">Visi, Misi & Sambutan</a></li>
                <li><a class="hover:text-primary" href="{{ route('program-studi.index') }}">Program Studi</a></li>
                <li><a class="hover:text-primary" href="{{ route('lahan-praktik.index') }}">Lahan Praktik Klinik</a></li>
                <li><a class="hover:text-primary" href="{{ route('fasilitas.index') }}">Fasilitas Kampus</a></li>
                <li><a class="hover:text-primary" href="{{ route('berita.index') }}">Berita & Pengumuman</a></li>
            </ul>
        </nav>

        <nav aria-label="Tautan sistem informasi">
            <h2 class="font-display text-sm font-bold tracking-wide text-on-surface uppercase">Tautan Sistem Informasi</h2>
            <ul class="mt-4 space-y-2.5 text-sm text-on-surface-variant">
                @foreach (['SIAKAD Kampus', 'PMB Online', 'E-Learning LMS', 'Perpustakaan Digital', 'Repository Ilmiah'] as $label)
                    <li>
                        <a class="inline-flex items-center gap-1 hover:text-primary" href="#" target="_blank" rel="noopener">
                            {{ $label }}
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">open_in_new</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div>
            <h2 class="font-display text-sm font-bold tracking-wide text-on-surface uppercase">Pengelola Portal</h2>
            <p class="mt-4 text-sm leading-6 text-on-surface-variant">Akses khusus editor dan admin untuk mengelola konten portal institusi.</p>
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="mt-4 inline-flex items-center gap-1.5 rounded bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">
                <span class="material-symbols-outlined text-base" aria-hidden="true">lock</span>
                Login Admin / Editor
            </a>
        </div>
    </div>

    <div class="border-t border-outline-variant">
        <div class="mx-auto flex max-w-7xl flex-col gap-1 px-6 py-5 text-xs text-on-surface-variant sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <p>© {{ date('Y') }} STIKes Harmoni Medika. Hak Cipta Dilindungi.</p>
            <p class="font-mono">Portal Institusi v1.0</p>
        </div>
    </div>
</footer>
