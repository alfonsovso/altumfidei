@props(['size' => 'base'])

<span {{ $attributes->class(['inline-flex items-center gap-3 leading-none']) }}>
    <x-site.cross @class([
        'w-auto text-camel',
        'h-8' => $size === 'base',
        'h-12' => $size === 'lg',
    ]) />
    <span class="inline-flex flex-col items-start">
        <span @class([
            'font-display font-medium uppercase tracking-[0.22em] text-ink',
            'text-lg md:text-xl' => $size === 'base',
            'text-2xl md:text-3xl' => $size === 'lg',
        ])>{{ ui('brand.name') }}</span>
        <span class="mt-1 font-serif text-[0.8rem] italic tracking-[0.08em] text-muted">{{ ui('brand.tagline') }}</span>
    </span>
</span>
