

<?php $__env->startSection('title', 'Cetak Bukti Pendaftaran'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-start justify-center px-3 sm:px-4 py-8 sm:py-12">
    <div
        class="w-full max-w-lg
               bg-[#31694E]/10 border border-[#31694E]/30
               rounded-2xl shadow-xl
               p-4 sm:p-6">

        <!-- Judul -->
        <h1 class="text-2xl sm:text-3xl font-extrabold text-center text-[#31694E]">
            Bukti Pendaftaran
        </h1>
        <p class="text-center mt-1 mb-6 font-semibold text-[#31694E] text-sm sm:text-base">
            PPDB Online
        </p>

        <!-- Foto Siswa -->
        <div class="flex justify-center mb-6">
            <div class="p-1 rounded-xl shadow-inner bg-white">
                <img src="<?php echo e(asset($student->foto)); ?>"
                     alt="Foto Siswa"
                     class="w-28 h-36 sm:w-32 sm:h-40
                            object-cover rounded-lg border-2">
            </div>
        </div>

        <!-- Informasi Siswa -->
        <div class="space-y-3">
            <!-- Item -->
            <div class="bg-white rounded-lg shadow-sm p-3">
                <p class="text-xs text-gray-500">No Registrasi</p>
                <p class="font-semibold text-sm sm:text-base break-all">
                    <?php echo e($student->registration_number); ?>

                </p>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-3">
                <p class="text-xs text-gray-500">Nama</p>
                <p class="font-semibold text-sm sm:text-base">
                    <?php echo e($student->nama); ?>

                </p>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-3">
                <p class="text-xs text-gray-500">Jenjang</p>
                <p class="font-semibold text-sm sm:text-base">
                    <?php echo e($student->jenjang); ?>

                </p>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-3">
                <p class="text-xs text-gray-500">Pilihan Prioritas 1</p>
                <p class="font-semibold text-sm sm:text-base break-words">
                    <?php echo e($student->choice?->pilihan_1 ?? '-'); ?>

                </p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-3">
                <p class="text-xs text-gray-500">Pilihan Prioritas 2</p>
                <p class="font-semibold text-sm sm:text-base break-words">
                    <?php echo e($student->choice?->pilihan_2 ?? '-'); ?>

                </p>
            </div>
        </div>

        <!-- Tombol -->
        <div
            class="mt-8 flex flex-col sm:flex-row gap-3 sm:gap-4 sm:justify-between">

            <a href="<?php echo e(route('biodata', $student->id)); ?>"
               class="w-full sm:w-auto text-center
                      px-6 py-3
                      bg-red-600 text-white font-semibold
                      rounded-lg shadow
                      hover:bg-red-500 transition">
                Kembali
            </a>

            <a href="<?php echo e(route('students.download', $student->id)); ?>"
               class="w-full sm:w-auto text-center
                      px-6 py-3
                      bg-green-700 text-white font-semibold
                      rounded-lg shadow
                      hover:bg-green-600 transition">
                Unduh PDF
            </a>
        </div>

        <!-- Footer -->
        <p class="text-center text-[#31694E] text-xs sm:text-sm mt-10">
            © Sistem PPDB Online – Simpan bukti ini untuk keperluan administrasi
        </p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app_user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/biodata/cetak.blade.php ENDPATH**/ ?>