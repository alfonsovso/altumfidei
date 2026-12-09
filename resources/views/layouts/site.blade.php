<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body data-site class="min-h-screen bg-paper pb-[calc(4rem+env(safe-area-inset-bottom))] font-sans text-ink antialiased lg:pb-0">
        @php
            // One map of the site: five sections with their pages (App\Support\SiteNavigation).
            $sections = \App\Support\SiteNavigation::sections();
            $current = \App\Support\SiteNavigation::current($sections);
            $user = auth()->user();
            $accountUrl = $user ? ($user->isPanelUser() ? route('filament.admin.pages.dashboard') : route('dashboard')) : route('login');
            $accountLabel = $user ? ($user->isPanelUser() ? ui('nav.admin') : ui('nav.account')) : ui('nav.login');
        @endphp

        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:bg-surface focus:px-4 focus:py-2 focus:shadow">{{ ui('nav.skip') }}</a>

        <header class="sticky top-0 z-40 border-t-[3px] border-t-camel bg-paper/90 backdrop-blur-md">
            <div class="mx-auto flex h-16 max-w-7xl items-center gap-4 px-4 sm:px-6 lg:h-[4.5rem] lg:gap-6 lg:px-10">
                <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ ui('brand.name') }}">
                    <x-site.wordmark />
                </a>

                {{-- Desktop: one menu per section, its pages in a panel --}}
                <nav class="mx-auto hidden items-center gap-1 lg:flex" aria-label="{{ ui('nav.menu') }}">
                    @foreach ($sections as $section)
                        <div class="group/menu relative">
                            <a href="{{ route($section['route']) }}"
                               @class([
                                   'flex items-center gap-1.5 px-3 py-2 font-display text-[0.68rem] uppercase tracking-[0.18em] transition-colors',
                                   'text-camel-strong' => $section['active'],
                                   'text-ink hover:text-camel-strong' => ! $section['active'],
                               ])
                               @if ($section['active']) aria-current="true" @endif>
                                {{ $section['label'] }}
                                <x-site.icon name="chevron" class="size-3 opacity-50 transition-transform group-hover/menu:rotate-180" />
                            </a>
                            @if ($section['active'])
                                <span class="pointer-events-none absolute inset-x-3 -bottom-px h-px bg-camel"></span>
                            @endif

                            <div @class([
                                'invisible absolute top-full z-50 w-[34rem] translate-y-2 pt-3 opacity-0 transition duration-200 group-focus-within/menu:visible group-focus-within/menu:translate-y-0 group-focus-within/menu:opacity-100 group-hover/menu:visible group-hover/menu:translate-y-0 group-hover/menu:opacity-100',
                                'left-0' => $loop->index < 2,
                                'left-1/2 -translate-x-1/2' => $loop->index === 2,
                                'right-0' => $loop->index > 2,
                            ])>
                                <div class="grid grid-cols-[13rem_1fr] border border-line bg-surface shadow-[0_24px_60px_-30px_rgb(34_25_15/0.45)]">
                                    <a href="{{ route($section['route']) }}" class="group/door flex flex-col bg-sand/60 p-6 transition-colors hover:bg-sand">
                                        <span class="flex size-11 items-center justify-center rounded-full border border-camel/50 text-camel-strong">
                                            <x-site.icon :name="$section['key']" class="size-5" />
                                        </span>
                                        <span class="mt-4 font-serif text-2xl">{{ $section['label'] }}</span>
                                        <span class="mt-2 flex-1 font-serif text-[0.95rem] leading-snug text-muted">{{ $section['body'] }}</span>
                                        <span class="mt-4 inline-flex items-center gap-2 font-display text-[0.6rem] uppercase tracking-[0.2em] text-camel-strong">
                                            {{ ui('nav.overview') }}
                                            <x-site.icon name="arrow" class="size-3.5 transition-transform group-hover/door:translate-x-1" />
                                        </span>
                                    </a>
                                    <ul class="grid content-start gap-px p-3">
                                        @foreach ($section['links'] as $link)
                                            <li>
                                                <a href="{{ route($link['route']) }}" @class([
                                                    'flex items-center justify-between gap-3 px-3 py-2.5 font-serif text-lg transition-colors hover:bg-sand/60 hover:text-camel-strong',
                                                    'text-camel-strong' => $link['active'],
                                                ])>
                                                    {{ $link['label'] }}
                                                    <span class="text-camel opacity-0 transition-opacity group-hover/menu:opacity-40" aria-hidden="true">›</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </nav>

                <div class="ml-auto flex items-center gap-2 sm:gap-4 lg:ml-0">
                    <button type="button" data-search-open
                            class="group flex items-center gap-3 border border-line bg-surface/70 p-2.5 text-muted transition-colors hover:border-camel hover:text-ink xl:min-w-44 xl:px-3.5 xl:py-2"
                            aria-label="{{ ui('nav.search') }}" title="{{ ui('nav.search') }} (/)">
                        <x-site.icon name="search" class="size-4" />
                        <span class="hidden font-serif text-[0.95rem] italic xl:inline">{{ ui('nav.search') }}…</span>
                        <kbd class="ml-auto hidden border border-line px-1.5 font-sans text-[0.65rem] not-italic text-muted xl:inline">/</kbd>
                    </button>
                    <x-site.controls class="hidden xl:flex" />
                    <a href="{{ $accountUrl }}" class="hidden shrink-0 items-center gap-2 border border-camel/60 px-3 py-2 whitespace-nowrap font-display text-[0.62rem] uppercase tracking-[0.18em] text-camel-strong transition-colors hover:bg-camel hover:text-surface sm:flex" title="{{ $accountLabel }}">
                        <x-site.icon name="user" class="size-4" />
                        <span class="lg:hidden xl:inline">{{ $accountLabel }}</span>
                    </a>
                    <button type="button" class="-mr-1 p-2.5 text-ink lg:hidden" data-mobile-menu-toggle aria-label="{{ ui('nav.menu') }}">
                        <x-site.icon name="menu" class="size-5" />
                    </button>
                </div>
            </div>

            {{-- Section bar: where am I, and the other pages of this section one tap away --}}
            @if ($current)
                <div class="border-y border-line/70 bg-surface/80">
                    <nav class="mx-auto flex max-w-7xl items-center gap-1 overflow-x-auto px-4 [scrollbar-width:none] sm:px-6 lg:px-10" aria-label="{{ $current['label'] }}">
                        <a href="{{ route($current['route']) }}" @class([
                            'mr-2 flex shrink-0 items-center gap-2 border-r border-line py-2.5 pr-4 font-display text-[0.62rem] uppercase tracking-[0.2em] transition-colors',
                            'text-camel-strong' => $current['overview'],
                            'text-ink hover:text-camel-strong' => ! $current['overview'],
                        ])>
                            <x-site.icon :name="$current['key']" class="size-4 text-camel" />
                            {{ $current['label'] }}
                        </a>
                        @foreach ($current['links'] as $link)
                            <a href="{{ route($link['route']) }}"
                               @class([
                                   'relative shrink-0 px-3 py-2.5 font-serif text-[1.02rem] whitespace-nowrap transition-colors',
                                   'text-ink after:absolute after:inset-x-3 after:bottom-0 after:h-0.5 after:bg-camel' => $link['active'],
                                   'text-muted hover:text-ink' => ! $link['active'],
                               ])
                               @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                        @endforeach
                    </nav>
                </div>
            @else
                <div class="h-px bg-line/70"></div>
            @endif
        </header>

        <main id="main">
            {{ $slot }}
        </main>

        @php($footer = site_section('layout.footer'))
        <footer class="mt-24 border-t border-line bg-surface md:mt-32">
            <x-site.ornament class="-translate-y-3" />
            <div class="mx-auto grid max-w-7xl gap-12 px-6 pt-12 pb-16 lg:grid-cols-12 lg:px-10">
                <div class="lg:col-span-4">
                    <x-site.wordmark class="!items-start" />
                    <p class="mt-6 max-w-sm font-serif text-lg leading-relaxed text-muted">
                        {{ $footer?->translate('body') ?? ui('footer.about') }}
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ $accountUrl }}" class="btn-luxe px-5 py-2.5">{{ $accountLabel }}</a>
                        @guest
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="link-luxe">{{ ui('nav.register') }}</a>
                            @endif
                        @endguest
                        @auth
                            <a href="{{ route('notes.index') }}" class="link-luxe">{{ ui('nav.notes') }}</a>
                        @endauth
                    </div>
                </div>
                <nav class="grid grid-cols-2 gap-x-6 gap-y-10 sm:grid-cols-3 lg:col-span-8 lg:grid-cols-5" aria-label="{{ ui('footer.explore') }}">
                    @foreach ($sections as $section)
                        <div>
                            <a href="{{ route($section['route']) }}" class="eyebrow flex items-center gap-2 hover:text-ink">
                                <x-site.icon :name="$section['key']" class="size-4" />
                                {{ $section['label'] }}
                            </a>
                            <ul class="mt-4 space-y-2.5 font-serif text-[1.02rem]">
                                @foreach ($section['links'] as $link)
                                    <li><a href="{{ route($link['route']) }}" class="text-muted transition-colors hover:text-ink">{{ $link['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </nav>
            </div>
            <div class="border-t border-line">
                <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-6 py-6 text-[0.65rem] uppercase tracking-[0.25em] text-muted md:flex-row lg:px-10">
                    <span>&copy; {{ date('Y') }} {{ ui('brand.name') }}. {{ ui('footer.rights') }}</span>
                    <x-site.controls />
                    <span class="font-serif text-sm normal-case italic tracking-normal">{{ $footer?->translate('title') ?? ui('footer.motto') }}</span>
                </div>
            </div>
        </footer>

        {{-- Mobile: the five sections always at hand --}}
        <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-paper/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-md lg:hidden" aria-label="{{ ui('nav.sections') }}">
            <ul class="mx-auto grid h-16 max-w-xl grid-cols-5">
                @foreach ($sections as $section)
                    <li>
                        <a href="{{ route($section['route']) }}" @class([
                            'relative flex h-full flex-col items-center justify-center gap-1 transition-colors',
                            'text-camel-strong' => $section['active'],
                            'text-muted hover:text-ink' => ! $section['active'],
                        ]) @if ($section['active']) aria-current="true" @endif>
                            @if ($section['active'])
                                <span class="absolute inset-x-5 top-0 h-0.5 bg-camel"></span>
                            @endif
                            <x-site.icon :name="$section['key']" class="size-5" />
                            <span class="font-display text-[0.55rem] uppercase tracking-[0.12em]">{{ $section['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- Mobile menu: the whole site, grouped by section --}}
        <div data-mobile-menu class="fixed inset-0 z-50 hidden overflow-y-auto bg-paper">
            <div class="sticky top-0 flex h-16 items-center justify-between border-b border-line bg-paper px-4 sm:px-6">
                <x-site.wordmark />
                <button type="button" data-mobile-menu-toggle class="-mr-1 p-2.5" aria-label="{{ ui('nav.close') }}">
                    <x-site.icon name="close" class="size-5" />
                </button>
            </div>
            <div class="mx-auto max-w-xl px-4 pt-6 pb-16 sm:px-6">
                <form method="GET" action="{{ route('search') }}" role="search" class="flex items-center gap-3 border border-line bg-surface px-4">
                    <x-site.icon name="search" class="size-4 text-muted" />
                    <label for="menu-q" class="sr-only">{{ ui('nav.search') }}</label>
                    <input id="menu-q" type="search" name="q" maxlength="100" placeholder="{{ ui('nav.quick_search') }}" class="w-full bg-transparent py-3 font-serif text-lg focus:outline-none">
                </form>

                <a href="{{ route('home') }}" class="mt-6 flex items-center gap-3 border-b border-line pb-4 font-serif text-2xl">
                    <x-site.icon name="home" class="size-5 text-camel" /> {{ ui('nav.home') }}
                </a>

                @foreach ($sections as $section)
                    <section class="border-b border-line py-5">
                        <a href="{{ route($section['route']) }}" class="flex items-center gap-3 font-serif text-2xl">
                            <x-site.icon :name="$section['key']" class="size-5 text-camel" />
                            {{ $section['label'] }}
                            <x-site.icon name="arrow" class="ml-auto size-4 text-camel" />
                        </a>
                        <ul class="mt-3 flex flex-wrap gap-2 pl-8">
                            @foreach ($section['links'] as $link)
                                <li><a href="{{ route($link['route']) }}" @class(['chip', '!border-camel text-camel-strong' => $link['active']])>{{ $link['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach

                <div class="mt-8 flex flex-wrap items-center justify-between gap-6">
                    <a href="{{ $accountUrl }}" class="btn-luxe-solid">{{ $accountLabel }}</a>
                    <x-site.controls />
                </div>
            </div>
        </div>

        {{-- Quick search: "/" or Ctrl+K from anywhere --}}
        <dialog data-search-dialog class="m-0 mx-auto mt-[12vh] w-[min(40rem,calc(100vw-2rem))] max-w-none border border-line bg-surface p-0 text-ink shadow-[0_30px_80px_-30px_rgb(0_0_0/0.5)] backdrop:bg-deep/50 backdrop:backdrop-blur-sm">
            <form method="GET" action="{{ route('search') }}" role="search" class="flex items-center gap-3 border-b border-line px-5">
                <x-site.icon name="search" class="size-5 text-camel" />
                <label for="quick-q" class="sr-only">{{ ui('nav.search') }}</label>
                <input id="quick-q" type="search" name="q" maxlength="100" placeholder="{{ ui('nav.quick_search') }}" class="w-full bg-transparent py-5 font-serif text-xl focus:outline-none">
                <button type="button" data-search-close class="shrink-0 border border-line px-1.5 py-0.5 font-sans text-[0.65rem] text-muted hover:text-ink">Esc</button>
            </form>
            <div class="p-5">
                <p class="font-serif text-sm italic text-muted">{{ ui('nav.quick_search_hint') }}</p>
                <p class="eyebrow mt-6 mb-3">{{ ui('nav.sections') }}</p>
                <ul class="grid gap-2 sm:grid-cols-2">
                    @foreach ($sections as $section)
                        <li>
                            <a href="{{ route($section['route']) }}" class="group flex items-center gap-3 border border-line px-3 py-2.5 transition-colors hover:border-camel hover:bg-sand/40">
                                <x-site.icon :name="$section['key']" class="size-4 text-camel" />
                                <span class="font-serif text-lg">{{ $section['label'] }}</span>
                                <x-site.icon name="arrow" class="ml-auto size-3.5 text-camel opacity-0 transition-opacity group-hover:opacity-100" />
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{ route('calendar.index') }}" class="group flex items-center gap-3 border border-line px-3 py-2.5 transition-colors hover:border-camel hover:bg-sand/40">
                            <x-site.icon name="calendar" class="size-4 text-camel" />
                            <span class="font-serif text-lg">{{ ui('nav.calendar') }}</span>
                            <x-site.icon name="arrow" class="ml-auto size-3.5 text-camel opacity-0 transition-opacity group-hover:opacity-100" />
                        </a>
                    </li>
                </ul>
            </div>
        </dialog>
    </body>
</html>
