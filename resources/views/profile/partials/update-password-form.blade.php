<section>
    <header>
        <h3 class="font-display text-base font-bold text-[#142023]">
            Perbarui Kata Sandi
        </h3>

        <p class="mt-1 text-xs text-slate-500">
            Pastikan akun operator menggunakan kata sandi yang panjang dan aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Kata Sandi Saat Ini</label>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="mt-1.5 block w-full rounded-xl border-slate-200 bg-[#F8FAFB] text-sm text-[#142023] shadow-none focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
            />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Kata Sandi Baru</label>
            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="mt-1.5 block w-full rounded-xl border-slate-200 bg-[#F8FAFB] text-sm text-[#142023] shadow-none focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
            />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Konfirmasi Kata Sandi</label>
            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="mt-1.5 block w-full rounded-xl border-slate-200 bg-[#F8FAFB] text-sm text-[#142023] shadow-none focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
            />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button
                type="submit"
                class="inline-flex items-center rounded-full border border-[#142023] bg-[#007D85] px-5 py-2 text-xs font-bold text-white shadow-[2px_2px_0_#142023] transition hover:-translate-y-0.5 hover:bg-[#005E64] active:translate-y-0"
            >
                Simpan Sandi
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="rounded-full bg-[#E6F5F6] px-3 py-1 text-xs font-semibold text-[#007D85]"
                >Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
