<x-app-layout>
    <x-slot name="title">Ringkasan Dasbor</x-slot>

    <x-alert :message="session('success')" />

    <!-- Header -->
    <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-end">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 font-mono text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-200/80">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Pemantauan Katalog Real-Time
            </span>
            <h1 class="mt-3 font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Ringkasan Dasbor KaryaLoka
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Pantau performa stok, distribusi kategori produk, dan nilai inventaris katalog secara langsung.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a
                href="{{ route('products.index') }}"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
            >
                Buka Katalog
            </a>
            <a
                href="{{ route('products.create') }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-semibold text-white shadow-sm shadow-emerald-900/15 transition hover:bg-emerald-800"
            >
                + Tambah Produk
            </a>
        </div>
    </div>

    <!-- 4 Color-Tinted KPI Cards -->
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-emerald-200/90 bg-emerald-50/70 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-emerald-900">Total SKU Produk</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-3xl font-bold text-slate-900 tabular-nums">{{ $stats['totalProduk'] }}</p>
            <p class="mt-1 text-xs font-medium text-emerald-700">aktif di etalase</p>
        </div>

        <div class="rounded-2xl border border-sky-200/90 bg-sky-50/70 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-sky-900">Total Unit Stok</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-100 text-sky-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3h18v18H3zM3 9h18M9 21V9"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-3xl font-bold text-slate-900 tabular-nums">{{ number_format($stats['totalStok'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs font-medium text-sky-700">unit siap kirim</p>
        </div>

        <div class="rounded-2xl border border-amber-200/90 bg-amber-50/70 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-amber-900">Stok Menipis (&le; 5)</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-3xl font-bold text-slate-900 tabular-nums">{{ $stats['stokMenipis'] }}</p>
            <p class="mt-1 text-xs font-medium text-amber-700">perlu restock segera</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-slate-700">Estimasi Nilai Katalog</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-200/70 text-slate-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v10M9 10h4.5a1.5 1.5 0 010 3H10"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-xl font-bold text-slate-900 tabular-nums sm:text-2xl">
                Rp {{ number_format($stats['nilaiKatalog'], 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs font-medium text-slate-500">akumulasi harga × stok</p>
        </div>
    </div>

    <!-- Analytics Grid: Category Distribution Chart + Low Stock Panel -->
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Category Stock Bar Chart -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 lg:col-span-7">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-base font-bold text-slate-900">Distribusi Stok per Kategori</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Perbandingan jumlah unit stok dan nilai inventaris tiap kategori.</p>
                </div>
                <span class="rounded-lg bg-emerald-50 px-2.5 py-1 font-mono text-[11px] font-semibold text-emerald-700">
                    {{ count($categoryBreakdown) }} Kategori
                </span>
            </div>

            <div class="mt-6 space-y-4">
                @foreach ($categoryBreakdown as $cat)
                    @php
                        $percent = round(($cat['total_stok'] / $maxStokCat) * 100);
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs">
                            <a href="{{ route('products.index', ['kategori' => $cat['nama']]) }}" class="font-semibold text-slate-800 hover:text-emerald-700">
                                {{ $cat['nama'] }}
                                <span class="ml-1 font-normal text-slate-400">({{ $cat['jumlah_sku'] }} SKU)</span>
                            </a>
                            <span class="font-mono text-slate-600 tabular-nums">
                                <strong class="text-slate-900">{{ $cat['total_stok'] }} unit</strong> · Rp {{ number_format($cat['nilai'], 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                            <div
                                class="h-full rounded-full bg-gradient-to-r from-emerald-600 to-teal-500 transition-all duration-500"
                                style="width: {{ max($percent, 4) }}%"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Low Stock Watchlist -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 lg:col-span-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-base font-bold text-slate-900">Prioritas Restock</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Produk dengan stok paling rendah saat ini.</p>
                </div>
                <a href="{{ route('products.index', ['sort' => 'stok']) }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                    Lihat semua
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse ($lowStockProducts as $item)
                    <a
                        href="{{ route('products.edit', $item) }}"
                        class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50/70 px-3.5 py-2.5 transition hover:border-emerald-200 hover:bg-emerald-50/40"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <img src="{{ $item->foto_url }}" alt="{{ $item->nama }}" class="h-10 w-10 shrink-0 rounded-lg object-cover ring-1 ring-slate-200" />
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-slate-900">{{ $item->nama }}</p>
                                <p class="font-mono text-[11px] text-slate-500 tabular-nums">{{ $item->formatted_harga }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-lg px-2 py-1 font-mono text-[11px] font-semibold tabular-nums {{ $item->stok <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-slate-200/70 text-slate-700' }}">
                            {{ $item->stok }} unit
                        </span>
                    </a>
                @empty
                    <p class="py-8 text-center text-xs text-slate-400">Semua stok produk dalam kondisi aman.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Products Strip -->
    <div class="mt-6">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-base font-bold text-slate-900">Produk Terbaru di Katalog</h2>
            <a href="{{ route('products.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                Kelola semua produk →
            </a>
        </div>

        <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($recentProducts as $product)
                <a
                    href="{{ route('products.edit', $product) }}"
                    class="group overflow-hidden rounded-xl border border-slate-200/80 bg-white transition hover:border-emerald-300"
                >
                    <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                        <img src="{{ $product->foto_url }}" alt="{{ $product->nama }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
                    </div>
                    <div class="p-3.5">
                        <span class="font-mono text-[10px] font-semibold uppercase text-emerald-700">{{ $product->kategori }}</span>
                        <p class="mt-0.5 truncate text-xs font-semibold text-slate-900">{{ $product->nama }}</p>
                        <p class="mt-1 font-mono text-sm font-bold text-slate-900 tabular-nums">{{ $product->formatted_harga }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>
