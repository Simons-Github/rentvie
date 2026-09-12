<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'RentVie') }}</title>
        @include('layouts.partials.fonts')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-background font-sans text-foreground antialiased">
        <div class="min-h-screen">
            <x-site-header />

            @isset($header)
                <header class="border-b border-border">
                    <div class="mx-auto max-w-6xl px-4 py-6">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>
        </div>
        @livewireScripts
    </body>
</html>
