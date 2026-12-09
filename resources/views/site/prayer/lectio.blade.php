<x-layouts::site :title="ui('prayer.lectio.title')">
    <x-site.page-header :eyebrow="ui('prayer.title')" :title="ui('prayer.lectio.title')" :subtitle="ui('prayer.lectio.subtitle')" />

    <div class="mx-auto max-w-3xl px-6 py-16">
        <div class="flex flex-wrap items-center justify-between gap-4 border-y border-line py-5">
            <p class="font-serif text-lg"><span class="eyebrow mr-3">{{ ui('calendar.today') }}</span>{{ $day->label() }}</p>
            <a href="{{ ui('today.readings_url') }}" target="_blank" rel="noopener" class="link-luxe">{{ ui('prayer.lectio.gospel') }} ↗</a>
        </div>

        <p class="mt-10 font-serif text-xl leading-relaxed text-muted">{{ ui('prayer.lectio.intro') }}</p>

        <form method="POST" action="{{ route('notes.store') }}" class="mt-12" data-steps>
            @csrf
            <input type="hidden" name="kind" value="lectio">
            <input type="hidden" name="title" value="{{ ui('prayer.lectio.title') }} · {{ $day->date->isoFormat('LL') }}">

            <div class="mb-8">
                <label for="lectio-passage" class="eyebrow block">{{ ui('prayer.lectio.passage') }}</label>
                <input id="lectio-passage" name="data[passage]" placeholder="{{ ui('prayer.lectio.passage_placeholder') }}"
                    class="mt-3 w-full border border-line bg-surface px-4 py-3 font-serif text-lg focus:border-camel focus:outline-none">
            </div>

            @foreach (['lectio', 'meditatio', 'oratio', 'contemplatio'] as $step)
                <details class="group border-t border-line py-6 last:border-b" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-baseline gap-5">
                        <span class="font-display text-sm text-camel-strong">{{ roman($loop->iteration) }}</span>
                        <span class="flex-1">
                            <span class="block font-serif text-2xl font-light">{{ ui('prayer.lectio.steps.'.$step.'.title') }}</span>
                            <span class="block text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ ui('prayer.lectio.steps.'.$step.'.question') }}</span>
                        </span>
                        <span class="text-camel transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                    </summary>
                    <div class="mt-5 pl-10">
                        <p class="font-serif text-lg leading-relaxed text-muted">{{ ui('prayer.lectio.steps.'.$step.'.body') }}</p>
                        @auth
                            <label for="lectio-{{ $step }}" class="sr-only">{{ ui('prayer.lectio.steps.'.$step.'.title') }}</label>
                            <textarea id="lectio-{{ $step }}" name="data[{{ $step }}]" rows="4" maxlength="5000" placeholder="{{ ui('prayer.lectio.write') }}"
                                class="mt-5 w-full border border-line bg-surface px-4 py-3 font-serif focus:border-camel focus:outline-none"></textarea>
                        @endauth
                        @unless ($loop->last)
                            <button type="button" data-step-next class="link-luxe mt-4">{{ ui('prayer.lectio.next') }} →</button>
                        @endunless
                    </div>
                </details>
            @endforeach

            <div class="mt-10 text-center">
                @auth
                    <button type="submit" class="btn-luxe-solid">{{ ui('prayer.lectio.save') }}</button>
                    <p class="mt-4 font-serif text-sm italic text-muted">{{ ui('notes.private_hint') }}</p>
                @else
                    <p class="font-serif italic text-muted">{{ ui('prayer.lectio.login') }} <a href="{{ route('login') }}" class="link-luxe not-italic">{{ ui('school.login') }}</a></p>
                @endauth
            </div>
        </form>

        <p class="mt-16 border-l-2 border-camel/50 pl-5 font-serif text-lg italic text-muted">{{ ui('prayer.lectio.source') }}</p>
    </div>
</x-layouts::site>
