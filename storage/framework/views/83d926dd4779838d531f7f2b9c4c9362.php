<div>
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        <?php echo e($label); ?>

        <?php if($required ?? false): ?>
            <span class="text-red-500">*</span>
        <?php endif; ?>
    </label>
    <div class="file-input-wrapper">
        <input 
            type="file" 
            name="<?php echo e($name); ?>" 
            id="<?php echo e($name); ?>" 
            accept="<?php echo e($accept ?? '.jpg,.jpeg,.png'); ?>"
            onchange="updateFileName(this)"
            <?php if($required ?? false): ?> required <?php endif; ?>
        >
        <label for="<?php echo e($name); ?>" class="file-input-label">
            <?php echo $icon ?? '<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>'; ?>

            <span class="file-name placeholder"><?php echo e($placeholder ?? 'Pilih file'); ?></span>
        </label>
    </div>
    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/form-file-input.blade.php ENDPATH**/ ?>