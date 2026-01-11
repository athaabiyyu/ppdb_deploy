

<?php $__env->startSection('title', "Formulir Data Orang Tua | Yayasan Mamba'ul Ma'arif"); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('components.form-navbar', [
        'currentStep' => 2, 
        'stepTitle' => 'Data Orang Tua'
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('components.form-header', [
        'title' => 'Formulir Data Orang Tua',
        'description' => 'Mohon lengkapi formulir berikut dengan informasi yang akurat'
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="max-w-5xl mx-auto px-4 py-4">
        <div class="hidden md:block">
            <?php echo $__env->make('components.form-progress', ['currentStep' => 2], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        
        <?php if($errors->any()): ?>
            <?php echo $__env->make('components.form-error-alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>

        <!-- Info Jika Tinggal dengan Wali -->
        <?php if(session('ppdb_registration.data_pribadi.tinggal_dengan') === 'Wali' && $showWaliAlert): ?>
            <div class="mx-auto mb-4">
                <div id="alert-wali" class="bg-orange-50 border-l-4 border-orange-500 p-4 md:p-6 rounded-lg transition-opacity duration-300">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-orange-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="flex-1">
                            <p class="text-xs text-orange-700 mt-1">
                                Data wali sudah tersimpan. Silakan lengkapi data orang tua kandung di bawah ini.
                            </p>
                        </div>
                        <button type="button" onclick="closeAlert()" class="text-orange-500 hover:text-orange-700 flex-shrink-0">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <form action="<?php echo e(route('form.ortu.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="session_id" value="<?php echo e($id); ?>">

            <!-- Section 1: Data Ayah -->
            <?php $__env->startComponent('components.form-section', [
                'title' => 'Data Ayah Kandung',
                'subtitle' => 'Informasi lengkap mengenai ayah kandung calon siswa',
                'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>'
            ]); ?>
                <div class="grid grid-cols-1 gap-6">
                    <!-- Nama Lengkap Ayah -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'nama_ayah',
                        'label' => 'Nama Lengkap',
                        'placeholder' => 'Tuliskan nama lengkap',
                        'value' => old('nama_ayah'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- NIK Ayah -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'nik_ayah',
                        'label' => 'NIK',
                        'placeholder' => 'Tuliskan nomor NIK',
                        'type' => 'text',
                        'maxlength' => '16',
                        'value' => old('nik_ayah'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <!-- Tempat Lahir Ayah -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'tempat_lahir_ayah',
                        'label' => 'Tempat Lahir',
                        'placeholder' => 'Contoh: Jakarta',
                        'value' => old('tempat_lahir_ayah'),
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- Tanggal Lahir Ayah -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'tanggal_lahir_ayah',
                        'label' => 'Tanggal Lahir',
                        'type' => 'date',
                        'value' => old('tanggal_lahir_ayah'),
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="grid grid-cols-1 gap-6 mt-6">
                    <!-- Pendidikan Terakhir -->
                    <?php echo $__env->make('components.form-select', [
                        'name' => 'pendidikan_ayah',
                        'label' => 'Pendidikan Terakhir',
                        'placeholder' => 'Pilih pendidikan terakhir',
                        'options' => $pendidikanOptions ?? [],
                        'selected' => old('pendidikan_ayah'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- Status Ayah -->
                    <?php echo $__env->make('components.form-select', [
                        'name' => 'status_ayah',
                        'label' => 'Status',
                        'placeholder' => 'Pilih status',
                        'options' => ['Hidup' => 'Masih Hidup', 'Meninggal' => 'Meninggal Dunia'],
                        'selected' => old('status_ayah'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <!-- Pekerjaan -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'pekerjaan_ayah',
                        'label' => 'Pekerjaan',
                        'placeholder' => 'Contoh: Wiraswasta',
                        'value' => old('pekerjaan_ayah'),
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- Penghasilan -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'penghasilan_ayah',
                        'label' => 'Penghasilan per Bulan',
                        'placeholder' => 'Contoh: 5.000.000',
                        'value' => old('penghasilan_ayah'),
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="grid grid-cols-1 gap-6 mt-6">
                    <!-- No HP Ayah -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'hp_ayah',
                        'label' => 'No. HP Ayah',
                        'placeholder' => 'Contoh: 08123456789',
                        'value' => old('hp_ayah'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php echo $__env->renderComponent(); ?>

            <!-- Section 2: Data Ibu -->
            <?php $__env->startComponent('components.form-section', [
                'title' => 'Data Ibu Kandung',
                'subtitle' => 'Informasi lengkap mengenai ibu kandung calon siswa',
                'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>'
            ]); ?>
                <div class="grid grid-cols-1 gap-6">
                    <!-- Nama Lengkap Ibu -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'nama_ibu',
                        'label' => 'Nama Lengkap',
                        'placeholder' => 'Tuliskan nama lengkap',
                        'value' => old('nama_ibu'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- NIK Ibu -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'nik_ibu',
                        'label' => 'NIK',
                        'placeholder' => 'Tuliskan nomor NIK',
                        'type' => 'text',
                        'maxlength' => '16',
                        'value' => old('nik_ibu'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <!-- Tempat Lahir Ibu -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'tempat_lahir_ibu',
                        'label' => 'Tempat Lahir',
                        'placeholder' => 'Contoh: Surabaya',
                        'value' => old('tempat_lahir_ibu'),
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- Tanggal Lahir Ibu -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'tanggal_lahir_ibu',
                        'label' => 'Tanggal Lahir',
                        'type' => 'date',
                        'value' => old('tanggal_lahir_ibu'),
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="grid grid-cols-1 gap-6 mt-6">
                    <!-- Pendidikan Terakhir -->
                    <?php echo $__env->make('components.form-select', [
                        'name' => 'pendidikan_ibu',
                        'label' => 'Pendidikan Terakhir',
                        'placeholder' => 'Pilih pendidikan terakhir',
                        'options' => $pendidikanOptions ?? [],
                        'selected' => old('pendidikan_ibu'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- Status Ibu -->
                    <?php echo $__env->make('components.form-select', [
                        'name' => 'status_ibu',
                        'label' => 'Status',
                        'placeholder' => 'Pilih status',
                        'options' => ['Hidup' => 'Masih Hidup', 'Meninggal' => 'Meninggal Dunia'],
                        'selected' => old('status_ibu'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <!-- Pekerjaan Ibu -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'pekerjaan_ibu',
                        'label' => 'Pekerjaan',
                        'placeholder' => 'Contoh: Guru',
                        'value' => old('pekerjaan_ibu'),
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- Penghasilan Ibu -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'penghasilan_ibu',
                        'label' => 'Penghasilan per Bulan',
                        'placeholder' => 'Contoh: 3.000.000',
                        'value' => old('penghasilan_ibu'),
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="grid grid-cols-1 gap-6 mt-6">
                    <!-- No HP Ibu -->
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'hp_ibu',
                        'label' => 'No. HP Ibu',
                        'placeholder' => 'Contoh: 08123456789',
                        'value' => old('hp_ibu'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php echo $__env->renderComponent(); ?>

            <!-- Section 3: Alamat -->
            <?php $__env->startComponent('components.form-section', [
                'title' => 'Alamat Lengkap',
                'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>'
            ]); ?>
                <div class="space-y-6">
                    <!-- Alamat KK -->
                    <?php echo $__env->make('components.form-textarea', [
                        'name' => 'alamat_kk',
                        'label' => 'Alamat Sesuai Kartu Keluarga (KK)',
                        'placeholder' => 'Tuliskan alamat lengkap sesuai Kartu Keluarga',
                        'rows' => 2,
                        'value' => old('alamat_kk'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- Alamat Domisili -->
                    <?php echo $__env->make('components.form-textarea', [
                        'name' => 'alamat',
                        'label' => 'Alamat Domisili Saat Ini',
                        'placeholder' => 'Tuliskan alamat domisili',
                        'rows' => 2,
                        'value' => old('alamat'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Desa / Kelurahan -->
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'desa',
                            'label' => 'Desa / Kelurahan',
                            'placeholder' => 'Tuliskan desa/kelurahan',
                            'value' => old('desa'),
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <!-- Kecamatan -->
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'kecamatan',
                            'label' => 'Kecamatan',
                            'placeholder' => 'Tuliskan kecamatan',
                            'value' => old('kecamatan'),
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <!-- Kabupaten / Kota -->
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'kabupaten',
                            'label' => 'Kabupaten / Kota',
                            'placeholder' => 'Tuliskan kabupaten/kota',
                            'value' => old('kabupaten'),
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <!-- Provinsi -->
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'provinsi',
                            'label' => 'Provinsi',
                            'placeholder' => 'Tuliskan provinsi',
                            'value' => old('provinsi'),
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <!-- Kode Pos -->
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'kode_pos',
                            'label' => 'Kode Pos',
                            'placeholder' => 'Tuliskan kode pos',
                            'type' => 'text',
                            'maxlength' => '5',
                            'value' => old('kode_pos'),
                            'required' => true,
                            'fullWidth' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </div>
            <?php echo $__env->renderComponent(); ?>

            <!-- Submit Button -->
            <?php echo $__env->make('components.form-submit', [
                'buttonText' => 'Selanjutnya (Upload Dokumen)',
                'tipsText' => '💡 Tips: Pastikan data orang tua terisi dengan lengkap dan benar'
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        let autoCloseTimer;
        
        function closeAlert() {
            const alert = document.getElementById('alert-wali');
            if (alert) {
                if (autoCloseTimer) {
                    clearTimeout(autoCloseTimer);
                }
                
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.remove();
                }, 300);
            }
        }
    
        document.addEventListener('DOMContentLoaded', function() {
            const alertWali = document.getElementById('alert-wali');
            
            if (!alertWali) {
                return;
            }
            
            alertWali.style.transition = 'opacity 0.3s ease-in-out';
            alertWali.style.opacity = '1';
            alertWali.style.display = 'block';
    
            autoCloseTimer = setTimeout(() => {
                alertWali.style.opacity = '0';
                
                setTimeout(() => {
                    if (alertWali.parentElement) {
                        alertWali.remove();
                    }
                }, 300);
            }, 3000);
        });
    
        document.addEventListener('DOMContentLoaded', function() {
            const alertError = document.getElementById('alert-error');
            if (alertError) {
                alertError.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app_form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/form-ppdb/form-ortu.blade.php ENDPATH**/ ?>