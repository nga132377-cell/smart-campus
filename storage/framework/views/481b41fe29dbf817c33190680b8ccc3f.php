<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Daftar akun — Smart Campus</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<main class="content" style="max-width:520px;margin:48px auto">
    <div class="card">
        <h1>Daftar akun</h1>

        <form method="POST" action="<?php echo e(route('register.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label for="name">Nama lengkap</label>
                <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>" required maxlength="120"
                       aria-invalid="<?php echo e($errors->has('name') ? 'true' : 'false'); ?>">
                <span class="error"><?php echo e($errors->first('name')); ?></span>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required maxlength="150"
                       aria-invalid="<?php echo e($errors->has('email') ? 'true' : 'false'); ?>">
                <span class="error"><?php echo e($errors->first('email')); ?></span>
            </div>
            <div class="field">
                <label for="nim_nip">NIM / NIP</label>
                <input type="text" id="nim_nip" name="nim_nip" value="<?php echo e(old('nim_nip')); ?>" required maxlength="40"
                       placeholder="1234567890" aria-invalid="<?php echo e($errors->has('nim_nip') ? 'true' : 'false'); ?>">
                <span class="error"><?php echo e($errors->first('nim_nip')); ?></span>
            </div>
            <div class="field">
                <label for="role">Peran</label>
                <select id="role" name="role">
                    <option value="student">Mahasiswa</option>
                    <option value="lecturer">Dosen</option>
                    <option value="staff">Tenaga Kependidikan</option>
                </select>
            </div>
            <div class="field">
                <label for="faculty_id">Fakultas</label>
                <select id="faculty_id" name="faculty_id">
                    <option value="">Pilih fakultas</option>
                    <?php $__currentLoopData = $faculties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($f->id); ?>" <?php echo e(old('faculty_id') == $f->id ? 'selected' : ''); ?>><?php echo e($f->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="field">
                <label for="study_program_id">Program studi</label>
                <select id="study_program_id" name="study_program_id" disabled>
                    <option value="">Pilih fakultas dulu</option>
                </select>
            </div>
            <div class="grid cols-2">
                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
                </div>
                <div class="field">
                    <label for="password_confirmation">Ulangi password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password">
                </div>
            </div>
            <button class="btn block" type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="<?php echo e(route('login')); ?>">Masuk</a></p>
    </div>
</main>
<script src="<?php echo e(asset('js/vendor/gsap.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/vendor/ScrollTrigger.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/gsap-animations.js')); ?>" defer></script>
<script>
(function(){
    var programs = <?php echo json_encode($studyPrograms->map(fn($p)=>['id'=>$p->id, 'faculty_id'=>$p->faculty_id, 'name'=>$p->name])) ?>;
    var faculty = document.getElementById('faculty_id');
    var program = document.getElementById('study_program_id');
    function refresh(){
        var fid = faculty.value;
        program.innerHTML = '';
        if(!fid){ program.disabled = true; program.innerHTML='<option value="">Pilih fakultas dulu</option>'; return; }
        program.disabled = false;
        program.innerHTML = '<option value="">Pilih program studi</option>';
        programs.filter(function(p){return String(p.faculty_id)===String(fid);}).forEach(function(p){
            var o=document.createElement('option'); o.value=p.id; o.textContent=p.name; program.appendChild(o);
        });
    }
    faculty.addEventListener('change', refresh); refresh();
})();
</script>
</body>
</html>
<?php /**PATH C:\Users\User.OWNER\Downloads\smart-campus-kel1-main\resources\views/auth/register.blade.php ENDPATH**/ ?>