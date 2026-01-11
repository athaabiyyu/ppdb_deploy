<li class="group relative">
    <div class="flex items-start gap-3 sm:gap-4 p-3 sm:p-4 rounded-xl border border-gray-200 
        hover:border-[#31694E]/20 hover:shadow-sm transition-all duration-300
        hover:translate-x-1 hover:bg-gradient-to-r from-white to-[#31694E]/5">
        
        <div class="flex-shrink-0">
            <div class="relative">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-gradient-to-br from-[#31694E] to-[#4a9b6f] 
                    flex items-center justify-center text-white font-bold text-xs sm:text-sm
                    group-hover:scale-105 transition-transform duration-300">
                    <?php echo e($stepNumber); ?>

                </div>
                
                <?php if(!$isLast): ?>
                    <div class="absolute left-1/2 -bottom-3 sm:-bottom-4 w-0.5 h-4 sm:h-6 -translate-x-1/2 
                        bg-gradient-to-b from-[#31694E]/30 to-transparent">
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="flex-1 min-w-0">
            <div class="text-gray-700 text-sm sm:text-base font-medium break-words whitespace-pre-wrap" style="line-height: 1.75;"><?php echo e(ucfirst(strtolower($text))); ?></div>
            
            
            <div class="mt-0.5 sm:mt-1 flex items-center gap-1.5 sm:gap-2">
                <span class="w-1 h-1 rounded-full bg-[#31694E]/30"></span>
                <span class="text-[10px] sm:text-xs text-gray-400">Langkah <?php echo e($stepNumber); ?></span>
            </div>
        </div>
    </div>
</li><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/flow-item.blade.php ENDPATH**/ ?>