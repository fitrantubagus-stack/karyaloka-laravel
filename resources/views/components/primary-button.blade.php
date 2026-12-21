<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-xl border border-transparent bg-[#007D85] px-4 py-2.5 text-xs font-semibold uppercase tracking-widest text-white shadow-sm shadow-[#007D85]/20 transition duration-150 ease-in-out hover:bg-[#005E64] focus:bg-[#005E64] focus:outline-none focus:ring-2 focus:ring-[#007D85] focus:ring-offset-2 active:bg-[#004D52]']) }}>
    {{ $slot }}
</button>
