

<?php $__env->startSection('title', "Data Pendaftaran | Yayasan Mamba'ul Ma'arif"); ?>

<?php
    $deleteRoute = '/admin/api/student/delete-from-school';
?>
<style>
    .animate-fadeIn {
        animation: fadeIn 0.3s ease-out forwards;
    }

    #tabContent > div > div:nth-child(n+2) {
        animation: fadeIn 0.3s ease-out forwards;
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fadeIn {
        animation: fadeIn 0.4s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
</style>
<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-12">

        <?php echo $__env->make('components.header-admin', [
            'title' => 'Data Pendaftar',
            'description' => 'Lihat Detail dan Export Data Pendaftar'
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php
            $groupedByJenjang = [];
            foreach ($lembagaList as $lembaga => $students) {
                $jenjang = $students->first()?->jenjang ?? 'Lainnya';
                if (!isset($groupedByJenjang[$jenjang])) {
                    $groupedByJenjang[$jenjang] = [];
                }
                $groupedByJenjang[$jenjang][$lembaga] = $students;
            }
        ?>

        
        <div class="mb-14 sm:mb-18 bg-white rounded-xl shadow-lg p-4 sm:p-6 border-t-4 border-[#31694E]">
            
            
            <div class="mb-6 pb-6 border-b border-slate-200">
                <div class="flex items-center gap-2 sm:gap-3 mb-4">
                    <svg class="w-5 h-5 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <h3 class="text-lg sm:text-xl font-bold text-[#31694E]">Cari Siswa</h3>
                </div>
                
                <div class="relative">
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input type="text" 
                            id="studentSearchInput"
                            placeholder="Cari berdasarkan nama siswa atau nomor registrasi..." 
                            class="w-full pl-12 pr-5 py-3 sm:py-4 rounded-xl border-2 border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition text-sm sm:text-base placeholder-slate-400">
                        <button type="button" 
                            id="clearSearchBtn"
                            class="absolute right-4 top-1/2 -translate-y-1/2 p-2 text-slate-400 hover:text-slate-600 hidden rounded-lg hover:bg-slate-100 transition"
                            title="Hapus pencarian">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
        
                <!-- Search Info -->
                <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs sm:text-sm text-slate-600">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Ketik Nama / Nomor registrasi / NISN / Asal Sekolah untuk mencari</span>
                    </div>
                    <span id="searchResultCount" class="hidden text-emerald-600 font-semibold">
                        Ditemukan: <span id="searchCount">0</span> siswa
                    </span>
                </div>
            </div>
        
            
            <div>
                <div class="flex items-center gap-2 sm:gap-3 mb-4">
                    <svg class="w-5 h-5 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <h3 class="text-lg sm:text-xl font-bold text-[#31694E]">Filter Jenjang</h3>
                </div>
                
                <div class="flex flex-wrap gap-2 sm:gap-3">
                    <button type="button" 
                        class="filter-btn filter-all px-4 sm:px-6 py-2 rounded-lg font-medium transition-all duration-200 text-sm sm:text-base
                        bg-[#31694E] text-white shadow-md hover:shadow-lg hover:scale-105"
                        data-filter="all">
                        Semua Jenjang
                    </button>
                    <?php $__currentLoopData = array_keys($groupedByJenjang); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenjang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" 
                            class="filter-btn px-4 sm:px-6 py-2 rounded-lg font-medium transition-all duration-200 text-sm sm:text-base
                            bg-slate-200 text-slate-700 hover:bg-slate-300 hover:shadow-md hover:scale-105"
                            data-filter="<?php echo e(str_replace(' ', '-', $jenjang)); ?>"
                            data-jenjang="<?php echo e($jenjang); ?>">
                            <?php echo e($jenjang); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        
        <?php $__currentLoopData = $groupedByJenjang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenjang => $lembagaByJenjang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="jenjang-section bg" data-jenjang="<?php echo e(str_replace(' ', '-', $jenjang)); ?>" style="display: none;">
                
                
                <div class="mb-6 sm:mb-8">
                    <div class="flex items-center gap-3 mb-4 sm:mb-6">
                        <div class="h-10 w-1 bg-gradient-to-b from-[#31694E] to-[#4a9b6f] rounded-full"></div>
                        <h2 class="text-xl sm:text-3xl font-bold text-[#31694E]"><?php echo e($jenjang); ?></h2>
                        <span class="ml-auto bg-[#31694E]/10 text-[#31694E] px-3 sm:px-4 py-1 rounded-full font-semibold text-sm">
                            <?php echo e(count($lembagaByJenjang)); ?> Lembaga
                        </span>
                    </div>
                </div>

                
                <?php $__currentLoopData = $lembagaByJenjang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lembaga => $students): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white shadow-lg rounded-xl p-4 sm:p-8 mb-12 sm:mb-16 border-t-4 border-[#31694E] overflow-hidden">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6 sm:mb-8 pb-4 sm:pb-6 border-b-2 border-slate-200 gap-4">
                            <div class="min-w-0">
                                <h3 class="text-lg sm:text-2xl font-bold text-[#31694E] truncate" title="<?php echo e($lembaga); ?>">
                                    <?php echo e($lembaga); ?>

                                </h3>
                                <p class="text-slate-500 text-xs sm:text-sm mt-1 flex items-center gap-1">
                                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                                    Total: <span class="font-semibold text-[#31694E]"><?php echo e($students->count()); ?></span> siswa
                                </p>
                            </div>
                        
                            <div class="flex flex-col md:flex-row gap-3 w-full lg:w-auto">
                                <a href="<?php echo e(route('admin.export_csv', $lembaga)); ?>"
                                    class="w-full md:w-auto text-center bg-orange-100 hover:bg-orange-200 text-orange-700 px-5 py-2.5 rounded-xl font-bold transition-all duration-200 active:scale-95 text-sm flex items-center justify-center gap-2 whitespace-nowrap shadow-sm shadow-emerald-200">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Export Data Siswa
                                </a>
                            </div>
                        </div>

                        <div class="overflow-x-auto rounded-lg mb-4 sm:mb-6">
                            <table class="w-full text-xs sm:text-sm">
                                <thead>
                                    <tr class="bg-[#31694E] text-white">
                                        <th class="px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">ID</th>
                                        <th class="px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">Reg. Number</th>
                                        <th class="px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">Nama Siswa</th>
                                        <th class="px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">Jenis Kelamin</th>
                                        <th class="hidden md:table-cell px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">NISN</th>
                                        <th class="hidden lg:table-cell px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">Asal Sekolah</th>
                                        <th class="px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 lembaga-table-<?php echo e(str_replace(' ', '-', $lembaga)); ?>">
                                    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $selected = is_array($s->selected_schools) ? implode(', ', $s->selected_schools) : $s->selected_schools;
                                            $p = $s->parentInfo;
                                            $w = $s->guardian;
                                            
                                            $studentData = [
                                                'registration_number' => $s->registration_number,
                                                'jenjang' => $s->jenjang,
                                                'selected_schools' => $selected,
                                                'nama' => $s->nama,
                                                'jenis_kelamin' => $s->jenis_kelamin,
                                                'agama' => $s->agama,
                                                'nisn' => $s->nisn,
                                                'hobi' => $s->hobi,
                                                'cita_cita' => $s->cita_cita,
                                                'no_kk' => $s->no_kk,
                                                'nik' => $s->nik,
                                                'tempat_lahir' => $s->tempat_lahir,
                                                'tanggal_lahir' => $s->tanggal_lahir?->format('d-m-Y') ?? '-',
                                                'anak_ke' => $s->anak_ke,
                                                'jumlah_saudara' => $s->jumlah_saudara,
                                                'tinggal_dengan' => $s->tinggal_dengan,
                                                'rencana_tinggal' => $s->rencana_tinggal,
                                                'jarak_tempat_tinggal' => $s->jarak_tempat_tinggal,
                                                'sekolah_asal' => $s->sekolah_asal,
                                                'alamat_sekolah_asal' => $s->alamat_sekolah_asal,
                                                'npsn_nsm' => $s->npsn_nsm,
                                                'nama_ayah' => $p?->nama_ayah ?? '-',
                                                'nik_ayah' => $p?->nik_ayah ?? '-',
                                                'tempat_lahir_ayah' => $p?->tempat_lahir_ayah ?? '-',
                                                'tanggal_lahir_ayah' => $p?->tanggal_lahir_ayah?->format('d-m-Y') ?? '-',
                                                'pendidikan_ayah' => $p?->pendidikan_ayah ?? '-',
                                                'pekerjaan_ayah' => $p?->pekerjaan_ayah ?? '-',
                                                'penghasilan_ayah' => $p?->penghasilan_ayah ?? '-',
                                                'status_ayah' => $p?->status_ayah ?? '-',
                                                'hp_ayah' => $p?->hp_ayah ?? '-',
                                                'nama_ibu' => $p?->nama_ibu ?? '-',
                                                'nik_ibu' => $p?->nik_ibu ?? '-',
                                                'tempat_lahir_ibu' => $p?->tempat_lahir_ibu ?? '-',
                                                'tanggal_lahir_ibu' => $p?->tanggal_lahir_ibu?->format('d-m-Y') ?? '-',
                                                'pendidikan_ibu' => $p?->pendidikan_ibu ?? '-',
                                                'pekerjaan_ibu' => $p?->pekerjaan_ibu ?? '-',
                                                'penghasilan_ibu' => $p?->penghasilan_ibu ?? '-',
                                                'status_ibu' => $p?->status_ibu ?? '-',
                                                'hp_ibu' => $p?->hp_ibu ?? '-',
                                                'alamat_kk' => $p?->alamat_kk ?? '-',
                                                'alamat' => $p?->alamat ?? '-',
                                                'desa' => $p?->desa ?? '-',
                                                'kecamatan' => $p?->kecamatan ?? '-',
                                                'kabupaten' => $p?->kabupaten ?? '-',
                                                'provinsi' => $p?->provinsi ?? '-',
                                                'kode_pos' => $p?->kode_pos ?? '-',
                                                'nama_wali' => $w?->nama_wali ?? '-',
                                                'nik_wali' => $w?->nik_wali ?? '-',
                                                'tempat_lahir_wali' => $w?->tempat_lahir_wali ?? '-',
                                                'tanggal_lahir_wali' => $w?->tanggal_lahir_wali?->format('d-m-Y') ?? '-',
                                                'pendidikan_wali' => $w?->pendidikan_wali ?? '-',
                                                'pekerjaan_wali' => $w?->pekerjaan_wali ?? '-',
                                                'penghasilan_wali' => $w?->penghasilan_wali ?? '-',
                                                'hp_wali' => $w?->hp_wali ?? '-',
                                                'alamat_wali' => $w?->alamat ?? '-',
                                                'desa_wali' => $w?->desa ?? '-',
                                                'kecamatan_wali' => $w?->kecamatan ?? '-',
                                                'kabupaten_wali' => $w?->kabupaten ?? '-',
                                                'provinsi_wali' => $w?->provinsi ?? '-',
                                                'kode_pos_wali' => $w?->kode_pos ?? '-',
                                            ];
                                        ?>
                                        <tr class="hover:bg-gradient-to-r hover:from-[#31694E]/5 hover:to-[#4a9b6f]/5 transition-colors duration-150 border-b border-slate-200">
                                            <td class="px-2 sm:px-6 py-3 sm:py-4 font-medium text-slate-700">
                                                <span class="inline-flex items-center justify-center w-6 sm:w-8 h-6 sm:h-8 rounded-full bg-[#31694E]/10 text-[#31694E] font-bold text-xs">
                                                    <?php echo e($s->id); ?>

                                                </span>
                                            </td>
                                            <td class="px-2 sm:px-6 py-3 sm:py-4 text-slate-600 font-mono truncate"><?php echo e($s->registration_number); ?></td>
                                            <td class="px-2 sm:px-6 py-3 sm:py-4 font-semibold text-slate-800 capitalize"><?php echo e($s->nama); ?></td>
                                            <td class="px-2 sm:px-6 py-3 sm:py-4">
                                                <span class="inline-flex items-center px-2 sm:px-3 py-1 rounded-full text-xs font-medium <?php echo e($s->jenis_kelamin === 'Laki-laki' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700'); ?>">
                                                    <?php echo e($s->jenis_kelamin === 'Laki-laki' ? 'L' : 'P'); ?>

                                                </span>
                                            </td>
                                            <td class="hidden md:table-cell px-2 sm:px-6 py-3 sm:py-4 text-slate-600 font-mono truncate"><?php echo e($s->nisn); ?></td>
                                            <td class="hidden lg:table-cell px-2 sm:px-6 py-3 sm:py-4 text-slate-600 truncate"><?php echo e(ucfirst(strtolower($s->sekolah_asal))); ?></td>
                                            <td class="px-2 sm:px-6 py-3 sm:py-4">
                                                <div class="flex items-center gap-1 sm:gap-2 flex-wrap lg:flex-nowrap">
                                                    
                                                    <button type="button"
                                                        class="btn-detail
                                                               bg-blue-100 hover:bg-blue-200
                                                               text-blue-700
                                                               px-2 sm:px-3 py-1.5 sm:py-2
                                                               rounded-lg font-medium
                                                               transition-all duration-200
                                                               hover:shadow-lg hover:scale-105
                                                               text-xs sm:text-sm
                                                               flex items-center justify-center gap-1"
                                                        data-student="<?php echo e(json_encode($studentData)); ?>"
                                                        data-student-id="<?php echo e($s->id); ?>"
                                                        data-lembaga="<?php echo e($lembaga); ?>">
                                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                            </path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                            </path>
                                                        </svg>
                                                        <span class="hidden lg:inline">Detail</span>
                                                    </button>
                                            
                                                    
                                                    <?php if(\App\Helpers\AdminHelper::isSuperAdmin()): ?>
                                                        <button type="button" 
                                                            onclick="openEditModal(<?php echo e($s->id); ?>, <?php echo e(json_encode($studentData)); ?>)"
                                                            class="btn-edit
                                                                   bg-purple-100 hover:bg-purple-200
                                                                   text-purple-700
                                                                   px-2 sm:px-3 py-1.5 sm:py-2
                                                                   rounded-lg font-medium
                                                                   transition-all duration-200
                                                                   hover:shadow-lg hover:scale-105
                                                                   text-xs sm:text-sm
                                                                   flex items-center justify-center gap-1">
                                                            
                                                            
                                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                                </path>
                                                            </svg>
                                                            <span class="hidden lg:inline">Edit</span>
                                                        </button>
                                                    <?php endif; ?>
                                            
                                                    
                                                    <a href="<?php echo e(route('admin.siswa.print', $s->id)); ?>"
                                                       target="_blank"
                                                       class="bg-green-100 hover:bg-green-200
                                                              text-green-700
                                                              p-2 sm:p-2.5
                                                              rounded-lg
                                                              transition-all duration-200
                                                              hover:shadow-lg hover:scale-105
                                                              flex items-center justify-center
                                                              no-print"
                                                       title="Cetak">
                                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                            </path>
                                                        </svg>
                                                        <span class="hidden lg:inline">Cetak</span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if($students->count() > 5): ?>
                            <?php $lembagaKey = str_replace(' ', '-', $lembaga); ?>
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-3 sm:px-4 py-4 bg-slate-50 rounded-lg border border-slate-200">
                                <div class="text-xs sm:text-sm text-slate-600 text-center sm:text-left">
                                    Menampilkan <span class="font-semibold pagination-current-<?php echo e($lembagaKey); ?>">1-5</span> dari <span class="font-semibold"><?php echo e($students->count()); ?></span> siswa
                                </div>

                                <div class="flex flex-wrap items-center justify-center sm:justify-end gap-1 sm:gap-2">
                                    <button type="button" 
                                        class="pagination-prev-btn px-2 sm:px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-200 transition-all disabled:opacity-50 disabled:cursor-not-allowed text-xs sm:text-sm font-medium whitespace-nowrap"
                                        data-lembaga="<?php echo e($lembagaKey); ?>"
                                        data-total="<?php echo e($students->count()); ?>">
                                        ← Sebelumnya
                                    </button>

                                    <div class="flex items-center gap-1 overflow-x-auto max-w-xs">
                                        <?php for($i = 0; $i < ceil($students->count() / 5); $i++): ?>
                                            <button type="button"
                                                class="pagination-page-btn w-8 sm:w-10 h-8 sm:h-10 rounded-lg border transition-all text-xs sm:text-sm font-medium flex-shrink-0 <?php echo e($i === 0 ? 'bg-[#31694E] text-white border-[#31694E]' : 'border-slate-300 hover:bg-slate-100'); ?>"
                                                data-lembaga="<?php echo e($lembagaKey); ?>"
                                                data-page="<?php echo e($i + 1); ?>">
                                                <?php echo e($i + 1); ?>

                                            </button>
                                        <?php endfor; ?>
                                    </div>

                                    <button type="button"
                                        class="pagination-next-btn px-2 sm:px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-200 transition-all disabled:opacity-50 disabled:cursor-not-allowed text-xs sm:text-sm font-medium whitespace-nowrap"
                                        data-lembaga="<?php echo e($lembagaKey); ?>"
                                        data-total="<?php echo e($students->count()); ?>">
                                        Selanjutnya →
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<!-- Detail Modal dengan Tab System -->
<div id="detailModal" class="fixed inset-0 bg-black/50 hidden z-50 overflow-y-auto p-4 sm:p-6">
    <div class="flex items-start justify-center min-h-screen py-6 sm:py-10">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[85vh] overflow-hidden flex flex-col">
            
            <!-- Modal Header -->
            <div class="sticky top-0 bg-[#31694E] text-white p-4 sm:p-6 shadow-lg z-40">
                <div class="flex justify-between items-center gap-4">
                    <div class="flex items-center gap-3 min-w-0"> <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/20 flex-shrink-0 flex items-center justify-center">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="truncate">
                            <h3 class="text-lg sm:text-2xl font-bold truncate" id="detailStudentName">Detail Siswa</h3>
                            <p class="text-white/70 text-[10px] sm:text-xs tracking-wider uppercase" id="detailStudentReg">-</p>
                        </div>
                    </div>
                    <button type="button" id="closeModal" class="text-white/80 hover:text-white hover:bg-white/20 p-2 rounded-lg transition-all flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            
                <div class="h-1 bg-white/10 rounded-full overflow-hidden mt-4">
                    <div id="detailProgressBar" class="h-full bg-gradient-to-r from-yellow-400 to-orange-400 transition-all duration-500 ease-out" style="width: 10%"></div>
                </div>
            </div>
            
            <div class="bg-white border-b border-slate-200 px-4 sm:px-8 py-3 sm:py-4 sticky top-[88px] sm:top-[104px] z-30 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2 bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200">
                            <span class="flex items-center justify-center w-5 h-5 rounded-full bg-[#31694E] text-white text-[10px] font-bold" id="detailCurrentPage">1</span>
                            <span class="text-[11px] sm:text-sm text-slate-600 font-medium">
                                Bagian <span id="detailPageTitle" class="text-[#31694E] ml-1">Data Pribadi</span>
                            </span>
                        </div>
                        <span class="hidden xs:block text-xs text-slate-400">/ <span id="detailTotalPages">9</span></span>
                    </div>
                    
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <button type="button" id="detailPrevBtn" 
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-white border border-slate-300 hover:border-[#31694E] hover:text-[#31694E] text-slate-700 transition-all text-xs font-bold disabled:opacity-30">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            <span>Prev</span>
                        </button>
                        <button type="button" id="detailNextBtn" 
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-[#31694E] hover:bg-[#1f4533] text-white transition-all text-xs font-bold shadow-sm shadow-emerald-200 disabled:opacity-30">
                            <span>Next</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1 overflow-y-auto bg-gradient-to-b from-slate-50 to-white">
                <div id="tabContent" class="p-6 sm:p-8">
                    <!-- Content akan di-generate oleh JavaScript -->
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="sticky bottom-0 bg-white border-t border-slate-200 p-4 sm:p-6 flex flex-col sm:flex-row gap-3 justify-end">
                <button type="button" id="closeModalBtn" 
                    class="px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all duration-200 bg-slate-300 hover:bg-slate-400 text-slate-800 text-sm sm:text-base order-2 sm:order-1">
                    Tutup
                </button>
            
                <?php if(\App\Helpers\AdminHelper::isSuperAdmin()): ?>
                    <button type="button" id="deleteBtn" 
                        class="px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all duration-200 bg-red-500 hover:bg-red-600 text-white text-sm sm:text-base flex items-center justify-center gap-2 order-1 sm:order-2"
                        data-student-id="" 
                        data-lembaga="">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Hapus Data
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal untuk Hapus -->
<div id="confirmDeleteModal" class="fixed inset-0 bg-black/50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md">
        <!-- Confirmation Header -->
        <div class="bg-red-500 text-white p-4 sm:p-6">
            <h3 class="text-lg sm:text-xl font-bold">Konfirmasi Penghapusan</h3>
        </div>

        <!-- Confirmation Content -->
        <div class="p-4 sm:p-6">
            <p class="text-slate-700 text-sm sm:text-base mb-4">
                Apakah Anda yakin ingin menghapus data siswa <strong id="confirmStudentName"></strong> dari lembaga <strong id="confirmLembaga"></strong>?
            </p>
            <p class="text-slate-500 text-xs sm:text-sm italic">
                Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <!-- Confirmation Footer -->
        <div class="bg-slate-100 border-t-2 border-slate-200 p-4 sm:p-6 flex flex-col sm:flex-row gap-3 justify-end">
            <button type="button" id="confirmCancelBtn" 
                class="px-4 sm:px-6 py-2 rounded-lg font-medium transition-all bg-slate-300 hover:bg-slate-400 text-slate-800 text-sm sm:text-base">
                Batal
            </button>
            <button type="button" id="confirmDeleteBtn" 
                class="px-4 sm:px-6 py-2 rounded-lg font-medium transition-all bg-red-500 hover:bg-red-600 text-white text-sm sm:text-base">
                Hapus
            </button>
        </div>
    </div>
</div>

<!-- Document Viewer Modal -->
<div id="documentViewerModal" class="fixed inset-0 bg-black/50 hidden z-[70] flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-[#31694E] to-[#4a9b6f] text-white p-4 sm:p-6 flex justify-between items-center">
            <h3 class="text-lg sm:text-2xl font-bold" id="docViewerTitle">Lihat Dokumen</h3>
            <button type="button" id="closeDocViewer" class="text-white hover:bg-white/20 p-2 rounded-lg transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Modal Content -->
        <div class="flex-1 overflow-y-auto p-4 sm:p-6 bg-slate-50 flex items-center justify-center">
            <img id="docImage" src="" alt="Document" class="max-w-full max-h-full object-contain">
        </div>

        <!-- Modal Footer -->
        <div class="bg-slate-100 border-t-2 border-slate-200 p-4 sm:p-6 flex justify-end">
            <button type="button" id="closeDocViewerBtn" 
                class="px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all bg-slate-300 hover:bg-slate-400 text-slate-800 text-sm sm:text-base">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Edit Modal dengan Tab System -->
<div id="editModal" class="fixed inset-0 bg-black/50 hidden z-50 overflow-y-auto p-4 sm:p-6">
    <div class="flex items-start justify-center min-h-screen py-6 sm:py-10">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[85vh] overflow-hidden flex flex-col">
            
            <!-- Modal Header -->
            <div class="sticky top-0 bg-purple-600 text-white p-4 sm:p-6 shadow-lg z-40">
                <div class="flex justify-between items-center gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/20 flex-shrink-0 flex items-center justify-center">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <div class="truncate">
                            <h3 class="text-lg sm:text-2xl font-bold truncate" id="editStudentName">Edit Siswa</h3>
                            <p class="text-white/70 text-[10px] sm:text-xs tracking-wider uppercase" id="editStudentReg">-</p>
                        </div>
                    </div>
                    <button type="button" id="closeEditModal" class="text-white/80 hover:text-white hover:bg-white/20 p-2 rounded-lg transition-all flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            
                <div class="h-1 bg-white/10 rounded-full overflow-hidden mt-4">
                    <div id="editProgressBar" class="h-full bg-gradient-to-r from-pink-400 to-purple-400 transition-all duration-500 ease-out" style="width: 10%"></div>
                </div>
            </div>
            
            <div class="bg-white border-b border-slate-200 px-4 sm:px-8 py-3 sm:py-4 sticky top-[88px] sm:top-[104px] z-30 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2 bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200">
                            <span class="flex items-center justify-center w-5 h-5 rounded-full bg-purple-600 text-white text-[10px] font-bold" id="editCurrentPage">1</span>
                            <span class="text-[11px] sm:text-sm text-slate-600 font-medium">
                                Bagian <span id="editPageTitle" class="text-purple-600 ml-1">Data Pribadi</span>
                            </span>
                        </div>
                        <span class="hidden xs:block text-xs text-slate-400">/ <span id="editTotalPages">9</span></span>
                    </div>
                    
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <button type="button" id="editPrevBtn" 
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-white border border-slate-300 hover:border-purple-600 hover:text-purple-600 text-slate-700 transition-all text-xs font-bold disabled:opacity-30">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            <span>Prev</span>
                        </button>
                        <button type="button" id="editNextBtn" 
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-purple-600 hover:bg-purple-700 text-white transition-all text-xs font-bold shadow-sm shadow-purple-200 disabled:opacity-30">
                            <span>Next</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1 overflow-y-auto bg-gradient-to-b from-slate-50 to-white">
                <form id="editForm" class="p-6 sm:p-8">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div id="editTabContent">
                        <!-- Content akan di-generate oleh JavaScript -->
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="sticky bottom-0 bg-white border-t border-slate-200 p-4 sm:p-6 flex flex-col sm:flex-row gap-3 justify-end">
                <button type="button" id="closeEditModalBtn" 
                    class="px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all duration-200 bg-slate-300 hover:bg-slate-400 text-slate-800 text-sm sm:text-base order-2 sm:order-1">
                    Batal
                </button>
                <button type="submit" form="editForm"
                    class="px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all duration-200 bg-purple-600 hover:bg-purple-700 text-white text-sm sm:text-base flex items-center justify-center gap-2 order-1 sm:order-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const paginationState = {};
const modal = document.getElementById('detailModal');
const closeModal = document.getElementById('closeModal');
const confirmDeleteModal = document.getElementById('confirmDeleteModal');
const documentViewerModal = document.getElementById('documentViewerModal');
const deleteBtn = document.getElementById('deleteBtn');
const closeModalBtn = document.getElementById('closeModalBtn');
const confirmCancelBtn = document.getElementById('confirmCancelBtn');
const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
const closeDocViewer = document.getElementById('closeDocViewer');
const closeDocViewerBtn = document.getElementById('closeDocViewerBtn');
let currentStudentData = null;
let currentDetailPage = 0;
const editModal = document.getElementById('editModal');
const closeEditModal = document.getElementById('closeEditModal');
const closeEditModalBtn = document.getElementById('closeEditModalBtn');
const editForm = document.getElementById('editForm');
let currentEditPage = 0;
let currentEditStudentId = null;
let currentEditStudentData = null;

// ========================================
// SEARCH FUNCTIONALITY
// ========================================
const studentSearchInput = document.getElementById('studentSearchInput');
const clearSearchBtn = document.getElementById('clearSearchBtn');
const searchResultCount = document.getElementById('searchResultCount');
const searchCount = document.getElementById('searchCount');
let allStudentRows = [];
let searchActive = false;

function collectAllStudentRows() {
    const allRows = document.querySelectorAll('tbody tr');
    allStudentRows = Array.from(allRows).map(row => {
        const cells = row.querySelectorAll('td');
        return {
            element: row,
            id: cells[0]?.textContent.trim() || '',
            registrationNumber: cells[1]?.textContent.trim() || '',
            nama: cells[2]?.textContent.trim().toLowerCase() || '',
            jk: cells[3]?.textContent.trim() || '',
            nisn: cells[4]?.textContent.trim() || '',
            sekolahAsal: cells[5]?.textContent.trim().toLowerCase() || '',
            tanggalLahir: cells[6]?.textContent.trim() || '',
        };
    });
}

function performSearch(searchTerm) {
    if (allStudentRows.length === 0) return;
    searchActive = true;
    let matchCount = 0;
    
    // 1. Semua row di-hide dulu
    allStudentRows.forEach(row => {
        row.element.style.display = 'none';
    });
    
    // 2. Hide semua tabel lembaga dulu
    const allLembagaTables = document.querySelectorAll('[class*="lembaga-table-"]');
    allLembagaTables.forEach(table => {
        table.closest('.bg-white.shadow-lg').style.display = 'none';
    });
    
    // 3. Cari dan tampilkan row yang match
    let matchedTables = new Set(); // Catat table mana aja yang ada hasil
    
    allStudentRows.forEach(row => {
        const isMatch = 
            row.nama.includes(searchTerm) ||
            row.registrationNumber.toLowerCase().includes(searchTerm) ||
            row.nisn.includes(searchTerm) ||
            row.sekolahAsal.includes(searchTerm) ||
            row.id.includes(searchTerm);
        
        if (isMatch) {
            row.element.style.display = 'table-row';
            row.element.classList.add('animate-fadeIn');
            
            // Catat table ini supaya ditampilkan nanti
            const table = row.element.closest('[class*="lembaga-table-"]');
            if (table) {
                matchedTables.add(table);
            }
            
            matchCount++;
        }
    });
    
    // 4. Tampilkan hanya table yang punya hasil
    matchedTables.forEach(table => {
        table.closest('.bg-white.shadow-lg').style.display = 'block';
    });
    
    searchCount.textContent = matchCount;
    searchResultCount.classList.remove('hidden');
    
    if (matchCount === 0) {
        showNoResultsMessage();
    } else {
        removeNoResultsMessage();
    }
}

function clearSearch() {
    studentSearchInput.value = '';
    clearSearchBtn.style.display = 'none';
    searchResultCount.classList.add('hidden');
    searchActive = false;
    
    // Tampilkan semua rows
    allStudentRows.forEach(row => {
        row.element.style.display = 'table-row';
    });
    
    // Tampilkan semua tabel lembaga kembali
    const allLembagaTables = document.querySelectorAll('[class*="lembaga-table-"]');
    allLembagaTables.forEach(table => {
        table.closest('.bg-white.shadow-lg').style.display = 'block';
    });
    
    removeNoResultsMessage();
}

function showNoResultsMessage() {
    if (document.getElementById('noResultsMessage')) return;
    
    const message = document.createElement('div');
    message.id = 'noResultsMessage';
    message.className = 'bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded mt-4 mb-12 text-yellow-800';
    message.innerHTML = `
        <div class="flex items-center gap-3">
            <div>
                <p class="font-semibold">Tidak ada hasil pencarian</p>
                <p class="text-sm opacity-75">Coba gunakan kata kunci yang berbeda</p>
            </div>
        </div>
    `;
    
    // Ambil element input search, naik ke parent div filternya
    const searchInput = document.getElementById('studentSearchInput');
    const filterDiv = searchInput.closest('[class*="rounded-xl shadow-lg"]');
    
    if (filterDiv) {
        filterDiv.parentNode.insertBefore(message, filterDiv.nextSibling);
    }
}

function removeNoResultsMessage() {
    const message = document.getElementById('noResultsMessage');
    if (message) message.remove();
}

function getLembagaOptions(jenjang) {
    const jenjangUpper = String(jenjang).toUpperCase();
    
    if (jenjangUpper.includes('SMP')) {
        return ["SMP Mamba'ul Ma'arif", "MTs Mamba'ul Ma'arif", "MTsN 4 Jombang"];
    } else if (jenjangUpper.includes('SMA')) {
        return ["MA Mu'alimin Mu'alimat Mamba'ul Ma'arif", "SMK Bisri Syansuri", "MAN 4 Jombang"];
    } else if (jenjangUpper.includes('SD')) {
        return ["MI Mamba'ul Ma'arif"];
    }
    
    return [];
}

// Edit Pages
const EDIT_PAGES = [
    {
        title: 'Data Pribadi',
        fields: [
            { label: 'Nama Lengkap', key: 'nama', type: 'text' },
            { label: 'Jenis Kelamin', key: 'jenis_kelamin', type: 'select', options: ['Laki-laki', 'Perempuan'] },
            { label: 'NISN', key: 'nisn', type: 'text' },
            { label: 'NIK', key: 'nik', type: 'text' },
            { label: 'No KK', key: 'no_kk', type: 'text' },
            { label: 'Agama', key: 'agama', type: 'select', options: ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha'] },
            { label: 'Tempat Lahir', key: 'tempat_lahir', type: 'text' },
            { label: 'Tanggal Lahir', key: 'tanggal_lahir', type: 'date' },
            { label: 'Hobi', key: 'hobi', type: 'text' },
            { label: 'Cita-cita', key: 'cita_cita', type: 'text' },
            { label: 'Anak Ke', key: 'anak_ke', type: 'number' },
            { label: 'Jumlah Saudara', key: 'jumlah_saudara', type: 'number' },
            { label: 'Tinggal Dengan', key: 'tinggal_dengan', type: 'select', options: ['Orang Tua', 'Wali'] },
        ]
    },
    {
        title: 'Sekolah Asal',
        fields: [
            { label: 'Sekolah Asal', key: 'sekolah_asal', type: 'text' },
            { label: 'NPSN/NSM', key: 'npsn_nsm', type: 'text' },
            { label: 'Alamat Sekolah Asal', key: 'alamat_sekolah_asal', type: 'textarea' },
            { label: 'Rencana Tinggal', key: 'rencana_tinggal', type: 'text' },
            { label: 'Jarak Tempat Tinggal', key: 'jarak_tempat_tinggal', type: 'text' },
        ]
    },
    {
        title: 'Pilihan Lembaga',
        isDynamic: true  // Tandai bahwa halaman ini dinamis
    },
    {
        title: 'Data Ayah',
        fields: [
            { label: 'Nama Ayah', key: 'nama_ayah', type: 'text' },
            { label: 'NIK Ayah', key: 'nik_ayah', type: 'text' },
            { label: 'Tempat Lahir Ayah', key: 'tempat_lahir_ayah', type: 'text' },
            { label: 'Tanggal Lahir Ayah', key: 'tanggal_lahir_ayah', type: 'date' },
            { label: 'Pendidikan Ayah', key: 'pendidikan_ayah', type: 'select', options: ['SD', 'SMP', 'SMA/SMK', 'Diploma (D1-D4)', 'Sarjana (S1)', 'Magister (S2)', 'Doktoral (S3)', ''] },
            { label: 'Pekerjaan Ayah', key: 'pekerjaan_ayah', type: 'text' },
            { label: 'Penghasilan Ayah', key: 'penghasilan_ayah', type: 'text' },
            { label: 'Status Ayah', key: 'status_ayah', type: 'text' },
            { label: 'HP Ayah', key: 'hp_ayah', type: 'text' },
        ]
    },
    {
        title: 'Data Ibu',
        fields: [
            { label: 'Nama Ibu', key: 'nama_ibu', type: 'text' },
            { label: 'NIK Ibu', key: 'nik_ibu', type: 'text' },
            { label: 'Tempat Lahir Ibu', key: 'tempat_lahir_ibu', type: 'text' },
            { label: 'Tanggal Lahir Ibu', key: 'tanggal_lahir_ibu', type: 'date' },
            { label: 'Pendidikan Ibu', key: 'pendidikan_ibu', type: 'select', options: ['SD', 'SMP', 'SMA/SMK', 'Diploma (D1-D4)', 'Sarjana (S1)', 'Magister (S2)', 'Doktoral (S3)', ''] },
            { label: 'Pekerjaan Ibu', key: 'pekerjaan_ibu', type: 'text' },
            { label: 'Penghasilan Ibu', key: 'penghasilan_ibu', type: 'text' },
            { label: 'Status Ibu', key: 'status_ibu', type: 'text' },
            { label: 'HP Ibu', key: 'hp_ibu', type: 'text' },
        ]
    },
    {
        title: 'Alamat Orang Tua',
        fields: [
            { label: 'Alamat KK', key: 'alamat_kk', type: 'textarea' },
            { label: 'Alamat Sekarang', key: 'alamat_ortu', type: 'textarea' },
            { label: 'Desa', key: 'desa_ortu', type: 'text' },
            { label: 'Kecamatan', key: 'kecamatan_ortu', type: 'text' },
            { label: 'Kabupaten', key: 'kabupaten_ortu', type: 'text' },
            { label: 'Provinsi', key: 'provinsi_ortu', type: 'text' },
            { label: 'Kode Pos', key: 'kode_pos_ortu', type: 'text' },
        ]
    },
    {
        title: 'Data Wali',
        fields: [
            { label: 'Nama Wali', key: 'nama_wali', type: 'text' },
            { label: 'NIK Wali', key: 'nik_wali', type: 'text' },
            { label: 'Tempat Lahir Wali', key: 'tempat_lahir_wali', type: 'text' },
            { label: 'Tanggal Lahir Wali', key: 'tanggal_lahir_wali', type: 'date' },
            { label: 'Pendidikan Wali', key: 'pendidikan_wali', type: 'select', options: ['SD', 'SMP', 'SMA/SMK', 'Diploma (D1-D4)', 'Sarjana (S1)', 'Magister (S2)', 'Doktoral (S3)', ''] },
            { label: 'Pekerjaan Wali', key: 'pekerjaan_wali', type: 'text' },
            { label: 'Penghasilan Wali', key: 'penghasilan_wali', type: 'text' },
            { label: 'HP Wali', key: 'hp_wali', type: 'text' },
            { label: 'Alamat Wali', key: 'alamat_wali', type: 'textarea' },
            { label: 'Desa Wali', key: 'desa_wali', type: 'text' },
            { label: 'Kecamatan Wali', key: 'kecamatan_wali', type: 'text' },
            { label: 'Kabupaten Wali', key: 'kabupaten_wali', type: 'text' },
            { label: 'Provinsi Wali', key: 'provinsi_wali', type: 'text' },
            { label: 'Kode Pos Wali', key: 'kode_pos_wali', type: 'text' },
        ]
    }
];

document.getElementById('editPrevBtn').addEventListener('click', prevEditPage);
document.getElementById('editNextBtn').addEventListener('click', nextEditPage);
closeEditModal.addEventListener('click', () => editModal.classList.add('hidden'));
closeEditModalBtn.addEventListener('click', () => editModal.classList.add('hidden'));
editModal.addEventListener('click', (e) => { if (e.target === editModal) editModal.classList.add('hidden'); });
editForm.addEventListener('submit', (e) => { e.preventDefault(); submitEditForm(); });

function nextEditPage() {
    if (currentEditPage < EDIT_PAGES.length - 1) {
        currentEditPage++;
        renderEditPageContent();
    }
}

function prevEditPage() {
    if (currentEditPage > 0) {
        currentEditPage--;
        renderEditPageContent();
    }
}

function renderEditPageContent() {
    const tabContent = document.getElementById('editTabContent');
    const page = EDIT_PAGES[currentEditPage];
    document.getElementById('editCurrentPage').textContent = currentEditPage + 1;
    document.getElementById('editTotalPages').textContent = EDIT_PAGES.length;
    document.getElementById('editPageTitle').textContent = page.title;
    document.getElementById('editProgressBar').style.width = ((currentEditPage + 1) / EDIT_PAGES.length) * 100 + '%';
    document.getElementById('editPrevBtn').disabled = currentEditPage === 0;
    document.getElementById('editNextBtn').disabled = currentEditPage === EDIT_PAGES.length - 1;

    if (page.isDynamic && page.title === 'Pilihan Lembaga') {
        renderDynamicLembagaPage(tabContent);
    } else {
        let html = `<div class="animate-fadeIn space-y-6"><div class="flex items-center gap-3 pb-2 border-b border-slate-100"><div class="w-8 h-8 rounded-lg bg-purple-600 flex items-center justify-center text-white font-bold text-sm">${currentEditPage + 1}</div><h4 class="text-lg font-bold text-slate-800">${page.title}</h4></div><div class="grid grid-cols-1 md:grid-cols-2 gap-6">`;

        page.fields.forEach((field, index) => {
            const value = getFieldValue(field.key) || '';
            let input = '';
            if (field.type === 'select') {
                input = `<select name="${field.key}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition"><option value="">-- Pilih --</option>${field.options.map(opt => `<option value="${opt}" ${value === opt ? 'selected' : ''}>${opt || '-- Kosong --'}</option>`).join('')}</select>`;
            } else if (field.type === 'textarea') {
                input = `<textarea name="${field.key}" rows="2" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">${value}</textarea>`;
            } else {
                input = `<input type="${field.type}" name="${field.key}" value="${value}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">`;
            }
            html += `<div style="animation: slideUp 0.3s ease-out forwards; animation-delay: ${index * 40}ms; opacity: 0;"><label class="block text-sm font-semibold text-slate-700 mb-2">${field.label}</label>${input}</div>`;
        });
        html += `</div></div>`;
        tabContent.innerHTML = html;
    }
}

function renderDynamicLembagaPage(container) {
    const jenjang = currentEditStudentData?.jenjang || 'SD';
    const lembagas = getLembagaOptions(jenjang);
    
    const pilihan1 = getFieldValue('pilihan_1') || '';
    const pilihan2 = getFieldValue('pilihan_2') || '';
    const jalur = getFieldValue('jalur') || '';
    const sumberInformasi = getFieldValue('sumber_informasi') || '';
    
    let html = `
        <div class="animate-fadeIn space-y-6">
            <div class="flex items-center gap-3 pb-2 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-purple-600 flex items-center justify-center text-white font-bold text-sm">
                    ${currentEditPage + 1}
                </div>
                <h4 class="text-lg font-bold text-slate-800">Pilihan Lembaga</h4>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Pilihan Prioritas 1 -->
                <div style="animation: slideUp 0.3s ease-out forwards; animation-delay: 0ms; opacity: 0;">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Pilihan Prioritas 1</label>
                    <select name="pilihan_1" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">
                        <option value="">-- Pilih Lembaga --</option>
                        ${lembagas.map(lembaga => `<option value="${lembaga}" ${pilihan1 === lembaga ? 'selected' : ''}>${lembaga}</option>`).join('')}
                    </select>
                </div>

                <!-- Pilihan Prioritas 2 -->
                <div style="animation: slideUp 0.3s ease-out forwards; animation-delay: 40ms; opacity: 0;">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Pilihan Prioritas 2</label>
                    <select name="pilihan_2" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">
                        <option value="">-- Pilih Lembaga --</option>
                        ${lembagas.map(lembaga => `<option value="${lembaga}" ${pilihan2 === lembaga ? 'selected' : ''}>${lembaga}</option>`).join('')}
                    </select>
                </div>

                ${jenjang === 'SMA' ? `
                <!-- Jalur (hanya untuk SMA) -->
                <div style="animation: slideUp 0.3s ease-out forwards; animation-delay: 80ms; opacity: 0;">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Jalur Pendaftaran</label>
                    <select name="jalur" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">
                        <option value="">-- Pilih Jalur --</option>
                        <option value="regular" ${jalur === 'regular' ? 'selected' : ''}>Jalur Regular</option>
                        <option value="prestasi" ${jalur === 'prestasi' ? 'selected' : ''}>Jalur Prestasi</option>
                    </select>
                </div>
                ` : ''}

                <!-- Sumber Informasi -->
                <div style="animation: slideUp 0.3s ease-out forwards; animation-delay: 120ms; opacity: 0;">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Sumber Informasi</label>
                    <select name="sumber_informasi" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition" id="sumberInformasiEdit">
                        <option value="">-- Pilih Sumber --</option>
                        <option value="Keluarga/Tetangga" ${sumberInformasi === 'Keluarga/Tetangga' ? 'selected' : ''}>Keluarga / Tetangga</option>
                        <option value="Alumni" ${sumberInformasi === 'Alumni' ? 'selected' : ''}>Alumni</option>
                        <option value="Media Sosial" ${sumberInformasi === 'Media Sosial' ? 'selected' : ''}>Media Sosial</option>
                        <option value="Lainnya" ${sumberInformasi === 'Lainnya' ? 'selected' : ''}>Lainnya</option>
                    </select>
                </div>

                <!-- Informasi Lainnya -->
                <div id="informasiLainnyaContainerEdit" style="animation: slideUp 0.3s ease-out forwards; animation-delay: 160ms; opacity: 0; display: ${sumberInformasi === 'Lainnya' ? 'block' : 'none'};">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Informasi Lainnya</label>
                    <input type="text" name="informasi_lainnya" value="${getFieldValue('informasi_lainnya') || ''}" placeholder="Tuliskan sumber informasi Anda" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">
                </div>
            </div>
        </div>
    `;

    container.innerHTML = html;

    // Tambah event listener untuk toggle informasi lainnya
    const sumberSelect = container.querySelector('#sumberInformasiEdit');
    if (sumberSelect) {
        sumberSelect.addEventListener('change', function() {
            const informasiContainer = container.querySelector('#informasiLainnyaContainerEdit');
            if (informasiContainer) {
                informasiContainer.style.display = this.value === 'Lainnya' ? 'block' : 'none';
            }
        });
    }
}

function getFieldValue(key) {
    const mapping = {
        'alamat_ortu': 'alamat', 'desa_ortu': 'desa', 'kecamatan_ortu': 'kecamatan', 'kabupaten_ortu': 'kabupaten',
        'provinsi_ortu': 'provinsi', 'kode_pos_ortu': 'kode_pos', 'alamat_wali': 'alamat_wali', 'desa_wali': 'desa_wali',
        'kecamatan_wali': 'kecamatan_wali', 'kabupaten_wali': 'kabupaten_wali', 'provinsi_wali': 'provinsi_wali', 'kode_pos_wali': 'kode_pos_wali',
    };
    if (currentEditStudentData) {
        const actualKey = mapping[key] || key;
        return currentEditStudentData[actualKey] && currentEditStudentData[actualKey] !== '-' ? currentEditStudentData[actualKey] : '';
    }
    return '';
}

function openEditModal(studentId, studentData) {
    currentEditStudentId = studentId;
    currentEditStudentData = studentData;
    currentEditPage = 0;
    editModal.classList.remove('hidden');
    document.getElementById('editStudentName').textContent = studentData.nama;
    document.getElementById('editStudentReg').textContent = `Reg: ${studentData.registration_number}`;
    editForm.reset();
    renderEditPageContent();
}

function submitEditForm() {
    const formData = new FormData(editForm);
    const data = Object.fromEntries(formData);
    fetch(`/admin/siswa/${currentEditStudentId}`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        showSuccessNotification('Data berhasil diperbarui!');
        editModal.classList.add('hidden');
        setTimeout(() => location.reload(), 1500);
    })
    .catch(error => {
        showErrorNotification('Gagal menyimpan data: ' + error.message);
    });
}

// Detail Pages
const DETAIL_PAGES = [
    { title: 'Data Pribadi', fields: [
        { label: 'No Registrasi', key: 'registration_number' }, { label: 'Jenjang', key: 'jenjang' }, { label: 'Nama Lengkap', key: 'nama' }, { label: 'No KK', key: 'no_kk' }, { label: 'NIK', key: 'nik' }, { label: 'NISN', key: 'nisn' }, { label: 'Tempat Lahir', key: 'tempat_lahir' }, { label: 'Tanggal Lahir', key: 'tanggal_lahir' }, { label: 'Jenis Kelamin', key: 'jenis_kelamin' }, { label: 'Agama', key: 'agama' }, { label: 'Hobi', key: 'hobi' }, { label: 'Cita-cita', key: 'cita_cita' }, { label: 'Anak Ke', key: 'anak_ke' }, { label: 'Jumlah Saudara', key: 'jumlah_saudara' }, { label: 'Tinggal Dengan', key: 'tinggal_dengan' },
    ]},
    { title: 'Pilihan Lembaga', fields: [
        { label: 'Pilihan Prioritas 1', key: 'pilihan_1' }, { label: 'Pilihan Prioritas 2', key: 'pilihan_2' }, { label: 'Jalur Pendaftaran', key: 'jalur', conditional: true },
    ], isChoice: true },
    { title: 'Rencana Tempat Tinggal', fields: [
        { label: 'Rencana Tinggal', key: 'rencana_tinggal' }, { label: 'Jarak Tempat Tinggal', key: 'jarak_tempat_tinggal' },
    ]},
    { title: 'Sekolah Asal', fields: [
        { label: 'Sekolah Asal', key: 'sekolah_asal' }, { label: 'NPSN/NSM', key: 'npsn_nsm' }, { label: 'Alamat Sekolah Asal', key: 'alamat_sekolah_asal' },
    ]},
    { title: 'Data Ayah', fields: [
        { label: 'Nama Ayah', key: 'nama_ayah' }, { label: 'NIK Ayah', key: 'nik_ayah' }, { label: 'Tempat Lahir Ayah', key: 'tempat_lahir_ayah' }, { label: 'Tanggal Lahir Ayah', key: 'tanggal_lahir_ayah' }, { label: 'Pendidikan Terakhir Ayah', key: 'pendidikan_ayah' }, { label: 'Status Ayah', key: 'status_ayah' }, { label: 'Pekerjaan Ayah', key: 'pekerjaan_ayah' }, { label: 'Penghasilan Ayah', key: 'penghasilan_ayah' }, { label: 'HP Ayah', key: 'hp_ayah' },
    ]},
    { title: 'Data Ibu', fields: [
        { label: 'Nama Ibu', key: 'nama_ibu' }, { label: 'NIK Ibu', key: 'nik_ibu' }, { label: 'Tempat Lahir Ibu', key: 'tempat_lahir_ibu' }, { label: 'Tanggal Lahir Ibu', key: 'tanggal_lahir_ibu' }, { label: 'Pendidikan Terakhir Ibu', key: 'pendidikan_ibu' }, { label: 'Status Ibu', key: 'status_ibu' }, { label: 'Pekerjaan Ibu', key: 'pekerjaan_ibu' }, { label: 'Penghasilan Ibu', key: 'penghasilan_ibu' }, { label: 'HP Ibu', key: 'hp_ibu' },
    ]},
    { title: 'Alamat Orang Tua', fields: [
        { label: 'Alamat KK', key: 'alamat_kk' }, { label: 'Alamat', key: 'alamat' }, { label: 'Desa', key: 'desa' }, { label: 'Kecamatan', key: 'kecamatan' }, { label: 'Kabupaten', key: 'kabupaten' }, { label: 'Provinsi', key: 'provinsi' }, { label: 'Kode Pos', key: 'kode_pos' },
    ]},
    { title: 'Data Wali', fields: [
        { label: 'Nama Wali', key: 'nama_wali' }, { label: 'NIK Wali', key: 'nik_wali' }, { label: 'Tempat Lahir Wali', key: 'tempat_lahir_wali' }, { label: 'Tanggal Lahir Wali', key: 'tanggal_lahir_wali' }, { label: 'Pendidikan Wali', key: 'pendidikan_wali' }, { label: 'Pekerjaan Wali', key: 'pekerjaan_wali' }, { label: 'Penghasilan Wali', key: 'penghasilan_wali' }, { label: 'HP Wali', key: 'hp_wali' },
    ]},
    { title: 'Dokumen', isDocument: true }
];

function nextDetailPage() {
    if (currentDetailPage < DETAIL_PAGES.length - 1) {
        currentDetailPage++;
        renderDetailPageContent();
    }
}

function prevDetailPage() {
    if (currentDetailPage > 0) {
        currentDetailPage--;
        renderDetailPageContent();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    collectAllStudentRows();
    
    if (studentSearchInput) {
        studentSearchInput.addEventListener('input', function() {
            const searchTerm = this.value.trim().toLowerCase();
            if (searchTerm.length === 0) {
                clearSearch();
                return;
            }
            performSearch(searchTerm);
            clearSearchBtn.style.display = searchTerm.length > 0 ? 'block' : 'none';
        });
    }
    
    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', clearSearch);
    }
    
    document.getElementById('detailNextBtn').addEventListener('click', nextDetailPage);
    document.getElementById('detailPrevBtn').addEventListener('click', prevDetailPage);
    
    document.querySelectorAll('[data-lembaga][data-total]').forEach(element => {
        const lembaga = element.dataset.lembaga;
        const totalStudents = parseInt(element.dataset.total);
        if (!paginationState[lembaga]) {
            paginationState[lembaga] = {
                currentPage: 1,
                itemsPerPage: 5,
                totalStudents: totalStudents,
                totalPages: Math.ceil(totalStudents / 5)
            };
        }
    });

    document.querySelectorAll('.pagination-prev-btn').forEach(btn => {
        btn.addEventListener('click', function() { prevPage(this.dataset.lembaga); });
    });

    document.querySelectorAll('.pagination-next-btn').forEach(btn => {
        btn.addEventListener('click', function() { nextPage(this.dataset.lembaga); });
    });

    document.querySelectorAll('.pagination-page-btn').forEach(btn => {
        btn.addEventListener('click', function() { goToPage(this.dataset.lembaga, parseInt(this.dataset.page)); });
    });

    Object.keys(paginationState).forEach(lembaga => { showPage(lembaga, 1); });

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() { filterJenjang(this); });
    });

    document.querySelector('.filter-all').click();

    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', function() {
            const studentId = this.dataset.studentId;
            const lembaga = this.dataset.lembaga;
            fetchStudentDetail(studentId, lembaga);
        });
    });

    closeModal.addEventListener('click', () => modal.classList.add('hidden'));
    closeModalBtn.addEventListener('click', () => modal.classList.add('hidden'));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.add('hidden'); });

    if (deleteBtn) {
       deleteBtn.addEventListener('click', function() {
           if (currentStudentData) openConfirmDeleteModal(currentStudentData);
       });
   }

    confirmCancelBtn.addEventListener('click', () => confirmDeleteModal.classList.add('hidden'));
    confirmDeleteBtn.addEventListener('click', performDelete);

    closeDocViewer.addEventListener('click', () => documentViewerModal.classList.add('hidden'));
    closeDocViewerBtn.addEventListener('click', () => documentViewerModal.classList.add('hidden'));
    documentViewerModal.addEventListener('click', (e) => { if (e.target === documentViewerModal) documentViewerModal.classList.add('hidden'); });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            modal.classList.add('hidden');
            confirmDeleteModal.classList.add('hidden');
            documentViewerModal.classList.add('hidden');
        }
    });
});

