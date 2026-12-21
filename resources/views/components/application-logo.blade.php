@props(['subtitle' => '', 'light' => false])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    {{-- Fluid Continuous-Ribbon Horology Emblem (zero background box, Bondi Teal #007D85 / #009CA6) --}}
    <svg
        class="h-9 w-9 shrink-0"
        viewBox="0 0 48 48"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
    >
        {{-- Sweeping organic fluid watch bezel ribbon (continuous loop) --}}
        <path
            d="M36.5 16.5C39.2 22.8 36.8 30.8 30.8 35.1C24.2 39.8 14.9 38.6 10.2 32.1C5.5 25.6 6.8 16.3 13.1 11.4C18.5 7.2 26.2 7.1 31.8 10.9"
            stroke="{{ $light ? '#FFFFFF' : '#007D85' }}"
            stroke-width="3.2"
            stroke-linecap="round"
        />
        {{-- Inner fluid counter-ribbon curving into stylized K + 10:10 watch hands --}}
        <path
            d="M19.5 15.2C19.5 20.5 19.5 27.5 19.5 32.8"
            stroke="{{ $light ? '#B8EFF2' : '#009CA6' }}"
            stroke-width="3.1"
            stroke-linecap="round"
        />
        <path
            d="M29.8 16.2C26.4 19.3 22.8 22.2 19.8 24C23.5 25.8 27.2 28.8 30.2 32.4"
            stroke="{{ $light ? '#FFFFFF' : '#142023' }}"
            stroke-width="3"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
        {{-- Playful curved minute-hand tail --}}
        <path
            d="M19.5 24C16.8 22.4 14.8 20.6 13.6 18.8"
            stroke="{{ $light ? '#B8EFF2' : '#007D85' }}"
            stroke-width="2.6"
            stroke-linecap="round"
        />
        {{-- Center pinion dot --}}
        <circle
            cx="19.5"
            cy="24"
            r="2.4"
            fill="{{ $light ? '#FFFFFF' : '#007D85' }}"
        />
        {{-- Floating crown accent ring (top-right) --}}
        <circle
            cx="37.8"
            cy="10.2"
            r="3"
            stroke="{{ $light ? '#B8EFF2' : '#009CA6' }}"
            stroke-width="2.4"
        />
    </svg>

    <div class="leading-none">
        <div class="font-display text-[19px] font-bold tracking-tight {{ $light ? 'text-white' : 'text-[#142023]' }}">
            Karya<span class="{{ $light ? 'text-[#B8EFF2]' : 'text-[#007D85]' }}">Loka</span>
        </div>
        @if ($subtitle)
            <div class="mt-1 font-mono text-[9.5px] font-semibold tracking-[0.14em] {{ $light ? 'text-[#B8EFF2]' : 'text-[#007D85]' }}">
                {{ $subtitle }}
            </div>
        @endif
    </div>
</div>
