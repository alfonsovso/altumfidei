<x-layouts::site :title="ui('nav.graph')">
    @php($header = site_section('graph.header'))
    <x-site.page-header :section="$header" :title="$header?->translate('title') ?? ui('nav.graph')" />

    <section class="mx-auto max-w-6xl px-6 py-14 lg:px-10">
        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <input type="search" data-graph-search="knowledge-graph" placeholder="{{ ui('graph.search') }}"
                   class="w-full border-0 border-b border-line bg-transparent px-0 py-2 font-serif text-xl placeholder:text-muted focus:border-camel focus:ring-0 focus:outline-none md:max-w-sm">
            <p class="text-sm italic text-muted">{{ ui('graph.hint') }}</p>
        </div>

        {{-- Framed graph: contained in the page, the page keeps scrolling normally --}}
        <div id="knowledge-graph" class="af-graph frame-gilt h-[min(68svh,44rem)] min-h-[26rem]" data-graph data-src="{{ route('graph.data') }}">
            <p data-graph-loading class="absolute inset-0 flex items-center justify-center font-serif text-xl italic text-muted">{{ ui('graph.loading') }}</p>
            <x-site.graph-controls target="knowledge-graph" />
            <p data-graph-wheel-hint class="pointer-events-none absolute inset-x-0 bottom-5 z-10 mx-auto w-fit border border-line bg-surface/95 px-4 py-2 text-sm italic text-muted opacity-0 transition-opacity duration-300">{{ ui('graph.wheel_hint') }}</p>
        </div>

        <div class="mt-8 flex flex-col items-center gap-4">
            <p class="eyebrow">{{ ui('graph.legend') }}</p>
            <ul class="flex flex-wrap justify-center gap-x-7 gap-y-3 text-sm text-muted">
                <li class="flex items-center gap-2"><span class="size-3.5 rounded-full" style="background:#B08D3C"></span>{{ ui('graph.stage') }}</li>
                <li class="flex items-center gap-2"><span class="size-3 rounded-full" style="background:#4F6A9A"></span>{{ ui('graph.topic') }}</li>
                @foreach ($types as $type)
                    <li class="flex items-center gap-2"><span class="size-2.5 rounded-full" style="background: {{ $type->hex() }}"></span>{{ $type->getLabel() }}</li>
                @endforeach
            </ul>
        </div>
    </section>
</x-layouts::site>
