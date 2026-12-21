<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-200">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
            Akses Operator
        </span>
        <h1 class="mt-3 font-display text-2xl font-bold tracking-tight text-slate-900">Masuk ke KaryaLoka</h1>
        <p class="mt-1 text-sm text-slate-500">Gunakan akun operator untuk membuka ringkasan dasbor dan katalog produk.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" x-data="{ email: @js(old('email', '')), password: '' }">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">Email Operator</label>
            <input
                id="email"
                type="email"
                name="email"
                x-model="email"
                required
                autofocus
                autocomplete="username"
                placeholder="admin@karyaloka.id"
                class="mt-1.5 block w-full rounded-xl border-slate-300 bg-slate-50/70 text-sm text-slate-900 placeholder-slate-400 shadow-none transition focus:border-emerald-600 focus:bg-white focus:ring-1 focus:ring-emerald-600"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="mt-4">
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                x-model="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="mt-1.5 block w-full rounded-xl border-slate-300 bg-slate-50/70 text-sm text-slate-900 placeholder-slate-400 shadow-none transition focus:border-emerald-600 focus:bg-white focus:ring-1 focus:ring-emerald-600"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="mt-4 flex items-center justify-between gap-2">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-emerald-700 shadow-none focus:ring-emerald-600" name="remember">
                <span class="ms-2 text-xs text-slate-600">Ingat sesi saya</span>
            </label>

            <button
                type="button"
                @click="email = 'admin@karyaloka.id'; password = 'password'"
                class="rounded-md bg-emerald-50 px-2.5 py-1 font-mono text-[11px] font-semibold text-emerald-700 transition hover:bg-emerald-100"
            >
                Isi Akun Demo
            </button>
        </div>

        <button
            type="submit"
            class="mt-6 inline-flex w-full items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-900/15 transition hover:bg-emerald-800"
        >
            Masuk ke Dasbor
        </button>

        <div class="mt-5 rounded-xl border border-emerald-200/80 bg-emerald-50/60 px-3.5 py-2.5 text-xs text-emerald-900">
            <span class="font-semibold">Akun Demo:</span>
            <span class="font-mono">admin@karyaloka.id</span> / <span class="font-mono">password</span>
        </div>

        @if (Route::has('register'))
            <p class="mt-5 text-center text-xs text-slate-500">
                Belum punya akun operator?
                <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:underline">Daftar baru</a>
            </p>
        @endif
    </form>
</x-guest-layout>
