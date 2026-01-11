<div class="flex flex-col sm:flex-row gap-4 justify-between items-center bg-white rounded-2xl shadow-lg p-6">
    <div class="text-sm text-gray-600">
        <p class="font-medium"><?php echo e($tipsText ?? '💡 Tips: Pastikan semua data terisi dengan benar'); ?></p>
        <p class="text-xs mt-1">Field bertanda <span class="text-red-500">*</span> wajib diisi</p>
    </div>
    <button type="submit"
        class="bg-[#31694E] hover:bg-green-800 text-white px-8 py-4 rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all flex items-center gap-2 w-full sm:w-auto justify-center">
        <span><?php echo e($buttonText ?? 'Selanjutnya'); ?></span>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
        </svg>
    </button>
</div><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/form-submit.blade.php ENDPATH**/ ?>