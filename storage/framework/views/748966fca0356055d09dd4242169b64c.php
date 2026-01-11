

<?php $__env->startSection('title', "Detail Biodata | Yayasan Mamba'ul Ma'arif"); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: #31694E;
        }

        .section-card {
            transition: all 0.3s ease;
        }

        .section-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 25px 30px -5px rgba(0, 0, 0, 0.15);
        }

        .modal-content {
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slideUp {
            animation: slideUp 0.3s ease-out;
        }

        /* Custom Scrollbar */
        .overflow-y-auto::-webkit-scrollbar {
            width: 8px;
        }

        .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #10b981;
            border-radius: 10px;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #059669;
        }

        /* Input Focus Glow Effect */
        .group input:focus,
        .group select:focus,
        .group textarea:focus {
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .file-input-wrapper-edit {
            position: relative;
            overflow: hidden;
            display: block;
            width: 100%;
        }

        .file-input-wrapper-edit input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label-edit {
            min-height: 60px;
            height: auto;
            flex-direction: row;
            align-items: center;
            justify-content: flex-start;
        }

        .file-input-label-edit:hover {
            border-color: #2e7d32;
            background: #f0f9ff;
        }

        .file-input-label-edit.has-file {
            border-color: #2e7d32;
            background: #f1f8f4;
            border-style: solid;
        }

        .file-name-edit {
            font-size: 13px;
            flex: 1;
        }

        .file-name-edit.placeholder {
            color: #9ca3af;
        }
        
        @media (max-width: 640px) {
            .modal-container {
                padding: 10px;
            }
            .modal-content {
                width: 100% !important;
                margin: 0;
                border-radius: 1rem;
            }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('components.navbar-logout', [
        'currentStep' => 4, 
        'stepTitle' => 'Pendaftaran Berhasil'
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- ================== MAIN CONTENT ================== -->
    <div class="max-w-5xl mx-auto px-4 py-8">
        <?php if(session('success')): ?>
            <div id="alert-success" class="transition-all duration-500 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg">
                <p><?php echo e(session('success')); ?></p>
            </div>
        
            <script>
                setTimeout(function() {
                    const alert = document.getElementById('alert-success');
                    if (alert) {
                        // Tambahkan efek fade out sebelum hilang
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 500); // Hapus dari DOM setelah transisi selesai
                    }
                }, 2000); // 2000ms = 2 detik
            </script>
        <?php endif; ?>

        <!-- SECTION CARD -->
        <div class="section-card bg-white rounded-2xl shadow-lg p-5 md:p-8 mb-6">
            <!-- Heading -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 pb-4 border-b-2 border-green-50 gap-4">
                <?php echo $__env->make('components.section-header-biodata', [
                    'title' => 'Detail Biodata',
                    'subtitle' => 'Periksa kembali data pendaftaran Anda'
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
                <div class="flex items-center gap-2 md:gap-3">
                    <button onclick="openEditDokumenModal()" 
                        class="flex-1 sm:flex-none bg-emerald-50 hover:bg-emerald-100 text-emerald-700 p-2.5 md:px-5 md:py-3 rounded-xl border border-emerald-200 transition-all flex items-center justify-center gap-2 group" title="Edit Dokumen">
                        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span class="hidden lg:block font-semibold text-sm">Dokumen</span>
                    </button>
    
                    <button onclick="openEditModal()" 
                        class="flex-1 sm:flex-none bg-emerald-600 hover:bg-emerald-700 text-white p-2.5 md:px-5 md:py-3 rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group" title="Edit Biodata">
                        <svg class="w-5 h-5 transition-transform group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span class="hidden lg:block font-semibold text-sm">Biodata</span>
                    </button>
    
                    <a href="<?php echo e(route('cetak', ['id' => $student->id])); ?>" 
                        class="flex-1 sm:flex-none bg-orange-500 hover:bg-orange-600 text-white p-2.5 md:px-5 md:py-3 rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group" title="Cetak Kartu">
                        <svg class="w-5 h-5 transition-transform group-hover:-translate-y-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        <span class="hidden lg:block font-semibold text-sm">Cetak</span>
                    </a>
                </div>
            </div>
            
            <!-- FOTO + DATA UTAMA !-->
            <div class="flex flex-col gap-8 mb-12">
            
                <!-- Judul -->
                <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-gray-800 text-center">
                    Detail Data Diri
                </h1>
            
                <!-- Foto -->
                <div class="flex justify-center">
                    <div class="relative group">
                        <div class="w-32 h-32 sm:w-40 sm:h-40 bg-gray-100 rounded-full overflow-hidden transition-all duration-300 hover:scale-105">
                            
                            <?php if($student->foto): ?>
                                <img src="<?php echo e(asset($student->foto)); ?>" 
                                     alt="Foto Siswa"
                                     class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-gray-50 text-gray-300">
                                    <svg class="w-16 h-16 sm:w-20 sm:h-20" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            <?php endif; ?>
                
                        </div>
                        
                        <div class="absolute inset-0 rounded-full border-2 border-[#31694E]/10 scale-110 -z-10"></div>
                    </div>
                </div>
            
                <!-- Nama -->
                <h6
                    class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800 text-center capitalize tracking-tight">
                    <?php echo e($student->nama); ?>

                </h6>
            
                <!-- Header Section -->
                <div class="flex items-center gap-3">
                    <?php echo $__env->make('components.section-header-biodata', [
                        'title' => 'Data Utama',
                        'subtitle' => 'Periksa kembali data utama anda'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            
                <!-- Card Wrapper -->
                <div class="bg-[#31694E]/10 p-4 sm:p-6 rounded-xl border border-[#31694E]/30">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            
                        <!-- NISN -->
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">NISN</p>
                            <p class="text-sm sm:text-base font-semibold break-words">
                                <?php echo e($student->nisn ?? '-'); ?>

                            </p>
                        </div>
            
                        <!-- Jenis Kelamin -->
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Jenis Kelamin</p>
                            <p class="text-sm sm:text-base font-semibold capitalize">
                                <?php echo e($student->jenis_kelamin ?? '-'); ?>

                            </p>
                        </div>
            
                        <!-- Agama -->
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Agama</p>
                            <p class="text-sm sm:text-base font-semibold capitalize">
                                <?php echo e($student->agama ?? '-'); ?>

                            </p>
                        </div>
            
                        <!-- TTL -->
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Tanggal Lahir</p>
                            <p class="text-sm sm:text-base font-semibold">
                                <?php if($student->tempat_lahir && $student->tanggal_lahir): ?>
                                    <?php echo e(ucfirst(strtolower($student->tempat_lahir))); ?>,
                                    <?php echo e(\Carbon\Carbon::parse($student->tanggal_lahir)->format('d F Y')); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </p>
                        </div>
            
                        <!-- Hobi -->
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Hobi</p>
                            <p class="text-sm sm:text-base font-semibold capitalize">
                                <?php echo e($student->hobi ? ucfirst(strtolower($student->hobi)) : '-'); ?>

                            </p>
                        </div>
            
                        <!-- Cita-cita -->
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Cita-Cita</p>
                            <p class="text-sm sm:text-base font-semibold capitalize">
                                <?php echo e($student->cita_cita ? ucfirst(strtolower($student->cita_cita)) : '-'); ?>

                            </p>
                        </div>
            
                        <!-- Pilihan Lembaga -->
                        <div class="bg-white rounded-xl p-4 sm:col-span-2">
                            <p class="text-xs text-gray-500">Pilihan Prioritas 1</p>
                            <p class="text-sm sm:text-base font-semibold break-words">
                                <?php echo e($student->choice?->pilihan_1 ?? '-'); ?>

                            </p>
                        </div>
                        
                        <div class="bg-white rounded-xl p-4 sm:col-span-2">
                            <p class="text-xs text-gray-500">Pilihan Prioritas 2</p>
                            <p class="text-sm sm:text-base font-semibold break-words">
                                <?php echo e($student->choice?->pilihan_2 ?? '-'); ?>

                            </p>
                        </div>
                        
                        <!-- Tampilkan Jalur jika ada (untuk SMA) -->
                        <?php if($student->choice?->jalur): ?>
                            <div class="bg-white rounded-xl p-4 sm:col-span-2">
                                <p class="text-xs text-gray-500">Jalur Pendaftaran</p>
                                <p class="text-sm sm:text-base font-semibold break-words capitalize">
                                    <?php echo e($student->choice->jalur); ?>

                                </p>
                            </div>
                        <?php endif; ?>
            
                    </div>
                </div>
            
            </div>


            <!-- DATA DIRI LENGKAP -->
            <div class="flex items-center gap-3 mb-6">
                <?php echo $__env->make('components.section-header-biodata', [
                    'title' => 'Data Diri Lengkap',
                    'subtitle' => 'Periksa kembali data diri anda'
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <!-- Card Wrapper -->
            <div class="bg-[#31694E]/10 p-4 sm:p-6 rounded-xl border border-[#31694E]/30 mb-12">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            
                    <?php
                        $fields = [
                            'no_kk' => 'Nomor KK',
                            'nik' => 'NIK',
                            'anak_ke' => 'Anak Ke',
                            'jumlah_saudara' => 'Jumlah Saudara',
                            'tinggal_dengan' => 'Tinggal Dengan',
                            'rencana_tinggal' => 'Rencana Tempat Tinggal',
                            'jarak_tempat_tinggal' => 'Jarak Tempat Tinggal',
                            'sekolah_asal' => 'Sekolah Asal',
                            'alamat_sekolah_asal' => 'Alamat Sekolah Asal',
                            'npsn_nsm' => 'NPSN / NSM',
                        ];
                    ?>
            
                    <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500"><?php echo e($label); ?></p>
                            <p class="text-sm sm:text-base font-semibold break-words capitalize">
                                <?php echo e($student->$key ? ucfirst(strtolower($student->$key)) : '-'); ?>

                            </p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
                </div>
            </div>

            <!-- DATA WALI (Jika Tinggal dengan Wali) -->
            <?php if($student->tinggal_dengan === 'Wali' && $student->guardian): ?>

                <!-- Header Section -->
                <div class="flex items-center gap-3 mb-6">
                    <?php echo $__env->make('components.section-header-biodata', [
                        'title' => 'Data Wali',
                        'subtitle' => 'Periksa kembali data wali'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            
                <!-- Card Wrapper -->
                <div class="bg-[#31694E]/10 p-4 sm:p-6 rounded-xl border border-[#31694E]/30 mb-12">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Nama Lengkap Wali</p>
                            <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                <?php echo e($student->guardian->nama_wali ?? '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">NIK Wali</p>
                            <p class="text-sm sm:text-base font-semibold break-words">
                                <?php echo e($student->guardian->nik_wali ?? '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Tempat, Tanggal Lahir</p>
                            <p class="text-sm sm:text-base font-semibold break-words">
                                <?php if($student->guardian->tempat_lahir_wali && $student->guardian->tanggal_lahir_wali): ?>
                                    <?php echo e(ucfirst(strtolower($student->guardian->tempat_lahir_wali))); ?>,
                                    <?php echo e(\Carbon\Carbon::parse($student->guardian->tanggal_lahir_wali)->format('d F Y')); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Pendidikan Terakhir</p>
                            <p class="text-sm sm:text-base font-semibold capitalize">
                                <?php echo e($student->guardian->pendidikan_wali ?? '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Pekerjaan</p>
                            <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                <?php echo e($student->guardian->pekerjaan_wali
                                    ? ucfirst(strtolower($student->guardian->pekerjaan_wali))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Penghasilan per Bulan</p>
                            <p class="text-sm sm:text-base font-semibold break-words">
                                <?php if($student->guardian && $student->guardian->penghasilan_wali): ?>
                                    <?php
                                        $income = $student->guardian->penghasilan_wali;
            
                                        if (
                                            stripos($income, 'juta') !== false ||
                                            stripos($income, 'ribu') !== false ||
                                            stripos($income, '-') !== false
                                        ) {
                                            echo $income;
                                        } else {
                                            $numeric = preg_replace('/[^\d]/', '', $income);
                                            if (is_numeric($numeric) && $numeric > 0) {
                                                echo 'Rp ' . number_format((float) $numeric, 0, ',', '.');
                                            } else {
                                                echo $income;
                                            }
                                        }
                                    ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">No. HP Wali</p>
                            <p class="text-sm sm:text-base font-semibold break-words">
                                <?php echo e($student->guardian->hp_wali ?? '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4 sm:col-span-2">
                            <p class="text-xs text-gray-500">Alamat Lengkap Wali</p>
                            <p class="text-sm sm:text-base font-semibold break-words capitalize">
                                <?php echo e($student->guardian->alamat
                                    ? ucfirst(strtolower($student->guardian->alamat))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Desa / Kelurahan</p>
                            <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                <?php echo e($student->guardian->desa
                                    ? ucfirst(strtolower($student->guardian->desa))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Kecamatan</p>
                            <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                <?php echo e($student->guardian->kecamatan
                                    ? ucfirst(strtolower($student->guardian->kecamatan))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Kabupaten / Kota</p>
                            <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                <?php echo e($student->guardian->kabupaten
                                    ? ucfirst(strtolower($student->guardian->kabupaten))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Provinsi</p>
                            <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                <?php echo e($student->guardian->provinsi
                                    ? ucfirst(strtolower($student->guardian->provinsi))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4 sm:col-span-2">
                            <p class="text-xs text-gray-500">Kode Pos</p>
                            <p class="text-sm sm:text-base font-semibold">
                                <?php echo e($student->guardian->kode_pos ?? '-'); ?>

                            </p>
                        </div>
            
                    </div>
                </div>
            
            <?php endif; ?>


            <!-- DATA ORANG TUA -->
            <?php if($student->parentInfo): ?>
            
                <!-- Header Section -->
                <div class="flex items-center gap-3 mb-6">
                    <?php echo $__env->make('components.section-header-biodata', [
                        'title' => ($student->tinggal_dengan === 'Wali') ? 'Data Orang Tua Kandung' : 'Data Orang Tua',
                        'subtitle' => 'Periksa kembali data orang tua anda'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            
                <!-- Card Wrapper -->
                <div class="bg-[#31694E]/10 p-4 sm:p-6 rounded-xl border border-[#31694E]/30 mb-12">
                    <div class="grid grid-cols-1 gap-6">
            
                        <!-- AYAH -->
                        <div>
                            <h4 class="font-bold text-base sm:text-lg text-gray-800 mb-4 pb-2 border-b border-[#31694E]/30">
                                Ayah
                            </h4>
            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Nama Lengkap</p>
                                    <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                        <?php echo e($student->parentInfo->nama_ayah ?? '-'); ?>

                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">NIK</p>
                                    <p class="text-sm sm:text-base font-semibold break-words">
                                        <?php echo e($student->parentInfo->nik_ayah ?? '-'); ?>

                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Tempat, Tanggal Lahir</p>
                                    <p class="text-sm sm:text-base font-semibold break-words">
                                        <?php if($student->parentInfo->tempat_lahir_ayah && $student->parentInfo->tanggal_lahir_ayah): ?>
                                            <?php echo e(ucfirst(strtolower($student->parentInfo->tempat_lahir_ayah))); ?>,
                                            <?php echo e(\Carbon\Carbon::parse($student->parentInfo->tanggal_lahir_ayah)->format('d F Y')); ?>

                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Pendidikan Terakhir</p>
                                    <p class="text-sm sm:text-base font-semibold">
                                        <?php echo e($student->parentInfo->pendidikan_ayah ?? '-'); ?>

                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Pekerjaan</p>
                                    <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                        <?php echo e($student->parentInfo->pekerjaan_ayah
                                            ? ucfirst(strtolower($student->parentInfo->pekerjaan_ayah))
                                            : '-'); ?>

                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Penghasilan per Bulan</p>
                                    <p class="text-sm sm:text-base font-semibold break-words">
                                        <?php if($student->parentInfo->penghasilan_ayah): ?>
                                            <?php
                                                $income = $student->parentInfo->penghasilan_ayah;
            
                                                if (
                                                    stripos($income, 'juta') !== false ||
                                                    stripos($income, 'ribu') !== false ||
                                                    stripos($income, '-') !== false
                                                ) {
                                                    echo $income;
                                                } else {
                                                    $numeric = preg_replace('/[^\d]/', '', $income);
                                                    if (is_numeric($numeric) && $numeric > 0) {
                                                        echo 'Rp ' . number_format((float) $numeric, 0, ',', '.');
                                                    } else {
                                                        echo $income;
                                                    }
                                                }
                                            ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Status</p>
                                    <p class="text-sm sm:text-base font-semibold">
                                        <?php if($student->parentInfo->status_ayah == 'Hidup'): ?>
                                            Masih Hidup
                                        <?php elseif($student->parentInfo->status_ayah == 'Meninggal'): ?>
                                            Meninggal Dunia
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">No. HP</p>
                                    <p class="text-sm sm:text-base font-semibold break-words">
                                        <?php echo e($student->parentInfo->hp_ayah ?? '-'); ?>

                                    </p>
                                </div>
                            </div>
                        </div>
            
                        <!-- IBU -->
                        <div>
                            <h4 class="font-bold text-base sm:text-lg text-gray-800 mb-4 pb-2 border-b border-[#31694E]/30">
                                Ibu
                            </h4>
            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Nama Lengkap</p>
                                    <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                        <?php echo e($student->parentInfo->nama_ibu ?? '-'); ?>

                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">NIK</p>
                                    <p class="text-sm sm:text-base font-semibold break-words">
                                        <?php echo e($student->parentInfo->nik_ibu ?? '-'); ?>

                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Tempat, Tanggal Lahir</p>
                                    <p class="text-sm sm:text-base font-semibold break-words">
                                        <?php if($student->parentInfo->tempat_lahir_ibu && $student->parentInfo->tanggal_lahir_ibu): ?>
                                            <?php echo e(ucfirst(strtolower($student->parentInfo->tempat_lahir_ibu))); ?>,
                                            <?php echo e(\Carbon\Carbon::parse($student->parentInfo->tanggal_lahir_ibu)->format('d F Y')); ?>

                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Pendidikan Terakhir</p>
                                    <p class="text-sm sm:text-base font-semibold">
                                        <?php echo e($student->parentInfo->pendidikan_ibu ?? '-'); ?>

                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Pekerjaan</p>
                                    <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                        <?php echo e($student->parentInfo->pekerjaan_ibu
                                            ? ucfirst(strtolower($student->parentInfo->pekerjaan_ibu))
                                            : '-'); ?>

                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Penghasilan per Bulan</p>
                                    <p class="text-sm sm:text-base font-semibold break-words">
                                        <?php if($student->parentInfo->penghasilan_ibu): ?>
                                            <?php
                                                $income = $student->parentInfo->penghasilan_ibu;
            
                                                if (
                                                    stripos($income, 'juta') !== false ||
                                                    stripos($income, 'ribu') !== false ||
                                                    stripos($income, '-') !== false
                                                ) {
                                                    echo $income;
                                                } else {
                                                    $numeric = preg_replace('/[^\d]/', '', $income);
                                                    if (is_numeric($numeric) && $numeric > 0) {
                                                        echo 'Rp ' . number_format((float) $numeric, 0, ',', '.');
                                                    } else {
                                                        echo $income;
                                                    }
                                                }
                                            ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">Status</p>
                                    <p class="text-sm sm:text-base font-semibold">
                                        <?php if($student->parentInfo->status_ibu == 'Hidup'): ?>
                                            Masih Hidup
                                        <?php elseif($student->parentInfo->status_ibu == 'Meninggal'): ?>
                                            Meninggal Dunia
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </p>
                                </div>
            
                                <div class="bg-white rounded-xl p-4">
                                    <p class="text-xs text-gray-500">No. HP</p>
                                    <p class="text-sm sm:text-base font-semibold break-words">
                                        <?php echo e($student->parentInfo->hp_ibu ?? '-'); ?>

                                    </p>
                                </div>
                            </div>
                        </div>
            
                    </div>
                </div>
            
                <!-- Header Alamat -->
                <div class="flex items-center gap-3 mb-6">
                    <?php echo $__env->make('components.section-header-biodata', [
                        'title' => 'Data Alamat Orang Tua',
                        'subtitle' => 'Periksa kembali data alamat orang tua anda'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            
                <!-- Card Wrapper -->
                <div class="bg-[#31694E]/10 p-4 sm:p-6 rounded-xl border border-[#31694E]/30 mb-12">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            
                        <div class="bg-white rounded-xl p-4 sm:col-span-2">
                            <p class="text-xs text-gray-500">Alamat Sesuai KK</p>
                            <p class="text-sm sm:text-base font-semibold break-words capitalize">
                                <?php echo e($student->parentInfo->alamat_kk
                                    ? ucfirst(strtolower($student->parentInfo->alamat_kk))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4 sm:col-span-2">
                            <p class="text-xs text-gray-500">Alamat Domisili Saat Ini</p>
                            <p class="text-sm sm:text-base font-semibold break-words capitalize">
                                <?php echo e($student->parentInfo->alamat
                                    ? ucfirst(strtolower($student->parentInfo->alamat))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Desa / Kelurahan</p>
                            <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                <?php echo e($student->parentInfo->desa
                                    ? ucfirst(strtolower($student->parentInfo->desa))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Kecamatan</p>
                            <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                <?php echo e($student->parentInfo->kecamatan
                                    ? ucfirst(strtolower($student->parentInfo->kecamatan))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Kabupaten / Kota</p>
                            <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                <?php echo e($student->parentInfo->kabupaten
                                    ? ucfirst(strtolower($student->parentInfo->kabupaten))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-xs text-gray-500">Provinsi</p>
                            <p class="text-sm sm:text-base font-semibold capitalize break-words">
                                <?php echo e($student->parentInfo->provinsi
                                    ? ucfirst(strtolower($student->parentInfo->provinsi))
                                    : '-'); ?>

                            </p>
                        </div>
            
                        <div class="bg-white rounded-xl p-4 sm:col-span-2">
                            <p class="text-xs text-gray-500">Kode Pos</p>
                            <p class="text-sm sm:text-base font-semibold">
                                <?php echo e($student->parentInfo->kode_pos ?? '-'); ?>

                            </p>
                        </div>
            
                    </div>
                </div>
            
            <?php endif; ?>


            <!-- DOCUMENT SECTION -->
            <?php if($student->documents): ?>
            <!-- Header Section -->
            <div class="flex items-center gap-3 mb-6">
                <?php echo $__env->make('components.section-header-biodata', [
                    'title' => 'Dokumen',
                    'subtitle' => 'Periksa kembali dokumen anda'
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        
            <!-- Card Wrapper -->
            <div class="bg-[#31694E]/10 p-4 sm:p-6 rounded-xl border border-[#31694E]/30 mb-12">
        
                <!-- Sub Title -->
                <h4 class="font-semibold text-base sm:text-lg text-gray-800 mb-4">
                    Dokumen Umum
                </h4>
        
                <!-- Grid Dokumen -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        
                    <?php
                        $docsUmum = [
                            'kk' => 'Kartu Keluarga',
                            'akte' => 'Akte Kelahiran',
                            'ktp_ayah' => 'KTP Ayah',
                            'ktp_ibu' => 'KTP Ibu',
                            'prestasi' => 'Sertifikat Prestasi',
                            'kip_pkh' => 'KIP / PKH',
                            'foto_anak' => 'Foto Anak',
                        ];
                    ?>
        
                    <?php $__currentLoopData = $docsUmum; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white rounded-xl p-4 flex flex-col justify-between gap-3">
                            <p class="text-xs text-gray-500">
                                <?php echo e($label); ?>

                            </p>
        
                            <?php if($student->documents->$key): ?>
                                <button
                                    onclick="openModal('<?php echo e(asset($student->documents->$key)); ?>', '<?php echo e($label); ?>')"
                                    class="inline-flex items-center gap-2 text-sm sm:text-base font-semibold text-blue-600 hover:text-blue-700 transition">
                                    
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
        
                                    Lihat Dokumen
                                </button>
                            <?php else: ?>
                                <p class="text-sm text-gray-500">
                                    Tidak ada dokumen
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
                </div>
            </div>
        
        <?php endif; ?>


            <!-- MODAL -->
            <div id="docModal" class="fixed inset-0 hidden items-center justify-center z-50">
                <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm" onclick="closeModal()">
                </div>
                <div
                    class="relative bg-white rounded-2xl shadow-2xl overflow-hidden max-w-3xl w-[90%] max-h-[90%] flex flex-col">
                    <button onclick="closeModal()"
                        class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 font-bold text-2xl z-10">&times;</button>
                    <div class="p-4 border-b border-gray-200">
                        <h3 id="modalTitle" class="text-lg font-semibold text-gray-800"></h3>
                    </div>
                    <div class="flex-1 overflow-auto p-4 flex justify-center items-center">
                        <img id="modalImage" src="" class="max-h-[80vh] object-contain rounded-lg shadow-lg">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================== MODAL EDIT ================== -->
    <div id="editModal" class="fixed inset-0 hidden z-50 flex items-center justify-center p-3 sm:p-4">
        <div class="absolute inset-0 bg-gradient-to-br from-black/60 to-black/40 backdrop-blur-md"
        onclick="closeEditModal()"></div>

    <div class="relative bg-white rounded-3xl shadow-2xl
               w-full max-w-6xl
               max-h-[90svh]
               flex flex-col overflow-hidden animate-slideUp">
            <!-- HEADER STICKY -->
            <div class="flex-shrink-0 bg-[#31694E] p-6 shadow-lg">
                <div class="flex items-center justify-between text-white">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold flex items-center gap-3">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
                                       m-1.414-9.414a2 2 0 112.828 2.828
                                       L11.828 15H9v-2.828l8.586-8.586" />
                            </svg>
                            Edit Data Biodata
                        </h3>
                        <p class="text-xs sm:text-sm text-green-100 mt-2">
                            Perbarui informasi data siswa dengan mudah
                        </p>
                    </div>
    
                    <button onclick="closeEditModal()"
                        class="hover:bg-white/20 p-2 rounded-full transition">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- FORM CONTENT -->
            <form action="<?php echo e(route('biodata.update', ['id' => $student->id])); ?>" method="POST" class="flex-1 overflow-y-auto overscroll-contain">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="p-4 sm:p-8 space-y-8">
                    <!-- DATA SISWA -->
                    <div
                        class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 border-2 border-green-100 shadow-sm">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-3 bg-[#31694E] rounded-xl">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <h4 class="text-2xl font-bold text-gray-800">Data Siswa</h4>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Lengkap -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Nama Lengkap
                                </label>
                                <input type="text" name="nama" value="<?php echo e($student->nama); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- NISN -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    NISN
                                </label>
                                <input type="text" name="nisn" value="<?php echo e($student->nisn); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Jenis Kelamin
                                </label>
                                <select name="jenis_kelamin"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                    <option value="L" <?php echo e($student->jenis_kelamin == 'L' ? 'selected' : ''); ?>>
                                        Laki-laki</option>
                                    <option value="P" <?php echo e($student->jenis_kelamin == 'P' ? 'selected' : ''); ?>>
                                        Perempuan</option>
                                </select>
                            </div>

                            <!-- Agama -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Agama
                                </label>
                                <input type="text" name="agama" value="<?php echo e($student->agama); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- NIK -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    NIK
                                </label>
                                <input type="text" name="nik" value="<?php echo e($student->nik); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Nomor KK -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Nomor KK
                                </label>
                                <input type="text" name="no_kk" value="<?php echo e($student->no_kk); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Tempat Lahir -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Tempat Lahir
                                </label>
                                <input type="text" name="tempat_lahir" value="<?php echo e($student->tempat_lahir); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Tanggal Lahir
                                </label>
                                <input type="date" name="tanggal_lahir" value="<?php echo e($student->tanggal_lahir); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Hobi -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Hobi
                                </label>
                                <input type="text" name="hobi" value="<?php echo e($student->hobi); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Cita-Cita -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Cita-Cita
                                </label>
                                <input type="text" name="cita_cita" value="<?php echo e($student->cita_cita); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Anak Ke -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Anak Ke
                                </label>
                                <input type="number" name="anak_ke" value="<?php echo e($student->anak_ke); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Jumlah Saudara -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Jumlah Saudara
                                </label>
                                <input type="number" name="jumlah_saudara" value="<?php echo e($student->jumlah_saudara); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Rencana Tempat Tinggal -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Rencana Tempat Tinggal
                                </label>
                                <input type="text" name="rencana_tinggal" value="<?php echo e($student->rencana_tinggal); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Jarak Tempat Tinggal -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Jarak Tempat Tinggal
                                </label>
                                <input type="text" name="jarak_tempat_tinggal"
                                    value="<?php echo e($student->jarak_tempat_tinggal); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Sekolah Asal -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Sekolah Asal
                                </label>
                                <input type="text" name="sekolah_asal" value="<?php echo e($student->sekolah_asal); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- NPSN/NSM -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    NPSN/NSM
                                </label>
                                <input type="text" name="npsn_nsm" value="<?php echo e($student->npsn_nsm); ?>"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                            </div>

                            <!-- Alamat Sekolah Asal -->
                            <div class="md:col-span-2 group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                    Alamat Sekolah Asal
                                </label>
                                <textarea name="alamat_sekolah_asal" rows="3"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300"><?php echo e($student->alamat_sekolah_asal); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- PILIHAN LEMBAGA & JALUR -->
                    <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl p-6 border-2 border-indigo-100 shadow-sm">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-3 bg-indigo-600 rounded-xl">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                            </div>
                            <h4 class="text-2xl font-bold text-gray-800">Pilihan Lembaga</h4>
                        </div>
                    
                        <?php
                            $jenjang = $student->jenjang;
                            
                            // Tentukan opsi lembaga berdasarkan jenjang
                            $lembagas = [];
                            if ($jenjang === 'SMP') {
                                $lembagas = ["SMP Mamba'ul Ma'arif", "MTs Mamba'ul Ma'arif", "MTsN 4 Jombang"];
                            } elseif ($jenjang === 'SMA') {
                                $lembagas = ["MA Mu'alimin Mu'alimat Mamba'ul Ma'arif", "SMK Bisri Syansuri", "MAN 4 Jombang"];
                            } elseif ($jenjang === 'SD') {
                                $lembagas = ["MI Mamba'ul Ma'arif"];
                            }
                        ?>
                    
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Pilihan Prioritas 1 -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-indigo-600 rounded-full"></span>
                                    Pilihan Prioritas 1
                                </label>
                                <select name="pilihan_1"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-indigo-300">
                                    <option value="">- Pilih Lembaga -</option>
                                    <?php $__currentLoopData = $lembagas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lembaga): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($lembaga); ?>" <?php echo e(($student->choice?->pilihan_1 ?? '') === $lembaga ? 'selected' : ''); ?>>
                                            <?php echo e($lembaga); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                    
                            <!-- Pilihan Prioritas 2 -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-indigo-600 rounded-full"></span>
                                    Pilihan Prioritas 2
                                </label>
                                <select name="pilihan_2"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-indigo-300">
                                    <option value="">- Pilih Lembaga -</option>
                                    <?php $__currentLoopData = $lembagas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lembaga): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($lembaga); ?>" <?php echo e(($student->choice?->pilihan_2 ?? '') === $lembaga ? 'selected' : ''); ?>>
                                            <?php echo e($lembaga); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                    
                            <!-- Jalur (hanya untuk SMA jika memilih MAN) -->
                            <?php if($jenjang === 'SMA'): ?>
                                <div class="group" id="jalurContainerEdit" style="display: <?php echo e((($student->choice?->pilihan_1 ?? '') === 'MAN 4 Jombang' || ($student->choice?->pilihan_2 ?? '') === 'MAN 4 Jombang') ? 'block' : 'none'); ?>;">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-indigo-600 rounded-full"></span>
                                        Jalur Pendaftaran
                                    </label>
                                    <select name="jalur"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-indigo-300">
                                        <option value="">- Pilih Jalur -</option>
                                        <option value="regular" <?php echo e(($student->choice?->jalur ?? '') === 'regular' ? 'selected' : ''); ?>>
                                            Jalur Regular
                                        </option>
                                        <option value="prestasi" <?php echo e(($student->choice?->jalur ?? '') === 'prestasi' ? 'selected' : ''); ?>>
                                            Jalur Prestasi
                                        </option>
                                    </select>
                                </div>
                            <?php endif; ?>
                    
                            <!-- Sumber Informasi -->
                            <div class="group md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-indigo-600 rounded-full"></span>
                                    Sumber Informasi
                                </label>
                                <select name="sumber_informasi"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-indigo-300"
                                    id="sumberInformasiEdit">
                                    <option value="">- Pilih Sumber -</option>
                                    <option value="Keluarga/Tetangga" <?php echo e(($student->choice?->sumber_informasi ?? '') === 'Keluarga/Tetangga' ? 'selected' : ''); ?>>
                                        Keluarga / Tetangga
                                    </option>
                                    <option value="Alumni" <?php echo e(($student->choice?->sumber_informasi ?? '') === 'Alumni' ? 'selected' : ''); ?>>
                                        Alumni
                                    </option>
                                    <option value="Media Sosial" <?php echo e(($student->choice?->sumber_informasi ?? '') === 'Media Sosial' ? 'selected' : ''); ?>>
                                        Media Sosial
                                    </option>
                                    <option value="Lainnya" <?php echo e(($student->choice?->sumber_informasi ?? '') === 'Lainnya' ? 'selected' : ''); ?>>
                                        Lainnya
                                    </option>
                                </select>
                            </div>
                    
                            <!-- Informasi Lainnya (hanya muncul jika Lainnya dipilih) -->
                            <div class="group md:col-span-2" id="informasiLainnyaContainerEdit" style="display: <?php echo e(($student->choice?->sumber_informasi ?? '') === 'Lainnya' ? 'block' : 'none'); ?>;">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Informasi Lainnya</label>
                                <input type="text" name="informasi_lainnya"
                                    value="<?php echo e($student->choice?->informasi_lainnya ?? ''); ?>"
                                    placeholder="Tuliskan sumber informasi Anda"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-indigo-300">
                            </div>
                        </div>
                    </div>

                    <?php if($student->parentInfo): ?>
                        <!-- DATA ORANG TUA -->
                        <div
                            class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-6 border-2 border-blue-100 shadow-sm">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="p-3 bg-blue-600 rounded-xl">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-800">Data Orang Tua</h4>
                            </div>

                            <!-- Data Ayah & Ibu dalam Grid -->
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <!-- KOLOM AYAH -->
                                <div class="space-y-4">
                                    <div class="flex items-center gap-2 mb-4 pb-2 border-b-2 border-blue-200">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                        <h5 class="font-bold text-lg text-blue-800">Data Ayah</h5>
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Ayah</label>
                                        <input type="text" name="nama_ayah"
                                            value="<?php echo e($student->parentInfo->nama_ayah); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">NIK Ayah</label>
                                        <input type="text" name="nik_ayah"
                                            value="<?php echo e($student->parentInfo->nik_ayah); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tempat
                                            Lahir</label>
                                        <input type="text" name="tempat_lahir_ayah"
                                            value="<?php echo e($student->parentInfo->tempat_lahir_ayah); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal
                                            Lahir</label>
                                        <input type="date" name="tanggal_lahir_ayah"
                                            value="<?php echo e($student->parentInfo->tanggal_lahir_ayah); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pendidikan</label>
                                        <input type="text" name="pendidikan_ayah"
                                            value="<?php echo e($student->parentInfo->pendidikan_ayah); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pekerjaan</label>
                                        <input type="text" name="pekerjaan_ayah"
                                            value="<?php echo e($student->parentInfo->pekerjaan_ayah); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Penghasilan</label>
                                        <input type="text" name="penghasilan_ayah"
                                            value="<?php echo e($student->parentInfo->penghasilan_ayah); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                                        <input type="text" name="status_ayah"
                                            value="<?php echo e($student->parentInfo->status_ayah); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">No HP</label>
                                        <input type="text" name="hp_ayah" value="<?php echo e($student->parentInfo->hp_ayah); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                    </div>
                                </div>

                                <!-- KOLOM IBU -->
                                <div class="space-y-4">
                                    <div class="flex items-center gap-2 mb-4 pb-2 border-b-2 border-pink-200">
                                        <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                        <h5 class="font-bold text-lg text-pink-800">Data Ibu</h5>
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Ibu</label>
                                        <input type="text" name="nama_ibu"
                                            value="<?php echo e($student->parentInfo->nama_ibu); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">NIK Ibu</label>
                                        <input type="text" name="nik_ibu" value="<?php echo e($student->parentInfo->nik_ibu); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tempat
                                            Lahir</label>
                                        <input type="text" name="tempat_lahir_ibu"
                                            value="<?php echo e($student->parentInfo->tempat_lahir_ibu); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal
                                            Lahir</label>
                                        <input type="date" name="tanggal_lahir_ibu"
                                            value="<?php echo e($student->parentInfo->tanggal_lahir_ibu); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pendidikan</label>
                                        <input type="text" name="pendidikan_ibu"
                                            value="<?php echo e($student->parentInfo->pendidikan_ibu); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pekerjaan</label>
                                        <input type="text" name="pekerjaan_ibu"
                                            value="<?php echo e($student->parentInfo->pekerjaan_ibu); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Penghasilan</label>
                                        <input type="text" name="penghasilan_ibu"
                                            value="<?php echo e($student->parentInfo->penghasilan_ibu); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                                        <input type="text" name="status_ibu"
                                            value="<?php echo e($student->parentInfo->status_ibu); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">No HP</label>
                                        <input type="text" name="hp_ibu" value="<?php echo e($student->parentInfo->hp_ibu); ?>"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                    </div>
                                </div>
                            </div>

                            <!-- ALAMAT ORANG TUA -->
                            <div class="mt-8 bg-white/60 backdrop-blur-sm rounded-xl p-6 border-2 border-blue-200">
                                <div class="flex items-center gap-2 mb-4">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                        </path>
                                    </svg>
                                    <h5 class="font-bold text-lg text-gray-800">Alamat Orang Tua</h5>
                                </div>

                                <div class="space-y-4">
                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Sesuai
                                            KK</label>
                                        <textarea name="alamat_kk" rows="2"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300"><?php echo e($student->parentInfo->alamat_kk); ?></textarea>
                                    </div>

                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat
                                            Domisili</label>
                                        <textarea name="alamat_ortu" rows="2"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300"><?php echo e($student->parentInfo->alamat); ?></textarea>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="group">
                                            <label
                                                class="block text-sm font-semibold text-gray-700 mb-2">Desa/Kelurahan</label>
                                            <input type="text" name="desa_ortu"
                                                value="<?php echo e($student->parentInfo->desa); ?>"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Kecamatan</label>
                                            <input type="text" name="kecamatan_ortu"
                                                value="<?php echo e($student->parentInfo->kecamatan); ?>"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group">
                                            <label
                                                class="block text-sm font-semibold text-gray-700 mb-2">Kabupaten/Kota</label>
                                            <input type="text" name="kabupaten_ortu"
                                                value="<?php echo e($student->parentInfo->kabupaten); ?>"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Provinsi</label>
                                            <input type="text" name="provinsi_ortu"
                                                value="<?php echo e($student->parentInfo->provinsi); ?>"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group md:col-span-2">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Kode
                                                Pos</label>
                                            <input type="text" name="kode_pos_ortu"
                                                value="<?php echo e($student->parentInfo->kode_pos); ?>"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- DATA WALI -->
                    <?php if($student->tinggal_dengan === 'Wali' && $student->guardian): ?>
                        <div
                            class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 border-2 border-purple-100 shadow-sm">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="p-3 bg-purple-600 rounded-xl">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-800">Data Wali</h4>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Nama Wali
                                    </label>
                                    <input type="text" name="nama_wali" value="<?php echo e($student->guardian->nama_wali); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        NIK Wali
                                    </label>
                                    <input type="text" name="nik_wali" value="<?php echo e($student->guardian->nik_wali); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Tempat Lahir
                                    </label>
                                    <input type="text" name="tempat_lahir_wali"
                                        value="<?php echo e($student->guardian->tempat_lahir_wali); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Tanggal Lahir
                                    </label>
                                    <input type="date" name="tanggal_lahir_wali"
                                        value="<?php echo e($student->guardian->tanggal_lahir_wali); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Pendidikan
                                    </label>
                                    <input type="text" name="pendidikan_wali"
                                        value="<?php echo e($student->guardian->pendidikan_wali); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Pekerjaan
                                    </label>
                                    <input type="text" name="pekerjaan_wali"
                                        value="<?php echo e($student->guardian->pekerjaan_wali); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Penghasilan
                                    </label>
                                    <input type="text" name="penghasilan_wali"
                                        value="<?php echo e($student->guardian->penghasilan_wali); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        No HP
                                    </label>
                                    <input type="text" name="hp_wali" value="<?php echo e($student->guardian->hp_wali); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Alamat
                                    </label>
                                    <input type="text" name="alamat_wali" value="<?php echo e($student->guardian->alamat); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Desa
                                    </label>
                                    <input type="text" name="desa_wali" value="<?php echo e($student->guardian->desa); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Kecamatan
                                    </label>
                                    <input type="text" name="kecamatan_wali"
                                        value="<?php echo e($student->guardian->kecamatan); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Kabupaten
                                    </label>
                                    <input type="text" name="kabupaten_wali"
                                        value="<?php echo e($student->guardian->kabupaten); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Provinsi
                                    </label>
                                    <input type="text" name="provinsi_wali"
                                        value="<?php echo e($student->guardian->provinsi); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                        Kode Pos
                                    </label>
                                    <input type="text" name="kode_pos_wali"
                                        value="<?php echo e($student->guardian->kode_pos); ?>"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- FOOTER STICKY -->
                <div
                    class="flex-shrink-0 sticky bottom-0 z-20
                           bg-white border-t border-gray-200
                           px-4 sm:px-6
                           py-3 sm:py-4
                           shadow-[0_-4px_20px_rgba(0,0,0,0.08)]">
                
                    <div class="flex justify-end gap-3 sm:gap-4">
                
                        <!-- BATAL -->
                        <button type="button"
                            onclick="closeEditModal()"
                            class="px-4 sm:px-6
                                   py-2.5 sm:py-3
                                   bg-red-600 hover:bg-red-700
                                   text-white
                                   text-sm sm:text-base
                                   font-semibold
                                   rounded-lg sm:rounded-xl
                                   transition-all
                                   flex items-center gap-2
                                   shadow-md">
                
                            <svg class="w-4 h-4 sm:w-5 sm:h-5"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Batal
                        </button>
                
                        <!-- SIMPAN -->
                        <button type="submit"
                            class="px-4 sm:px-6
                                   py-2.5 sm:py-3
                                   bg-[#31694E] hover:bg-[#2a5a42]
                                   text-white
                                   text-sm sm:text-base
                                   font-semibold
                                   rounded-lg sm:rounded-xl
                                   transition-all
                                   flex items-center gap-2
                                   shadow-lg">
                
                            <svg class="w-4 h-4 sm:w-5 sm:h-5"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan
                        </button>
                
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- MODAL EDIT DOKUMEN -->
    <div id="editDokumenModal"
        class="fixed inset-0 hidden z-50 flex items-center justify-center p-3 sm:p-4">
    
        <!-- BACKDROP -->
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"
            onclick="closeEditDokumenModal()"></div>
    
        <!-- MODAL CONTAINER -->
        <div
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-5xl
                   max-h-[85svh] sm:max-h-[90svh]
                   flex flex-col overflow-hidden">
    
            <!-- HEADER -->
            <div
                class="flex-shrink-0 bg-[#31694E]
                       px-4 sm:px-6 py-3 sm:py-4
                       flex items-start justify-between text-white">
    
                <div>
                    <h3 class="text-lg sm:text-2xl font-bold flex items-center gap-2 sm:gap-3">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
                                   m-1.414-9.414a2 2 0 112.828 2.828
                                   L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Dokumen
                    </h3>
                    <p class="text-xs sm:text-sm text-green-100 mt-1 sm:mt-2">
                        Upload file baru untuk mengganti dokumen (maks. 1MB)
                    </p>
                </div>
    
                <button type="button"
                    onclick="closeEditDokumenModal()"
                    class="p-2 rounded-full hover:bg-white/20 transition">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
    
            <!-- FORM (SCROLL AREA) -->
            <form id="editDokumenForm"
                action="<?php echo e(route('biodata.update.dokumen', ['id' => $student->id])); ?>"
                method="POST"
                enctype="multipart/form-data"
                class="flex-1 overflow-y-auto overscroll-contain
                       p-4 sm:p-6 space-y-6">
    
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
    
                <!-- INFO BOX -->
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-xl">
                    <div class="flex gap-3 text-xs sm:text-sm">
                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01
                                   M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <ul class="space-y-1 text-blue-800 list-disc list-inside">
                            <li>Maksimal ukuran file <strong>1MB</strong></li>
                            <li>Format: PDF, JPG, PNG</li>
                            <li>Upload hanya file yang ingin diganti</li>
                            <li>
                                File besar?
                                <a href="https://www.iloveimg.com/compress-image"
                                   target="_blank"
                                   class="underline font-semibold">
                                    Compress di sini
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
    
                <!-- DOKUMEN UMUM -->
                <div>
                    <h4 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-green-200">
                        Dokumen Umum
                    </h4>
    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    
                        <?php
                            $docs = [
                                'kk' => 'Kartu Keluarga',
                                'akte' => 'Akta Kelahiran',
                                'ktp_ayah' => 'KTP Ayah',
                                'ktp_ibu' => 'KTP Ibu',
                                'foto_anak' => 'Foto Anak (3x4)',
                                'prestasi' => 'Sertifikat Prestasi',
                                'kip_pkh' => 'Kartu KIP / PKH',
                            ];
                        ?>
    
                        <?php $__currentLoopData = $docs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="bg-gray-50 border rounded-xl p-4">
                                <label class="text-sm font-medium text-gray-700 flex justify-between mb-2">
                                    <?php echo e($label); ?>

                                    <?php if($student->documents && $student->documents->$key): ?>
                                        <span class="text-green-600 text-xs font-semibold">✓ Sudah ada</span>
                                    <?php endif; ?>
                                </label>
    
                                <input type="file"
                                    name="<?php echo e($key); ?>"
                                    id="edit_<?php echo e($key); ?>"
                                    class="hidden"
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    onchange="validateEditFile(this)">
    
                                <label for="edit_<?php echo e($key); ?>"
                                    class="flex items-center gap-2 px-4 py-3 border-2 border-dashed
                                           rounded-lg cursor-pointer hover:border-[#31694E]
                                           transition text-sm text-gray-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6
                                               L16 6a5 5 0 011 9.9M15 13l-3-3
                                               m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <span class="file-name-edit">Pilih file</span>
                                </label>
    
                                <?php if($student->documents && $student->documents->$key): ?>
                                    <button type="button"
                                        onclick="viewDocument('<?php echo e(asset($student->documents->$key)); ?>', '<?php echo e($label); ?>')"
                                        class="mt-2 text-xs text-blue-600 hover:underline font-medium">
                                        Lihat dokumen saat ini
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    
                    </div>
                </div>
            </form>
    
            <!-- FOOTER -->
            <div
                class="flex-shrink-0 border-t bg-white
                       px-4 sm:px-6 py-3 sm:py-4
                       flex justify-end gap-3">
    
                <button type="button"
                    onclick="closeEditDokumenModal()"
                    class="px-4 sm:px-6 py-2.5 bg-red-600 hover:bg-red-700
                           text-white rounded-lg text-sm font-medium transition">
                    Batal
                </button>
    
                <button type="button"
                    onclick="document.getElementById('editDokumenForm').submit()"
                    class="px-4 sm:px-6 py-2.5 bg-[#31694E] hover:bg-[#2a5a42]
                           text-white rounded-lg text-sm font-medium
                           flex items-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan
                </button>
            </div>
        </div>
    </div>



    <!-- MODAL PREVIEW DOKUMEN -->
    <div id="documentPreviewModal" class="fixed inset-0 hidden items-center justify-center z-[60]">
        <div class="absolute inset-0 bg-black bg-opacity-70 backdrop-blur-sm" onclick="closeDocumentPreview()"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-[95%] max-w-5xl max-h-[90vh] overflow-hidden">
            <div
                class="sticky top-0 bg-white p-4 border-b border-gray-200 rounded-t-2xl z-10 flex items-center justify-between">
                <h3 id="documentTitle" class="text-xl font-bold text-gray-800"></h3>
                <button onclick="closeDocumentPreview()" class="text-gray-500 hover:text-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
            <div class="p-6 overflow-auto max-h-[calc(90vh-80px)]" id="documentContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center py-8 text-gray-600 text-sm">
        <p>© Sistem Informasi Pendaftaran Siswa</p>
        <p class="mt-1">Terima kasih atas kepercayaan Anda</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pilihan1Select = document.querySelector('select[name="pilihan_1"]');
            const pilihan2Select = document.querySelector('select[name="pilihan_2"]');
            const jalurContainer = document.getElementById('jalurContainerEdit');
            const sumberSelect = document.getElementById('sumberInformasiEdit');
            const informasiContainer = document.getElementById('informasiLainnyaContainerEdit');
    
            function toggleJalur() {
                if (jalurContainer) {
                    const pilihan1 = pilihan1Select.value;
                    const pilihan2 = pilihan2Select.value;
                    const manOption = "MAN 4 Jombang";
    
                    if (pilihan1 === manOption || pilihan2 === manOption) {
                        jalurContainer.style.display = 'block';
                    } else {
                        jalurContainer.style.display = 'none';
                    }
                }
            }
    
            if (pilihan1Select) {
                pilihan1Select.addEventListener('change', toggleJalur);
            }
            if (pilihan2Select) {
                pilihan2Select.addEventListener('change', toggleJalur);
            }
    
            if (sumberSelect) {
                sumberSelect.addEventListener('change', function() {
                    if (this.value === 'Lainnya') {
                        informasiContainer.style.display = 'block';
                    } else {
                        informasiContainer.style.display = 'none';
                    }
                });
            }
        });
        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        function openEditModal() {
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        // Validasi file untuk Edit Dokumen dengan limit 1MB
        function validateEditFile(input) {
            const label = input.nextElementSibling;
            const fileNameSpan = label.querySelector('.file-name-edit');
            const maxSizeMB = 1;
            const maxSizeBytes = maxSizeMB * 1024 * 1024;

            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                const fileSize = (input.files[0].size / 1024 / 1024).toFixed(2);

                // Cek ukuran file
                if (input.files[0].size > maxSizeBytes) {
                    // Tampilkan error message dengan link compress
                    const errorDiv = document.createElement('div');
                    errorDiv.className =
                        'bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mt-3 flex items-start gap-3 error-message-edit';
                    errorDiv.innerHTML = `
                <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0v2m0-2h2m-2 0h-2m8-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="flex-1">
                    <p class="text-red-800 font-semibold text-sm">Ukuran file terlalu besar!</p>
                    <p class="text-red-700 text-xs mt-1">File "${fileName}" (${fileSize} MB) melebihi batas maksimal ${maxSizeMB}MB.</p>
                    <p class="text-red-700 text-xs mt-2">Silakan compress file Anda terlebih dahulu: <a href="https://www.iloveimg.com/compress-image" target="_blank" class="underline font-semibold hover:text-red-900">Compress Image di sini</a></p>
                </div>
            `;

                    // Hapus error sebelumnya jika ada
                    const oldError = label.parentElement.querySelector('.error-message-edit');
                    if (oldError) oldError.remove();

                    label.parentElement.appendChild(errorDiv);

                    // Reset input dan label
                    input.value = '';
                    fileNameSpan.textContent = 'Pilih file';
                    fileNameSpan.classList.add('placeholder');
                    label.classList.remove('has-file');
                } else {
                    // File valid - hapus error jika ada
                    const oldError = label.parentElement.querySelector('.error-message-edit');
                    if (oldError) oldError.remove();

                    fileNameSpan.textContent = fileName + ' (' + fileSize + ' MB)';
                    fileNameSpan.classList.remove('placeholder');
                    label.classList.add('has-file');
                }
            } else {
                // Hapus error jika user membatalkan pemilihan file
                const oldError = label.parentElement.querySelector('.error-message-edit');
                if (oldError) oldError.remove();

                fileNameSpan.textContent = 'Pilih file';
                fileNameSpan.classList.add('placeholder');
                label.classList.remove('has-file');
            }
        }

        // Fungsi modal yang sudah ada
        function closeEditDokumenModal() {
            document.getElementById('editDokumenModal').classList.add('hidden');
            document.getElementById('editDokumenModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        function openEditDokumenModal() {
            document.getElementById('editDokumenModal').classList.remove('hidden');
            document.getElementById('editDokumenModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function viewDocument(url, title) {
            const modal = document.getElementById('documentPreviewModal');
            const titleElement = document.getElementById('documentTitle');
            const contentElement = document.getElementById('documentContent');

            titleElement.textContent = title;

            // Check file extension
            const extension = url.split('.').pop().toLowerCase();

            if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {
                // Display image
                contentElement.innerHTML = `
            <div class="flex justify-center items-center">
                <img src="${url}" alt="${title}" class="max-w-full h-auto rounded-lg shadow-lg">
            </div>
        `;
            } else if (extension === 'pdf') {
                // Display PDF
                contentElement.innerHTML = `
            <iframe src="${url}" class="w-full h-[70vh] rounded-lg shadow-lg" frameborder="0"></iframe>
        `;
            } else {
                // Unsupported format
                contentElement.innerHTML = `
            <div class="text-center py-8">
                <p class="text-gray-600 mb-4">Format file tidak dapat ditampilkan di preview.</p>
                <a href="${url}" target="_blank" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Download File
                </a>
            </div>
        `;
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDocumentPreview() {
            const modal = document.getElementById('documentPreviewModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openEditModal() {
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
        }

        function openModal(src, title) {
            document.getElementById('docModal').classList.remove('hidden');
            document.getElementById('docModal').classList.add('flex');
            document.getElementById('modalImage').src = src;
            document.getElementById('modalTitle').textContent = title;
        }

        function closeModal() {
            document.getElementById('docModal').classList.add('hidden');
            document.getElementById('docModal').classList.remove('flex');
        }

        function openModal(src, title = '') {
            const modal = document.getElementById('docModal');
            const img = document.getElementById('modalImage');
            const modalTitle = document.getElementById('modalTitle');

            img.src = src;
            modalTitle.textContent = title;

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            // Auto scroll ke modal
            modal.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        function closeModal() {
            const modal = document.getElementById('docModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app_form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/biodata/biodata.blade.php ENDPATH**/ ?>