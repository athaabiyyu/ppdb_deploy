<div class="w-full mx-auto max-w-7xl">
    <!-- Main Chart - Full Width -->
    <div class="bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden">
        <!-- Header dengan Filter -->
        <div class="bg-gradient-to-r from-slate-50 to-slate-50 border-b border-slate-200 p-6 sm:p-8">
            <div class="flex items-start justify-between flex-col lg:flex-row gap-6">
                <!-- Chart Title & Description -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-1 h-8 bg-gradient-to-b from-[#31694E] to-[#4a9b6f] rounded-full"></div>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-800">
                            <?php echo e($chartTitle ?? 'Statistik Pendaftaran'); ?>

                        </h2>
                    </div>
                    <p class="text-slate-600 text-sm ml-4">
                        <?php echo e($chartSubtitle ?? 'Data jumlah pendaftar per lembaga'); ?>

                    </p>
                </div>

                <!-- Filter Controls -->
                <div class="w-full lg:w-auto flex flex-col sm:flex-row gap-3">
                    <!-- Filter Button (Optional) -->
                    <button type="button" 
                        class="flex items-center justify-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-medium transition-all duration-200 text-sm whitespace-nowrap border border-slate-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filter
                    </button>

                    <!-- Lembaga Select Dropdown -->
                    <select id="lembagaSelect-<?php echo e($chartId ?? 'default'); ?>"
                        class="px-4 py-2 border-2 border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#31694E] focus:border-[#31694E] font-medium transition-all duration-200 bg-white hover:border-slate-400 min-w-[200px] lg:min-w-[250px]">
                        <option value="all" class="font-semibold">Semua Lembaga</option>
                        <?php $__currentLoopData = $lembagaCounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lembaga => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($lembaga); ?>" class="font-medium">
                                <?php if(strpos($lembaga, 'SD') !== false): ?>
                                    
                                <?php elseif(preg_match('/MTS|SMP|MTSN/i', $lembaga)): ?>
                                    
                                <?php elseif(preg_match('/MA|SMK|MAN/i', $lembaga)): ?>
                                    
                                <?php endif; ?>
                                <?php echo e($lembaga); ?> (<?php echo e($count); ?> pendaftar)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>

            <!-- Additional Info Bar (Optional) -->
            <div class="mt-6 pt-6 border-t border-slate-200 flex flex-wrap items-center gap-4 text-xs sm:text-sm">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full" style="background-color: rgb(37, 99, 235);"></div>
                    <span class="text-slate-600">SD</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full" style="background-color: rgb(22, 163, 74);"></div>
                    <span class="text-slate-600">SMP/MTS</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full" style="background-color: rgb(147, 51, 234);"></div>
                    <span class="text-slate-600">SMA/MA/SMK</span>
                </div>
                <div class="flex items-center gap-2 ml-auto">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-slate-500 text-xs">Klik dropdown untuk filter per lembaga</span>
                </div>
            </div>
        </div>

        <!-- Chart Container -->
        <div class="p-6 sm:p-8">
            <div style="position: relative; height: 400px; margin-bottom: 20px;">
                <canvas id="<?php echo e($chartId ?? 'chart'); ?>"></canvas>
            </div>
        </div>
    </div>
</div><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/chart-section.blade.php ENDPATH**/ ?>