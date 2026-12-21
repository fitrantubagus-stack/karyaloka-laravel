@php
    $sidebarTotalProduk = \App\Models\Product::count();
    $sidebarLowStock = \App\Models\Product::where('stok', '<=', 5)->count();
    $sidebarCategoryCounts = \App\Models\Product::selectRaw('kategori, COUNT(*) as total')
        ->groupBy('kategori')
        ->pluck('total', 'kategori');

    $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $now = now();
    $formattedIndoDate = $hariIndo[(int) $now->dayOfWeek] . ', ' . $now->day . ' ' . $bulanIndo[(int) $now->month] . ' ' . $now->year;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' — KaryaLoka Horology' : 'Dashboard — KaryaLoka Horology' }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=kl2">
        <link rel="alternate icon" href="{{ asset('favicon.svg') }}?v=kl2">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#142023] bg-[#F8FAFB]" x-data="{ sidebarOpen: false }">
        <div class="flex min-h-screen">
            <!-- Mobile Backdrop -->
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 z-40 bg-slate-950/40 backdrop-blur-sm lg:hidden"
                style="display: none;"
            ></div>

            <!-- Left Sidebar (Clean Minimalist BBJ Style) -->
            <aside
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col border-r border-slate-200/80 bg-white transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
            >
                <!-- Brand Header (Clean, Airy, Zero Heavy Box) -->
                <div class="flex items-center justify-between px-6 py-6">
                    <a href="{{ route('dashboard') }}" class="rounded-xl focus-visible:outline-none">
                        <x-application-logo :subtitle="''" />
                    </a>
                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 hover:text-slate-800 lg:hidden"
                        aria-label="Tutup menu"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <!-- Scrollable Sidebar Navigation -->
                <nav class="flex-1 space-y-6 overflow-y-auto px-4 pb-6" aria-label="Navigasi utama">
                    <!-- UTAMA -->
                    <div>
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-400">UTAMA</p>
                        <div class="mt-2 space-y-1">
                            @php $isDashboard = request()->routeIs('dashboard'); @endphp
                            <a
                                href="{{ route('dashboard') }}"
                                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $isDashboard ? 'bg-[#E6F5F6] text-[#007D85] ring-1 ring-[#007D85]/15' : 'text-slate-600 hover:bg-slate-50 hover:text-[#142023]' }}"
                            >
                                <!-- Handcrafted Multi-Color Duotone Home Icon -->
                                <svg class="h-[22px] w-[22px] shrink-0 transition-transform duration-200 group-hover:scale-105" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                    <rect x="6" y="15" width="24" height="16" rx="4" fill="#CCFBF1" stroke="#007D85" stroke-width="2" />
                                    <path d="M4.5 16.5L18 5.5L31.5 16.5" stroke="#007D85" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M18 6.5L29 15.5H7L18 6.5Z" fill="#009CA6" fill-opacity="0.24" />
                                    <rect x="14.5" y="21" width="7" height="10" rx="2.5" fill="#F59E0B" stroke="#B45309" stroke-width="1.6" />
                                    <circle cx="19.5" cy="26" r="1" fill="#FEF3C7" />
                                </svg>
                                <span>Dashboard</span>
                            </a>
                        </div>
                    </div>

                    <!-- DATA KATALOG -->
                    <div>
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-400">DATA KATALOG</p>
                        <div class="mt-2 space-y-1">
                            @php
                                $isAllProducts = request()->routeIs('products.index') && !request('kategori') && !request('stok');
                                $isCreateProduct = request()->routeIs('products.create');
                                $isLowStock = request('stok') === 'menipis';
                            @endphp

                            <a
                                href="{{ route('products.index') }}"
                                class="group flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $isAllProducts ? 'bg-[#E6F5F6] text-[#007D85] ring-1 ring-[#007D85]/15' : 'text-slate-600 hover:bg-slate-50 hover:text-[#142023]' }}"
                            >
                                <span class="flex items-center gap-3">
                                    <!-- Handcrafted Multi-Color Duotone Wristwatch Catalog Icon -->
                                    <svg class="h-[22px] w-[22px] shrink-0 transition-transform duration-200 group-hover:scale-105" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                        <rect x="13" y="4" width="10" height="6.5" rx="2.5" fill="#007D85" stroke="#005E64" stroke-width="1.6" />
                                        <rect x="13" y="25.5" width="10" height="6.5" rx="2.5" fill="#007D85" stroke="#005E64" stroke-width="1.6" />
                                        <circle cx="18" cy="18" r="9.5" fill="#E0F2FE" stroke="#0284C7" stroke-width="2" />
                                        <rect x="27.2" y="15.8" width="3" height="4.4" rx="1.2" fill="#F59E0B" stroke="#B45309" stroke-width="1.2" />
                                        <path d="M18 18L14.5 14.8" stroke="#142023" stroke-width="2" stroke-linecap="round" />
                                        <path d="M18 18L22.5 14.5" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" />
                                        <circle cx="18" cy="18" r="1.7" fill="#0284C7" />
                                    </svg>
                                    <span>Semua Produk</span>
                                </span>
                                <span class="rounded-full px-2 py-0.5 font-mono text-[11px] font-semibold tabular-nums {{ $isAllProducts ? 'bg-white text-[#007D85]' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $sidebarTotalProduk }}
                                </span>
                            </a>

                            <a
                                href="{{ route('products.create') }}"
                                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $isCreateProduct ? 'bg-[#E6F5F6] text-[#007D85] ring-1 ring-[#007D85]/15' : 'text-slate-600 hover:bg-slate-50 hover:text-[#142023]' }}"
                            >
                                <!-- Handcrafted Multi-Color Duotone Add Edition Icon -->
                                <svg class="h-[22px] w-[22px] shrink-0 transition-transform duration-200 group-hover:scale-105" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                    <circle cx="18" cy="18" r="12.5" fill="#D1FAE5" stroke="#059669" stroke-width="2" />
                                    <path d="M18 12V24M12 18H24" stroke="#047857" stroke-width="2.6" stroke-linecap="round" />
                                    <circle cx="27.5" cy="8.5" r="3" fill="#F59E0B" stroke="#FFFFFF" stroke-width="1.4" />
                                </svg>
                                <span>Tambah Produk</span>
                            </a>

                            <a
                                href="{{ route('products.index', ['stok' => 'menipis']) }}"
                                class="group flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $isLowStock ? 'bg-[#E6F5F6] text-[#007D85] ring-1 ring-[#007D85]/15' : 'text-slate-600 hover:bg-slate-50 hover:text-[#142023]' }}"
                            >
                                <span class="flex items-center gap-3">
                                    <!-- Handcrafted Multi-Color Duotone Low-Stock Alert Icon -->
                                    <svg class="h-[22px] w-[22px] shrink-0 transition-transform duration-200 group-hover:scale-105" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                        <path d="M16.1 6.7C16.9 5.2 19.1 5.2 19.9 6.7L30.8 26.8C31.6 28.2 30.6 30 28.9 30H7.1C5.4 30 4.4 28.2 5.2 26.8L16.1 6.7Z" fill="#FEF3C7" stroke="#D97706" stroke-width="2" stroke-linejoin="round" />
                                        <path d="M18 13.5V20.5" stroke="#E11D48" stroke-width="2.6" stroke-linecap="round" />
                                        <circle cx="18" cy="24.8" r="1.6" fill="#E11D48" />
                                    </svg>
                                    <span>Stok Menipis</span>
                                </span>
                                @if ($sidebarLowStock > 0)
                                    <span class="rounded-full bg-rose-100 px-2 py-0.5 font-mono text-[11px] font-semibold text-rose-700 tabular-nums">
                                        {{ $sidebarLowStock }}
                                    </span>
                                @endif
                            </a>
                        </div>

                        <!-- Category Quick Links with Vibrant Multi-Color Mini Duotone Icons -->
                        <div class="mt-3 space-y-0.5 border-t border-slate-100 pt-3">
                            @foreach (\App\Models\Product::CATEGORIES as $cat)
                                @php $activeCat = request('kategori') === $cat; @endphp
                                <a
                                    href="{{ route('products.index', ['kategori' => $cat]) }}"
                                    class="group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition {{ $activeCat ? 'bg-[#E6F5F6] text-[#007D85]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#142023]' }}"
                                >
                                    <span class="flex items-center gap-2.5">
                                        @if ($cat === 'Limited Collab')
                                            <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                                <path d="M14 3.5L16.8 9.7L23.5 10.5L18.4 15L19.9 21.6L14 18.2L8.1 21.6L9.6 15L4.5 10.5L11.2 9.7L14 3.5Z" fill="#FEF3C7" stroke="#D97706" stroke-width="1.7" stroke-linejoin="round" />
                                                <circle cx="14" cy="13.5" r="2.2" fill="#F43F5E" />
                                            </svg>
                                        @elseif ($cat === 'Automatic')
                                            <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                                <circle cx="14" cy="14" r="9" fill="#EDE9FE" stroke="#6D28D9" stroke-width="1.7" />
                                                <circle cx="14" cy="14" r="4" fill="#F59E0B" stroke="#B45309" stroke-width="1.4" />
                                                <path d="M14 3V5.5M14 22.5V25M3 14H5.5M22.5 14H25" stroke="#6D28D9" stroke-width="1.8" stroke-linecap="round" />
                                            </svg>
                                        @elseif ($cat === 'Chronograph')
                                            <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                                <circle cx="14" cy="15.5" r="8.5" fill="#E0F2FE" stroke="#0284C7" stroke-width="1.7" />
                                                <path d="M11 4.5H17M14 4.5V7" stroke="#0284C7" stroke-width="1.8" stroke-linecap="round" />
                                                <path d="M14 15.5L18.2 11.8" stroke="#F43F5E" stroke-width="2" stroke-linecap="round" />
                                                <circle cx="14" cy="15.5" r="1.5" fill="#0284C7" />
                                            </svg>
                                        @elseif ($cat === 'Diver')
                                            <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                                <circle cx="14" cy="14" r="9.5" fill="#CCFBF1" stroke="#0D9488" stroke-width="1.7" />
                                                <path d="M7.5 15.5C9.5 13.5 11.5 13.5 13.5 15.5C15.5 17.5 17.5 17.5 20.5 15" stroke="#0284C7" stroke-width="2" stroke-linecap="round" />
                                                <path d="M9.5 11C11 9.8 12.5 9.8 14 11C15.5 12.2 17 12.2 18.5 11" stroke="#0D9488" stroke-width="1.8" stroke-linecap="round" />
                                            </svg>
                                        @else
                                            <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                                <path d="M14 4.5L22.5 11.5L14 23.5L5.5 11.5L14 4.5Z" fill="#FCE7F3" stroke="#DB2777" stroke-width="1.7" stroke-linejoin="round" />
                                                <path d="M5.5 11.5H22.5" stroke="#F59E0B" stroke-width="1.6" />
                                                <circle cx="14" cy="11.5" r="1.8" fill="#F59E0B" />
                                            </svg>
                                        @endif
                                        <span>{{ $cat }}</span>
                                    </span>
                                    <span class="font-mono text-[11px] tabular-nums {{ $activeCat ? 'text-[#007D85]' : 'text-slate-400' }}">
                                        {{ $sidebarCategoryCounts[$cat] ?? 0 }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- AKUN -->
                    <div>
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-400">AKUN</p>
                        <div class="mt-2 space-y-1">
                            @php $isProfile = request()->routeIs('profile.edit'); @endphp
                            <a
                                href="{{ route('profile.edit') }}"
                                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $isProfile ? 'bg-[#E6F5F6] text-[#007D85] ring-1 ring-[#007D85]/15' : 'text-slate-600 hover:bg-slate-50 hover:text-[#142023]' }}"
                            >
                                <!-- Handcrafted Multi-Color Duotone Profile Icon -->
                                <svg class="h-[22px] w-[22px] shrink-0 transition-transform duration-200 group-hover:scale-105" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                    <circle cx="18" cy="18" r="13" fill="#EDE9FE" stroke="#6366F1" stroke-width="1.8" />
                                    <circle cx="18" cy="13.5" r="4.5" fill="#FDE68A" stroke="#D97706" stroke-width="1.6" />
                                    <path d="M10.5 27.5C11.8 23.2 14.6 21 18 21C21.4 21 24.2 23.2 25.5 27.5" fill="#6366F1" stroke="#4338CA" stroke-width="1.6" stroke-linecap="round" />
                                </svg>
                                <span>Pengaturan Profil</span>
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="group flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-slate-600 transition hover:bg-rose-50 hover:text-rose-700"
                                >
                                    <!-- Handcrafted Multi-Color Duotone Logout Icon -->
                                    <svg class="h-[22px] w-[22px] shrink-0 transition-transform duration-200 group-hover:scale-105" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                        <rect x="6" y="7" width="14" height="22" rx="3.5" fill="#FFE4E6" stroke="#E11D48" stroke-width="1.9" />
                                        <path d="M16 18H29.5" stroke="#F59E0B" stroke-width="2.5" stroke-linecap="round" />
                                        <path d="M24.5 13L30 18L24.5 23" stroke="#E11D48" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </nav>
            </aside>

            <!-- Main Content Area -->
            <div class="flex min-w-0 flex-1 flex-col">
                <!-- Top Header Bar (Inside Main Content Area, Matching BBJ Screenshot) -->
                <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-[#F8FAFB]/90 backdrop-blur-md">
                    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                @click="sidebarOpen = true"
                                class="rounded-xl border border-slate-200 bg-white p-2 text-slate-700 hover:bg-slate-50 lg:hidden"
                                aria-label="Buka menu"
                            >
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            <div>
                                <h1 class="font-display text-xl font-bold tracking-tight text-[#142023] sm:text-2xl">
                                    {{ $title ?? 'Dashboard' }}
                                </h1>
                                <p class="text-xs font-medium text-slate-500">
                                    {{ $formattedIndoDate }}
                                </p>
                            </div>
                        </div>

                        <!-- Right: White Pill Profile Dropdown with Cheerful Cartoon Avatar SVG -->
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button
                                type="button"
                                @click="open = !open"
                                class="inline-flex items-center gap-3 rounded-full border border-slate-200 bg-white py-1.5 pl-2 pr-3.5 shadow-sm shadow-slate-200/40 transition hover:border-[#007D85]/40"
                            >
                                <!-- Cheerful Cartoon Avatar SVG -->
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#E6F5F6] ring-1 ring-[#007D85]/20">
                                    <svg class="h-9 w-9" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <circle cx="20" cy="20" r="20" fill="#E6F5F6" />
                                        <path d="M9 36C10.5 30.2 14.8 27.5 20 27.5C25.2 27.5 29.5 30.2 31 36" fill="#007D85" />
                                        <circle cx="20" cy="17.5" r="7.5" fill="#FDE4CF" stroke="#142023" stroke-width="1.5" />
                                        <path d="M12.5 16.5C13 11.5 16.2 9 20.5 9C24.8 9 27.5 11.8 27.5 16.5C25.5 14.5 22.8 13.8 19.8 13.8C16.8 13.8 14.5 14.8 12.5 16.5Z" fill="#142023" />
                                        <circle cx="17.4" cy="17.8" r="1.1" fill="#142023" />
                                        <circle cx="22.6" cy="17.8" r="1.1" fill="#142023" />
                                        <path d="M17.5 21.2C18.3 22.2 21.7 22.2 22.5 21.2" stroke="#142023" stroke-width="1.4" stroke-linecap="round" />
                                    </svg>
                                </span>
                                <div class="hidden text-left leading-tight sm:block">
                                    <p class="text-xs font-bold text-[#142023]">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] font-medium text-slate-500">Super Admin &middot; Divisi Katalog</p>
                                </div>
                                <svg class="h-4 w-4 text-slate-400 transition" :class="open ? 'rotate-180 text-[#007D85]' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div
                                x-show="open"
                                x-transition
                                x-cloak
                                class="absolute right-0 mt-2 w-52 overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-1.5 shadow-lg shadow-slate-200/60"
                            >
                                <div class="border-b border-slate-100 px-3 py-2 sm:hidden">
                                    <p class="text-xs font-bold text-[#142023]">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] text-slate-500">Super Admin &middot; Divisi Katalog</p>
                                </div>
                                <a
                                    href="{{ route('profile.edit') }}"
                                    class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-[#E6F5F6] hover:text-[#007D85]"
                                >
                                    <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                        <circle cx="18" cy="18" r="13" fill="#EDE9FE" stroke="#6366F1" stroke-width="2" />
                                        <circle cx="18" cy="13.5" r="4.5" fill="#FDE68A" stroke="#D97706" stroke-width="1.6" />
                                        <path d="M10.5 27.5C11.8 23.2 14.6 21 18 21C21.4 21 24.2 23.2 25.5 27.5" fill="#6366F1" stroke="#4338CA" stroke-width="1.6" stroke-linecap="round" />
                                    </svg>
                                    Profil Saya
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-xs font-semibold text-rose-700 transition hover:bg-rose-50"
                                    >
                                        <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                            <rect x="6" y="7" width="14" height="22" rx="3.5" fill="#FFE4E6" stroke="#E11D48" stroke-width="2" />
                                            <path d="M16 18H29.5" stroke="#F59E0B" stroke-width="2.6" stroke-linecap="round" />
                                            <path d="M24.5 13L30 18L24.5 23" stroke="#E11D48" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Main Workspace Canvas -->
                <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        {{ $slot }}
                        <x-footer />
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
