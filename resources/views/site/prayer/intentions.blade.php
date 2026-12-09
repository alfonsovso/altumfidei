<x-layouts::site :title="ui('prayer.intentions.title')">
    <x-site.page-header :eyebrow="ui('prayer.title')" :title="ui('prayer.intentions.title')" :subtitle="ui('prayer.intentions.subtitle')" />

    <div class="mx-auto max-w-4xl px-6 py-16">
        @if (session('status'))
            <p class="mb-10 border border-camel/50 bg-sand px-5 py-3 text-center font-serif italic" role="status">{{ session('status') }}</p>
        @endif

        <section class="border border-line bg-sand/40 p-8">
            @auth
                <form method="POST" action="{{ route('prayer.intentions.store') }}" class="space-y-4">
                    @csrf
                    <label for="intention-body" class="eyebrow block">{{ ui('prayer.intentions.label') }}</label>
                    <textarea id="intention-body" name="body" rows="3" required minlength="5" maxlength="600"
                        class="w-full border border-line bg-surface px-4 py-3 font-serif text-lg focus:border-camel focus:outline-none">{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-sm text-crimson">{{ $message }}</p>
                    @enderror
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <label class="flex items-center gap-2 font-serif">
                            <input type="checkbox" name="is_anonymous" value="1" class="accent-camel" @checked(old('is_anonymous'))>
                            {{ ui('prayer.intentions.anonymous') }}
                        </label>
                        <button type="submit" class="btn-luxe">{{ ui('prayer.intentions.submit') }}</button>
                    </div>
                </form>
            @else
                <p class="text-center font-serif italic text-muted">{{ ui('prayer.intentions.login') }} <a href="{{ route('login') }}" class="link-luxe not-italic">{{ ui('school.login') }}</a></p>
            @endauth
        </section>

        <ul class="mt-16 grid gap-8 md:grid-cols-2">
            @forelse ($intentions as $intention)
                <li id="intention-{{ $intention->id }}" data-partial-region class="flex scroll-mt-28 flex-col border-t border-camel/50 pt-6" data-reveal>
                    <p class="flex-1 whitespace-pre-line font-serif text-xl italic leading-relaxed">“{{ $intention->body }}”</p>
                    <p class="mt-4 text-[0.62rem] uppercase tracking-[0.22em] text-muted">{{ $intention->authorName() ?? ui('prayer.intentions.someone') }} · {{ $intention->created_at?->diffForHumans() }}</p>
                    <form method="POST" action="{{ route('prayer.intentions.pray', $intention) }}" class="mt-4 flex items-center gap-4">
                        @csrf
                        <input type="hidden" name="page" value="{{ $intentions->currentPage() }}">
                        @if (in_array($intention->id, $prayed, true))
                            <span class="text-[0.62rem] uppercase tracking-[0.22em] text-camel-strong">✓ {{ ui('prayer.intentions.prayed') }}</span>
                        @else
                            <button type="submit" class="btn-luxe">🙏 {{ ui('prayer.intentions.pray') }}</button>
                        @endif
                        <span class="font-serif italic text-muted">{{ trans_choice(ui('prayer.intentions.count'), $intention->prayers_count, ['count' => $intention->prayers_count]) }}</span>
                    </form>
                </li>
            @empty
                <li class="text-center font-serif text-xl italic text-muted md:col-span-2">{{ ui('prayer.intentions.empty') }}</li>
            @endforelse
        </ul>

        @if ($intentions->hasPages())
            <div class="mt-12">{{ $intentions->links() }}</div>
        @endif
    </div>
</x-layouts::site>
