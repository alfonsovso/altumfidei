<x-layouts::site :title="ui('library.title')">
    @php
        $header = site_section('library.header');
        $count = fn (?int $n): ?string => $n === null ? null : $n.' '.ui('library.items');
    @endphp
    <x-site.page-header :section="$header" :title="$header?->translate('title') ?? ui('library.title')" :subtitle="$header?->translate('subtitle') ?? ui('library.subtitle')" />

    {{-- I. Look up: the Catechism is the main door, with a jump to any number --}}
    <section class="mx-auto mt-16 max-w-6xl px-6 md:mt-20">
        <x-site.group-heading numeral="I" :title="ui('library.groups.consult.title')" :body="ui('library.groups.consult.body')" />
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3 lg:grid-rows-2">
            <x-site.door featured class="md:col-span-2 lg:col-span-1 lg:row-span-2" :href="route('catechism.index')" icon="catechism" :title="ui('nav.catechism')" :body="ui('library.catechism')">
                <form method="GET" action="{{ route('catechism.go') }}" class="flex items-stretch border border-[#d4af62]/50">
                    <label for="lib-cic" class="sr-only">{{ ui('catechism.go') }}</label>
                    <input id="lib-cic" type="number" name="n" min="1" max="2865" required placeholder="{{ ui('catechism.go_placeholder') }}"
                           class="w-full min-w-0 bg-transparent px-4 py-3 font-serif text-lg text-on-deep placeholder:text-on-deep/40 focus:outline-none">
                    <button type="submit" class="shrink-0 bg-[#d4af62] px-4 font-display text-[0.6rem] uppercase tracking-[0.18em] text-deep transition-opacity hover:opacity-85">{{ ui('catechism.go') }}</button>
                </form>
            </x-site.door>

            <x-site.door class="lg:col-span-2" :href="route('calendar.index')" icon="calendar" :title="ui('calendar.title')" :body="ui('library.calendar')">
                <span class="flex items-center gap-3 border-t border-line pt-4">
                    <span class="size-5 shrink-0 rounded-full border border-surface shadow-[0_0_0_1px_var(--af-accent)]" style="background: {{ $day->hex() }}" aria-hidden="true"></span>
                    <span class="font-serif text-lg">{{ ui('calendar.today') }}: {{ $day->label() }}</span>
                </span>
            </x-site.door>

            <x-site.door class="lg:col-span-2" :href="route('glossary.index')" icon="glossary" :title="ui('glossary.title')" :body="ui('library.glossary')" :meta="$count($counts['glossary'])" />
        </div>
    </section>

    {{-- II. Learn and pray --}}
    <section class="mx-auto mt-20 max-w-6xl px-6">
        <x-site.group-heading numeral="II" :title="ui('library.groups.learn.title')" :body="ui('library.groups.learn.body')" />
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <x-site.door :href="route('questions.index')" icon="questions" :title="ui('questions.title')" :body="ui('library.questions')" :meta="$count($counts['questions'])" />
            <x-site.door :href="route('prayers.index')" icon="prayers" :title="ui('prayers.title')" :body="ui('library.prayers')" :meta="$count($counts['prayers'])" />
            <x-site.door :href="route('resources.index')" icon="resources" :title="ui('resources.title')" :body="ui('library.resources')" :meta="$count($counts['resources'])" />
            <x-site.door :href="route('examination.index')" icon="examination" :title="ui('examination.title')" :body="ui('library.examination')" />
        </div>
    </section>

    {{-- How it all began --}}
    <section class="mx-auto mt-20 max-w-6xl px-6" data-reveal>
        <a href="{{ route('about') }}" class="group frame-gilt flex flex-col items-start gap-5 p-8 sm:flex-row sm:items-center md:px-12">
            <span class="flex size-12 shrink-0 items-center justify-center rounded-full border border-camel/50 text-camel-strong"><x-site.icon name="about" class="size-6" /></span>
            <span class="flex-1">
                <span class="block font-serif text-2xl transition-colors group-hover:text-camel-strong">{{ ui('about.title') }}</span>
                <span class="mt-1 block font-serif text-lg italic text-muted">{{ ui('library.about') }}</span>
            </span>
            <x-site.icon name="arrow" class="size-5 text-camel transition-transform group-hover:translate-x-1" />
        </a>
    </section>
</x-layouts::site>
