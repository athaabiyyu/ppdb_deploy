<?php if($errors->any()): ?>
    <div id="alert-error" class="bg-red-50 border-l-4 border-red-500 rounded-lg shadow-md md:mx-auto md:max-w-5xl mt-2 md:mt-12 mb-6 md:mb-8 overflow-hidden animate-bounce-short">
        <div class="p-4 md:p-6">
            <div class="flex items-start gap-3 md:gap-4">
                <div class="flex-shrink-0 pt-1">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-sm md:text-base font-bold text-red-800 uppercase tracking-wide mb-2 md:mb-3">
                        Form Belum Lengkap!
                    </h3>
                    <div class="text-xs md:text-sm text-red-700 space-y-2">
                        <p class="font-medium">Beberapa data berikut tidak sesuai kriteria atau wajib diisi:</p>
                        <ul class="list-disc list-inside space-y-1 ml-2 md:ml-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="break-words"><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
                <button 
                    type="button"
                    onclick="document.getElementById('alert-error').remove()" 
                    class="flex-shrink-0 text-red-400 hover:text-red-600 hover:bg-red-100 rounded-full p-1 md:p-2 transition-colors duration-200"
                    aria-label="Tutup peringatan">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <?php $__env->startPush('form-scripts'); ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const alertError = document.getElementById('alert-error');
                if (alertError) {
                    setTimeout(() => {
                        alertError.scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'center' 
                        });
                    }, 100);
                }
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php endif; ?><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/form-error-alert.blade.php ENDPATH**/ ?>