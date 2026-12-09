<x-layouts::site :title="ui('churches.title')">
    <x-site.page-header :eyebrow="ui('school.title')" :title="ui('churches.title')" :subtitle="ui('churches.subtitle')" />

    <div class="mx-auto max-w-5xl px-6 py-20">
        <div class="prose-luxe mx-auto max-w-3xl text-center">
            <p>{{ ui('churches.intro') }}</p>
        </div>

        {{-- Churches sui iuris, by liturgical tradition --}}
        <section class="mt-20">
            <p class="eyebrow text-center">{{ ui('churches.categories.church') }}</p>
            <h2 class="display mt-6 text-center text-4xl">{{ ui('churches.one_church') }}</h2>
            <x-site.ornament class="mt-8" />

            <div class="mt-14 space-y-16">
                @foreach (\App\Enums\RiteFamily::cases() as $tradition)
                    @if ($churches->has($tradition->value))
                        <div data-reveal>
                            <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-camel/40 pb-3">
                                <h3 class="font-serif text-3xl font-light">{{ $tradition->getLabel() }}</h3>
                                <span class="text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ trans_choice(ui('churches.count'), $churches[$tradition->value]->count(), ['count' => $churches[$tradition->value]->count()]) }}</span>
                            </div>
                            <p class="mt-3 font-serif italic text-muted">{{ ui('churches.traditions_help.'.$tradition->value) }}</p>
                            <ul class="mt-6 grid gap-x-10 gap-y-6 md:grid-cols-2">
                                @foreach ($churches[$tradition->value] as $church)
                                    <li>
                                        <p class="font-serif text-xl">{{ $church->label() }}</p>
                                        @if ($church->translate('summary'))
                                            <p class="mt-1 font-serif leading-relaxed text-muted">{{ $church->translate('summary') }}</p>
                                        @endif
                                        @if ($church->url)
                                            <a href="{{ $church->url }}" target="_blank" rel="noopener" class="link-luxe mt-2 text-sm">{{ ui('churches.more') }} ↗</a>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>

        {{-- Religious orders and ecclesial movements --}}
        @foreach (['order' => $orders, 'movement' => $movements] as $category => $items)
            @if ($items->isNotEmpty())
                <section class="mt-24">
                    <p class="eyebrow text-center">{{ ui('churches.categories.'.$category) }}</p>
                    <p class="mx-auto mt-4 max-w-2xl text-center font-serif text-lg italic text-muted">{{ ui('churches.categories_help.'.$category) }}</p>
                    <div class="mt-12 grid gap-px border border-line bg-line md:grid-cols-2">
                        @foreach ($items as $entity)
                            <article class="bg-surface p-8" data-reveal>
                                <div class="flex items-baseline justify-between gap-4">
                                    <h3 class="font-serif text-2xl">{{ $entity->label() }}</h3>
                                    @if ($entity->founded)
                                        <span class="text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ $entity->founded }}</span>
                                    @endif
                                </div>
                                @if ($entity->translate('summary'))
                                    <p class="mt-3 font-serif leading-relaxed text-muted">{{ $entity->translate('summary') }}</p>
                                @endif
                                @if ($entity->translate('description'))
                                    <p class="mt-3 font-serif text-sm leading-relaxed">{{ $entity->translate('description') }}</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach

        <a href="{{ route('school.index') }}" class="link-luxe mt-20 block text-center">← {{ ui('school.title') }}</a>
    </div>
</x-layouts::site>
