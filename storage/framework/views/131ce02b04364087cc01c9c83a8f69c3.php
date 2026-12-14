<?php $__env->startSection('title', 'Quản lý người dùng - Admin'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="page-title mb-6">Quản lý người dùng</h1>
<?php echo $__env->make('partials.admin-tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<form method="GET" class="card mb-5 flex flex-col gap-3 p-4 sm:flex-row">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Tìm theo tên / email" class="input flex-1">
    <button class="btn btn-dark">Lọc</button>
</form>

<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="border-b border-stone-100 bg-stone-50/70">
            <tr>
                <th class="th">Họ tên</th>
                <th class="th">Email</th>
                <th class="th">Vai trò</th>
                <th class="th">Truyện đã gửi</th>
                <th class="th text-right">Hành động</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="transition hover:bg-stone-50/60">
                    <td class="td font-semibold text-stone-800"><?php echo e($user->name); ?></td>
                    <td class="td text-stone-500"><?php echo e($user->email); ?></td>
                    <td class="td"><span class="badge bg-stone-100 text-stone-700 ring-stone-200"><?php echo e($user->isAdmin() ? 'Admin' : 'Người dùng'); ?></span></td>
                    <td class="td text-stone-500"><?php echo e($user->books_count); ?></td>
                    <td class="td">
                        <div class="flex items-center justify-end gap-2">
                            <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="btn btn-secondary btn-sm">Sửa</a>
                            <?php if (! ($user->is(auth()->user()))): ?>
                                <form action="<?php echo e(route('admin.users.destroy', $user)); ?>" method="POST" onsubmit="return confirm('Xóa tài khoản này? Tiến độ đọc, đánh giá và ghi chú cũng bị xóa.')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-danger">Xóa</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="py-14 text-center text-stone-500">Không tìm thấy tài khoản nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-6"><?php echo e($users->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Downloads\Nhóm_12_QLDA_code late\readzy\resources\views/admin/users/index.blade.php ENDPATH**/ ?>