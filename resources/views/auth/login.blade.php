<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900">
            Masuk ke KaryaLoka
        </h1>
        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
            Gunakan akun operator untuk membuka ringkasan dasbor, memantau stok menipis, dan mengelola katalog produk.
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
    >
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                Email Operator
            </label>
            <input
                id="email"
                type="email"
                name="email"
                x-model="email"
                required
                autofocus
                autocomplete="username"
                placeholder="admin@karyaloka.id"
                class="mt-1.5 block w-full rounded-xl border-slate-300 bg-slate-50/70 text-sm text-slate-900 placeholder-slate-500 shadow-none transition focus:border-[#006039] focus:bg-white focus:ring-1 focus:ring-[#006039]"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="mt-4">
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                Password
            </label>
            <div class="relative mt-1.5">
                <input
                    id="password"
                    :type="showPassword ? 'text' : 'password'"
                    name="password"
                    x-model="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password operator"
                    class="block w-full rounded-xl border-slate-300 bg-slate-50/70 pr-16 text-sm text-slate-900 placeholder-slate-500 shadow-none transition focus:border-[#006039] focus:bg-white focus:ring-1 focus:ring-[#006039]"
                />
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-lg px-2 py-1 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-[#006039]"
                    x-text="showPassword ? 'Tutup' : 'Lihat'"
                ></button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="mt-4 flex items-center justify-between gap-2">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-slate-300 text-[#006039] shadow-none focus:ring-[#006039]"
                    name="remember"
                >
                <span class="ms-2 text-xs font-medium text-slate-600">Ingat sesi saya</span>
            </label>

            <button
                type="button"
                @click="email = 'admin@karyaloka.id'; password = 'password'"
                class="rounded-lg border border-[#A37E2C]/35 bg-[#A37E2C]/10 px-2.5 py-1 font-mono text-[11px] font-semibold text-[#6F5317] transition hover:bg-[#A37E2C]/20"
            >
                Isi Akun Demo
            </button>
        </div>

        <button
            type="submit"
            class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#006039] px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-[#006039]/25 transition hover:bg-[#004629]"
        >
            Masuk ke Dasbor
            <svg class="h-4 w-4 text-[#E5C77B]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
            </svg>
        </button>

        <div class="mt-5 rounded-xl border border-[#006039]/20 bg-emerald-50/70 px-3.5 py-2.5 text-xs text-[#004629]">
            <span class="font-semibold">Akun Demo:</span>
            <span class="font-mono">admin@karyaloka.id</span> / <span class="font-mono">password</span>
        </div>

        @if (Route::has('register'))
            <p class="mt-5 text-center text-xs text-slate-600">
                Belum punya akun operator?
                <a href="{{ route('register') }}" class="font-semibold text-[#006039] hover:underline">Daftar baru</a>
            </p>
        @endif
    </form>
</x-guest-layout>
