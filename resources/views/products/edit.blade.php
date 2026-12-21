<x-app-layout>
    <x-slot name="title">Edit Produk</x-slot>

    <div>
        <!-- Breadcrumb & Header -->
        <div class="mb-6 flex flex-col justify-between gap-3 border-b border-slate-100 pb-5 sm:flex-row sm:items-end">
            <div>
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 transition hover:text-emerald-700">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                    </svg>
                    Kembali ke Katalog
                </a>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink">Edit Produk</h1>
                <p class="mt-1 font-mono text-xs text-zinc-400">
                    #KL-{{ str_pad((string) $product->id, 4, '0', STR_PAD_LEFT) }} · Terakhir diperbarui {{ $product->updated_at->diffForHumans() }}
                </p>
            </div>

            <button
                type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-product-deletion')"
                class="inline-flex items-center gap-1.5 self-start rounded-lg border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-600 hover:text-white sm:self-auto"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4z" clip-rule="evenodd" />
                </svg>
                Hapus Produk
            </button>
        </div>

        <form
            method="POST"
            action="{{ route('products.update', $product) }}"
            enctype="multipart/form-data"
            x-data="{
                imageUrl: '{{ $product->foto_url }}',
                nama: @js(old('nama', $product->nama)),
                kategori: @js(old('kategori', $product->kategori)),
                harga: @js(old('harga', number_format($product->harga, 0, ',', '.'))),
                stok: @js(old('stok', $product->stok)),
                previewFile(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.imageUrl = URL.createObjectURL(file);
                    }
                }
            }"
            class="grid grid-cols-1 gap-8 lg:grid-cols-12"
        >
            @csrf
            @method('PUT')

            <!-- Left Column: Form Inputs -->
            <div class="space-y-5 rounded-xl border border-zinc-200 bg-white p-6 lg:col-span-7">
                <div>
                    <label for="nama" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600">
                        Nama Produk <span class="text-terracotta">*</span>
                    </label>
                    <input
                        id="nama"
                        name="nama"
                        type="text"
                        x-model="nama"
                        required
                        class="mt-1.5 block w-full rounded-lg border-zinc-300 text-sm text-ink shadow-none focus:border-ink focus:ring-1 focus:ring-ink"
                    />
                    <x-input-error :messages="$errors->get('nama')" class="mt-1.5" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label for="kategori" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600">
                            Kategori <span class="text-terracotta">*</span>
                        </label>
                        <select
                            id="kategori"
                            name="kategori"
                            x-model="kategori"
                            class="mt-1.5 block w-full rounded-lg border-zinc-300 text-sm text-ink shadow-none focus:border-ink focus:ring-1 focus:ring-ink"
                        >
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('kategori')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="harga" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600">
                            Harga (Rp) <span class="text-terracotta">*</span>
                        </label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 font-mono text-xs text-zinc-400">Rp</span>
                            <input
                                id="harga"
                                name="harga"
                                type="text"
                                inputmode="numeric"
                                x-model="harga"
                                x-mask:dynamic="$money($input, ',', '.')"
                                required
                                class="block w-full rounded-lg border-zinc-300 pl-9 font-mono text-sm text-ink shadow-none tabular-nums focus:border-ink focus:ring-1 focus:ring-ink"
                            />
                        </div>
                        <x-input-error :messages="$errors->get('harga')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="stok" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600">
                            Stok Unit <span class="text-terracotta">*</span>
                        </label>
                        <input
                            id="stok"
                            name="stok"
                            type="number"
                            min="0"
                            x-model="stok"
                            required
                            class="mt-1.5 block w-full rounded-lg border-zinc-300 font-mono text-sm text-ink shadow-none tabular-nums focus:border-ink focus:ring-1 focus:ring-ink"
                        />
                        <x-input-error :messages="$errors->get('stok')" class="mt-1.5" />
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600">
                        Deskripsi Produk
                    </label>
                    <x-text-area
                        id="deskripsi"
                        name="deskripsi"
                        rows="4"
                        class="mt-1.5"
                    >{{ old('deskripsi', $product->deskripsi) }}</x-text-area>
                    <x-input-error :messages="$errors->get('deskripsi')" class="mt-1.5" />
                </div>

                <div>
                    <label for="foto" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600">
                        Ganti Foto Produk <span class="font-normal normal-case text-zinc-400">(opsional)</span>
                    </label>
                    <input
                        id="foto"
                        name="foto"
                        type="file"
                        accept="image/png,image/jpeg,image/jpg,image/webp"
                        @change="previewFile($event)"
                        class="mt-1.5 block w-full cursor-pointer rounded-lg border border-zinc-300 bg-zinc-50 text-xs text-zinc-600 file:mr-3 file:border-0 file:bg-ink file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:file:bg-zinc-800"
                    />
                    <p class="mt-1.5 text-[11px] text-zinc-400">Kosongkan jika tetap menggunakan foto saat ini. Foto lama akan dihapus otomatis saat diganti.</p>
                    <x-input-error :messages="$errors->get('foto')" class="mt-1.5" />
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-zinc-100 pt-5">
                    <a
                        href="{{ route('products.index') }}"
                        class="rounded-lg border border-zinc-200 px-4 py-2.5 text-sm font-medium text-zinc-600 transition hover:bg-zinc-50 hover:text-ink"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-900/15 transition hover:bg-emerald-800"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </div>

            <!-- Right Column: Sticky Live Preview Card -->
            <div class="lg:col-span-5">
                <div class="sticky top-24 rounded-xl border border-zinc-200 bg-white p-5">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="font-mono text-[11px] uppercase tracking-widest text-zinc-400">Live Preview Kartu</span>
                        <span class="rounded bg-zinc-100 px-2 py-0.5 font-mono text-[10px] text-zinc-500">Alpine.js</span>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white">
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-studio">
                            <img :src="imageUrl" alt="Preview foto produk" class="h-full w-full object-cover" />
                            <span
                                class="absolute left-3 top-3 rounded-md border border-zinc-200/80 bg-white/95 px-2 py-0.5 text-[11px] font-medium text-zinc-700"
                                x-text="kategori"
                            ></span>
                            <span
                                class="absolute right-3 top-3 rounded-md border border-zinc-200/80 bg-white/95 px-2 py-0.5 font-mono text-[11px] font-medium text-zinc-700 tabular-nums"
                                x-text="'Stok ' + (stok || 0)"
                            ></span>
                        </div>
                        <div class="p-4">
                            <p class="font-display text-base font-semibold text-ink" x-text="nama"></p>
                            <p class="mt-1 font-mono text-lg font-semibold text-ink tabular-nums" x-text="'Rp ' + harga"></p>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- Delete Confirmation Modal (Wahidev Academy Part 8) -->
        <x-modal name="confirm-product-deletion" focusable>
            <form method="POST" action="{{ route('products.destroy', $product) }}" class="p-6">
                @csrf
                @method('DELETE')

                <h2 class="font-display text-lg font-bold text-ink">
                    Hapus "{{ $product->nama }}"?
                </h2>

                <p class="mt-2 text-sm text-zinc-500">
                    Produk ini beserta file fotonya akan dihapus secara permanen dari katalog KaryaLoka. Tindakan ini tidak dapat dibatalkan.
                </p>

                <div class="mt-6 flex justify-end gap-3">
                    <button
                        type="button"
                        x-on:click="$dispatch('close')"
                        class="rounded-lg border border-zinc-200 bg-white px-4 py-2 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-50"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="rounded-lg bg-red-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-red-700"
                    >
                        Ya, Hapus Produk
                    </button>
                </div>
            </form>
        </x-modal>
    </div>
</x-app-layout>
