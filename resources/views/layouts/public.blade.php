<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ? $title.' — '.config('app.name') : 'Furnished WG rooms in Vienna — '.config('app.name') }}</title>
        <meta name="description" content="{{ $description ?? 'Fully furnished WG rooms and studios in Vienna. All-inclusive rent, no guarantor, registration possible, English support.' }}">
        <meta property="og:title" content="{{ $title ? $title.' — '.config('app.name') : 'Furnished WG rooms in Vienna — '.config('app.name') }}">
        <meta property="og:description" content="{{ $description ?? 'Fully furnished WG rooms and studios in Vienna. All-inclusive rent, no guarantor, registration possible, English support.' }}">
        @if ($ogImage)
            <meta property="og:image" content="{{ $ogImage }}">
        @endif
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=source-sans-3:400,500,600,700|source-serif-4:600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-limestone-light text-ink antialiased">
        <a href="#content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 bg-pine text-white px-3 py-2">Skip to rooms</a>
        <header class="border-b border-ink/10 bg-limestone-light/90 backdrop-blur sticky top-0 z-20">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
                <a href="{{ route('home') }}" class="font-serif text-2xl tracking-tight text-pine">RentVie</a>
                <nav class="flex flex-wrap items-center gap-4 text-sm font-medium">
                    <a href="{{ route('home') }}" class="hover:text-brick">Rooms</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="hover:text-brick">My applications</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ url('/admin') }}" class="hover:text-brick">Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="hover:text-brick">Log out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-brick">Log in</a>
                        <a href="{{ route('register') }}" class="rounded-full bg-pine px-4 py-2 text-white hover:bg-pine-dark">Create account</a>
                    @endauth
                </nav>
            </div>
        </header>
        <main id="content">
            {{ $slot }}
        </main>
        <footer class="mt-16 border-t border-ink/10 px-4 py-10 text-sm text-ink/70">
            <div class="mx-auto max-w-6xl space-y-3">
                <p class="font-serif text-lg text-ink">RentVie</p>
                <p>Independent portfolio project inspired by Vienna coliving booking platforms. Demo data only — no connection to existing companies or brands, and not a real rental offer.</p>
            </div>
        </footer>
        @livewireScripts
    </body>
</html>
