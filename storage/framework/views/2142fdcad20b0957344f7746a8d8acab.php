<?php $__env->startSection('title', 'Quản lý thể loại - Admin'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="page-title mb-6">Quản lý thể loại</h1>
<?php echo $__env->make('partials.admin-tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card mb-6 p-5">
    <form method="POST" action="<?php echo e(route('admin.categories.store')); ?>" class="flex flex-col gap-3 sm:flex-row">
        <?php echo csrf_field(); ?>
        <input type="text" name="name" placeholder="Tên thể loại mới" required class="input flex-1">
        <button class="btn btn-primary">+ Thêm</button>
    </form>
    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="border-b border-stone-100 bg-stone-50/70">
            <tr>
                <th class="th">Tên thể loại</th>
                <th class="th">Số truyện</th>
                <th class="th text-right">Hành động</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="transition hover:bg-stone-50/60">
                    <td class="td">
                        <form action="<?php echo e(route('admin.categories.update', $cat)); ?>" method="POST" class="flex max-w-sm gap-2">
                            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                            <input type="text" name="name" value="<?php echo e($cat->name); ?>" class="input py-1.5">
                            <button class="btn btn-secondary btn-sm">Lưu</button>
                        </form>
                    </td>
                    <td class="td"><span class="badge bg-stone-100 text-stone-700 ring-stone-200"><?php echo e($cat->books_count); ?> truyện</span></td>
                    <td class="td text-right">
                        <form action="<?php echo e(route('admin.categories.destroy', $cat)); ?>" method="POST" onsubmit="return confirm('Xóa thể loại này?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm bg-red-50 text-red-700 ring-1 ring-inset ring-red-200 hover:bg-red-100">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3" class="py-12 text-center text-stone-500">Chưa có thể loại nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-6"><?php echo e($categories->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Downloads\Nhóm_12_QLDA_code late\readzy\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>