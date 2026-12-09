<x-layouts::site :title="$lesson->label()">
    @php
        $quiz = $lesson->quizFor();
    @endphp

    <x-site.page-header :eyebrow="$course->label().' · '.ui('school.lesson_number', ['number' => $number, 'total' => $lessons->count()])" :title="$lesson->label()" :subtitle="$lesson->translate('summary')" />

    <div class="mx-auto grid max-w-7xl gap-16 px-6 py-20 lg:grid-cols-12 lg:px-10">
        <article class="lg:col-span-7">
            @if (session('status'))
                <p class="mb-10 border border-camel/50 bg-sand px-5 py-3 font-serif italic" role="status">{{ session('status') }}</p>
            @endif

            <div class="mb-10 flex flex-wrap items-center gap-3">
                <x-site.authority :authority="$lesson->authority" />
                @if ($isCompleted)
                    <span class="text-[0.6rem] uppercase tracking-[0.22em] text-camel-strong">✓ {{ ui('school.completed') }}</span>
                @endif
            </div>

            <div class="prose-luxe">{!! str($lesson->translate('content') ?? '')->sanitizeHtml() !!}</div>

            {{-- Self-check quiz: checked in the browser, nothing is sent or stored. --}}
            @if ($quiz)
                <section class="mt-20 border-t border-line pt-12" data-quiz>
                    <p class="eyebrow">{{ ui('school.quiz.title') }}</p>
                    <p class="mt-3 font-serif italic text-muted">{{ ui('school.quiz.help') }}</p>
                    <ol class="mt-10 space-y-12">
                        @foreach ($quiz as $item)
                            <li data-quiz-question>
                                <p class="font-serif text-2xl font-light"><span class="mr-3 font-display text-sm text-camel-strong">{{ roman($loop->iteration) }}</span>{{ $item['question'] }}</p>
                                <div class="mt-5 grid gap-3">
                                    @foreach ($item['options'] as $option)
                                        <button type="button" data-quiz-option data-correct="{{ $option['correct'] ? '1' : '0' }}"
                                            class="border border-line bg-surface px-5 py-3 text-left font-serif text-lg transition-colors hover:border-camel disabled:cursor-default">{{ $option['text'] }}</button>
                                    @endforeach
                                </div>
                                <div data-quiz-feedback class="mt-4 hidden font-serif text-lg">
                                    <p data-quiz-right class="hidden text-camel-strong">✓ {{ ui('school.quiz.right') }}</p>
                                    <p data-quiz-wrong class="hidden text-crimson">✗ {{ ui('school.quiz.wrong') }}</p>
                                    @if ($item['explanation'])
                                        <p class="mt-2 italic text-muted">{{ $item['explanation'] }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <p data-quiz-score data-template="{{ ui('school.quiz.score') }}" class="mt-12 hidden border border-camel/50 bg-sand px-5 py-4 text-center font-serif text-xl"></p>
                </section>
            @endif

            {{-- Mark as done --}}
            <div class="mt-16 border-t border-line pt-10 text-center">
                @auth
                    @unless ($isCompleted)
                        <form method="POST" action="{{ route('school.lesson.complete', [$course, $lesson]) }}">
                            @csrf
                            <button type="submit" class="btn-luxe-solid">{{ ui('school.mark_done') }}</button>
                        </form>
                    @endunless
                @else
                    <p class="font-serif italic text-muted">{{ ui('school.login_progress') }} <a href="{{ route('login') }}" class="link-luxe not-italic">{{ ui('school.login') }}</a></p>
                @endauth
            </div>

            <x-site.community :target="$lesson" />

            <nav class="mt-20 flex items-center justify-between gap-6 border-t border-line pt-10">
                @if ($previous)
                    <a href="{{ route('school.lesson', [$course, $previous]) }}" class="link-luxe">← {{ $previous->label() }}</a>
                @else
                    <a href="{{ route('school.course', $course) }}" class="link-luxe">← {{ $course->label() }}</a>
                @endif
                @if ($next)
                    <a href="{{ route('school.lesson', [$course, $next]) }}" class="link-luxe text-right">{{ $next->label() }} →</a>
                @endif
            </nav>
        </article>

        <aside class="space-y-12 lg:col-span-4 lg:col-start-9">
            @if ($lesson->catechismNumbers())
                <section>
                    <p class="eyebrow mb-4">{{ ui('journal.catechism') }}</p>
                    <x-site.catechism-refs :numbers="$lesson->catechismNumbers()" class="text-xl" />
                </section>
            @endif
            @if ($lesson->scripture_refs)
                <section>
                    <p class="eyebrow mb-4">{{ ui('journal.scripture') }}</p>
                    <p class="font-serif text-xl italic">{{ $lesson->scripture_refs }}</p>
                </section>
            @endif
            <section>
                <p class="eyebrow mb-4">{{ $course->label() }}</p>
                <ol class="space-y-2">
                    @foreach ($lessons as $item)
                        <li>
                            <a href="{{ route('school.lesson', [$course, $item]) }}" @class([
                                'block border-l-2 py-1 pl-4 font-serif transition-colors hover:text-camel-strong',
                                'border-camel text-ink' => $item->is($lesson),
                                'border-line text-muted' => ! $item->is($lesson),
                            ])>{{ $item->label() }}</a>
                        </li>
                    @endforeach
                </ol>
            </section>
        </aside>
    </div>
</x-layouts::site>
