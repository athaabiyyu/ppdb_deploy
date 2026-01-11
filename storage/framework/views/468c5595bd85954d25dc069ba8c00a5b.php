<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/logo_yayasan_64.png')); ?>">
    <title><?php echo $__env->yieldContent('title', 'PPDB - Form Pendaftaran'); ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .input-focus:focus {
            outline: none;
            border-color: #2e7d32;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
        }
        .gradient-bg { background: #31694E; }
        .section-card { transition: all 0.3s ease; }
        @media (min-width: 1024px) {
            .section-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 25px 30px -5px rgba(0, 0, 0, 0.15);
            }
        }
        input:focus, select:focus, textarea:focus {
            transform: scale(1.005);
            transition: all 0.2s ease;
        }
        .hidden { display: none; }
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }
        .file-input-label {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            background: white;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .file-input-label:hover {
            border-color: #2e7d32;
            background: #f0f9ff;
        }
        .file-input-label.has-file {
            border-color: #2e7d32;
            background: #f1f8f4;
            border-style: solid;
        }
        .file-name {
            font-size: 14px;
            color: #4b5563;
            flex: 1;
        }
        .file-name.placeholder {
            color: #9ca3af;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gray-50">

    
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    
    <?php echo $__env->make('components.form-footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/layouts/app_form.blade.php ENDPATH**/ ?>