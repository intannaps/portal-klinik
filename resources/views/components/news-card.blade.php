@props(['post'])

<a href="{{ route('berita.show', $post['slug']) }}" class="group flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-lowest transition hover:border-primary">
    @if (! empty($post['image']))
        <img src="{{ $post['image'] }}" alt="" class="aspect-[16/9] w-full object-cover" loading="lazy">
    @endif
    <div class="flex flex-1 flex-col p-6">
        <div class="flex items-center justify-between gap-3">
            <span @class([
                'rounded-full px-3 py-1 text-xs font-semibold',
                'bg-primary-container text-on-primary-container' => ($post['type'] ?? null) === 'pengumuman',
                'bg-secondary-container text-on-secondary-container' => ($post['type'] ?? null) !== 'pengumuman',
            ])>{{ $post['category'] }}</span>
            <time class="font-mono text-xs text-on-surface-variant tabular-nums" datetime="{{ $post['date'] ?? '' }}">{{ $post['date_label'] }}</time>
        </div>
        <h3 class="mt-4 font-display text-lg leading-7 font-bold text-on-surface group-hover:text-primary">{{ $post['title'] }}</h3>
        <p class="mt-2 line-clamp-3 text-sm leading-6 text-on-surface-variant">{{ $post['excerpt'] }}</p>
        <span class="mt-auto inline-flex items-center gap-1 pt-5 text-sm font-semibold text-secondary group-hover:text-primary">
            Baca Selengkapnya
            <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
        </span>
    </div>
</a>
