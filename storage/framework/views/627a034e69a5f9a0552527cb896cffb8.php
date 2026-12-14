<?php $__env->startSection('title', 'Readzy - Thư viện cá nhân'); ?>

<?php
    $emoji = ['viễn tưởng' => '🚀', 'kiếm hiệp' => '⚔️', 'kinh dị' => '👻', 'ngôn tình' => '💖', 'trinh thám' => '🕵️', 'phiêu lưu' => '🧭', 'lịch sử' => '🏯', 'hài' => '😄', 'thiếu nhi' => '🧸', 'tiểu thuyết' => '📜', 'tâm lý' => '🧠', 'kỹ năng' => '💡'];
    $tones = [
        'from-rose-100 to-rose-50 text-rose-800 ring-rose-200',
        'from-amber-100 to-amber-50 text-amber-900 ring-amber-200',
        'from-sky-100 to-sky-50 text-sky-800 ring-sky-200',
        'from-emerald-100 to-emerald-50 text-emerald-800 ring-emerald-200',
        'from-violet-100 to-violet-50 text-violet-800 ring-violet-200',
        'from-orange-100 to-orange-50 text-orange-800 ring-orange-200',
    ];
    $icon = function ($name) use ($emoji) { foreach ($emoji as $k => $v) { if (str_contains(mb_strtolower($name), $k)) return $v; } return '📖'; };
    $hasFilter = request('q') || request('category');
    $hero = $books->take(3);
    $heroSlots = [
        ['left-0 top-24 w-36 sm:w-40', '-9deg', '0s'],
        ['left-24 top-4 w-40 sm:left-28 sm:w-44 z-10', '3deg', '.8s'],
        ['right-0 top-28 w-36 sm:w-40', '10deg', '1.6s'],
    ];
    $demoGrad = ['from-rose-500 to-red-700', 'from-teal-500 to-emerald-800', 'from-amber-400 to-orange-600'];
    $marquee = $categories->count() ? $categories->pluck('name')->all() : ['Kiếm hiệp', 'Ngôn tình', 'Trinh thám', 'Khoa học viễn tưởng', 'Kinh dị', 'Phiêu lưu'];
?>

<?php $__env->startSection('content'); ?>
<?php if (! ($hasFilter)): ?>

