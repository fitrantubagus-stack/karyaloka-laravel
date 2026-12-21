<section>
    <header>
        <h3 class="font-display text-base font-bold text-[#142023]">
            Informasi Profil
        </h3>

        <p class="mt-1 text-xs text-slate-500">
            Perbarui nama akun dan alamat email operator KaryaLoka Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Nama Lengkap</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                class="mt-1.5 block w-full rounded-xl border-slate-200 bg-[#F8FAFB] text-sm text-[#142023] shadow-none focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
            />
            <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Alamat Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                class="mt-1.5 block w-full rounded-xl border-slate-200 bg-[#F8FAFB] text-sm text-[#142023] shadow-none focus:border-[#007D85] focus:bg-white focus:ring-1 focus:ring-[#007D85]"
            />
            <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-xs text-slate-700">
                        Alamat email Anda belum terverifikasi.
                        <button form="send-verification" class="font-semibold text-[#007D85] underline hover:text-[#005E64]">
                            Kirim ulang tautan verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1.5 text-xs font-semibold text-[#007D85]">
                            Tautan verifikasi baru telah dikirim ke email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button
                type="submit"
                class="inline-flex items-center rounded-full border border-[#142023] bg-[#007D85] px-5 py-2 text-xs font-bold text-white shadow-[2px_2px_0_#142023] transition hover:-translate-y-0.5 hover:bg-[#005E64] active:translate-y-0"
            >
                Simpan Profil
            </button>

            @if (session('status') === 'profile-updated')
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
