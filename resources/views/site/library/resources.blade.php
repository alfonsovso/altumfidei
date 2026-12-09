<x-layouts::site :title="ui('resources.title')">
    <x-site.page-header :eyebrow="ui('library.title')" :title="ui('resources.title')" :subtitle="ui('resources.subtitle')" />

    <section class="mx-auto max-w-5xl space-y-16 px-6 py-20">
        @forelse ($groups as $kind => $resources)
            <div data-reveal>
                <p class="eyebrow mb-6">{{ \App\Enums\ResourceKind::from($kind)->getLabel() }}</p>
                <ul class="divide-y divide-line border-y border-line">
                    @foreach ($resources as $resource)
                        <li id="resource-{{ $resource->id }}" class="grid scroll-mt-28 gap-3 py-6 md:grid-cols-12 md:items-baseline">
                            <div class="md:col-span-9">
                                <p class="font-serif text-2xl">{{ $resource->label() }}</p>
                                @if ($resource->author)
                                    <p class="mt-1 text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ $resource->author }}</p>
                                @endif
                                @if ($resource->translate('description'))
                                    <p class="mt-3 font-serif text-lg leading-relaxed text-muted">{{ $resource->translate('description') }}</p>
                                @endif
                            </div>
                            @if ($resource->url)
                                <div class="md:col-span-3 md:text-right">
                                    <a href="{{ $resource->url }}" target="_blank" rel="noopener" class="link-luxe">{{ ui('resources.open') }} ↗</a>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @empty
            <p class="text-center font-serif text-xl italic text-muted">{{ ui('resources.empty') }}</p>
        @endforelse
    </section>
</x-layouts::site>