<section class="relative isolate overflow-hidden rounded-[2.2rem] bg-gradient-to-br from-amber-100 via-orange-50 to-teal-100 px-6 py-10 shadow-card ring-1 ring-amber-900/10 sm:px-12 sm:py-16">
    <div class="dots-bg pointer-events-none absolute inset-0 -z-10 opacity-60 [mask-image:linear-gradient(to_bottom,black,transparent_85%)]"></div>
    <div class="pointer-events-none absolute -left-20 -top-20 -z-10 h-72 w-72 rounded-full bg-amber-300/50 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 right-0 -z-10 h-80 w-80 rounded-full bg-teal-300/50 blur-3xl"></div>

    <div class="grid items-center gap-12 lg:grid-cols-[1.2fr_1fr]">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-1.5 text-xs font-bold text-amber-800 shadow-sm ring-1 ring-amber-200">
                <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-amber-500"></span></span>
                Thư viện cá nhân của bạn
            </span>

            <h1 class="mt-6 font-display text-[2.6rem] font-black leading-[1.08] text-stone-900 sm:text-6xl">
                Mỗi cuốn sách là<br>một <span class="relative inline-block"><span class="gradient-text">chuyến đi</span><svg class="absolute -bottom-2 left-0 h-3 w-full text-amber-400" viewBox="0 0 200 12" preserveAspectRatio="none" aria-hidden="true"><path d="M2 8 Q50 0 100 6 T198 5" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg></span>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-stone-600">Đọc truyện online, tự động nhớ trang bạn đang dừng và ghi chú riêng cho từng cuốn sách. Tất cả trong một thư viện gọn gàng của riêng bạn.</p>

            <form method="GET" action="<?php echo e(route('books.index')); ?>" class="mt-8 max-w-2xl">
                <div class="flex flex-col gap-2 rounded-[1.4rem] bg-white p-2 shadow-lift ring-1 ring-amber-900/10 transition focus-within:shadow-glow sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Tên sách, tác giả..." class="w-full rounded-xl border-0 bg-transparent py-3.5 pl-12 pr-3 text-[15px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-0">
                    </div>
                    <span class="hidden h-8 w-px bg-stone-200 sm:block"></span>
                    <select name="category" class="rounded-xl border-0 bg-transparent py-3.5 pl-3 pr-9 text-sm font-medium text-stone-600 focus:outline-none focus:ring-0 sm:w-52">
                        <option value="">Tất cả thể loại</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat->id); ?>" <?php if(request('category') == $cat->id): echo 'selected'; endif; ?>><?php echo e($cat->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <button type="submit" class="btn btn-primary rounded-xl px-7 py-3.5 text-[15px]">Tìm kiếm →</button>
                </div>
            </form>

            <?php if($categories->count()): ?>
                <div class="mt-5 flex flex-wrap items-center gap-2 text-sm">
                    <span class="font-medium text-stone-500">Phổ biến:</span>
                    <?php $__currentLoopData = $categories->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('books.index', ['category' => $cat->id])); ?>" class="rounded-full bg-white/70 px-3.5 py-1 font-medium text-stone-700 ring-1 ring-amber-900/10 transition hover:-translate-y-0.5 hover:bg-white hover:shadow-md"><?php echo e($cat->name); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <dl class="mt-10 grid max-w-md grid-cols-3 gap-4 border-t border-amber-900/10 pt-6">
                <div><dt class="text-xs font-medium text-stone-500">Truyện</dt><dd class="font-display text-3xl font-extrabold text-stone-900"><span data-count="<?php echo e($books->total()); ?>"><?php echo e($books->total()); ?></span>+</dd></div>
                <div><dt class="text-xs font-medium text-stone-500">Thể loại</dt><dd class="font-display text-3xl font-extrabold text-stone-900"><span data-count="<?php echo e($categories->count()); ?>"><?php echo e($categories->count()); ?></span></dd></div>
                <div><dt class="text-xs font-medium text-stone-500">Đọc mọi lúc</dt><dd class="font-display text-3xl font-extrabold text-stone-900">24/7</dd></div>
            </dl>
        </div>

        
        <div class="relative mx-auto h-[24rem] w-full max-w-md sm:h-[26rem]" aria-hidden="true">
            <div class="absolute inset-x-6 bottom-6 h-6 rounded-[100%] bg-stone-900/15 blur-xl"></div>
            <?php $__currentLoopData = $heroSlots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="absolute <?php echo e($slot[0]); ?> animate-floaty" style="--r: <?php echo e($slot[1]); ?>; animation-delay: <?php echo e($slot[2]); ?>">
                    <?php if(isset($hero[$i])): ?>
                        <?php echo $__env->make('partials.cover', ['book' => $hero[$i], 'class' => 'aspect-[3/4] w-full'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php else: ?>
                        <div class="book-cover aspect-[3/4] w-full bg-gradient-to-br <?php echo e($demoGrad[$i]); ?>"><div class="flex h-full items-center justify-center pl-4 font-display text-6xl font-bold text-white/90"><?php echo e(['R','Z','Y'][$i]); ?></div></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <div class="glass absolute -left-2 top-2 z-20 flex items-center gap-2 rounded-2xl px-3.5 py-2 text-xs font-semibold text-stone-700 animate-floaty sm:-left-6" style="--r: -3deg; animation-delay: .4s"><span class="text-base">⭐</span> 4.9 / 5 đánh giá</div>
            <div class="glass absolute -right-2 bottom-24 z-20 flex items-center gap-2 rounded-2xl px-3.5 py-2 text-xs font-semibold text-stone-700 animate-floaty sm:-right-4" style="--r: 2deg; animation-delay: 1.2s"><span class="text-base">🔖</span> Đã lưu trang 128</div>
            <div class="glass absolute bottom-2 left-4 z-20 flex items-center gap-2 rounded-2xl px-3.5 py-2 text-xs font-semibold text-stone-700 animate-floaty" style="--r: 1deg; animation-delay: 2s"><span class="text-base">📝</span> Ghi chú mới</div>
        </div>
    </div>
</section>


<div class="relative -mx-4 my-10 overflow-hidden border-y border-amber-900/10 bg-white/60 py-4 backdrop-blur [mask-image:linear-gradient(to_right,transparent,black_8%,black_92%,transparent)]" aria-hidden="true">
    <div class="flex w-max animate-marquee gap-10 whitespace-nowrap">
        <?php for($r = 0; $r < 2; $r++): ?>
            <?php $__currentLoopData = $marquee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="inline-flex items-center gap-3 font-display text-xl font-bold text-stone-400"><span class="text-amber-500">✦</span><?php echo e($name); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endfor; ?>
    </div>
</div>


<section class="mb-16 grid gap-5 sm:grid-cols-3">
    <?php $__currentLoopData = [['📖','Đọc online','Đọc từng trang ngay trên trình duyệt, chữ rõ ràng, có chế độ nền tối và đổi cỡ chữ.','from-amber-400 to-orange-500'],['🔖','Nhớ tiến độ','Tự động lưu trang đang đọc, lần sau mở sách là đọc tiếp đúng chỗ.','from-brand-400 to-brand-700'],['📝','Ghi chú riêng','Ghi lại suy nghĩ, trích dẫn cho từng cuốn sách. Chỉ mình bạn nhìn thấy.','from-rose-400 to-pink-600']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$i,$t,$d,$g]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="reveal group relative overflow-hidden rounded-3xl bg-white p-6 shadow-card ring-1 ring-stone-200/70 transition duration-300 hover:-translate-y-1.5 hover:shadow-lift">
            <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-gradient-to-br <?php echo e($g); ?> opacity-10 transition duration-500 group-hover:scale-150"></div>
            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-br <?php echo e($g); ?> text-2xl shadow-lg ring-4 ring-white"><?php echo e($i); ?></span>
            <h3 class="mt-5 font-display text-xl font-bold text-stone-900"><?php echo e($t); ?></h3>
            <p class="mt-2 text-sm leading-relaxed text-stone-600"><?php echo e($d); ?></p>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</section>


<?php if($categories->count()): ?>
<section class="reveal mb-16">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div><span class="eyebrow">Thể loại</span><h2 class="section-title mt-2">Khám phá theo sở thích</h2></div>
    </div>
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('books.index', ['category' => $cat->id])); ?>"
               class="group relative overflow-hidden rounded-2xl bg-gradient-to-br px-4 py-5 ring-1 ring-inset transition duration-300 hover:-translate-y-1 hover:shadow-card <?php echo e($tones[$loop->index % count($tones)]); ?>">
                <span class="absolute -bottom-3 -right-2 text-6xl opacity-20 transition duration-300 group-hover:scale-125 group-hover:opacity-30"><?php echo e($icon($cat->name)); ?></span>
                <span class="text-3xl"><?php echo e($icon($cat->name)); ?></span>
                <div class="mt-3 text-sm font-bold leading-tight"><?php echo e($cat->name); ?></div>
                <div class="mt-1 text-xs font-medium opacity-70 transition group-hover:translate-x-1">Xem truyện →</div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>
<?php else: ?>

<form method="GET" action="<?php echo e(route('books.index')); ?>" class="mb-5 flex flex-col gap-2 rounded-2xl bg-white p-2 shadow-card ring-1 ring-amber-900/10 sm:flex-row">
    <div class="relative flex-1">
        <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Tìm theo tên sách hoặc tác giả..." class="w-full rounded-xl border-0 py-3 pl-12 pr-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
    </div>
    <select name="category" class="rounded-xl border-0 bg-stone-50 py-3 pl-3.5 pr-9 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-500">
        <option value="">Tất cả thể loại</option>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($cat->id); ?>" <?php if(request('category') == $cat->id): echo 'selected'; endif; ?>><?php echo e($cat->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button type="submit" class="btn btn-primary px-7 py-3">Tìm kiếm</button>
</form>
<div class="mb-6 flex flex-wrap items-center gap-2">
    <a href="<?php echo e(route('books.index')); ?>" class="rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-stone-600 ring-1 ring-inset ring-stone-200 transition hover:bg-stone-50">← Tất cả</a>
    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('books.index', array_filter(['q' => request('q'), 'category' => $cat->id]))); ?>"
           class="rounded-full px-4 py-1.5 text-sm font-semibold transition <?php echo e(request('category') == $cat->id ? 'bg-stone-900 text-white shadow-md' : 'bg-white text-stone-600 ring-1 ring-inset ring-stone-200 hover:bg-stone-50'); ?>"><?php echo e($cat->name); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>


