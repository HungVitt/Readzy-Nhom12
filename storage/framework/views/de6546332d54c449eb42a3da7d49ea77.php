<?php
    $tab = fn ($p) => request()->routeIs($p) ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 ring-1 ring-inset ring-stone-200 hover:bg-stone-50';
?>
<div class="mb-6 flex flex-wrap gap-2 text-sm font-medium">
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="rounded-xl px-4 py-2 <?php echo e($tab('admin.dashboard')); ?>">Tổng quan</a>
    <a href="<?php echo e(route('admin.books.index')); ?>" class="rounded-xl px-4 py-2 <?php echo e($tab('admin.books.*')); ?>">Quản lý truyện</a>
    <a href="<?php echo e(route('admin.categories.index')); ?>" class="rounded-xl px-4 py-2 <?php echo e($tab('admin.categories.*')); ?>">Thể loại</a>
    <a href="<?php echo e(route('admin.users.index')); ?>" class="rounded-xl px-4 py-2 <?php echo e($tab('admin.users.*')); ?>">Người dùng</a>
</div>
<?php /**PATH C:\Users\user\Downloads\Nhóm_12_QLDA_code late\readzy\resources\views/partials/admin-tabs.blade.php ENDPATH**/ ?>