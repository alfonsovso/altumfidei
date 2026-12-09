<x-layouts::site :title="$prayer->label()">
    <x-site.page-header :eyebrow="$prayer->category->getLabel()" :title="$prayer->label()" />

    <section @class(['mx-auto grid gap-16 px-6 py-20', 'max-w-6xl md:grid-cols-2' => $prayer->latin_text, 'max-w-2xl' => ! $prayer->latin_text])>
        <div>
            @if ($prayer->latin_text)
                <p class="eyebrow mb-6">{{ ui('prayers.translation') }}</p>
            @endif
            <p class="whitespace-pre-line font-serif text-2xl font-light leading-relaxed">{{ $prayer->translate('text') }}</p>
        </div>
        @if ($prayer->latin_text)
            <div lang="la" class="md:border-l md:border-line md:pl-16">
                <p class="eyebrow mb-6">{{ ui('prayers.latin') }}</p>
                <p class="whitespace-pre-line font-serif text-2xl font-light italic leading-relaxed text-ink/85">{{ $prayer->latin_text }}</p>
            </div>
        @endif
    </section>

    @if ($prayer->translate('note'))
        <section class="mx-auto max-w-2xl px-6 text-center">
            <x-site.ornament class="mb-8" />
            <p class="font-serif text-lg italic text-muted">{{ $prayer->translate('note') }}</p>
        </section>
    @endif

    <div class="mx-auto mt-16 max-w-2xl px-6 text-center">
        <a href="{{ route('prayers.index') }}" class="link-luxe">← {{ ui('prayers.back') }}</a>
    </div>
</x-layouts::site>
