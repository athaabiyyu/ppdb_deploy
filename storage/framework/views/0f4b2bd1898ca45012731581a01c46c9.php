

<?php $__env->startSection('title', "Formulir Data Siswa | Yayasan Mamba'ul Ma'arif"); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('components.form-navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
    <?php echo $__env->make('components.form-header', [
        'title' => 'Formulir Data Siswa',
        'description' => 'Mohon lengkapi formulir berikut dengan informasi yang akurat'
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
    <div class="max-w-5xl mx-auto px-4 pt-2 pb-4">
 
        <div class="hidden md:block">
            <?php echo $__env->make('components.form-progress', ['currentStep' => 1], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        
        <?php if($errors->any()): ?>
            <?php echo $__env->make('components.form-error-alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>

        <form action="<?php echo e(route('form.data.pribadi.store', ['id' => $id])); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo e($id); ?>">
            <input type="hidden" name="jenjang" value="<?php echo e($jenjang); ?>">

            <?php $__env->startComponent('components.form-section', [
                'title' => 'Identitas Diri',
                'subtitle' => 'Sesuai dengan Kartu Keluarga (KK)',
                'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>'
            ]); ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'nama',
                        'label' => 'Nama Lengkap',
                        'placeholder' => 'Tuliskan nama lengkap sesuai Kartu Keluarga',
                        'value' => $nama ?? '',
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:col-span-2">
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'no_kk',
                            'label' => 'No. Kartu Keluarga',
                            'placeholder' => 'Tuliskan nomor Kartu Keluarga',
                            'type' => 'number',
                            'maxlength' => '16',
                            'value' => $no_kk ?? '',
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'nik',
                            'label' => 'NIK',
                            'placeholder' => 'Tuliskan NIK',
                            'type' => 'number',
                            'maxlength' => '16',
                            'value' => $nik ?? '',
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'nisn',
                            'label' => 'NISN',
                            'placeholder' => 'Tuliskan NISN',
                            'type' => 'number',
                            'value' => $nisn ?? '',
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>

                    <?php echo $__env->make('components.form-input', [
                        'name' => 'tempat_lahir',
                        'label' => 'Tempat Lahir',
                        'placeholder' => 'Contoh: Bali',
                        'value' => $tempat_lahir ?? '',
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'tanggal_lahir',
                        'label' => 'Tanggal Lahir',
                        'type' => 'date',
                        'value' => $tanggal_lahir ?? '',
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <?php echo $__env->make('components.form-select', [
                        'name' => 'jenis_kelamin',
                        'label' => 'Jenis Kelamin',
                        'placeholder' => 'Pilih jenis kelamin',
                        'options' => ['L' => 'Laki-laki', 'P' => 'Perempuan'],
                        'selected' => $jenis_kelamin ?? '',
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <?php echo $__env->make('components.form-input', [
                        'name' => 'agama',
                        'label' => 'Agama',
                        'placeholder' => 'Masukkan agama anda',
                        'value' => $agama ?? '',
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php echo $__env->renderComponent(); ?>

            <?php $__env->startComponent('components.form-section', [
                'title' => 'Minat & Bakat',
                'subtitle' => 'Potensi dan hobi calon siswa',
                'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>'
            ]); ?>
                <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'hobi',
                        'label' => 'Hobi',
                        'placeholder' => 'Contoh: Basket',
                        'value' => $hobi ?? '',
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'cita_cita',
                        'label' => 'Cita-cita',
                        'placeholder' => 'Contoh: Dokter',
                        'value' => $cita_cita ?? '',
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php echo $__env->renderComponent(); ?>

            <?php $__env->startComponent('components.form-section', [
                'title' => 'Informasi Keluarga',
                'subtitle' => 'Status tempat tinggal dan saudara',
                'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>'
            ]); ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'anak_ke',
                        'label' => 'Anak ke-',
                        'type' => 'number',
                        'min' => '1',
                        'placeholder' => '0',
                        'value' => $anak_ke ?? '',
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'jumlah_saudara',
                        'label' => 'Jumlah Saudara',
                        'type' => 'number',
                        'min' => '0',
                        'placeholder' => '0',
                        'value' => $jumlah_saudara ?? '',
                        'required' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <?php echo $__env->make('components.form-select', [
                        'name' => 'tinggal_dengan',
                        'id' => 'tinggal_dengan',
                        'label' => 'Tinggal Dengan',
                        'placeholder' => 'Sekarang tinggal dengan',
                        'options' => ['Orang Tua' => 'Orang Tua', 'Wali' => 'Wali'],
                        'selected' => $tinggal_dengan ?? '',
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php echo $__env->renderComponent(); ?>

            <div id="section_wali" class="hidden">
                <?php $__env->startComponent('components.form-section', [
                    'title' => 'Data Wali',
                    'subtitle' => 'Hanya diisi jika tidak tinggal dengan orang tua',
                    'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>'
                ]); ?>
                    <div class="space-y-6 mb-6">
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'nama_wali',
                            'label' => 'Nama Lengkap Wali',
                            'placeholder' => 'Tuliskan nama lengkap wali',
                            'value' => old('nama_wali'),
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <?php echo $__env->make('components.form-input', [
                            'name' => 'nik_wali',
                            'label' => 'NIK Wali',
                            'placeholder' => 'Tuliskan NIK wali',
                            'type' => 'text',
                            'maxlength' => '16',
                            'value' => old('nik_wali'),
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <?php echo $__env->make('components.form-select', [
                            'name' => 'pendidikan_wali',
                            'label' => 'Pendidikan Terakhir',
                            'placeholder' => 'Pilih pendidikan terakhir',
                            'options' => $pendidikanOptions ?? [],
                            'selected' => old('pendidikan_wali'),
                            'required' => true,
                            'fullWidth' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'tempat_lahir_wali',
                            'label' => 'Tempat Lahir Wali',
                            'placeholder' => 'Contoh: Surabaya',
                            'value' => old('tempat_lahir_wali'),
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <?php echo $__env->make('components.form-input', [
                            'name' => 'tanggal_lahir_wali',
                            'label' => 'Tanggal Lahir Wali',
                            'type' => 'date',
                            'value' => old('tanggal_lahir_wali'),
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'pekerjaan_wali',
                            'label' => 'Pekerjaan',
                            'placeholder' => 'Contoh: Wiraswasta',
                            'value' => old('pekerjaan_wali'),
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <?php echo $__env->make('components.form-input', [
                            'name' => 'penghasilan_wali',
                            'label' => 'Penghasilan per Bulan',
                            'placeholder' => 'Contoh: Rp 5.000.000',
                            'value' => old('penghasilan_wali'),
                            'required' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>

                    <?php echo $__env->make('components.form-input', [
                        'name' => 'hp_wali',
                        'label' => 'No. HP Wali',
                        'placeholder' => 'Contoh: 08123456789',
                        'value' => old('hp_wali'),
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <h2 class="text-2xl font-bold text-gray-800 mb-4 mt-12">Alamat Wali</h2>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <?php echo $__env->make('components.form-input', [
                                'name' => 'desa_wali',
                                'label' => 'Desa/Kelurahan',
                                'placeholder' => 'Tuliskan desa/kelurahan',
                                'value' => old('desa_wali'),
                                'required' => true
                            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                            <?php echo $__env->make('components.form-input', [
                                'name' => 'kecamatan_wali',
                                'label' => 'Kecamatan',
                                'placeholder' => 'Tuliskan kecamatan',
                                'value' => old('kecamatan_wali'),
                                'required' => true
                            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                            <?php echo $__env->make('components.form-input', [
                                'name' => 'kabupaten_wali',
                                'label' => 'Kabupaten/Kota',
                                'placeholder' => 'Tuliskan kabupaten/kota',
                                'value' => old('kabupaten_wali'),
                                'required' => true
                            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                            <?php echo $__env->make('components.form-input', [
                                'name' => 'provinsi_wali',
                                'label' => 'Provinsi',
                                'placeholder' => 'Tuliskan provinsi',
                                'value' => old('provinsi_wali'),
                                'required' => true
                            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>

                        <?php echo $__env->make('components.form-input', [
                            'name' => 'kode_pos_wali',
                            'label' => 'Kode Pos',
                            'placeholder' => '5 digit kode pos',
                            'type' => 'text',
                            'maxlength' => '5',
                            'value' => old('kode_pos_wali'),
                            'required' => true,
                            'fullWidth' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <?php echo $__env->make('components.form-textarea', [
                            'name' => 'alamat_wali',
                            'label' => 'Alamat Lengkap',
                            'placeholder' => 'Masukkan alamat lengkap wali',
                            'rows' => 2,
                            'value' => old('alamat_wali'),
                            'required' => true,
                            'fullWidth' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                <?php echo $__env->renderComponent(); ?>
            </div>

            <?php $__env->startComponent('components.form-section', [
                'title' => 'Rencana Tempat Tinggal',
                'subtitle' => 'Rencana tempat tinggal saat berada di lembaga',
                'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>'
            ]); ?>
                <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                    <?php echo $__env->make('components.form-select', [
                        'name' => 'rencana_tinggal',
                        'label' => 'Rencana Tempat Tinggal',
                        'placeholder' => 'Pilih rencana tempat tinggal',
                        'options' => ['Asrama' => 'Asrama', 'Rumah' => 'Rumah'],
                        'selected' => $rencana_tinggal ?? '',
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <?php echo $__env->make('components.form-select', [
                        'name' => 'jarak_tempat_tinggal',
                        'label' => 'Jarak ke Sekolah',
                        'placeholder' => 'Pilih jarak ke sekolah',
                        'options' => [
                            '<1 km' => 'Kurang dari 1 km',
                            '1-5 km' => '1-5 km',
                            '>5 km' => 'Lebih dari 5 km'
                        ],
                        'selected' => $jarak_tempat_tinggal ?? '',
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php echo $__env->renderComponent(); ?>

            <?php $__env->startComponent('components.form-section', [
                'title' => 'Sekolah Asal',
                'subtitle' => 'Informasi instansi pendidikan sebelumnya',
                'icon' => '<svg class="w-5 h-5 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>'
            ]); ?>
                <div class="space-y-6">
                    <?php echo $__env->make('components.form-input', [
                        'name' => 'sekolah_asal',
                        'label' => 'Nama Sekolah Asal',
                        'placeholder' => 'Contoh: SD Negeri 1 Malang',
                        'value' => $sekolah_asal ?? '',
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <div>
                        <?php echo $__env->make('components.form-input', [
                            'name' => 'npsn_nsm',
                            'label' => 'NPSN / NSM',
                            'placeholder' => 'Tuliskan nomor Pokok Sekolah Nasional',
                            'value' => $npsn_nsm ?? '',
                            'required' => true,
                            'fullWidth' => true
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <p class="text-xs md:text-sm text-gray-600 mt-2 px-1">
                            Ingin mencek data NPSN sekolah? Kunjungi 
                            <a href="https://referensi.data.kemendikdasmen.go.id/" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                https://referensi.data.kemendikdasmen.go.id/
                            </a>
                        </p>
                    </div>

                    <?php echo $__env->make('components.form-textarea', [
                        'name' => 'alamat_sekolah_asal',
                        'label' => 'Alamat Sekolah Asal',
                        'placeholder' => 'Tuliskan alamat lengkap sekolah asal',
                        'rows' => 3,
                        'value' => $alamat_sekolah_asal ?? '',
                        'required' => true,
                        'fullWidth' => true
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php echo $__env->renderComponent(); ?>

            <?php echo $__env->make('components.form-submit', [
                'buttonText' => 'Selanjutnya',
                'tipsText' => '💡 Tips: Pastikan semua data terisi dengan benar'
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const tinggalDengan = document.getElementById('tinggal_dengan');
        const sectionWali = document.getElementById('section_wali');

        function toggleWaliSection() {
            if (tinggalDengan.value === 'Wali') {
                sectionWali.classList.remove('hidden');
            } else {
                sectionWali.classList.add('hidden');
            }
        }

        tinggalDengan.addEventListener('change', toggleWaliSection);

        window.addEventListener('DOMContentLoaded', toggleWaliSection);
        
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app_form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/form-ppdb/form-data-pribadi.blade.php ENDPATH**/ ?>