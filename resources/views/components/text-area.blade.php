@props(['disabled' => false])

<textarea
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge([
        'class' => 'block w-full rounded-lg border-zinc-300 bg-white text-sm text-ink placeholder-zinc-400 shadow-none transition focus:border-ink focus:ring-1 focus:ring-ink'
    ]) !!}
>{{ $slot }}</textarea>
