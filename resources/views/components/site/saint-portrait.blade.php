@props(['saint', 'locked' => false])

{{-- Arched portrait. Without a photo, a gilded cross on lapis stands in. --}}
<div {{ $attributes->class(['arch relative overflow-hidden border border-camel/60 bg-deep']) }}>
    @if ($saint->portrait_path)
        <img src="{{ Storage::url($saint->portrait_path) }}" alt="{{ $saint->label() }}" loading="lazy"
             @class(['size-full object-cover transition duration-700', 'blur-md grayscale scale-110 opacity-40' => $locked, 'group-hover:scale-105' => ! $locked])>
    @else
        <div class="flex size-full items-center justify-center">
            <div class="glory absolute inset-0 opacity-70"></div>
            <x-site.cross class="relative h-1/3 w-auto text-[#d4af62]" />
        </div>
    @endif

    @if ($locked)
        <div class="absolute inset-0 flex flex-col items-center justify-center gap-3 bg-deep/55 text-[#d4af62]">
            <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><rect x="5" y="11" width="14" height="10" rx="1"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
            <span class="font-display text-[0.65rem] uppercase tracking-luxe">{{ ui('saints.locked') }}</span>
        </div>
    @endif
</div>
