<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink antialiased">
        @php
            $navigation = [
                ['route' => 'home', 'label' => ui('nav.home'), 'active' => request()->routeIs('home')],
                ['route' => 'stages.index', 'label' => ui('nav.route'), 'active' => request()->routeIs('stages.*', 'topics.*')],
                ['route' => 'saints.index', 'label' => ui('nav.saints'), 'active' => request()->routeIs('saints.*')],
                ['route' => 'graph.index', 'label' => ui('nav.graph'), 'active' => request()->routeIs('graph.*', 'nodes.*')],
            ];
            $user = auth()->user();
            $accountUrl = $user ? ($user->isPanelUser() ? route('filament.admin.pages.dashboard') : route('dashboard')) : route('login');
            $accountLabel = $user ? ($user->isPanelUser() ? ui('nav.admin') : ui('nav.account')) : ui('nav.login');
        @endphp

        <header class="sticky top-0 z-40 border-t-[3px] border-b border-t-camel border-b-line/70 bg-paper/90 backdrop-blur">
            <div class="mx-auto grid h-20 max-w-7xl grid-cols-3 items-center px-6 lg:px-10">
                <nav class="hidden items-center gap-9 lg:flex" aria-label="{{ ui('nav.menu') }}">
                    @foreach ($navigation as $item)
                        <a href="{{ route($item['route']) }}" @class(['link-luxe', 'after:scale-x-100' => $item['active']])>{{ $item['label'] }}</a>
                    @endforeach
                </nav>
                <button type="button" class="justify-self-start text-ink lg:hidden" data-mobile-menu-toggle aria-label="{{ ui('nav.menu') }}">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
                </button>

                <a href="{{ route('home') }}" class="justify-self-center" aria-label="{{ ui('brand.name') }}">
                    <x-site.wordmark />
                </a>

                <div class="flex items-center justify-end gap-6">
                    <x-site.controls class="hidden md:flex" />
                    <a href="{{ $accountUrl }}" class="link-luxe hidden sm:inline-block">{{ $accountLabel }}</a>
                </div>
            </div>
        </header>

        {{-- Mobile menu --}}
        <div data-mobile-menu class="fixed inset-0 z-50 hidden bg-paper">
            <div class="flex h-20 items-center justify-between px-6">
                <x-site.wordmark />
                <button type="button" data-mobile-menu-toggle class="link-luxe">{{ ui('nav.close') }}</button>
            </div>
            <nav class="flex flex-col items-center gap-8 pt-16">
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}" class="font-serif text-4xl font-light">{{ $item['label'] }}</a>
                @endforeach
                <a href="{{ $accountUrl }}" class="mt-6 btn-luxe">{{ $accountLabel }}</a>
                <x-site.controls class="mt-6" />
            </nav>
        </div>

        <main>
            {{ $slot }}
        </main>

        @php($footer = site_section('layout.footer'))
        <footer class="mt-32 border-t border-line bg-surface">
            <x-site.ornament class="-translate-y-3" />
            <div class="mx-auto grid max-w-7xl gap-14 px-6 py-20 md:grid-cols-4 lg:px-10">
                <div class="md:col-span-2">
                    <x-site.wordmark class="!items-start" />
                    <p class="mt-8 max-w-sm font-serif text-lg leading-relaxed text-muted">
                        {{ $footer?->translate('body') ?? ui('footer.about') }}
                    </p>
                </div>
                <div>
                    <p class="eyebrow mb-6">{{ ui('footer.explore') }}</p>
                    <ul class="space-y-3 text-sm font-light">
                        @foreach ($navigation as $item)
                            <li><a href="{{ route($item['route']) }}" class="text-muted transition-colors hover:text-ink">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <p class="eyebrow mb-6">{{ ui('footer.account') }}</p>
                    <ul class="space-y-3 text-sm font-light">
                        @auth
                            <li><a href="{{ $accountUrl }}" class="text-muted transition-colors hover:text-ink">{{ $accountLabel }}</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="text-muted transition-colors hover:text-ink">{{ ui('nav.login') }}</a></li>
                            @if (Route::has('register'))
                                <li><a href="{{ route('register') }}" class="text-muted transition-colors hover:text-ink">{{ ui('nav.register') }}</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
            <div class="border-t border-line">
                <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-6 py-8 text-[0.65rem] uppercase tracking-[0.25em] text-muted md:flex-row lg:px-10">
                    <span>&copy; {{ date('Y') }} {{ ui('brand.name') }}. {{ ui('footer.rights') }}</span>
                    <span class="font-serif text-sm normal-case italic tracking-normal">{{ $footer?->translate('title') ?? ui('footer.motto') }}</span>
                </div>
            </div>
        </footer>
    </body>
</html>
