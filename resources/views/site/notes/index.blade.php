<x-layouts::site :title="ui('notes.title')">
    <x-site.page-header :eyebrow="ui('notes.eyebrow')" :title="ui('notes.title')" :subtitle="ui('notes.subtitle')" />

    <div class="mx-auto grid max-w-6xl gap-16 px-6 py-16 lg:grid-cols-12">
        <section class="lg:col-span-7">
            @if (session('status'))
                <p class="mb-8 border border-camel/50 bg-sand px-5 py-3 font-serif italic" role="status">{{ session('status') }}</p>
            @endif

            <nav class="mb-8 flex flex-wrap gap-x-6 gap-y-2 text-[0.62rem] uppercase tracking-[0.22em]">
                <a href="{{ route('notes.index') }}" @class(['hover:text-camel-strong', 'text-camel-strong' => ! $kind, 'text-muted' => $kind])>{{ ui('journal.all') }}</a>
                @foreach (\App\Enums\NoteKind::cases() as $case)
                    <a href="{{ route('notes.index', ['tipo' => $case->value]) }}" @class(['hover:text-camel-strong', 'text-camel-strong' => $kind === $case, 'text-muted' => $kind !== $case])>{{ $case->getLabel() }}</a>
                @endforeach
            </nav>

            <ul class="border-t border-line">
                @forelse ($notes as $note)
                    <li class="border-b border-line">
                        <a href="{{ route('notes.edit', $note) }}" class="group block py-5">
                            <span class="text-[0.6rem] uppercase tracking-[0.22em] text-muted">{{ $note->kind->getLabel() }} · {{ $note->created_at?->isoFormat('ll') }}</span>
                            <span class="mt-1 block font-serif text-xl transition-colors group-hover:text-camel-strong">{{ $note->title ?: str($note->body ?? collect($note->data ?? [])->filter()->first() ?? '')->limit(70) }}</span>
                        </a>
                    </li>
                @empty
                    <li class="py-8 font-serif text-lg italic text-muted">{{ ui('notes.empty') }}</li>
                @endforelse
            </ul>

            @if ($notes->hasPages())
                <div class="mt-10">{{ $notes->links() }}</div>
            @endif
        </section>

        <aside class="lg:col-span-5">
            <div class="border border-line bg-sand/40 p-8">
                <p class="eyebrow">{{ ui('notes.new') }}</p>
                <form method="POST" action="{{ route('notes.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="kind" value="free">
                    <label for="note-title" class="sr-only">{{ ui('notes.fields.title') }}</label>
                    <input id="note-title" name="title" maxlength="255" value="{{ old('title') }}" placeholder="{{ ui('notes.fields.title') }}"
                        class="w-full border border-line bg-surface px-4 py-2 font-serif text-lg focus:border-camel focus:outline-none">
                    <label for="note-body" class="sr-only">{{ ui('notes.fields.body') }}</label>
                    <textarea id="note-body" name="body" rows="8" maxlength="20000" placeholder="{{ ui('notes.placeholder') }}"
                        class="w-full border border-line bg-surface px-4 py-3 font-serif focus:border-camel focus:outline-none">{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-sm text-crimson">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="btn-luxe-solid">{{ ui('notes.save') }}</button>
                </form>
                <p class="mt-6 font-serif text-sm italic text-muted">{{ ui('notes.private_hint') }}</p>
                <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 border-t border-line pt-5">
                    <a href="{{ route('prayer.lectio') }}" class="link-luxe">{{ ui('prayer.lectio.title') }} →</a>
                    <a href="{{ route('prayer.discernment') }}" class="link-luxe">{{ ui('prayer.discernment.title') }} →</a>
                </div>
            </div>
        </aside>
    </div>
</x-layouts::site>
