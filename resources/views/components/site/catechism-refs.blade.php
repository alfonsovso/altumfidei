@props(['numbers' => []])

{{-- Links to the Catechism cross-reference pages: "CIC 27 · 28 · 1700" --}}
@if (count($numbers))
    <span {{ $attributes->class(['inline-flex flex-wrap items-baseline gap-x-2 gap-y-1']) }}>
        <span class="text-[0.62rem] uppercase tracking-[0.22em] text-muted">CIC</span>
        @foreach ($numbers as $number)
            <a href="{{ route('catechism.show', $number) }}" class="font-serif text-camel-strong underline decoration-camel/40 underline-offset-4 hover:decoration-camel">{{ $number }}</a>
        @endforeach
    </span>
@endif
