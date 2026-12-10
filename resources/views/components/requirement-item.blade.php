
<li class="group relative">
    @php
        // Membersihkan spasi liar agar tidak merusak whitespace-pre-wrap
        $cleanText = preg_replace('/^\s+/m', '', trim($text));
    @endphp

    <div class="flex items-center gap-3 sm:gap-4 p-4 rounded-xl border border-gray-200 transition-all duration-300
        /* Mobile: Background hijau lembut, Desktop: Background putih */
        bg-[#31694E]/5 sm:bg-white 
        hover:border-[#31694E]/20 hover:shadow-sm hover:translate-x-1">
        
        <div class="hidden sm:flex flex-shrink-0">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#31694E] to-[#4a9b6f] flex items-center justify-center shadow-sm shadow-[#31694E]/20">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
            </div>
        </div>

        <div class="flex-1 min-w-0">
            {{-- Bagian ini satu baris untuk mencegah "padding top" palsu dari file Blade --}}
            <div class="text-gray-800 text-sm font-semibold sm:font-medium leading-loose whitespace-pre-wrap">{{ $cleanText }}</div>
            
            <div class="mt-4 flex items-center gap-1.5">
                <span class="w-1 h-1 rounded-full bg-[#31694E]/40"></span>
                <span class="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Wajib Dipenuhi</span>
            </div>
        </div>

        <div class="flex-shrink-0 ml-2">
            <span class="text-xl sm:text-base font-black sm:font-bold text-[#31694E]/20 sm:text-[#31694E]">
                {{ sprintf('%02d', $number) }}
            </span>
        </div>
    </div>
</li>