@props([
    'title',
    'description',
])

<div class="flex w-full flex-col text-center">
    <h1 class="font-display text-2xl tracking-[0.06em] text-ink">{{ $title }}</h1>
    <p class="mt-3 text-sm font-light text-muted">{{ $description }}</p>
</div>
