<nav x-data="{ open: false }" class="sticky top-0 z-30 border-b border-zinc-200 bg-white/95 backdrop-blur-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('products.index') }}" class="shrink-0">
                    <x-application-logo />
                </a>

                <div class="hidden items-center gap-1 sm:flex">
                    <a
                        href="{{ route('products.index') }}"
                        class="rounded-md px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('products.index') ? 'bg-zinc-100 text-ink' : 'text-zinc-600 hover:bg-zinc-50 hover:text-ink' }}"
                    >
                        Katalog Produk
                    </a>
                    <a
                        href="{{ route('products.create') }}"
                        class="rounded-md px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('products.create') ? 'bg-zinc-100 text-ink' : 'text-zinc-600 hover:bg-zinc-50 hover:text-ink' }}"
                    >
                        Tambah Produk
                    </a>
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <a
                    href="{{ route('products.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-ink px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-zinc-800"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                    </svg>
                    Produk Baru
                </a>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-700 transition hover:border-zinc-300 hover:text-ink">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-zinc-100 font-display text-[11px] font-bold text-ink">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                            <svg class="h-3.5 w-3.5 text-zinc-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil Akun
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex items-center sm:hidden">
                <button
                    @click="open = ! open"
                    class="inline-flex items-center justify-center rounded-lg border border-zinc-200 p-2 text-zinc-600 transition hover:bg-zinc-50 hover:text-ink"
                    aria-label="Toggle Menu"
                >
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-zinc-200 bg-white sm:hidden">
        <div class="space-y-1 px-4 py-3">
            <a href="{{ route('products.index') }}" class="block rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('products.index') ? 'bg-zinc-100 text-ink' : 'text-zinc-600' }}">
                Katalog Produk
            </a>
            <a href="{{ route('products.create') }}" class="block rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('products.create') ? 'bg-zinc-100 text-ink' : 'text-zinc-600' }}">
                + Tambah Produk
            </a>
        </div>

        <div class="border-t border-zinc-200 px-4 py-3">
            <div class="text-sm font-semibold text-ink">{{ Auth::user()->name }}</div>
            <div class="text-xs text-zinc-500">{{ Auth::user()->email }}</div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block rounded-md px-3 py-1.5 text-sm text-zinc-600 hover:bg-zinc-50">
                    Profil Akun
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-md px-3 py-1.5 text-left text-sm text-red-600 hover:bg-red-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
