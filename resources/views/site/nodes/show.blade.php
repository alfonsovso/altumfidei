<x-layouts::site :title="$node->label()">
    <x-site.page-header :eyebrow="$node->type->getLabel()" :title="$node->label()" :subtitle="$node->reference" />

    <div class="mx-auto grid max-w-6xl gap-16 px-6 py-20 md:grid-cols-12">
        <article class="md:col-span-7">
            @if ($node->translate('description'))
                <p class="font-serif text-2xl font-light leading-relaxed text-ink/90">{{ $node->translate('description') }}</p>
            @endif
            @if ($node->url)
                <a href="{{ $node->url }}" target="_blank" rel="noopener" class="btn-luxe mt-12">{{ ui('node.source') }} ↗</a>
            @endif
        </article>

        <aside class="space-y-12 md:col-span-4 md:col-start-9">
            <section>
                <p class="eyebrow mb-4">{{ ui('node.connected_to') }}</p>
                <ul class="divide-y divide-line border-y border-line">
                    @forelse ($neighbours as $item)
                        <li>
                            <a href="{{ route('nodes.show', $item['node']) }}" class="group block py-3">
                                <span class="block text-[0.6rem] uppercase tracking-[0.22em] text-camel-strong">{{ $item['node']->type->getLabel() }}@if ($item['relation']) · {{ $item['relation'] }}@endif</span>
                                <span class="mt-1 block font-serif text-lg transition-colors group-hover:text-camel-strong">{{ $item['node']->label() }}</span>
                            </a>
                        </li>
                    @empty
                        <li class="py-3 text-sm text-muted">{{ ui('node.none') }}</li>
                    @endforelse
                </ul>
            </section>

            @if ($node->topics->isNotEmpty())
                <section>
                    <p class="eyebrow mb-4">{{ ui('node.appears_in') }}</p>
                    <ul class="divide-y divide-line border-y border-line">
                        @foreach ($node->topics as $topic)
                            <li>
                                <a href="{{ route('topics.show', $topic) }}" class="group block py-3">
                                    <span class="block text-[0.6rem] uppercase tracking-[0.22em] text-muted">{{ $topic->stage->translate('title') }}</span>
                                    <span class="mt-1 block font-serif text-lg transition-colors group-hover:text-camel-strong">{{ $topic->translate('title') }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </aside>
    </div>
</x-layouts::site>
