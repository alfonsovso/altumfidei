<x-layouts::site :title="ui('examination.title')">
    <x-site.page-header :eyebrow="ui('library.title')" :title="ui('examination.title')" :subtitle="ui('examination.subtitle')">
        <p class="mx-auto mt-8 max-w-2xl font-light leading-relaxed text-muted">{{ ui('examination.intro') }}</p>
    </x-site.page-header>

    <section class="mx-auto max-w-3xl px-6 py-20" data-examination>
        @forelse ($commandments as $number => $questions)
            <fieldset class="border-b border-line py-10 first:pt-0">
                <legend class="sr-only">{{ ui('examination.commandment') }} {{ $number }}</legend>
                <p class="eyebrow">{{ ui('examination.commandment') }} {{ roman($number) }}</p>
                <h2 class="mt-3 font-serif text-3xl font-light">{{ ui('examination.commandments.'.$number) }}</h2>
                <ul class="mt-6 space-y-4">
                    @foreach ($questions as $question)
                        <li>
                            <label class="flex cursor-pointer items-start gap-4 font-serif text-lg leading-snug">
                                <input type="checkbox" class="mt-1.5 size-4 shrink-0 accent-[var(--af-accent)]">
                                <span>{{ $question->label() }}</span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </fieldset>
        @empty
            <p class="text-center font-serif text-xl italic text-muted">{{ ui('examination.empty') }}</p>
        @endforelse

        @if ($commandments->isNotEmpty())
            <div class="mt-10 text-center">
                <button type="button" class="link-luxe" onclick="this.closest('[data-examination]').querySelectorAll('input[type=checkbox]').forEach((c) => c.checked = false)">{{ ui('examination.reset') }}</button>
            </div>
        @endif
    </section>

    <section class="mx-auto max-w-2xl px-6 text-center">
        <x-site.ornament class="mb-10" />
        <p class="eyebrow">{{ ui('examination.act') }}</p>
        <p class="mt-6 font-serif text-xl font-light italic leading-relaxed">{{ ui('examination.act_text') }}</p>
    </section>
</x-layouts::site>
