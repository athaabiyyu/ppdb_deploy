<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login Admin | Yayasan Mamba'ul Ma'arif</title>

    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/logo_yayasan_64.png')); ?>">

    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-20px)
            }
        }

        .float-animation {
            animation: float 8s ease-in-out infinite;
        }
    </style>
</head>

<body
    class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-[#173d3a] to-slate-900 px-4 overflow-hidden">

    <!-- Background Blur -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-24 left-10 w-80 h-80 bg-emerald-400/10 blur-3xl rounded-full float-animation"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-teal-400/10 blur-3xl rounded-full float-animation"></div>
    </div>

    <div class="relative w-full max-w-md">

        <!-- Header -->
        <div class="text-center my-8">

            <h1 class="text-3xl font-bold text-white mt-4">Admin Panel</h1>
            <p class="text-gray-400 text-sm mt-1">
                PPDB Online Yayasan Mamba'ul Ma'arif Denanyar Jombang
            </p>
        </div>


        <!-- Card -->
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-white/30">

            <!-- Card Header -->
            <div class="bg-[#31694E] p-6 text-center">
                <div
                    class="mx-auto mb-4 flex items-center justify-center">
                    <img src="/assets/logo_yayasan.png" alt="Logo Yayasan" class="w-14 h-14 object-contain">
                </div>
                <h2 class="text-2xl font-bold text-white">Login Administrator</h2>
                <p class="text-emerald-100 text-sm mt-3">Masuk untuk mengelola sistem</p>
            </div>

            <!-- Card Body -->
            <div class="p-7">

                <?php if($errors->any()): ?>
                    <div class="mb-5 bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg">
                        <p class="font-semibold">Login gagal</p>
                        <p class="text-sm"><?php echo e($errors->first()); ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/admin/login" class="space-y-5">
                    <?php echo csrf_field(); ?>

                    <!-- Username -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Username</label>
                        <div class="relative mt-2">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                            <input type="text" name="username" required
                                class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 bg-gray-50 focus:bg-white focus:border-[#31694E] focus:ring-2 focus:ring-[#31694E]/30 outline-none transition"
                                placeholder="Masukkan username">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Password</label>
                        <div class="relative mt-2">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2z" clip-rule="evenodd" />
                                </svg>
                            </span>
                    
                            <input type="password" name="password" id="passwordInput" required
                                class="w-full pl-11 pr-12 py-3 rounded-xl border border-gray-300 bg-gray-50 focus:bg-white focus:border-[#31694E] focus:ring-2 focus:ring-[#31694E]/30 outline-none transition"
                                placeholder="Masukkan password">
                    
                            <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-[#31694E] transition-colors">
                                <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eyeOffIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Button -->
                    <button type="submit"
                        class="w-full mt-6 bg-[#31694E] text-white font-semibold py-3 rounded-xl shadow-lg hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all">
                        Login
                    </button>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-gray-500 mt-6">
            © PPDB Online System
        </p>

    </div>
    
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeOffIcon = document.getElementById('eyeOffIcon');
    
            // Toggle tipe input
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.add('hidden');
                eyeOffIcon.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('hidden');
                eyeOffIcon.classList.add('hidden');
            }
        });
    </script>

</body>

</html>
<?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/admin/login.blade.php ENDPATH**/ ?>