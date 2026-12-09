<x-layouts::site :title="ui('calendar.title')">
    @php
        $current = $season['season'];
        $isToday = $selected->isSameDay($today);
        $prev = $month->copy()->subMonth();
        $next = $month->copy()->addMonth();
        $weekdays = collect(range(0, 6))->map(fn ($i) => $weeks[0][$i]->date->isoFormat('dd'));
    @endphp

    <x-site.page-header :eyebrow="ui('calendar.eyebrow')" :title="ui('calendar.title')" :subtitle="ui('calendar.subtitle')" />

    {{-- The whole liturgical year as a strip, with a marker on the selected day. --}}
    <section class="border-b border-line bg-sand/30">
        <div class="mx-auto max-w-6xl px-6 py-10">
            <div class="flex flex-wrap items-baseline justify-between gap-3">
                <p class="eyebrow">{{ ui('calendar.year_label', ['year' => $day->liturgicalYear - 1 .'–'.$day->liturgicalYear]) }}</p>
                <p class="font-serif italic text-muted">{{ $day->cycleLabel() }}</p>
            </div>
            <div class="relative mt-5 flex h-4 w-full overflow-hidden border border-line" role="img" aria-label="{{ ui('calendar.year_strip') }}">
                @foreach ($segments as $segment)
                    <a href="{{ route('calendar.index', ['mes' => $segment['start']->format('Y-m'), 'dia' => $segment['start']->toDateString()]) }}"
                        class="block h-full transition-opacity hover:opacity-80"
                        style="width: {{ $segment['percent'] }}%; background: {{ $segment['season']->hex() }}"
                        title="{{ $segment['season']->label() }} · {{ $segment['start']->isoFormat('ll') }} – {{ $segment['end']->isoFormat('ll') }}"></a>
                @endforeach
            </div>
            @php
                $yearStart = $segments[0]['start'];
                $yearEnd = end($segments)['end'];
                $marker = round(($yearStart->diffInDays($selected)) / max(1, $yearStart->diffInDays($yearEnd)) * 100, 2);
            @endphp
            <div class="relative h-5">
                <span class="absolute top-0 -translate-x-1/2 text-xs text-camel-strong" style="left: {{ $marker }}%" aria-hidden="true">▲</span>
            </div>
            <ul class="mt-1 flex flex-wrap gap-x-6 gap-y-2 text-[0.6rem] uppercase tracking-[0.2em] text-muted">
                @foreach (collect($segments)->unique(fn ($s) => $s['season']->value) as $segment)
                    <li class="flex items-center gap-2"><span class="size-2.5 border border-line" style="background: {{ $segment['season']->hex() }}"></span>{{ $segment['season']->label() }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-16">
        <div class="grid gap-12 lg:grid-cols-12">
            {{-- Month grid --}}
            <div class="lg:col-span-7">
                <div class="flex items-center justify-between gap-4">
                    <a href="{{ route('calendar.index', ['mes' => $prev->format('Y-m')]) }}" class="link-luxe" rel="prev">← <span class="sr-only md:not-sr-only">{{ $prev->isoFormat('MMMM') }}</span></a>
                    <h2 class="text-center font-display text-2xl capitalize tracking-[0.05em]">{{ $month->isoFormat('MMMM YYYY') }}</h2>
                    <a href="{{ route('calendar.index', ['mes' => $next->format('Y-m')]) }}" class="link-luxe" rel="next"><span class="sr-only md:not-sr-only">{{ $next->isoFormat('MMMM') }}</span> →</a>
                </div>
                @unless ($today->isSameMonth($month) && $isToday)
                    <p class="mt-3 text-center"><a href="{{ route('calendar.index') }}" class="text-[0.62rem] uppercase tracking-[0.22em] text-camel-strong hover:underline">{{ ui('calendar.go_today') }}</a></p>
                @endunless

                <div class="mt-8 grid grid-cols-7 border-l border-t border-line text-center">
                    @foreach ($weekdays as $weekday)
                        <div class="border-b border-r border-line bg-sand/40 py-2 text-[0.6rem] uppercase tracking-[0.2em] text-muted">{{ $weekday }}</div>
                    @endforeach
                    @foreach ($weeks as $week)
                        @foreach ($week as $cell)
                            @php
                                $inMonth = $cell->date->isSameMonth($month);
                                $saintsCount = $inMonth ? ($monthSaints[$cell->date->day] ?? 0) : 0;
                            @endphp
                            <a href="{{ route('calendar.index', ['mes' => $cell->date->format('Y-m'), 'dia' => $cell->date->toDateString()]) }}"
                                @class([
                                    'relative flex min-h-16 flex-col items-center gap-1 border-b border-r border-line px-1 py-2 transition-colors hover:bg-sand/60 md:min-h-20',
                                    'opacity-35' => ! $inMonth,
                                    'bg-camel/10 ring-1 ring-inset ring-camel' => $cell->date->isSameDay($selected),
                                ])
                                title="{{ $cell->label() }}"
                                @if ($cell->date->isSameDay($today)) aria-current="date" @endif>
                                <span @class([
                                    'font-serif text-lg leading-none',
                                    'font-semibold text-crimson' => $cell->isSunday() || $cell->rank === 'solemnity',
                                    'underline decoration-camel decoration-2 underline-offset-4' => $cell->date->isSameDay($today),
                                ])>{{ $cell->date->day }}</span>
                                <span class="size-2.5 rounded-full border border-line/80" style="background: {{ $cell->hex() }}" aria-hidden="true"></span>
                                @if ($cell->celebration)
                                    <span class="hidden text-[0.625rem] leading-tight text-muted md:line-clamp-2">{{ $cell->celebrationLabel() }}</span>
                                @elseif ($saintsCount)
                                    <span class="text-[0.6rem] text-camel-strong" aria-hidden="true">✦</span>
                                @endif
                            </a>
                        @endforeach
                    @endforeach
                </div>
                <p class="mt-4 font-serif text-sm italic text-muted">{{ ui('calendar.grid_help') }}</p>
            </div>

            {{-- Selected day --}}
            <div class="lg:col-span-5">
                <div class="frame-gilt p-8">
                    <div class="flex items-start gap-5">
                        <span class="mt-1 size-14 shrink-0 rounded-full border-4 border-surface shadow-[0_0_0_1px_var(--af-accent)]" style="background: {{ $day->hex() }}" aria-hidden="true"></span>
                        <div>
                            <p class="eyebrow">{{ $isToday ? ui('calendar.today').' · ' : '' }}{{ $selected->isoFormat('dddd, LL') }}</p>
                            <h2 class="mt-3 font-serif text-3xl font-light leading-tight">{{ $day->label() }}</h2>
                            @if ($day->celebration)
                                <p class="mt-2 font-serif italic text-muted">{{ $day->ordinaryLabel() }}</p>
                            @endif
                        </div>
                    </div>

                    <dl class="mt-8 grid grid-cols-2 gap-x-6 gap-y-5 border-t border-line pt-6 text-sm">
                        <div>
                            <dt class="text-[0.6rem] uppercase tracking-[0.22em] text-muted">{{ ui('calendar.season') }}</dt>
                            <dd class="mt-1 font-serif text-lg">{{ $current->label() }}</dd>
                        </div>
                        <div>
                            <dt class="text-[0.6rem] uppercase tracking-[0.22em] text-muted">{{ ui('today.color') }}</dt>
                            <dd class="mt-1 font-serif text-lg">{{ $day->colorName() }}</dd>
                        </div>
                        @if ($day->rankLabel())
                            <div>
                                <dt class="text-[0.6rem] uppercase tracking-[0.22em] text-muted">{{ ui('calendar.rank') }}</dt>
                                <dd class="mt-1 font-serif text-lg">{{ $day->rankLabel() }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-[0.6rem] uppercase tracking-[0.22em] text-muted">{{ ui('calendar.cycle') }}</dt>
                            <dd class="mt-1 font-serif text-lg">{{ $day->cycleLabel() }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <p class="text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ ui('calendar.progress') }} · {{ $seasonProgress }} % · {{ ui('calendar.until', ['date' => $season['end']->isoFormat('LL')]) }}</p>
                        <div class="mt-2 h-px bg-line"><div class="h-px bg-camel" style="width: {{ $seasonProgress }}%"></div></div>
                    </div>

                    @if ($daySaints->isNotEmpty())
                        <p class="mt-6 font-serif text-xl">
                            {{ $isToday ? ui('calendar.saint_today') : ui('calendar.saint_day') }}
                            @foreach ($daySaints as $item)
                                <a href="{{ route('saints.show', $item['saint']) }}" class="text-camel-strong underline decoration-camel/40 underline-offset-4">{{ $item['unlocked'] ? $item['saint']->label() : ui('saints.hidden_name') }}</a>@if (! $loop->last), @endif
                            @endforeach
                        </p>
                    @endif

                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3">
                        @if ($isToday)
                            <a href="{{ ui('today.readings_url') }}" target="_blank" rel="noopener" class="link-luxe">{{ ui('today.readings') }} ↗</a>
                        @endif
                        <a href="{{ route('prayer.lectio') }}" class="link-luxe">{{ ui('prayer.lectio.title') }} →</a>
                    </div>
                </div>

                <div class="mt-12">
                    <p class="eyebrow mb-4">{{ ui('calendar.upcoming') }}</p>
                    <ol class="divide-y divide-line border-y border-line">
                        @foreach ($celebrations as $item)
                            <li>
                                <a href="{{ route('calendar.index', ['mes' => $item['date']->format('Y-m'), 'dia' => $item['date']->toDateString()]) }}" class="group flex items-baseline justify-between gap-6 py-3">
                                    <span class="font-serif text-lg transition-colors group-hover:text-camel-strong">{{ ui('calendar.celebrations.'.$item['key']) }}</span>
                                    <time datetime="{{ $item['date']->toDateString() }}" class="shrink-0 text-xs uppercase tracking-wider text-muted">{{ $item['date']->isoFormat('ll') }}</time>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </div>

                @if ($saints->isNotEmpty())
                    <div class="mt-12">
                        <p class="eyebrow mb-4">{{ ui('calendar.saints') }}</p>
                        <ol class="divide-y divide-line border-y border-line">
                            @foreach ($saints as $item)
                                <li>
                                    <a href="{{ route('saints.show', $item['saint']) }}" class="group flex items-baseline justify-between gap-6 py-3">
                                        <span class="font-serif text-lg transition-colors group-hover:text-camel-strong">{{ $item['unlocked'] ? $item['saint']->label() : ui('saints.hidden_name') }}</span>
                                        <time datetime="{{ $item['date']->toDateString() }}" class="shrink-0 text-xs uppercase tracking-wider text-muted">{{ $item['date']->isoFormat('ll') }}</time>
                                    </a>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif
            </div>
        </div>

        <p class="mt-16 text-center font-serif text-sm italic text-muted">{{ ui('calendar.note') }}</p>
    </section>
</x-layouts::site>
