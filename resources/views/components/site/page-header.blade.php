@props(['section' => null, 'eyebrow' => null, 'title' => null, 'subtitle' => null])

<section class="relative isolate overflow-hidden border-b border-line">
    {{-- Faint rays of glory and an arch behind the title --}}
    <div class="glory pointer-events-none absolute top-1/2 left-1/2 -z-10 size-[44rem] -translate-x-1/2 -translate-y-1/2 opacity-40" aria-hidden="true"></div>
    <div class="arch pointer-events-none absolute inset-x-0 top-8 bottom-0 -z-10 mx-auto max-w-3xl border border-b-0 border-camel/25 bg-gradient-to-b from-surface/70 to-transparent" aria-hidden="true"></div>

    <div class="mx-auto max-w-4xl px-6 pt-16 pb-14 text-center md:pt-24 md:pb-20">
        @if ($eyebrow ?? $section?->translate('eyebrow'))
            <p class="eyebrow mb-6">{{ $eyebrow ?? $section?->translate('eyebrow') }}</p>
        @endif
        <h1 class="display text-4xl text-balance md:text-6xl">{{ $title ?? $section?->translate('title') }}</h1>
        <x-site.ornament class="mt-7" />
        @if ($subtitle ?? $section?->translate('subtitle'))
            <p class="mx-auto mt-6 max-w-2xl font-serif text-xl font-light text-balance italic text-muted md:text-2xl">{{ $subtitle ?? $section?->translate('subtitle') }}</p>
        @endif
        @if ($section?->translate('body'))
            <p class="mx-auto mt-6 max-w-2xl font-light leading-relaxed text-muted">{{ $section->translate('body') }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
