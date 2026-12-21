<x-app-layout>
    <x-slot name="title">Tambah Produk</x-slot>

    <div>
        <!-- Breadcrumb & Header -->
        <div class="mb-6 flex flex-col justify-between gap-3 border-b border-slate-100 pb-5 sm:flex-row sm:items-end">
            <div>
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 transition hover:text-[#006039]">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                    </svg>
                    Kembali ke Katalog
                </a>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-slate-900">Tambah Produk Baru</h1>
                <p class="mt-1 text-sm text-slate-600">Lengkapi detail produk dan unggah foto studio dengan pratinjau langsung.</p>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('products.store') }}"
            enctype="multipart/form-data"
            x-data="{
                imageUrl: '{{ asset('storage/noimage.svg') }}',
                nama: @js(old('nama', '')),
                kategori: @js(old('kategori', 'Limited Collab')),
                harga: @js(old('harga', '')),
                stok: @js(old('stok', 10)),
                previewFile(event) {
                    const file = event.target.files[0];
                    if (file) {
                        if (this.imageUrl.startsWith('blob:')) {
                            URL.revokeObjectURL(this.imageUrl);
                        }
                        this.imageUrl = URL.createObjectURL(file);
                    }
                }
            }"
            class="grid grid-cols-1 gap-8 lg:grid-cols-12"
        >
            @csrf

            <!-- Left Column: Form Inputs -->
            <div class="space-y-5 rounded-2xl border border-slate-200/90 bg-white p-6 lg:col-span-7">
                <div>
                    <label for="nama" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Nama Produk <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="nama"
                        name="nama"
                        type="text"
                        x-model="nama"
                        required
                        placeholder="Contoh: KaryaLoka × Karasu Crimson Edition — 40mm"
                        class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm text-slate-900 placeholder-slate-500 shadow-none focus:border-[#006039] focus:ring-1 focus:ring-[#006039]"
                    />
                    <x-input-error :messages="$errors->get('nama')" class="mt-1.5" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label for="kategori" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                            Kategori <span class="text-rose-600">*</span>
                        </label>
                        <select
                            id="kategori"
                            name="kategori"
                            x-model="kategori"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-none focus:border-[#006039] focus:ring-1 focus:ring-[#006039]"
                        >
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('kategori')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="harga" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                            Harga (Rp) <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 font-mono text-xs font-semibold text-slate-500">Rp</span>
                            <input
                                id="harga"
                                name="harga"
                                type="text"
                                inputmode="numeric"
                                x-model="harga"
                                x-mask:dynamic="$money($input, ',', '.')"
                                required
                                placeholder="4.850.000"
                                class="block w-full rounded-xl border-slate-300 pl-9 font-mono text-sm text-slate-900 placeholder-slate-500 shadow-none tabular-nums focus:border-[#006039] focus:ring-1 focus:ring-[#006039]"
                            />
                        </div>
                        <x-input-error :messages="$errors->get('harga')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="stok" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                            Stok Unit <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="stok"
                            name="stok"
                            type="number"
                            min="0"
                            x-model="stok"
                            required
                            class="mt-1.5 block w-full rounded-xl border-slate-300 font-mono text-sm text-slate-900 shadow-none tabular-nums focus:border-[#006039] focus:ring-1 focus:ring-[#006039]"
                        />
                        <x-input-error :messages="$errors->get('stok')" class="mt-1.5" />
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Deskripsi Produk
                    </label>
                    <x-text-area
                        id="deskripsi"
                        name="deskripsi"
                        rows="4"
                        placeholder="Jelaskan kaliber mesin, material baja 316L, kaca safir, dan nomor edisi kolaborasi..."
                        class="mt-1.5 rounded-xl border-slate-300 focus:border-[#006039] focus:ring-[#006039]"
                    >{{ old('deskripsi') }}</x-text-area>
                    <x-input-error :messages="$errors->get('deskripsi')" class="mt-1.5" />
                </div>

                <div>
                    <label for="foto" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Foto Produk <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="foto"
                        name="foto"
                        type="file"
                        accept="image/png,image/jpeg,image/jpg,image/webp"
                        @change="previewFile($event)"
                        required
                        class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 bg-slate-50 text-xs text-slate-700 file:mr-3 file:border-0 file:bg-[#006039] file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#004629]"
                    />
                    <p class="mt-1.5 text-[11px] text-slate-500">Format: JPG, PNG, atau WEBP. Maksimal ukuran file 2 MB.</p>
                    <x-input-error :messages="$errors->get('foto')" class="mt-1.5" />
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a
                        href="{{ route('products.index') }}"
                        class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#006039] px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-[#006039]/20 transition hover:bg-[#004629]"
                    >
                        Simpan Produk
                    </button>
                </div>
            </div>

            <!-- Right Column: Sticky Live Preview Card -->
            <div class="lg:col-span-5">
                <div class="sticky top-24 rounded-2xl border border-slate-200/90 bg-slate-50/60 p-5">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-slate-600">Pratinjau Kartu Katalog</span>
                        <span class="rounded-md bg-emerald-100 px-2 py-0.5 font-mono text-[10px] font-semibold text-[#004629]">Live Preview</span>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-slate-100">
                            <img :src="imageUrl" alt="Preview foto produk" class="h-full w-full object-cover" />
                            <span
                                class="absolute left-3 top-3 rounded-lg border border-slate-200/90 bg-white/95 px-2.5 py-0.5 text-[11px] font-semibold text-slate-800"
                                x-text="kategori"
                            ></span>
                            <span
                                :class="Number(stok || 0) <= 5 ? 'bg-rose-600 text-white border-rose-600' : 'border-emerald-200 bg-emerald-50/95 text-[#004629]'"
                                class="absolute right-3 top-3 rounded-lg border px-2.5 py-0.5 font-mono text-[11px] font-semibold tabular-nums"
                                x-text="'Stok ' + (stok || 0)"
                            ></span>
                        </div>
                        <div class="p-4">
                            <p class="font-display text-base font-bold text-slate-900" x-text="nama || 'Nama produk akan tampil di sini'"></p>
                            <p class="mt-1 font-mono text-lg font-bold text-[#006039] tabular-nums" x-text="harga ? 'Rp ' + harga : 'Rp 0'"></p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
