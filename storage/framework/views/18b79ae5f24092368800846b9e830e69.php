<div class="<?php if(isset($fullWidth)): ?> md:col-span-2 <?php endif; ?>">
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        <?php echo e($label); ?>

        <?php if($required ?? false): ?>
            <span class="text-red-500">*</span>
        <?php endif; ?>
    </label>
    <textarea 
        name="<?php echo e($name); ?>"
        rows="<?php echo e($rows ?? 3); ?>"
        placeholder="<?php echo e($placeholder ?? ''); ?>"
        class="input-focus w-full px-4 py-3 border-2 <?php echo e($errors->has($name) ? 'border-red-500' : 'border-gray-200'); ?> rounded-xl transition-all resize-none"
    ><?php echo e(old($name, $value ?? '')); ?></textarea>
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
</div><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/form-textarea.blade.php ENDPATH**/ ?>