

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-center justify-center px-4 sm:px-6 relative overflow-hidden">
    <!-- Decorative elements -->
    <div class="absolute top-0 left-0 w-72 h-72 bg-emerald-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob"></div>
    <div class="absolute top-0 right-0 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob animation-delay-2000"></div>
    
    <div class="w-full max-w-md z-10 py-8 sm:py-12 md:py-0">
        <!-- Main Card -->
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl p-6 sm:p-8 border border-white/20">
            
            <!-- Logo & Header -->
            <div class="text-center mb-10 mt-4">
                <div class="flex justify-center mb-6">
                    <img src="<?php echo e(asset('assets/logo_yayasan_128.png')); ?>" 
                         alt="Logo" 
                         class="w-16 h-16 md:w-20 md:h-20 object-contain transition-transform duration-300 hover:scale-110">
                </div>
                <div class="text-center mb-8">
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent mb-2 leading-tight">
                        Selamat Datang
                    </h1>
                    
                    <p class="text-slate-500 text-xs sm:text-sm md:text-base font-medium">
                        Masukkan NIK untuk mengakses akun Anda
                    </p>
                </div>
            </div>

            <!-- Form -->
            <form method="POST" action="<?php echo e(route('login.pendaftar.store')); ?>" class="space-y-6">
                <?php echo csrf_field(); ?>

                <!-- NIK Input -->
                <div class="relative">
                    <label for="nik" class="block text-sm font-semibold text-slate-700 mb-3">
                        NIK Anda
                    </label>
                    <div class="relative group">
                        <input 
                            type="text"
                            id="nik"
                            name="nik"
                            placeholder="Isi dengan NIK anda"
                            value="<?php echo e(old('nik')); ?>"
                            class="w-full px-5 py-4 border-2 border-slate-200 rounded-xl focus:border-emerald-500 focus:outline-none transition-all duration-300 bg-slate-50/50 text-slate-900 font-semibold tracking-wider placeholder:text-slate-400 <?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            maxlength="16"
                            inputmode="numeric"
                        >
                        <div class="absolute right-4 top-1/2 transform -translate-y-1/2 pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-sm text-red-700 flex items-center gap-2">
                                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                                <?php echo e($message); ?>

                            </p>
                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Info Box -->
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                    <div class="flex gap-3">
                        <div>
                            <p class="text-sm text-emerald-800 font-medium">
                                Gunakan NIK yang sama saat Anda mendaftar
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Login Button -->
                <button 
                    type="submit"
                    class="w-full bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white font-bold py-4 rounded-xl transition-all duration-300 shadow-lg hover:shadow-2xl active:scale-95 text-base relative overflow-hidden group"
                >
                    <span class="relative z-10 flex items-center justify-center gap-2">
                        Masuk
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </span>
                </button>

                <!-- Register Link -->
                <div class="text-center">
                    <p class="text-slate-600 text-sm">
                        Belum memiliki akun?
                        <a href="<?php echo e(route('home')); ?>" class="text-emerald-600 hover:text-emerald-700 font-bold transition-colors">
                            Daftar di sini
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Back Link -->
        <div class="text-center mt-12">
            <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-700 transition-colors duration-300 font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<!-- Animations -->
<style>
    @keyframes blob {
        0%, 100% {
            transform: translate(0, 0) scale(1);
        }
        33% {
            transform: translate(30px, -50px) scale(1.1);
        }
        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }
    }
    
    .animate-blob {
        animation: blob 7s infinite;
    }
    
    .animation-delay-2000 {
        animation-delay: 2s;
    }
</style>

<script>
    // Hanya izinkan angka pada input NIK
    document.getElementById('nik').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app_user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/auth/login-pendaftar.blade.php ENDPATH**/ ?>