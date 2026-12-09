<x-layouts::site :title="ui('journal.title')">
    @php($header = site_section('journal.header'))
    <x-site.page-header :section="$header" :title="$header?->translate('title') ?? ui('journal.title')" :subtitle="$header?->translate('subtitle') ?? ui('journal.subtitle')">
        @if ($paragraph)
            <p class="mt-10 font-serif text-lg italic text-muted">
                {{ ui('journal.filtered', ['number' => $paragraph]) }} ·
                <a href="{{ route('journal.index') }}" class="link-luxe not-italic">{{ ui('journal.clear_filter') }}</a>
            </p>
        @endif
    </x-site.page-header>

    {{-- Filters: kind of entry and, for doubts, open / resolved. --}}
    <nav class="border-b border-line bg-sand/40" aria-label="{{ ui('journal.filter_label') }}">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-center gap-x-6 gap-y-3 px-6 py-5 text-[0.65rem] uppercase tracking-[0.22em]">
            <a href="{{ route('journal.index') }}" @class(['transition-colors hover:text-camel-strong', 'text-camel-strong underline underline-offset-8' => ! $type, 'text-muted' => $type])>{{ ui('journal.all') }}</a>
            @foreach (\App\Enums\ReflectionType::cases() as $case)
                <a href="{{ route('journal.index', ['tipo' => $case->value]) }}" @class(['transition-colors hover:text-camel-strong', 'text-camel-strong underline underline-offset-8' => $type === $case, 'text-muted' => $type !== $case])>{{ $case->getLabel() }}</a>
            @endforeach
        </div>
        @if ($type === \App\Enums\ReflectionType::Doubt)
            <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-center gap-6 border-t border-line px-6 py-4 text-[0.62rem] uppercase tracking-[0.22em]">
                <a href="{{ route('journal.index', ['tipo' => 'doubt']) }}" @class(['hover:text-camel-strong', 'text-camel-strong' => ! $status, 'text-muted' => $status])>{{ ui('journal.all') }}</a>
                @foreach (\App\Enums\DoubtStatus::cases() as $case)
                    <a href="{{ route('journal.index', ['tipo' => 'doubt', 'estado' => $case->value]) }}" @class(['hover:text-camel-strong', 'text-camel-strong' => $status === $case, 'text-muted' => $status !== $case])>{{ $case->getLabel() }}</a>
                @endforeach
            </div>
            <p class="mx-auto max-w-3xl px-6 pb-6 text-center font-serif text-lg italic text-muted">{{ ui('journal.doubts_intro') }}</p>
        @elseif ($openDoubts > 0 && ! $type)
            <p class="pb-5 text-center font-serif italic text-muted">
                <a href="{{ route('journal.index', ['tipo' => 'doubt', 'estado' => 'open']) }}" class="link-luxe not-italic">{{ trans_choice(ui('journal.open_doubts'), $openDoubts, ['count' => $openDoubts]) }}</a>
            </p>
        @endif
    </nav>

    <section class="mx-auto max-w-4xl px-6 py-20">
        @forelse ($reflections as $reflection)
            <article class="grid gap-6 border-b border-line py-12 first:pt-0 md:grid-cols-12" data-reveal>
                <div class="md:col-span-3">
                    @if ($reflection->date())
                        <time datetime="{{ $reflection->date()->toDateString() }}" class="eyebrow">{{ $reflection->date()->isoFormat('ll') }}</time>
                    @endif
                    <x-site.entry-type :reflection="$reflection" class="mt-3" />
                    @unless ($reflection->is_published)
                        <p class="mt-3 inline-block border border-crimson/50 px-2 py-1 text-[0.6rem] uppercase tracking-[0.2em] text-crimson">{{ ui('journal.private') }}</p>
                    @endunless
                </div>
                <div class="md:col-span-9">
                    <h2 class="font-serif text-3xl font-light">
                        <a href="{{ route('journal.show', $reflection) }}" class="transition-colors hover:text-camel-strong">{{ $reflection->label() }}</a>
                    </h2>
                    <x-site.authority :authority="$reflection->authority" class="mt-3" />
                    @if ($reflection->translate('excerpt'))
                        <p class="mt-4 font-serif text-xl leading-relaxed text-muted">{{ $reflection->translate('excerpt') }}</p>
                    @endif
                    <div class="mt-5 flex flex-wrap items-baseline gap-x-8 gap-y-3">
                        <x-site.catechism-refs :numbers="$reflection->catechismNumbers()" />
                        @if ($reflection->scripture_refs)
                            <span class="font-serif italic text-muted">{{ $reflection->scripture_refs }}</span>
                        @endif
                    </div>
                    <a href="{{ route('journal.show', $reflection) }}" class="link-luxe mt-6">{{ ui('journal.read') }}</a>
                    @if ($reflection->resolution?->is_published)
                        <a href="{{ route('journal.show', $reflection->resolution) }}" class="link-luxe ml-6 mt-6">{{ ui('journal.see_answer') }} →</a>
                    @endif
                </div>
            </article>
        @empty
            <div class="mx-auto max-w-xl border border-dashed border-line p-10 text-center">
                <p class="font-serif text-xl italic text-muted">{{ ui('journal.empty') }}</p>
                <p class="mt-6 flex flex-wrap justify-center gap-x-8 gap-y-3">
                    <a href="{{ route('stages.index') }}" class="link-luxe">{{ ui('nav.route') }} →</a>
                    <a href="{{ route('prayer.index') }}" class="link-luxe">{{ ui('nav.prayer') }} →</a>
                </p>
            </div>
        @endforelse

        @if ($reflections->hasPages())
            <div class="mt-12">{{ $reflections->links() }}</div>
        @endif
    </section>
</x-layouts::site>
