<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center gap-10 p-6 md:p-10">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-2" aria-label="{{ ui('brand.name') }}">
                <x-site.wordmark size="lg" />
            </a>
            <div class="frame-gilt w-full max-w-md px-8 py-12 md:px-12">
                <div class="flex flex-col gap-6">
                    {{ $slot }}
                </div>
            </div>
            <x-site.controls />
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
