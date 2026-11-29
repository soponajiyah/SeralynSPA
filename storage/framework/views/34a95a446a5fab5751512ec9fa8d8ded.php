<?php $__env->startSection('title', 'My Profile | Seralyn'); ?>

<?php $__env->startSection('content'); ?>

    <h1 class="section-title">
        <i class="fa-solid fa-user"></i> Profile
        <span class="badge">Account Settings</span>
    </h1>

    <?php if(session('success')): ?>
        <div class="message success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="message error">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-user"></i> Profile Information</h3>
        </div>

        <form
            action="<?php echo e(route('customer.profile.update')); ?>"
            method="POST"
            enctype="multipart/form-data"
        >
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="foto_profil">
                        <i class="fa-solid fa-camera"></i> Profile Photo
                    </label>
                    <input
                        type="file"
                        id="foto_profil"
                        name="foto_profil"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <?php $__errorArgs = ['foto_profil'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-danger" style="font-size:12px;margin-top:7px;"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="nama">
                        <i class="fa-solid fa-id-card"></i> Full Name
                    </label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="<?php echo e(old('nama', Auth::user()->nama)); ?>"
                        required
                    >
                    <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-danger" style="font-size:12px;margin-top:7px;"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="email">
                        <i class="fa-solid fa-envelope"></i> Email Address
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo e(old('email', Auth::user()->email)); ?>"
                        required
                    >
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-danger" style="font-size:12px;margin-top:7px;"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="no_telepon">
                        <i class="fa-solid fa-phone"></i> Phone Number
                    </label>
                    <input
                        type="text"
                        id="no_telepon"
                        name="no_telepon"
                        value="<?php echo e(old('no_telepon', Auth::user()->no_telepon)); ?>"
                    >
                    <?php $__errorArgs = ['no_telepon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-danger" style="font-size:12px;margin-top:7px;"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group full">
                    <label for="alamat">
                        <i class="fa-solid fa-map-marker-alt"></i> Address
                    </label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="3"
                    ><?php echo e(old('alamat', Auth::user()->alamat)); ?></textarea>
                    <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-danger" style="font-size:12px;margin-top:7px;"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

            </div>

            <div class="btn-group">
                <button type="submit" class="btn">
                    <i class="fa-solid fa-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

    <div class="card">
        <button type="button" class="btn btn-ghost" onclick="togglePasswordSection(this)">
            <i class="fa-solid fa-key"></i> Change Password
        </button>

        <div id="password-form" style="display: none; margin-top: 16px;">
            <p style="color:#82786d;font-size:13px;margin-bottom:16px;">
                Isi form berikut untuk mengganti password Anda. Biarkan kosong jika tidak ingin mengubah.
            </p>

            <form
                action="<?php echo e(route('customer.password.update')); ?>"
                method="POST"
            >
                <?php echo csrf_field(); ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="password">
                            <i class="fa-solid fa-lock"></i> New Password
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                        >
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-danger" style="font-size:12px;margin-top:7px;"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">
                            <i class="fa-solid fa-lock"></i> Confirm New Password
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password baru"
                            autocomplete="new-password"
                        >
                        <?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-danger" style="font-size:12px;margin-top:7px;"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="btn-group" style="margin-top:18px;">
                    <button type="submit" class="btn">
                        <i class="fa-solid fa-check"></i> Save Change
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePasswordSection(btn) {
            const form = btn.nextElementSibling;
            if (form.style.display === 'none') {
                form.style.display = 'block';
                btn.classList.add('btn-outline');
                btn.innerHTML = '<i class="fa-solid fa-eye-slash"></i> Hide Password';
            } else {
                form.style.display = 'none';
                btn.classList.remove('btn-outline');
                btn.innerHTML = '<i class="fa-solid fa-key"></i> Change Password';
            }
        }
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\JIYH\UKK\seralyn-laravel\resources\views/customer/profile.blade.php ENDPATH**/ ?>