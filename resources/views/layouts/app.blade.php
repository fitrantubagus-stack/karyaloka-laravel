@php
    $sidebarTotalProduk = \App\Models\Product::count();
    $sidebarLowStock = \App\Models\Product::where('stok', '<=', 5)->count();
    $sidebarCategoryCounts = \App\Models\Product::selectRaw('kategori, COUNT(*) as total')
        ->groupBy('kategori')
        ->pluck('total', 'kategori');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' — KaryaLoka' : 'KaryaLoka — Panel Operator Katalog' }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900 bg-editorial-grid" x-data="{ sidebarOpen: false }">
        <div class="flex min-h-screen">
            <!-- Mobile Backdrop -->
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs lg:hidden"
                style="display: none;"
            ></div>

            <!-- Left Sidebar -->
            <aside
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-emerald-900/10 bg-white transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
            >
                <!-- Brand Header -->
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo />
                    </a>
                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700 lg:hidden"
                        aria-label="Tutup menu"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <!-- Scrollable Sidebar Navigation -->
                <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-5">
                    <div>
                        <p class="px-3 font-mono text-[10px] font-semibold uppercase tracking-widest text-slate-400">Navigasi</p>
                        <div class="mt-2 space-y-1">
                            <a
                                href="{{ route('dashboard') }}"
                                class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                <span class="flex items-center gap-3">
                                    <svg class="h-4 w-4 {{ request()->routeIs('dashboard') ? 'text-emerald-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                                    </svg>
                                    Ringkasan Dasbor
                                </span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 font-mono text-[10px] font-semibold uppercase tracking-widest text-slate-400">Katalog &amp; Inventaris</p>
                        <div class="mt-2 space-y-1">
                            <a
                                href="{{ route('products.index') }}"
                                class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('products.index') && !request('kategori') && !request('stok') ? 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                <span class="flex items-center gap-3">
                                    <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    Semua Produk
                                </span>
                                <span class="rounded-full bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-semibold text-slate-600 tabular-nums">
                                    {{ $sidebarTotalProduk }}
                                </span>
                            </a>

                            <a
                                href="{{ route('products.create') }}"
                                class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('products.create') ? 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                <span class="flex items-center gap-3">
                                    <svg class="h-4 w-4 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 8v8M8 12h8"/>
                                    </svg>
                                    Tambah Produk
                                </span>
                            </a>

                            <a
                                href="{{ route('products.index', ['stok' => 'menipis']) }}"
                                class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request('stok') === 'menipis' ? 'bg-amber-50 text-amber-900 ring-1 ring-amber-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                <span class="flex items-center gap-3">
                                    <svg class="h-4 w-4 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                    </svg>
                                    Stok Menipis
                                </span>
                                @if ($sidebarLowStock > 0)
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 font-mono text-[11px] font-semibold text-amber-800 tabular-nums">
                                        {{ $sidebarLowStock }}
                                    </span>
                                @endif
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 font-mono text-[10px] font-semibold uppercase tracking-widest text-slate-400">Kategori Produk</p>
                        <div class="mt-2 space-y-1">
                            @foreach (\App\Models\Product::CATEGORIES as $idx => $cat)
                                @php $activeCat = request('kategori') === $cat; @endphp
                                <a
                                    href="{{ route('products.index', ['kategori' => $cat]) }}"
                                    class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-medium transition {{ $activeCat ? 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200/80' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                                >
                                    <span class="flex items-center gap-2.5">
                                        <span class="font-mono text-[10px] text-slate-400">{{ $idx + 1 }}.</span>
                                        {{ $cat }}
                                    </span>
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 font-mono text-[10px] font-semibold text-slate-500 tabular-nums">
                                        {{ $sidebarCategoryCounts[$cat] ?? 0 }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </nav>

                <!-- Bottom Operator Profile Card -->
                <div class="border-t border-slate-100 p-4">
                    <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-slate-50/70 p-3">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-700 font-display text-xs font-bold text-white">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                                <p class="flex items-center gap-1 text-[11px] text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Operator Katalog
                                </p>
                            </div>
                        </div>
                        <a
                            href="{{ route('profile.edit') }}"
                            class="rounded-lg p-1.5 text-slate-400 transition hover:bg-white hover:text-slate-700"
                            title="Pengaturan Profil"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3"/>
                                <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/>
                            </svg>
                        </a>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <a
                            href="{{ route('products.create') }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-800"
                        >
                            + Produk
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                            >
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex min-w-0 flex-1 flex-col">
                <!-- Mobile Top Bar -->
                <header class="sticky top-0 z-30 flex items-center justify-between border-b border-emerald-900/10 bg-white/95 px-4 py-3 backdrop-blur-sm lg:hidden">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"
                        aria-label="Buka menu"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <x-application-logo :subtitle="null" />
                    <a href="{{ route('products.create') }}" class="rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white">
                        + Baru
                    </a>
                </header>

                <!-- Framed Workspace -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    <div class="mx-auto max-w-6xl rounded-2xl border border-emerald-900/10 bg-white/95 p-5 shadow-sm sm:p-8">
                        {{ $slot }}
                        <x-footer />
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
