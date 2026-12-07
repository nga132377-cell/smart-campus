<?php
    $r = $role;
    $service = in_array($r, ['student', 'lecturer', 'staff'], true);
    $adminOffice = in_array($r, ['admin_office', 'admin'], true);
    $facility = in_array($r, ['facility_manager', 'admin'], true);
    $admin = $r === 'admin';
    $current = request()->route()?->getName() ?? '';
?>

<li><a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e($current === 'dashboard' ? 'active' : ''); ?>">Beranda</a></li>

<?php if($service): ?>
    <li><a href="<?php echo e(route('surat.index')); ?>" class="<?php echo e(str_starts_with($current, 'surat') ? 'active' : ''); ?>">Surat Akademik</a></li>
    <li><a href="<?php echo e(route('pemesanan')); ?>" class="<?php echo e(str_starts_with($current, 'pemesanan') ? 'active' : ''); ?>">Pemesanan Ruang</a></li>
    <li><a href="<?php echo e(route('pengaduan.index')); ?>" class="<?php echo e(str_starts_with($current, 'pengaduan') ? 'active' : ''); ?>">Pengaduan</a></li>
<?php endif; ?>

<?php if($adminOffice): ?>
    <li><a href="<?php echo e(route('antrean.surat')); ?>" class="<?php echo e(str_starts_with($current, 'antrean.surat') ? 'active' : ''); ?>">Antrean Surat</a></li>
<?php endif; ?>

<?php if($facility): ?>
    <li><a href="<?php echo e(route('antrean.pemesanan')); ?>" class="<?php echo e(str_starts_with($current, 'antrean.pemesanan') ? 'active' : ''); ?>">Persetujuan Ruang</a></li>
    <li><a href="<?php echo e(route('admin.ruang')); ?>" class="<?php echo e(str_starts_with($current, 'admin.ruang') || str_starts_with($current, 'admin.kategori') || str_starts_with($current, 'admin.sesi') ? 'active' : ''); ?>">Ruang dan Sesi</a></li>
    <li><a href="<?php echo e(route('pengaduan.index')); ?>" class="<?php echo e(str_starts_with($current, 'pengaduan') ? 'active' : ''); ?>">Pengaduan</a></li>
<?php endif; ?>

<li><a href="<?php echo e(route('pengumuman')); ?>" class="<?php echo e(str_starts_with($current, 'pengumuman') ? 'active' : ''); ?>">Pengumuman</a></li>

<?php if($adminOffice || $facility): ?>
    <li><a href="<?php echo e(route('admin.laporan')); ?>" class="<?php echo e(str_starts_with($current, 'admin.laporan') ? 'active' : ''); ?>">Laporan</a></li>
<?php endif; ?>

<?php if($adminOffice): ?>
    <li><a href="<?php echo e(route('pengumuman.kelola')); ?>" class="<?php echo e($current === 'pengumuman.kelola' ? 'active' : ''); ?>">Kelola Pengumuman</a></li>
<?php endif; ?>

<?php if($admin): ?>
    <li><a href="<?php echo e(route('admin.pengguna.index')); ?>" class="<?php echo e(str_starts_with($current, 'admin.pengguna') ? 'active' : ''); ?>">Pengguna dan Peran</a></li>
    <li><a href="<?php echo e(route('admin.impor')); ?>" class="<?php echo e(str_starts_with($current, 'admin.impor') ? 'active' : ''); ?>">Impor Data</a></li>
<?php endif; ?>

<li><a href="<?php echo e(route('notifikasi')); ?>" class="<?php echo e($current === 'notifikasi' ? 'active' : ''); ?>">Notifikasi</a></li>
<li><a href="<?php echo e(route('profil')); ?>" class="<?php echo e($current === 'profil' ? 'active' : ''); ?>">Profil</a></li>
<?php /**PATH C:\Users\User.OWNER\Downloads\smart-campus-kel1-main\resources\views/layouts/nav.blade.php ENDPATH**/ ?>