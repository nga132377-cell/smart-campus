<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Masuk — Smart Campus</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<main class="content" style="max-width:420px;margin:48px auto">
    <div class="card">
        <h1>Smart Campus</h1>
        <p class="muted">Gunakan akun yang terdaftar di kampus.</p>

        <?php if($errors->any()): ?>
            <div class="flash error" role="alert">Email atau password salah.</div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login.attempt')); ?>">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>"
                       placeholder="nama@kampus.ac.id" required autocomplete="username"
                       aria-describedby="email-error" aria-invalid="<?php echo e($errors->has('email') ? 'true' : 'false'); ?>">
                <span class="error" id="email-error"><?php echo e($errors->first('email')); ?></span>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
                <label class="row" style="font-weight:400;font-size:14px">
                    <input type="checkbox" id="show-password" value="1" style="width:auto"> Tampilkan
                </label>
            </div>
            <button class="btn block" type="submit">Masuk</button>
        </form>
        <p>Belum punya akun? <a href="<?php echo e(route('register')); ?>">Daftar</a></p>
    </div>
</main>
<script src="<?php echo e(asset('js/vendor/gsap.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/vendor/ScrollTrigger.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/gsap-animations.js')); ?>" defer></script>
<script>
document.getElementById('show-password')?.addEventListener('change', function(){
    document.getElementById('password').type = this.checked ? 'text' : 'password';
});
</script>
</body>
</html>
<?php /**PATH C:\Users\User.OWNER\Downloads\smart-campus-kel1-main\resources\views/auth/login.blade.php ENDPATH**/ ?>