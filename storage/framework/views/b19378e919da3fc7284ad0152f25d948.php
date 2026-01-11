

<li class="group relative">
    <div class="flex items-start gap-3 sm:gap-4 p-3 sm:p-4 rounded-xl border border-gray-200 
        hover:border-[#31694E]/20 hover:shadow-sm transition-all duration-300
        hover:translate-x-1 hover:bg-gradient-to-r from-white to-[#31694E]/5">
        
        <div class="flex-shrink-0 mt-0.5 sm:mt-1">
            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-gradient-to-br from-[#31694E] to-[#4a9b6f] flex items-center justify-center
                transition-transform duration-300 group-hover:scale-105 shadow-sm shadow-[#31694E]/20">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                        clip-rule="evenodd" />
                </svg>
            </div>
        </div>

        <div class="flex-1 min-w-0">
            <?php
                // Menghapus spasi di awal/akhir dan baris kosong berlebih
                $cleanText = preg_replace('/^\s+/m', '', trim($text));
            ?>
            
            
            <div class="text-gray-700 text-sm sm:text-base font-medium break-words whitespace-pre-wrap" style="line-height: 1.75;"><?php echo e($cleanText); ?></div>
            
            <div class="mt-1 sm:mt-1.5 flex items-center gap-1.5 sm:gap-2">
                <span class="w-1 h-1 rounded-full bg-[#31694E]/30"></span>
                <span class="text-[10px] sm:text-xs text-gray-400 font-normal">Wajib dipenuhi</span>
            </div>
        </div>

        <div class="flex-shrink-0 ml-1">
            <span class="inline-flex items-center justify-center text-[10px] sm:text-xs font-bold px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full bg-[#31694E]/10 text-[#31694E] min-w-[24px] sm:min-w-[28px]">
                <?php echo e($number); ?>

            </span>
        </div>
    </div>
</li><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/requirement-item.blade.php ENDPATH**/ ?>