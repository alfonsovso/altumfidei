@props(['target'])

@php
    $settings = \App\Support\SiteSettings::all();
    $type = $target::communityAlias();
    $thread = $settings['comments_enabled'] ? $target->approvedThread() : collect();
    $average = $settings['ratings_enabled'] ? $target->averageRating() : null;
    $ratingsCount = $settings['ratings_enabled'] ? $target->ratings()->count() : 0;
    $myStars = $settings['ratings_enabled'] && auth()->check()
        ? (int) $target->ratings()->where('user_id', auth()->id())->value('stars')
        : 0;
    $commentAction = route('community.comment', [$type, $target->getKey()]);
@endphp

@if ($settings['comments_enabled'] || $settings['ratings_enabled'])
    <section id="community" data-partial-region class="mt-20 scroll-mt-28 border-t border-line pt-12">
        <div class="flex flex-wrap items-baseline justify-between gap-4">
            <p class="eyebrow">{{ ui('community.on_this_page') }}</p>
            <a href="{{ route('community.guidelines') }}" class="link-luxe text-sm">{{ ui('community.guidelines_link') }}</a>
        </div>

        @if (session('community_status'))
            <p class="mt-6 border border-camel/50 bg-sand px-5 py-3 font-serif italic" role="status">{{ session('community_status') }}</p>
        @endif

        {{-- Rating --}}
        @if ($settings['ratings_enabled'])
            <div class="mt-8 flex flex-wrap items-center gap-x-8 gap-y-4 border-y border-line py-6">
                <div>
                    <p class="text-[0.6rem] uppercase tracking-[0.22em] text-muted">{{ ui('ratings.title') }}</p>
                    <p class="mt-1 font-serif text-2xl">
                        @if ($average)
                            <span class="text-camel-strong" aria-hidden="true">{{ str_repeat('★', (int) round($average)) }}<span class="text-line">{{ str_repeat('★', 5 - (int) round($average)) }}</span></span>
                            <span class="ml-2 text-lg">{{ number_format($average, 1) }}</span>
                            <span class="ml-1 text-sm italic text-muted">({{ trans_choice(ui('ratings.count'), $ratingsCount, ['count' => $ratingsCount]) }})</span>
                        @else
                            <span class="text-lg italic text-muted">{{ ui('ratings.none') }}</span>
                        @endif
                    </p>
                </div>
                @auth
                    <form method="POST" action="{{ route('community.rate', [$type, $target->getKey()]) }}" class="flex items-center gap-1" aria-label="{{ ui('ratings.yours') }}">
                        @csrf
                        <span class="mr-3 text-[0.6rem] uppercase tracking-[0.22em] text-muted">{{ ui('ratings.yours') }}</span>
                        @foreach (range(1, 5) as $star)
                            <button type="submit" name="stars" value="{{ $star }}"
                                class="text-2xl leading-none transition-colors hover:text-camel-strong {{ $star <= $myStars ? 'text-camel-strong' : 'text-line' }}"
                                title="{{ trans_choice(ui('ratings.stars'), $star, ['count' => $star]) }}">★</button>
                        @endforeach
                    </form>
                @endauth
            </div>
        @endif

        {{-- Thread --}}
        @if ($settings['comments_enabled'])
            <ul class="mt-10 space-y-10">
                @forelse ($thread as $comment)
                    <li id="comment-{{ $comment->id }}" @class([
                        'border-l-2 pl-6',
                        'border-camel/40' => ! $comment->isCorrection(),
                        'border-crimson/50 bg-crimson/[0.03] py-3 pr-4' => $comment->isCorrection(),
                    ])>
                        <p class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[0.62rem] uppercase tracking-[0.22em] text-muted">
                            <span>{{ $comment->user?->name }} · {{ $comment->created_at?->isoFormat('ll') }}</span>
                            @if ($comment->isCorrection())
                                <span class="border border-crimson/50 px-2 py-0.5 text-crimson">{{ ui('comments.kinds.correction') }}</span>
                                @if ($comment->is_accepted)
                                    <span class="border border-camel/60 bg-camel/10 px-2 py-0.5 text-camel-strong">✓ {{ ui('comments.accepted') }}</span>
                                @endif
                            @endif
                        </p>
                        <p class="mt-2 whitespace-pre-line font-serif text-lg leading-relaxed">{{ $comment->body }}</p>
                        @if ($comment->source)
                            <p class="mt-2 font-serif text-sm italic text-muted">{{ ui('comments.source') }}: {{ $comment->source }}</p>
                        @endif

                        @if ($comment->replies->isNotEmpty())
                            <ul class="mt-6 space-y-6 border-l border-line pl-6">
                                @foreach ($comment->replies as $reply)
                                    <li id="comment-{{ $reply->id }}">
                                        <p class="text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ $reply->user?->name }} · {{ $reply->created_at?->isoFormat('ll') }}</p>
                                        <p class="mt-1 whitespace-pre-line font-serif leading-relaxed">{{ $reply->body }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @auth
                            <details class="mt-4">
                                <summary class="cursor-pointer list-none text-[0.62rem] uppercase tracking-[0.22em] text-camel-strong hover:underline">{{ ui('comments.reply') }}</summary>
                                <form method="POST" action="{{ $commentAction }}" class="mt-3 space-y-3">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                    <textarea name="body" rows="2" required minlength="3" maxlength="2000" aria-label="{{ ui('comments.reply') }}"
                                        class="w-full border border-line bg-surface px-4 py-2 font-serif focus:border-camel focus:outline-none"></textarea>
                                    <button type="submit" class="btn-luxe">{{ ui('comments.reply_submit') }}</button>
                                </form>
                            </details>
                        @endauth
                    </li>
                @empty
                    <li class="font-serif italic text-muted">{{ ui('comments.empty') }}</li>
                @endforelse
            </ul>

            @auth
                <form method="POST" action="{{ $commentAction }}" class="mt-12 space-y-4" data-comment-form>
                    @csrf
                    @if ($settings['corrections_enabled'])
                        <fieldset class="flex flex-wrap gap-6">
                            <legend class="eyebrow mb-3 block">{{ ui('comments.what') }}</legend>
                            @foreach (['comment', 'correction'] as $kind)
                                <label class="flex cursor-pointer items-center gap-2 font-serif text-lg">
                                    <input type="radio" name="kind" value="{{ $kind }}" @checked(old('kind', 'comment') === $kind) class="accent-camel">
                                    {{ ui('comments.kinds.'.$kind) }}
                                </label>
                            @endforeach
                        </fieldset>
                    @endif
                    <label for="comment-body-{{ $type }}" class="eyebrow block">{{ ui('comments.label') }}</label>
                    <textarea id="comment-body-{{ $type }}" name="body" rows="4" required minlength="3" maxlength="2000"
                        class="w-full border border-line bg-surface px-4 py-3 font-serif text-lg focus:border-camel focus:outline-none">{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-sm text-crimson">{{ $message }}</p>
                    @enderror
                    @if ($settings['corrections_enabled'])
                        <div data-correction-field @class(['hidden' => old('kind') !== 'correction'])>
                            <label for="comment-source-{{ $type }}" class="eyebrow block">{{ ui('comments.source_label') }}</label>
                            <input id="comment-source-{{ $type }}" type="text" name="source" maxlength="500" value="{{ old('source') }}" placeholder="{{ ui('comments.source_placeholder') }}"
                                class="mt-2 w-full border border-line bg-surface px-4 py-2 font-serif focus:border-camel focus:outline-none">
                            <p class="mt-2 font-serif text-sm italic text-muted">{{ ui('comments.correction_help') }}</p>
                        </div>
                    @endif
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <p class="font-serif text-sm italic text-muted">{{ $settings['comments_require_approval'] ? ui('comments.moderation') : ui('comments.charity') }}</p>
                        <button type="submit" class="btn-luxe">{{ ui('comments.submit') }}</button>
                    </div>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-luxe mt-10">{{ ui('comments.login') }}</a>
            @endauth
        @endif
    </section>
@endif
