<?php
    $displayLabels = [
        'SD'  => 'SD / MI',
        'SMP' => 'SMP / MTS',
        'SMA' => 'SMA / MA / SMK'
    ];
    $label = $displayLabels[$jenjang] ?? $jenjang;
?>
<div class="group bg-white rounded-xl sm:rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
    <div class="p-4 sm:p-6 md:p-8 text-white text-center" style="background-color: #31694E">
        <svg class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 mx-auto mb-2 sm:mb-3 md:mb-4" fill="currentColor" viewBox="0 0 20 20">
            <?php if($jenjang === 'SD'): ?>
                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
            <?php elseif($jenjang === 'SMP'): ?>
                <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z"></path>
            <?php else: ?>
                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
            <?php endif; ?>
        </svg>
        
        <h3 class="text-xl sm:text-2xl md:text-3xl font-bold"><?php echo e($label); ?></h3>
        
        <p class="text-xs sm:text-sm opacity-90 mt-1"><?php echo e($title); ?></p>
    </div>
    <div class="p-4 sm:p-5 md:p-6">
        <ul class="space-y-2 text-gray-600 text-xs sm:text-sm mb-4 sm:mb-6">
            <li class="flex items-center gap-2">
                <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0" style="color: #31694E" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                </svg>
                <span><?php echo e($requirement); ?></span>
            </li>
        </ul>
        
        <?php if($showButton): ?>
            
            <a href="<?php echo e(route('pilih.jenjang', ['jenjang' => $jenjang])); ?>" 
               class="block w-full text-white font-semibold py-2 sm:py-2.5 md:py-3 rounded-lg transition group-hover:shadow-lg text-center text-sm sm:text-base"
               style="background-color: #31694E">
                Daftar Sekarang →
            </a>
        <?php else: ?>
            
            <div class="flex flex-col h-full">
                <div class="space-y-3 sm:space-y-4 mb-6 sm:mb-8">
                    <div class="flex items-center justify-center gap-2 py-2.5 sm:py-3 bg-red-50 border border-red-200 rounded-xl transition-all">
                        <svg class="w-4 h-4 sm:w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-xs sm:text-sm font-bold text-red-500 uppercase tracking-tight">Pendaftaran Akan Dibuka</span>
                    </div>
                </div>

                <div class="-mx-4 sm:-mx-5 md:-mx-6 -mb-4 sm:-mb-5 md:-mb-6 mt-auto">
                    <a href="<?php echo e(route('announcements.index')); ?>" 
                       class="group flex items-center justify-between w-full px-5 sm:px-6 py-3.5 sm:py-4 transition-all duration-300 hover:brightness-110 active:opacity-90"
                       style="background-color: #31694E">
                        <div class="text-left">
                            <span class="block text-[9px] sm:text-[10px] text-emerald-200 uppercase tracking-widest font-medium mb-0.5">Informasi Terbaru</span>
                            <span class="text-sm sm:text-base font-bold text-white tracking-wide">Baca Pengumuman</span>
                        </div>
                        
                        <div class="flex items-center justify-center w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/10 text-white group-hover:bg-white/20 transition-all">
                            <svg class="w-4 h-4 sm:w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </div>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/education-card.blade.php ENDPATH**/ ?>