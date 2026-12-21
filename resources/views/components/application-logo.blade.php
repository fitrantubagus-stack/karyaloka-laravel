@props(['subtitle' => 'HOROLOGY STUDIO', 'light' => false])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    {{-- Boxless Minimalist Horology Emblem: open-arc watch bezel, stylized K / 10:10 hands, floating gold ring & dot --}}
    <svg
        class="h-9 w-9 shrink-0"
        viewBox="0 0 44 44"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
    >
        {{-- Primary sweeping open-arc bezel (top-left through bottom to right) --}}
        <path
            d="M35.5 16.5C37.2 21.8 35.8 27.9 31.6 32.1C26.1 37.6 17.2 37.9 11.4 32.8"
            stroke="{{ $light ? '#FFFFFF' : '#006039' }}"
            stroke-width="2.5"
            stroke-linecap="round"
        />
        {{-- Secondary counter-arc bezel (left through top) --}}
        <path
            d="M8.4 27.2C6.8 21.9 8.2 15.9 12.4 11.7C17.4 6.7 25.1 6.1 30.8 10"
            stroke="{{ $light ? '#A7F3D0' : '#127749' }}"
            stroke-width="2.5"
            stroke-linecap="round"
        />
        {{-- Stylized K + 10:10 watch hands --}}
        <path
            d="M17.2 14.5V29.5"
            stroke="{{ $light ? '#FFFFFF' : '#006039' }}"
            stroke-width="2.4"
            stroke-linecap="round"
        />
        <path
            d="M27.6 15.6L19.8 22.2L27.8 29.2"
            stroke="{{ $light ? '#FFFFFF' : '#142023' }}"
            stroke-width="2.35"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
        {{-- 10:10 subtle upper-left hour hand accent --}}
        <path
            d="M19.8 22.2L13.8 17.8"
            stroke="{{ $light ? '#E5C77B' : '#A37E2C' }}"
            stroke-width="2.1"
            stroke-linecap="round"
        />
        {{-- Center pinion jewel --}}
        <circle
            cx="19.8"
            cy="22.2"
            r="2.1"
            fill="{{ $light ? '#E5C77B' : '#A37E2C' }}"
        />
        {{-- Floating accent gold ring (top-right crown position) --}}
        <circle
            cx="35.2"
            cy="9.2"
            r="2.6"
            stroke="{{ $light ? '#E5C77B' : '#A37E2C' }}"
            stroke-width="2"
        />
        {{-- Floating accent gold dot (bottom-left counterweight) --}}
        <circle
            cx="8.6"
            cy="33.8"
            r="1.75"
            fill="{{ $light ? '#E5C77B' : '#A37E2C' }}"
        />
    </svg>

    <div class="leading-none">
        <div class="font-display text-[19px] font-bold tracking-tight {{ $light ? 'text-white' : 'text-[#142023]' }}">
            Karya<span class="{{ $light ? 'text-[#E5C77B]' : 'text-[#006039]' }}">Loka</span>
        </div>
        @if ($subtitle)
            <div class="mt-1 font-mono text-[9.5px] font-semibold tracking-[0.14em] {{ $light ? 'text-[#E5C77B]' : 'text-[#006039]' }}">
                {{ $subtitle }}
            </div>
        @endif
    </div>
</div>