function filterJenjang(btn) {
    const filter = btn.dataset.filter;
    
    document.querySelectorAll('.filter-btn').forEach(b => {
        b.classList.remove('bg-[#31694E]', 'text-white', 'shadow-md');
        b.classList.add('bg-slate-200', 'text-slate-700', 'hover:bg-slate-300');
    });
    
    btn.classList.remove('bg-slate-200', 'text-slate-700', 'hover:bg-slate-300');
    btn.classList.add('bg-[#31694E]', 'text-white', 'shadow-md');

    document.querySelectorAll('.jenjang-section').forEach(section => {
        if (filter === 'all') {
            section.style.display = 'block';
        } else {
            section.style.display = section.dataset.jenjang === filter ? 'block' : 'none';
        }
    });

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showPage(lembaga, page) {
    const state = paginationState[lembaga];
    if (!state) return;

    const itemsPerPage = 5;
    const tbody = document.querySelector(`.lembaga-table-${lembaga}`);
    
    if (!tbody) return;

    const allRows = Array.from(tbody.querySelectorAll('tr'));
    const totalPages = Math.ceil(allRows.length / itemsPerPage);

    if (page < 1 || page > totalPages) return;

    allRows.forEach(row => row.style.display = 'none');

    const startIdx = (page - 1) * itemsPerPage;
    const endIdx = startIdx + itemsPerPage;
    
    for (let i = startIdx; i < endIdx && i < allRows.length; i++) {
        allRows[i].style.display = 'table-row';
    }

    const currentDisplay = `${startIdx + 1}-${Math.min(endIdx, allRows.length)}`;
    const currentSpan = document.querySelector(`.pagination-current-${lembaga}`);
    if (currentSpan) {
        currentSpan.textContent = currentDisplay;
    }

    document.querySelectorAll('.pagination-page-btn').forEach(btn => {
        if (btn.dataset.lembaga === lembaga) {
            const btnPage = parseInt(btn.dataset.page);
            if (btnPage === page) {
                btn.classList.remove('border-slate-300', 'hover:bg-slate-100');
                btn.classList.add('bg-[#31694E]', 'text-white', 'border-[#31694E]');
            } else {
                btn.classList.remove('bg-[#31694E]', 'text-white', 'border-[#31694E]');
                btn.classList.add('border-slate-300', 'hover:bg-slate-100');
            }
        }
    });

    const prevBtn = document.querySelector(`.pagination-prev-btn[data-lembaga="${lembaga}"]`);
    const nextBtn = document.querySelector(`.pagination-next-btn[data-lembaga="${lembaga}"]`);
    
    if (prevBtn) prevBtn.disabled = page === 1;
    if (nextBtn) nextBtn.disabled = page === totalPages;

    state.currentPage = page;
}

function nextPage(lembaga) {
    const state = paginationState[lembaga];
    if (!state) return;

    const tbody = document.querySelector(`.lembaga-table-${lembaga}`);
    if (!tbody) return;

    const allRows = Array.from(tbody.querySelectorAll('tr'));
    const totalPages = Math.ceil(allRows.length / 5);

    if (state.currentPage < totalPages) {
        showPage(lembaga, state.currentPage + 1);
    }
}

function prevPage(lembaga) {
    const state = paginationState[lembaga];
    if (!state) return;

    if (state.currentPage > 1) {
        showPage(lembaga, state.currentPage - 1);
    }
}

function goToPage(lembaga, page) {
    showPage(lembaga, page);
}

function openDetailModal(data, studentId, lembaga) {
    currentStudentData = { data, studentId, lembaga };
    currentDetailPage = 0;
    
    modal.classList.remove('hidden');
    document.getElementById('detailStudentName').textContent = data.nama;
    document.getElementById('detailStudentReg').textContent = `Reg: ${data.registration_number}`;
    
    // FIX: Kedua line dalam if statement
    if (deleteBtn) {
        deleteBtn.dataset.studentId = studentId;
        deleteBtn.dataset.lembaga = lembaga;
    }

    renderDetailPageContent();
}

function openConfirmDeleteModal(studentInfo) {
    document.getElementById('confirmStudentName').textContent = studentInfo.data.nama;
    document.getElementById('confirmLembaga').textContent = studentInfo.lembaga;
    confirmDeleteModal.classList.remove('hidden');
}

function performDelete() {
    if (!deleteBtn) return; 
    const studentId = deleteBtn.dataset.studentId;
    const lembaga = deleteBtn.dataset.lembaga;

    console.log('Delete triggered:', { studentId, lembaga });

    // Disable button dan tampilkan loading
    confirmDeleteBtn.disabled = true;
    const originalText = confirmDeleteBtn.innerHTML;
    confirmDeleteBtn.innerHTML = '<span class="animate-spin">⟳</span> Menghapus...';

    const url = new URL(window.location.origin + '/admin/api/student/delete-from-school');
    console.log('Fetching URL:', url.toString());
    
    // Ambil CSRF token dari meta tag
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    console.log('CSRF Token:', token ? 'Ada' : 'Tidak ada');

    fetch(url.toString(), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token || ''
        },
        body: JSON.stringify({
            student_id: studentId,
            lembaga: lembaga
        })
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers.get('content-type'));
        
        if (response.status === 419) {
            throw new Error('CSRF Token expired atau tidak valid. Silakan refresh halaman dan coba lagi.');
        }

        if (response.status === 404) {
            throw new Error('Route tidak ditemukan (404). Pastikan route sudah terdaftar di routes/web.php');
        }

        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            return response.text().then(text => {
                console.error('Response bukan JSON:', text);
                throw new Error('Server mengembalikan respons yang bukan JSON');
            });
        }
        return response.json().then(json => ({ ok: response.ok, data: json }));
    })
    .then(({ ok, data }) => {
        console.log('Response data:', { ok, data });
        confirmDeleteBtn.disabled = false;
        confirmDeleteBtn.innerHTML = originalText;

        if (!ok) {
            console.error('Response error:', data);
            showErrorNotification(data.error || data.message || 'Terjadi kesalahan saat menghapus data');
            return;
        }

        if (data.success) {
            showSuccessNotification(data.message);
            confirmDeleteModal.classList.add('hidden');
            modal.classList.add('hidden');
            
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showErrorNotification(data.error || 'Terjadi kesalahan saat menghapus data');
            confirmDeleteBtn.disabled = false;
        }
    })
    .catch(error => {
        confirmDeleteBtn.disabled = false;
        confirmDeleteBtn.innerHTML = originalText;
        console.error('Fetch error:', error);
        showErrorNotification('Terjadi kesalahan: ' + error.message);
    });
}

function showSuccessNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-[70] animate-in';
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function showErrorNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-[70]';
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 4000);
}

function renderDetailPageContent() {
    const tabContent = document.getElementById('tabContent');
    const page = DETAIL_PAGES[currentDetailPage];
    // Update UI Elements
    document.getElementById('detailCurrentPage').textContent = currentDetailPage + 1;
    document.getElementById('detailTotalPages').textContent = DETAIL_PAGES.length;
    document.getElementById('detailPageTitle').textContent = page.title;
    // Progress Bar Smooth Animation
    const progressPercentage = ((currentDetailPage + 1) / DETAIL_PAGES.length) * 100;
    document.getElementById('detailProgressBar').style.width = progressPercentage + '%';
    // Button States
    const prevBtn = document.getElementById('detailPrevBtn');
    const nextBtn = document.getElementById('detailNextBtn');
    prevBtn.disabled = currentDetailPage === 0;
    nextBtn.disabled = currentDetailPage === DETAIL_PAGES.length - 1;
    if (page.isDocument) {
        renderDocumentTab(tabContent);
    } else if (page.isChoice) {
        renderChoiceTab(tabContent, page);
    } else {
        // Grid responsive: 1 kolom di HP, 2 kolom di Tablet/Desktop
        let html = `
            <div class="animate-fadeIn space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-[#31694E] flex items-center justify-center text-[#31694E] font-bold text-sm text-white">
                        ${currentDetailPage + 1}
                    </div>
                    <h4 class="text-lg font-bold text-slate-800">${page.title}</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
        `;
        
        const totalFields = page.fields.length;
        const isOddTotal = totalFields % 2 !== 0;
        
        page.fields.forEach((field, index) => {
            const value = currentStudentData.data[field.key] || '-';
            const isLastField = index === totalFields - 1;
            const isLastFieldOdd = isOddTotal && isLastField;
            
            // Jika field terakhir dan total ganjil, span 2 kolom
            const colSpanClass = isLastFieldOdd ? 'md:col-span-2' : '';
            
            html += `
                <div class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition-all duration-200 ${colSpanClass}" 
                     style="animation: slideUp 0.3s ease-out forwards; animation-delay: ${index * 40}ms; opacity: 0;">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                        ${field.label}
                    </label>
                    <p class="text-sm sm:text-base text-slate-700 font-medium break-words leading-relaxed">
                        ${value}
                    </p>
                </div>
            `;
        });
        html += `
                </div>
            </div>
        `;
        tabContent.innerHTML = html;
    }
}

