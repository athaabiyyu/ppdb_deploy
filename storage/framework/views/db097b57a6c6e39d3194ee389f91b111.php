

<?php $__env->startSection('title', "Formulir Upload Dokumen | Yayasan Mamba'ul Ma'arif"); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('components.form-navbar', [
        'currentStep' => 3, 
        'stepTitle' => 'Upload Dokumen'
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('components.form-header', [
        'title' => 'Formulir Dokumen',
        'description' => 'Mohon lengkapi formulir berikut dengan informasi yang akurat'
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="max-w-5xl mx-auto px-4 py-2">
        <div class="hidden md:block">
            <?php echo $__env->make('components.form-progress', ['currentStep' => 3], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <!-- Info Box -->
        <div id="infoBox" class="mx-auto mb-8">
            <div
                class="relative bg-orange-50 border-l-4 border-orange-500
                       p-4 md:p-6 rounded-xl">
        
                <!-- Close Button -->
                <button type="button"
                    onclick="document.getElementById('infoBox').style.display='none'"
                    class="absolute top-3 right-3 text-orange-500 hover:text-orange-700
                           transition text-xl leading-none">
                    &times;
                </button>
        
                <div class="flex items-start gap-3 pr-6">
                    <!-- Icon -->
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-orange-500 flex-shrink-0 mt-0.5"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01
                               M21 12a9 9 0 11-18 0
                               9 9 0 0118 0z" />
                    </svg>
        
                    <!-- Content -->
                    <div>
                        <h3 class="font-bold text-orange-900 text-sm md:text-base mb-1">
                            Informasi Penting:
                        </h3>
        
                        <ul
                            class="text-[11px] md:text-sm text-orange-800
                                   space-y-1.5 list-disc list-inside leading-relaxed">
                            <li>Pastikan dokumen jelas dan dapat dibaca</li>
                            <li>
                                Format:
                                <span class="font-bold">JPG, PNG</span>
                                (Maks <span class="font-bold">1MB</span>)
                            </li>
                            <li>
                                Gunakan
                                <a href="https://www.iloveimg.com/compress-image"
                                   target="_blank"
                                   class="text-blue-600 underline font-medium">
                                    tools compress
                                </a>
                                jika file terlalu besar
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <form action="<?php echo e(route('form.dokumen.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="session_id" value="<?php echo e($id); ?>">

            <!-- Section 1: Dokumen Wajib -->
            <?php $__env->startComponent('components.form-section', [
                'title' => 'Dokumen Wajib',
                'subtitle' => 'Wajib diupload untuk melanjutkan',
                'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>'
            ]); ?>
                <div class="space-y-5">
                    <!-- KK -->
                    <?php echo $__env->make('components.form-file-input', [
                        'name' => 'kk',
                        'label' => 'Kartu Keluarga (KK)',
                        'placeholder' => 'Pilih file JPG, atau PNG',
                        'accept' => '.jpg,.jpeg,.png',
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- Akte -->
                    <?php echo $__env->make('components.form-file-input', [
                        'name' => 'akte',
                        'label' => 'Akte Kelahiran',
                        'placeholder' => 'Pilih file JPG, atau PNG',
                        'accept' => '.jpg,.jpeg,.png',
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- Foto Anak -->
                    <?php echo $__env->make('components.form-file-input', [
                        'name' => 'foto_anak',
                        'label' => 'Foto Anak 3x4 (Background Merah)',
                        'placeholder' => 'Pilih file JPG atau PNG',
                        'accept' => '.jpg,.jpeg,.png',
                        'required' => true,
                        'icon' => '<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php echo $__env->renderComponent(); ?>

            <!-- Section 2: Dokumen Identitas Orang Tua -->
            <?php $__env->startComponent('components.form-section', [
                'title' => 'Identitas Orang Tua',
                'subtitle' => 'KTP Ayah dan Ibu',
                'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>'
            ]); ?>
                <div class="space-y-5">
                    <!-- KTP Ayah -->
                    <?php echo $__env->make('components.form-file-input', [
                        'name' => 'ktp_ayah',
                        'label' => 'KTP Ayah',
                        'placeholder' => 'Pilih file JPG, atau PNG',
                        'accept' => '.jpg,.jpeg,.png',
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- KTP Ibu -->
                    <?php echo $__env->make('components.form-file-input', [
                        'name' => 'ktp_ibu',
                        'label' => 'KTP Ibu',
                        'placeholder' => 'Pilih file JPG, atau PNG',
                        'accept' => '.jpg,.jpeg,.png',
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php echo $__env->renderComponent(); ?>

            <!-- Section 4: Dokumen Tambahan (Opsional) -->
            <?php $__env->startComponent('components.form-section', [
                'title' => 'Dokumen Tambahan',
                'subtitle' => 'Upload jika tersedia (Opsional)',
                'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
            ]); ?>
                <div class="space-y-5">
                    <!-- Sertifikat Prestasi -->
                    <?php echo $__env->make('components.form-file-input', [
                        'name' => 'prestasi',
                        'label' => 'Sertifikat Prestasi',
                        'sublabel' => '(Akademik/Non-akademik)',
                        'placeholder' => 'Pilih file JPG, atau PNG',
                        'accept' => '.jpg,.jpeg,.png',
                        'required' => false
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- KIP/PKH/KKS/SKTM -->
                    <?php echo $__env->make('components.form-file-input', [
                        'name' => 'kip_pkh',
                        'label' => 'KIP/PKH/KKS/SKTM',
                        'sublabel' => '(Jika memiliki)',
                        'placeholder' => 'Pilih file JPG, atau PNG',
                        'accept' => '.jpg,.jpeg,.png',
                        'required' => false
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php echo $__env->renderComponent(); ?>

            <!-- Submit Button -->
            <?php echo $__env->make('components.form-submit', [
                'buttonText' => 'Kirim & Lihat Ringkasan',
                'tipsText' => '🎉 Langkah terakhir! Upload dokumen untuk menyelesaikan pendaftaran',
                'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        function updateFileName(input) {
            const label = input.nextElementSibling;
            const fileNameSpan = label.querySelector('.file-name');
            const maxSizeMB = 1;
            const maxSizeBytes = maxSizeMB * 1024 * 1024;

            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                const fileSize = (input.files[0].size / 1024 / 1024).toFixed(2);

                // Cek ukuran file
                if (input.files[0].size > maxSizeBytes) {
                    // Tampilkan error message dengan link compress
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mt-2 flex items-start gap-3';
                    errorDiv.innerHTML = `
                <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0v2m0-2h2m-2 0h-2m8-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-red-800 font-semibold text-sm">Ukuran file terlalu besar!</p>
                    <p class="text-red-700 text-xs mt-1">File "${fileName}" (${fileSize} MB) melebihi batas maksimal ${maxSizeMB}MB.</p>
                    <p class="text-red-700 text-xs mt-2">Silakan compress file Anda terlebih dahulu: <a href="https://www.iloveimg.com/compress-image" target="_blank" class="underline font-semibold hover:text-red-900">Compress Image di sini</a></p>
                </div>
            `;

                    // Hapus error sebelumnya jika ada
                    const oldError = label.parentElement.querySelector('.error-message');
                    if (oldError) oldError.remove();

                    label.parentElement.appendChild(errorDiv);
                    errorDiv.classList.add('error-message');

                    // Reset input dan label
                    input.value = '';
                    fileNameSpan.textContent = 'Pilih file JPG, atau PNG';
                    fileNameSpan.classList.add('placeholder');
                    label.classList.remove('has-file');
                } else {
                    // File valid - hapus error jika ada
                    const oldError = label.parentElement.querySelector('.error-message');
                    if (oldError) oldError.remove();

                    fileNameSpan.textContent = fileName + ' (' + fileSize + ' MB)';
                    fileNameSpan.classList.remove('placeholder');
                    label.classList.add('has-file');
                }
            } else {
                // Hapus error jika user membatalkan pemilihan file
                const oldError = label.parentElement.querySelector('.error-message');
                if (oldError) oldError.remove();

                fileNameSpan.textContent = 'Pilih file JPG, atau PNG';
                fileNameSpan.classList.add('placeholder');
                label.classList.remove('has-file');
            }
        }
        
        // Scroll to error if exists
        const alertError = document.getElementById('alert-error');
        if (alertError) {
            alertError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app_form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/form-ppdb/form-dokumen.blade.php ENDPATH**/ ?>