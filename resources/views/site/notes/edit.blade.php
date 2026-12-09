<x-layouts::site :title="$note->title ?: ui('notes.title')">
    @php
        $fields = \App\Http\Controllers\PersonalNoteController::GUIDED_FIELDS[$note->kind->value] ?? [];
    @endphp

    <x-site.page-header :eyebrow="$note->kind->getLabel().' · '.$note->created_at?->isoFormat('LL')" :title="$note->title ?: ui('notes.untitled')" />

    <div class="mx-auto max-w-3xl px-6 py-16">
        @if (session('status'))
            <p class="mb-8 border border-camel/50 bg-sand px-5 py-3 font-serif italic" role="status">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('notes.update', $note) }}" class="space-y-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="kind" value="{{ $note->kind->value }}">
            <div>
                <label for="note-title" class="eyebrow block">{{ ui('notes.fields.title') }}</label>
                <input id="note-title" name="title" maxlength="255" value="{{ old('title', $note->title) }}"
                    class="mt-2 w-full border border-line bg-surface px-4 py-2 font-serif text-xl focus:border-camel focus:outline-none">
            </div>
            @foreach ($fields as $field)
                <div>
                    <label for="note-{{ $field }}" class="eyebrow block">{{ ui('notes.fields.'.$field) }}</label>
                    <textarea id="note-{{ $field }}" name="data[{{ $field }}]" rows="{{ $field === 'passage' ? 1 : 4 }}" maxlength="5000"
                        class="mt-2 w-full border border-line bg-surface px-4 py-3 font-serif focus:border-camel focus:outline-none">{{ old('data.'.$field, $note->data[$field] ?? '') }}</textarea>
                </div>
            @endforeach
            <div>
                <label for="note-body" class="eyebrow block">{{ $fields ? ui('notes.fields.extra') : ui('notes.fields.body') }}</label>
                <textarea id="note-body" name="body" rows="{{ $fields ? 4 : 14 }}" maxlength="20000"
                    class="mt-2 w-full border border-line bg-surface px-4 py-3 font-serif text-lg focus:border-camel focus:outline-none">{{ old('body', $note->body) }}</textarea>
                @error('body')
                    <p class="mt-2 text-sm text-crimson">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('notes.index') }}" class="link-luxe">← {{ ui('notes.title') }}</a>
                <button type="submit" class="btn-luxe-solid">{{ ui('notes.save') }}</button>
            </div>
        </form>

        <form method="POST" action="{{ route('notes.destroy', $note) }}" class="mt-16 border-t border-line pt-8 text-right" onsubmit="return confirm(@js(ui('notes.delete_confirm')))">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-[0.62rem] uppercase tracking-[0.22em] text-crimson hover:underline">{{ ui('notes.delete') }}</button>
        </form>
    </div>
</x-layouts::site>
