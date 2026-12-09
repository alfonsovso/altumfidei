<x-layouts::site :title="ui('catechism.title')">
    <x-site.page-header :eyebrow="ui('library.title')" :title="ui('catechism.title')" :subtitle="ui('catechism.subtitle')">
        <form method="GET" action="{{ route('catechism.go') }}" class="mx-auto mt-10 flex max-w-sm items-stretch gap-3">
            <label for="cic-number" class="sr-only">{{ ui('catechism.go') }}</label>
            <input id="cic-number" type="number" name="n" min="1" max="2865" required placeholder="{{ ui('catechism.go_placeholder') }}"
                class="w-full border border-line bg-surface px-4 py-3 text-center font-serif text-lg focus:border-camel focus:outline-none">
            <button type="submit" class="btn-luxe shrink-0 px-5">{{ ui('catechism.go') }}</button>
        </form>
        <p class="eyebrow mt-8">{{ $total }} {{ ui('catechism.cited') }}</p>
    </x-site.page-header>

    <section class="mx-auto max-w-5xl space-y-14 px-6 py-20">
        @foreach ($parts as $key => $part)
            <div class="border-b border-line pb-12" data-reveal>
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <h2 class="font-serif text-3xl font-light">{{ ui('catechism.parts.'.$key) }}</h2>
                    <p class="text-xs uppercase tracking-wider text-muted">{{ $part['range'][0] }}–{{ $part['range'][1] }} · {{ ui('catechism.coverage', ['percent' => $part['coverage']]) }}</p>
                </div>
                <div class="mt-4 h-px bg-line"><div class="h-px bg-camel" style="width: {{ min(100, max($part['coverage'], count($part['numbers']) ? 1 : 0)) }}%"></div></div>
                @if (count($part['numbers']))
                    <ul class="mt-6 flex flex-wrap gap-2">
                        @foreach ($part['numbers'] as $number)
                            <li><a href="{{ route('catechism.show', $number) }}" class="inline-block border border-camel/50 px-3 py-1 font-serif text-camel-strong transition-colors hover:bg-camel hover:text-surface">{{ $number }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach

        <p class="text-center">
            <a href="{{ \App\Support\CatechismParagraphs::officialUrl(app()->getLocale()) }}" target="_blank" rel="noopener" class="link-luxe">{{ ui('catechism.official') }} ↗</a>
        </p>
    </section>
</x-layouts::site>
