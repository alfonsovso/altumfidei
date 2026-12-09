<x-layouts::site :title="ui('prayer.title')">
    @php
        $header = site_section('prayer.header');
        $personal = [
            ['url' => route('prayers.index'), 'icon' => 'prayers', 'title' => ui('prayers.title'), 'body' => ui('prayer.doors.prayers')],
        ];
        if (\App\Support\SiteSettings::prayerWallEnabled()) {
            $personal[] = ['url' => route('prayer.intentions'), 'icon' => 'intentions', 'title' => ui('prayer.intentions.title'), 'body' => ui('prayer.intentions.teaser')];
        }
        $personal[] = ['url' => route('notes.index'), 'icon' => 'notes', 'title' => ui('notes.title'), 'body' => ui('notes.teaser')];
    @endphp

    <x-site.page-header :section="$header" :title="$header?->translate('title') ?? ui('prayer.title')" :subtitle="$header?->translate('subtitle') ?? ui('prayer.subtitle')" />

    {{-- Today and a word on prayer, side by side --}}
    <section class="relative z-10 mx-auto -mt-8 max-w-6xl px-6">
        <div class="grid gap-px border border-line bg-line shadow-[0_24px_60px_-40px_rgb(34_25_15/0.5)] md:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]">
            <a href="{{ route('calendar.index') }}" class="group flex items-center gap-5 bg-surface p-6 transition-colors hover:bg-sand/40">
                <span class="size-12 shrink-0 rounded-full border-2 border-surface shadow-[0_0_0_1px_var(--af-accent)]" style="background: {{ $day->hex() }}" aria-hidden="true"></span>
                <span class="min-w-0 flex-1">
                    <span class="eyebrow block">{{ ui('calendar.today') }} · {{ $day->date->isoFormat('LL') }}</span>
                    <span class="mt-1 block font-serif text-xl leading-tight transition-colors group-hover:text-camel-strong">{{ $day->label() }}</span>
                </span>
                <x-site.icon name="arrow" class="size-4 text-camel transition-transform group-hover:translate-x-1" />
            </a>
            <blockquote class="flex flex-col justify-center bg-surface p-6 font-serif text-xl font-light italic leading-snug md:px-10">
                {{ ui('prayer.quote') }}
                <footer class="eyebrow mt-3 not-italic">{{ ui('prayer.quote_source') }}</footer>
            </blockquote>
        </div>
    </section>

    {{-- I. Guided devotions: the rosary is the main door --}}
    <section class="mx-auto mt-20 max-w-6xl px-6">
        <x-site.group-heading numeral="I" :title="ui('prayer.groups.guided.title')" :body="ui('prayer.groups.guided.body')" />
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3 lg:grid-rows-2">
            <x-site.door featured class="md:col-span-2 lg:col-span-1 lg:row-span-2" :href="route('prayer.rosary')" icon="rosary" :title="ui('prayer.rosary.title')" :body="ui('prayer.rosary.teaser')" :meta="ui('nav.start')" />
            <x-site.door class="lg:col-span-2" :href="route('prayer.mass')" icon="mass" :title="ui('prayer.mass.title')" :body="ui('prayer.mass.teaser')" />
            <x-site.door class="lg:col-span-2" :href="route('prayer.cross')" icon="cross" :title="ui('prayer.cross.title')" :body="ui('prayer.cross.teaser')" />
        </div>
    </section>

    {{-- II. With the Word and the conscience --}}
    <section class="mx-auto mt-20 max-w-6xl px-6">
        <x-site.group-heading numeral="II" :title="ui('prayer.groups.word.title')" :body="ui('prayer.groups.word.body')" />
        <div class="grid gap-5 md:grid-cols-3">
            <x-site.door :href="route('prayer.lectio')" icon="lectio" :title="ui('prayer.lectio.title')" :body="ui('prayer.lectio.teaser')" />
            <x-site.door :href="route('prayer.discernment')" icon="discernment" :title="ui('prayer.discernment.title')" :body="ui('prayer.discernment.teaser')" />
            <x-site.door :href="route('examination.index')" icon="examination" :title="ui('examination.title')" :body="ui('prayer.doors.examination')" />
        </div>
    </section>

    {{-- III. Personal prayer --}}
    <section class="mx-auto mt-20 max-w-6xl px-6">
        <x-site.group-heading numeral="III" :title="ui('prayer.groups.personal.title')" :body="ui('prayer.groups.personal.body')" />
        <div @class(['grid gap-5', 'md:grid-cols-3' => count($personal) === 3, 'md:grid-cols-2' => count($personal) !== 3])>
            @foreach ($personal as $door)
                <x-site.door :href="$door['url']" :icon="$door['icon']" :title="$door['title']" :body="$door['body']" />
            @endforeach
        </div>
    </section>
</x-layouts::site>
