<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="min-h-screen bg-transparent">
            <div class="app-shell flex min-h-screen flex-col items-center justify-center py-10">
                <div class="mb-6 text-center">
                    <a href="/" class="inline-flex items-center gap-3">
                        <x-application-logo class="h-12 w-12 fill-current text-amber-500" />
                        <div>
                            <p class="text-lg font-semibold">SIA Sekolah Dasar</p>
                            <p class="text-sm text-slate-500">Portal Akademik</p>
                        </div>
                    </a>
                </div>

                <div class="w-full max-w-md">
                    <div class="card">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
