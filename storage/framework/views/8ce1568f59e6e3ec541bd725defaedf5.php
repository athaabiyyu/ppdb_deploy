
<style>
    @keyframes fadeInBlur {
        from { opacity: 0; transform: translateY(8px); filter: blur(4px); }
        to { opacity: 1; transform: translateY(0); filter: blur(0); }
    }
    .animate-header {
        animation: fadeInBlur 0.5s ease-out forwards;
    }
</style>

<div class="max-w-5xl mx-auto px-4 pt-6 pb-4 md:pt-12 md:pb-10 transition-all">
    <div class="relative animate-header">
        <div class="absolute -left-4 top-0 bottom-0 w-1.5 bg-[#31694E] rounded-full hidden md:block opacity-80"></div>
        
        <div class="flex flex-col gap-1 md:gap-2">
            <div class="flex items-center gap-2 mb-0.5 md:mb-1">
                <span class="px-2 py-0.5 rounded-full bg-[#31694E]/10 text-[#31694E] text-[9px] md:text-[10px] font-bold uppercase tracking-wider">
                    <?php echo e($category ?? 'Formulir'); ?>

                </span>
                <div class="h-px w-6 md:w-8 bg-[#31694E]/20"></div>
            </div>

            <h1 class="text-2xl md:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
                <?php echo e($title ?? 'Form Pendaftaran'); ?><span class="text-[#31694E]">.</span>
            </h1>

            <p class="text-xs md:text-lg text-gray-500 max-w-2xl leading-snug md:leading-relaxed">
                <?php echo e($description ?? 'Mohon lengkapi formulir berikut dengan informasi yang akurat.'); ?>

            </p>
        </div>
    </div>
    
    <div class="mt-3 md:mt-8 h-px w-full bg-gradient-to-r from-gray-200 via-gray-100 to-transparent"></div>
</div><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/components/form-header.blade.php ENDPATH**/ ?>