{{-- Gilded divider: rule · cross · rule --}}
<div {{ $attributes->class(['flex items-center justify-center gap-4 text-camel']) }} aria-hidden="true">
    <span class="h-px w-16 bg-gradient-to-r from-transparent to-current md:w-24"></span>
    <span class="size-1 rotate-45 bg-current"></span>
    <x-site.cross class="h-6 w-auto" />
    <span class="size-1 rotate-45 bg-current"></span>
    <span class="h-px w-16 bg-gradient-to-l from-transparent to-current md:w-24"></span>
</div>
