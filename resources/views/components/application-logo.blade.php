@props(['subtitle' => 'PANEL OPERATOR KATALOG', 'light' => false])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 select-none']) }}>
    <span class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $light ? 'bg-white/15 text-white ring-1 ring-white/25' : 'bg-emerald-700 text-white shadow-sm shadow-emerald-900/20' }}">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
            <path d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>
        </svg>
        <span class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full bg-amber-400 ring-2 {{ $light ? 'ring-emerald-950' : 'ring-white' }}"></span>
    </span>
    <div class="leading-tight">
        <div class="font-display text-base font-bold tracking-tight {{ $light ? 'text-white' : 'text-slate-900' }}">KaryaLoka</div>
        @if ($subtitle)
            <div class="font-mono text-[10px] font-semibold tracking-wider {{ $light ? 'text-emerald-200/90' : 'text-emerald-700' }}">{{ $subtitle }}</div>
        @endif
    </div>
</div>
