<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('layouts.partials.robots')
        <title>{{ config('app.name', 'RentVie') }}</title>
        @include('layouts.partials.fonts')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background font-sans text-foreground antialiased">
        <x-demo-banner />
        <x-site-header compact />
        <div class="flex min-h-[calc(100vh-4rem)] flex-col items-center px-4 py-12 sm:justify-center">
            <div class="w-full max-w-md rounded-xl border border-border bg-white p-6 shadow-card">
                {{ $slot }}
            </div>
        </div>
        <x-site-footer class="mt-0" />
    </body>
</html>
