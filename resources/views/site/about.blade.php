<x-layouts::site :title="ui('about.title')">
    @php
        $header = site_section('about.header');
        $chapters = collect(['about.beginning', 'about.why', 'about.today'])->map(fn ($key) => site_section($key))->filter();
        $closing = site_section('about.closing');
    @endphp

    <x-site.page-header :section="$header" :title="$header?->translate('title') ?? ui('about.title')" />

    <div class="mx-auto max-w-3xl px-6 py-20">
        @foreach ($chapters as $chapter)
            <section class="border-b border-line py-14 first:pt-0 last:border-b-0" data-reveal>
                @if ($chapter->translate('eyebrow'))
                    <p class="eyebrow">{{ $chapter->translate('eyebrow') }}</p>
                @endif
                @if ($chapter->translate('title'))
                    <h2 class="mt-4 font-serif text-4xl font-light">{{ $chapter->translate('title') }}</h2>
                @endif
                @if ($chapter->image_path)
                    <img src="{{ Storage::url($chapter->image_path) }}" alt="" class="frame-gilt mt-8 w-full object-cover">
                @endif
                <div class="prose-luxe mt-8">{!! nl2br(e($chapter->translate('body'))) !!}</div>
            </section>
        @endforeach
    </div>

    @if ($milestones->isNotEmpty())
        <section class="border-t border-line bg-sand/30">
            <div class="mx-auto max-w-4xl px-6 py-24">
                <div class="text-center">
                    <p class="eyebrow">{{ ui('about.timeline_eyebrow') }}</p>
                    <h2 class="display mt-6 text-4xl">{{ ui('about.timeline_title') }}</h2>
                    <x-site.ornament class="mt-8" />
                </div>
                <ol class="relative mt-16 space-y-14 border-l border-camel/40 pl-10">
                    @foreach ($milestones as $milestone)
                        <li id="milestone-{{ $milestone->id }}" class="relative scroll-mt-28" data-reveal>
                            <span class="absolute -left-[2.85rem] top-1.5 h-3 w-3 rotate-45 border border-camel bg-surface" aria-hidden="true"></span>
                            @if ($milestone->when())
                                <p class="eyebrow">{{ $milestone->when() }}</p>
                            @endif
                            <h3 class="mt-3 font-serif text-3xl font-light">{{ $milestone->label() }}</h3>
                            @if ($milestone->translate('body'))
                                <div class="prose-luxe mt-4">{!! nl2br(e($milestone->translate('body'))) !!}</div>
                            @endif
                            @if ($milestone->reflections->isNotEmpty())
                                <ul class="mt-5 flex flex-wrap gap-x-6 gap-y-2">
                                    @foreach ($milestone->reflections as $entry)
                                        <li><a href="{{ route('journal.show', $entry) }}" class="link-luxe">{{ $entry->label() }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @if ($closing)
        <section class="mx-auto max-w-3xl px-6 pb-10 text-center" data-reveal>
            <x-site.ornament class="mb-10" />
            <blockquote class="font-serif text-3xl font-light italic leading-snug">“{{ $closing->translate('body') }}”</blockquote>
            @if ($closing->translate('title'))
                <p class="eyebrow mt-8">{{ $closing->translate('title') }}</p>
            @endif
            @if ($closing->translate('cta_label') && $closing->cta_url)
                <a href="{{ url($closing->cta_url) }}" class="btn-luxe mt-12">{{ $closing->translate('cta_label') }}</a>
            @endif
        </section>
    @endif
</x-layouts::site>
