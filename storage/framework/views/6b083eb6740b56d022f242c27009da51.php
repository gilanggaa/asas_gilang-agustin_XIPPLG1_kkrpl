<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<section class="page-dashboard">
    <div class="dash-top">
        <div class="dash-left">
            <h1 class="dash-title">PPLG</h1>
            <p class="dash-desc">
                adalah jurusan di Sekolah Menengah Kejuruan (SMK) yang mempelajari pembuatan, pengelolaan, pengujian,
                dan pemeliharaan perangkat lunak (<em>software</em>), aplikasi, situs web, serta gim
            </p>
        </div>
        <img class="dash-hero" alt="PPLG"
             src="<?php echo e(file_exists(public_path('images/images.png')) ? asset('images/images.png') : asset('images/images.png')); ?>">
    </div>

    <div class="dash-prospek mt-4">
        <h5>Prospek Lulusan</h5>
        <ul>
            <li>Pilihan karier: programmer, web developer, mobile app developer, game developer, software tester, system analyst, atau IT support.</li>
            <li>Jalur mandiri: membuat produk digital sendiri, membuka jasa freelance IT, atau merintis startup teknologi.</li>
            <li>Melanjutkan kuliah: mengambil jurusan seperti Teknik Informatika, Ilmu Komputer, Sistem Informasi, atau Teknologi Informasi</li>
        </ul>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/rps1/cocon/asas-gilang-kkrpl1/resources/views/portofolio/dashboard.blade.php ENDPATH**/ ?>