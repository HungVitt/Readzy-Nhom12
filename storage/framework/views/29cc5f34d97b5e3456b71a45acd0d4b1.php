<?php $__env->startSection('title', 'Quản trị - Readzy'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="page-title mb-1">Bảng điều khiển Admin</h1>
<p class="mb-6 text-sm text-stone-500">Tổng quan hoạt động của hệ thống Readzy.</p>
<?php echo $__env->make('partials.admin-tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="mb-8 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
    <?php $__currentLoopData = [
        ['Tổng số truyện', $stats['total_books'], 'text-stone-900', '📚'],
        ['Chờ phê duyệt', $stats['pending_books'], 'text-amber-600', '⏳'],
        ['Đã phê duyệt', $stats['approved_books'], 'text-emerald-600', '✅'],
        ['Bị từ chối', $stats['rejected_books'], 'text-red-600', '⛔'],
        ['Người dùng', $stats['total_users'], 'text-stone-900', '👥'],
        ['Thể loại', $stats['total_categories'], 'text-stone-900', '🏷️'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $tone, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card p-4">
            <div class="flex items-center justify-between"><p class="text-xs font-medium text-stone-500"><?php echo e($label); ?></p><span><?php echo e($icon); ?></span></div>
            <p class="mt-2 text-3xl font-extrabold tracking-tight <?php echo e($tone); ?>"><?php echo e($value); ?></p>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php ($tb = max(1, $stats['total_books'])); ?>
<div class="card mb-8 p-5">
    <div class="mb-3 flex items-center justify-between text-sm"><span class="font-semibold text-stone-800">Tỉ lệ trạng thái truyện</span><span class="text-stone-500"><?php echo e($stats['total_books']); ?> truyện</span></div>
    <div class="flex h-3 w-full overflow-hidden rounded-full bg-stone-100">
        <div class="bg-emerald-500" style="width: <?php echo e(round($stats['approved_books'] / $tb * 100)); ?>%"></div>
        <div class="bg-amber-400" style="width: <?php echo e(round($stats['pending_books'] / $tb * 100)); ?>%"></div>
        <div class="bg-red-400" style="width: <?php echo e(round($stats['rejected_books'] / $tb * 100)); ?>%"></div>
    </div>
    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-xs text-stone-500">
        <span><span class="text-emerald-500">●</span> Đã phê duyệt</span><span><span class="text-amber-400">●</span> Chờ phê duyệt</span><span><span class="text-red-400">●</span> Bị từ chối</span>
    </div>
</div>

<div class="mb-8 flex flex-wrap gap-3">
    <a href="<?php echo e(route('admin.books.index')); ?>" class="btn btn-primary">Quản lý sách</a>
    <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn btn-dark">Quản lý thể loại</a>
    <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-secondary">Quản lý người dùng</a>
</div>

<div class="card overflow-hidden">
    <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4">
        <h2 class="font-semibold text-stone-900">Truyện đang chờ phê duyệt gần đây</h2>
        <a href="<?php echo e(route('admin.books.index', ['status' => 'pending'])); ?>" class="link text-sm">Xem tất cả</a>
    </div>
    <table class="w-full text-sm">
        <tbody class="divide-y divide-stone-100">
            <?php $__empty_1 = true; $__currentLoopData = $recentPending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="transition hover:bg-stone-50/60">
                    <td class="td font-medium text-stone-800"><?php echo e($book->title); ?></td>
                    <td class="td text-stone-500"><?php echo e($book->created_at->diffForHumans()); ?></td>
                    <td class="td text-right">
                        <a href="<?php echo e(route('admin.books.index', ['status' => 'pending'])); ?>" class="link">Xem &amp; duyệt</a>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td class="px-5 py-10 text-center text-stone-500">🎉 Không có truyện nào đang chờ.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Downloads\Nhóm_12_QLDA_code late\readzy\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>