@props(['section' => null, 'eyebrow' => null, 'title' => null, 'subtitle' => null])

<section class="border-b border-line">
    <div class="mx-auto max-w-5xl px-6 py-24 text-center md:py-32">
        @if ($eyebrow ?? $section?->translate('eyebrow'))
            <p class="eyebrow mb-8">{{ $eyebrow ?? $section?->translate('eyebrow') }}</p>
        @endif
        <h1 class="display text-4xl md:text-6xl">{{ $title ?? $section?->translate('title') }}</h1>
        <x-site.ornament class="mt-8" />
        @if ($subtitle ?? $section?->translate('subtitle'))
            <p class="mt-8 font-serif text-2xl font-light italic text-muted">{{ $subtitle ?? $section?->translate('subtitle') }}</p>
        @endif
        @if ($section?->translate('body'))
            <p class="mx-auto mt-8 max-w-2xl font-light leading-relaxed text-muted">{{ $section->translate('body') }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
