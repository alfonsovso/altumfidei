<x-layouts::site :title="ui('nav.home')">
    @php
        $hero = site_section('home.hero');
        $intro = site_section('home.intro');
        $route = site_section('home.route');
        $quote = site_section('home.quote');
        $graph = site_section('home.graph');
        $cta = site_section('home.cta');
        $sections = collect(\App\Support\SiteNavigation::sections())->keyBy('key');
    @endphp

    {{-- Hero: the words on one side, the cross in glory under an arch on the other --}}
    @if ($hero)
        <section class="relative overflow-hidden border-b border-line">
            @if ($hero->image_path)
                <img src="{{ Storage::url($hero->image_path) }}" alt="" class="absolute inset-0 size-full object-cover opacity-20 dark:opacity-10">
            @endif
            <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-6 py-16 md:py-20 lg:grid-cols-12 lg:gap-8 lg:px-10 lg:py-24">
                <div class="text-center lg:col-span-7 lg:text-left">
                    @if ($hero->translate('eyebrow'))
                        <p class="eyebrow mb-6" data-reveal>{{ $hero->translate('eyebrow') }}</p>
                    @endif
                    <h1 class="display text-5xl text-balance md:text-7xl xl:text-8xl" data-reveal>{{ $hero->translate('title') }}</h1>
                    <div class="mt-8 flex items-center justify-center gap-4 text-camel lg:justify-start" aria-hidden="true">
                        <span class="size-1 rotate-45 bg-current"></span>
                        <span class="h-px w-24 bg-gradient-to-r from-current to-transparent"></span>
                    </div>
                    @if ($hero->translate('subtitle'))
                        <p class="mt-6 font-serif text-2xl font-light italic text-muted md:text-3xl" data-reveal>{{ $hero->translate('subtitle') }}</p>
                    @endif
                    @if ($hero->translate('body'))
                        <p class="mx-auto mt-6 max-w-xl text-lg font-light leading-relaxed text-muted lg:mx-0" data-reveal>{{ $hero->translate('body') }}</p>
                    @endif
                    <div class="mt-10 flex flex-wrap items-center justify-center gap-4 lg:justify-start" data-reveal>
                        @if ($hero->translate('cta_label') && $hero->cta_url)
                            <a href="{{ url($hero->cta_url) }}" class="btn-luxe-solid">{{ $hero->translate('cta_label') }}</a>
                        @endif
                        <button type="button" data-search-open class="btn-luxe">
                            <x-site.icon name="search" class="size-4" /> {{ ui('nav.search') }}
                        </button>
                    </div>
                </div>

                <div class="mx-auto w-full max-w-sm lg:col-span-5 lg:max-w-none" data-reveal>
                    <div class="frame-gilt arch relative mx-auto flex aspect-[4/5] max-w-[22rem] items-center justify-center overflow-hidden bg-gradient-to-b from-sand/70 to-surface">
                        <div class="glory absolute inset-[-20%] animate-[spin_140s_linear_infinite]"></div>
                        <x-site.cross class="relative h-32 w-auto text-camel drop-shadow-[0_0_24px_var(--af-accent)] md:h-40" />
                        <p class="absolute inset-x-0 bottom-8 text-center font-display text-[0.6rem] uppercase tracking-[0.35em] text-camel-strong">{{ ui('footer.motto') }}</p>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Today in the Church: four small cards, overlapping the hero edge --}}
    <section class="relative z-10 mx-auto -mt-8 max-w-7xl px-6 lg:px-10">
        <div class="grid gap-px border border-line bg-line shadow-[0_24px_60px_-40px_rgb(34_25_15/0.5)] sm:grid-cols-2 lg:grid-cols-4">
            <a href="{{ route('calendar.index') }}" class="group flex items-center gap-4 bg-surface p-6 transition-colors hover:bg-sand/40">
                <span class="size-11 shrink-0 rounded-full border-2 border-surface shadow-[0_0_0_1px_var(--af-accent)]" style="background: {{ $day->hex() }}" aria-hidden="true"></span>
                <span class="min-w-0">
                    <span class="eyebrow block">{{ ui('today.eyebrow') }} · {{ $season->label() }}</span>
                    <span class="mt-1 block font-serif text-xl leading-tight transition-colors group-hover:text-camel-strong">{{ $day->label() }}</span>
                    <span class="mt-1 block text-xs uppercase tracking-wider text-muted">{{ $today->isoFormat('LL') }}</span>
                </span>
            </a>
            <div class="bg-surface p-6">
                <p class="text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ ui('today.next') }}</p>
                @if ($nextCelebration)
                    <p class="mt-1 font-serif text-xl leading-tight">{{ ui('calendar.celebrations.'.$nextCelebration['key']) }}</p>
                    <p class="mt-1 text-xs uppercase tracking-wider text-muted">{{ $nextCelebration['date']->isoFormat('LL') }}</p>
                @endif
            </div>
            <div class="bg-surface p-6">
                @if ($feast)
                    <p class="text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ $feast['date']->isToday() ? ui('today.saint_today') : ui('today.next_feast') }}</p>
                    <a href="{{ route('saints.show', $feast['saint']) }}" class="mt-1 block font-serif text-xl leading-tight transition-colors hover:text-camel-strong">{{ $feast['unlocked'] ? $feast['saint']->label() : ui('saints.hidden_name') }}</a>
                    <p class="mt-1 text-xs uppercase tracking-wider text-muted">{{ $feast['date']->isoFormat('LL') }}</p>
                    @if (! $feast['unlocked'] && $feast['saint']->topics->isNotEmpty())
                        <p class="mt-1 font-serif text-sm italic text-muted">{{ ui('saints.unlock_hint', ['topic' => $feast['saint']->topics->first()->translate('title')]) }}</p>
                    @endif
                @endif
            </div>
            <div class="flex flex-col justify-center gap-3 bg-surface p-6">
                <a href="{{ ui('today.readings_url') }}" target="_blank" rel="noopener" class="group flex items-center justify-between gap-3 font-serif text-lg transition-colors hover:text-camel-strong">
                    {{ ui('today.readings') }} <span class="text-camel" aria-hidden="true">↗</span>
                </a>
                <span class="hairline"></span>
                <a href="{{ route('calendar.index') }}" class="group flex items-center justify-between gap-3 font-serif text-lg transition-colors hover:text-camel-strong">
                    {{ ui('today.calendar') }} <x-site.icon name="arrow" class="size-4 text-camel transition-transform group-hover:translate-x-1" />
                </a>
            </div>
        </div>
    </section>

    {{-- The doors of the site: a mosaic, each door with its rooms one click away --}}
    <section class="mx-auto max-w-7xl px-6 pt-24 lg:px-10 lg:pt-28">
        <div class="mb-12 grid items-end gap-6 md:grid-cols-2" data-reveal>
            <div>
                <p class="eyebrow mb-4">{{ ui('home.doors.eyebrow') }}</p>
                <h2 class="display text-4xl md:text-5xl">{{ ui('home.doors.title') }}</h2>
            </div>
            <p class="font-serif text-xl italic text-muted md:text-right">{{ ui('home.doors.intro') }}</p>
        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3 lg:grid-rows-2">
            @foreach (['school', 'journal', 'prayer', 'community', 'library'] as $key)
                @php($door = $sections[$key])
                @if ($loop->first)
                    {{-- The school is the main door: large and dark, like a chapel at night --}}
                    <div class="group relative flex flex-col overflow-hidden bg-deep p-8 text-on-deep md:col-span-2 lg:col-span-1 lg:row-span-2 lg:p-10" data-reveal>
                        <div class="glory pointer-events-none absolute -right-32 -bottom-32 size-96 opacity-60" aria-hidden="true"></div>
                        <span class="flex items-center justify-between">
                            <span class="flex size-12 items-center justify-center rounded-full border border-[#d4af62]/60 text-[#d4af62]"><x-site.icon :name="$key" class="size-6" /></span>
                            <span class="font-display text-sm text-[#d4af62]">{{ roman($loop->iteration) }}</span>
                        </span>
                        <a href="{{ route($door['route']) }}" class="mt-8 font-serif text-4xl font-light after:absolute after:inset-0 hover:text-[#d4af62]">{{ ui('home.doors.'.$key.'.title') }}</a>
                        <p class="mt-4 font-serif text-lg leading-relaxed text-on-deep/75">{{ ui('home.doors.'.$key.'.body') }}</p>
                        <ul class="relative z-10 mt-auto space-y-px pt-10">
                            @foreach ($door['links'] as $link)
                                <li>
                                    <a href="{{ route($link['route']) }}" class="flex items-center justify-between border-t border-on-deep/15 py-3 font-serif text-lg text-on-deep/85 transition-colors hover:text-[#d4af62]">
                                        {{ $link['label'] }} <x-site.icon name="arrow" class="size-4 text-[#d4af62]" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div @class([
                        'group relative flex flex-col border border-line bg-surface p-7 transition-[border-color,box-shadow] hover:border-camel/70 hover:shadow-[0_18px_50px_-30px_var(--af-accent)]',
                    ]) data-reveal>
                        <span class="flex items-center justify-between">
                            <span class="flex size-11 items-center justify-center rounded-full border border-camel/50 bg-sand/50 text-camel-strong"><x-site.icon :name="$key" class="size-5" /></span>
                            <span class="font-display text-sm text-camel-strong">{{ roman($loop->iteration) }}</span>
                        </span>
                        <a href="{{ route($door['route']) }}" class="mt-6 font-serif text-3xl font-light after:absolute after:inset-0 group-hover:text-camel-strong">{{ ui('home.doors.'.$key.'.title') }}</a>
                        <p class="mt-3 font-serif text-lg leading-relaxed text-muted">{{ ui('home.doors.'.$key.'.body') }}</p>
                        <ul class="relative z-10 mt-auto flex flex-wrap gap-2 pt-6">
                            @foreach (array_slice($door['links'], 0, 4) as $link)
                                <li><a href="{{ route($link['route']) }}" class="chip">{{ $link['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
        </div>
    </section>

    {{-- What this is (sticky on the side) and the path, as a timeline --}}
    @if ($intro || $route)
        <section class="mx-auto mt-24 max-w-7xl px-6 lg:mt-32 lg:px-10">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">
                @if ($intro)
                    <div class="lg:col-span-5">
                        <div class="lg:sticky lg:top-28" data-reveal>
                            @if ($intro->translate('eyebrow'))
                                <p class="eyebrow mb-5">{{ $intro->translate('eyebrow') }}</p>
                            @endif
                            <h2 class="display text-4xl md:text-5xl">{{ $intro->translate('title') }}</h2>
                            <p class="mt-8 font-serif text-xl font-light leading-relaxed text-ink/85 md:text-2xl">{{ $intro->translate('body') }}</p>
                            <dl class="mt-10 grid grid-cols-3 border border-line bg-surface">
                                @foreach (['stages' => 'home.stats_stages', 'topics' => 'home.stats_topics', 'nodes' => 'home.stats_nodes'] as $stat => $label)
                                    <div @class(['p-5', 'border-l border-line' => ! $loop->first])>
                                        <dd class="font-serif text-4xl font-light text-camel-strong md:text-5xl">{{ $stats[$stat] }}</dd>
                                        <dt class="mt-2 text-[0.6rem] uppercase leading-snug tracking-[0.18em] text-muted">{{ ui($label) }}</dt>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    </div>
                @endif

                @if ($route)
                    <div @class(['lg:col-span-7' => $intro, 'lg:col-span-12' => ! $intro])>
                        <div class="mb-8" data-reveal>
                            @if ($route->translate('eyebrow'))
                                <p class="eyebrow mb-4">{{ $route->translate('eyebrow') }}</p>
                            @endif
                            <h2 class="display text-3xl md:text-4xl">{{ $route->translate('title') }}</h2>
                            @if ($route->translate('subtitle'))
                                <p class="mt-4 max-w-xl font-serif text-xl italic text-muted">{{ $route->translate('subtitle') }}</p>
                            @endif
                        </div>

                        <ol class="relative space-y-4 before:absolute before:top-6 before:bottom-6 before:left-6 before:w-px before:bg-gradient-to-b before:from-camel before:via-line before:to-transparent">
                            @foreach ($stages as $stage)
                                <li data-reveal>
                                    <a href="{{ route('stages.show', $stage) }}" class="group relative flex items-start gap-5">
                                        <span class="relative z-10 flex size-12 shrink-0 items-center justify-center rounded-full border border-camel bg-paper font-display text-sm text-camel-strong transition-colors group-hover:bg-camel group-hover:text-surface">{{ roman($loop->iteration) }}</span>
                                        <span class="flex flex-1 flex-col gap-1 border border-line bg-surface px-5 py-4 transition-[border-color,transform] group-hover:translate-x-1 group-hover:border-camel/70 sm:flex-row sm:items-center sm:gap-6">
                                            <span class="flex-1">
                                                <span class="block font-serif text-2xl font-light transition-colors group-hover:text-camel-strong">{{ $stage->translate('title') }}</span>
                                                @if ($stage->translate('subtitle'))
                                                    <span class="mt-1 block font-serif text-base italic text-muted">{{ $stage->translate('subtitle') }}</span>
                                                @endif
                                            </span>
                                            <span class="flex shrink-0 items-center gap-3 text-[0.6rem] uppercase tracking-[0.18em] text-muted">
                                                @if ($stage->translate('catechism_part'))
                                                    <span class="hidden xl:inline">{{ $stage->translate('catechism_part') }}</span>
                                                @endif
                                                <span class="border border-line px-2 py-1">{{ $stage->topics_count }} {{ ui('stage.topics') }}</span>
                                            </span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ol>

                        @if ($route->translate('cta_label') && $route->cta_url)
                            <div class="mt-10 pl-[4.25rem]">
                                <a href="{{ url($route->cta_url) }}" class="btn-luxe">{{ $route->translate('cta_label') }}</a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- Latest from the journal, with the quote beside it --}}
    @if ($reflections->isNotEmpty() || $quote)
        <section class="mx-auto mt-24 max-w-7xl px-6 lg:mt-32 lg:px-10">
            <div class="grid gap-10 lg:grid-cols-3">
                @if ($reflections->isNotEmpty())
                    <div @class(['lg:col-span-2' => $quote, 'lg:col-span-3' => ! $quote])>
                        <div class="mb-8 flex flex-wrap items-end justify-between gap-4" data-reveal>
                            <div>
                                <p class="eyebrow mb-4">{{ ui('journal.title') }}</p>
                                <h2 class="display text-3xl md:text-4xl">{{ ui('today.latest') }}</h2>
                            </div>
                            <a href="{{ route('journal.index') }}" class="link-luxe">{{ ui('today.journal_cta') }} →</a>
                        </div>
                        <ul class="divide-y divide-line border-y border-line">
                            @foreach ($reflections as $reflection)
                                <li data-reveal>
                                    <a href="{{ route('journal.show', $reflection) }}" class="group grid gap-2 py-6 sm:grid-cols-[9rem_1fr_auto] sm:items-baseline sm:gap-6">
                                        <span class="eyebrow">{{ $reflection->date()?->isoFormat('ll') }}@unless ($reflection->is_published) · {{ ui('journal.private') }}@endunless</span>
                                        <span>
                                            <span class="block font-serif text-2xl font-light transition-colors group-hover:text-camel-strong">{{ $reflection->label() }}</span>
                                            @if ($reflection->translate('excerpt'))
                                                <span class="mt-2 block font-serif text-lg italic text-muted">{{ $reflection->translate('excerpt') }}</span>
                                            @endif
                                        </span>
                                        <x-site.icon name="arrow" class="hidden size-5 text-camel transition-transform group-hover:translate-x-1 sm:block" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($quote)
                    <figure @class(['frame-gilt arch flex flex-col items-center justify-center px-8 pt-20 pb-12 text-center', 'mx-auto w-full max-w-3xl lg:col-span-3' => $reflections->isEmpty()]) data-reveal>
                        <x-site.cross class="h-10 w-auto text-camel" />
                        <blockquote class="mt-8 font-serif text-2xl font-light italic leading-snug md:text-3xl">“{{ $quote->translate('body') }}”</blockquote>
                        @if ($quote->translate('title'))
                            <figcaption class="eyebrow mt-8">{{ $quote->translate('title') }}</figcaption>
                        @endif
                    </figure>
                @endif
            </div>
        </section>
    @endif

    {{-- Graph teaser --}}
    @if ($graph)
        <section class="mt-24 bg-deep text-on-deep lg:mt-32">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 md:grid-cols-2 lg:px-10 lg:py-24">
                <div data-reveal>
                    @if ($graph->translate('eyebrow'))
                        <p class="mb-6 font-display text-[0.7rem] uppercase tracking-luxe text-[#d4af62]">{{ $graph->translate('eyebrow') }}</p>
                    @endif
                    <h2 class="font-display text-4xl leading-tight tracking-[0.05em] md:text-5xl">{{ $graph->translate('title') }}</h2>
                    <p class="mt-8 max-w-md font-serif text-xl font-light leading-relaxed text-on-deep/75">{{ $graph->translate('body') }}</p>
                    @if ($graph->translate('cta_label') && $graph->cta_url)
                        <a href="{{ url($graph->cta_url) }}" class="mt-10 inline-flex items-center gap-3 border border-[#d4af62] px-8 py-3.5 font-display text-[0.72rem] uppercase tracking-luxe text-[#d4af62] transition-colors duration-500 hover:bg-[#d4af62] hover:text-deep">{{ $graph->translate('cta_label') }}</a>
                    @endif
                </div>
                <div class="mx-auto aspect-square w-full max-w-md" data-reveal>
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
        <section class="mx-auto mt-24 max-w-4xl px-6 lg:mt-32" data-reveal>
            <div class="frame-gilt px-8 py-16 text-center md:px-16">
                <x-site.ornament class="mb-8" />
                @if ($cta->translate('eyebrow'))
                    <p class="eyebrow mb-5">{{ $cta->translate('eyebrow') }}</p>
                @endif
                <h2 class="display text-3xl md:text-5xl">{{ $cta->translate('title') }}</h2>
                @if ($cta->translate('body'))
                    <p class="mx-auto mt-6 max-w-xl font-serif text-xl font-light text-muted">{{ $cta->translate('body') }}</p>
                @endif
                @if ($cta->translate('cta_label') && $cta->cta_url)
                    <a href="{{ url($cta->cta_url) }}" class="btn-luxe-solid mt-10">{{ $cta->translate('cta_label') }}</a>
                @endif
            </div>
        </section>
    @endif
</x-layouts::site>
