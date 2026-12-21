<x-app-layout>
    <x-slot name="title">Katalog Produk</x-slot>

    <x-alert :message="session('success')" />

    <div
        x-data="{
            viewMode: ['grid', 'table'].includes(localStorage.getItem('karyaloka_products_view')) ? localStorage.getItem('karyaloka_products_view') : 'grid',
            setView(mode) {
                this.viewMode = mode;
                localStorage.setItem('karyaloka_products_view', mode);
            }
        }"
    >
        <!-- Page Header (no eyebrow/kicker above heading) -->
        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-end">
            <div>
                <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    @if ($selectedKategori)
                        Kategori: {{ $selectedKategori }}
                    @elseif ($filterStok === 'menipis')
                        Produk Stok Menipis (&le; 5)
                    @else
                        Katalog Produk KaryaLoka
                    @endif
                </h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Tambah, cari, filter, perbarui harga Rupiah, dan kelola foto studio produk dalam tampilan kartu atau tabel.
                </p>
            </div>

            <div class="flex items-center gap-2.5 self-start sm:self-auto">
                <!-- Grid / Table View Toggle -->
                <div class="inline-flex items-center rounded-xl border border-slate-200 bg-slate-50 p-1" role="group" aria-label="Mode tampilan katalog">
                    <button
                        type="button"
                        @click="setView('grid')"
                        :aria-pressed="viewMode === 'grid'"
                        :class="viewMode === 'grid' ? 'bg-[#006039] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                        </svg>
                        Grid
                    </button>
                    <button
                        type="button"
                        @click="setView('table')"
                        :aria-pressed="viewMode === 'table'"
                        :class="viewMode === 'table' ? 'bg-[#006039] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18M3 12h18M3 18h18"/>
                        </svg>
                        Tabel
                    </button>
                </div>

                <a
                    href="{{ route('products.create') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#006039] px-4 py-2.5 text-xs font-semibold text-white shadow-sm shadow-[#006039]/20 transition hover:bg-[#004629]"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                    </svg>
                    Tambah Produk
                </a>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <form method="GET" action="{{ route('products.index') }}" class="mt-6 flex flex-col gap-3 rounded-2xl border border-slate-200/90 bg-slate-50/80 p-3.5 sm:flex-row sm:items-center">
            @if ($filterStok !== '')
                <input type="hidden" name="stok" value="{{ $filterStok }}">
            @endif
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                </svg>
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama produk, kategori, atau deskripsi..."
                    class="w-full rounded-xl border-slate-300 bg-white py-2 pl-9 pr-3 text-sm text-slate-900 placeholder-slate-500 shadow-none focus:border-[#006039] focus:ring-1 focus:ring-[#006039]"
                />
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select
                    name="kategori"
                    onchange="this.form.submit()"
                    class="rounded-xl border-slate-300 bg-white py-2 pl-3 pr-8 text-xs font-medium text-slate-700 shadow-none focus:border-[#006039] focus:ring-1 focus:ring-[#006039]"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($selectedKategori === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>

                <select
                    name="sort"
                    onchange="this.form.submit()"
                    class="rounded-xl border-slate-300 bg-white py-2 pl-3 pr-8 text-xs font-medium text-slate-700 shadow-none focus:border-[#006039] focus:ring-1 focus:ring-[#006039]"
                >
                    <option value="terbaru" @selected($selectedSort === 'terbaru')>Urutkan: Terbaru</option>
                    <option value="termurah" @selected($selectedSort === 'termurah')>Harga: Termurah</option>
                    <option value="termahal" @selected($selectedSort === 'termahal')>Harga: Termahal</option>
                    <option value="stok" @selected($selectedSort === 'stok')>Stok: Paling Sedikit</option>
                </select>

                <button
                    type="submit"
                    class="rounded-xl bg-[#006039] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#004629]"
                >
                    Terapkan
                </button>

                @if ($search !== '' || $selectedKategori !== '' || $selectedSort !== 'terbaru' || $filterStok !== '')
                    <a
                        href="{{ route('products.index') }}"
                        class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-100"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Product Catalog Listing -->
        @if ($products->count() > 0)
            <!-- GRID VIEW -->
            <div x-show="viewMode === 'grid'" class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white transition hover:border-[#006039]/40 hover:shadow-sm">
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-slate-100">
                            <img
                                src="{{ $product->foto_url }}"
                                alt="{{ $product->nama }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                loading="lazy"
                            />
                            <div class="absolute left-3 top-3">
                                <span class="rounded-lg border border-slate-200/90 bg-white/95 px-2.5 py-0.5 text-[11px] font-semibold text-slate-800 backdrop-blur-sm">
                                    {{ $product->kategori }}
                                </span>
                            </div>
                            <div class="absolute right-3 top-3">
                                @if ($product->stok <= 5)
                                    <span class="rounded-lg bg-rose-600 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-white tabular-nums">
                                        Stok {{ $product->stok }}
                                    </span>
                                @else
                                    <span class="rounded-lg border border-emerald-200 bg-emerald-50/95 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-[#004629] tabular-nums backdrop-blur-sm">
                                        Stok {{ $product->stok }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col p-4 sm:p-5">
                            <h2 class="font-display text-base font-bold leading-snug text-slate-900 line-clamp-1">
                                {{ $product->nama }}
                            </h2>

                            <p class="mt-1.5 font-mono text-lg font-bold text-[#006039] tabular-nums">
                                {{ $product->formatted_harga }}
                            </p>

                            <p class="mt-2 line-clamp-2 flex-1 text-xs leading-relaxed text-slate-600">
                                {{ $product->deskripsi ?: 'Belum ada deskripsi produk.' }}
                            </p>

                            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3.5">
                                <span class="font-mono text-[11px] font-medium text-slate-500">
                                    #KL-{{ str_pad((string) $product->id, 4, '0', STR_PAD_LEFT) }}
                                </span>

                                <a
                                    href="{{ route('products.edit', $product) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-[#006039]/25 bg-emerald-50/80 px-3 py-1.5 text-xs font-semibold text-[#004629] transition hover:bg-[#006039] hover:text-white"
                                >
                                    Edit Produk
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- TABLE VIEW -->
            <div x-show="viewMode === 'table'" x-cloak class="mt-6 overflow-hidden rounded-2xl border border-slate-200/90 bg-white">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50/90 text-[11px] font-semibold uppercase tracking-wider text-slate-600">
                            <tr>
                                <th scope="col" class="px-4 py-3.5">Produk</th>
                                <th scope="col" class="px-4 py-3.5">Kategori</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Harga</th>
                                <th scope="col" class="px-4 py-3.5 text-center">Stok</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($products as $product)
                                <tr class="transition hover:bg-emerald-50/35">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <img
                                                src="{{ $product->foto_url }}"
                                                alt="{{ $product->nama }}"
                                                class="h-12 w-14 shrink-0 rounded-lg object-cover ring-1 ring-slate-200"
                                                loading="lazy"
                                            />
                                            <div class="min-w-0">
                                                <p class="truncate font-display text-sm font-bold text-slate-900">{{ $product->nama }}</p>
                                                <p class="font-mono text-[11px] text-slate-500">
                                                    #KL-{{ str_pad((string) $product->id, 4, '0', STR_PAD_LEFT) }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <span class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                            {{ $product->kategori }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right font-mono text-sm font-bold text-[#006039] tabular-nums">
                                        {{ $product->formatted_harga }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-center">
                                        @if ($product->stok <= 5)
                                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 font-mono text-xs font-semibold text-rose-800 tabular-nums">
                                                {{ $product->stok }} unit
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 font-mono text-xs font-semibold text-[#004629] tabular-nums">
                                                {{ $product->stok }} unit
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right">
                                        <a
                                            href="{{ route('products.edit', $product) }}"
                                            class="inline-flex items-center gap-1 rounded-lg border border-[#006039]/25 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-[#004629] transition hover:bg-[#006039] hover:text-white"
                                        >
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 px-6 py-16 text-center">
                <p class="font-display text-lg font-bold text-slate-900">Tidak ada produk ditemukan</p>
                <p class="mt-1 text-sm text-slate-600">
                    Coba ubah filter atau pencarian, atau tambahkan produk baru ke katalog KaryaLoka.
                </p>
                <a
                    href="{{ route('products.create') }}"
                    class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#006039] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#004629]"
                >
                    + Tambah Produk Pertama
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
