<?php $__env->startSection('title', 'Đăng nhập - Readzy'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto grid max-w-4xl overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-stone-200/70 md:grid-cols-2">
    <div class="relative hidden flex-col justify-between overflow-hidden bg-stone-900 p-10 text-white md:flex">
        <div class="pointer-events-none absolute -left-10 -top-10 h-56 w-56 rounded-full bg-amber-400/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-10 -right-10 h-64 w-64 rounded-full bg-brand-400/30 blur-3xl"></div>
        <div class="relative">
            <a href="<?php echo e(route('books.index')); ?>" class="flex items-center gap-2 font-display text-2xl font-extrabold">📚 Readzy<span class="text-amber-400">.</span></a>
            <h2 class="mt-10 font-display text-4xl font-extrabold leading-tight">Chào mừng trở lại</h2>
            <p class="mt-3 text-sm leading-relaxed text-stone-300">Tiếp tục hành trình đọc sách của bạn. Mỗi trang bạn đọc đều được lưu lại.</p>
        </div>
        <div class="relative my-8 flex h-40 items-end justify-center gap-3" aria-hidden="true">
            <div class="book-cover h-32 w-20 -rotate-6 bg-gradient-to-br from-rose-500 to-red-700"></div>
            <div class="book-cover h-40 w-24 bg-gradient-to-br from-brand-500 to-emerald-800"></div>
            <div class="book-cover h-36 w-20 rotate-6 bg-gradient-to-br from-amber-400 to-orange-600"></div>
        </div>
        <ul class="relative space-y-2 text-sm text-stone-300">
            <li>✓ Đọc tiếp đúng trang đã dừng</li>
            <li>✓ Ghi chú cá nhân cho từng truyện</li>
            <li>✓ Gửi truyện của bạn để chia sẻ</li>
        </ul>
    </div>

    <div class="p-8 sm:p-10">
        <h1 class="font-display text-3xl font-extrabold text-stone-900">Đăng nhập</h1>
        <p class="mt-1 mb-6 text-sm text-stone-500">Nhập email và mật khẩu để tiếp tục.</p>

        <?php echo $__env->make('partials.errors', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="label">Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus placeholder="ban@example.com" class="input">
            </div>
            <div>
                <label class="label">Mật khẩu</label>
                <input type="password" name="password" required placeholder="••••••••" class="input">
            </div>
            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-stone-300 text-brand-600 focus:ring-brand-500"> Ghi nhớ đăng nhập
            </label>
            <button type="submit" class="btn btn-primary w-full py-3">Đăng nhập</button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-600">
            Chưa có tài khoản? <a href="<?php echo e(route('register')); ?>" class="link">Đăng ký ngay</a>
        </p>

        <div class="mt-6 rounded-xl bg-stone-50 px-4 py-3 text-xs leading-relaxed text-stone-500 ring-1 ring-inset ring-stone-100">
            <b class="text-stone-600">Tài khoản demo</b><br>
            Admin: admin@readzy.local / password<br>
            User: user@readzy.local / password
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Downloads\Nhóm_12_QLDA_code late\readzy\resources\views/auth/login.blade.php ENDPATH**/ ?>