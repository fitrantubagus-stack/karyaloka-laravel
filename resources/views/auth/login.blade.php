<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-7">
        <h1 class="font-display text-[32px] font-bold leading-[1.12] tracking-tight text-[#142023] sm:text-[36px]">
            Selamat datang
            <span class="block text-[#007D85]">kembali!</span>
        </h1>
        <p class="mt-3 text-sm leading-relaxed text-slate-600">
            Masuk untuk mengelola katalog jam tangan kolaborasi anime, memantau stok edisi terbatas, dan memperbarui harga studio.
        </p>
    </div>

    <form
        method="POST"
        action="{{ route('login') }}"
        x-data="{
            email: @js(old('email', '')),
            password: '',
            showPassword: false
        }"
        class="space-y-4"
    >
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-[#142023]">
                Email
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                x-model="email"
                required
                autofocus
                autocomplete="username"
                placeholder="admin@karyaloka.id"
                class="mt-1.5 block h-[44px] w-full rounded-xl border border-slate-300 bg-white px-3.5 text-sm text-[#142023] placeholder-slate-400 shadow-none transition focus:border-[#007D85] focus:ring-2 focus:ring-[#007D85]/20"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Kata sandi -->
        <div>
            <label for="password" class="block text-xs font-semibold text-[#142023]">
                Kata sandi
            </label>
            <div class="relative mt-1.5">
                <input
                    id="password"
                    :type="showPassword ? 'text' : 'password'"
                    name="password"
                    x-model="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="block h-[44px] w-full rounded-xl border border-slate-300 bg-white pl-3.5 pr-11 text-sm text-[#142023] placeholder-slate-400 shadow-none transition focus:border-[#007D85] focus:ring-2 focus:ring-[#007D85]/20"
                />
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    :aria-pressed="showPassword"
                    class="absolute right-2.5 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-[#007D85]"
                >
                    <!-- Eye icon (when hidden) -->
                    <svg x-show="!showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <!-- Eye-off icon (when visible) -->
                    <svg x-show="showPassword" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M17.94 17.94A10.94 10.94 0 0112 19c-6.5 0-10-7-10-7a21.8 21.8 0 015.06-5.94"/>
                        <path d="M9.9 4.24A10.94 10.94 0 0112 5c6.5 0 10 7 10 7a21.8 21.8 0 01-2.16 3.19"/>
                        <path d="M14.12 14.12a3 3 0 01-4.24-4.24"/>
                        <line x1="2" y1="2" x2="22" y2="22"/>
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember & 1-Click Demo Fill -->
        <div class="flex items-center justify-between gap-2 pt-0.5">
            <label for="remember_me" class="inline-flex cursor-pointer items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="h-4 w-4 rounded border-slate-300 text-[#007D85] shadow-none focus:ring-[#007D85]"
                >
                <span class="ms-2 text-xs font-medium text-slate-600">Ingat saya</span>
            </label>

            <button
                type="button"
                @click="email = 'admin@karyaloka.id'; password = 'password'"
                class="inline-flex items-center gap-1.5 rounded-full border border-[#007D85]/30 bg-[#E6F5F6] px-3 py-1 font-mono text-[11px] font-semibold text-[#005E64] transition hover:bg-[#007D85]/15"
            >
                <span class="h-1.5 w-1.5 rounded-full bg-[#007D85]" aria-hidden="true"></span>
                Isi Akun Demo
            </button>
        </div>

        <!-- Primary Pill Submit Button -->
        <div class="pt-2">
            <button
                type="submit"
                class="inline-flex h-[46px] w-full items-center justify-center gap-2 rounded-full border-[1.5px] border-[#142023] bg-[#007D85] px-6 text-sm font-semibold text-white shadow-[2px_2px_0_#142023] transition duration-150 hover:translate-x-[2px] hover:translate-y-[2px] hover:bg-[#005E64] hover:shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#007D85] focus-visible:ring-offset-2"
            >
                Masuk
                <svg class="h-4 w-4 text-[#B8EFF2]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <!-- Demo Hint -->
        <div class="rounded-xl border border-[#007D85]/15 bg-[#E6F5F6]/65 px-3.5 py-2.5 text-xs text-[#005E64]">
            <span class="font-semibold">Akun Demo:</span>
            <span class="font-mono">admin@karyaloka.id</span> &middot; <span class="font-mono">password</span>
        </div>

        @if (Route::has('register'))
            <p class="pt-1 text-center text-xs text-slate-600">
                Belum punya akun admin?
                <a href="{{ route('register') }}" class="font-semibold text-[#007D85] hover:underline">Daftar baru</a>
            </p>
        @endif
    </form>
</x-guest-layout>
