{{-- resources/views/components/flow-item.blade.php --}}

<li class="group relative">
    @php
        // Membersihkan text dan memastikan format rapi
        $cleanText = ucfirst(strtolower(trim($text)));
    @endphp

    <div class="flex items-center gap-3 sm:gap-4 p-4 rounded-xl border border-gray-200 transition-all duration-300
        /* Mobile: Background hijau lembut, Desktop: Background putih */
        bg-[#31694E]/5 sm:bg-white 
        hover:border-[#31694E]/20 hover:shadow-sm hover:translate-x-1">
        
        <div class="hidden sm:flex flex-shrink-0">
            <div class="relative">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#31694E] to-[#4a9b6f] 
                    flex items-center justify-center text-white font-bold text-sm
                    group-hover:scale-105 transition-transform duration-300 shadow-sm shadow-[#31694E]/20">
                    {{ $stepNumber }}
                </div>
                
                {{-- Garis penghubung antar langkah (Hanya muncul di desktop karena anchor-nya dihide di mobile) --}}
                @if (!$isLast)
                    <div class="absolute left-1/2 -bottom-4 w-0.5 h-6 -translate-x-1/2 
                        bg-gradient-to-b from-[#31694E]/30 to-transparent">
                    </div>
                @endif
            </div>
        </div>

        <div class="flex-1 min-w-0">
            {{-- whitespace-pre-wrap rapat tanpa spasi/enter di dalam tag --}}
            <div class="text-gray-800 text-sm font-semibold sm:font-medium leading-leading-loose whitespace-pre-wrap">{{ $cleanText }}</div>
            
            <div class="mt-4 flex items-center gap-1.5">
                <span class="w-1 h-1 rounded-full bg-[#31694E]/40"></span>
                <span class="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Langkah {{ $stepNumber }}</span>
            </div>
        </div>

        <div class="flex-shrink-0 ml-2">
            <span class="text-xl sm:text-base font-black sm:font-bold text-[#31694E]/20 sm:text-[#31694E]">
                {{ sprintf('%02d', $stepNumber) }}
            </span>
        </div>
    </div>
</li>