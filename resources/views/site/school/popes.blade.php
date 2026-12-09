<x-layouts::site :title="ui('popes.title')">
    <x-site.page-header :eyebrow="ui('school.title')" :title="ui('popes.title')" :subtitle="ui('popes.subtitle')" />

    <div class="mx-auto max-w-5xl px-6 py-20">
        <p class="mx-auto max-w-3xl text-center font-serif text-xl italic leading-relaxed text-muted">{{ ui('popes.intro') }}</p>

        <ol class="mt-16 border-t border-line">
            @forelse ($popes as $pope)
                <li class="border-b border-line" data-reveal>
                    <a href="{{ route('school.pope', $pope) }}" class="group grid gap-4 py-8 md:grid-cols-12 md:items-baseline">
                        <span class="eyebrow md:col-span-3">{{ $pope->pontificate() }}</span>
                        <span class="md:col-span-7">
                            <span class="block font-serif text-3xl font-light transition-colors group-hover:text-camel-strong">{{ $pope->label() }}</span>
                            @if ($pope->translate('summary'))
                                <span class="mt-2 block font-serif text-lg text-muted">{{ $pope->translate('summary') }}</span>
                            @endif
                        </span>
                        <span class="text-[0.62rem] uppercase tracking-[0.22em] text-muted md:col-span-2 md:text-right">{{ trans_choice(ui('popes.documents_count'), $pope->documents_count, ['count' => $pope->documents_count]) }}</span>
                    </a>
                </li>
            @empty
                <li class="py-8 text-center font-serif italic text-muted">{{ ui('popes.empty') }}</li>
            @endforelse
        </ol>

        <a href="{{ route('school.index') }}" class="link-luxe mt-16 block text-center">← {{ ui('school.title') }}</a>
    </div>
</x-layouts::site>
