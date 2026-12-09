<x-layouts::site :title="ui('prayer.rosary.title')">
    @vite('resources/js/rosary.js')

    <x-site.page-header :eyebrow="ui('prayer.title')" :title="ui('prayer.rosary.title')" :subtitle="ui('prayer.rosary.subtitle')" />

    <div class="mx-auto max-w-7xl px-6 py-16 lg:px-10">
        <p class="mx-auto max-w-3xl text-center font-serif text-xl leading-relaxed text-muted">{{ $content['intro'] }}</p>

        <div class="mt-14 grid gap-6 lg:grid-cols-[minmax(0,1fr)_26rem]" data-rosary>
            @php
                $payload = [
                'model' => model_asset('rosary.glb'),
                'content' => $content,
                'prayers' => $prayers,
                'todaySet' => $todaySet,
                'ui' => [
                    'progress' => ui('prayer.rosary.progress'),
                    'select' => ui('prayer.rosary.select'),
                    'webgl' => ui('prayer.rosary.webgl'),
                ],
            ];
            @endphp
            <script type="application/json" data-rosary-data>@json($payload)</script>

            {{-- 3D viewport --}}
            <div class="relative h-[68vh] min-h-[480px] overflow-hidden border border-line bg-deep" style="background: radial-gradient(ellipse at 50% 35%, #2a3658 0%, #121a30 55%, #080c17 100%)">
                <canvas data-rosary-canvas class="block size-full touch-none" aria-label="{{ ui('prayer.rosary.title') }}"></canvas>
                <p data-rosary-loading class="absolute inset-0 flex items-center justify-center font-serif text-lg italic text-on-deep/80">{{ ui('prayer.rosary.loading') }}</p>
                <div class="pointer-events-none absolute inset-x-0 top-0 flex items-start justify-between gap-4 p-4">
                    <p class="max-w-xs font-display text-[0.625rem] uppercase tracking-[0.2em] text-on-deep/60">{{ ui('prayer.rosary.hint') }}</p>
                    <div class="pointer-events-auto flex gap-2">
                        <button type="button" data-rosary-autorotate aria-pressed="true" class="seg-btn !border-on-deep/30 !bg-transparent !text-on-deep/80 aria-pressed:!bg-camel aria-pressed:!text-deep">{{ ui('prayer.rosary.autorotate') }}</button>
                        <button type="button" data-rosary-reset class="seg-btn !border-on-deep/30 !bg-transparent !text-on-deep/80">{{ ui('prayer.rosary.reset') }}</button>
                    </div>
                </div>
            </div>

            {{-- Side panel --}}
            <aside class="flex flex-col gap-5">
                <div>
                    <p class="devotion-label">{{ ui('prayer.rosary.mysteries') }}</p>
                    <div class="mt-3 grid grid-cols-2 gap-2">
                        @foreach ($content['sets'] as $key => $set)
                            <button type="button" class="seg-btn text-left" data-rosary-set="{{ $key }}" aria-pressed="{{ $key === $todaySet ? 'true' : 'false' }}">
                                {{ $set['title'] }}
                                @if ($key === $todaySet)
                                    <span class="ml-1 opacity-80">· {{ ui('prayer.rosary.today') }}</span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="border border-line bg-surface p-4">
                    <p class="devotion-label">{{ ui('prayer.rosary.pray') }}</p>
                    <div class="mt-3 flex items-center justify-between gap-3">
                        <button type="button" class="seg-btn" data-rosary-prev>← {{ ui('prayer.rosary.prev') }}</button>
                        <span data-rosary-progress class="font-serif text-sm italic text-muted"></span>
                        <button type="button" class="seg-btn" data-rosary-next>{{ ui('prayer.rosary.next') }} →</button>
                    </div>
                    <div class="mt-3 h-1 bg-sand"><div data-rosary-bar class="h-full bg-camel transition-all duration-500" style="width: 0"></div></div>
                </div>

                <article data-rosary-info class="max-h-[60vh] min-h-64 overflow-y-auto border border-line bg-surface p-6" aria-live="polite">
                    <p class="font-serif text-lg italic text-muted">{{ ui('prayer.rosary.select') }}</p>
                </article>
            </aside>
        </div>

        {{-- How to pray --}}
        <section class="mx-auto mt-24 max-w-3xl">
            <p class="eyebrow text-center">{{ $content['how']['title'] }}</p>
            <ol class="mt-8 space-y-5">
                @foreach ($content['how']['steps'] as $step)
                    <li class="flex gap-5 font-serif text-lg leading-relaxed">
                        <span class="w-8 shrink-0 font-display text-sm text-camel-strong">{{ roman($loop->iteration) }}</span>
                        <span>{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Why it matters --}}
        <section class="mt-24">
            <p class="eyebrow text-center">{{ $content['why']['title'] }}</p>
            <div class="mt-10 grid gap-px border border-line bg-line md:grid-cols-2 lg:grid-cols-3">
                @foreach ($content['why']['items'] as $item)
                    <div class="bg-surface p-8" data-reveal>
                        <span class="font-display text-sm text-camel-strong">{{ roman($loop->iteration) }}</span>
                        <h2 class="mt-3 font-serif text-2xl">{{ $item['title'] }}</h2>
                        <p class="mt-3 font-serif leading-relaxed text-muted">{{ $item['body'] }}</p>
                        <p class="mt-4 font-display text-[0.6rem] uppercase tracking-[0.2em] text-camel-strong">{!! $item['ref_html'] !!}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- The four sets of mysteries --}}
        <section class="mt-24">
            <p class="eyebrow text-center">{{ $content['days']['title'] }}</p>
            <p class="mx-auto mt-6 max-w-2xl text-center font-serif text-lg text-muted">{{ $content['days']['body'] }} <span class="italic">({!! $content['days']['ref_html'] !!})</span></p>
            <div class="mt-10 grid gap-6 md:grid-cols-2">
                @foreach ($content['sets'] as $key => $set)
                    <details class="group border border-line bg-surface p-6" @if ($key === $todaySet) open @endif>
                        <summary class="flex cursor-pointer list-none items-baseline justify-between gap-4">
                            <span>
                                <span class="block font-serif text-2xl">{{ $set['title'] }}</span>
                                <span class="mt-1 block font-serif italic text-muted">{{ $set['theme'] }}</span>
                            </span>
                            <span class="devotion-label shrink-0">{{ $set['days'] }}</span>
                        </summary>
                        <ol class="mt-6 space-y-4">
                            @foreach ($set['mysteries'] as $mystery)
                                <li class="border-l-2 border-camel/40 pl-4">
                                    <p class="font-serif text-lg"><span class="font-display text-xs text-camel-strong">{{ roman($loop->iteration) }}.</span> {{ $mystery['title'] }} <span class="text-sm italic text-muted">({!! $mystery['ref_html'] !!})</span></p>
                                    <p class="mt-1 font-serif leading-relaxed text-muted">{{ $mystery['body'] }}</p>
                                    <p class="mt-1 font-serif text-sm italic">{{ $content['labels']['fruit'] }}: {{ $mystery['fruit'] }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </details>
                @endforeach
            </div>
        </section>

        {{-- History --}}
        <section class="mx-auto mt-24 max-w-3xl border border-line bg-sand/40 p-10">
            <p class="eyebrow">{{ $content['history']['title'] }}</p>
            <p class="mt-4 font-serif text-lg leading-relaxed">{{ $content['history']['body'] }}</p>
        </section>

        <p class="mt-16 text-center">
            <a href="{{ route('prayer.cross') }}" class="link-luxe">{{ ui('prayer.cross.title') }}</a>
            <span class="mx-4 text-camel">✠</span>
            <a href="{{ route('prayer.mass') }}" class="link-luxe">{{ ui('prayer.mass.title') }}</a>
        </p>
    </div>
</x-layouts::site>