<div class="mb-7 flex flex-wrap items-end justify-between gap-3">
    <div>
        <span class="eyebrow"><?php echo e($hasFilter ? 'Kết quả tìm kiếm' : 'Thư viện'); ?></span>
        <h2 class="section-title mt-2"><?php echo e($hasFilter ? 'Tìm thấy ' . $books->total() . ' truyện' : 'Truyện mới cập nhật'); ?></h2>
    </div>
    <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('books.create')); ?>" class="btn btn-secondary btn-sm">+ Gửi truyện của bạn</a>
    <?php endif; ?>
</div>

<div class="grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 lg:grid-cols-4">
    <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('books.show', $book)); ?>" class="group fade-up flex flex-col">
            <div class="relative rounded-2xl bg-gradient-to-b from-amber-50 to-orange-100/70 px-6 pb-6 pt-7 ring-1 ring-amber-900/10 transition duration-300 group-hover:-translate-y-2 group-hover:shadow-lift">
                <?php if($book->created_at->isAfter(now()->subDays(7))): ?>
                    <span class="absolute left-3 top-3 z-10 rounded-full bg-rose-500 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white shadow">Mới</span>
                <?php endif; ?>
                <?php echo $__env->make('partials.cover', ['book' => $book, 'class' => 'aspect-[3/4] w-full transition duration-300 group-hover:-rotate-2 group-hover:scale-[1.03]'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <span class="absolute inset-x-6 bottom-9 z-10 translate-y-3 rounded-xl bg-white/95 py-2 text-center text-xs font-bold text-brand-700 opacity-0 shadow-lg transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">📖 Xem &amp; đọc ngay</span>
            </div>
            <div class="mt-4 px-1">
                <?php if($book->category): ?>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-brand-700"><?php echo e($book->category->name); ?></span>
                <?php endif; ?>
                <h3 class="mt-1 line-clamp-2 font-display text-lg font-bold leading-snug text-stone-900 transition group-hover:text-brand-700"><?php echo e($book->title); ?></h3>
                <p class="mt-1 flex items-center gap-1.5 text-sm text-stone-500"><span class="grid h-5 w-5 place-items-center rounded-full bg-stone-100 text-[10px]">✍</span><?php echo e($book->author ?: 'Chưa rõ tác giả'); ?></p>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full overflow-hidden rounded-3xl border-2 border-dashed border-amber-900/20 bg-white/70 px-6 py-16 text-center">
            <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-amber-100 text-4xl">🔍</div>
            <p class="mt-4 font-display text-2xl font-bold text-stone-800">Chưa có truyện nào phù hợp</p>
            <p class="mx-auto mt-1 max-w-sm text-sm text-stone-500">Thử đổi từ khóa, chọn thể loại khác, hoặc xem lại toàn bộ thư viện nhé.</p>
            <a href="<?php echo e(route('books.index')); ?>" class="btn btn-primary mt-5">Xem tất cả truyện</a>
        </div>
    <?php endif; ?>
</div>

<div class="mt-12">
    <?php echo e($books->links()); ?>

</div>

<?php if (! ($hasFilter)): ?>

<section class="reveal mt-20">
    <div class="mb-10 text-center"><span class="eyebrow">Bắt đầu thật dễ</span><h2 class="section-title mt-2">Đọc sách chỉ với 4 bước</h2></div>
    <ol class="relative grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
        <div class="pointer-events-none absolute left-[12%] right-[12%] top-8 hidden border-t-2 border-dashed border-amber-900/20 lg:block"></div>
        <?php $__currentLoopData = [['🔎','Tìm truyện','Tìm theo tên, tác giả hoặc thể loại yêu thích.'],['📖','Đọc online','Mở sách và đọc từng trang ngay trên trình duyệt.'],['🔖','Lưu & ghi chú','Tiến độ tự lưu, ghi chú riêng cho từng cuốn.'],['✍️','Chia sẻ','Gửi truyện của bạn để Admin xét duyệt và xuất bản.']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => [$i,$t,$d]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="relative text-center">
                <div class="relative mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-white text-3xl shadow-card ring-1 ring-amber-900/10">
                    <?php echo e($i); ?>

                    <span class="absolute -right-2 -top-2 grid h-6 w-6 place-items-center rounded-full bg-stone-900 text-xs font-bold text-white"><?php echo e($n + 1); ?></span>
                </div>
                <h3 class="mt-4 font-display text-lg font-bold text-stone-900"><?php echo e($t); ?></h3>
                <p class="mx-auto mt-1 max-w-[14rem] text-sm leading-relaxed text-stone-600"><?php echo e($d); ?></p>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ol>
</section>


<section class="reveal relative mt-20 overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-800 via-brand-900 to-stone-900 px-6 py-14 text-center text-white sm:px-16">
    <div class="pointer-events-none absolute -left-6 -top-10 font-display text-[16rem] leading-none text-white/5">“</div>
    <div class="pointer-events-none absolute -bottom-24 -right-10 h-72 w-72 rounded-full bg-amber-400/15 blur-3xl"></div>
    <div class="relative mx-auto max-w-3xl">
        <div class="text-3xl">📚</div>
        <blockquote id="quote-text" class="mt-4 min-h-[7rem] font-display text-2xl font-semibold italic leading-snug transition-opacity duration-500 sm:text-3xl">“Một người đọc sách sống cả ngàn cuộc đời trước khi chết. Người không bao giờ đọc chỉ sống một.”</blockquote>
        <div id="quote-author" class="mt-4 text-sm font-semibold uppercase tracking-widest text-amber-300 transition-opacity duration-500">George R. R. Martin</div>
        <div class="mt-6 flex justify-center gap-2" id="quote-dots"></div>
    </div>
</section>
<script>
    (function () {
        var Q = [
            ['Một người đọc sách sống cả ngàn cuộc đời trước khi chết. Người không bao giờ đọc chỉ sống một.', 'George R. R. Martin'],
            ['Đọc một cuốn sách hay giống như trò chuyện với những bộ óc đẹp nhất của các thế kỷ trước.', 'René Descartes'],
            ['Không có người bạn nào trung thành bằng một cuốn sách.', 'Ernest Hemingway'],
            ['Hôm nay một người đọc, ngày mai một người dẫn dắt.', 'Margaret Fuller']
        ], i = 0, t = document.getElementById('quote-text'), a = document.getElementById('quote-author'), d = document.getElementById('quote-dots'), timer;
        if (!t) return;
        Q.forEach(function (_, k) { var b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', 'Câu ' + (k + 1)); b.className = 'h-2 w-2 rounded-full bg-white/30 transition-all'; b.onclick = function () { show(k); restart(); }; d.appendChild(b); });
        function paint() { [].forEach.call(d.children, function (b, k) { b.className = 'h-2 rounded-full transition-all ' + (k === i ? 'w-6 bg-amber-300' : 'w-2 bg-white/30'); }); }
        function show(k) { i = k; t.style.opacity = a.style.opacity = 0; setTimeout(function () { t.textContent = '“' + Q[i][0] + '”'; a.textContent = Q[i][1]; t.style.opacity = a.style.opacity = 1; paint(); }, 350); }
        function restart() { clearInterval(timer); timer = setInterval(function () { show((i + 1) % Q.length); }, 6500); }
        paint(); restart();
    })();
</script>


<section class="reveal relative mt-20 overflow-hidden rounded-[2rem] bg-stone-900 px-6 py-14 text-white sm:px-14">
    <div class="pointer-events-none absolute -left-10 top-0 h-60 w-60 rounded-full bg-amber-400/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-10 bottom-0 h-60 w-60 rounded-full bg-brand-400/25 blur-3xl"></div>
    <div class="relative grid items-center gap-8 md:grid-cols-[1.4fr_1fr]">
        <div>
            <span class="text-4xl">✍️</span>
            <h2 class="mt-3 font-display text-3xl font-extrabold leading-tight sm:text-4xl">Bạn có câu chuyện hay?<br><span class="text-amber-300">Hãy để Readzy kể cùng bạn.</span></h2>
            <p class="mt-4 max-w-lg text-stone-300">Gửi truyện của bạn lên Readzy. Sau khi được Admin phê duyệt, mọi người có thể đọc, đánh giá và bình luận tác phẩm của bạn.</p>
            <div class="mt-7 flex flex-wrap gap-3">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('books.create')); ?>" class="btn btn-amber px-7 py-3.5 text-[15px]">Gửi truyện ngay →</a>
                    <a href="<?php echo e(route('books.my')); ?>" class="btn px-6 py-3.5 text-white ring-1 ring-inset ring-white/30 hover:bg-white/10">Truyện của tôi</a>
                <?php else: ?>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-amber px-7 py-3.5 text-[15px]">Tạo tài khoản miễn phí →</a>
                    <a href="<?php echo e(route('login')); ?>" class="btn px-6 py-3.5 text-white ring-1 ring-inset ring-white/30 hover:bg-white/10">Đăng nhập</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="relative mx-auto hidden h-52 w-full max-w-xs md:block" aria-hidden="true">
            <div class="book-cover absolute left-2 top-8 h-40 w-28 -rotate-12 bg-gradient-to-br from-rose-500 to-red-700"></div>
            <div class="book-cover absolute left-20 top-0 h-48 w-32 rotate-3 bg-gradient-to-br from-brand-500 to-emerald-800"></div>
            <div class="book-cover absolute right-0 top-10 h-40 w-28 rotate-12 bg-gradient-to-br from-amber-400 to-orange-600"></div>
        </div>
    </div>
</section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Downloads\Nhóm_12_QLDA_code late\readzy\resources\views/books/index.blade.php ENDPATH**/ ?>