<x-layouts::site :title="ui('prayer.discernment.title')">
    <x-site.page-header :eyebrow="ui('prayer.title')" :title="ui('prayer.discernment.title')" :subtitle="ui('prayer.discernment.subtitle')" />

    <div class="mx-auto max-w-5xl px-6 py-16">
        <p class="mx-auto max-w-3xl text-center font-serif text-xl leading-relaxed text-muted">{{ ui('prayer.discernment.intro') }}</p>

        <div class="mt-16 grid gap-px border border-line bg-line md:grid-cols-2">
            @foreach (['consolation', 'desolation'] as $state)
                <section class="bg-surface p-10">
                    <p class="eyebrow">{{ ui('prayer.discernment.'.$state.'.eyebrow') }}</p>
                    <h2 class="mt-4 font-serif text-3xl font-light">{{ ui('prayer.discernment.'.$state.'.title') }}</h2>
                    <p class="mt-4 font-serif text-lg leading-relaxed text-muted">{{ ui('prayer.discernment.'.$state.'.body') }}</p>
                    <p class="mt-6 border-l-2 border-camel/50 pl-4 font-serif italic">{{ ui('prayer.discernment.'.$state.'.advice') }}</p>
                </section>
            @endforeach
        </div>

        <section class="mx-auto mt-20 max-w-3xl">
            <p class="eyebrow text-center">{{ ui('prayer.discernment.questions_title') }}</p>
            <ol class="mt-8 space-y-5">
                @foreach (['peace', 'fruits', 'church', 'charity', 'time'] as $question)
                    <li class="flex gap-5 font-serif text-lg leading-relaxed">
                        <span class="font-display text-sm text-camel-strong">{{ roman($loop->iteration) }}</span>
                        <span>{{ ui('prayer.discernment.questions.'.$question) }}</span>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="mx-auto mt-20 max-w-3xl border border-line bg-sand/40 p-8">
            <p class="eyebrow">{{ ui('prayer.discernment.journal_title') }}</p>
            @auth
                <form method="POST" action="{{ route('notes.store') }}" class="mt-6 space-y-5">
                    @csrf
                    <input type="hidden" name="kind" value="discernment">
                    <div>
                        <label for="disc-title" class="text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ ui('notes.fields.title') }}</label>
                        <input id="disc-title" name="title" maxlength="255" class="mt-2 w-full border border-line bg-surface px-4 py-2 font-serif text-lg focus:border-camel focus:outline-none">
                    </div>
                    @foreach (\App\Http\Controllers\PersonalNoteController::GUIDED_FIELDS['discernment'] as $field)
                        <div>
                            <label for="disc-{{ $field }}" class="text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ ui('notes.fields.'.$field) }}</label>
                            <textarea id="disc-{{ $field }}" name="data[{{ $field }}]" rows="3" maxlength="5000" class="mt-2 w-full border border-line bg-surface px-4 py-2 font-serif focus:border-camel focus:outline-none"></textarea>
                        </div>
                    @endforeach
                    @error('body')
                        <p class="text-sm text-crimson">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="btn-luxe-solid">{{ ui('notes.save') }}</button>
                    <p class="font-serif text-sm italic text-muted">{{ ui('notes.private_hint') }}</p>
                </form>
            @else
                <p class="mt-4 font-serif italic text-muted">{{ ui('prayer.lectio.login') }} <a href="{{ route('login') }}" class="link-luxe not-italic">{{ ui('school.login') }}</a></p>
            @endauth
        </section>

        <p class="mx-auto mt-16 max-w-3xl text-center font-serif italic text-muted">{{ ui('prayer.discernment.note') }}</p>
    </div>
</x-layouts::site>
