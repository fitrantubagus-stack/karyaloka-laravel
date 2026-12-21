<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk — KaryaLoka Horology</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=kl2">
        <link rel="alternate icon" href="{{ asset('favicon.svg') }}?v=kl2">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white font-sans text-[#142023] antialiased">
        <div class="flex min-h-screen flex-col lg:flex-row">
            <!-- Left Column: Brand Header + Auth Form + Footer -->
            <div class="flex w-full shrink-0 flex-col justify-between bg-white px-6 py-8 sm:px-12 lg:w-[480px] lg:px-12 lg:py-10 xl:w-[540px] xl:px-14">
                <!-- Top Brand Row -->
                <div class="flex items-center justify-between gap-3">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 rounded-xl focus-visible:outline-none">
                        <x-application-logo :subtitle="''" />
                        <span class="inline-flex items-center rounded-full bg-[#E6F5F6] px-3 py-1 text-xs font-semibold text-[#007D85] ring-1 ring-[#007D85]/15">
                            Admin
                        </span>
                    </a>
                </div>

                <!-- Centered Form Block -->
                <div class="mx-auto my-10 w-full max-w-[380px]">
                    {{ $slot }}
                </div>

                <!-- Clean Footer -->
                <footer class="text-xs font-medium text-slate-500">
                    &copy; {{ date('Y') }} KaryaLoka Horology &middot; karyaloka.id
                </footer>
            </div>

            <!-- Right Column: Rounded Mint-Emerald Showcase Card with 3-Slide Interactive Watch Carousel -->
            <div class="hidden flex-1 bg-white p-5 lg:flex">
                <div
                    x-data="{
                        active: 0,
                        timer: null,
                        paused: false,
                        slides: [
                            {
                                image: '{{ asset('images/watch-obsidian-shinobi.jpg') }}',
                                badge: 'Naruto Collab · #001/500',
                                title: 'Naruto Akatsuki Itachi — 40mm',
                                subtitle: 'Dial obsidian bermotif awan Akatsuki & siluet Itachi dengan casing PVD baja 316L dan kaca safir.'
                            },
                            {
                                image: '{{ asset('images/watch-kuromi-charm.jpg') }}',
                                badge: 'Sanrio Collab · Limited',
                                title: 'Kuromi Cheeky Charm — 36mm',
                                subtitle: 'Kolaborasi resmi Kuromi dengan dial ungu-hitam ikonik, charm tengkorak pink, dan kaca safir.'
                            },
                            {
                                image: '{{ asset('images/watch-ninja-fox.jpg') }}',
                                badge: 'Nine-Tails Collab · #001/300',
                                title: 'Kurama Kitsune Chakra — Chrono',
                                subtitle: 'Dial karakter rubah ekor sembilan dengan bezel hitam-oranye dan strap resin grafis tahan air 100M.'
                            },
                            {
                                image: '{{ asset('images/watch-tanjiro-blade.jpg') }}',
                                badge: 'Demon Swordsman · Diver',
                                title: 'Tanjiro Hinokami Checkered',
                                subtitle: 'Ilustrasi pendekar tebasan air-api pada dial penuh dengan strap motif kotak hijau-hitam khas haori.'
                            },
                            {
                                image: '{{ asset('images/watch-sun-pirate.jpg') }}',
                                badge: 'Straw-Hat · Automatic',
                                title: 'Gear-5 Sun Pirate Cloud',
                                subtitle: 'Case champagne-gold dengan ilustrasi kapten topi jerami di tengah awan petir dan strap motif awan.'
                            }
                        ],
                        start() {
                            this.stop();
                            this.timer = setInterval(() => {
                                if (!this.paused) {
                                    this.active = (this.active + 1) % this.slides.length;
                                }
                            }, 4500);
                        },
                        stop() {
                            if (this.timer) {
                                clearInterval(this.timer);
                                this.timer = null;
                            }
                        },
                        goTo(index) {
                            this.active = index;
                            this.start();
                        },
                        destroy() {
                            this.stop();
                        }
                    }"
                    x-init="start()"
                    @mouseenter="paused = true"
                    @mouseleave="paused = false"
                    class="relative flex h-full w-full flex-col items-center justify-center overflow-hidden rounded-[32px] bg-[#E6F5F6] px-10 py-12"
                >
                    <!-- Sweeping Diagonal SVG Ribbon Loop Behind Stage -->
                    <svg
                        class="pointer-events-none absolute inset-0 h-full w-full"
                        viewBox="0 0 800 900"
                        fill="none"
                        preserveAspectRatio="xMidYMid slice"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true"
                    >
                        <path
                            d="M-120 760C110 610 190 360 410 300C630 240 690 480 510 580C330 680 180 420 420 180C560 40 730 10 900 -40"
                            stroke="#007D85"
                            stroke-opacity="0.11"
                            stroke-width="46"
                            stroke-linecap="round"
                        />
                        <path
                            d="M-80 820C140 660 220 410 440 350C660 290 730 520 550 620C380 715 240 460 470 220C600 85 750 45 920 0"
                            stroke="#009CA6"
                            stroke-opacity="0.14"
                            stroke-width="3"
                            stroke-dasharray="8 10"
                            stroke-linecap="round"
                        />
                        <circle cx="670" cy="145" r="78" fill="#FFFFFF" fill-opacity="0.35" />
                        <circle cx="135" cy="740" r="96" fill="#007D85" fill-opacity="0.06" />
                    </svg>

                    <!-- Stage Wrapper with Overlapping Crisp Floating Stat Cards -->
                    <div class="relative z-10 w-full max-w-[460px]">
                        <!-- Top-Left Floating Stat Card -->
                        <div class="absolute -left-6 -top-7 z-20 flex items-center gap-3 rounded-2xl border-[1.5px] border-[#142023] bg-white/95 px-4 py-2.5 shadow-[2px_2px_0_#142023]">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#E6F5F6] text-[#007D85]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="7"/>
                                    <polyline points="12 9 12 12 14.5 13.5"/>
                                    <path d="M9.5 2h5M9.5 22h5"/>
                                </svg>
                            </span>
                            <div class="leading-tight">
                                <p class="text-[11px] font-semibold text-slate-600">Edisi Terbatas</p>
                                <p class="font-display text-sm font-bold text-[#142023]">500 Pcs / Seri</p>
                            </div>
                        </div>

                        <!-- Centered Organic White Stage -->
                        <div class="relative overflow-hidden rounded-[28px] border-[1.5px] border-[#142023]/[0.12] bg-white p-4 shadow-xl shadow-[#007D85]/10">
                            <!-- Carousel Image Viewport -->
                            <div class="relative aspect-[4/3] w-full overflow-hidden rounded-[20px] bg-[#142023]">
                                <template x-for="(slide, index) in slides" :key="index">
                                    <div
                                        x-show="active === index"
                                        x-transition:enter="transition ease-out duration-500"
                                        x-transition:enter-start="opacity-0 scale-105"
                                        x-transition:enter-end="opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-300"
                                        x-transition:leave-start="opacity-100"
                                        x-transition:leave-end="opacity-0"
                                        class="absolute inset-0"
                                    >
                                        <img
                                            :src="slide.image"
                                            :alt="slide.title"
                                            class="h-full w-full object-cover object-center"
                                        />
                                        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#142023]/65 via-[#142023]/15 to-transparent"></div>
                                        <span
                                            class="absolute bottom-3 left-3 inline-flex items-center rounded-full border border-white/25 bg-[#142023]/80 px-3 py-1 font-mono text-[11px] font-semibold text-[#B8EFF2] backdrop-blur-sm"
                                            x-text="slide.badge"
                                        ></span>
                                    </div>
                                </template>
                            </div>

                            <!-- Slide Caption -->
                            <div class="px-2 pb-10 pt-4 text-center">
                                <h2
                                    class="font-display text-lg font-bold tracking-tight text-[#142023]"
                                    x-text="slides[active].title"
                                ></h2>
                                <p
                                    class="mt-1.5 min-h-[40px] text-xs leading-relaxed text-slate-600"
                                    x-text="slides[active].subtitle"
                                ></p>
                            </div>
                        </div>

                        <!-- Bottom-Right Floating Stat Card -->
                        <div class="absolute -bottom-7 -right-4 z-20 flex items-center gap-3 rounded-2xl border-[1.5px] border-[#142023] bg-white/95 px-4 py-2.5 shadow-[2px_2px_0_#142023]">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#E6F5F6] text-[#007D85]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </span>
                            <div class="leading-tight">
                                <p class="text-[11px] font-semibold text-slate-600">Kolektor Aktif</p>
                                <p class="font-display text-sm font-bold text-[#142023]">2.400+ Member</p>
                            </div>
                        </div>
                    </div>

                    <!-- 3 Clickable Pill-Dot Indicators -->
                    <div class="relative z-10 mt-14 flex items-center justify-center gap-2" role="tablist" aria-label="Pilih slide jam tangan">
                        <template x-for="(slide, index) in slides" :key="index">
                            <button
                                type="button"
                                role="tab"
                                @click="goTo(index)"
                                :aria-label="'Tampilkan ' + slide.title"
                                :aria-selected="active === index"
                                :class="active === index ? 'w-8 bg-[#007D85]' : 'w-2.5 bg-[#007D85]/30 hover:bg-[#007D85]/55'"
                                class="h-2.5 rounded-full transition-all duration-300"
                            ></button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
