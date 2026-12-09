<x-layouts::site :title="ui('prayers.title')">
    <x-site.page-header :eyebrow="ui('library.title')" :title="ui('prayers.title')" :subtitle="ui('prayers.subtitle')" />

    <section class="mx-auto max-w-5xl space-y-20 px-6 py-20">
        @forelse ($groups as $category => $prayers)
            <div data-reveal>
                <p class="eyebrow mb-8 text-center">{{ \App\Enums\PrayerCategory::from($category)->getLabel() }}</p>
                <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($prayers as $prayer)
                        <li>
                            <a href="{{ route('prayers.show', $prayer) }}" class="frame-gilt group flex h-full flex-col p-6">
                                <span class="font-display text-lg tracking-[0.05em] transition-colors group-hover:text-camel-strong">{{ $prayer->label() }}</span>
                                <span class="mt-3 line-clamp-3 font-serif italic leading-snug text-muted">{{ \Illuminate\Support\Str::limit(strip_tags((string) $prayer->translate('text')), 120) }}</span>
                                @if ($prayer->latin_text)
                                    <span class="mt-4 text-[0.6rem] uppercase tracking-[0.22em] text-camel-strong">{{ ui('prayers.latin') }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @empty
            <p class="text-center font-serif text-xl italic text-muted">{{ ui('prayers.empty') }}</p>
        @endforelse
    </section>
</x-layouts::site>
