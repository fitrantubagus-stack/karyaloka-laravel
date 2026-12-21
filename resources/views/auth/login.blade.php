<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <h1 class="font-display text-xl font-bold tracking-tight text-ink">Masuk ke Panel Admin</h1>
        <p class="mt-1 text-sm text-zinc-500">Kelola katalog, harga Rupiah, stok, dan foto produk dalam satu tempat.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" x-data="{ email: @js(old('email', '')), password: '' }">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                x-model="email"
                required
                autofocus
                autocomplete="username"
                placeholder="admin@stokin.id"
                class="mt-1.5 block w-full rounded-lg border-zinc-300 text-sm text-ink placeholder-zinc-400 shadow-none focus:border-ink focus:ring-1 focus:ring-ink"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                x-model="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="mt-1.5 block w-full rounded-lg border-zinc-300 text-sm text-ink placeholder-zinc-400 shadow-none focus:border-ink focus:ring-1 focus:ring-ink"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me & Demo Helper -->
        <div class="mt-4 flex items-center justify-between gap-2">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-zinc-300 text-ink shadow-none focus:ring-ink" name="remember">
                <span class="ms-2 text-xs text-zinc-600">Ingat saya</span>
            </label>

            <button
                type="button"
                @click="email = 'admin@stokin.id'; password = 'password'"
                class="font-mono text-[11px] font-medium text-terracotta underline-offset-4 hover:underline"
            >
                Isi Akun Demo
            </button>
        </div>

        <button
            type="submit"
            class="mt-6 inline-flex w-full items-center justify-center rounded-lg bg-ink px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800"
        >
            Masuk
        </button>

        <div class="mt-5 rounded-lg border border-zinc-200 bg-zinc-50 px-3.5 py-2.5 text-xs text-zinc-600">
            <span class="font-semibold text-ink">Akun Demo:</span>
            <span class="font-mono">admin@stokin.id</span> / <span class="font-mono">password</span>
        </div>

        @if (Route::has('register'))
            <p class="mt-5 text-center text-xs text-zinc-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-ink hover:underline">Daftar baru</a>
            </p>
        @endif
    </form>
</x-guest-layout>
