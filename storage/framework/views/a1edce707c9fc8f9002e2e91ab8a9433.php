<div class="<?php if(isset($fullWidth)): ?> md:col-span-2 <?php endif; ?>">
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        <?php echo e($label); ?>

        <?php if($required ?? false): ?>
            <span class="text-red-500">*</span>
        <?php endif; ?>
    </label>
    <input 
        type="<?php echo e($type ?? 'text'); ?>"
        name="<?php echo e($name); ?>"
        value="<?php echo e(old($name, $value ?? '')); ?>"
        placeholder="<?php echo e($placeholder ?? ''); ?>"
        <?php if(isset($maxlength) && $type !== 'number'): ?> maxlength="<?php echo e($maxlength); ?>" <?php endif; ?>
        <?php if(isset($min)): ?> min="<?php echo e($min); ?>" <?php endif; ?>
        <?php if(isset($maxlength) && $type === 'number'): ?> data-maxlength="<?php echo e($maxlength); ?>" <?php endif; ?>
        class="input-focus w-full px-4 py-3 border-2 <?php echo e($errors->has($name) ? 'border-red-500' : 'border-gray-200'); ?> rounded-xl transition-all"
    >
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
</div>

<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const numberInputs = document.querySelectorAll('input[data-maxlength][type="number"]');
            
            numberInputs.forEach(input => {
                const maxLength = parseInt(input.getAttribute('data-maxlength'));
                
                input.addEventListener('input', function() {
                    if (this.value.length > maxLength) {
                        this.value = this.value.slice(0, maxLength);
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/form-input.blade.php ENDPATH**/ ?>