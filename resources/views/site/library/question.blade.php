<x-layouts::site :title="$question->label()">
    <x-site.page-header :eyebrow="ui('questions.title')" :title="$question->label()" />

    <div class="mx-auto max-w-3xl px-6 py-20">
        <div class="mb-10 flex flex-wrap items-center gap-3">
            <x-site.authority :authority="$question->authority" />
            @if ($question->asker)
                <span class="text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ ui('questions.asked_by', ['name' => $question->asker->name]) }}</span>
            @endif
        </div>

        @if ($question->isAnswered())
            <div class="prose-luxe">{!! str($question->translate('answer') ?? '')->sanitizeHtml() !!}</div>
        @else
            <p class="border-l-2 border-crimson/50 pl-5 font-serif text-lg italic text-muted">{{ ui('questions.unanswered') }}</p>
        @endif

        <div class="mt-8 flex flex-wrap items-baseline gap-x-8 gap-y-3">
            <x-site.catechism-refs :numbers="$question->catechismNumbers()" />
            @if ($question->topic?->is_published)
                <a href="{{ route('topics.show', $question->topic) }}" class="link-luxe">{{ $question->topic->translate('title') }} →</a>
            @endif
        </div>

        <x-site.community :target="$question" />

        <a href="{{ route('questions.index') }}" class="link-luxe mt-16">← {{ ui('questions.back') }}</a>
    </div>
</x-layouts::site>
