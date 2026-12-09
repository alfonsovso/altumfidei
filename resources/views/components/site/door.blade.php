@props([
    'href',
    'title',
    'body' => null,
    'icon' => null,
    'numeral' => null,
    'eyebrow' => null,
    'meta' => null,
    'featured' => false,
])

{{--
    A door of the site: icon, numeral, title, short text and a footer line.
    "featured" is the dark chapel-at-night variant for the main door of a group.
    The whole card is clickable; anything in the slot sits above that link.
--}}
<div {{ $attributes->class([
    'group relative flex flex-col overflow-hidden transition-[border-color,box-shadow]',
    'bg-deep p-8 text-on-deep lg:p-10' => $featured,
    'border border-line bg-surface p-7 hover:border-camel/70 hover:shadow-[0_18px_50px_-30px_var(--af-accent)]' => ! $featured,
]) }} data-reveal>
    @if ($featured)
        <div class="glory pointer-events-none absolute -right-28 -bottom-28 size-80 opacity-60 transition-transform duration-[2s] group-hover:rotate-12" aria-hidden="true"></div>
    @endif

    <span class="relative flex items-center justify-between">
        @if ($icon)
            <span @class([
                'flex items-center justify-center rounded-full border transition-colors',
                'size-12 border-[#d4af62]/60 text-[#d4af62]' => $featured,
                'size-11 border-camel/50 bg-sand/50 text-camel-strong group-hover:bg-camel group-hover:text-surface' => ! $featured,
            ])>
                <x-site.icon :name="$icon" @class(['size-6' => $featured, 'size-5' => ! $featured]) />
            </span>
        @endif
        @if ($numeral)
            <span @class(['font-display text-sm', 'text-[#d4af62]' => $featured, 'text-camel-strong' => ! $featured])>{{ $numeral }}</span>
        @endif
    </span>

    @if ($eyebrow)
        <span @class(['relative mt-6 font-display text-[0.62rem] uppercase tracking-[0.22em]', 'text-[#d4af62]' => $featured, 'text-camel-strong' => ! $featured])>{{ $eyebrow }}</span>
    @endif

    <a href="{{ $href }}" @class([
        'font-serif font-light after:absolute after:inset-0',
        'mt-2' => $eyebrow,
        'mt-6' => ! $eyebrow,
        'text-3xl hover:text-[#d4af62] md:text-4xl' => $featured,
        'text-2xl group-hover:text-camel-strong' => ! $featured,
    ])>{{ $title }}</a>

    @if ($body)
        <p @class(['relative mt-3 font-serif text-lg leading-relaxed', 'text-on-deep/75' => $featured, 'text-muted' => ! $featured])>{{ $body }}</p>
    @endif

    @if (! $slot->isEmpty())
        <div class="relative z-10 mt-auto pt-8">{{ $slot }}</div>
    @else
        <span @class([
            'relative mt-auto flex items-center justify-between gap-3 pt-6 text-[0.62rem] uppercase tracking-[0.2em]',
            'text-on-deep/60' => $featured,
            'text-muted' => ! $featured,
        ])>
            <span>{{ $meta }}</span>
            <x-site.icon name="arrow" @class(['size-4 transition-transform group-hover:translate-x-1', 'text-[#d4af62]' => $featured, 'text-camel' => ! $featured]) />
        </span>
    @endif
</div>
