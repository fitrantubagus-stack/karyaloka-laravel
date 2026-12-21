@props(['message'])

@if ($message)
    <div
        x-data="{ open: true }"
        x-show="open"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        role="alert"
        class="mb-6 flex items-center justify-between gap-4 rounded-xl border border-[#007D85]/25 bg-[#E6F5F6] px-4 py-3 text-sm text-[#005E64]"
    >
        <div class="flex items-center gap-3">
            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#007D85] text-white">
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.25 7.25a1 1 0 01-1.42 0l-3.25-3.25a1 1 0 111.42-1.42l2.54 2.54 6.54-6.54a1 1 0 011.42 0z" clip-rule="evenodd" />
                </svg>
            </span>
            <p class="font-medium">{{ $message }}</p>
        </div>

        <button
            type="button"
            @click="open = false"
            class="rounded-lg p-1 text-[#007D85] transition hover:bg-[#007D85]/10 hover:text-[#005E64]"
            aria-label="Tutup notifikasi"
        >
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
    </div>
@endif
