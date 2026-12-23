@props(['site', 'programs' => []])

<article class="flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-lowest">
    <div class="p-6 pb-0">
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-secondary-container px-3 py-1 text-xs font-semibold text-on-secondary-container">
                Aktif · Kuota {{ $site['quota'] }} Mhs
            </span>
            <span class="rounded-full bg-gold px-3 py-1 font-mono text-xs font-semibold text-on-gold tabular-nums">{{ $site['quota'] }} Mhs</span>
            <span class="ml-auto font-mono text-xs font-semibold text-on-surface-variant">{{ $site['type'] }}</span>
        </div>

        <h3 class="mt-4 font-display text-lg font-bold text-on-surface">{{ $site['name'] }}</h3>
        <p class="mt-1.5 flex items-center gap-1.5 text-sm text-on-surface-variant">
            <span class="material-symbols-outlined text-base" aria-hidden="true">location_on</span>
            {{ $site['city'] }}
        </p>
        <p class="mt-3 line-clamp-3 text-sm leading-6 text-on-surface-variant">{{ $site['description'] }}</p>

        @if (! empty($programs))
            <div class="mt-4 flex flex-wrap gap-1.5">
                @foreach ($programs as $program)
                    <a href="{{ route('lahan-praktik.index', ['prodi' => $program['slug']]) }}"
                       class="rounded-full border border-outline-variant bg-surface-low px-2.5 py-1 text-xs font-semibold text-secondary transition hover:border-primary hover:text-primary">
                        {{ $program['short_name'] }}
                    </a>
                @endforeach
            </div>
        @endif

        <dl class="mt-4 space-y-1.5 text-sm text-on-surface-variant">
            <div class="flex gap-2">
                <dt class="shrink-0 font-semibold text-on-surface">Unit Rotasi:</dt>
                <dd>{{ implode(', ', $site['units']) }}.</dd>
            </div>
            <div class="flex gap-2">
                <dt class="shrink-0 font-semibold text-on-surface">Masa MoU:</dt>
                <dd>Berlaku hingga {{ $site['mou_label'] }}.</dd>
            </div>
        </dl>
    </div>

    <div class="mt-auto border-t border-outline-variant px-6 py-4">
        <a href="{{ route('lahan-praktik.show', $site['slug']) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-secondary transition hover:text-primary">
            Detail Lahan & Unit
            <span class="material-symbols-outlined text-base" aria-hidden="true">expand_more</span>
        </a>
    </div>
</article>
