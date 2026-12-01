<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HidayahService') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans bg-surface text-on-surface antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
            <div class="mb-6 text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-primary font-bold text-2xl tracking-tight">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-primary text-white text-lg font-bold">H</span>
                    <span>HidayahService</span>
                </a>
                <p class="mt-1 text-sm text-on-surface-variant">Sistem Manajemen Servis HP</p>
            </div>

            <div class="w-full sm:max-w-md px-6 py-6 bg-white border border-outline-variant rounded-xl shadow-sm">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
