<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $mine = $summary['mine'] ?? null;
    $letters = $summary['letters'] ?? null;
    $fac = $summary['facility'] ?? null;
?>

<?php if(auth()->user()->isServiceUser()): ?>
    <div class="row" style="margin-bottom:16px">
        <a class="btn" href="<?php echo e(route('surat.index')); ?>">Ajukan surat</a>
        <a class="btn" href="<?php echo e(route('pemesanan')); ?>">Pesan ruang</a>
        <a class="btn" href="<?php echo e(route('pengaduan.index')); ?>">Lapor kerusakan</a>
    </div>
<?php endif; ?>

<div class="grid cols-3" style="margin-bottom:24px">
    <?php if($mine): ?>
        <div class="stat"><div class="num"><?php echo e($mine['active_letters']); ?></div><div class="label">Permohonan aktif</div></div>
        <div class="stat"><div class="num"><?php echo e($mine['upcoming_bookings']); ?></div><div class="label">Pemesanan mendatang</div></div>
        <div class="stat"><div class="num"><?php echo e($mine['active_reports']); ?></div><div class="label">Laporan berjalan</div></div>
    <?php endif; ?>
    <?php if($letters): ?>
        <div class="stat"><div class="num"><?php echo e($letters['per_status']['pending']); ?></div><div class="label">Menunggu</div></div>
        <div class="stat"><div class="num"><?php echo e($letters['per_status']['processing']); ?></div><div class="label">Diproses</div></div>
        <div class="stat"><div class="num"><?php echo e($letters['done_this_week']); ?></div><div class="label">Selesai minggu ini</div></div>
        <div class="stat"><div class="num"><?php echo e($letters['older_than_3_days']); ?></div><div class="label">Lebih dari 3 hari</div></div>
    <?php endif; ?>
    <?php if($fac): ?>
        <div class="stat"><div class="num"><?php echo e($fac['bookings_today']); ?></div><div class="label">Pemesanan hari ini</div></div>
        <div class="stat"><div class="num"><?php echo e($fac['usage_rate']); ?>%</div><div class="label">Tingkat penggunaan ruang</div></div>
        <div class="stat"><div class="num"><?php echo e($fac['active_complaints']); ?></div><div class="label">Pengaduan aktif</div></div>
        <div class="stat"><div class="num"><?php echo e($fac['pending_bookings']); ?></div><div class="label">Menunggu persetujuan</div></div>
    <?php endif; ?>
    <?php if(isset($summary['admin'])): ?>
        <div class="stat"><div class="num"><?php echo e($summary['admin']['total_users']); ?></div><div class="label">Total pengguna</div></div>
        <div class="stat"><div class="num"><?php echo e($summary['admin']['total_bookings']); ?></div><div class="label">Total pemesanan</div></div>
        <div class="stat"><div class="num"><?php echo e($summary['admin']['total_letters']); ?></div><div class="label">Total surat</div></div>
        <div class="stat"><div class="num"><?php echo e($summary['admin']['total_complaints']); ?></div><div class="label">Total pengaduan</div></div>
    <?php endif; ?>
</div>

<?php if($letters && count($letters['queue'])): ?>
    <h2>Antrean terlama</h2>
    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>Pemohon</th><th>Jenis surat</th><th>Diajukan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $letters['queue']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($l->user?->name); ?></td>
                    <td><?php echo e($l->letterType?->name); ?></td>
                    <td><?php echo e($l->created_at->format('d-m H:i')); ?></td>
                    <td><span class="badge status-<?php echo e($l->status); ?>"><?php echo e($l->statusLabel()); ?></span></td>
                    <td><a class="btn secondary" href="<?php echo e(route('antrean.surat')); ?>">Buka</a></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<h2>Aktivitas terbaru</h2>
<div class="table-wrap">
    <table class="data">
        <thead><tr><th>Pengguna</th><th>Aksi</th><th>Objek</th><th>Status</th><th>Waktu</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($a->user?->name ?? 'Sistem'); ?></td>
                <td><?php echo e($a->action); ?></td>
                <td><?php echo e($a->reference_table); ?> #<?php echo e($a->reference_id); ?></td>
                <td><?php echo e($a->old_status ? $a->old_status.' → ' : ''); ?><?php echo e($a->new_status); ?></td>
                <td><?php echo e($a->created_at?->format('d-m H:i')); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="muted">Belum ada aktivitas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<h2>Pengumuman untuk Anda</h2>
<div class="stack">
    <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card">
            <strong><?php echo e($a->title); ?></strong>
            <div class="muted" style="font-size:12px"><?php echo e($a->published_at?->format('d-m-Y')); ?> — <?php echo e($a->scopeLabel()); ?></div>
            <p style="margin:8px 0 0"><?php echo e(\Illuminate\Support\Str::limit($a->body, 160)); ?></p>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="muted">Tidak ada pengumuman.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User.OWNER\Downloads\smart-campus-kel1-main\resources\views/dashboard.blade.php ENDPATH**/ ?>