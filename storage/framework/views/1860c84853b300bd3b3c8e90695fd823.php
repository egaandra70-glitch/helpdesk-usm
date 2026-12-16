<?php $__env->startSection('title', 'Login - Helpdesk TI Kampus'); ?>

<?php $__env->startSection('content'); ?>
<div class="card" style="max-width: 460px; margin: 1.5rem auto;">
    <h1 style="margin-top: 0; color: #1b365d;">Login Helpdesk TI Kampus</h1>
    <p style="color: #475569; font-size: 0.92rem;">Masuk menggunakan akun mahasiswa atau staf FTIK USM untuk membuat dan mengelola tiket laporan.</p>

    <form method="POST" action="<?php echo e(route('login.post')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input
                type="email"
                name="email"
                id="email"
                value="<?php echo e(old('email')); ?>"
                placeholder="contoh: alya@student.usm.ac.id"
                class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                autofocus
            >
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="error-text"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input
                type="password"
                name="password"
                id="password"
                placeholder="Masukkan kata sandi"
                class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
            >
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="error-text"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 0.45rem;">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember" style="margin: 0; font-weight: 400;">Ingat sesi masuk saya</label>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.6rem;">Masuk</button>
    </form>

    <p style="margin-top: 1.1rem; margin-bottom: 0; font-size: 0.9rem; text-align: center;">
        Belum punya akun? <a href="<?php echo e(route('register')); ?>" style="color: #1b365d; font-weight: 600;">Daftar di sini</a>
    </p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lenovo\source\helpdesk-usm\resources\views/auth/login.blade.php ENDPATH**/ ?>