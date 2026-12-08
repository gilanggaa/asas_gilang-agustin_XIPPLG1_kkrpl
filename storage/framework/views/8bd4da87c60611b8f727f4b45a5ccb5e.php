<?php $__env->startSection('title', 'Data guru'); ?>
<?php $__env->startSection('content'); ?>
<section class="page-guru">
    <div class="guru-grid">
        <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="guru-card">
                <img class="avatar" src="<?php echo e(asset('images/guru-logo.svg')); ?>" alt="<?php echo e($guru['nama']); ?>">
                <div class="info">
                    <p class="nama"><?php echo e($guru['nama']); ?></p>
                    <p class="nip"><?php echo e($guru['nip']); ?></p>
                    <p class="mapel"><?php echo e($guru['mapel']); ?></p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/rps1/cocon/asas-gilang-kkrpl1/resources/views/portofolio/data-guru.blade.php ENDPATH**/ ?>