function renderChoiceTab(container, page) {
    const data = currentStudentData.data;
    
    let html = `
        <div class="animate-fadeIn space-y-6">
            <div class="flex items-center gap-3 pb-2 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-[#31694E] flex items-center justify-center text-white font-bold text-sm">
                    ${currentDetailPage + 1}
                </div>
                <h4 class="text-lg font-bold text-slate-800">${page.title}</h4>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                <!-- Pilihan Prioritas 1 -->
                <div class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition-all duration-200" 
                     style="animation: slideUp 0.3s ease-out forwards; animation-delay: 0ms; opacity: 0;">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                        Pilihan Prioritas 1
                    </label>
                    <p class="text-sm sm:text-base text-slate-700 font-medium break-words leading-relaxed">
                        ${data.pilihan_1 || '-'}
                    </p>
                </div>

                <!-- Pilihan Prioritas 2 -->
                <div class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition-all duration-200" 
                     style="animation: slideUp 0.3s ease-out forwards; animation-delay: 40ms; opacity: 0;">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                        Pilihan Prioritas 2
                    </label>
                    <p class="text-sm sm:text-base text-slate-700 font-medium break-words leading-relaxed">
                        ${data.pilihan_2 || '-'}
                    </p>
                </div>
    `;

    // Tampilkan Jalur hanya jika memilih MAN atau ada data jalur
    if (data.jalur || (data.pilihan_1 && data.pilihan_1.includes('MAN')) || (data.pilihan_2 && data.pilihan_2.includes('MAN'))) {
        html += `
                <!-- Jalur Pendaftaran -->
                <div class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition-all duration-200 md:col-span-2" 
                     style="animation: slideUp 0.3s ease-out forwards; animation-delay: 80ms; opacity: 0;">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                        Jalur Pendaftaran
                    </label>
                    <p class="text-sm sm:text-base text-slate-700 font-medium break-words leading-relaxed capitalize">
                        ${data.jalur ? (data.jalur === 'regular' ? 'Jalur Regular' : 'Jalur Prestasi') : '-'}
                    </p>
                </div>
        `;
    }

    html += `
            </div>
        </div>
    `;
    
    container.innerHTML = html;
}

