@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'href' => null,
    'linkText' => 'Lihat Semua',
])

<div class="flex flex-wrap items-end justify-between gap-4">
    <div class="max-w-2xl">
        @if ($eyebrow)
            <p class="text-xs font-bold tracking-widest text-secondary uppercase">{{ $eyebrow }}</p>
        @endif
        <h2 class="mt-2 font-display text-2xl font-bold text-on-surface sm:text-3xl">{{ $title }}</h2>
        @if ($description)
            <p class="mt-2 text-sm leading-6 text-on-surface-variant sm:text-base">{{ $description }}</p>
        @endif
    </div>

    @if ($href)
        <a href="{{ $href }}" class="inline-flex items-center gap-1 text-sm font-semibold text-secondary transition hover:text-primary">
            {{ $linkText }}
            <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
        </a>
    @endif
</div>
