<x-layouts::site :title="ui('prayer.mass.title')">
    @vite('resources/js/mass.js')

    <x-site.page-header :eyebrow="ui('prayer.title')" :title="ui('prayer.mass.title')" :subtitle="ui('prayer.mass.subtitle')" />

    <div class="mx-auto max-w-[90rem] px-6 py-16 lg:px-10">
        <p class="mx-auto max-w-3xl text-center font-serif text-xl leading-relaxed text-muted">{{ $content['intro'] }}</p>

        <div class="mx-auto mt-12 grid max-w-7xl gap-px border border-line bg-line md:grid-cols-3">
            @foreach ($content['summary']['items'] as $item)
                <div class="bg-surface p-7">
                    <p class="font-serif text-2xl">{{ $item['title'] }}</p>
                    <p class="mt-2 font-serif leading-relaxed text-muted">{{ $item['body'] }}</p>
                    <p class="mt-3 font-display text-[0.625rem] uppercase tracking-[0.2em] text-camel-strong">{!! $item['ref_html'] !!}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-14" data-mass>
            @php
                $payload = ['content' => $content, 'today' => $today, 'colors' => $colors];
            @endphp
            <script type="application/json" data-mass-data>@json($payload)</script>

            {{-- Day controls --}}
            <div class="flex flex-col gap-5 border border-line bg-surface p-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="flex flex-col gap-4">
                    <div>
                        <p class="devotion-label">{{ ui('prayer.mass.day_type') }}</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($content['day_types'] as $key => $type)
                                <button type="button" class="seg-btn" data-mass-type="{{ $key }}" aria-pressed="false" title="{{ $type['body'] }}">{{ $type['title'] }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <p class="devotion-label">{{ ui('prayer.mass.season') }}</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($content['seasons'] as $key => $season)
                                <button type="button" class="seg-btn" data-mass-season="{{ $key }}" aria-pressed="false">{{ $season['title'] }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="flex flex-col items-start gap-3 lg:items-end">
                    <button type="button" class="btn-luxe !px-5 !py-2.5" data-mass-today>{{ ui('prayer.mass.today') }} · {{ $day->label() }}</button>
                    <p class="flex items-center gap-3 font-serif text-sm italic text-muted">
                        {{ ui('prayer.mass.color') }}:
                        <span data-mass-color-swatch class="inline-block size-5 rounded-full border-2 border-surface shadow-[0_0_0_1px_var(--af-accent)]"></span>
                        <span data-mass-color-name class="not-italic"></span>
                    </p>
                </div>
            </div>
            <p data-mass-day-body class="mt-3 font-serif italic text-muted"></p>

            <div class="mt-8 grid gap-8 lg:grid-cols-[16rem_minmax(0,1fr)]">
                {{-- Timeline --}}
                <nav aria-label="{{ ui('prayer.mass.timeline') }}" class="relative max-h-72 overflow-y-auto border border-line bg-surface p-4 lg:sticky lg:top-24 lg:max-h-[calc(100vh-7rem)] lg:border-0 lg:bg-transparent lg:p-0">
                    @foreach ($content['groups'] as $groupKey => $group)
                        <div class="mb-6">
                            <p class="devotion-label">{{ roman($loop->iteration) }} · {{ $group['title'] }}</p>
                            <ol class="mt-2 space-y-1">
                                @foreach ($content['steps'] as $stepKey => $step)
                                    @continue($step['group'] !== $groupKey)
                                    <li>
                                        <button type="button" data-mass-step="{{ $stepKey }}" class="group flex w-full items-baseline gap-2 border-l-2 border-line py-1.5 pl-3 text-left font-serif text-base leading-snug transition-colors hover:border-camel aria-pressed:border-camel aria-pressed:bg-sand/60" aria-pressed="false">
                                            <span data-mass-step-title class="flex-1">{{ $step['title'] }}</span>
                                            <span data-mass-step-flag class="shrink-0 font-display text-[0.625rem] uppercase tracking-[0.14em] text-muted"></span>
                                        </button>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endforeach
                </nav>

                <div class="grid gap-8 xl:grid-cols-[minmax(0,30rem)_minmax(0,1fr)]">
                    {{-- Church plan --}}
                    <figure class="xl:sticky xl:top-24 xl:self-start">
                        <div class="border border-line bg-surface p-3">
                            <svg viewBox="0 0 420 660" class="mass-map block w-full" role="img" aria-label="{{ ui('prayer.mass.map') }}" data-mass-map>
                                <defs>
                                    <radialGradient id="mass-lamp">
                                        <stop offset="0" stop-color="#e0533a" stop-opacity="0.55" />
                                        <stop offset="1" stop-color="#e0533a" stop-opacity="0" />
                                    </radialGradient>
                                    <radialGradient id="mass-flame">
                                        <stop offset="0" stop-color="#f5c45a" stop-opacity="0.9" />
                                        <stop offset="1" stop-color="#f5c45a" stop-opacity="0" />
                                    </radialGradient>
                                </defs>
                                {{-- Walls (drawn double, like an architect's plan) and the apse --}}
                                <path d="M40 646 V232 H70 V150 A140 140 0 0 1 350 150 V232 H380 V646 Z" fill="var(--af-paper, var(--af-bg))" />
                                <path d="M70 232 V150 A140 140 0 0 1 350 150 V232 Z" fill="var(--af-sand)" />
                                <path d="M40 646 V232 H70 V150 A140 140 0 0 1 350 150 V232 H380 V646 Z" fill="none" stroke="var(--af-muted)" stroke-width="8" stroke-linejoin="round" />
                                <path d="M40 646 V232 H70 V150 A140 140 0 0 1 350 150 V232 H380 V646 Z" fill="none" stroke="var(--af-surface)" stroke-width="4" stroke-linejoin="round" />
                                {{-- Steps up to the presbytery and the central aisle --}}
                                <rect x="196" y="246" width="28" height="386" fill="color-mix(in oklab, #9e2b30 14%, transparent)" />
                                <path d="M140 232 H280 M146 239 H274" stroke="var(--af-muted)" stroke-opacity="0.45" stroke-width="1.2" />
                                <line x1="70" y1="232" x2="350" y2="232" stroke="var(--af-accent)" stroke-width="2" />
                                <text x="276" y="224" text-anchor="middle" class="label fill-muted font-display" font-size="9" letter-spacing="3">{{ mb_strtoupper(ui('prayer.mass.presbytery')) }}</text>

                                {{-- Nave with pews, kneelers and the columns along the walls --}}
                                <g data-place="nave">
                                    <rect class="shape" x="44" y="236" width="332" height="370" fill="transparent" stroke="transparent" stroke-width="2" />
                                    @for ($y = 254; $y <= 580; $y += 22)
                                        <rect x="62" y="{{ $y }}" width="120" height="9" rx="2" fill="var(--af-line)" />
                                        <line x1="66" y1="{{ $y + 13 }}" x2="178" y2="{{ $y + 13 }}" stroke="var(--af-line)" stroke-width="1.5" />
                                        @if ($y >= 318)
                                            <rect x="238" y="{{ $y }}" width="120" height="9" rx="2" fill="var(--af-line)" />
                                            <line x1="242" y1="{{ $y + 13 }}" x2="354" y2="{{ $y + 13 }}" stroke="var(--af-line)" stroke-width="1.5" />
                                        @endif
                                    @endfor
                                    @foreach ([280, 380, 480, 580] as $y)
                                        <rect x="46" y="{{ $y }}" width="10" height="10" fill="var(--af-muted)" opacity="0.55" />
                                        <rect x="364" y="{{ $y }}" width="10" height="10" fill="var(--af-muted)" opacity="0.55" />
                                    @endforeach
                                </g>

                                @php
                                    $placeShapes = [
                                        'tabernacle' => '<circle cx="146" cy="100" r="14" fill="url(#mass-lamp)" class="mass-lamp"/><rect class="shape" x="104" y="96" width="32" height="26" rx="3" fill="color-mix(in oklab, var(--af-accent) 22%, var(--af-surface))" stroke="var(--af-accent)" stroke-width="2"/><path d="M120 100 v18 M115 105 h10" stroke="var(--af-accent)" stroke-width="1.5"/><circle cx="146" cy="100" r="4" fill="#b0262c"/>',
                                        'altar' => '<rect class="shape" x="160" y="112" width="100" height="38" rx="2" fill="var(--af-surface)" stroke="var(--af-ink)" stroke-width="2"/><rect x="161" y="142" width="98" height="7" fill="var(--mass-color, var(--af-accent))" opacity="0.85"/><circle cx="172" cy="118" r="7" fill="url(#mass-flame)" class="mass-flame"/><circle cx="248" cy="118" r="7" fill="url(#mass-flame)" class="mass-flame"/><circle cx="172" cy="118" r="2.2" fill="var(--af-accent)"/><circle cx="248" cy="118" r="2.2" fill="var(--af-accent)"/>',
                                        'ambo' => '<path class="shape" d="M98 168 H126 L122 194 H102 Z" fill="var(--af-surface)" stroke="var(--af-ink)" stroke-width="2" stroke-linejoin="round"/><path d="M104 174 h16 v7 h-16 z M112 174 v7" fill="none" stroke="var(--af-accent)" stroke-width="1.2"/>',
                                        'chair' => '<rect x="174" y="70" width="11" height="11" rx="2" fill="var(--af-line)"/><rect x="235" y="70" width="11" height="11" rx="2" fill="var(--af-line)"/><rect class="shape" x="194" y="60" width="32" height="28" rx="6" fill="var(--af-surface)" stroke="var(--af-ink)" stroke-width="2"/><rect x="196" y="56" width="28" height="7" rx="3" fill="var(--af-accent)"/><path d="M200 84 h20" stroke="var(--af-line)" stroke-width="2"/>',
                                        'credence' => '<rect class="shape" x="304" y="176" width="38" height="16" rx="2" fill="var(--af-surface)" stroke="var(--af-ink)" stroke-width="1.5"/><circle cx="313" cy="184" r="2.5" fill="none" stroke="var(--af-accent)" stroke-width="1.2"/><circle cx="320" cy="184" r="2.5" fill="none" stroke="var(--af-accent)" stroke-width="1.2"/><path d="M330 181 h6 l-3 5 z" fill="var(--af-accent)"/>',
                                        'choir_loft' => '<rect class="shape" x="292" y="246" width="66" height="56" rx="4" fill="var(--af-surface)" stroke="var(--af-line)" stroke-width="2"/><path d="M313 266 v-12 M319 266 v-15 M325 266 v-17 M331 266 v-15 M337 266 v-12" stroke="var(--af-accent)" stroke-width="2" stroke-linecap="round" opacity="0.7"/>',
                                        'font' => '<polygon class="shape" points="84,578 98,584 104,598 98,612 84,618 70,612 64,598 70,584" fill="var(--af-surface)" stroke="var(--af-ink)" stroke-width="1.5"/><circle cx="84" cy="598" r="11" fill="#9cc3e4" stroke="var(--af-accent)" stroke-width="1"/><circle cx="84" cy="598" r="5" fill="none" stroke="var(--af-surface)" stroke-width="1" class="mass-water"/>',
                                        'door' => '<rect class="shape" x="172" y="634" width="76" height="16" fill="var(--af-surface)" stroke="var(--af-ink)" stroke-width="2"/><path d="M210 634 v16" stroke="var(--af-muted)" stroke-width="1"/><circle cx="152" cy="626" r="6" fill="#9cc3e4" stroke="var(--af-accent)"/><circle cx="268" cy="626" r="6" fill="#9cc3e4" stroke="var(--af-accent)"/>',
                                    ];
                                    $labelAt = ['tabernacle' => [120, 136], 'altar' => [210, 135], 'ambo' => [112, 207], 'chair' => [210, 50], 'credence' => [323, 204], 'choir_loft' => [325, 243], 'font' => [84, 638], 'door' => [210, 621]];
                                @endphp
                                @foreach ($placeShapes as $place => $shape)
                                    <g data-place="{{ $place }}" tabindex="0" role="button" aria-label="{{ $content['places'][$place]['title'] }}">
                                        {!! $shape !!}
                                        <text x="{{ $labelAt[$place][0] }}" y="{{ $labelAt[$place][1] }}" text-anchor="middle" font-size="10" class="label pointer-events-none fill-ink font-serif">{{ $content['places'][$place]['title'] }}</text>
                                    </g>
                                @endforeach
                                {{-- Cross on the altar --}}
                                <path d="M210 98 v14 M204 103 h12" stroke="var(--af-accent)" stroke-width="2" />

                                {{-- Movement routes of the processions --}}
                                <g fill="none" stroke="var(--af-accent)" stroke-width="2.5" stroke-linecap="round">
                                    <path class="route hidden" data-route="entrance" d="M210 610 V156 M262 131 Q284 90 228 76" />
                                    <path class="route hidden" data-route="gospel" d="M200 116 Q150 120 120 164" />
                                    <path class="route hidden" data-route="gifts" d="M210 600 V160" />
                                    <path class="route hidden" data-route="communion" d="M190 150 L176 240 M230 150 L244 240 M210 600 V252 M176 252 Q62 256 59 300 V600 M244 252 Q246 310 290 310 H342 Q361 310 361 330 V600" />
                                    <path class="route hidden" data-route="dismissal" d="M210 150 V610" />
                                    <path class="route hidden" data-route="purification" d="M226 150 L300 180 M162 122 L140 116" />
                                </g>
                                {{-- The people of the Mass, seen from above, and the name of who is acting --}}
                                <g data-mass-people></g>
                                <text data-mass-people-label font-size="10" class="label pointer-events-none fill-camel-strong font-display" letter-spacing="1"></text>
                            </svg>
                        </div>
                        <figcaption class="mt-2 font-serif text-sm italic text-muted">{{ ui('prayer.mass.map_hint') }} <span class="hidden lg:inline">{{ ui('prayer.mass.keys') }}</span></figcaption>
                        <div data-mass-place class="mt-3 hidden border border-line bg-sand/40 p-4"></div>
                    </figure>

                    {{-- Details --}}
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" class="seg-btn" data-mass-prev>← {{ ui('prayer.mass.prev') }}</button>
                            <button type="button" class="seg-btn" data-mass-next>{{ ui('prayer.mass.next') }} →</button>
                            <button type="button" class="seg-btn" data-mass-play aria-pressed="false" data-label-play="{{ ui('prayer.mass.play') }}" data-label-stop="{{ ui('prayer.mass.stop') }}">{{ ui('prayer.mass.play') }}</button>
                        </div>
                        <article data-mass-detail class="mt-4 border border-line bg-surface p-7" aria-live="polite"></article>
                    </div>
                </div>
            </div>
        </div>

        <p class="mt-6 text-center font-serif text-sm italic text-muted">{{ $content['source'] }}</p>

        {{-- People --}}
        <section class="mx-auto mt-24 max-w-7xl">
            <p class="eyebrow text-center">{{ ui('prayer.mass.people') }}</p>
            <div class="mt-10 grid gap-px border border-line bg-line md:grid-cols-2 lg:grid-cols-3">
                @foreach ($content['people'] as $person)
                    <div class="bg-surface p-7">
                        <p class="font-serif text-2xl">{{ $person['title'] }}</p>
                        <p class="mt-2 font-serif leading-relaxed text-muted">{{ $person['body'] }}</p>
                        <p class="mt-3 font-display text-[0.625rem] uppercase tracking-[0.2em] text-camel-strong">{!! $person['ref_html'] !!}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Objects --}}
        <section class="mx-auto mt-24 max-w-7xl">
            <p class="eyebrow text-center">{{ ui('prayer.mass.objects') }}</p>
            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($content['objects'] as $object)
                    <div class="border border-line bg-surface p-5">
                        <p class="font-serif text-xl">{{ $object['title'] }}</p>
                        <p class="mt-1 font-serif leading-relaxed text-muted">{{ $object['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="mx-auto mt-24 grid max-w-7xl gap-10 lg:grid-cols-2">
            {{-- Vestments --}}
            <section class="border border-line bg-surface p-8">
                <p class="eyebrow">{{ $content['vestments']['title'] }}</p>
                <p class="mt-3 font-serif italic text-muted">{{ $content['vestments']['intro'] }}</p>
                <dl class="mt-6 space-y-4">
                    @foreach ($content['vestments']['items'] as $item)
                        <div>
                            <dt class="font-serif text-xl">{{ $item['title'] }}</dt>
                            <dd class="font-serif leading-relaxed text-muted">{{ $item['body'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
            {{-- Colors --}}
            <section class="border border-line bg-surface p-8">
                <p class="eyebrow">{{ $content['colors']['title'] }}</p>
                <p class="mt-3 font-serif italic text-muted">{{ $content['colors']['intro'] }}</p>
                <ul class="mt-6 space-y-4">
                    @foreach ($content['colors']['items'] as $key => $item)
                        <li class="flex gap-4">
                            <span class="mt-1 size-6 shrink-0 rounded-full border-2 border-surface shadow-[0_0_0_1px_var(--af-accent)]" style="background: {{ $colors[$key] ?? '#ccc' }}"></span>
                            <span>
                                <span class="block font-serif text-xl">{{ $item['title'] }}</span>
                                <span class="block font-serif leading-relaxed text-muted">{{ $item['body'] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        {{-- Places --}}
        <section class="mx-auto mt-24 max-w-7xl">
            <p class="eyebrow text-center">{{ ui('prayer.mass.places') }}</p>
            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($content['places'] as $place)
                    <div class="border border-line bg-surface p-5">
                        <p class="font-serif text-xl">{{ $place['title'] }}</p>
                        <p class="mt-1 font-serif leading-relaxed text-muted">{{ $place['body'] }}</p>
                        <p class="mt-2 font-display text-[0.625rem] uppercase tracking-[0.2em] text-camel-strong">{!! $place['ref_html'] !!}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <p class="mt-16 text-center">
            <a href="{{ route('prayer.rosary') }}" class="link-luxe">{{ ui('prayer.rosary.title') }}</a>
            <span class="mx-4 text-camel">✠</span>
            <a href="{{ route('prayer.cross') }}" class="link-luxe">{{ ui('prayer.cross.title') }}</a>
        </p>
    </div>
</x-layouts::site>
