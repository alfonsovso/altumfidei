<x-layouts::app :title="__('Dashboard')">
    <div class="mx-auto w-full max-w-5xl">
        <header class="border-b border-line pb-10">
            <p class="eyebrow">{{ ui('brand.tagline') }}</p>
            <h1 class="mt-4 font-serif text-4xl font-light md:text-5xl">{{ ui('dashboard.greeting', ['name' => auth()->user()->name]) }}</h1>
            <p class="mt-4 max-w-2xl font-serif text-xl font-light italic text-muted">{{ ui('dashboard.intro') }}</p>
        </header>

        <ol class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach ($stages as $stage)
                <li class="frame-gilt arch px-8 pt-20 pb-10 text-center">
                    <x-site.cross class="mx-auto mb-6 h-8 w-auto text-camel" />
                    <p class="eyebrow">{{ ui('stage.label') }} {{ roman($loop->iteration) }}</p>
                    <h2 class="mt-4 font-serif text-3xl font-light">{{ $stage->translate('title') }}</h2>
                    @if ($stage->translate('subtitle'))
                        <p class="mt-2 font-serif text-lg italic text-muted">{{ $stage->translate('subtitle') }}</p>
                    @endif
                    <p class="mt-6 text-sm text-muted">{{ $stage->topics->count() }} {{ ui('stage.topics') }}</p>
                    <a href="{{ route('stages.show', $stage) }}" class="link-luxe mt-6">{{ ui('dashboard.continue') }} →</a>
                </li>
            @endforeach
        </ol>
    </div>
</x-layouts::app>
