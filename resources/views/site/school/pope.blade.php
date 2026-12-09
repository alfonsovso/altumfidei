<x-layouts::site :title="$pope->label()">
    <x-site.page-header :eyebrow="$pope->pontificate()" :title="$pope->label()" :subtitle="$pope->birth_name" />

    <div class="mx-auto grid max-w-7xl gap-16 px-6 py-20 lg:grid-cols-12 lg:px-10">
        <article class="lg:col-span-7">
            @if ($pope->portrait_path)
                <img src="{{ Storage::url($pope->portrait_path) }}" alt="{{ $pope->label() }}" class="frame-gilt mb-10 w-full max-w-sm object-cover">
            @endif
            @if ($pope->translate('summary'))
                <p class="font-serif text-2xl font-light italic leading-relaxed">{{ $pope->translate('summary') }}</p>
            @endif
            @if ($pope->translate('biography'))
                <div class="prose-luxe mt-10">{!! str($pope->translate('biography'))->sanitizeHtml() !!}</div>
            @endif
        </article>

        <aside class="lg:col-span-4 lg:col-start-9">
            <p class="eyebrow mb-6">{{ ui('popes.documents') }}</p>
            <ul class="space-y-6">
                @forelse ($documents as $document)
                    <li>
                        <a href="{{ route('school.document', [$pope, $document]) }}" class="group block border-l-2 border-camel/40 pl-5">
                            <span class="block text-[0.6rem] uppercase tracking-[0.22em] text-muted">{{ $document->kind->getLabel() }} · {{ $document->year }}</span>
                            <span class="mt-1 block font-serif text-xl italic transition-colors group-hover:text-camel-strong">{{ $document->label() }}</span>
                            @if ($document->translate('subject'))
                                <span class="mt-1 block font-serif text-muted">{{ $document->translate('subject') }}</span>
                            @endif
                        </a>
                    </li>
                @empty
                    <li class="font-serif italic text-muted">{{ ui('popes.no_documents') }}</li>
                @endforelse
            </ul>
            <a href="{{ route('school.popes') }}" class="link-luxe mt-12 block">← {{ ui('popes.title') }}</a>
        </aside>
    </div>
</x-layouts::site>
