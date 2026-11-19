<x-layouts::site :title="ui('nav.home')">
    @php
        $hero = site_section('home.hero');
        $intro = site_section('home.intro');
        $route = site_section('home.route');
        $quote = site_section('home.quote');
        $graph = site_section('home.graph');
        $cta = site_section('home.cta');
    @endphp

    {{-- Hero --}}
    @if ($hero)
        <section class="relative overflow-hidden border-b border-line">
            @if ($hero->image_path)
                <img src="{{ Storage::url($hero->image_path) }}" alt="" class="absolute inset-0 size-full object-cover opacity-25 dark:opacity-15">
            @endif
            <div class="relative mx-auto flex min-h-[82vh] max-w-5xl flex-col items-center justify-center px-6 py-24 text-center">
                {{-- Cross in glory --}}
                <div class="relative mb-10 flex size-56 items-center justify-center md:size-72" data-reveal>
                    <div class="glory absolute inset-0 animate-[spin_120s_linear_infinite] rounded-full"></div>
                    <x-site.cross class="relative h-28 w-auto text-camel drop-shadow-[0_0_24px_var(--af-accent)] md:h-36" />
                </div>
                @if ($hero->translate('eyebrow'))
                    <p class="eyebrow mb-8" data-reveal>{{ $hero->translate('eyebrow') }}</p>
                @endif
                <h1 class="display text-5xl md:text-7xl lg:text-8xl" data-reveal>{{ $hero->translate('title') }}</h1>
                <x-site.ornament class="mt-8" />
                @if ($hero->translate('subtitle'))
                    <p class="mt-8 font-serif text-2xl font-light italic text-muted md:text-3xl" data-reveal>{{ $hero->translate('subtitle') }}</p>
                @endif
                @if ($hero->translate('body'))
                    <p class="mx-auto mt-10 max-w-2xl text-base font-light leading-relaxed text-muted" data-reveal>{{ $hero->translate('body') }}</p>
                @endif
                @if ($hero->translate('cta_label') && $hero->cta_url)
                    <a href="{{ url($hero->cta_url) }}" class="btn-luxe mt-14" data-reveal>{{ $hero->translate('cta_label') }}</a>
                @endif
            </div>
        </section>
    @endif

    {{-- Intro + stats --}}
    @if ($intro)
        <section class="mx-auto grid max-w-7xl gap-16 px-6 py-28 md:grid-cols-12 lg:px-10">
            <div class="md:col-span-5" data-reveal>
                @if ($intro->translate('eyebrow'))
                    <p class="eyebrow mb-6">{{ $intro->translate('eyebrow') }}</p>
                @endif
                <h2 class="display text-4xl md:text-5xl">{{ $intro->translate('title') }}</h2>
            </div>
            <div class="md:col-span-6 md:col-start-7" data-reveal>
                <p class="font-serif text-2xl font-light leading-relaxed text-ink/85">{{ $intro->translate('body') }}</p>
                <dl class="mt-14 grid grid-cols-3 gap-6 border-t border-line pt-10">
                    @foreach (['stages' => 'home.stats_stages', 'topics' => 'home.stats_topics', 'nodes' => 'home.stats_nodes'] as $stat => $label)
                        <div>
                            <dt class="eyebrow">{{ ui($label) }}</dt>
                            <dd class="mt-3 font-serif text-5xl font-light text-camel-strong">{{ $stats[$stat] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>
    @endif

    {{-- The path (stages) --}}
    @if ($route)
        <section class="border-y border-line bg-surface">
            <div class="mx-auto max-w-7xl px-6 py-28 lg:px-10">
                <div class="mb-20 text-center" data-reveal>
                    @if ($route->translate('eyebrow'))
                        <p class="eyebrow mb-6">{{ $route->translate('eyebrow') }}</p>
                    @endif
                    <h2 class="display text-4xl md:text-6xl">{{ $route->translate('title') }}</h2>
                    <x-site.ornament class="mt-8" />
                    @if ($route->translate('subtitle'))
                        <p class="mx-auto mt-6 max-w-xl font-serif text-xl italic text-muted">{{ $route->translate('subtitle') }}</p>
                    @endif
                </div>

                <ol class="divide-y divide-line border-y border-line">
                    @foreach ($stages as $stage)
                        <li data-reveal>
                            <a href="{{ route('stages.show', $stage) }}" class="group grid items-baseline gap-4 py-9 transition-colors md:grid-cols-12">
                                <span class="font-display text-2xl text-camel md:col-span-1">{{ roman($loop->iteration) }}</span>
                                <span class="md:col-span-6">
                                    <span class="block font-serif text-3xl font-light transition-colors group-hover:text-camel-strong md:text-4xl">{{ $stage->translate('title') }}</span>
                                    @if ($stage->translate('subtitle'))
                                        <span class="mt-2 block font-serif text-lg italic text-muted">{{ $stage->translate('subtitle') }}</span>
                                    @endif
                                </span>
                                <span class="eyebrow md:col-span-2">{{ $stage->translate('catechism_part') }}</span>
                                <span class="eyebrow md:col-span-1">{{ $stage->topics_count }} {{ ui('stage.topics') }}</span>
                                <span class="flex items-center justify-end gap-4 md:col-span-2">
                                    <span class="h-px w-10 bg-ink/40 transition-all duration-500 group-hover:w-16 group-hover:bg-camel"></span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ol>

                @if ($route->translate('cta_label') && $route->cta_url)
                    <div class="mt-16 text-center">
                        <a href="{{ url($route->cta_url) }}" class="btn-luxe">{{ $route->translate('cta_label') }}</a>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- Quote --}}
    @if ($quote)
        <section class="mx-auto max-w-4xl px-6 py-32 text-center" data-reveal>
            <x-site.ornament class="mb-12" />
            <blockquote class="font-serif text-3xl font-light italic leading-snug md:text-5xl">“{{ $quote->translate('body') }}”</blockquote>
            @if ($quote->translate('title'))
                <p class="eyebrow mt-10">{{ $quote->translate('title') }}</p>
            @endif
        </section>
    @endif

    {{-- Graph teaser --}}
    @if ($graph)
        <section class="bg-deep text-on-deep">
            <div class="mx-auto grid max-w-7xl items-center gap-16 px-6 py-28 md:grid-cols-2 lg:px-10">
                <div data-reveal>
                    @if ($graph->translate('eyebrow'))
                        <p class="mb-6 font-display text-[0.7rem] uppercase tracking-luxe text-[#d4af62]">{{ $graph->translate('eyebrow') }}</p>
                    @endif
                    <h2 class="font-display text-4xl leading-tight tracking-[0.05em] md:text-5xl">{{ $graph->translate('title') }}</h2>
                    <p class="mt-8 max-w-md font-serif text-xl font-light leading-relaxed text-on-deep/75">{{ $graph->translate('body') }}</p>
                    @if ($graph->translate('cta_label') && $graph->cta_url)
                        <a href="{{ url($graph->cta_url) }}" class="mt-12 inline-flex items-center gap-3 border border-[#d4af62] px-8 py-3.5 font-display text-[0.72rem] uppercase tracking-luxe text-[#d4af62] transition-colors duration-500 hover:bg-[#d4af62] hover:text-deep">{{ $graph->translate('cta_label') }}</a>
                    @endif
                </div>
                <div class="aspect-square w-full" data-reveal>
                    <svg viewBox="0 0 400 400" class="size-full text-on-deep/40" fill="none" stroke="currentColor" stroke-width="0.6" aria-hidden="true">
                        @php($points = [[200,200],[110,120],[300,110],[320,260],[160,300],[70,230],[250,330],[210,60],[360,180],[120,370]])
                        @foreach ([[0,1],[0,2],[0,3],[0,4],[1,5],[1,7],[2,7],[2,8],[3,8],[3,6],[4,6],[4,9],[5,4]] as [$a, $b])
                            <line x1="{{ $points[$a][0] }}" y1="{{ $points[$a][1] }}" x2="{{ $points[$b][0] }}" y2="{{ $points[$b][1] }}" />
                        @endforeach
                        @foreach ($points as $i => [$x, $y])
                            <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $i === 0 ? 9 : 4 }}" fill="{{ $i === 0 ? '#d4af62' : 'currentColor' }}" stroke="none" />
                        @endforeach
                    </svg>
                </div>
            </div>
        </section>
    @endif

    {{-- Call to action --}}
    @if ($cta)
        <section class="mx-auto max-w-3xl px-6 py-32 text-center" data-reveal>
            <x-site.ornament class="mb-10" />
            @if ($cta->translate('eyebrow'))
                <p class="eyebrow mb-6">{{ $cta->translate('eyebrow') }}</p>
            @endif
            <h2 class="display text-4xl md:text-5xl">{{ $cta->translate('title') }}</h2>
            @if ($cta->translate('body'))
                <p class="mt-8 font-serif text-xl font-light text-muted">{{ $cta->translate('body') }}</p>
            @endif
            @if ($cta->translate('cta_label') && $cta->cta_url)
                <a href="{{ url($cta->cta_url) }}" class="btn-luxe-solid mt-12">{{ $cta->translate('cta_label') }}</a>
            @endif
        </section>
    @endif
</x-layouts::site>
