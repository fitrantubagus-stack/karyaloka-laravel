@props(['subtitle' => 'PANEL OPERATOR KATALOG', 'light' => false])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 select-none']) }}>
    {{-- KaryaLoka Monogram Crest: 3-point metallic gold pinnacle + KL architectural mark --}}
    <span class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $light ? 'bg-[#004629] ring-1 ring-[#C8A550]/45 shadow-md shadow-black/20' : 'bg-[#006039] ring-1 ring-[#A37E2C]/35 shadow-sm shadow-[#006039]/25' }}">
        <svg class="h-7 w-7" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Subtle octagonal frame --}}
            <path d="M12.2 4.5H23.8L31.5 12.2V23.8L23.8 31.5H12.2L4.5 23.8V12.2L12.2 4.5Z" stroke="#C8A550" stroke-opacity="0.45" stroke-width="1.2"/>
            {{-- 3-Point Gold Pinnacle (Nusantara Craft Crown) --}}
            <path d="M13 11.5L15 8.5L18 10.6L21 8.5L23 11.5H13Z" fill="#C8A550"/>
            <circle cx="15" cy="7.5" r="1.05" fill="#E5C77B"/>
            <circle cx="18" cy="6.6" r="1.2" fill="#E5C77B"/>
            <circle cx="21" cy="7.5" r="1.05" fill="#E5C77B"/>
            {{-- Monogram KL: Karya (left vertical + chevron) + Loka (right base) --}}
            <path d="M11.5 14.5V25.5" stroke="#FFFFFF" stroke-width="2.15" stroke-linecap="round"/>
            <path d="M19.2 14.5L13.2 20L19.4 25.5" stroke="#FFFFFF" stroke-width="2.15" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M21.8 14.5V25.5H26.4" stroke="#E5C77B" stroke-width="2.15" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>

    <div class="leading-tight">
        <div class="flex items-center gap-1.5">
            <span class="font-display text-[17px] font-bold tracking-tight {{ $light ? 'text-white' : 'text-slate-900' }}">
                KaryaLoka
            </span>
            <span class="h-1.5 w-1.5 rounded-full {{ $light ? 'bg-[#C8A550]' : 'bg-[#A37E2C]' }}" aria-hidden="true"></span>
        </div>
        @if ($subtitle)
            <div class="mt-0.5 font-mono text-[10px] font-semibold tracking-wider {{ $light ? 'text-[#E5C77B]' : 'text-[#006039]' }}">
                {{ $subtitle }}
            </div>
        @endif
    </div>
</div>
