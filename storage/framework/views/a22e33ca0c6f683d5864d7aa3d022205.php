<div class="section-card bg-white rounded-2xl shadow-lg p-5 md:p-8 mb-6">
    <div class="flex items-center mb-6 pb-4 border-b-2 border-green-50">
        <div class="w-10 h-10 md:w-14 md:h-14 flex-shrink-0 rounded-xl gradient-bg text-white flex items-center justify-center mr-3 md:mr-4 shadow-lg transition-all">
            <?php echo $icon; ?>

        </div>
        <div class="px-2">
            <h2 class="text-lg md:text-2xl font-bold text-gray-800 leading-tight"><?php echo e($title); ?></h2>
            <?php if(isset($subtitle)): ?>
                <p class="text-[11px] md:text-sm text-gray-500 mt-0.5"><?php echo e($subtitle); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <?php echo e($slot); ?>

</div><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/form-section.blade.php ENDPATH**/ ?>