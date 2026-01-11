<nav class="bg-[#31694E] text-white  sticky top-0 z-50 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <a href="<?php echo e(route('home')); ?>" class="flex items-center space-x-3 md:space-x-4 group">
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
                            style="background: transparent !important;"
                            class="w-11 h-11 md:w-14 md:h-14 rounded-xl object-contain p-1 shadow-inner">
                    </picture>
                </div>
            
                <div class="flex flex-col">
                    <span class="text-lg md:text-xl font-bold tracking-tight leading-none">
                        Sistem PPDB Online
                    </span>
                    <span class="text-[9px] md:text-xs opacity-80 uppercase tracking-[0.15em] mt-1 font-semibold">
                        Yayasan Mamba'ul Ma'arif
                    </span>
                </div>
            </a>

            <ul class="hidden lg:flex items-center space-x-1">
                <li>
                    <a href="<?php echo e(route('home')); ?>" 
                        class="px-4 py-2 rounded-lg hover:bg-white/10 transition-all duration-200 font-medium text-sm tracking-wide">
                        Beranda
                    </a>
                </li>

                <li class="relative group">
                    <button type="button" 
                        class="px-4 py-2 rounded-lg hover:bg-white/10 transition-all duration-200 font-medium text-sm flex items-center gap-1.5 tracking-wide group">
                        Informasi
                        <svg class="w-4 h-4 group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    
                    <div class="absolute left-0 mt-2 w-64 bg-[#2a5840] border border-white/10 rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2 z-50 overflow-hidden">
                        <a href="<?php echo e(route('home')); ?>#info-alur" class="block px-5 py-4 hover:bg-white/10 transition-colors text-sm smooth-scroll-nav border-b border-white/5">
                            <span class="block font-bold text-white">Syarat & Alur</span>
                            <span class="text-xs text-white/60">Panduan langkah pendaftaran</span>
                        </a>
                        <a href="<?php echo e(route('home')); ?>#info-unit-pendidikan" class="block px-5 py-4 hover:bg-white/10 transition-colors text-sm smooth-scroll-nav">
                            <span class="block font-bold text-white">Unit Pendidikan</span>
                            <span class="text-xs text-white/60">Pilih jenjang sekolah yang tepat</span>
                        </a>
                        <a href="<?php echo e(route('home')); ?>#info-asrama" class="block px-5 py-4 hover:bg-white/10 transition-colors text-sm smooth-scroll-nav">
                            <span class="block font-bold text-white">Daftar Asrama</span>
                            <span class="text-xs text-white/60">Lihat asrama yang tersedia</span>
                        </a>
                    </div>
                </li>

                <li><a href="<?php echo e(route('home')); ?>#pendaftaran" class="px-4 py-2 rounded-lg hover:bg-white/10 transition-all duration-200 font-medium text-sm tracking-wide smooth-scroll-nav">Pendaftaran</a></li>
                <li><a href="<?php echo e(route('home')); ?>#lokasi" class="px-4 py-2 rounded-lg hover:bg-white/10 transition-all duration-200 font-medium text-sm tracking-wide smooth-scroll-nav">Lokasi</a></li>
                <li>
                <li><a href="<?php echo e(route('announcements.index')); ?>" class="px-4 py-2 rounded-lg hover:bg-white/10 transition-all duration-200 font-medium text-sm tracking-wide">Pengumuman</a></li>
                
                    <a href="<?php echo e(route('login.pendaftar')); ?>" 
                        class="px-4 py-2 rounded-lg hover:bg-white/10 transition-all duration-200 font-medium text-sm tracking-wide">
                        Edit Biodata
                    </a>
                </li>
                
                <li class="pl-2">
                    <a href="<?php echo e(route('home')); ?>#kontak" 
                        class="px-6 py-2.5 bg-[#FFD700] hover:bg-yellow-400 text-[#31694E] rounded-full transition-all duration-300 font-bold text-sm shadow-lg hover:shadow-yellow-500/20 active:scale-95 smooth-scroll-nav">
                        Hubungi Kami
                    </a>
                </li>
            </ul>

            <button 
                id="hamburger" 
                type="button" 
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobileNav"
                class="lg:hidden text-white p-2 rounded-xl hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-white/30 rounded-xl">
                <svg id="hamburger-icon" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobileNav" class="hidden lg:hidden bg-[##31694E] border-t border-white/10 transition-all duration-300">
        <div class="px-4 pt-3 pb-8 space-y-2">
            <a href="<?php echo e(route('home')); ?>" class="block px-4 py-3 rounded-xl hover:bg-white/10 font-semibold tracking-wide text-base transition-colors">Beranda</a>
            
            <div class="space-y-1">
                <button type="button" class="w-full text-left px-4 py-3 rounded-xl hover:bg-white/10 font-semibold text-base flex items-center justify-between toggle-submenu" data-target="infoSubmenuMobile">
                    Informasi
                    <svg class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div id="infoSubmenuMobile" class="hidden bg-black/10 rounded-2xl mx-2 overflow-hidden animate-slide-down">
                    <a href="<?php echo e(route('home')); ?>#info-alur" class="block px-6 py-3.5 text-sm opacity-90 border-b border-white/5 smooth-scroll-nav italic">Syarat & Alur Pendaftaran</a>
                    <a href="<?php echo e(route('home')); ?>#info-unit-pendidikan" class="block px-6 py-3.5 text-sm opacity-90 smooth-scroll-nav italic">Unit Pendidikan</a>
                    <a href="<?php echo e(route('home')); ?>#info-asrama" class="block px-6 py-3.5 text-sm opacity-90 smooth-scroll-nav italic">Daftar Asrama</a>
                </div>
            </div>

            <a href="<?php echo e(route('home')); ?>#pendaftaran" class="block px-4 py-3 rounded-xl hover:bg-white/10 font-semibold text-base smooth-scroll-nav transition-colors">Pendaftaran</a>
            <a href="<?php echo e(route('home')); ?>#lokasi" class="block px-4 py-3 rounded-xl hover:bg-white/10 font-semibold text-base smooth-scroll-nav transition-colors">Lokasi</a>
            <a href="<?php echo e(route('announcements.index')); ?>" class="block px-4 py-3 rounded-xl hover:bg-white/10 font-semibold text-base transition-colors">Pengumuman</a>
            
            <a href="<?php echo e(route('login.pendaftar')); ?>" 
    class="block px-4 py-3 rounded-xl hover:bg-white/10 font-semibold text-base transition-colors">
    Edit Biodata
</a>
            
            <div class="pt-4 px-2">
                <a href="<?php echo e(route('home')); ?>#kontak" class="block w-full text-center py-4 bg-[#FFD700] text-[#31694E] rounded-2xl font-extrabold shadow-xl smooth-scroll-nav active:scale-95 transition-transform uppercase text-sm tracking-widest">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
    @keyframes slide-down {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-slide-down {
        animation: slide-down 0.3s ease-out forwards;
    }
    #mobileNav {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburger');
    const mobileNav = document.getElementById('mobileNav');
    const navIcon = document.getElementById('hamburger-icon');
    
    if (hamburger) {
        hamburger.addEventListener('click', function() {
            const isHidden = mobileNav.classList.contains('hidden');
            if (isHidden) {
                mobileNav.classList.remove('hidden');
                mobileNav.classList.add('animate-slide-down');
                navIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />';
                
                hamburger.setAttribute('aria-expanded', 'true');
                hamburger.setAttribute('aria-label', 'Tutup menu navigasi');
            } else {
                mobileNav.classList.add('hidden');
                navIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />';
                
                hamburger.setAttribute('aria-expanded', 'false');
                hamburger.setAttribute('aria-label', 'Buka menu navigasi');
            }
        });
    }

    const toggleButtons = document.querySelectorAll('.toggle-submenu');
    toggleButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const targetId = this.getAttribute('data-target');
            const submenu = document.getElementById(targetId);
            const icon = this.querySelector('svg');
            
            if (submenu) {
                submenu.classList.toggle('hidden');
                icon.classList.toggle('rotate-180');
            }
        });
    });

    const handleSmoothScroll = (e, href) => {
        if (href && href.includes('#')) {
            const parts = href.split('#');
            const targetId = parts[1];
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                e.preventDefault();
                const navHeight = document.querySelector('nav').offsetHeight;
                const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - (navHeight + 20);

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });

                
                if (!mobileNav.classList.contains('hidden')) {
                    hamburger.click();
                }
            }
        }
    };

    document.querySelectorAll('.smooth-scroll-nav').forEach(link => {
        link.addEventListener('click', function(e) {
            handleSmoothScroll(e, this.getAttribute('href'));
        });
    });

    const pendingScroll = localStorage.getItem('scrollToAnchor');
    if (pendingScroll) {
        setTimeout(() => {
            const target = document.getElementById(pendingScroll);
            if (target) {
                const navHeight = document.querySelector('nav').offsetHeight;
                window.scrollTo({
                    top: target.offsetTop - (navHeight + 20),
                    behavior: 'smooth'
                });
            }
            localStorage.removeItem('scrollToAnchor');
        }, 600);
    }
});
</script><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/navbar_user.blade.php ENDPATH**/ ?>