<?php $__env->startSection('title', 'Pengaduan Fasilitas'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $cats = ['electric'=>'Listrik','ac'=>'AC','furniture'=>'Furnitur','network'=>'Jaringan','cleanliness'=>'Kebersihan','other'=>'Lainnya'];
    $statusLabels = ['reported'=>'Dilaporkan','in_progress'=>'Diproses','resolved'=>'Selesai','rejected'=>'Ditolak'];
?>

<?php if(auth()->user()->isServiceUser()): ?>
<div class="card" style="max-width:560px;margin-bottom:24px">
    <h2>Lapor kerusakan</h2>
    <form method="POST" action="<?php echo e(route('pengaduan.store')); ?>" enctype="multipart/form-data" id="complaint-form">
        <?php echo csrf_field(); ?>
        <div class="field">
            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                <option value="">Pilih kategori</option>
                <?php $__currentLoopData = $cats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="field">
            <label for="facility_id">Lokasi (ruang)</label>
            <select id="facility_id" name="facility_id" required>
                <option value="">Pilih ruang</option>
                <?php $__currentLoopData = $facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($f->id); ?>"><?php echo e($f->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="field">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" maxlength="500" required placeholder="Jelaskan kerusakan yang terjadi"></textarea>
            <div class="counter" id="desc-counter">0 / 500</div>
        </div>
        <div class="field">
            <label for="photo">Foto kerusakan (JPG/PNG, maks. 2 MB)</label>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png">
            <span class="error" id="photo-error"></span>
        </div>
        <button class="btn" type="submit" id="complaint-submit">Kirim laporan</button>
    </form>
</div>
<?php endif; ?>

<h2><?php echo e($canManage ? 'Semua laporan' : 'Laporan saya'); ?></h2>
<div class="filters">
    <a class="btn secondary <?php echo e(!$status?'active':''); ?>" href="<?php echo e(route('pengaduan.index')); ?>">Semua</a>
    <?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="btn secondary <?php echo e($status===$k?'active':''); ?>" href="<?php echo e(route('pengaduan.index',['status'=>$k])); ?>"><?php echo e($v); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="table-wrap"><table class="data">
    <thead><tr><th>Kategori</th><th>Lokasi</th><th>Deskripsi</th><th>Status</th><th>Terakhir</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($cats[$c->category] ?? $c->category); ?></td>
            <td><?php echo e($c->facility?->name); ?></td>
            <td><a href="<?php echo e(route('pengaduan.show', $c)); ?>"><?php echo e(\Illuminate\Support\Str::limit($c->description,60)); ?></a> <?php if($c->photo_path): ?><span class="badge manual">foto</span><?php endif; ?></td>
            <td><span class="badge status-<?php echo e($c->status); ?>"><?php echo e($statusLabels[$c->status] ?? $c->status); ?></span></td>
            <td><?php echo e($c->updated_at->format('d-m-Y')); ?></td>
            <td><a class="btn secondary" href="<?php echo e(route('pengaduan.show', $c)); ?>">Buka</a></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="6" class="muted">Belum ada laporan.</td></tr><?php endif; ?>
    </tbody>
</table></div>
<?php echo e($complaints->links()); ?>


<?php $__env->startPush('scripts'); ?>
<script>
(function(){
    var d=document.getElementById('description'); var c=document.getElementById('desc-counter');
    if(d){d.addEventListener('input',function(){c.textContent=d.value.length+' / 500';});}
    var photo=document.getElementById('photo'); var perr=document.getElementById('photo-error'); var submit=document.getElementById('complaint-submit');
    if(photo){
        photo.addEventListener('change',function(){
            perr.textContent=''; var f=photo.files[0]; if(!f) return;
            var okType=['image/jpeg','image/png'].indexOf(f.type)>=0;
            if(!okType){perr.textContent='Foto harus JPG/PNG.';submit.disabled=true;return;}
            if(f.size>2*1024*1024){perr.textContent='foto-ac.jpg: ukuran berkas melebihi 2 MB.';submit.disabled=true;return;}
            submit.disabled=false;
        });
    }
    var form=document.getElementById('complaint-form');
    if(form){form.addEventListener('submit',function(){submit.disabled=true;submit.textContent='Mengirim';});}
})();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User.OWNER\Downloads\smart-campus-kel1-main\resources\views/complaints/index.blade.php ENDPATH**/ ?>