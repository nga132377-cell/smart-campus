<?php $__env->startSection('title', 'Pengumuman'); ?>

<?php $__env->startSection('content'); ?>
<div class="stack">
    <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card">
            <div class="row between"><strong><?php echo e($a->title); ?></strong><span class="badge"><?php echo e($a->scopeLabel()); ?></span></div>
            <div class="muted" style="font-size:12px">
                <?php echo e($a->published_at?->format('d-m-Y')); ?><?php if($a->expires_at): ?> — kedaluwarsa <?php echo e($a->expires_at->format('d-m-Y')); ?><?php endif; ?>
            </div>
            <p style="margin:8px 0 0"><?php echo e($a->body); ?></p>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="muted">Tidak ada pengumuman untuk Anda.</p>
    <?php endif; ?>
</div>
<?php echo e($announcements->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User.OWNER\Downloads\smart-campus-kel1-main\resources\views/announcements/index.blade.php ENDPATH**/ ?>