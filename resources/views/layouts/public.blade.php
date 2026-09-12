<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ? $title.' — '.config('app.name') : __('catalog.meta_title').' — '.config('app.name') }}</title>
        <meta name="description" content="{{ $description ?? __('catalog.meta_description') }}">
        <meta property="og:title" content="{{ $title ? $title.' — '.config('app.name') : __('catalog.meta_title').' — '.config('app.name') }}">
        <meta property="og:description" content="{{ $description ?? __('catalog.meta_description') }}">
        @if ($ogImage)
            <meta property="og:image" content="{{ $ogImage }}">
        @endif
        @php
            $hreflangUrl = url()->current();
        @endphp
        <link rel="alternate" hreflang="en" href="{{ $hreflangUrl }}?locale=en">
        <link rel="alternate" hreflang="de" href="{{ $hreflangUrl }}?locale=de">
        <link rel="alternate" hreflang="x-default" href="{{ $hreflangUrl }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=source-sans-3:400,500,600,700|source-serif-4:600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-limestone-light text-ink antialiased">
        <a href="#content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 bg-pine text-white px-3 py-2">{{ __('nav.skip_to_rooms') }}</a>
        <header class="border-b border-ink/10 bg-limestone-light/90 backdrop-blur sticky top-0 z-20">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
                <a href="{{ route('home') }}" class="font-serif text-2xl tracking-tight text-pine">{{ __('nav.brand') }}</a>
                <nav class="flex flex-wrap items-center gap-4 text-sm font-medium">
                    <a href="{{ route('home') }}" class="hover:text-brick">{{ __('nav.rooms') }}</a>
                    <a href="{{ route('community.index') }}" class="hover:text-brick">{{ __('nav.community') }}</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="hover:text-brick">{{ __('nav.my_applications') }}</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ url('/admin') }}" class="hover:text-brick">{{ __('nav.admin') }}</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="hover:text-brick">{{ __('nav.log_out') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-brick">{{ __('nav.log_in') }}</a>
                        <a href="{{ route('register') }}" class="rounded-full bg-pine px-4 py-2 text-white hover:bg-pine-dark">{{ __('nav.create_account') }}</a>
                    @endauth
                    <x-locale-switcher />
                </nav>
            </div>
        </header>
        <main id="content">
            {{ $slot }}
        </main>
        <footer class="mt-16 border-t border-ink/10 px-4 py-10 text-sm text-ink/70">
            <div class="mx-auto max-w-6xl space-y-3">
                <p class="font-serif text-lg text-ink">{{ __('nav.brand') }}</p>
                <p>
                    <a href="{{ route('community.index') }}" class="text-brick hover:underline">{{ __('nav.community') }}</a>
                </p>
                <p>{{ __('nav.footer_disclaimer') }}</p>
            </div>
        </footer>
        @livewireScripts
    </body>
</html>
