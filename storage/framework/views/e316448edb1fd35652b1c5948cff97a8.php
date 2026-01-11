<div class="<?php if(isset($fullWidth)): ?> md:col-span-2 <?php endif; ?>">
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        <?php echo e($label); ?>

        <?php if($required ?? false): ?>
            <span class="text-red-500">*</span>
        <?php endif; ?>
    </label>

    <div class="relative">
        <span class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7" />
            </svg>
        </span>

        <select 
            name="<?php echo e($name); ?>"
            <?php if(isset($id)): ?> id="<?php echo e($id); ?>" <?php endif; ?>
            class="w-full appearance-none px-4 py-3 border-2 <?php echo e($errors->has($name) ? 'border-red-500' : 'border-gray-200'); ?> rounded-xl bg-white text-gray-700 pr-12 cursor-pointer transition-all hover:border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-green-500"
        >
            <option value="" disabled <?php echo e(old($name, $selected ?? '') == '' ? 'selected' : ''); ?> class="text-gray-400">
                <?php echo e($placeholder ?? 'Pilih opsi'); ?>

            </option>
            <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php echo e(old($name, $selected ?? '') == $value ? 'selected' : ''); ?>>
                    <?php echo e($label); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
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
</div><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/form-select.blade.php ENDPATH**/ ?>