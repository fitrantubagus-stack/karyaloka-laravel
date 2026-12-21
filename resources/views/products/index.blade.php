<x-app-layout>
    <x-slot name="title">Katalog Produk</x-slot>

    <x-alert :message="session('success')" />

    @php
        $productsPayload = $products->getCollection()->mapWithKeys(fn ($p) => [
            $p->id => [
                'id' => $p->id,
                'sku' => '#KL-' . str_pad((string) $p->id, 4, '0', STR_PAD_LEFT),
                'nama' => $p->nama,
                'kategori' => $p->kategori,
                'harga' => $p->formatted_harga,
                'stok' => $p->stok,
                'deskripsi' => $p->deskripsi ?: 'Belum ada deskripsi produk.',
                'foto_url' => $p->foto_url,
                'edit_url' => route('products.edit', $p),
                'delete_url' => route('products.destroy', $p),
                'updated_at' => optional($p->updated_at)->diffForHumans() ?? '-',
            ],
        ]);
    @endphp

    <div
        x-data="{
            viewMode: ['table', 'grid'].includes(localStorage.getItem('karyaloka_products_view')) ? localStorage.getItem('karyaloka_products_view') : 'table',
            productsMap: @js($productsPayload),
            detailProduct: null,
            deleteProduct: null,
            setView(mode) {
                this.viewMode = mode;
                localStorage.setItem('karyaloka_products_view', mode);
            },
            openDetail(id) {
                this.detailProduct = this.productsMap[id] || null;
            },
            openDelete(id) {
                this.deleteProduct = this.productsMap[id] || null;
            },
            closeModals() {
                this.detailProduct = null;
                this.deleteProduct = null;
            }
        }"
        @keydown.escape.window="closeModals()"
    >
        <!-- 3-Card KPI Row with Line-Art Illustrations (BBJ / Core-System Admin Hero Style) -->
        <section class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3" aria-label="Ringkasan KPI katalog">
            <!-- Card 1: Solid #007D85 Featured Card -->
            <div class="group relative overflow-hidden rounded-2xl bg-[#007D85] p-6 text-white shadow-sm shadow-[#007D85]/20">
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
                        +{{ $stats['limitedCollab'] ?? 0 }} edisi limited collab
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
            </div>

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

                <!-- Two-Tone Line-Art Vault Illustration Bottom-Right -->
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
        </section>

        <!-- Page Header Action Bar & Solid Pill CTA -->
        <div class="mt-6 flex flex-col justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 md:flex-row md:items-center">
            <div class="min-w-0 max-w-xl">
                <h2 class="font-display text-xl font-bold tracking-tight text-[#142023] sm:text-2xl">
                    @if ($selectedKategori)
                        Kategori: {{ $selectedKategori }}
                    @elseif ($filterStok === 'menipis')
                        Produk Stok Menipis (&le; 5)
                    @else
                        Katalog Jam Tangan Anime
                    @endif
                </h2>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                    Kelola koleksi edisi kolaborasi anime, perbarui harga Rupiah, dan pantau ketersediaan stok studio.
                </p>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-3 self-start sm:flex-nowrap md:self-auto">
                <!-- Table / Grid View Toggle -->
                <div class="inline-flex items-center rounded-full border border-slate-200 bg-[#F8FAFB] p-1" role="group" aria-label="Mode tampilan katalog">
                    <button
                        type="button"
                        @click="setView('table')"
                        :aria-pressed="viewMode === 'table'"
                        :class="viewMode === 'table' ? 'bg-[#007D85] text-white shadow-sm' : 'text-slate-600 hover:text-[#142023]'"
                        class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18M3 12h18M3 18h18"/>
                        </svg>
                        Tabel
                    </button>
                    <button
                        type="button"
                        @click="setView('grid')"
                        :aria-pressed="viewMode === 'grid'"
                        :class="viewMode === 'grid' ? 'bg-[#007D85] text-white shadow-sm' : 'text-slate-600 hover:text-[#142023]'"
                        class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                        </svg>
                        Grid
                    </button>
                </div>

                <!-- Solid #007D85 Pill CTA with Crisp Ink Offset Shadow -->
                <a
                    href="{{ route('products.create') }}"
                    class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap rounded-full border border-[#142023] bg-[#007D85] px-5 py-2.5 text-xs font-bold text-white shadow-[2px_2px_0_#142023] transition hover:-translate-y-0.5 hover:bg-[#005E64] active:translate-y-0"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                    </svg>
                    Tambah Produk
                </a>
            </div>
        </div>

        <!-- Crisp Filter & Search Bar -->
        <form method="GET" action="{{ route('products.index') }}" class="mt-4 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-3.5 sm:flex-row sm:items-center">
            @if ($filterStok !== '')
                <input type="hidden" name="stok" value="{{ $filterStok }}">
            @endif
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                </svg>
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama produk, kategori, atau deskripsi..."
                    class="w-full rounded-xl border-slate-200 bg-[#F8FAFB] py-2 pl-10 pr-3 text-sm text-[#142023] placeholder-slate-400 shadow-none focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
                />
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select
                    name="kategori"
                    onchange="this.form.submit()"
                    class="rounded-xl border-slate-200 bg-[#F8FAFB] py-2 pl-3 pr-8 text-xs font-semibold text-slate-700 shadow-none focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($selectedKategori === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>

                <select
                    name="sort"
                    onchange="this.form.submit()"
                    class="rounded-xl border-slate-200 bg-[#F8FAFB] py-2 pl-3 pr-8 text-xs font-semibold text-slate-700 shadow-none focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
                >
                    <option value="terbaru" @selected($selectedSort === 'terbaru')>Urutkan: Terbaru</option>
                    <option value="termurah" @selected($selectedSort === 'termurah')>Harga: Termurah</option>
                    <option value="termahal" @selected($selectedSort === 'termahal')>Harga: Termahal</option>
                    <option value="stok" @selected($selectedSort === 'stok')>Stok: Paling Sedikit</option>
                </select>

                <button
                    type="submit"
                    class="rounded-full bg-[#007D85] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#005E64]"
                >
                    Terapkan
                </button>

                @if ($search !== '' || $selectedKategori !== '' || $selectedSort !== 'terbaru' || $filterStok !== '')
                    <a
                        href="{{ route('products.index') }}"
                        class="rounded-full border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Product Catalog Listing -->
        @if ($products->count() > 0)
            <!-- DEFAULT: TABLE VIEW -->
            <div x-show="viewMode === 'table'" class="mt-5 overflow-hidden rounded-2xl border border-slate-200/90 bg-white">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-[#F8FAFB] text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th scope="col" class="px-4 py-3.5">Produk</th>
                                <th scope="col" class="px-3 py-3.5">Kategori</th>
                                <th scope="col" class="px-3 py-3.5 text-right">Harga</th>
                                <th scope="col" class="px-3 py-3.5 text-center">Stok</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($products as $product)
                                <tr class="transition hover:bg-[#E6F5F6]/35">
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <img
                                                src="{{ $product->foto_url }}"
                                                alt="{{ $product->nama }}"
                                                class="h-11 w-12 shrink-0 rounded-xl object-cover ring-1 ring-slate-200"
                                            />
                                            <div class="min-w-0 max-w-[180px] sm:max-w-[210px] xl:max-w-[235px] 2xl:max-w-[320px]">
                                                <p class="truncate font-display text-sm font-bold text-[#142023]" title="{{ $product->nama }}">{{ $product->nama }}</p>
                                                <p class="font-mono text-[11px] text-slate-500">
                                                    #KL-{{ str_pad((string) $product->id, 4, '0', STR_PAD_LEFT) }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5">
                                        <span class="rounded-full border border-slate-200 bg-[#F8FAFB] px-2.5 py-1 text-xs font-semibold text-[#142023]">
                                            {{ $product->kategori }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-right font-mono text-sm font-bold text-[#007D85] tabular-nums">
                                        {{ $product->formatted_harga }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-center">
                                        @if ($product->stok <= 5)
                                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 font-mono text-xs font-semibold text-rose-800 tabular-nums">
                                                {{ $product->stok }} unit
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-[#E6F5F6] px-2.5 py-0.5 font-mono text-xs font-semibold text-[#007D85] tabular-nums">
                                                {{ $product->stok }} unit
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <button
                                                type="button"
                                                @click="openDetail({{ $product->id }})"
                                                class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-[#142023] transition hover:border-[#007D85]/40 hover:bg-[#E6F5F6] hover:text-[#007D85]"
                                            >
                                                Detail
                                            </button>
                                            <a
                                                href="{{ route('products.edit', $product) }}"
                                                class="inline-flex items-center gap-1 rounded-full bg-[#E6F5F6] px-2.5 py-1.5 text-xs font-semibold text-[#007D85] transition hover:bg-[#007D85] hover:text-white"
                                            >
                                                Edit
                                            </a>
                                            <button
                                                type="button"
                                                @click="openDelete({{ $product->id }})"
                                                class="inline-flex items-center gap-1 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- GRID VIEW (TOGGLE) -->
            <div x-show="viewMode === 'grid'" x-cloak class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white transition hover:border-[#007D85]/40 hover:shadow-sm">
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-slate-100">
                            <img
                                src="{{ $product->foto_url }}"
                                alt="{{ $product->nama }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                            />
                            <div class="absolute left-3 top-3">
                                <span class="rounded-full border border-slate-200/90 bg-white/95 px-2.5 py-0.5 text-[11px] font-semibold text-[#142023] backdrop-blur-sm">
                                    {{ $product->kategori }}
                                </span>
                            </div>
                            <div class="absolute right-3 top-3">
                                @if ($product->stok <= 5)
                                    <span class="rounded-full bg-rose-600 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-white tabular-nums">
                                        Stok {{ $product->stok }}
                                    </span>
                                @else
                                    <span class="rounded-full border border-[#007D85]/20 bg-[#E6F5F6]/95 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-[#007D85] tabular-nums backdrop-blur-sm">
                                        Stok {{ $product->stok }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col p-4 sm:p-5">
                            <h3 class="font-display text-base font-bold leading-snug text-[#142023] line-clamp-1">
                                {{ $product->nama }}
                            </h3>

                            <p class="mt-1.5 font-mono text-lg font-bold text-[#007D85] tabular-nums">
                                {{ $product->formatted_harga }}
                            </p>

                            <p class="mt-2 line-clamp-2 flex-1 text-xs leading-relaxed text-slate-600">
                                {{ $product->deskripsi ?: 'Belum ada deskripsi produk.' }}
                            </p>

                            <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-100 pt-3.5">
                                <span class="font-mono text-[11px] font-medium text-slate-500">
                                    #KL-{{ str_pad((string) $product->id, 4, '0', STR_PAD_LEFT) }}
                                </span>

                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="openDetail({{ $product->id }})"
                                        class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-[#142023] transition hover:border-[#007D85]/40 hover:bg-[#E6F5F6] hover:text-[#007D85]"
                                    >
                                        Detail
                                    </button>
                                    <a
                                        href="{{ route('products.edit', $product) }}"
                                        class="rounded-full bg-[#E6F5F6] px-2.5 py-1 text-xs font-semibold text-[#007D85] transition hover:bg-[#007D85] hover:text-white"
                                    >
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        @click="openDelete({{ $product->id }})"
                                        class="rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <p class="font-display text-lg font-bold text-[#142023]">Tidak ada produk ditemukan</p>
                <p class="mt-1 text-sm text-slate-600">
                    Coba ubah filter atau pencarian, atau tambahkan produk baru ke katalog KaryaLoka.
                </p>
                <a
                    href="{{ route('products.create') }}"
                    class="mt-5 inline-flex items-center gap-2 rounded-full border border-[#142023] bg-[#007D85] px-5 py-2.5 text-xs font-bold text-white shadow-[2px_2px_0_#142023] transition hover:bg-[#005E64]"
                >
                    + Tambah Produk Pertama
                </a>
            </div>
        @endif

        <!-- Detail Product Modal -->
        <div
            x-show="detailProduct !== null"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="detail-modal-title"
        >
            <div
                x-show="detailProduct !== null"
                x-transition.opacity
                @click="detailProduct = null"
                class="fixed inset-0 bg-slate-950/50 backdrop-blur-sm"
            ></div>

            <div
                x-show="detailProduct !== null"
                x-transition
                class="relative z-10 w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl"
            >
                <template x-if="detailProduct">
                    <div>
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
                            <img :src="detailProduct.foto_url" :alt="detailProduct.nama" class="h-full w-full object-cover" />
                            <button
                                type="button"
                                @click="detailProduct = null"
                                class="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-full bg-white/95 text-[#142023] shadow-sm transition hover:bg-[#142023] hover:text-white"
                                aria-label="Tutup detail"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <span
                                class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-[#142023]"
                                x-text="detailProduct.kategori"
                            ></span>
                        </div>

                        <div class="p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <span class="font-mono text-xs font-semibold text-slate-500" x-text="detailProduct.sku"></span>
                                    <h3 id="detail-modal-title" class="mt-0.5 font-display text-lg font-bold text-[#142023]" x-text="detailProduct.nama"></h3>
                                </div>
                                <span
                                    :class="detailProduct.stok <= 5 ? 'bg-rose-100 text-rose-800' : 'bg-[#E6F5F6] text-[#007D85]'"
                                    class="shrink-0 rounded-full px-3 py-1 font-mono text-xs font-semibold tabular-nums"
                                    x-text="detailProduct.stok + ' unit'"
                                ></span>
                            </div>

                            <p class="mt-2 font-mono text-xl font-bold text-[#007D85] tabular-nums" x-text="detailProduct.harga"></p>

                            <p class="mt-3 text-sm leading-relaxed text-slate-600" x-text="detailProduct.deskripsi"></p>

                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                <span class="text-xs text-slate-400" x-text="'Diperbarui ' + detailProduct.updated_at"></span>
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click="detailProduct = null"
                                        class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                                    >
                                        Tutup
                                    </button>
                                    <a
                                        :href="detailProduct.edit_url"
                                        class="rounded-full border border-[#142023] bg-[#007D85] px-4 py-2 text-xs font-bold text-white shadow-[2px_2px_0_#142023] transition hover:bg-[#005E64]"
                                    >
                                        Edit Produk
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div
            x-show="deleteProduct !== null"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-modal-title"
        >
            <div
                x-show="deleteProduct !== null"
                x-transition.opacity
                @click="deleteProduct = null"
                class="fixed inset-0 bg-slate-950/50 backdrop-blur-sm"
            ></div>

            <div
                x-show="deleteProduct !== null"
                x-transition
                class="relative z-10 w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl"
            >
                <template x-if="deleteProduct">
                    <form method="POST" :action="deleteProduct.delete_url">
                        @csrf
                        @method('DELETE')

                        <div class="flex items-start gap-3.5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                                    <path d="M12 9v4m0 4h.01" />
                                </svg>
                            </span>
                            <div>
                                <h3 id="delete-modal-title" class="font-display text-lg font-bold text-[#142023]">
                                    Hapus Produk?
                                </h3>
                                <p class="mt-1 text-sm text-slate-600">
                                    Anda yakin ingin menghapus <strong class="text-[#142023]" x-text="deleteProduct.nama"></strong> (<span class="font-mono text-xs" x-text="deleteProduct.sku"></span>)? Tindakan ini tidak dapat dibatalkan.
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-2.5">
                            <button
                                type="button"
                                @click="deleteProduct = null"
                                class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                class="rounded-full border border-[#142023] bg-rose-600 px-4 py-2 text-xs font-bold text-white shadow-[2px_2px_0_#142023] transition hover:bg-rose-700"
                            >
                                Ya, Hapus Produk
                            </button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </div>
</x-app-layout>
