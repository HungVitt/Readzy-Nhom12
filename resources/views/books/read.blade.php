@extends('layouts.app')
@section('title', 'Đọc: ' . $book->title)

@php
    $pct = min(100, round($currentPage / max(1, $totalPages) * 100));
    $pageUrl = route('books.read.page', [$book, 1]);
@endphp

@section('content')
<div id="reader-wrap" data-theme="paper" class="-mx-4 -my-8 min-h-[80vh] px-4 py-8 transition-colors sm:-my-10 sm:py-10">
<div class="mx-auto max-w-3xl">
    <div class="mb-5 flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ route('books.show', $book) }}" class="rd-muted text-sm font-medium hover:underline">← Quay lại thông tin sách</a>
            <h1 class="mt-1 font-display text-3xl font-extrabold leading-tight">{{ $book->title }}</h1>
            <p class="rd-muted text-sm">{{ $book->author ?: 'Chưa rõ tác giả' }}</p>
        </div>

        <div class="flex shrink-0 items-center gap-2 rounded-2xl bg-white/80 p-1.5 shadow-card ring-1 ring-black/10" aria-label="Tùy chỉnh đọc">
            <button type="button" data-fs="-1" class="grid h-9 w-9 place-items-center rounded-lg text-sm font-bold text-stone-700 hover:bg-stone-100" title="Giảm cỡ chữ">A-</button>
            <button type="button" data-fs="1" class="grid h-9 w-9 place-items-center rounded-lg text-base font-bold text-stone-700 hover:bg-stone-100" title="Tăng cỡ chữ">A+</button>
            <span class="mx-1 h-6 w-px bg-stone-200"></span>
            <button type="button" data-theme="paper" class="grid h-9 w-9 place-items-center rounded-lg hover:bg-stone-100" title="Nền sáng">☀️</button>
            <button type="button" data-theme="sepia" class="grid h-9 w-9 place-items-center rounded-lg hover:bg-stone-100" title="Nền giấy cũ">📜</button>
            <button type="button" data-theme="night" class="grid h-9 w-9 place-items-center rounded-lg hover:bg-stone-100" title="Nền tối">🌙</button>
        </div>
    </div>

    <div class="mb-6">
        <div class="rd-muted mb-1.5 flex justify-between text-xs">
            <span>Trang {{ $currentPage }} / {{ $totalPages }}</span><span class="font-bold">{{ $pct }}%</span>
        </div>
        <div class="h-2 w-full overflow-hidden rounded-full bg-black/10"><div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-emerald-600 transition-all" style="width: {{ $pct }}%"></div></div>
    </div>

    <article id="reader" class="rd-paper min-h-[460px] whitespace-pre-line rounded-2xl p-7 font-serif shadow-book ring-1 ring-black/10 sm:p-14" style="font-size: 18px">{{ $content }}</article>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        @if($currentPage > 1)
            <a id="prev" href="{{ route('books.read.page', [$book, $currentPage - 1]) }}" class="btn btn-secondary px-5 py-3">← Trang trước</a>
        @else
            <span></span>
        @endif

        <form id="jump" class="flex items-center gap-2 text-sm" data-url="{{ $pageUrl }}" data-max="{{ $totalPages }}">
            <span class="rd-muted">Đến trang</span>
            <input type="number" min="1" max="{{ $totalPages }}" value="{{ $currentPage }}" class="w-20 rounded-lg border-0 bg-white px-2 py-2 text-center text-sm text-stone-800 ring-1 ring-inset ring-stone-300 focus:outline-none focus:ring-2 focus:ring-brand-500">
            <button class="btn btn-secondary btn-sm">Đi</button>
        </form>

        @if($currentPage < $totalPages)
            <a id="next" href="{{ route('books.read.page', [$book, $currentPage + 1]) }}" class="btn btn-primary px-5 py-3">Trang sau →</a>
        @else
            <span class="rounded-xl bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">🎉 Bạn đã đọc hết truyện</span>
        @endif
    </div>

    <p class="rd-muted mt-3 text-center text-xs">Tiến độ đọc được tự động lưu mỗi khi chuyển trang · Dùng phím ← → để lật trang.</p>

    <section class="card mt-8 p-6">
        <h2 class="flex items-center gap-2 font-display text-xl font-bold text-stone-900">📝 Ghi chú cá nhân</h2>
        <p class="mb-4 mt-1 text-sm text-stone-500">Chỉ bạn nhìn thấy ghi chú này. Ghi chú được lưu riêng theo tài khoản của bạn cho cuốn sách này.</p>
        <form method="POST" action="{{ route('books.note.save', $book) }}">@csrf @method('PUT')
            <textarea name="note" rows="5" maxlength="20000" class="input" placeholder="Ghi lại suy nghĩ, trích dẫn hoặc điều muốn nhớ...">{{ old('note', $note?->note ?? '') }}</textarea>
            @error('note')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            <button class="btn btn-primary mt-3">Lưu ghi chú riêng</button>
        </form>
    </section>
</div>
</div>

<style>
    #reader-wrap[data-theme="paper"] { background: transparent; }
    #reader-wrap[data-theme="paper"] .rd-paper { background: #fffdf8; color: #292524; }
    #reader-wrap[data-theme="sepia"] { background: #ecdcb9; }
    #reader-wrap[data-theme="sepia"] .rd-paper { background: #f6ead0; color: #4a3b22; }
    #reader-wrap[data-theme="night"] { background: #14120f; color: #e7e5e4; }
    #reader-wrap[data-theme="night"] .rd-paper { background: #1f1c18; color: #d6d3d1; }
    #reader-wrap[data-theme="night"] h1 { color: #fafaf9; }
    .rd-muted { color: #78716c; }
    #reader-wrap[data-theme="night"] .rd-muted { color: #a8a29e; }
    #reader-wrap[data-theme="sepia"] .rd-muted { color: #7a6a4a; }
</style>
<script>
    (function () {
        var wrap = document.getElementById('reader-wrap'), el = document.getElementById('reader'), size = 18, theme = 'paper';
        try { size = parseInt(localStorage.getItem('readzy_fs')) || 18; theme = localStorage.getItem('readzy_theme') || 'paper'; } catch (e) {}
        function apply() { el.style.fontSize = size + 'px'; el.style.lineHeight = (size * 1.85) + 'px'; wrap.dataset.theme = theme; }
        apply();
        document.querySelectorAll('[data-fs]').forEach(function (b) {
            b.addEventListener('click', function () {
                size = Math.min(28, Math.max(14, size + parseInt(b.dataset.fs) * 2));
                try { localStorage.setItem('readzy_fs', size); } catch (e) {}
                apply();
            });
        });
        document.querySelectorAll('button[data-theme]').forEach(function (b) {
            b.addEventListener('click', function () { theme = b.dataset.theme; try { localStorage.setItem('readzy_theme', theme); } catch (e) {} apply(); });
        });
        var j = document.getElementById('jump');
        j.addEventListener('submit', function (e) {
            e.preventDefault();
            var n = Math.min(parseInt(j.dataset.max), Math.max(1, parseInt(j.querySelector('input').value) || 1));
            window.location.href = j.dataset.url.replace(/\/1$/, '/' + n);
        });
        document.addEventListener('keydown', function (e) {
            if (/INPUT|TEXTAREA|SELECT/.test(e.target.tagName)) return;
            var a = e.key === 'ArrowLeft' ? document.getElementById('prev') : e.key === 'ArrowRight' ? document.getElementById('next') : null;
            if (a) window.location.href = a.href;
        });
    })();
</script>
@endsection
