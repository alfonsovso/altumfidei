@props(['authority' => null])

@if ($authority instanceof \App\Enums\Authority)
    <span {{ $attributes->class([
        'inline-flex items-center gap-2 border px-2.5 py-1 text-[0.6rem] uppercase tracking-[0.2em]',
        'border-camel/60 text-camel-strong' => $authority === \App\Enums\Authority::Teaching,
        'border-line text-muted' => $authority === \App\Enums\Authority::Opinion,
        'border-crimson/40 text-crimson' => $authority === \App\Enums\Authority::Testimony,
    ]) }} title="{{ ui('authority.help.'.$authority->value) }}">
        <span aria-hidden="true">{{ match ($authority) { \App\Enums\Authority::Teaching => '✠', \App\Enums\Authority::Opinion => '✎', \App\Enums\Authority::Testimony => '❦' } }}</span>
        {{ $authority->getLabel() }}
    </span>
@endif
