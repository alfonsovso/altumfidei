<x-layouts::site :title="$document->label()">
    <x-site.page-header :eyebrow="$document->kind->getLabel().' · '.$document->year" :title="$document->label()" :subtitle="$document->translate('subject')" />

    <div class="mx-auto grid max-w-7xl gap-16 px-6 py-20 lg:grid-cols-12 lg:px-10">
        <article class="lg:col-span-7">
            <p class="eyebrow mb-8"><a href="{{ route('school.pope', $pope) }}" class="hover:text-camel-strong">{{ $pope->label() }}</a></p>

            @if ($document->translate('quote'))
                <blockquote class="border-l-2 border-camel pl-8 font-serif text-3xl font-light italic leading-snug">“{{ $document->translate('quote') }}”</blockquote>
            @endif

            @if ($document->translate('summary'))
                <div class="prose-luxe mt-12">{!! str($document->translate('summary'))->sanitizeHtml() !!}</div>
            @endif

            @if ($document->url)
                <a href="{{ $document->url }}" target="_blank" rel="noopener" class="btn-luxe mt-12">{{ ui('popes.read_full') }} ↗</a>
            @endif
        </article>

        <aside class="space-y-12 lg:col-span-4 lg:col-start-9">
            @if ($document->catechismNumbers())
                <section>
                    <p class="eyebrow mb-4">{{ ui('journal.catechism') }}</p>
                    <x-site.catechism-refs :numbers="$document->catechismNumbers()" class="text-xl" />
                </section>
            @endif
            @if ($others->isNotEmpty())
                <section>
                    <p class="eyebrow mb-4">{{ ui('popes.other_documents') }}</p>
                    <ul class="space-y-3">
                        @foreach ($others as $other)
                            <li><a href="{{ route('school.document', [$pope, $other]) }}" class="font-serif text-lg italic transition-colors hover:text-camel-strong">{{ $other->label() }}</a> <span class="text-sm text-muted">· {{ $other->year }}</span></li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </aside>
    </div>
</x-layouts::site>
