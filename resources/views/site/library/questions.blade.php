<x-layouts::site :title="ui('questions.title')">
    <x-site.page-header :eyebrow="ui('library.title')" :title="ui('questions.title')" :subtitle="ui('questions.subtitle')" />

    <section class="mx-auto max-w-3xl px-6 py-20">
        @forelse ($questions as $question)
            <details id="{{ $question->slug }}" class="group scroll-mt-28 border-b border-line py-6 first:border-t" @if ($loop->first) open @endif>
                <summary class="flex cursor-pointer list-none items-baseline gap-6 font-serif text-2xl font-light transition-colors hover:text-camel-strong">
                    <span class="font-display text-sm text-camel-strong">{{ roman($loop->iteration) }}</span>
                    <span class="flex-1">{{ $question->label() }}</span>
                    <span class="text-camel transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <div class="mt-6 pl-12">
                    <div class="prose-luxe">{!! str($question->translate('answer') ?? '')->sanitizeHtml() !!}</div>
                    <div class="mt-2 flex flex-wrap items-baseline gap-x-8 gap-y-3">
                        <x-site.authority :authority="$question->authority" />
                        <x-site.catechism-refs :numbers="$question->catechismNumbers()" />
                        @if ($question->topic)
                            <a href="{{ route('topics.show', $question->topic) }}" class="link-luxe">{{ $question->topic->translate('title') }} →</a>
                        @endif
                        <a href="{{ route('questions.show', $question) }}" class="link-luxe">{{ ui('questions.discuss') }} →</a>
                    </div>
                </div>
            </details>
        @empty
            <p class="text-center font-serif text-xl italic text-muted">{{ ui('questions.empty') }}</p>
        @endforelse

        @if (\App\Support\SiteSettings::readerQuestionsEnabled())
            <div class="mt-16 border border-line bg-sand/40 px-8 py-10 text-center">
                <p class="font-serif text-2xl font-light">{{ ui('community.ask.prompt') }}</p>
                <a href="{{ route('community.index') }}#ask" class="btn-luxe mt-6">{{ ui('community.ask.title') }}</a>
            </div>
        @endif
    </section>
</x-layouts::site>
