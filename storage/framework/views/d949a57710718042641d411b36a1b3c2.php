
<?php
    $palette = [
        'from-teal-500 to-emerald-700', 'from-rose-500 to-red-700', 'from-amber-400 to-orange-600',
        'from-sky-500 to-indigo-700', 'from-fuchsia-500 to-purple-700', 'from-lime-500 to-green-700',
    ];
    $grad = $palette[$book->id % count($palette)];
    $hasImg = !empty($book->cover_path);
?>
<div class="book-cover overflow-hidden <?php echo e($class ?? 'h-56'); ?>">
    <?php if($hasImg): ?>
        <img src="<?php echo e(asset('storage/' . $book->cover_path)); ?>" class="absolute inset-0 h-full w-full object-cover" alt="<?php echo e($book->title); ?>" loading="lazy"
             onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
    <?php endif; ?>
    <div class="<?php echo e($hasImg ? 'hidden ' : ''); ?>absolute inset-0 flex flex-col items-center justify-center bg-gradient-to-br <?php echo e($grad); ?> p-4 pl-6 text-center text-white">
        <?php if(empty($small)): ?><span class="mb-2 h-px w-10 bg-white/50"></span><?php endif; ?>
        <span class="font-display <?php echo e(empty($small) ? 'text-5xl' : 'text-lg'); ?> font-bold opacity-95"><?php echo e(mb_strtoupper(mb_substr($book->title, 0, 1))); ?></span>
        <?php if(empty($small)): ?>
            <span class="mt-2 line-clamp-3 font-serif text-xs italic opacity-90"><?php echo e($book->title); ?></span>
            <span class="mt-3 h-px w-10 bg-white/50"></span>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\Users\user\Downloads\Nhóm_12_QLDA_code late\readzy\resources\views/partials/cover.blade.php ENDPATH**/ ?>