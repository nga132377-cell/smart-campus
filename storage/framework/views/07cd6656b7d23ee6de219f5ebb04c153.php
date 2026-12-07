<?php $__env->startSection('title', 'Surat Akademik'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $academicStatus = $academic?->status;
    $statusLabels = ['active'=>'Aktif','leave'=>'Cuti','graduated'=>'Lulus'];
?>

<div class="alert-box" style="margin-bottom:16px">
    <strong>Status akademik Anda:</strong>
    <?php if($academicError): ?>
        Verifikasi manual (API akademik tidak dapat dihubungi).
    <?php elseif($academic): ?>
        <?php echo e($statusLabels[$academicStatus] ?? $academicStatus); ?>

        <span class="muted">— dibaca dari sistem akademik</span>
    <?php elseif($academicError === false && auth()->user()->nim_nip): ?>
        Verifikasi manual.
    <?php else: ?>
        <span class="muted">Tidak ada data akademik.</span>
    <?php endif; ?>
</div>

<div class="grid cols-2">
    <div class="card">
        <h2>Ajukan permohonan baru</h2>
        <form method="POST" action="<?php echo e(route('surat.store')); ?>" id="letter-form">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label for="letter_type_id">Jenis surat</label>
                <select id="letter_type_id" name="letter_type_id" required>
                    <?php $__currentLoopData = $letterTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($t->id); ?>"><?php echo e($t->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="field">
                <label for="purpose">Keperluan</label>
                <input type="text" id="purpose" name="purpose" maxlength="255" required placeholder="Contoh: pengurusan beasiswa">
                <div class="counter" id="purpose-counter">0 / 255</div>
                <span class="error"><?php echo e($errors->first('purpose')); ?></span>
            </div>
            <button class="btn" type="submit" id="letter-submit">Ajukan surat</button>
        </form>
    </div>

    <div class="card">
        <h2>Riwayat permohonan</h2>
        <div class="filters">
            <?php $__currentLoopData = [''=>'Semua','pending'=>'Menunggu','processing'=>'Diproses','approved'=>'Disetujui','rejected'=>'Ditolak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="btn secondary <?php echo e($status === ($val ?: null) || ($val==='' && !$status) ? 'active' : ''); ?>"
                   href="<?php echo e(route('surat.index', array_filter(['status'=>$val]))); ?>"><?php echo e($label); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <p class="muted">Filter memperbarui query string.</p>
    </div>
</div>

<h2>Riwayat</h2>
<div class="table-wrap">
    <table class="data">
        <thead><tr><th>Jenis</th><th>Diajukan</th><th>Status</th><th>Berkas</th><th>Keterangan</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $letters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><a href="<?php echo e(route('surat.show', $l)); ?>"><?php echo e($l->letterType?->name); ?></a></td>
                <td><?php echo e($l->created_at->format('d-m')); ?></td>
                <td><span class="badge status-<?php echo e($l->status); ?>"><?php echo e($l->statusLabel()); ?></span>
                    <?php if($l->manual_verification): ?><span class="badge manual">Verifikasi manual</span><?php endif; ?>
                </td>
                <td>
                    <?php if($l->status === 'approved'): ?>
                        <a class="btn secondary" href="<?php echo e(route('surat.download', $l)); ?>">PDF</a>
                    <?php endif; ?>
                </td>
                <td class="muted" style="font-size:12px"><?php echo e($l->letter_number ?? ''); ?><?php echo e($l->reject_reason ? ' — '.$l->reject_reason : ''); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="muted">Belum ada permohonan. Ajukan permohonan pertama Anda.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($letters->links()); ?>


<?php $__env->startPush('scripts'); ?>
<script>
(function(){
    var input=document.getElementById('purpose'); var c=document.getElementById('purpose-counter');
    function upd(){c.textContent=input.value.length+' / 255';}
    input.addEventListener('input',upd); upd();
})();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User.OWNER\Downloads\smart-campus-kel1-main\resources\views/letters/index.blade.php ENDPATH**/ ?>