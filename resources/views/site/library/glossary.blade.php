<x-layouts::site :title="ui('glossary.title')">
    <x-site.page-header :eyebrow="ui('library.title')" :title="ui('glossary.title')" :subtitle="ui('glossary.subtitle')">
        @if ($groups->isNotEmpty())
            <nav class="mt-10 flex flex-wrap justify-center gap-3 font-display text-sm tracking-[0.15em]">
                @foreach ($groups->keys() as $letter)
                    <a href="#letter-{{ $letter }}" class="inline-flex min-w-8 justify-center px-1.5 py-1.5 text-camel-strong hover:text-ink">{{ $letter }}</a>
                @endforeach
            </nav>
        @endif
    </x-site.page-header>

    <section class="mx-auto max-w-4xl px-6 py-20">
        @forelse ($groups as $letter => $terms)
            <div id="letter-{{ $letter }}" class="grid scroll-mt-28 gap-6 border-b border-line py-10 md:grid-cols-12">
                <p class="font-display text-5xl text-camel md:col-span-2">{{ $letter }}</p>
                <dl class="space-y-8 md:col-span-10">
                    @foreach ($terms as $term)
                        <div id="{{ $term->slug }}" class="scroll-mt-28">
                            <dt class="font-serif text-2xl">{{ $term->label() }}</dt>
                            <dd class="mt-2 font-serif text-lg leading-relaxed text-muted">{{ $term->translate('definition') }}</dd>
                            <dd class="mt-2"><x-site.catechism-refs :numbers="$term->catechismNumbers()" /></dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @empty
            <p class="text-center font-serif text-xl italic text-muted">{{ ui('glossary.empty') }}</p>
        @endforelse
    </section>
</x-layouts::site>
