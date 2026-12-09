@props(['reflection'])

<span {{ $attributes->class('inline-flex flex-wrap items-center gap-2') }}>
    <span class="border border-line bg-sand/60 px-2.5 py-1 text-[0.6rem] uppercase tracking-[0.2em] text-ink">{{ $reflection->type->getLabel() }}</span>
    @if ($reflection->doubt_status)
        <span @class([
            'px-2.5 py-1 text-[0.6rem] uppercase tracking-[0.2em]',
            'border border-crimson/50 text-crimson' => $reflection->doubt_status === \App\Enums\DoubtStatus::Open,
            'border border-camel/60 bg-camel/10 text-camel-strong' => $reflection->doubt_status === \App\Enums\DoubtStatus::Resolved,
        ])>{{ $reflection->doubt_status->getLabel() }}</span>
    @endif
</span>