function renderDocumentTab(container) {
    if (!currentStudentData.data.documents || currentStudentData.data.documents.length === 0) {
        container.innerHTML = `
            <div class="flex flex-col items-center justify-center py-12 text-center">
                <svg class="w-16 h-16 text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-slate-600 text-sm sm:text-base">Tidak ada dokumen yang diupload</p>
            </div>
        `;
        return;
    }

    let html = '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">';
    
    currentStudentData.data.documents.forEach(doc => {
        html += `
            <div class="bg-white p-4 rounded-xl border border-slate-200 hover:border-[#31694E] transition-all hover:shadow-md group cursor-pointer"
                 onclick="openDocumentViewer('${doc.url}', '${doc.label}')">
                <div class="flex items-start gap-3 mb-3">
                    <div class="p-2 bg-[#31694E]/10 rounded-lg group-hover:bg-[#31694E]/20 transition-colors">
                        <svg class="w-5 h-5 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">${doc.label}</p>
                        <p class="text-xs text-slate-400 mt-1">Klik untuk lihat</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-[#31694E] font-medium text-sm group-hover:gap-3 transition-all">
                    <span>Lihat Dokumen</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </div>
        `;
    });

    html += '</div>';
    container.innerHTML = html;
}

function openDocumentViewer(url, label) {
    document.getElementById('docViewerTitle').textContent = label;
    document.getElementById('docImage').src = url;
    documentViewerModal.classList.remove('hidden');
}

function fetchStudentDetail(studentId, lembaga) {
    console.log('Fetching from API:', `/admin/api/student/${studentId}/detail`);
    
    fetch(`/admin/api/student/${studentId}/detail`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Student detail data:', data);
            openDetailModal(data, studentId, lembaga);
        })
        .catch(error => {
            console.error('Error fetching student detail:', error);
            showErrorNotification('Gagal mengambil detail siswa: ' + error.message);
        });
}

document.addEventListener('DOMContentLoaded', function() {
    // ... existing code ...

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {

        }
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app_admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/admin/data-siswa/data-siswa.blade.php ENDPATH**/ ?>