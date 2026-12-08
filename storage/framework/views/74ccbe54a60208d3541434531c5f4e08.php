<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'PPLG'); ?> - <?php echo e(config('app.name')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,700;1,400&family=Italianno&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="d-flex flex-column flex-grow-1">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="footer-figma">
        &copy; <?php echo e(date('Y')); ?> PPLG. All rights reserved.
    </footer>
</body>
</html>
<?php /**PATH /home/rps1/cocon/asas-gilang-kkrpl1/resources/views/layouts/app.blade.php ENDPATH**/ ?>