<x-layouts::site :title="'CIC '.$number">
    <x-site.page-header :eyebrow="$part ? ui('catechism.parts.'.$part) : ui('nav.catechism')" :title="ui('catechism.paragraph', ['number' => $number])" />

    <section class="mx-auto max-w-3xl px-6 py-20">
        @forelse ($items as $kind => $entries)
            <div class="mb-12">
                <p class="eyebrow mb-4">{{ $kind }}</p>
                <ul class="divide-y divide-line border-y border-line">
                    @foreach ($entries as $entry)
                        <li><a href="{{ $entry['url'] }}" class="block py-3 font-serif text-xl transition-colors hover:text-camel-strong">{{ $entry['title'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        @empty
            <p class="text-center font-serif text-xl italic text-muted">{{ ui('catechism.none') }}</p>
        @endforelse

        <p class="mt-12 text-center">
            <a href="{{ \App\Support\CatechismParagraphs::officialUrl(app()->getLocale()) }}" target="_blank" rel="noopener" class="link-luxe">{{ ui('catechism.official') }} ↗</a>
        </p>

        <nav class="mt-16 flex items-center justify-between gap-6 border-t border-line pt-10">
            @if ($previous)
                <a href="{{ route('catechism.show', $previous) }}" class="link-luxe">← CIC {{ $previous }}</a>
            @else
                <a href="{{ route('catechism.index') }}" class="link-luxe">← {{ ui('catechism.back') }}</a>
            @endif
            @if ($next)
                <a href="{{ route('catechism.show', $next) }}" class="link-luxe">CIC {{ $next }} →</a>
            @endif
        </nav>
    </section>
</x-layouts::site>
