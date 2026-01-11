<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/logo_yayasan_64.png')); ?>">

    <title><?php echo $__env->yieldContent('title', 'Admin - PPDB'); ?></title>
</head>

<body class="bg-gray-50">
       <!-- ================== NAVBAR ================== -->
       <?php echo $__env->make('components.navbar_admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
       <!-- ================== END NAVBAR ================== -->

       <!-- ================== MAIN CONTENT ================== -->
       <?php echo $__env->yieldContent('content'); ?>
       <!-- ================== END MAIN CONTENT ================== -->

       <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH /home/u577341924/domains/ppdbyamam.com/public_html/resources/views/layouts/app_admin.blade.php ENDPATH**/ ?>