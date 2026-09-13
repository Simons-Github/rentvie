<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('layouts.partials.robots')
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
        @include('layouts.partials.fonts')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-background text-foreground antialiased">
        <x-demo-banner />
        <a href="#content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 z-40 rounded-full bg-pine px-3 py-2 text-white">{{ __('nav.skip_to_rooms') }}</a>
        <x-site-header />
        <main id="content">
            {{ $slot }}
        </main>
        <x-site-footer />
        @livewireScripts
    </body>
</html>
