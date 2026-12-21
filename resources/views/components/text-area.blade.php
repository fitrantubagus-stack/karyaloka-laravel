@props(['disabled' => false])

<textarea
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge([
        'class' => 'block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 placeholder-slate-500 shadow-none transition focus:border-[#007D85] focus:ring-1 focus:ring-[#007D85]'
    ]) !!}
>{{ $slot }}</textarea>
