<x-layouts::site :title="ui('search.title')">
    <x-site.page-header :title="ui('search.title')">
        <form method="GET" action="{{ route('search') }}" role="search" class="mx-auto mt-10 flex max-w-2xl items-stretch gap-3">
            <label for="search-q" class="sr-only">{{ ui('search.title') }}</label>
            <input id="search-q" type="search" name="q" value="{{ $query }}" autofocus maxlength="100" placeholder="{{ ui('search.placeholder') }}"
                class="w-full border border-line bg-surface px-5 py-3 font-serif text-lg focus:border-camel focus:outline-none">
            <button type="submit" class="btn-luxe shrink-0 px-6">{{ ui('search.submit') }}</button>
        </form>
    </x-site.page-header>

    <section class="mx-auto max-w-3xl px-6 py-16">
        @if ($tooShort)
            <p class="text-center font-serif text-xl italic text-muted">{{ ui('search.too_short') }}</p>
        @elseif ($query !== '')
            @if ($paragraph)
                <p class="mb-10 text-center"><a href="{{ route('catechism.show', $paragraph) }}" class="btn-luxe">{{ ui('search.paragraph', ['number' => $paragraph]) }}</a></p>
            @endif

            @if ($results->isEmpty())
                <p class="text-center font-serif text-xl italic text-muted">{{ ui('search.empty', ['query' => $query]) }}</p>
            @else
                <p class="eyebrow mb-10 text-center">{{ ui('search.results', ['query' => $query]) }}</p>
                @foreach ($results as $group => $items)
                    <div class="mb-12">
                        <p class="mb-3 text-[0.62rem] uppercase tracking-[0.22em] text-camel-strong">{{ $group }} · {{ $items->count() }}</p>
                        <ul class="divide-y divide-line border-y border-line">
                            @foreach ($items as $item)
                                <li>
                                    <a href="{{ $item['url'] }}" class="group block py-4">
                                        <span class="block font-serif text-xl transition-colors group-hover:text-camel-strong">{{ $item['title'] }}</span>
                                        @if ($item['excerpt'])
                                            <span class="mt-1 block text-sm leading-relaxed text-muted">{{ $item['excerpt'] }}</span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            @endif
        @endif
    </section>
</x-layouts::site>
