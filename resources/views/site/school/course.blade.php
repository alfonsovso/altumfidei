<x-layouts::site :title="$course->label()">
    <x-site.page-header :eyebrow="ui('school.title')" :title="$course->label()" :subtitle="$course->translate('summary')" />

    <div class="mx-auto max-w-3xl px-6 py-20">
        @if (session('status'))
            <p class="mb-10 border border-camel/50 bg-sand px-5 py-3 text-center font-serif italic" role="status">{{ session('status') }}</p>
        @endif

        @if ($course->translate('description'))
            <div class="prose-luxe mb-16">{!! str($course->translate('description'))->sanitizeHtml() !!}</div>
        @endif

        <p class="eyebrow mb-6">{{ ui('school.lessons') }}</p>
        <ol class="border-t border-line">
            @forelse ($lessons as $lesson)
                <li class="border-b border-line">
                    <a href="{{ route('school.lesson', [$course, $lesson]) }}" class="group flex items-baseline gap-6 py-6">
                        <span class="font-display text-sm text-camel-strong">{{ roman($loop->iteration) }}</span>
                        <span class="flex-1">
                            <span class="block font-serif text-2xl font-light transition-colors group-hover:text-camel-strong">{{ $lesson->label() }}</span>
                            @if ($lesson->translate('summary'))
                                <span class="mt-2 block font-serif text-muted">{{ $lesson->translate('summary') }}</span>
                            @endif
                        </span>
                        @if ($completed->contains($lesson->id))
                            <span class="text-[0.6rem] uppercase tracking-[0.22em] text-camel-strong">✓ {{ ui('school.completed') }}</span>
                        @endif
                    </a>
                </li>
            @empty
                <li class="py-6 font-serif italic text-muted">{{ ui('school.no_lessons') }}</li>
            @endforelse
        </ol>

        @if ($lessons->isNotEmpty())
            <a href="{{ route('school.lesson', [$course, $lessons->first(fn ($l) => ! $completed->contains($l->id)) ?? $lessons->first()]) }}" class="btn-luxe-solid mt-12">{{ $completed->isEmpty() ? ui('school.start') : ui('school.continue') }}</a>
        @endif

        <a href="{{ route('school.index') }}" class="link-luxe mt-16 block">← {{ ui('school.title') }}</a>
    </div>
</x-layouts::site>
