<x-app-layout>
    <x-slot name="title">Katalog Produk</x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <!-- Flash Alert -->
        <x-alert :message="session('success')" />

        <!-- Page Header -->
        <div class="flex flex-col justify-between gap-4 border-b border-zinc-200 pb-6 sm:flex-row sm:items-end">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest text-terracotta">Inventaris · PAKEIN</p>
                <h1 class="mt-1 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                    Katalog Produk
                </h1>
                <p class="mt-1 text-sm text-zinc-500">
                    Kelola daftar produk, harga Rupiah, stok gudang, dan foto katalog secara terpusat.
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                <a
                    href="{{ route('products.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-ink px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                    </svg>
                    Tambah Produk
                </a>
            </div>
        </div>

        <!-- KPI Stats Strip -->
        <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            <div class="rounded-xl border border-zinc-200 bg-white p-4 sm:p-5">
                <p class="text-xs font-medium text-zinc-500">Total SKU Produk</p>
                <p class="mt-2 font-mono text-2xl font-semibold tracking-tight text-ink tabular-nums">
                    {{ number_format($stats['totalProduk'], 0, ',', '.') }}
                </p>
                <p class="mt-1 text-[11px] text-zinc-400">Aktif di katalog</p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-4 sm:p-5">
                <p class="text-xs font-medium text-zinc-500">Total Unit Stok</p>
                <p class="mt-2 font-mono text-2xl font-semibold tracking-tight text-ink tabular-nums">
                    {{ number_format($stats['totalStok'], 0, ',', '.') }}
                </p>
                <p class="mt-1 text-[11px] text-zinc-400">Unit siap kirim</p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-4 sm:p-5">
                <p class="text-xs font-medium text-zinc-500">Estimasi Nilai Katalog</p>
                <p class="mt-2 font-mono text-xl font-semibold tracking-tight text-ink tabular-nums sm:text-2xl">
                    Rp {{ number_format($stats['nilaiKatalog'], 0, ',', '.') }}
                </p>
                <p class="mt-1 text-[11px] text-zinc-400">Harga × jumlah stok</p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-4 sm:p-5">
                <p class="text-xs font-medium text-zinc-500">Stok Menipis (&le; 5)</p>
                <p class="mt-2 font-mono text-2xl font-semibold tracking-tight tabular-nums {{ $stats['stokMenipis'] > 0 ? 'text-terracotta' : 'text-ink' }}">
                    {{ $stats['stokMenipis'] }}
                </p>
                <p class="mt-1 text-[11px] text-zinc-400">Perlu restock segera</p>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <form method="GET" action="{{ route('products.index') }}" class="mt-6 flex flex-col gap-3 rounded-xl border border-zinc-200 bg-white p-3.5 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                </svg>
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama produk, kategori, atau deskripsi..."
                    class="w-full rounded-lg border-zinc-200 bg-zinc-50/70 py-2 pl-9 pr-3 text-sm text-ink placeholder-zinc-400 shadow-none transition focus:border-ink focus:bg-white focus:ring-1 focus:ring-ink"
                />
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select
                    name="kategori"
                    onchange="this.form.submit()"
                    class="rounded-lg border-zinc-200 bg-white py-2 pl-3 pr-8 text-xs font-medium text-zinc-700 shadow-none focus:border-ink focus:ring-1 focus:ring-ink"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($selectedKategori === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>

                <select
                    name="sort"
                    onchange="this.form.submit()"
                    class="rounded-lg border-zinc-200 bg-white py-2 pl-3 pr-8 text-xs font-medium text-zinc-700 shadow-none focus:border-ink focus:ring-1 focus:ring-ink"
                >
                    <option value="terbaru" @selected($selectedSort === 'terbaru')>Urutkan: Terbaru</option>
                    <option value="termurah" @selected($selectedSort === 'termurah')>Harga: Termurah</option>
                    <option value="termahal" @selected($selectedSort === 'termahal')>Harga: Termahal</option>
                    <option value="stok" @selected($selectedSort === 'stok')>Stok: Paling Sedikit</option>
                </select>

                <button
                    type="submit"
                    class="rounded-lg border border-zinc-200 bg-zinc-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-zinc-800"
                >
                    Terapkan
                </button>

                @if ($search !== '' || $selectedKategori !== '' || $selectedSort !== 'terbaru')
                    <a
                        href="{{ route('products.index') }}"
                        class="rounded-lg border border-zinc-200 px-3 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-50 hover:text-ink"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Product Grid -->
        @if ($products->count() > 0)
            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    <article class="group flex flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white transition hover:border-zinc-300">
                        <!-- Image Studio Frame -->
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-studio">
                            <img
                                src="{{ $product->foto_url }}"
                                alt="{{ $product->nama }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                loading="lazy"
                            />
                            <div class="absolute left-3 top-3 flex items-center gap-1.5">
                                <span class="rounded-md border border-zinc-200/80 bg-white/95 px-2 py-0.5 text-[11px] font-medium text-zinc-700 backdrop-blur-sm">
                                    {{ $product->kategori }}
                                </span>
                            </div>
                            <div class="absolute right-3 top-3">
                                @if ($product->stok <= 5)
                                    <span class="rounded-md bg-terracotta px-2 py-0.5 font-mono text-[11px] font-medium text-white tabular-nums">
                                        Stok {{ $product->stok }}
                                    </span>
                                @else
                                    <span class="rounded-md border border-zinc-200/80 bg-white/95 px-2 py-0.5 font-mono text-[11px] font-medium text-zinc-700 tabular-nums backdrop-blur-sm">
                                        Stok {{ $product->stok }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Card Content -->
                        <div class="flex flex-1 flex-col p-4 sm:p-5">
                            <h2 class="font-display text-base font-semibold leading-snug text-ink line-clamp-1">
                                {{ $product->nama }}
                            </h2>

                            <p class="mt-1.5 font-mono text-lg font-semibold text-ink tabular-nums">
                                {{ $product->formatted_harga }}
                            </p>

                            <p class="mt-2 line-clamp-2 flex-1 text-xs leading-relaxed text-zinc-500">
                                {{ $product->deskripsi ?: 'Belum ada deskripsi produk.' }}
                            </p>

                            <div class="mt-4 flex items-center justify-between border-t border-zinc-100 pt-3.5">
                                <span class="font-mono text-[11px] text-zinc-400">
                                    #SKU-{{ str_pad((string) $product->id, 4, '0', STR_PAD_LEFT) }}
                                </span>

                                <a
                                    href="{{ route('products.edit', $product) }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs font-semibold text-ink transition hover:border-ink hover:bg-ink hover:text-white"
                                >
                                    Edit Produk
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="mt-8 rounded-xl border border-dashed border-zinc-300 bg-white px-6 py-16 text-center">
                <p class="font-display text-lg font-semibold text-ink">Tidak ada produk ditemukan</p>
                <p class="mt-1 text-sm text-zinc-500">
                    Coba ubah kata kunci pencarian atau tambahkan produk baru ke katalog STOKIN.
                </p>
                <a
                    href="{{ route('products.create') }}"
                    class="mt-5 inline-flex items-center gap-2 rounded-lg bg-ink px-4 py-2 text-sm font-semibold text-white transition hover:bg-zinc-800"
                >
                    + Tambah Produk Pertama
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
