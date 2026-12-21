<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk — STOKIN</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-canvas text-ink">
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
            <div class="mb-6 text-center">
                <a href="/" class="inline-flex justify-center">
                    <x-application-logo />
                </a>
                <p class="mt-2 text-xs text-zinc-500">Panel Katalog &amp; Inventaris Produk PAKEIN</p>
            </div>

            <div class="w-full max-w-md rounded-xl border border-zinc-200 bg-white p-6 sm:p-8">
                {{ $slot }}
            </div>

            <p class="mt-6 font-mono text-[11px] text-zinc-400">
                STOKIN · Laravel CRUD System
            </p>
        </div>
    </body>
</html>
