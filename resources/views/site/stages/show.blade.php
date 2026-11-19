<x-layouts::site :title="$stage->translate('title')">
    <x-site.page-header
        :eyebrow="ui('stage.label').' '.roman($number)"
        :title="$stage->translate('title')"
        :subtitle="$stage->translate('subtitle')"
    >
        @if ($stage->translate('catechism_part'))
            <p class="mt-8 inline-block border border-line px-3 py-1.5 text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ $stage->translate('catechism_part') }}</p>
        @endif
    </x-site.page-header>

    <div class="mx-auto max-w-4xl px-6 py-20">
        @if ($stage->translate('description'))
            <p class="mb-20 text-center font-serif text-2xl font-light leading-relaxed text-ink/85" data-reveal>{{ $stage->translate('description') }}</p>
        @endif

        @forelse ($stage->topics as $topic)
            <a href="{{ route('topics.show', $topic) }}" class="group grid gap-4 border-t border-line py-10 md:grid-cols-12" data-reveal>
                <span class="font-serif text-lg italic text-muted md:col-span-1">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="md:col-span-9">
                    <span class="block font-serif text-3xl font-light transition-colors group-hover:text-camel-strong">{{ $topic->translate('title') }}</span>
                    @if ($topic->translate('summary'))
                        <span class="mt-3 block font-light leading-relaxed text-muted">{{ $topic->translate('summary') }}</span>
                    @endif
                </span>
                <span class="eyebrow self-center md:col-span-2 md:text-right">{{ ui('topic.view') }} →</span>
            </a>
        @empty
            <p class="text-center font-serif text-xl italic text-muted">{{ ui('stage.empty') }}</p>
        @endforelse

        <nav class="mt-20 flex items-center justify-between border-t border-line pt-10">
            @if ($previous)
                <a href="{{ route('stages.show', $previous) }}" class="link-luxe">← {{ $previous->translate('title') }}</a>
            @else
                <a href="{{ route('stages.index') }}" class="link-luxe">← {{ ui('stage.back') }}</a>
            @endif
            @if ($next)
                <a href="{{ route('stages.show', $next) }}" class="link-luxe text-right">{{ $next->translate('title') }} →</a>
            @endif
        </nav>
    </div>
</x-layouts::site>
