<x-layouts::site :title="ui('community.guidelines.title')">
    @php
        $section = site_section('community.guidelines');
    @endphp

    <x-site.page-header :eyebrow="ui('community.title')" :title="$section?->translate('title') ?? ui('community.guidelines.title')" :subtitle="$section?->translate('subtitle')" />

    <div class="mx-auto max-w-3xl px-6 py-20">
        @if ($section?->translate('body'))
            <div class="prose-luxe">{!! nl2br(e($section->translate('body'))) !!}</div>
        @else
            <ol class="space-y-8">
                @foreach (['charity', 'truth', 'sources', 'authority', 'privacy'] as $rule)
                    <li class="flex gap-6">
                        <span class="font-display text-camel-strong">{{ roman($loop->iteration) }}</span>
                        <div>
                            <p class="font-serif text-2xl">{{ ui('community.guidelines.rules.'.$rule.'.title') }}</p>
                            <p class="mt-2 font-serif text-lg leading-relaxed text-muted">{{ ui('community.guidelines.rules.'.$rule.'.body') }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif

        <div class="mt-16 border-t border-line pt-10">
            <p class="eyebrow mb-6">{{ ui('community.guidelines.authority_title') }}</p>
            <ul class="space-y-5">
                @foreach (\App\Enums\Authority::cases() as $authority)
                    <li class="flex flex-wrap items-baseline gap-4">
                        <x-site.authority :authority="$authority" />
                        <span class="font-serif text-lg text-muted">{{ ui('authority.help.'.$authority->value) }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <a href="{{ route('community.index') }}" class="link-luxe mt-16">← {{ ui('community.title') }}</a>
    </div>
</x-layouts::site>
