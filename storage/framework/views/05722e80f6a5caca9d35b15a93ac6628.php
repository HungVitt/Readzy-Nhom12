<?php $__env->startSection('title','Thống kê đọc sách của tôi'); ?>

<?php
    $donePct = $total > 0 ? round($finished / $total * 100) : 0;
    $circ = 2 * M_PI * 52;
?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-5xl space-y-6">
 <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-amber-100 via-orange-50 to-teal-100 p-6 shadow-card ring-1 ring-amber-900/10 sm:p-10">
  <div class="pointer-events-none absolute -right-10 -top-10 h-56 w-56 rounded-full bg-amber-300/40 blur-3xl"></div>
  <div class="relative flex flex-col items-center gap-8 sm:flex-row sm:justify-between">
   <div class="text-center sm:text-left">
    <span class="inline-flex rounded-full bg-white/80 px-3.5 py-1.5 text-xs font-semibold text-amber-800 ring-1 ring-amber-200">📊 Thống kê cá nhân</span>
    <h1 class="mt-4 font-display text-3xl font-extrabold text-stone-900 sm:text-4xl">Xin chào, <?php echo e(auth()->user()->name); ?>!</h1>
    <p class="mt-2 max-w-md text-stone-600">Đây là hành trình đọc sách của riêng bạn. Chỉ bạn nhìn thấy dữ liệu này.</p>
    <a href="<?php echo e(route('books.index')); ?>" class="btn btn-primary mt-5">Khám phá thêm truyện →</a>
   </div>
   <div class="relative h-36 w-36 shrink-0">
    <svg viewBox="0 0 120 120" class="h-full w-full -rotate-90">
     <circle cx="60" cy="60" r="52" fill="none" stroke="rgba(255,255,255,.85)" stroke-width="12"/>
     <circle cx="60" cy="60" r="52" fill="none" stroke="#0d9488" stroke-width="12" stroke-linecap="round" stroke-dasharray="<?php echo e($circ); ?>" stroke-dashoffset="<?php echo e($circ * (1 - $donePct / 100)); ?>"/>
    </svg>
    <div class="absolute inset-0 grid place-items-center text-center"><div><div class="font-display text-3xl font-extrabold text-stone-900"><?php echo e($donePct); ?>%</div><div class="text-[11px] font-medium text-stone-500">hoàn thành</div></div></div>
   </div>
  </div>
 </section>

 <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
  <?php $__currentLoopData = [['Sách đã bắt đầu đọc',$total,'📚','bg-brand-50 text-brand-700'],['Đang đọc',$reading,'📖','bg-amber-50 text-amber-700'],['Đã hoàn thành',$finished,'🏁','bg-emerald-50 text-emerald-700'],['Ghi chú cá nhân',$notesCount,'📝','bg-sky-50 text-sky-700']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label,$value,$icon,$tone]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
   <div class="card fade-up p-5 transition hover:-transtone-y-1 hover:shadow-lift">
    <span class="grid h-11 w-11 place-items-center rounded-xl text-xl <?php echo e($tone); ?>"><?php echo e($icon); ?></span>
    <div class="mt-4 font-display text-4xl font-extrabold tracking-tight text-stone-900"><?php echo e($value); ?></div>
    <div class="mt-0.5 text-sm text-stone-500"><?php echo e($label); ?></div>
   </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
 </div>

 <section class="card p-6 sm:p-8">
  <h2 class="mb-2 font-display text-2xl font-bold text-stone-900">Tiến độ từng cuốn sách</h2>
  <?php $__empty_1 = true; $__currentLoopData = $progress; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
   <?php ($pages=max(1,$item->book->total_pages)); ?> <?php ($percent=min(100,round($item->current_page/$pages*100))); ?>
   <div class="flex gap-4 border-b border-stone-100 py-5 last:border-0">
    <div class="w-16 shrink-0">
     <?php echo $__env->make('partials.cover', ['book' => $item->book, 'class' => 'aspect-[3/4] w-full'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <div class="min-w-0 flex-1">
     <div class="flex flex-wrap items-baseline justify-between gap-x-3">
      <a class="truncate font-display text-lg font-bold text-stone-900 hover:text-brand-700" href="<?php echo e(route('books.read',$item->book)); ?>"><?php echo e($item->book->title); ?></a>
      <span class="text-sm text-stone-500"><b class="text-stone-800"><?php echo e($percent); ?>%</b> · Trang <?php echo e($item->current_page); ?>/<?php echo e($pages); ?></span>
     </div>
     <div class="mt-2.5 h-2.5 w-full overflow-hidden rounded-full bg-stone-100"><div class="h-full rounded-full <?php echo e($percent >= 100 ? 'bg-emerald-500' : 'bg-gradient-to-r from-brand-500 to-emerald-600'); ?>" style="width:<?php echo e($percent); ?>%"></div></div>
     <div class="mt-2 flex items-center justify-between text-xs text-stone-400">
      <span>Cập nhật: <?php echo e($item->last_read_at?->format('d/m/Y H:i') ?? 'Chưa rõ'); ?></span>
      <a href="<?php echo e(route('books.read',$item->book)); ?>" class="link text-xs"><?php echo e($percent >= 100 ? 'Đọc lại' : 'Đọc tiếp'); ?> →</a>
     </div>
    </div>
   </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
   <div class="py-12 text-center"><div class="text-5xl">📖</div><p class="mt-3 text-stone-500">Bạn chưa bắt đầu đọc cuốn sách nào.</p><a href="<?php echo e(route('books.index')); ?>" class="btn btn-primary mt-4">Khám phá thư viện</a></div>
  <?php endif; ?>
 </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Downloads\Nhóm_12_QLDA_code late\readzy\resources\views/books/personal-dashboard.blade.php ENDPATH**/ ?>