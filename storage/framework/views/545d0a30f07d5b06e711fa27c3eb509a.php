<?php $__env->startSection('title', 'Truyện của tôi - Readzy'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="page-title">Truyện tôi đã gửi</h1>
        <p class="mt-1 text-sm text-stone-500">Theo dõi trạng thái phê duyệt các truyện bạn đã gửi.</p>
    </div>
    <a href="<?php echo e(route('books.create')); ?>" class="btn btn-primary">+ Gửi truyện mới</a>
</div>

<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="border-b border-stone-100 bg-stone-50/70">
            <tr>
                <th class="th">Tên truyện</th>
                <th class="th">Thể loại</th>
                <th class="th">Trạng thái</th>
                <th class="th">Ghi chú</th>
                <th class="th">Ngày gửi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="transition hover:bg-stone-50/60">
                    <td class="td"><div class="flex items-center gap-3"><div class="w-9 shrink-0"><?php echo $__env->make('partials.cover', ['book' => $book, 'class' => 'aspect-[3/4] w-full', 'small' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div><a href="<?php echo e(route('books.show', $book)); ?>" class="font-semibold text-stone-800 hover:text-brand-700"><?php echo e($book->title); ?></a></div></td>
                    <td class="td text-stone-600"><?php echo e($book->category->name ?? '-'); ?></td>
                    <td class="td"><?php echo $__env->make('partials.status-badge', ['status' => $book->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                    <td class="td text-stone-500"><?php echo e($book->reject_reason ?: '-'); ?></td>
                    <td class="td whitespace-nowrap text-stone-500"><?php echo e($book->created_at->format('d/m/Y')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="py-14 text-center">
                    <div class="text-4xl">📭</div>
                    <p class="mt-2 text-stone-600">Bạn chưa gửi truyện nào.</p>
                </td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-6"><?php echo e($books->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Downloads\Nhóm_12_QLDA_code late\readzy\resources\views/books/my-submissions.blade.php ENDPATH**/ ?>