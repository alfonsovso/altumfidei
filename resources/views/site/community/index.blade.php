<x-layouts::site :title="ui('community.title')">
    @php
        $header = site_section('community.header');
        $settings = \App\Support\SiteSettings::all();
    @endphp

    <x-site.page-header :section="$header" :title="$header?->translate('title') ?? ui('community.title')" :subtitle="$header?->translate('subtitle') ?? ui('community.subtitle')">
        <a href="{{ route('community.guidelines') }}" class="link-luxe mt-10">{{ ui('community.guidelines_link') }}</a>
    </x-site.page-header>

    @if (session('community_status'))
        <p class="mx-auto mt-10 max-w-3xl border border-camel/50 bg-sand px-5 py-3 text-center font-serif italic" role="status">{{ session('community_status') }}</p>
    @endif

    <div class="mx-auto grid max-w-7xl gap-16 px-6 py-20 lg:grid-cols-12 lg:px-10">
        {{-- Latest conversation --}}
        <section class="lg:col-span-7">
            <p class="eyebrow">{{ ui('community.latest') }}</p>
            <ul class="mt-8 space-y-8">
                @forelse ($comments as $comment)
                    <li class="border-l-2 pl-6 {{ $comment->isCorrection() ? 'border-crimson/50' : 'border-camel/40' }}" data-reveal>
                        <p class="text-[0.62rem] uppercase tracking-[0.22em] text-muted">
                            {{ $comment->user?->name }} · {{ $comment->created_at?->diffForHumans() }}
                            @if ($comment->isCorrection())
                                · <span class="text-crimson">{{ ui('comments.kinds.correction') }}</span>
                            @endif
                        </p>
                        <p class="mt-2 line-clamp-4 whitespace-pre-line font-serif text-lg leading-relaxed">{{ $comment->body }}</p>
                        <a href="{{ $comment->commentable->communityUrl() }}#comment-{{ $comment->id }}" class="link-luxe mt-3 text-sm">{{ ui('community.in', ['title' => $comment->targetLabel()]) }} →</a>
                    </li>
                @empty
                    <li class="border border-dashed border-line p-8 text-center">
                        <p class="font-serif text-lg italic text-muted">{{ ui('community.empty') }}</p>
                        <p class="mt-5 flex flex-wrap justify-center gap-x-8 gap-y-3">
                            <a href="{{ route('journal.index') }}" class="link-luxe">{{ ui('nav.journal') }} →</a>
                            <a href="{{ route('stages.index') }}" class="link-luxe">{{ ui('nav.route') }} →</a>
                        </p>
                    </li>
                @endforelse
            </ul>
        </section>

        <aside class="space-y-14 lg:col-span-4 lg:col-start-9">
            @if ($doubts->isNotEmpty())
                <section>
                    <p class="eyebrow">{{ ui('community.open_doubts') }}</p>
                    <p class="mt-3 font-serif italic text-muted">{{ ui('community.open_doubts_help') }}</p>
                    <ul class="mt-5 space-y-3">
                        @foreach ($doubts as $doubt)
                            <li><a href="{{ route('journal.show', $doubt) }}#community" class="font-serif text-lg transition-colors hover:text-camel-strong">{{ $doubt->label() }}</a></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($readerQuestions->isNotEmpty())
                <section>
                    <p class="eyebrow">{{ ui('community.reader_questions') }}</p>
                    <ul class="mt-5 space-y-3">
                        @foreach ($readerQuestions as $question)
                            <li><a href="{{ route('questions.show', $question) }}" class="font-serif text-lg transition-colors hover:text-camel-strong">{{ $question->label() }}</a></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($settings['prayer_wall_enabled'])
                <section>
                    <p class="eyebrow">{{ ui('prayer.intentions.title') }}</p>
                    <ul class="mt-5 space-y-4">
                        @foreach ($intentions as $intention)
                            <li class="font-serif italic text-muted">“{{ str($intention->body)->limit(140) }}”</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('prayer.intentions') }}" class="link-luxe mt-5">{{ ui('prayer.intentions.go') }} →</a>
                </section>
            @endif

            @if ($settings['reader_questions_enabled'])
                <section id="ask" class="scroll-mt-28 border border-line bg-sand/40 p-8">
                    <p class="eyebrow">{{ ui('community.ask.title') }}</p>
                    <p class="mt-3 font-serif italic text-muted">{{ ui('community.ask.help') }}</p>
                    @auth
                        <form method="POST" action="{{ route('questions.store') }}" class="mt-6 space-y-4">
                            @csrf
                            <label for="ask-question" class="sr-only">{{ ui('community.ask.question') }}</label>
                            <input id="ask-question" name="question" required minlength="10" maxlength="500" value="{{ old('question') }}" placeholder="{{ ui('community.ask.question') }}"
                                class="w-full border border-line bg-surface px-4 py-3 font-serif text-lg focus:border-camel focus:outline-none">
                            @error('question')
                                <p class="text-sm text-crimson">{{ $message }}</p>
                            @enderror
                            <label for="ask-details" class="sr-only">{{ ui('community.ask.details') }}</label>
                            <textarea id="ask-details" name="details" rows="4" maxlength="3000" placeholder="{{ ui('community.ask.details') }}"
                                class="w-full border border-line bg-surface px-4 py-3 font-serif focus:border-camel focus:outline-none">{{ old('details') }}</textarea>
                            <button type="submit" class="btn-luxe">{{ ui('community.ask.submit') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-luxe mt-6">{{ ui('comments.login') }}</a>
                    @endauth
                </section>
            @endif
        </aside>
    </div>
</x-layouts::site>
