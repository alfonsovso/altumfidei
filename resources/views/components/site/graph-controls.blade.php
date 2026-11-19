@props(['target'])

{{-- Zoom / fit / fullscreen controls for a [data-graph] container --}}
<div class="absolute top-5 right-5 z-10 flex flex-col border border-line bg-surface/90 backdrop-blur">
    <button type="button" data-graph-zoom-in="{{ $target }}" class="flex size-10 items-center justify-center text-muted transition-colors hover:text-ink" aria-label="{{ ui('graph.zoom_in') }}" title="{{ ui('graph.zoom_in') }}">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M12 5v14M5 12h14"/></svg>
    </button>
    <button type="button" data-graph-zoom-out="{{ $target }}" class="flex size-10 items-center justify-center border-t border-line text-muted transition-colors hover:text-ink" aria-label="{{ ui('graph.zoom_out') }}" title="{{ ui('graph.zoom_out') }}">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M5 12h14"/></svg>
    </button>
    <button type="button" data-graph-reset="{{ $target }}" class="flex size-10 items-center justify-center border-t border-line text-muted transition-colors hover:text-ink" aria-label="{{ ui('graph.reset') }}" title="{{ ui('graph.reset') }}">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
    </button>
    <button type="button" data-graph-fullscreen="{{ $target }}" class="flex size-10 items-center justify-center border-t border-line text-muted transition-colors hover:text-ink" aria-label="{{ ui('graph.fullscreen') }}" title="{{ ui('graph.fullscreen') }}">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M9 4H4v5M15 4h5v5M9 20H4v-5M15 20h5v-5"/></svg>
    </button>
</div>
