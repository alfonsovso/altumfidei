@props(['title', 'body' => null, 'numeral' => null])

{{-- Heading of a group of doors: numeral medallion, title and a hairline to the edge. --}}
<div {{ $attributes->class(['mb-8 flex items-center gap-5']) }} data-reveal>
    @if ($numeral)
        <span class="flex size-11 shrink-0 items-center justify-center rounded-full border border-camel font-display text-xs text-camel-strong">{{ $numeral }}</span>
    @endif
    <div class="min-w-0">
        <h2 class="font-display text-xl tracking-[0.06em] md:text-2xl">{{ $title }}</h2>
        @if ($body)
            <p class="mt-1 font-serif text-base italic text-muted md:text-lg">{{ $body }}</p>
        @endif
    </div>
    <span class="hidden h-px flex-1 bg-gradient-to-r from-line to-transparent md:block" aria-hidden="true"></span>
</div>
