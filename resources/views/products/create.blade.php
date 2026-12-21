<x-app-layout>
    <x-slot name="title">Tambah Produk</x-slot>

    <div>
        <!-- Ice-Teal Hero Header Banner (Core-System Admin Hero Style) -->
        <section class="relative mb-6 overflow-hidden rounded-2xl bg-[#E6F5F6] px-6 py-6 sm:px-8">
            <svg
                class="pointer-events-none absolute inset-0 h-full w-full"
                viewBox="0 0 1100 220"
                fill="none"
                preserveAspectRatio="none"
                xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true"
            >
                <path
                    d="M-40 190C160 120 340 20 560 70C780 120 880 210 1140 70"
                    stroke="#007D85"
                    stroke-opacity="0.1"
                    stroke-width="38"
                    stroke-linecap="round"
                />
                <circle cx="960" cy="45" r="52" fill="#FFFFFF" fill-opacity="0.5" />
            </svg>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-[#007D85] ring-1 ring-[#007D85]/15 transition hover:bg-white"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                        </svg>
                        Kembali ke Katalog
                    </a>
                    <h2 class="mt-3 font-display text-2xl font-bold tracking-tight text-[#142023]">Tambah Edisi Baru</h2>
                    <p class="mt-1 text-sm text-slate-600">Lengkapi spesifikasi horologi anime dan unggah foto studio dengan pratinjau langsung.</p>
                </div>

                <!-- Two-Tone Line-Art Watch Box Illustration -->
                <svg class="hidden h-24 w-32 shrink-0 sm:block" viewBox="0 0 140 100" fill="none" aria-hidden="true">
                    <rect x="22" y="34" width="66" height="50" rx="10" fill="#FFFFFF" stroke="#142023" stroke-width="2" />
                    <path d="M22 50H88" stroke="#142023" stroke-width="2" />
                    <rect x="44" y="45" width="22" height="10" rx="3" fill="#007D85" stroke="#142023" stroke-width="1.6" />
                    <circle cx="104" cy="44" r="22" fill="#FFFFFF" stroke="#142023" stroke-width="2.2" />
                    <circle cx="104" cy="44" r="15" fill="#E6F5F6" stroke="#007D85" stroke-width="1.8" />
                    <path d="M104 37V51M97 44H111" stroke="#007D85" stroke-width="2.4" stroke-linecap="round" />
                </svg>
            </div>
        </section>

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
            class="grid grid-cols-1 gap-7 lg:grid-cols-12"
        >
            @csrf

            <!-- Left Column: Form Inputs -->
            <div class="space-y-5 rounded-2xl border border-slate-200/80 bg-white p-6 lg:col-span-7">
                <div>
                    <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                        Nama Produk <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="nama"
                        name="nama"
                        type="text"
                        x-model="nama"
                        required
                        placeholder="Contoh: KaryaLoka × Karasu Crimson Edition — 40mm"
                        class="mt-1.5 block w-full rounded-xl border-slate-200 bg-[#F8FAFB] text-sm text-[#142023] placeholder-slate-400 shadow-none focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
                    />
                    <x-input-error :messages="$errors->get('nama')" class="mt-1.5" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label for="kategori" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                            Kategori <span class="text-rose-600">*</span>
                        </label>
                        <select
                            id="kategori"
                            name="kategori"
                            x-model="kategori"
                            class="mt-1.5 block w-full rounded-xl border-slate-200 bg-[#F8FAFB] text-sm text-[#142023] shadow-none focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
                        >
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('kategori')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="harga" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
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
                                class="block w-full rounded-xl border-slate-200 bg-[#F8FAFB] pl-9 font-mono text-sm text-[#142023] placeholder-slate-400 shadow-none tabular-nums focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
                            />
                        </div>
                        <x-input-error :messages="$errors->get('harga')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="stok" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                            Stok Unit <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="stok"
                            name="stok"
                            type="number"
                            min="0"
                            x-model="stok"
                            required
                            class="mt-1.5 block w-full rounded-xl border-slate-200 bg-[#F8FAFB] font-mono text-sm text-[#142023] shadow-none tabular-nums focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
                        />
                        <x-input-error :messages="$errors->get('stok')" class="mt-1.5" />
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                        Deskripsi Produk
                    </label>
                    <x-text-area
                        id="deskripsi"
                        name="deskripsi"
                        rows="4"
                        placeholder="Jelaskan kaliber mesin, material baja 316L, kaca safir, dan nomor edisi kolaborasi..."
                        class="mt-1.5 rounded-xl border-slate-200 bg-[#F8FAFB] focus:border-[#007D85] focus:bg-white focus:ring-[#007D85]"
                    >{{ old('deskripsi') }}</x-text-area>
                    <x-input-error :messages="$errors->get('deskripsi')" class="mt-1.5" />
                </div>

                <div>
                    <label for="foto" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                        Foto Produk <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="foto"
                        name="foto"
                        type="file"
                        accept="image/png,image/jpeg,image/jpg,image/webp"
                        @change="previewFile($event)"
                        required
                        class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-200 bg-[#F8FAFB] text-xs text-slate-700 file:mr-3 file:border-0 file:bg-[#007D85] file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#005E64]"
                    />
                    <p class="mt-1.5 text-[11px] text-slate-500">Format: JPG, PNG, atau WEBP. Maksimal ukuran file 2 MB.</p>
                    <x-input-error :messages="$errors->get('foto')" class="mt-1.5" />
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a
                        href="{{ route('products.index') }}"
                        class="rounded-full border border-slate-200 bg-white px-5 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-full border border-[#142023] bg-[#007D85] px-6 py-2.5 text-xs font-bold text-white shadow-[2px_2px_0_#142023] transition hover:-translate-y-0.5 hover:bg-[#005E64] active:translate-y-0"
                    >
                        Simpan Produk
                    </button>
                </div>
            </div>

            <!-- Right Column: Sticky Live Preview Card -->
            <div class="lg:col-span-5">
                <div class="sticky top-24 rounded-2xl border border-slate-200/80 bg-white p-5">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-slate-500">Pratinjau Kartu Katalog</span>
                        <span class="rounded-full bg-[#E6F5F6] px-2.5 py-0.5 font-mono text-[10px] font-semibold text-[#007D85]">Live Preview</span>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-[#F8FAFB]">
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-slate-100">
                            <img :src="imageUrl" alt="Preview foto produk" class="h-full w-full object-cover" />
                            <span
                                class="absolute left-3 top-3 rounded-full border border-slate-200/90 bg-white/95 px-2.5 py-0.5 text-[11px] font-semibold text-[#142023]"
                                x-text="kategori"
                            ></span>
                            <span
                                :class="Number(stok || 0) <= 5 ? 'bg-rose-600 text-white border-rose-600' : 'border-[#007D85]/20 bg-[#E6F5F6]/95 text-[#007D85]'"
                                class="absolute right-3 top-3 rounded-full border px-2.5 py-0.5 font-mono text-[11px] font-semibold tabular-nums"
                                x-text="'Stok ' + (stok || 0)"
                            ></span>
                        </div>
                        <div class="bg-white p-4">
                            <p class="font-display text-base font-bold text-[#142023]" x-text="nama || 'Nama produk akan tampil di sini'"></p>
                            <p class="mt-1 font-mono text-lg font-bold text-[#007D85] tabular-nums" x-text="harga ? 'Rp ' + harga : 'Rp 0'"></p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
