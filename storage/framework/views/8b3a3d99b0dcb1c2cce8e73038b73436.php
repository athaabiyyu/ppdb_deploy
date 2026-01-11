<?php $__env->startSection('title', "Kelola Pengumuman | Yayasan Mamba'ul Ma'arif"); ?>

<?php $__env->startSection('content'); ?>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-12 px-4">
        <div class="max-w-7xl mx-auto">

            
            <div>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    
                    <?php echo $__env->make('components.header-admin', [
                        'title' => 'Kelola Pengumuman',
                        'description' => 'Atur dan publikasikan pengumuman untuk pendaftar'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>

            
            <?php if(session('success')): ?>
                <div
                    class="mb-8 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-700 rounded-lg shadow-md flex items-center gap-3 animate-pulse">
                    <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="font-medium"><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                
                <div class="bg-[#31694E] p-4 sm:p-6 lg:p-8">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 sm:gap-6">
                        
                        
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="p-2 bg-white/10 rounded-lg flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-white truncate">
                                Daftar Pengumuman
                            </h2>
                        </div>
                        
                        
                        <?php if($announcements->count() > 0): ?>
                            <div class="w-full md:w-auto">
                                <a href="<?php echo e(route('admin.announcements.create')); ?>"
                                    class="inline-flex items-center justify-center gap-2 w-full md:w-auto bg-white text-[#31694E] font-bold px-5 py-2.5 sm:px-6 sm:py-3 rounded-xl hover:bg-emerald-50 transition-all duration-200 shadow-md hover:shadow-lg active:scale-95 whitespace-nowrap text-sm sm:text-base">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    <span>Tambah Pengumuman</span>
                                </a>
                            </div>
                        <?php endif; ?>
                
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b-2 border-gray-200">
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Judul</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Deskripsi</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-700">Status</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-700">Tanggal</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-blue-50 transition-colors duration-150">
                                    <td class="px-6 py-4">
                                        <span
                                            class="font-bold text-gray-800 block text-sm"><?php echo e(ucfirst(strtolower($announcement->title))); ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="text-gray-600 text-sm"><?php echo e(Str::limit(ucfirst(strtolower($announcement->description)), 50)); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <?php if($announcement->is_active): ?>
                                            <span
                                                class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                                <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                                Aktif
                                            </span>
                                        <?php else: ?>
                                            <span
                                                class="inline-flex items-center gap-1 bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-xs font-bold">
                                                <span class="w-2 h-2 bg-gray-600 rounded-full"></span>
                                                Nonaktif
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="text-gray-600 text-sm font-medium">
                                            <?php echo e($announcement->published_at?->format('d M Y') ?? '-'); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            
                                            <a href="<?php echo e(route('admin.announcements.edit', $announcement->id)); ?>"
                                                class="inline-flex items-center gap-1 bg-amber-100 text-amber-700 hover:bg-amber-200 px-3 py-2 rounded-lg transition-colors duration-200 font-medium text-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </a>

                                            
                                            <form action="<?php echo e(route('admin.announcements.toggle', $announcement->id)); ?>"
                                                method="POST" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 <?php echo e($announcement->is_active ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-blue-100 text-blue-700 hover:bg-blue-200'); ?> px-3 py-2 rounded-lg transition-colors duration-200 font-medium text-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-4.803m5.596-3.856a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    <?php echo e($announcement->is_active ? 'Nonaktif' : 'Aktif'); ?>

                                                </button>
                                            </form>

                                            
                                            <form action="<?php echo e(route('admin.announcements.destroy', $announcement->id)); ?>"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')"
                                                class="inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 bg-red-100 text-red-700 hover:bg-red-200 px-3 py-2 rounded-lg transition-colors duration-200 font-medium text-sm">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-16 h-16 text-gray-400 mb-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                            <p class="text-gray-600 font-medium mb-2">Belum ada pengumuman</p>
                                            <p class="text-gray-500 text-sm mb-4">Mulai dengan membuat pengumuman baru</p>
                                            <a href="<?php echo e(route('admin.announcements.create')); ?>"
                                                class="inline-flex items-center gap-2 bg-[#31694E] text-white px-4 py-2 rounded-lg transition-colors duration-200 font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 4v16m8-8H4" />
                                                </svg>
                                                Buat Pengumuman
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                
                <?php if($announcements->hasPages()): ?>
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-center">
                        <div class="pagination-wrapper">
                            <?php echo e($announcements->links()); ?>

                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app_admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/admin/pengumuman/index.blade.php ENDPATH**/ ?>