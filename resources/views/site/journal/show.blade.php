<x-layouts::site :title="$reflection->label()">
    <x-site.page-header
        :eyebrow="$reflection->date()?->isoFormat('LL') ?? ui('journal.title')"
        :title="$reflection->label()"
        :subtitle="$reflection->translate('excerpt')"
    />

    <div class="mx-auto grid max-w-7xl gap-16 px-6 py-20 lg:grid-cols-12 lg:px-10">
        <article class="lg:col-span-7">
            @unless ($reflection->is_published)
                <p class="mb-10 border border-crimson/40 bg-crimson/5 px-5 py-4 font-serif italic text-crimson">{{ ui('journal.private_hint') }}</p>
            @endunless

            <div class="mb-10 flex flex-wrap items-center gap-3">
                <x-site.entry-type :reflection="$reflection" />
                <x-site.authority :authority="$reflection->authority" />
            </div>

            @if ($resolution)
                <a href="{{ route('journal.show', $resolution) }}" class="group mb-10 block border border-camel/50 bg-camel/5 px-6 py-5">
                    <span class="eyebrow">{{ ui('journal.answered_by') }}</span>
                    <span class="mt-2 block font-serif text-2xl transition-colors group-hover:text-camel-strong">{{ $resolution->label() }} →</span>
                </a>
            @elseif ($reflection->doubt_status === \App\Enums\DoubtStatus::Open)
                <p class="mb-10 border-l-2 border-crimson/50 pl-5 font-serif text-lg italic text-muted">{{ ui('journal.open_doubt_hint') }}</p>
            @endif

            <div class="prose-luxe">{!! str($reflection->translate('body') ?? '')->sanitizeHtml() !!}</div>

            @if ($reflection->is_published)
                <x-site.community :target="$reflection" />
            @endif

            <nav class="mt-20 flex items-center justify-between gap-6 border-t border-line pt-10">
                @if ($older)
                    <a href="{{ route('journal.show', $older) }}" class="link-luxe">← {{ $older->label() }}</a>
                @else
                    <a href="{{ route('journal.index') }}" class="link-luxe">← {{ ui('journal.back') }}</a>
                @endif
                @if ($newer)
                    <a href="{{ route('journal.show', $newer) }}" class="link-luxe text-right">{{ $newer->label() }} →</a>
                @endif
            </nav>
        </article>

        <aside class="space-y-12 lg:col-span-4 lg:col-start-9">
            @if ($resolves->isNotEmpty())
                <section>
                    <p class="eyebrow mb-4">{{ ui('journal.resolves') }}</p>
                    <ul class="space-y-3">
                        @foreach ($resolves as $doubt)
                            <li><a href="{{ route('journal.show', $doubt) }}" class="font-serif text-lg transition-colors hover:text-camel-strong">{{ $doubt->label() }}</a></li>
                        @endforeach
                    </ul>
                </section>
            @endif
            @if ($reflection->milestone?->is_published)
                <section>
                    <p class="eyebrow mb-4">{{ ui('journal.milestone') }}</p>
                    <a href="{{ route('about') }}#milestone-{{ $reflection->milestone->id }}" class="group block border-y border-line py-3">
                        <span class="block text-[0.6rem] uppercase tracking-[0.22em] text-muted">{{ $reflection->milestone->when() }}</span>
                        <span class="mt-1 block font-serif text-lg transition-colors group-hover:text-camel-strong">{{ $reflection->milestone->label() }}</span>
                    </a>
                </section>
            @endif
            @if ($reflection->catechismNumbers())
                <section>
                    <p class="eyebrow mb-4">{{ ui('journal.catechism') }}</p>
                    <x-site.catechism-refs :numbers="$reflection->catechismNumbers()" class="text-xl" />
                </section>
            @endif
            @if ($reflection->scripture_refs)
                <section>
                    <p class="eyebrow mb-4">{{ ui('journal.scripture') }}</p>
                    <p class="font-serif text-xl italic">{{ $reflection->scripture_refs }}</p>
                </section>
            @endif
            @if ($reflection->topic?->is_published)
                <section>
                    <p class="eyebrow mb-4">{{ ui('journal.topic') }}</p>
                    <a href="{{ route('topics.show', $reflection->topic) }}" class="group block border-y border-line py-3">
                        <span class="block text-[0.6rem] uppercase tracking-[0.22em] text-muted">{{ $reflection->topic->stage?->translate('title') }}</span>
                        <span class="mt-1 block font-serif text-lg transition-colors group-hover:text-camel-strong">{{ $reflection->topic->translate('title') }}</span>
                    </a>
                </section>
            @endif
        </aside>
    </div>
</x-layouts::site>
