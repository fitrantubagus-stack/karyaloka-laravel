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
            <!-- Left Visual Brand Showcase with Friendly Cartoon Operator Illustration -->
            <div class="relative hidden flex-col justify-between overflow-hidden bg-rolex-showcase p-10 text-white lg:col-span-6 lg:flex xl:p-12">
                <div>
                    <x-application-logo :light="true" />
                </div>

                <div class="my-8 max-w-xl">
                    <h2 class="font-display text-3xl font-bold leading-[1.15] tracking-tight text-white xl:text-4xl">
                        Kelola katalog produk lokal dengan presisi dan tenang.
                    </h2>

                    <p class="mt-3 max-w-lg text-sm leading-relaxed text-emerald-100/90">
                        Pantau stok gudang, perbarui harga Rupiah otomatis, unggah foto studio dengan pratinjau langsung, dan jaga prioritas restock dari satu ruang kerja operator.
                    </p>

                    <!-- Framed Cartoon Operator Illustration -->
                    <div class="mt-7 overflow-hidden rounded-2xl border border-[#C8A550]/35 bg-[#004629]/65 p-2.5 shadow-xl shadow-black/25">
                        <div class="overflow-hidden rounded-xl bg-[#F4F7F5]">
                            <img
                                src="{{ asset('images/operator-login-illustration.jpg') }}"
                                alt="Ilustrasi operator katalog KaryaLoka mengelola inventaris dan produk"
                                class="h-64 w-full object-cover object-center xl:h-72"
                            />
                        </div>
                        <div class="mt-2.5 flex items-center justify-between px-2 pb-0.5 text-xs text-emerald-100/90">
                            <span class="font-medium">Ruang Kerja Operator KaryaLoka</span>
                            <span class="font-mono text-[11px] text-[#E5C77B]">Live CRUD · Rp Mask · Storage</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-white/15 pt-5 font-mono text-[11px] text-emerald-100/80">
                    <span>KARYALOKA · PANEL OPERATOR</span>
                    <span>LARAVEL 12 · BREEZE · ALPINE</span>
                </div>
            </div>

            <!-- Right Auth Panel -->
            <div class="flex flex-col items-center justify-center px-5 py-10 sm:px-10 lg:col-span-6">
                <div class="mb-6 lg:hidden">
                    <x-application-logo />
                </div>

                <div class="w-full max-w-md rounded-2xl border border-[#006039]/15 bg-white p-7 shadow-md shadow-[#006039]/5 sm:p-9">
                    {{ $slot }}
                </div>

                <p class="mt-6 font-mono text-[11px] text-slate-500">
                    &copy; {{ date('Y') }} KaryaLoka · Panel Operator Katalog
                </p>
            </div>
        </div>
    </body>
</html>
