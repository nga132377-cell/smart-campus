<?php $__env->startSection('title', 'Notifikasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="row between" style="margin-bottom:16px">
    <div class="filters" style="margin:0">
        <a class="btn secondary <?php echo e($filter==='semua'?'active':''); ?>" href="<?php echo e(route('notifikasi',['filter'=>'semua'])); ?>">Semua</a>
        <a class="btn secondary <?php echo e($filter==='belum-dibaca'?'active':''); ?>" href="<?php echo e(route('notifikasi',['filter'=>'belum-dibaca'])); ?>">Belum dibaca (<?php echo e($unreadCount); ?>)</a>
    </div>
    <form method="POST" action="<?php echo e(route('notifikasi.read-all')); ?>"><?php echo csrf_field(); ?><button class="btn secondary">Tandai semua dibaca</button></form>
</div>

<ul class="notif-list">
    <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <li class="<?php echo e($n->is_read ? '' : 'unread'); ?>">
            <div class="row between">
                <div>
                    <?php if(!$n->is_read): ?><span class="new">Baru</span><?php endif; ?>
                    <strong><?php echo e($n->title); ?></strong>
                    <div class="muted" style="font-size:12px"><?php echo e($n->type); ?></div>
                </div>
                <span class="muted" style="font-size:12px"><?php echo e($n->created_at->diffForHumans()); ?></span>
            </div>
            <p style="margin:8px 0"><?php echo e($n->message); ?></p>
            <?php if(!$n->is_read): ?>
                <form method="POST" action="<?php echo e(route('notifikasi.read', $n)); ?>" style="display:inline"><?php echo csrf_field(); ?><button class="btn secondary">Tandai dibaca</button></form>
            <?php endif; ?>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <li class="muted">Tidak ada notifikasi.</li>
    <?php endif; ?>
</ul>
<?php echo e($notifications->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User.OWNER\Downloads\smart-campus-kel1-main\resources\views/notifications/index.blade.php ENDPATH**/ ?>