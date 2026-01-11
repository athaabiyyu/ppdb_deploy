<div class="flex items-center <?php echo e($class ?? ''); ?>">
    
    <div class="flex-shrink-0 
                w-8 h-8 
                sm:w-10 sm:h-10 
                md:w-11 md:h-11 
                rounded-lg md:rounded-xl gradient-bg text-white 
                flex items-center justify-center 
                mr-2.5 sm:mr-3 
                shadow-sm md:shadow-md transition-all">
        
        <?php if(isset($icon)): ?>
            <div class="w-4 h-4 sm:w-5 sm:h-5 md:w-5.5 md:h-5.5">
                <?php echo $icon; ?>

            </div>
        <?php else: ?>
            
            <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
        <?php endif; ?>
    </div>

    
    <div class="min-w-0 flex-1">
        <h2 class="text-sm sm:text-lg md:text-xl font-bold text-gray-800 leading-tight truncate">
            <?php echo e($title ?? 'Judul Default'); ?>

        </h2>
        <p class="text-[9px] sm:text-[11px] md:text-xs text-gray-500 mt-0 sm:mt-0.5 line-clamp-1">
            <?php echo e($subtitle ?? 'Deskripsi default di sini'); ?>

        </p>
    </div>
</div><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/section-header-biodata.blade.php ENDPATH**/ ?>