<x-layouts::site :title="$topic->translate('title')">
    <x-site.page-header
        :eyebrow="$topic->stage->translate('title')"
        :title="$topic->translate('title')"
        :subtitle="$topic->translate('summary')"
    />

    <div class="mx-auto grid max-w-7xl gap-16 px-6 py-20 lg:grid-cols-12 lg:px-10">
        <article class="lg:col-span-7">
            @if ($topic->translate('content'))
                <div class="prose-luxe">{!! str($topic->translate('content'))->sanitizeHtml() !!}</div>
            @else
                <p class="font-serif text-xl italic text-muted">{{ ui('topic.no_content') }}</p>
            @endif

            @if ($sources->isNotEmpty())
                <section class="mt-16">
                    <p class="eyebrow">{{ ui('topic.sources') }}</p>
                    <p class="mt-2 font-serif italic text-muted">{{ ui('topic.sources_intro') }}</p>
                    <ol class="mt-6 space-y-4 border-l-2 border-camel/40 pl-6">
                        @foreach ($sources as $source)
                            <li class="font-serif text-lg leading-snug">
                                @if (filled($source['url'] ?? null))
                                    <a href="{{ $source['url'] }}" target="_blank" rel="noopener" class="text-camel-strong underline decoration-camel/40 underline-offset-4">{{ $source['title'] }}</a>
                                @else
                                    <span>{{ $source['title'] }}</span>
                                @endif
                                @if (filled($source['author'] ?? null))
                                    <span class="text-muted">— {{ $source['author'] }}</span>
                                @endif
                                @php($note = $source['note'][app()->getLocale()] ?? collect($source['note'] ?? [])->filter()->first())
                                @if (filled($note))
                                    <span class="mt-1 block text-base italic text-muted">{{ $note }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endif

            <nav class="mt-20 flex items-center justify-between gap-6 border-t border-line pt-10">
                @if ($previous)
                    <a href="{{ route('topics.show', $previous) }}" class="link-luxe">← {{ $previous->translate('title') }}</a>
                @else
                    <a href="{{ route('stages.show', $topic->stage) }}" class="link-luxe">← {{ ui('topic.back') }}</a>
                @endif
                @if ($next)
                    <a href="{{ route('topics.show', $next) }}" class="link-luxe text-right">{{ $next->translate('title') }} →</a>
                @endif
            </nav>
        </article>

        <aside class="space-y-14 lg:col-span-4 lg:col-start-9">
            @if ($topic->saints->isNotEmpty())
                <section class="frame-gilt p-6 text-center">
                    <x-site.cross class="mx-auto h-10 w-auto text-camel" />
                    <p class="eyebrow mt-4">{{ ui('saints.unlocked_here') }}</p>
                    <ul class="mt-4 space-y-2">
                        @foreach ($topic->saints as $saint)
                            <li><a href="{{ route('saints.show', $saint) }}" class="font-display text-lg tracking-[0.05em] hover:text-camel-strong">{{ $saint->label() }}</a></li>
                        @endforeach
                    </ul>
                    <a href="{{ route('saints.index') }}" class="link-luxe mt-5">{{ ui('saints.view_gallery') }}</a>
                </section>
            @endif

            <section>
                <p class="eyebrow">{{ ui('topic.connections') }}</p>
                <p class="mt-3 font-serif text-lg italic text-muted">{{ ui('topic.connections_intro') }}</p>

                @forelse ($nodesByType as $type => $nodes)
                    <div class="mt-8">
                        <p class="mb-3 text-[0.62rem] uppercase tracking-[0.22em] text-camel-strong">{{ $type }}</p>
                        <ul class="divide-y divide-line border-y border-line">
                            @foreach ($nodes as $node)
                                <li>
                                    <a href="{{ route('nodes.show', $node) }}" class="group flex items-baseline justify-between gap-4 py-3">
                                        <span class="font-serif text-lg transition-colors group-hover:text-camel-strong">{{ $node->label() }}</span>
                                        @if ($node->reference)
                                            <span class="shrink-0 text-xs tracking-wider text-muted">{{ $node->reference }}</span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <p class="mt-6 text-sm text-muted">{{ ui('topic.no_nodes') }}</p>
                @endforelse
            </section>

        </aside>
    </div>

    @if (count($graph['nodes']) > 1)
        <section class="mx-auto mt-8 max-w-6xl px-6 lg:px-10">
            <div class="mb-6 text-center">
                <p class="eyebrow">{{ ui('topic.graph') }}</p>
                <x-site.ornament class="mt-4" />
            </div>
            <div id="topic-graph" class="af-graph frame-gilt h-[min(60svh,38rem)] min-h-[24rem]" data-graph>
                <script type="application/json">@json($graph)</script>
                <x-site.graph-controls target="topic-graph" />
                <p data-graph-wheel-hint class="pointer-events-none absolute inset-x-0 bottom-5 z-10 mx-auto w-fit border border-line bg-surface/95 px-4 py-2 text-sm italic text-muted opacity-0 transition-opacity duration-300">{{ ui('graph.wheel_hint') }}</p>
            </div>
        </section>
    @endif
</x-layouts::site>
