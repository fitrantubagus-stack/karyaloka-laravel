<x-app-layout>
    <x-slot name="title">Pengaturan Profil</x-slot>

    <div class="space-y-6">
        <!-- Ice-Teal Profile Hero Banner (Core-System Admin Hero Style) -->
        <section class="relative overflow-hidden rounded-2xl bg-[#E6F5F6] px-6 py-6 sm:px-8">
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
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white ring-2 ring-[#007D85]/25">
                        <svg class="h-14 w-14" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <circle cx="20" cy="20" r="20" fill="#E6F5F6" />
                            <path d="M9 36C10.5 30.2 14.8 27.5 20 27.5C25.2 27.5 29.5 30.2 31 36" fill="#007D85" />
                            <circle cx="20" cy="17.5" r="7.5" fill="#FDE4CF" stroke="#142023" stroke-width="1.5" />
                            <path d="M12.5 16.5C13 11.5 16.2 9 20.5 9C24.8 9 27.5 11.8 27.5 16.5C25.5 14.5 22.8 13.8 19.8 13.8C16.8 13.8 14.5 14.8 12.5 16.5Z" fill="#142023" />
                            <circle cx="17.4" cy="17.8" r="1.1" fill="#142023" />
                            <circle cx="22.6" cy="17.8" r="1.1" fill="#142023" />
                            <path d="M17.5 21.2C18.3 22.2 21.7 22.2 22.5 21.2" stroke="#142023" stroke-width="1.4" stroke-linecap="round" />
                        </svg>
                    </span>
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-0.5 text-[11px] font-semibold text-[#007D85] ring-1 ring-[#007D85]/15">
                            Super Admin &middot; Divisi Katalog
                        </span>
                        <h2 class="mt-1.5 font-display text-xl font-bold tracking-tight text-[#142023] sm:text-2xl">
                            {{ $user->name }}
                        </h2>
                        <p class="font-mono text-xs text-slate-600">{{ $user->email }}</p>
                    </div>
                </div>

                <!-- Two-Tone Line-Art Security Shield & Badge Illustration -->
                <svg class="hidden h-24 w-32 shrink-0 sm:block" viewBox="0 0 140 100" fill="none" aria-hidden="true">
                    <rect x="20" y="24" width="66" height="58" rx="12" fill="#FFFFFF" stroke="#142023" stroke-width="2" />
                    <circle cx="53" cy="46" r="10" fill="#E6F5F6" stroke="#007D85" stroke-width="2" />
                    <path d="M36 70C39 61 45 58 53 58C61 58 67 61 70 70" fill="#007D85" stroke="#142023" stroke-width="1.8" stroke-linecap="round" />
                    <path d="M106 24L124 31V47C124 59 116 68 106 72C96 68 88 59 88 47V31L106 24Z" fill="#FFFFFF" stroke="#142023" stroke-width="2" stroke-linejoin="round" />
                    <path d="M99 48L104 53L114 42" stroke="#007D85" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
        </section>

        <!-- Profile & Password Cards in Responsive Grid -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 sm:p-7">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 sm:p-7">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Danger Zone Card -->
        <div class="rounded-2xl border border-rose-200/80 bg-white p-6 sm:p-7">
            <div class="max-w-2xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
