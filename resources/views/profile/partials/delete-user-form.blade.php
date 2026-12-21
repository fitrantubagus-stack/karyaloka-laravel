<section class="space-y-4">
    <header>
        <h3 class="font-display text-base font-bold text-rose-700">
            Hapus Akun
        </h3>

        <p class="mt-1 text-xs leading-relaxed text-slate-600">
            Setelah akun dihapus, seluruh data akses operator akan dihapus secara permanen. Pastikan Anda telah mencadangkan informasi penting sebelum melanjutkan.
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center rounded-full border border-[#142023] bg-rose-600 px-5 py-2 text-xs font-bold text-white shadow-[2px_2px_0_#142023] transition hover:bg-rose-700"
    >
        Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="font-display text-lg font-bold text-[#142023]">
                Yakin ingin menghapus akun ini?
            </h2>

            <p class="mt-1.5 text-sm text-slate-600">
                Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun secara permanen.
            </p>

            <div class="mt-5">
                <label for="password" class="sr-only">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Masukkan kata sandi"
                    class="mt-1 block w-full rounded-xl border-slate-200 bg-[#F8FAFB] text-sm text-[#142023] shadow-none focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85] sm:w-3/4"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-2.5">
                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="rounded-full border border-[#142023] bg-rose-600 px-4 py-2 text-xs font-bold text-white shadow-[2px_2px_0_#142023] transition hover:bg-rose-700"
                >
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
