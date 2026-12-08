<header class="nav-figma">
    
    <div class="dropdown">
        <button class="logo-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="<?php echo e(auth()->user()->name); ?>">
            <img src="<?php echo e(asset('images/guru-logo.svg')); ?>" alt="Logo">
        </button>
        <ul class="dropdown-menu shadow">
            <li><span class="dropdown-item-text small text-muted"><?php echo e(auth()->user()->name); ?></span></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?php echo e(route('ubah_password')); ?>">Ubah Password</a></li>
            <li>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="dropdown-item">Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <nav class="nav-menu">
        <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">Dashboard</a>
        <a href="<?php echo e(route('data_guru')); ?>" class="<?php echo e(request()->routeIs('data_guru') ? 'active' : ''); ?>">Data guru</a>
        <a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About</a>
    </nav>
</header>
<?php /**PATH /home/rps1/cocon/asas-gilang-kkrpl1/resources/views/partials/navbar.blade.php ENDPATH**/ ?>