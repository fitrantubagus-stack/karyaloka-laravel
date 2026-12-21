<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <x-alert :message="session('success')" />

    <!-- Hero Welcome Banner (BBJ Style: Ice-Teal #E6F5F6 + Curved Ribbon SVG + Two-Tone Line-Art Illustration) -->
    <section class="relative overflow-hidden rounded-2xl bg-[#E6F5F6] px-6 py-7 sm:px-9 sm:py-8">
        <!-- Sweeping Curved Ribbon SVG in Background -->
        <svg
            class="pointer-events-none absolute inset-0 h-full w-full"
            viewBox="0 0 1100 280"
            fill="none"
            preserveAspectRatio="none"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
        >
            <path
                d="M-60 250C120 175 260 40 480 85C700 130 780 265 1020 140C1080 108 1125 65 1160 25"
                stroke="#007D85"
                stroke-opacity="0.1"
                stroke-width="44"
                stroke-linecap="round"
            />
            <circle cx="940" cy="40" r="64" fill="#FFFFFF" fill-opacity="0.45" />
            <circle cx="180" cy="240" r="46" fill="#007D85" fill-opacity="0.06" />
        </svg>

        <div class="relative z-10 flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/85 px-3 py-1 text-[11px] font-semibold text-[#007D85] ring-1 ring-[#007D85]/15">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#007D85]"></span>
                    Katalog Operasional Aktif &middot; Ringkasan Dasbor KaryaLoka
                </span>

                @php
                    $firstName = explode(' ', trim((string) (Auth::user()?->name ?? 'Operator')))[0] ?: 'Operator';
                @endphp
                <h2 class="mt-3 font-display text-2xl font-bold tracking-tight text-[#142023] sm:text-3xl">
                    Halo, <span class="text-[#007D85]">{{ $firstName }}!</span>
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Pantau koleksi jam tangan kolaborasi anime, cek persediaan edisi terbatas Naruto &amp; Kuromi, dan kelola nilai inventaris studio secara real-time.
                </p>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('products.create') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#007D85] px-4 py-2.5 text-xs font-semibold text-white shadow-sm shadow-[#007D85]/20 transition hover:bg-[#005E64]"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                        Tambah Edisi Baru
                    </a>
                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-[#007D85]/25 bg-white px-4 py-2.5 text-xs font-semibold text-[#007D85] transition hover:bg-[#007D85]/5"
                    >
                        Kelola Katalog
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Custom Two-Tone Line-Art Illustration (Black Outlines + #007D85 Teal Fill: Watch Curator & Collector Boxes) -->
            <div class="hidden shrink-0 md:block">
                <svg class="h-40 w-60 lg:h-44 lg:w-64" viewBox="0 0 260 180" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <!-- Collector Display Box (Left) -->
                    <rect x="20" y="96" width="76" height="58" rx="10" fill="#FFFFFF" stroke="#142023" stroke-width="2.2" />
                    <path d="M20 114H96" stroke="#142023" stroke-width="2.2" />
                    <rect x="46" y="108" width="24" height="10" rx="3" fill="#007D85" stroke="#142023" stroke-width="1.8" />
                    <circle cx="58" cy="134" r="9" fill="#E6F5F6" stroke="#142023" stroke-width="1.8" />
                    <path d="M58 130V134L61 136" stroke="#007D85" stroke-width="1.8" stroke-linecap="round" />

                    <!-- Hero Featured Wristwatch Stand (Center) -->
                    <rect x="116" y="24" width="28" height="24" rx="5" fill="#007D85" stroke="#142023" stroke-width="2.2" />
                    <rect x="116" y="124" width="28" height="30" rx="5" fill="#007D85" stroke="#142023" stroke-width="2.2" />
                    <circle cx="130" cy="86" r="40" fill="#FFFFFF" stroke="#142023" stroke-width="2.4" />
                    <circle cx="130" cy="86" r="31" fill="#E6F5F6" stroke="#007D85" stroke-width="2" />
                    <!-- Crown Button -->
                    <rect x="170" y="79" width="8" height="14" rx="3" fill="#007D85" stroke="#142023" stroke-width="2" />
                    <!-- 10:10 Watch Hands & Pinion -->
                    <path d="M130 86L114 75" stroke="#142023" stroke-width="2.8" stroke-linecap="round" />
                    <path d="M130 86L147 71" stroke="#007D85" stroke-width="2.8" stroke-linecap="round" />
                    <circle cx="130" cy="86" r="4" fill="#142023" />
                    <!-- Hour Markers -->
                    <path d="M130 60V64M130 108V112M104 86H108M152 86H156" stroke="#142023" stroke-width="2" stroke-linecap="round" />

                    <!-- Anime Certificate / Collector Tag (Right) -->
                    <rect x="184" y="88" width="58" height="66" rx="10" fill="#FFFFFF" stroke="#142023" stroke-width="2.2" />
                    <rect x="194" y="100" width="38" height="10" rx="4" fill="#007D85" />
                    <path d="M195 122H231M195 132H223M195 142H217" stroke="#142023" stroke-width="2" stroke-linecap="round" />
                    <!-- Floating Sparkle Accents -->
                    <path d="M214 36L217 44L225 47L217 50L214 58L211 50L203 47L211 44L214 36Z" fill="#007D85" stroke="#142023" stroke-width="1.6" stroke-linejoin="round" />
                    <circle cx="72" cy="54" r="6" fill="#FFFFFF" stroke="#007D85" stroke-width="2" />
                    <circle cx="236" cy="64" r="4" fill="#007D85" />
                </svg>
            </div>
        </div>
    </section>

    @if ($stats['stokMenipis'] > 0)
        <!-- Compact Low-Stock Alert Bar -->
        <div class="mt-5 flex flex-col justify-between gap-3 rounded-2xl border border-amber-200/90 bg-amber-50/90 px-5 py-3.5 sm:flex-row sm:items-center">
            <div class="flex items-center gap-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-200/80 text-amber-900">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                        <path d="M12 9v4m0 4h.01" />
                    </svg>
                </span>
                <p class="text-xs font-semibold text-amber-950 sm:text-sm">
                    Perhatian Restock: {{ $stats['stokMenipis'] }} edisi memiliki stok menipis (&le; 5 unit).
                </p>
            </div>
            <a
                href="{{ route('products.index', ['stok' => 'menipis']) }}"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-amber-700 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-amber-800"
            >
                Tinjau Stok Menipis &rarr;
            </a>
        </div>
    @endif

    <!-- 3-Card "Ringkasan Katalog" Row (Matching BBJ's "Dampak Kami" 3 Cards) -->
    <section class="mt-7">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-display text-lg font-bold tracking-tight text-[#142023]">Ringkasan Katalog</h2>
            <a href="{{ route('products.index') }}" class="text-xs font-semibold text-[#007D85] hover:underline">
                Lihat semua edisi &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            <!-- Card 1: Solid #007D85 Featured Card -->
            <a
                href="{{ route('products.index') }}"
                class="group relative overflow-hidden rounded-2xl bg-[#007D85] p-6 text-white shadow-sm shadow-[#007D85]/20 transition hover:bg-[#006B72]"
            >
                <div class="relative z-10 max-w-[70%]">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="6" />
                            <polyline points="12 9 12 12 14 13.5" />
                            <path d="M9.5 2h5M9.5 22h5" />
                        </svg>
                    </span>
                    <p class="mt-4 text-xs font-semibold text-white/85">Total Koleksi</p>
                    <p class="mt-1 font-display text-3xl font-bold tracking-tight tabular-nums">
                        {{ $stats['totalProduk'] }} Edisi
                    </p>
                    <p class="mt-2 inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-0.5 text-[11px] font-medium text-white">
                        +{{ $stats['limitedCollab'] ?? 0 }} edisi anime aktif
                    </p>
                </div>

                <!-- Crisp Line-Art Wristwatch Illustration Overlapping Bottom-Right -->
                <svg
                    class="pointer-events-none absolute -bottom-3 -right-2 h-28 w-28 opacity-95 transition duration-300 group-hover:scale-105"
                    viewBox="0 0 120 120"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                >
                    <rect x="46" y="10" width="28" height="22" rx="6" fill="#005E64" stroke="#FFFFFF" stroke-width="2" />
                    <rect x="46" y="88" width="28" height="24" rx="6" fill="#005E64" stroke="#FFFFFF" stroke-width="2" />
                    <circle cx="60" cy="60" r="30" fill="#009CA6" stroke="#FFFFFF" stroke-width="2.4" />
                    <circle cx="60" cy="60" r="22" fill="#007D85" stroke="#E6F5F6" stroke-width="1.6" />
                    <path d="M60 60L49 52" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" />
                    <path d="M60 60L72 49" stroke="#E6F5F6" stroke-width="2.4" stroke-linecap="round" />
                    <circle cx="60" cy="60" r="3" fill="#FFFFFF" />
                </svg>
            </a>

            <!-- Card 2: White Card — Total Unit Stok -->
            <div class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6">
                <div class="relative z-10 max-w-[70%]">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#E6F5F6] text-[#007D85]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </span>
                    <p class="mt-4 text-xs font-semibold text-slate-500">Total Unit Stok</p>
                    <p class="mt-1 font-display text-3xl font-bold tracking-tight text-[#142023] tabular-nums">
                        {{ number_format($stats['totalStok'], 0, ',', '.') }}
                    </p>
                    <p class="mt-2 inline-flex items-center gap-1 rounded-full bg-[#E6F5F6] px-2.5 py-0.5 text-[11px] font-semibold text-[#007D85]">
                        +unit siap kirim
                    </p>
                </div>

                <!-- Two-Tone Line-Art Collector Box Illustration Bottom-Right -->
                <svg
                    class="pointer-events-none absolute -bottom-2 -right-2 h-24 w-28"
                    viewBox="0 0 120 100"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                >
                    <rect x="26" y="34" width="76" height="54" rx="10" fill="#E6F5F6" stroke="#142023" stroke-width="2" />
                    <path d="M26 52H102" stroke="#142023" stroke-width="2" />
                    <rect x="52" y="46" width="24" height="10" rx="3" fill="#007D85" stroke="#142023" stroke-width="1.8" />
                    <path d="M40 24L64 14L88 24" stroke="#007D85" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>

            <!-- Card 3: White Card — Nilai Katalog -->
            <div class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6 md:col-span-2 xl:col-span-1">
                <div class="relative z-10 pr-16 xl:pr-20">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#E6F5F6] text-[#007D85]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v10M9.5 10h4a1.5 1.5 0 010 3h-3a1.5 1.5 0 000 3H15" />
                        </svg>
                    </span>
                    <p class="mt-4 text-xs font-semibold text-slate-500">Nilai Katalog</p>
                    <p class="mt-1 whitespace-nowrap font-display text-2xl font-bold tracking-tight text-[#142023] tabular-nums">
                        Rp {{ number_format($stats['nilaiKatalog'], 0, ',', '.') }}
                    </p>
                    <p class="mt-2 inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $stats['stokMenipis'] > 0 ? 'bg-rose-50 text-rose-700' : 'bg-[#E6F5F6] text-[#007D85]' }}">
                        Stok menipis: {{ $stats['stokMenipis'] }} edisi
                    </p>
                </div>

                <!-- Two-Tone Line-Art Tag / Vault Illustration Bottom-Right -->
                <svg
                    class="pointer-events-none absolute -bottom-2 -right-2 h-20 w-20 xl:h-24 xl:w-24"
                    viewBox="0 0 100 100"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                >
                    <rect x="24" y="24" width="60" height="64" rx="12" fill="#E6F5F6" stroke="#142023" stroke-width="2" />
                    <circle cx="54" cy="52" r="14" fill="#FFFFFF" stroke="#007D85" stroke-width="2" />
                    <path d="M54 45V59M50 49H56.5C58 49 58 52 56.5 52H51.5C50 52 50 55 51.5 55H58" stroke="#142023" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </div>
        </div>
    </section>

    <!-- Bottom 2-Column Statistics Cards -->
    <section class="mt-7 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Left: Statistik Kategori -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-base font-bold text-[#142023]">Statistik Kategori</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Distribusi unit stok &amp; nilai katalog per lini jam tangan.</p>
                </div>
                <span class="shrink-0 whitespace-nowrap rounded-full bg-[#E6F5F6] px-3 py-1 font-mono text-[11px] font-semibold text-[#007D85]">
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
                            <a href="{{ route('products.index', ['kategori' => $cat['nama']]) }}" class="font-semibold text-[#142023] transition hover:text-[#007D85]">
                                {{ $cat['nama'] }}
                                <span class="ml-1 font-normal text-slate-400">({{ $cat['jumlah_sku'] }} edisi)</span>
                            </a>
                            <span class="font-mono text-slate-500 tabular-nums">
                                <strong class="text-[#142023]">{{ $cat['total_stok'] }} unit</strong> &middot; Rp {{ number_format($cat['nilai'], 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                            <div
                                class="h-full rounded-full bg-[#007D85] transition-all duration-500"
                                style="width: {{ $cat['total_stok'] > 0 ? max($percent, 5) : 0 }}%"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Right: Prioritas Restock -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 lg:col-span-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-base font-bold text-[#142023]">Prioritas Restock</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Edisi anime dengan stok terendah untuk segera diisi ulang.</p>
                </div>
                <a href="{{ route('products.index', ['sort' => 'stok']) }}" class="shrink-0 whitespace-nowrap text-xs font-semibold text-[#007D85] hover:underline">
                    Lihat semua
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse ($lowStockProducts as $item)
                    <a
                        href="{{ route('products.edit', $item) }}"
                        class="flex items-center justify-between gap-3 rounded-xl border border-slate-200/70 bg-[#F8FAFB] px-3.5 py-2.5 transition hover:border-[#007D85]/40 hover:bg-[#E6F5F6]/50"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <img src="{{ $item->foto_url }}" alt="{{ $item->nama }}" class="h-11 w-11 shrink-0 rounded-lg object-cover ring-1 ring-slate-200" />
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-[#142023]">{{ $item->nama }}</p>
                                <p class="whitespace-nowrap font-mono text-[11px] text-slate-500 tabular-nums">{{ $item->formatted_harga }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-lg px-2.5 py-1 font-mono text-[11px] font-semibold tabular-nums {{ $item->stok <= 5 ? 'bg-rose-100 text-rose-700' : 'bg-[#E6F5F6] text-[#007D85]' }}">
                            {{ $item->stok }} unit
                        </span>
                    </a>
                @empty
                    <p class="py-8 text-center text-xs text-slate-500">Semua stok edisi dalam kondisi aman.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Koleksi Anime Terbaru Strip -->
    <section class="mt-7 rounded-2xl border border-slate-200/80 bg-white p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-display text-base font-bold text-[#142023]">Koleksi Anime Terbaru</h2>
                <p class="mt-0.5 text-xs text-slate-500">Klik kartu untuk mengedit detail harga, stok, atau foto edisi.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-xs font-semibold text-[#007D85] hover:underline">
                Kelola semua produk &rarr;
            </a>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($recentProducts as $product)
                <a
                    href="{{ route('products.edit', $product) }}"
                    class="group overflow-hidden rounded-xl border border-slate-200/80 bg-[#F8FAFB] transition hover:border-[#007D85]/40 hover:bg-white hover:shadow-sm"
                >
                    <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                        <img src="{{ $product->foto_url }}" alt="{{ $product->nama }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
                    </div>
                    <div class="p-3.5">
                        <span class="font-mono text-[10px] font-semibold uppercase tracking-wide text-[#007D85]">{{ $product->kategori }}</span>
                        <p class="mt-0.5 truncate text-xs font-semibold text-[#142023]">{{ $product->nama }}</p>
                        <div class="mt-1.5 flex items-center justify-between gap-2">
                            <p class="whitespace-nowrap font-mono text-sm font-bold text-[#142023] tabular-nums">{{ $product->formatted_harga }}</p>
                            <span class="shrink-0 whitespace-nowrap font-mono text-[11px] font-semibold text-slate-500 tabular-nums">{{ $product->stok }} unit</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
</x-app-layout>
