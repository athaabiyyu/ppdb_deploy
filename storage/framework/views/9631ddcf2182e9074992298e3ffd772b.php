<nav class="bg-[#31694E] text-white sticky top-0 z-50 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center space-x-3 md:space-x-4 group">
                <div class="flex-shrink-0 transition-transform group-hover:scale-105">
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
                </div>
            
                <div class="flex flex-col">
                    <span class="text-lg md:text-xl font-bold tracking-tight leading-none">
                        Sistem PPDB Online - Admin
                    </span>
                    <span class="text-[9px] md:text-xs opacity-80 uppercase tracking-[0.15em] mt-1 font-semibold">
                        Yayasan Mamba'ul Ma'arif
                    </span>
                </div>
            </a>

            <ul class="hidden lg:flex items-center space-x-1">

                <li>
                    <a href="<?php echo e(route('admin.dashboard')); ?>"
                       class="px-4 py-2 rounded-lg hover:bg-white/10 transition-all duration-200 font-medium text-sm tracking-wide">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('admin.data_siswa')); ?>"
                       class="px-4 py-2 rounded-lg hover:bg-white/10 transition-all duration-200 font-medium text-sm tracking-wide">
                        Data Pendaftaran
                    </a>
                </li>

                
                <?php if(\App\Helpers\AdminHelper::isSuperAdmin()): ?>
                    <li>
                        <a href="<?php echo e(route('admin.announcements.index')); ?>"
                           class="px-4 py-2 rounded-lg hover:bg-white/10 transition-all duration-200 font-medium text-sm tracking-wide">
                            Pengumuman
                        </a>
                    </li>
                <?php endif; ?>

                
                <?php if(\App\Helpers\AdminHelper::isSuperAdmin()): ?>
                    <li>
                        <a href="<?php echo e(route('admin.home_settings.index')); ?>"
                           class="px-4 py-2 rounded-lg hover:bg-white/10 transition-all duration-200 font-medium text-sm tracking-wide">
                            Edit Home
                        </a>
                    </li>
                <?php endif; ?>

                <li class="relative group pl-2">
                    <button type="button"
                        class="px-4 py-2 rounded-lg hover:bg-white/10 transition-all duration-200 font-medium text-sm flex items-center gap-2 tracking-wide group">
                        <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                            <span class="text-[#31694E] font-bold text-sm">A</span>
                        </div>
                        Admin
                        <svg class="w-4 h-4 group-hover:rotate-180 transition-transform duration-300"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                  d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div
                        class="absolute right-0 mt-2 w-56 bg-[#2a5840] border border-white/10 rounded-2xl shadow-2xl
                               opacity-0 invisible group-hover:opacity-100 group-hover:visible
                               transition-all duration-300 translate-y-2 group-hover:translate-y-0 overflow-hidden z-50">

                        <form action="<?php echo e(route('admin.editProfile')); ?>" method="GET">
                            <button
                                class="w-full text-left px-5 py-4 hover:bg-white/10 transition-colors text-sm">
                                Profile
                            </button>
                        </form>

                        <div class="border-t border-white/10"></div>

                        <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button
                                class="w-full text-left px-5 py-4 hover:bg-red-500/20 text-red-200 hover:text-white transition-colors text-sm">
                                Logout
                            </button>
                        </form>
                    </div>
                </li>
            </ul>

            <button id="adminHamburger"
                class="lg:hidden text-white p-2 rounded-xl hover:bg-white/10 transition-colors focus:outline-none">
                <svg id="adminHamburgerIcon" class="w-7 h-7" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="adminMobileNav"
         class="hidden lg:hidden bg-[#31694E] border-t border-white/10 transition-all duration-300">
        <div class="px-4 pt-3 pb-8 space-y-2">

            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 font-semibold tracking-wide text-base transition-colors">
                Dashboard
            </a>

            <a href="<?php echo e(route('admin.data_siswa')); ?>"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 font-semibold tracking-wide text-base transition-colors">
                Data Pendaftaran
            </a>

            
            <?php if(\App\Helpers\AdminHelper::isSuperAdmin()): ?>
                <a href="<?php echo e(route('admin.announcements.index')); ?>"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 font-semibold tracking-wide text-base transition-colors">
                    Pengumuman
                </a>
            <?php endif; ?>

            
            <?php if(\App\Helpers\AdminHelper::isSuperAdmin()): ?>
                <a href="<?php echo e(route('admin.home_settings.index')); ?>"
                   class="block px-4 py-3 rounded-xl hover:bg-white/10 font-semibold tracking-wide text-base transition-colors">
                    Edit Home
                </a>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('admin.logout')); ?>" class="pt-2">
                <?php echo csrf_field(); ?>
                <button
                    class="block w-full text-left px-4 py-3 rounded-xl hover:bg-red-500/20 text-red-200 font-semibold transition-colors">
                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hamburger = document.getElementById('adminHamburger');
    const mobileNav = document.getElementById('adminMobileNav');
    const icon = document.getElementById('adminHamburgerIcon');

    hamburger.addEventListener('click', function () {
        const isHidden = mobileNav.classList.contains('hidden');

        if (isHidden) {
            mobileNav.classList.remove('hidden');
            icon.innerHTML =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />';
        } else {
            mobileNav.classList.add('hidden');
            icon.innerHTML =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />';
        }
    });
});
</script><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/navbar_admin.blade.php ENDPATH**/ ?>