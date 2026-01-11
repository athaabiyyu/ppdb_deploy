{{-- resources/views/components/form-progress.blade.php --}}
<div class="max-w-4xl mx-auto mb-8 px-5 pb-12">
    <div class="relative flex items-center justify-between w-full">
        <div class="absolute top-1/2 left-0 w-full h-0.5 bg-gray-200 -translate-y-1/2 z-0"></div>
        <div class="absolute top-1/2 left-0 w-[0%] h-0.5 bg-[#31694E] -translate-y-1/2 z-0 transition-all duration-500"></div>

        @php 
            $steps = [
                ['no' => 1, 'label' => 'Data Pribadi'],
                ['no' => 2, 'label' => 'Data Ortu'],
                ['no' => 3, 'label' => 'Data Berkas'],
                ['no' => 4, 'label' => 'Selesai'],
            ];
        @endphp

        @foreach($steps as $step)
            <div class="relative z-10 flex flex-col items-center">
                <div class="flex items-center justify-center transition-all duration-300
                    {{ $step['no'] <= ($currentStep ?? 1) ? 'bg-[#31694E] text-white ring-4 ring-white' : 'bg-gray-200 text-gray-500 ring-4 ring-gray-50' }} 
                    w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 rounded-full shadow-sm">
                    
                    @if($step['no'] < ($currentStep ?? 1))
                        <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    @else
                        <span class="text-xs sm:text-sm md:text-base font-bold">{{ $step['no'] }}</span>
                    @endif
                </div>

                <div class="absolute -bottom-7 w-max">
                    <span class="text-[9px] sm:text-xs md:text-sm font-bold uppercase tracking-wider 
                        {{ $step['no'] <= ($currentStep ?? 1) ? 'text-[#31694E]' : 'text-gray-400' }}">
                        {{ $step['label'] }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>
</div>