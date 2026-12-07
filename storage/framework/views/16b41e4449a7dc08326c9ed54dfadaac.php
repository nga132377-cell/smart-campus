<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Smart Campus'); ?> — <?php echo e(config('app.name', 'Smart Campus')); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<div class="app-shell" id="app-shell">
    <aside class="sidebar" id="sidebar" aria-label="Menu samping">
        <a href="<?php echo e(route('dashboard')); ?>" class="brand">Smart Campus</a>
        <nav>
            <ul class="nav">
                <?php $role = auth()->user()->roleCode(); ?>
                <?php echo $__env->make('layouts.nav', ['role' => $role], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </ul>
        </nav>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="btn secondary menu-toggle" id="menu-toggle" aria-label="Buka menu" aria-expanded="false" type="button">☰ Menu</button>
            <div class="row between" style="flex:1">
                <strong><?php echo $__env->yieldContent('title', 'Smart Campus'); ?></strong>
                <div class="user">
                    <a href="<?php echo e(route('notifikasi')); ?>" aria-label="Notifikasi, <?php echo e($unreadCount ?? 0); ?> belum dibaca">
                        Notifikasi (<span id="notif-badge" aria-live="polite"><?php echo e($unreadCount ?? 0); ?></span>)
                    </a>
                    <span><?php echo e(auth()->user()->name); ?> — <?php echo e(auth()->user()->roleLabel()); ?></span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline">
                        <?php echo csrf_field(); ?>
                        <button class="btn secondary" type="submit">Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="content" id="main">
            <?php if(session('success')): ?>
                <div class="flash success" role="status"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="flash error" role="alert"><?php echo e(session('error')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="flash error" role="alert">
                    <ul style="margin:0;padding-left:18px">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>

<div id="toast-region" aria-live="polite" aria-atomic="true"></div>
<script src="<?php echo e(asset('js/vendor/gsap.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/vendor/ScrollTrigger.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/app.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/gsap-animations.js')); ?>" defer></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\User.OWNER\Downloads\smart-campus-kel1-main\resources\views/layouts/app.blade.php ENDPATH**/ ?>