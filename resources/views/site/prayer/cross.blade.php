<x-layouts::site :title="ui('prayer.cross.title')">
    @vite('resources/js/cross.js')

    <x-site.page-header :eyebrow="ui('prayer.title')" :title="ui('prayer.cross.title')" :subtitle="ui('prayer.cross.subtitle')" />

    <div class="mx-auto max-w-6xl px-6 py-16">
        <p class="mx-auto max-w-3xl text-center font-serif text-xl leading-relaxed text-muted">{{ $content['intro'] }}</p>

        <div class="mt-14" data-cross style="--af-skin: color-mix(in oklab, var(--af-accent) 12%, var(--af-sand))">
            @php($payload = ['forms' => $content['forms'], 'points' => $content['points']])
            <script type="application/json" data-cross-data>@json($payload)</script>

            <div class="flex flex-wrap justify-center gap-2" role="tablist">
                @foreach ($content['forms'] as $key => $form)
                    <button type="button" class="seg-btn" role="tab" data-cross-form="{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $form['title'] }}</button>
                @endforeach
            </div>

            <div class="mt-8 grid gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
                {{-- Animated figure --}}
                <div class="relative border border-line bg-surface lg:sticky lg:top-24 lg:self-start" style="background: radial-gradient(ellipse at 50% 30%, color-mix(in oklab, var(--af-accent) 14%, transparent), transparent 70%)">
                    <svg data-cross-svg viewBox="0 0 400 480" class="mx-auto block w-full max-w-md" role="img" aria-label="{{ ui('prayer.cross.title') }}">
                        <defs>
                            <linearGradient id="cross-body" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="color-mix(in oklab, var(--af-accent) 22%, var(--af-sand))" />
                                <stop offset="1" stop-color="color-mix(in oklab, var(--af-accent) 38%, var(--af-sand))" />
                            </linearGradient>
                            <filter id="cross-glow" x="-50%" y="-50%" width="200%" height="200%">
                                <feGaussianBlur stdDeviation="5" />
                            </filter>
                        </defs>
                        <g class="cross-figure">
                            {{-- Bust: robe, soft folds and the arms resting along the body --}}
                            <path d="M200 176 c-34 0 -52 10 -58 18 c-38 6 -82 22 -92 66 c-10 46 -14 150 -14 220 h328 c0 -70 -4 -174 -14 -220 c-10 -44 -54 -60 -92 -66 c-6 -8 -24 -18 -58 -18z" fill="url(#cross-body)" stroke="var(--af-muted)" stroke-opacity="0.45" stroke-width="1.5" />
                            <g fill="none" stroke="var(--af-muted)" stroke-linecap="round" stroke-opacity="0.22" stroke-width="1.5">
                                <path d="M96 262 c-8 50 -10 140 -8 218 M304 262 c8 50 10 140 8 218" />
                                <path d="M160 300 c-6 60 -4 120 2 180 M240 300 c6 60 4 120 -2 180 M200 330 v150" stroke-opacity="0.14" />
                            </g>
                            {{-- Neckline of the robe --}}
                            <path d="M168 190 q32 46 64 0" fill="color-mix(in oklab, var(--af-accent) 10%, var(--af-sand))" stroke="var(--af-muted)" stroke-opacity="0.4" stroke-width="1.5" />
                            <rect x="182" y="148" width="36" height="46" rx="14" fill="color-mix(in oklab, var(--af-accent) 12%, var(--af-sand))" />
                            <path d="M184 186 q16 10 32 0" fill="none" stroke="var(--af-muted)" stroke-opacity="0.25" stroke-width="1.2" />
                            {{-- Head, which bows a little as the hand comes near --}}
                            <g data-cross-head>
                                <ellipse cx="151" cy="114" rx="7" ry="12" fill="color-mix(in oklab, var(--af-accent) 16%, var(--af-sand))" stroke="var(--af-muted)" stroke-opacity="0.4" stroke-width="1.2" />
                                <ellipse cx="249" cy="114" rx="7" ry="12" fill="color-mix(in oklab, var(--af-accent) 16%, var(--af-sand))" stroke="var(--af-muted)" stroke-opacity="0.4" stroke-width="1.2" />
                                <ellipse cx="200" cy="110" rx="48" ry="58" fill="color-mix(in oklab, var(--af-accent) 12%, var(--af-sand))" stroke="var(--af-muted)" stroke-opacity="0.45" stroke-width="1.5" />
                                <path d="M153 104 c-4 -44 18 -62 47 -62 c29 0 51 18 47 62 c-6 -20 -20 -34 -47 -36 c-27 2 -41 16 -47 36z" fill="color-mix(in oklab, var(--af-muted) 55%, var(--af-sand))" opacity="0.75" />
                                {{-- Face: brows, closed eyes in prayer, nose and a quiet mouth --}}
                                <g fill="none" stroke="var(--af-muted)" stroke-linecap="round">
                                    <path d="M174 92 q10 -5 19 -1 M207 91 q9 -4 19 1" stroke-width="1.6" stroke-opacity="0.6" />
                                    <path d="M176 106 q8 5 16 0 M208 106 q8 5 16 0" stroke-width="2" />
                                    <path d="M201 112 q3 12 -3 17" stroke-width="1.4" stroke-opacity="0.5" />
                                    <path data-cross-mouth d="M191 141 q9 5 18 0" stroke-width="2" />
                                </g>
                                <ellipse cx="178" cy="126" rx="7" ry="4" fill="var(--af-accent)" opacity="0.12" />
                                <ellipse cx="222" cy="126" rx="7" ry="4" fill="var(--af-accent)" opacity="0.12" />
                            </g>
                            {{-- Holy water font (shown only for that form), with a ripple when the fingers dip --}}
                            <g data-cross-font class="hidden">
                                <rect x="292" y="418" width="16" height="44" fill="color-mix(in oklab, var(--af-muted) 30%, var(--af-line))" />
                                <rect x="276" y="458" width="48" height="10" rx="2" fill="color-mix(in oklab, var(--af-muted) 30%, var(--af-line))" />
                                <path d="M300 422 q42 0 54 -28 h-108 q12 28 54 28z" fill="var(--af-line)" stroke="var(--af-accent)" stroke-width="1.5" />
                                <ellipse cx="300" cy="394" rx="54" ry="8" fill="color-mix(in oklab, #6ea8d8 55%, var(--af-surface))" stroke="var(--af-accent)" stroke-width="1.5" />
                                <ellipse data-cross-ripple cx="300" cy="394" rx="4" ry="1" fill="none" stroke="var(--af-surface)" stroke-width="1.5" opacity="0" />
                            </g>
                            {{-- Target points --}}
                            <g data-cross-targets></g>
                            {{-- Traced cross: a soft glow under a bright core --}}
                            <g data-cross-trail fill="none" stroke-linecap="round"></g>
                            {{-- Arm (shoulder, elbow, wrist), sleeve cuff and hand --}}
                            <path data-cross-arm d="" fill="none" stroke="var(--af-muted)" stroke-opacity="0.5" stroke-width="31" stroke-linecap="round" stroke-linejoin="round" />
                            <path data-cross-sleeve d="" fill="none" stroke="color-mix(in oklab, var(--af-accent) 30%, var(--af-sand))" stroke-width="28" stroke-linecap="round" stroke-linejoin="round" />
                            <path data-cross-crease d="" fill="none" stroke="var(--af-muted)" stroke-opacity="0.25" stroke-width="1.5" stroke-linecap="round" />
                            <line data-cross-wrist-edge stroke="var(--af-muted)" stroke-width="24" stroke-linecap="round" />
                            <line data-cross-wrist stroke="var(--af-skin)" stroke-width="21.5" stroke-linecap="round" />
                            <line data-cross-cuff stroke="var(--af-accent)" stroke-width="5" stroke-linecap="round" />
                            <g data-cross-hand></g>
                        </g>
                    </svg>

                    <div class="flex flex-wrap items-center justify-center gap-3 border-t border-line p-4">
                        <button type="button" class="seg-btn" data-cross-play aria-pressed="true" data-label-play="{{ ui('prayer.cross.play') }}" data-label-pause="{{ ui('prayer.cross.pause') }}">{{ ui('prayer.cross.pause') }}</button>
                        <button type="button" class="seg-btn" data-cross-replay>{{ ui('prayer.cross.replay') }}</button>
                        <button type="button" class="seg-btn" data-cross-slow aria-pressed="false">{{ ui('prayer.cross.speed') }}</button>
                        <button type="button" class="seg-btn" data-cross-mirror aria-pressed="true" title="{{ $content['mirror'] }}">{{ ui('prayer.cross.mirror') }}</button>
                    </div>
                </div>

                {{-- Words and explanation --}}
                <div>
                    <p data-cross-subtitle class="eyebrow"></p>
                    <ol data-cross-steps class="mt-6 space-y-3"></ol>
                    <p data-cross-note class="mt-6 min-h-14 border-l-2 border-camel pl-4 font-serif text-lg italic leading-relaxed"></p>

                    <div class="mt-8 grid gap-6 sm:grid-cols-[11rem_1fr] sm:items-start">
                        <svg data-cross-hand-big viewBox="-50 -48 100 100" class="size-44 justify-self-center rounded-full bg-sand/40 p-2" aria-hidden="true"></svg>
                        <div>
                            <p class="devotion-label">{{ ui('prayer.cross.hand') }}</p>
                            <p data-cross-hand-text class="mt-2 font-serif leading-relaxed"></p>
                            <p class="devotion-label mt-5">{{ ui('prayer.cross.when') }}</p>
                            <p data-cross-when class="mt-2 font-serif leading-relaxed text-muted"></p>
                        </div>
                    </div>
                    <p class="mt-6 font-serif text-sm italic text-muted">{{ $content['mirror'] }}</p>
                </div>
            </div>
        </div>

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

        <div class="mt-20 grid gap-10 md:grid-cols-2">
            <section class="border border-line bg-surface p-8">
                <p class="eyebrow">{{ $content['moments']['title'] }}</p>
                <ul class="mt-6 grid gap-2 font-serif text-lg sm:grid-cols-2">
                    @foreach ($content['moments']['items'] as $moment)
                        <li class="flex gap-3"><span class="text-camel">✠</span><span>{{ $moment }}</span></li>
                    @endforeach
                </ul>
            </section>
            <section class="border border-line bg-sand/40 p-8">
                <p class="eyebrow">{{ $content['mistakes']['title'] }}</p>
                <ul class="mt-6 space-y-3 font-serif text-lg leading-relaxed">
                    @foreach ($content['mistakes']['items'] as $item)
                        <li class="flex gap-3"><span class="font-display text-sm text-camel-strong">{{ roman($loop->iteration) }}</span><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </section>
        </div>

        <p class="mt-16 text-center">
            <a href="{{ route('prayer.rosary') }}" class="link-luxe">{{ ui('prayer.rosary.title') }}</a>
            <span class="mx-4 text-camel">✠</span>
            <a href="{{ route('prayer.mass') }}" class="link-luxe">{{ ui('prayer.mass.title') }}</a>
        </p>
    </div>
</x-layouts::site>
