<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#0f766e">
    <title><?php echo $__env->yieldContent('title', 'Readzy - Thư viện cá nhân'); ?></title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E📚%3C/text%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,600;1,700&family=Lora:ital,wght@0,400;0,500;0,600;1,400&subset=vietnamese&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Be Vietnam Pro"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        serif: ['Lora', 'Georgia', 'serif'],
                        display: ['"Playfair Display"', 'Georgia', 'serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdfa', 100: '#ccfbf1', 200: '#99f6e4', 300: '#5eead4', 400: '#2dd4bf',
                            500: '#14b8a6', 600: '#0d9488', 700: '#0f766e', 800: '#115e59', 900: '#134e4a',
                        },
                        paper: '#fbf7f0',
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(16,24,40,.04), 0 6px 20px -6px rgba(16,24,40,.10)',
                        lift: '0 18px 40px -12px rgba(15,118,110,.40)',
                        glow: '0 0 0 4px rgba(20,184,166,.18)',
                        book: '6px 8px 18px -4px rgba(60,40,20,.35)',
                    },
                    keyframes: {
                        floaty: { '0%,100%': { transform: 'translateY(0) rotate(var(--r,0deg))' }, '50%': { transform: 'translateY(-14px) rotate(var(--r,0deg))' } },
                        marquee: { from: { transform: 'translateX(0)' }, to: { transform: 'translateX(-50%)' } },
                        shine: { from: { transform: 'translateX(-120%) skewX(-20deg)' }, to: { transform: 'translateX(220%) skewX(-20deg)' } },
                    },
                    animation: {
                        floaty: 'floaty 6s ease-in-out infinite',
                        marquee: 'marquee 38s linear infinite',
                    },
                },
            },
        }
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .btn { @apply relative inline-flex select-none items-center justify-center gap-2 overflow-hidden rounded-xl px-4 py-2.5 text-sm font-semibold transition duration-200 focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/30 disabled:opacity-50; }
            .btn-primary { @apply bg-gradient-to-b from-brand-500 to-brand-700 text-white shadow-[0_8px_20px_-8px_rgba(15,118,110,.7),inset_0_1px_0_rgba(255,255,255,.25)] hover:-translate-y-0.5 hover:from-brand-500 hover:to-brand-800 hover:shadow-lift active:translate-y-0 active:scale-[.98]; }
            .btn-primary::after { content: ''; @apply pointer-events-none absolute inset-y-0 -left-full w-1/2 bg-white/25 opacity-0; }
            .btn-primary:hover::after { @apply opacity-100; animation: shine .8s ease; }
            .btn-amber { @apply bg-gradient-to-b from-amber-300 to-amber-500 text-stone-900 shadow-[0_8px_20px_-8px_rgba(245,158,11,.8),inset_0_1px_0_rgba(255,255,255,.5)] hover:-translate-y-0.5 hover:from-amber-300 hover:to-amber-400 active:scale-[.98]; }
            .btn-secondary { @apply bg-white text-stone-700 ring-1 ring-inset ring-stone-200 shadow-sm hover:-translate-y-0.5 hover:bg-stone-50 hover:ring-stone-300 hover:shadow-md active:scale-[.98]; }
            .btn-dark { @apply bg-stone-900 text-white shadow-md hover:-translate-y-0.5 hover:bg-stone-800 active:scale-[.98]; }
            .btn-danger { @apply bg-red-50 text-red-700 ring-1 ring-inset ring-red-200 hover:bg-red-100; }
            .btn-sm { @apply rounded-lg px-3 py-1.5 text-xs; }
            .input { @apply block w-full rounded-xl border-0 bg-white px-3.5 py-2.5 text-sm text-stone-800 shadow-sm ring-1 ring-inset ring-stone-200 transition placeholder:text-stone-400 hover:ring-stone-300 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-brand-500; }
            .label { @apply mb-1.5 block text-sm font-semibold text-stone-700; }
            .hint { @apply mt-1.5 text-xs text-stone-500; }
            .card { @apply rounded-2xl bg-white shadow-card ring-1 ring-stone-200/70; }
            .page-title { @apply font-display text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl; }
            .eyebrow { @apply inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.18em] text-brand-700; }
            .eyebrow::before { content: ''; @apply h-px w-6 bg-brand-600; }
            .section-title { @apply font-display text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl; }
            .th { @apply px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500; }
            .td { @apply px-5 py-4; }
            .link { @apply font-medium text-brand-600 underline-offset-4 hover:text-brand-800 hover:underline; }
            .badge { @apply inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset; }
            .chip { @apply inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3.5 py-1.5 text-sm text-stone-700 ring-1 ring-amber-900/10; }
            .glass { @apply bg-white/70 backdrop-blur-md ring-1 ring-white/60 shadow-card; }
            .gradient-text { @apply bg-gradient-to-r from-brand-600 via-emerald-500 to-amber-500 bg-clip-text text-transparent; }
        }
    </style>
    <style>
        body { -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility; background-color: #fbf7f0;
               background-image: radial-gradient(#e7dccb 1px, transparent 1px); background-size: 22px 22px; }
        ::selection { background: #99f6e4; color: #134e4a; }
        .star-group label:hover, .star-group label:hover ~ label, .star-group input:checked ~ label { color: #f59e0b; }
        .book-cover { position: relative; border-radius: 4px 10px 10px 4px; box-shadow: 6px 8px 18px -4px rgba(60,40,20,.35); }
        .book-cover::before { content: ''; position: absolute; inset: 0 auto 0 0; width: 9px; z-index: 2;
               background: linear-gradient(90deg, rgba(0,0,0,.28), rgba(255,255,255,.18) 60%, rgba(0,0,0,.05)); }
        .book-cover::after { content: ''; position: absolute; inset: 0; z-index: 2; border-radius: inherit; pointer-events: none;
               background: linear-gradient(135deg, rgba(255,255,255,.25), transparent 45%); }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
        .fade-up { animation: fadeUp .6s ease both; }
        .fade-up:nth-child(2) { animation-delay: .06s; } .fade-up:nth-child(3) { animation-delay: .12s; } .fade-up:nth-child(4) { animation-delay: .18s; }
        .fade-up:nth-child(5) { animation-delay: .24s; } .fade-up:nth-child(6) { animation-delay: .3s; } .fade-up:nth-child(n+7) { animation-delay: .36s; }
        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.in { opacity: 1; transform: none; }
        .no-js .reveal { opacity: 1; transform: none; }
        .dots-bg { background-image: radial-gradient(rgba(120,80,20,.16) 1.2px, transparent 1.2px); background-size: 18px 18px; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        @media (prefers-reduced-motion: reduce) { .fade-up, .reveal, .animate-floaty, .animate-marquee { animation: none !important; opacity: 1 !important; transform: none !important; } }
    </style>
</head>
<body class="flex min-h-screen flex-col font-sans text-stone-800">
    <div class="h-1 w-full bg-gradient-to-r from-amber-400 via-brand-500 to-emerald-500"></div>

    <?php
        $nav = fn ($pattern) => request()->routeIs($pattern)
            ? 'bg-brand-50 text-brand-800 ring-1 ring-brand-200'
            : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900';
    ?>

    <header class="sticky top-0 z-40 border-b border-amber-900/10 bg-paper/85 backdrop-blur-xl">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
            <a href="<?php echo e(route('books.index')); ?>" class="group flex items-center gap-2.5">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-xl shadow-md ring-2 ring-white transition group-hover:rotate-6">📚</span>
                <span class="font-display text-2xl font-extrabold tracking-tight text-stone-900">Readzy<span class="text-amber-500">.</span></span>
            </a>

            <nav class="hidden items-center gap-1 text-sm font-medium md:flex">
                <a href="<?php echo e(route('books.index')); ?>" class="rounded-xl px-3.5 py-2 transition <?php echo e($nav('books.index')); ?>">Thư viện</a>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('books.create')); ?>" class="rounded-xl px-3.5 py-2 transition <?php echo e($nav('books.create')); ?>">Gửi truyện</a>
                    <a href="<?php echo e(route('books.my')); ?>" class="rounded-xl px-3.5 py-2 transition <?php echo e($nav('books.my')); ?>">Truyện của tôi</a>
                    <a href="<?php echo e(route('reading.personal')); ?>" class="rounded-xl px-3.5 py-2 transition <?php echo e($nav('reading.personal')); ?>">Thống kê &amp; ghi chú</a>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="ml-1 rounded-xl px-3.5 py-2 transition <?php echo e(request()->routeIs('admin.*') ? 'bg-amber-100 text-amber-800 ring-1 ring-amber-300' : 'text-amber-700 hover:bg-amber-50'); ?>">⚙️ Quản trị</a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <?php if(auth()->guard()->check()): ?>
                    <div class="flex items-center gap-2.5 rounded-full bg-white py-1 pl-1 pr-4 shadow-sm ring-1 ring-stone-200">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-gradient-to-br from-brand-400 to-brand-700 text-sm font-bold text-white"><?php echo e(mb_strtoupper(mb_substr(auth()->user()->name, 0, 1))); ?></span>
                        <span class="max-w-[130px] truncate text-sm font-semibold text-stone-700"><?php echo e(auth()->user()->name); ?></span>
                    </div>
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-secondary btn-sm">Đăng xuất</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="rounded-xl px-3.5 py-2 text-sm font-semibold text-stone-600 transition hover:bg-stone-100">Đăng nhập</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-sm px-4 py-2">Đăng ký miễn phí</a>
                <?php endif; ?>
            </div>

            <button type="button" class="grid h-10 w-10 place-items-center rounded-xl text-stone-600 ring-1 ring-stone-200 hover:bg-stone-100 md:hidden"
                    onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" aria-label="Mở menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden border-t border-amber-900/10 bg-paper px-4 py-3 md:hidden">
            <div class="flex flex-col gap-1 text-sm font-medium">
                <a href="<?php echo e(route('books.index')); ?>" class="rounded-xl px-3 py-2.5 <?php echo e($nav('books.index')); ?>">Thư viện</a>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('books.create')); ?>" class="rounded-xl px-3 py-2.5 <?php echo e($nav('books.create')); ?>">Gửi truyện</a>
                    <a href="<?php echo e(route('books.my')); ?>" class="rounded-xl px-3 py-2.5 <?php echo e($nav('books.my')); ?>">Truyện của tôi</a>
                    <a href="<?php echo e(route('reading.personal')); ?>" class="rounded-xl px-3 py-2.5 <?php echo e($nav('reading.personal')); ?>">Thống kê &amp; ghi chú</a>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="rounded-xl px-3 py-2.5 text-amber-700 hover:bg-amber-50">⚙️ Quản trị</a>
                    <?php endif; ?>
                    <div class="mt-2 flex items-center justify-between border-t border-amber-900/10 pt-3">
                        <span class="text-stone-600">Xin chào, <b><?php echo e(auth()->user()->name); ?></b></span>
                        <form action="<?php echo e(route('logout')); ?>" method="POST"><?php echo csrf_field(); ?><button class="btn btn-secondary btn-sm">Đăng xuất</button></form>
                    </div>
                <?php else: ?>
                    <div class="mt-2 flex gap-2 border-t border-amber-900/10 pt-3">
                        <a href="<?php echo e(route('login')); ?>" class="btn btn-secondary flex-1">Đăng nhập</a>
                        <a href="<?php echo e(route('register')); ?>" class="btn btn-primary flex-1">Đăng ký</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:py-10">
        <?php if(session('success')): ?>
            <div data-flash class="mb-6 flex items-start gap-3 rounded-2xl bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800 shadow-sm ring-1 ring-inset ring-emerald-200">
                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-emerald-500 text-xs text-white">✓</span><span class="pt-0.5"><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div data-flash class="mb-6 flex items-start gap-3 rounded-2xl bg-red-50 px-5 py-4 text-sm font-medium text-red-800 shadow-sm ring-1 ring-inset ring-red-200">
                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-red-500 text-xs text-white">!</span><span class="pt-0.5"><?php echo e(session('error')); ?></span>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="relative mt-10 bg-stone-900 text-stone-300">
        <svg class="absolute -top-px left-0 block h-6 w-full text-paper" viewBox="0 0 1200 24" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0h1200v8c-100 14-200 16-300 8S700 0 600 8 300 24 200 20 60 6 0 8z" fill="currentColor"/></svg>
        <div class="mx-auto grid max-w-6xl gap-10 px-4 pb-10 pt-16 sm:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <div class="font-display text-3xl font-extrabold text-white">Readzy<span class="text-amber-400">.</span></div>
                <p class="mt-3 max-w-sm text-sm leading-relaxed text-stone-400">Thư viện cá nhân để đọc truyện online, lưu tiến độ và ghi chú riêng cho từng cuốn sách. Đọc nhiều hơn, nhớ lâu hơn.</p>
                <div class="mt-5 flex gap-2 text-lg">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-white/10">📖</span>
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-white/10">🔖</span>
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-white/10">📝</span>
                </div>
            </div>
            <div class="text-sm">
                <div class="mb-3 font-semibold text-white">Khám phá</div>
                <ul class="space-y-2 text-stone-400">
                    <li><a href="<?php echo e(route('books.index')); ?>" class="transition hover:text-amber-300">Thư viện truyện</a></li>
                    <?php if(auth()->guard()->check()): ?>
                        <li><a href="<?php echo e(route('books.create')); ?>" class="transition hover:text-amber-300">Gửi truyện của bạn</a></li>
                        <li><a href="<?php echo e(route('books.my')); ?>" class="transition hover:text-amber-300">Truyện của tôi</a></li>
                        <li><a href="<?php echo e(route('reading.personal')); ?>" class="transition hover:text-amber-300">Thống kê &amp; ghi chú</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo e(route('register')); ?>" class="transition hover:text-amber-300">Tạo tài khoản</a></li>
                        <li><a href="<?php echo e(route('login')); ?>" class="transition hover:text-amber-300">Đăng nhập</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="text-sm">
                <div class="mb-3 font-semibold text-white">Tính năng</div>
                <ul class="space-y-2 text-stone-400">
                    <li>✓ Đọc truyện online</li>
                    <li>✓ Lưu tiến độ tự động</li>
                    <li>✓ Ghi chú riêng tư</li>
                    <li>✓ Đánh giá &amp; bình luận</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-1 px-4 py-4 text-xs text-stone-500 sm:flex-row">
                <span>&copy; <?php echo e(date('Y')); ?> Readzy. Hệ thống quản lý thư viện cá nhân.</span>
                <span>Made with ♥ for readers</span>
            </div>
        </div>
    </footer>

    <button id="to-top" type="button" aria-label="Lên đầu trang"
            class="fixed bottom-6 right-6 z-40 hidden h-12 w-12 place-items-center rounded-full bg-gradient-to-b from-brand-500 to-brand-700 text-lg text-white shadow-lift transition hover:-translate-y-1"
            onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</button>

    <script>
        (function () {
            var t = document.getElementById('to-top');
            window.addEventListener('scroll', function () { var on = window.scrollY > 400; t.classList.toggle('hidden', !on); t.classList.toggle('grid', on); }, { passive: true });

            document.querySelectorAll('[data-flash]').forEach(function (el) {
                setTimeout(function () { el.style.transition = 'opacity .5s, transform .5s'; el.style.opacity = 0; el.style.transform = 'translateY(-8px)'; setTimeout(function () { el.remove(); }, 500); }, 5000);
            });

            var items = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) { items.forEach(function (i) { i.classList.add('in'); }); }
            else {
                var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }); }, { threshold: .12 });
                items.forEach(function (i) { io.observe(i); });
            }

            document.querySelectorAll('[data-count]').forEach(function (el) {
                var end = parseInt(el.dataset.count) || 0, start = null;
                function step(ts) { start = start || ts; var p = Math.min(1, (ts - start) / 1100); el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }
                requestAnimationFrame(step);
            });
        })();
    </script>
</body>
</html>
<?php /**PATH C:\Users\user\Downloads\Nhóm_12_QLDA_code late\readzy\resources\views/layouts/app.blade.php ENDPATH**/ ?>