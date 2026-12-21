<x-app-layout>
    <x-slot name="title">Ringkasan Dasbor</x-slot>

    <x-alert :message="session('success')" />

    <!-- Page Header (no eyebrow/kicker above heading) -->
    <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-end">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Ringkasan Dasbor KaryaLoka
            </h1>
            <p class="mt-1.5 text-sm text-slate-600">
                Pantau status stok gudang, distribusi kategori produk, dan nilai inventaris katalog secara langsung.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a
                href="{{ route('products.index') }}"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-[#006039]/30 hover:bg-slate-50 hover:text-[#006039]"
            >
                Buka Katalog
            </a>
            <a
                href="{{ route('products.create') }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-[#006039] px-4 py-2.5 text-xs font-semibold text-white shadow-sm shadow-[#006039]/20 transition hover:bg-[#004629]"
            >
                + Tambah Produk
            </a>
        </div>
    </div>

    <!-- Operational Status Banners -->
    <div class="mt-6 space-y-3">
        @if ($stats['stokMenipis'] > 0)
            <!-- Yellow Low-Stock Warning Banner -->
            <div class="flex flex-col justify-between gap-3 rounded-2xl border border-amber-300/90 bg-amber-50 px-4 py-3.5 sm:flex-row sm:items-center">
                <div class="flex items-start gap-3 sm:items-center">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-200/80 text-amber-900">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            <path d="M12 9v4m0 4h.01"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-amber-950">
                            Perhatian Restock: {{ $stats['stokMenipis'] }} produk memiliki stok menipis (&le; 5 unit).
                        </p>
                        <p class="text-xs text-amber-900/90">
                            Segera perbarui jumlah persediaan agar SKU unggulan tetap tersedia di katalog.
                        </p>
                    </div>
                </div>
                <a
                    href="{{ route('products.index', ['stok' => 'menipis']) }}"
                    class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-xl bg-amber-700 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-amber-800"
                >
                    Tinjau Stok Menipis
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        @endif

        <!-- Green Status Action Banner -->
        <div class="flex flex-col justify-between gap-3 rounded-2xl border border-[#006039]/25 bg-emerald-50/80 px-4 py-3.5 sm:flex-row sm:items-center">
            <div class="flex items-start gap-3 sm:items-center">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#006039] text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6L9 17l-5-5"/>
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-semibold text-[#004629]">
                        Katalog Operasional Aktif — {{ $stats['totalProduk'] }} SKU terpublikasi dengan {{ number_format($stats['totalStok'], 0, ',', '.') }} unit siap kirim.
                    </p>
                    <p class="text-xs text-[#006039]">
                        Unggah produk baru atau perbarui harga Rupiah dan stok kapan saja melalui panel katalog.
                    </p>
                </div>
            </div>
            <a
                href="{{ route('products.create') }}"
                class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-xl bg-[#006039] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#004629]"
            >
                + Tambah Produk Baru
            </a>
        </div>
    </div>

    <!-- 4 Pastel-Tinted Overview Cards (Rose, Emerald, Sky, Amber) with Circular Icon Badges -->
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <!-- Rose Card: Low Stock -->
        <a
            href="{{ route('products.index', ['stok' => 'menipis']) }}"
            class="group rounded-2xl border border-rose-200/90 bg-rose-50/80 p-5 transition hover:border-rose-300"
        >
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-semibold text-rose-900">Stok Menipis (&le; 5)</p>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-700 ring-1 ring-rose-200/80">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        <path d="M12 9v4m0 4h.01"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-3xl font-bold text-rose-950 tabular-nums">{{ $stats['stokMenipis'] }}</p>
            <p class="mt-1 text-xs font-medium text-rose-800">SKU perlu restock segera</p>
        </a>

        <!-- Emerald Card: Total SKU -->
        <a
            href="{{ route('products.index') }}"
            class="group rounded-2xl border border-emerald-200/90 bg-emerald-50/80 p-5 transition hover:border-emerald-300"
        >
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-semibold text-[#004629]">Total SKU Produk</p>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[#006039] ring-1 ring-emerald-200/80">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-3xl font-bold text-[#00361F] tabular-nums">{{ $stats['totalProduk'] }}</p>
            <p class="mt-1 text-xs font-medium text-[#006039]">aktif di katalog etalase</p>
        </a>

        <!-- Sky Card: Total Units -->
        <div class="rounded-2xl border border-sky-200/90 bg-sky-50/80 p-5">
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-semibold text-sky-900">Total Unit Stok</p>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-sky-100 text-sky-700 ring-1 ring-sky-200/80">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 3h18v18H3zM3 9h18M9 21V9"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-3xl font-bold text-sky-950 tabular-nums">{{ number_format($stats['totalStok'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs font-medium text-sky-800">unit persediaan siap kirim</p>
        </div>

        <!-- Amber Card: Catalog Value -->
        <div class="rounded-2xl border border-amber-200/90 bg-amber-50/80 p-5">
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-semibold text-amber-950">Estimasi Nilai Katalog</p>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-[#8A6820] ring-1 ring-amber-200/80">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v10M9.5 10h4a1.5 1.5 0 010 3h-3a1.5 1.5 0 000 3H15"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-mono text-xl font-bold text-amber-950 tabular-nums sm:text-2xl">
                Rp {{ number_format($stats['nilaiKatalog'], 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs font-medium text-amber-900">akumulasi harga &times; stok</p>
        </div>
    </div>

    <!-- Analytics Grid: Category Distribution Chart + Restock Priority Panel -->
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Category Stock Distribution Chart -->
        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-base font-bold text-slate-900">Distribusi Stok per Kategori</h2>
                    <p class="mt-0.5 text-xs text-slate-600">Perbandingan jumlah unit stok dan estimasi nilai inventaris tiap kategori.</p>
                </div>
                <span class="rounded-full border border-[#006039]/20 bg-emerald-50 px-3 py-1 font-mono text-[11px] font-semibold text-[#006039]">
                    {{ count($categoryBreakdown) }} Kategori
                </span>
            </div>

            <div class="mt-6 space-y-4">
                @foreach ($categoryBreakdown as $cat)
                    @php
                        $percent = round(($cat['total_stok'] / $maxStokCat) * 100);
                    @endphp
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <a href="{{ route('products.index', ['kategori' => $cat['nama']]) }}" class="font-semibold text-slate-800 transition hover:text-[#006039]">
                                {{ $cat['nama'] }}
                                <span class="ml-1 font-normal text-slate-500">({{ $cat['jumlah_sku'] }} SKU)</span>
                            </a>
                            <span class="font-mono text-slate-600 tabular-nums">
                                <strong class="text-slate-900">{{ $cat['total_stok'] }} unit</strong> &middot; Rp {{ number_format($cat['nilai'], 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                            <div
                                class="h-full rounded-full bg-[#006039] transition-all duration-500"
                                style="width: {{ $cat['total_stok'] > 0 ? max($percent, 4) : 0 }}%"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Restock Priority Watchlist -->
        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 lg:col-span-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-base font-bold text-slate-900">Prioritas Restock</h2>
                    <p class="mt-0.5 text-xs text-slate-600">Produk dengan persediaan terendah yang perlu segera ditambah.</p>
                </div>
                <a href="{{ route('products.index', ['sort' => 'stok']) }}" class="text-xs font-semibold text-[#006039] hover:underline">
                    Lihat semua
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse ($lowStockProducts as $item)
                    <a
                        href="{{ route('products.edit', $item) }}"
                        class="flex items-center justify-between gap-3 rounded-xl border border-slate-200/70 bg-slate-50/70 px-3.5 py-2.5 transition hover:border-[#006039]/30 hover:bg-emerald-50/40"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <img src="{{ $item->foto_url }}" alt="{{ $item->nama }}" class="h-11 w-11 shrink-0 rounded-lg object-cover ring-1 ring-slate-200" />
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-slate-900">{{ $item->nama }}</p>
                                <p class="font-mono text-[11px] text-slate-600 tabular-nums">{{ $item->formatted_harga }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-lg px-2.5 py-1 font-mono text-[11px] font-semibold tabular-nums {{ $item->stok <= 5 ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-900' }}">
                            {{ $item->stok }} unit
                        </span>
                    </a>
                @empty
                    <p class="py-8 text-center text-xs text-slate-500">Semua stok produk dalam kondisi aman.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Products Strip -->
    <div class="mt-8">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-base font-bold text-slate-900">Produk Terbaru di Katalog</h2>
            <a href="{{ route('products.index') }}" class="text-xs font-semibold text-[#006039] hover:underline">
                Kelola semua produk &rarr;
            </a>
        </div>

        <div class="mt-3.5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($recentProducts as $product)
                <a
                    href="{{ route('products.edit', $product) }}"
                    class="group overflow-hidden rounded-xl border border-slate-200/90 bg-white transition hover:border-[#006039]/40 hover:shadow-sm"
                >
                    <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                        <img src="{{ $product->foto_url }}" alt="{{ $product->nama }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
                    </div>
                    <div class="p-3.5">
                        <span class="font-mono text-[10px] font-semibold uppercase tracking-wide text-[#006039]">{{ $product->kategori }}</span>
                        <p class="mt-0.5 truncate text-xs font-semibold text-slate-900">{{ $product->nama }}</p>
                        <p class="mt-1 font-mono text-sm font-bold text-slate-900 tabular-nums">{{ $product->formatted_harga }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>
