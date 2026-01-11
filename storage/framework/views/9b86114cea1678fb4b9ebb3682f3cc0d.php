<div class="text-center py-8 sm:py-12 px-4 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200 transition-colors duration-300">
    <div class="mb-3 sm:mb-4">
        <?php if($icon === 'check'): ?>
            <svg class="w-10 h-10 sm:w-14 sm:h-14 text-gray-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        <?php elseif($icon === 'lightning'): ?>
            <svg class="w-10 h-10 sm:w-14 sm:h-14 text-gray-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
        <?php elseif($icon === 'building'): ?>
            <svg class="w-10 h-10 sm:w-14 sm:h-14 text-gray-500 mx-auto"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M3 21h18M5 21V7a2 2 0 012-2h3m4 0h3a2 2 0 012 2v14
                         M9 9h.01M9 13h.01M9 17h.01
                         M15 9h.01M15 13h.01M15 17h.01" />
            </svg>
        <?php endif; ?>
    </div>

    <h3 class="text-gray-500 font-semibold text-sm sm:text-base px-2">
        <?php echo e($title); ?>

    </h3>

    <?php if(isset($subtitle)): ?>
        <p class="text-gray-400 text-[11px] sm:text-sm mt-1 sm:mt-1.5 max-w-xs mx-auto leading-relaxed">
            <?php echo e($subtitle); ?>

        </p>
    <?php endif; ?>
</div><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/empty-state.blade.php ENDPATH**/ ?>