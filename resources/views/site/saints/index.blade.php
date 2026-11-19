<x-layouts::site :title="ui('nav.saints')">
    @php($header = site_section('saints.header'))
    <x-site.page-header :section="$header" :title="$header?->translate('title') ?? ui('nav.saints')">
        @if ($cards->isNotEmpty())
            <p class="mt-10 font-display text-sm tracking-[0.2em] text-camel-strong">
                {{ ui('saints.progress', ['unlocked' => $unlockedCount, 'total' => $cards->count()]) }}
            </p>
            <div class="mx-auto mt-4 h-px max-w-xs bg-line">
                <div class="h-px bg-camel transition-all" style="width: {{ round($unlockedCount / max($cards->count(), 1) * 100) }}%"></div>
            </div>
        @endif
    </x-site.page-header>

    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-10">
        @if ($cards->isEmpty())
            <p class="text-center font-serif text-xl italic text-muted">{{ ui('saints.empty') }}</p>
        @endif

        <ul class="grid gap-x-8 gap-y-16 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($cards as ['saint' => $saint, 'unlocked' => $unlocked])
                <li data-reveal>
                    <a href="{{ route('saints.show', $saint) }}" class="group block text-center">
                        <x-site.saint-portrait :saint="$saint" :locked="! $unlocked" class="aspect-[3/4] w-full" />
                        <p class="mt-6 font-display text-lg tracking-[0.06em] transition-colors group-hover:text-camel-strong">
                            {{ $unlocked ? $saint->label() : ui('saints.hidden_name') }}
                        </p>
                        @if ($unlocked)
                            @if ($saint->translate('epithet'))
                                <p class="mt-1 font-serif italic text-muted">{{ $saint->translate('epithet') }}</p>
                            @endif
                            @if ($saint->feast_day)
                                <p class="eyebrow mt-3">{{ ui('saints.feast') }} · {{ $saint->feast_day }}</p>
                            @endif
                        @elseif ($saint->topics->isNotEmpty())
                            <p class="mt-2 font-serif text-sm italic text-muted">
                                {{ ui('saints.unlock_hint', ['topic' => $saint->topics->first()->translate('title')]) }}
                            </p>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
</x-layouts::site>
