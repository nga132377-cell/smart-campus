<?php $__env->startSection('title', 'Profil'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid cols-2">
    <div class="card">
        <h2>Profil</h2>
        <form method="POST" action="<?php echo e(route('profil.update')); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="field"><label for="name">Nama</label><input type="text" id="name" name="name" value="<?php echo e(old('name', $user->name)); ?>" required maxlength="120"></div>
            <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required maxlength="150">
                <span class="error"><?php echo e($errors->first('email')); ?></span></div>
            <div class="field"><label for="nim_nip">NIM / NIP</label><input type="text" id="nim_nip" name="nim_nip" value="<?php echo e(old('nim_nip', $user->nim_nip)); ?>" maxlength="40">
                <span class="error"><?php echo e($errors->first('nim_nip')); ?></span></div>
            <div class="field"><label for="faculty_id">Fakultas</label>
                <select id="faculty_id" name="faculty_id"><option value="">—</option><?php $__currentLoopData = $faculties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($f->id); ?>" <?php echo e($user->faculty_id==$f->id?'selected':''); ?>><?php echo e($f->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="field"><label for="study_program_id">Program studi</label>
                <select id="study_program_id" name="study_program_id"><option value="">—</option><?php $__currentLoopData = $studyPrograms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>" <?php echo e($user->study_program_id==$p->id?'selected':''); ?>><?php echo e($p->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <p class="muted">Peran: <strong><?php echo e($user->roleLabel()); ?></strong> · Status akademik: <strong><?php echo e($user->academic_status ?? '-'); ?></strong></p>
            <button class="btn" type="submit">Simpan profil</button>
        </form>
    </div>

    <div class="card">
        <h2>Ubah password</h2>
        <form method="POST" action="<?php echo e(route('profil.password')); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="field"><label for="current_password">Password sekarang</label><input type="password" id="current_password" name="current_password" required autocomplete="current-password"></div>
            <div class="field"><label for="password">Password baru</label><input type="password" id="password" name="password" required minlength="8" autocomplete="new-password"></div>
            <div class="field"><label for="password_confirmation">Ulangi password baru</label><input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password"></div>
            <button class="btn" type="submit">Ubah password</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User.OWNER\Downloads\smart-campus-kel1-main\resources\views/profile.blade.php ENDPATH**/ ?>