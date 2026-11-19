<x-layouts::site :title="$unlocked ? $saint->label() : ui('saints.hidden_name')">
    <section class="border-b border-line">
        <div class="mx-auto grid max-w-6xl items-center gap-14 px-6 py-20 md:grid-cols-12 lg:px-10">
            <x-site.saint-portrait :saint="$saint" :locked="! $unlocked" class="aspect-[3/4] w-full md:col-span-5" />

            <div class="text-center md:col-span-6 md:col-start-7 md:text-left">
                <p class="eyebrow">{{ ui('saints.label') }}</p>
                <h1 class="display mt-5 text-4xl md:text-5xl">{{ $unlocked ? $saint->label() : ui('saints.hidden_name') }}</h1>

                @if ($unlocked)
                    @if ($saint->translate('epithet'))
                        <p class="mt-4 font-serif text-2xl italic text-muted">{{ $saint->translate('epithet') }}</p>
                    @endif
                    <x-site.ornament class="mt-8 md:justify-start" />
                    <dl class="mt-8 grid grid-cols-2 gap-6">
                        @if ($saint->feast_day)
                            <div><dt class="eyebrow">{{ ui('saints.feast') }}</dt><dd class="mt-2 font-serif text-xl">{{ $saint->feast_day }}</dd></div>
                        @endif
                        @if ($saint->lifespan)
                            <div><dt class="eyebrow">{{ ui('saints.lifespan') }}</dt><dd class="mt-2 font-serif text-xl">{{ $saint->lifespan }}</dd></div>
                        @endif
                        @if ($saint->translate('patronage'))
                            <div class="col-span-2"><dt class="eyebrow">{{ ui('saints.patronage') }}</dt><dd class="mt-2 font-serif text-xl">{{ $saint->translate('patronage') }}</dd></div>
                        @endif
                    </dl>
                    @if ($saint->translate('quote'))
                        <blockquote class="mt-10 border-l-2 border-camel pl-6 font-serif text-2xl italic leading-snug text-ink/85">“{{ $saint->translate('quote') }}”</blockquote>
                    @endif
                @else
                    <p class="mt-6 font-serif text-xl italic text-muted">{{ ui('saints.locked_intro') }}</p>
                    <ul class="mt-6 space-y-2">
                        @foreach ($saint->topics as $topic)
                            <li><a href="{{ route('topics.show', $topic) }}" class="link-luxe">{{ $topic->translate('title') }} →</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>

    @if ($unlocked)
        <div class="mx-auto max-w-3xl px-6 py-20">
            @if ($saint->translate('biography'))
                <p class="eyebrow mb-8 text-center">{{ ui('saints.biography') }}</p>
                <div class="prose-luxe">{!! str($saint->translate('biography'))->sanitizeHtml() !!}</div>
            @endif
        </div>

        @if (! empty($saint->gallery))
            <section class="mx-auto max-w-7xl px-6 pb-10 lg:px-10">
                <div class="mb-10 text-center">
                    <p class="eyebrow">{{ ui('saints.gallery') }}</p>
                    <x-site.ornament class="mt-4" />
                </div>
                <ul class="columns-1 gap-6 sm:columns-2 lg:columns-3">
                    @foreach ($saint->gallery as $image)
                        <li class="mb-6 break-inside-avoid">
                            <a href="{{ Storage::url($image) }}" target="_blank" rel="noopener" class="frame-gilt block p-2">
                                <img src="{{ Storage::url($image) }}" alt="{{ $saint->label() }}" loading="lazy" class="w-full">
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($saint->topics->isNotEmpty())
            <section class="mx-auto max-w-3xl px-6 py-10">
                <p class="eyebrow mb-4 text-center">{{ ui('node.appears_in') }}</p>
                <ul class="divide-y divide-line border-y border-line">
                    @foreach ($saint->topics as $topic)
                        <li>
                            <a href="{{ route('topics.show', $topic) }}" class="group flex items-baseline justify-between gap-4 py-4">
                                <span class="font-serif text-xl transition-colors group-hover:text-camel-strong">{{ $topic->translate('title') }}</span>
                                <span class="text-sm italic text-muted">{{ $topic->stage->translate('title') }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    @endif

    <div class="mx-auto max-w-3xl px-6 pt-6 text-center">
        <a href="{{ route('saints.index') }}" class="link-luxe">← {{ ui('saints.back') }}</a>
    </div>
</x-layouts::site>
