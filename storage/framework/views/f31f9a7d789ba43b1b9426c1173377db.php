<!-- resources/views/components/navbar-logout.blade.php -->

<div class="bg-[#31694E] text-white sticky top-0 z-50 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-18 sm:h-20 lg:h-24 py-3 lg:py-4 gap-4">
            
            <!-- LOGO & TITLE (Left) -->
            <a href="<?php echo e(route('home')); ?>"
               class="flex items-center space-x-3 md:space-x-4
                      group focus:outline-none
                      flex-shrink-0">
                <picture>
                    <img 
                        src="<?php echo e(asset('assets/logo_yayasan_64.png')); ?>"
                        srcset="<?php echo e(asset('assets/logo_yayasan_64.png')); ?> 1x, <?php echo e(asset('assets/logo_yayasan_128.png')); ?> 2x"
                        alt="Logo Yayasan Mamba'ul Ma'arif"
                        loading="eager"
                        decoding="async"
                        width="56"
                        height="56"
                        class="w-11 h-11 md:w-14 md:h-14 rounded-xl object-contain p-1 shadow-inner">
                </picture>
                <div class="flex flex-col leading-tight text-left">
                    <span class="text-lg sm:text-xl lg:text-2xl font-bold tracking-tight
                                 transition-colors duration-300
                                 group-hover:text-white/90">
                        Sistem PPDB Online
                    </span>
                    <span class="text-[10px] sm:text-xs lg:text-sm
                                 opacity-80 uppercase tracking-[0.15em] mt-0.5 font-semibold
                                 transition-opacity duration-300
                                 group-hover:opacity-100">
                        Yayasan Mamba'ul Ma'arif
                    </span>
                </div>
            </a>

            <!-- RIGHT: LOGOUT BUTTON (Only show if user is logged in via student login) -->
            <?php if(session()->has('student_login_id')): ?>
                <form method="POST" action="<?php echo e(route('logout.pendaftar')); ?>" class="flex-shrink-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" 
                        onclick="return confirm('Apakah Anda yakin ingin logout?')"
                        class="flex items-center gap-2 px-3 sm:px-5 py-2.5 sm:py-3
                               bg-red-600 hover:bg-red-700 active:bg-red-800
                               text-white font-semibold text-sm sm:text-base
                               rounded-lg sm:rounded-xl
                               transition-all duration-200
                               shadow-md hover:shadow-lg hover:scale-105 active:scale-95
                               focus:outline-none focus:ring-2 focus:ring-red-500 
                               focus:ring-offset-2 focus:ring-offset-[#31694E]">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/navbar-logout.blade.php ENDPATH**/ ?>