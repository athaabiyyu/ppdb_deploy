<div class="mb-12 sm:mb-16 bg-white rounded-xl shadow-lg p-4 sm:p-6 border-t-4 border-[#31694E]">
    <div class="flex items-center gap-2 sm:gap-3 mb-4">
        <svg class="w-5 h-5 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
        </svg>
        <h3 class="text-lg sm:text-xl font-bold text-[#31694E]">Filter Jenjang</h3>
    </div>
    
    <div class="flex flex-wrap gap-2 sm:gap-3">
        <button type="button" 
            class="filter-btn filter-all px-4 sm:px-6 py-2 rounded-lg font-medium transition-all duration-200 text-sm sm:text-base
            bg-[#31694E] text-white shadow-md hover:shadow-lg hover:scale-105"
            data-filter="all">
            Semua Jenjang
        </button>
        @foreach (array_keys($groupedByJenjang) as $jenjang)
            <button type="button" 
                class="filter-btn px-4 sm:px-6 py-2 rounded-lg font-medium transition-all duration-200 text-sm sm:text-base
                bg-slate-200 text-slate-700 hover:bg-slate-300 hover:shadow-md hover:scale-105"
                data-filter="{{ str_replace(' ', '-', $jenjang) }}"
                data-jenjang="{{ $jenjang }}">
                {{ $jenjang }}
            </button>
        @endforeach
    </div>
</div>