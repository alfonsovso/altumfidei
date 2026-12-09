<x-layouts::site :title="ui('school.title')">
    @php
        $header = site_section('school.header');
        $doors = [
            ['route' => route('school.churches'), 'icon' => 'church', 'eyebrow' => ui('school.doors.churches.eyebrow', ['count' => $churchesCount]), 'title' => ui('school.doors.churches.title'), 'body' => ui('school.doors.churches.body', ['count' => $communitiesCount])],
            ['route' => route('school.popes'), 'icon' => 'popes', 'eyebrow' => ui('school.doors.popes.eyebrow', ['count' => $popesCount]), 'title' => ui('school.doors.popes.title'), 'body' => ui('school.doors.popes.body', ['count' => $documentsCount])],
            ['route' => route('saints.index'), 'icon' => 'saints', 'eyebrow' => ui('school.doors.saints.eyebrow'), 'title' => ui('school.doors.saints.title'), 'body' => ui('school.doors.saints.body')],
            ['route' => route('catechism.index'), 'icon' => 'catechism', 'eyebrow' => ui('school.doors.catechism.eyebrow'), 'title' => ui('school.doors.catechism.title'), 'body' => ui('school.doors.catechism.body')],
            ['route' => route('graph.index'), 'icon' => 'graph', 'eyebrow' => ui('school.doors.graph.eyebrow'), 'title' => ui('school.doors.graph.title'), 'body' => ui('school.doors.graph.body')],
        ];
    @endphp

    <x-site.page-header :section="$header" :title="$header?->translate('title') ?? ui('school.title')" :subtitle="$header?->translate('subtitle') ?? ui('school.subtitle')" />

    {{-- I. Courses --}}
    <section class="mx-auto mt-16 max-w-6xl px-6 md:mt-20">
        <x-site.group-heading numeral="I" :title="ui('school.courses_title')" :body="ui('school.courses_intro')" />

        <div class="grid gap-5 md:grid-cols-2">
            @forelse ($courses as $course)
                @php
                    $ids = $lessonIds->get($course->id, collect());
                    $done = $ids->intersect($completed)->count();
                    $percent = (int) round($done / max(1, $course->lessons_count) * 100);
                @endphp
                <x-site.door :href="route('school.course', $course)" icon="lectio" :numeral="roman($loop->iteration)" :title="$course->label()" :body="$course->translate('summary')">
                    <span class="flex items-center justify-between gap-3 text-[0.62rem] uppercase tracking-[0.2em] text-muted">
                        <span>{{ trans_choice(ui('school.lessons_count'), $course->lessons_count, ['count' => $course->lessons_count]) }}</span>
                        @auth
                            @if ($course->lessons_count > 0)
                                <span class="text-camel-strong">{{ ui('school.progress', ['done' => $done, 'total' => $course->lessons_count]) }}</span>
                            @endif
                        @else
                            <x-site.icon name="arrow" class="size-4 text-camel transition-transform group-hover:translate-x-1" />
                        @endauth
                    </span>
                    @auth
                        @if ($course->lessons_count > 0)
                            <span class="mt-3 block h-1 w-full bg-sand"><span class="block h-1 bg-camel" style="width: {{ $percent }}%"></span></span>
                        @endif
                    @endauth
                </x-site.door>
            @empty
                <p class="border border-line bg-surface p-10 text-center font-serif text-xl italic text-muted md:col-span-2">{{ ui('school.no_courses') }}</p>
            @endforelse
        </div>
    </section>

    {{-- II. The whole school: the path is the main door --}}
    <section class="mx-auto mt-20 max-w-6xl px-6">
        <x-site.group-heading numeral="II" :title="ui('school.explore_title')" :body="ui('home.doors.school.body')" />
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            <x-site.door featured class="md:col-span-2 lg:col-span-1 lg:row-span-3" :href="route('stages.index')" icon="route" :eyebrow="ui('school.doors.route.eyebrow')" :title="ui('school.doors.route.title')" :body="ui('school.doors.route.body')" :meta="ui('nav.start')" />
            @foreach ($doors as $door)
                <x-site.door :class="$loop->last ? 'lg:col-span-2' : ''" :href="$door['route']" :icon="$door['icon']" :eyebrow="$door['eyebrow']" :title="$door['title']" :body="$door['body']" />
            @endforeach
        </div>
    </section>
</x-layouts::site>
