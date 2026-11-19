<x-layouts::site :title="ui('nav.route')">
    <x-site.page-header :section="site_section('route.header')" :title="site_section('route.header')?->translate('title') ?? ui('nav.route')" />

    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div class="space-y-24 py-20">
            @foreach ($stages as $stage)
                <article class="grid gap-10 border-t border-line pt-14 md:grid-cols-12" data-reveal>
                    <header class="md:col-span-5">
                        <p class="eyebrow">{{ ui('stage.label') }} {{ roman($loop->iteration) }}</p>
                        <h2 class="mt-5 font-serif text-4xl font-light md:text-5xl">
                            <a href="{{ route('stages.show', $stage) }}" class="transition-colors hover:text-camel-strong">{{ $stage->translate('title') }}</a>
                        </h2>
                        @if ($stage->translate('subtitle'))
                            <p class="mt-4 font-serif text-xl italic text-muted">{{ $stage->translate('subtitle') }}</p>
                        @endif
                        @if ($stage->translate('catechism_part'))
                            <p class="mt-6 inline-block border border-line px-3 py-1.5 text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ $stage->translate('catechism_part') }}</p>
                        @endif
                    </header>
                    <ol class="md:col-span-6 md:col-start-7">
                        @foreach ($stage->topics as $topic)
                            <li class="border-b border-line last:border-b-0">
                                <a href="{{ route('topics.show', $topic) }}" class="group flex items-baseline gap-6 py-4">
                                    <span class="font-serif text-sm italic text-muted">{{ $loop->iteration }}</span>
                                    <span class="flex-1 font-serif text-xl font-light transition-colors group-hover:text-camel-strong">{{ $topic->translate('title') }}</span>
                                    <span class="h-px w-6 bg-ink/30 transition-all duration-500 group-hover:w-12 group-hover:bg-camel"></span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </article>
            @endforeach
        </div>
    </div>
</x-layouts::site>
