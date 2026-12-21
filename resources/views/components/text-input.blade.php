@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-slate-300 bg-white text-sm text-[#142023] shadow-none transition focus:border-[#007D85] focus:ring-1 focus:ring-[#007D85]']) }}>
