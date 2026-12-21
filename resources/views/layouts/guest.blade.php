<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk — KaryaLoka</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900 bg-editorial-grid">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            <!-- Left Visual Brand Showcase -->
            <div class="relative hidden flex-col justify-between overflow-hidden bg-emerald-grid p-10 text-white lg:col-span-6 lg:flex xl:p-14">
                <div>
                    <x-application-logo :light="true" />
                </div>

                <div class="max-w-lg">
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-900/60 px-3 py-1 font-mono text-[11px] font-medium text-emerald-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Sistem Operasional Katalog · Live CRUD
                    </span>

                    <h2 class="mt-5 font-display text-4xl font-bold leading-[1.12] tracking-tight text-white">
                        Kelola katalog produk lokal dengan presisi &amp; cepat.
                    </h2>

                    <p class="mt-4 text-sm leading-relaxed text-emerald-100/80">
                        Satu panel terpadu untuk memantau stok gudang, memperbarui harga Rupiah otomatis, mengunggah foto produk dengan pratinjau langsung, dan menganalisis distribusi kategori.
                    </p>

                    <div class="mt-8 grid grid-cols-3 gap-3">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-sm">
                            <p class="font-mono text-lg font-semibold text-white">CRUD</p>
                            <p class="mt-0.5 text-[11px] text-emerald-200/80">Create, Read, Edit, Delete</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-sm">
                            <p class="font-mono text-lg font-semibold text-amber-300">Rp Mask</p>
                            <p class="mt-0.5 text-[11px] text-emerald-200/80">Format Rupiah real-time</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-sm">
                            <p class="font-mono text-lg font-semibold text-emerald-300">Storage</p>
                            <p class="mt-0.5 text-[11px] text-emerald-200/80">Upload &amp; cleanup aman</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-white/10 pt-5 font-mono text-[11px] text-emerald-200/70">
                    <span>KARYALOKA · PANEL OPERATOR</span>
                    <span>LARAVEL 12 · BREEZE · ALPINE</span>
                </div>
            </div>

            <!-- Right Auth Panel -->
            <div class="flex flex-col items-center justify-center px-5 py-10 sm:px-10 lg:col-span-6">
                <div class="mb-6 lg:hidden">
                    <x-application-logo />
                </div>

                <div class="w-full max-w-md rounded-2xl border border-emerald-900/10 bg-white p-7 shadow-sm sm:p-9">
                    {{ $slot }}
                </div>

                <p class="mt-6 font-mono text-[11px] text-slate-400">
                    &copy; {{ date('Y') }} KaryaLoka · Panel Operator Katalog
                </p>
            </div>
        </div>
    </body>
</html>
