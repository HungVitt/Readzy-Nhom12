@extends('layouts.app')
@section('title', $book->title . ' - Readzy')

@php
    $total = $book->reviews->count();
    $dist = $book->reviews->groupBy('rating')->map->count();
@endphp

@section('content')
<nav class="mb-5 flex flex-wrap items-center gap-2 text-sm text-stone-500">
    <a href="{{ route('books.index') }}" class="hover:text-brand-700">Thư viện</a><span>›</span>
    @if($book->category)
        <a href="{{ route('books.index', ['category' => $book->category->id]) }}" class="hover:text-brand-700">{{ $book->category->name }}</a><span>›</span>
    @endif
    <span class="truncate font-medium text-stone-700">{{ $book->title }}</span>
</nav>

<section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-amber-100 via-orange-50 to-teal-100 p-6 shadow-card ring-1 ring-amber-900/10 sm:p-10">
    <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-amber-300/40 blur-3xl"></div>
    <div class="dots-bg pointer-events-none absolute inset-0 opacity-50 [mask-image:linear-gradient(to_right,transparent,black)]"></div>
    <div class="pointer-events-none absolute -bottom-16 right-6 select-none font-display text-[18rem] font-black leading-none text-amber-900/[.06]" aria-hidden="true">{{ mb_strtoupper(mb_substr($book->title, 0, 1)) }}</div>
    <div class="relative flex flex-col gap-8 md:flex-row md:gap-12">
        <div class="mx-auto w-52 shrink-0 md:mx-0 md:w-60">
            @include('partials.cover', ['book' => $book, 'class' => 'aspect-[3/4] w-full'])
        </div>

        <div class="flex-1">
            <div class="flex flex-wrap items-center gap-2">
                @if($book->category)
                    <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-700 ring-1 ring-brand-200">{{ $book->category->name }}</span>
                @endif
                @if($book->status !== 'approved')
                    @include('partials.status-badge', ['status' => $book->status])
                @endif
            </div>

            <h1 class="mt-3 font-display text-4xl font-extrabold leading-tight text-stone-900 sm:text-5xl">{{ $book->title }}</h1>
            <p class="mt-2 text-lg text-stone-600">của <span class="font-semibold text-stone-800">{{ $book->author ?: 'Chưa rõ tác giả' }}</span></p>

            <div class="mt-5 flex flex-wrap gap-2 text-sm">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3.5 py-1.5 font-semibold text-stone-800 ring-1 ring-amber-900/10"><span class="text-amber-500">★</span> {{ $averageRating ?: 'Chưa có' }} <span class="font-normal text-stone-500">/ 5</span></span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3.5 py-1.5 text-stone-700 ring-1 ring-amber-900/10">💬 {{ $total }} đánh giá</span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3.5 py-1.5 text-stone-700 ring-1 ring-amber-900/10">📄 {{ $book->total_pages }} trang</span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3.5 py-1.5 text-stone-700 ring-1 ring-amber-900/10">🗓 {{ $book->created_at->format('d/m/Y') }}</span>
            </div>

            <div class="mt-7 flex flex-wrap items-center gap-3">
                @auth
                    <a href="{{ route('books.read', $book) }}" class="btn btn-primary px-7 py-3.5 text-base shadow-lift">
                        📖 {{ $progress ? 'Đọc tiếp (trang ' . $progress->current_page . '/' . $book->total_pages . ')' : 'Bắt đầu đọc' }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary px-7 py-3.5 text-base shadow-lift">🔐 Đăng nhập để đọc</a>
                @endauth
                @if($book->story_file_path)
                    <a class="btn bg-white/90 px-5 py-3.5 text-stone-700 ring-1 ring-inset ring-amber-900/10 hover:bg-white" href="{{ asset('storage/' . $book->story_file_path) }}" target="_blank" rel="noopener">📎 Tệp truyện (Word/PDF)</a>
                @endif
            </div>

            @auth
                @if($progress)
                    @php($pp = min(100, round($progress->current_page / max(1, $book->total_pages) * 100)))
                    <div class="mt-6 max-w-md">
                        <div class="mb-1.5 flex justify-between text-xs text-stone-600"><span>Tiến độ của bạn</span><span class="font-bold text-stone-800">{{ $pp }}%</span></div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-white/80 ring-1 ring-amber-900/10"><div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-emerald-600" style="width: {{ $pp }}%"></div></div>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</section>

<div class="mt-8 grid gap-6 lg:grid-cols-[1.6fr_1fr]">
    <section class="card p-6 sm:p-8">
        <h2 class="font-display text-2xl font-bold text-stone-900">Giới thiệu</h2>
        <p class="mt-3 whitespace-pre-line text-[15px] leading-8 text-stone-700">{{ $book->description ?: 'Chưa có mô tả cho truyện này.' }}</p>
    </section>

    <aside class="card p-6 sm:p-8">
        <h2 class="font-display text-2xl font-bold text-stone-900">Đánh giá</h2>
        <div class="mt-4 flex items-center gap-5">
            <div class="text-center">
                <div class="font-display text-5xl font-extrabold text-stone-900">{{ $averageRating ?: '–' }}</div>
                <div class="mt-1 text-amber-400">{{ str_repeat('★', (int) round($averageRating ?: 0)) }}<span class="text-stone-200">{{ str_repeat('★', 5 - (int) round($averageRating ?: 0)) }}</span></div>
                <div class="mt-1 text-xs text-stone-500">{{ $total }} lượt</div>
            </div>
            <div class="flex-1 space-y-1.5">
                @for($i = 5; $i >= 1; $i--)
                    @php($c = $dist[$i] ?? 0)
                    <div class="flex items-center gap-2 text-xs text-stone-500">
                        <span class="w-3 text-right">{{ $i }}</span>
                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-stone-100"><div class="h-full rounded-full bg-amber-400" style="width: {{ $total ? round($c / $total * 100) : 0 }}%"></div></div>
                        <span class="w-4">{{ $c }}</span>
                    </div>
                @endfor
            </div>
        </div>
    </aside>
</div>

@if($book->status === 'approved')
<section class="card mt-6 p-6 sm:p-8">
    <h2 class="font-display text-2xl font-bold text-stone-900">Bình luận của độc giả</h2>

    @auth
    <form method="POST" action="{{ route('books.reviews.store', $book) }}" class="mt-5 space-y-4 rounded-2xl bg-amber-50/60 p-5 ring-1 ring-inset ring-amber-900/10">
        @csrf
        <div>
            <label class="label">Bạn đánh giá mấy sao?</label>
            <div class="star-group flex flex-row-reverse justify-end gap-1 text-4xl text-stone-300">
                @for($i = 5; $i >= 1; $i--)
                    <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" class="sr-only" required @checked(old('rating', $myReview->rating ?? 5) == $i)>
                    <label for="star{{ $i }}" class="cursor-pointer transition hover:scale-110" title="{{ $i }} sao">★</label>
                @endfor
            </div>
        </div>
        <textarea name="comment" rows="3" maxlength="2000" placeholder="Viết bình luận của bạn (không bắt buộc)" class="input">{{ old('comment', $myReview->comment ?? '') }}</textarea>
        <button class="btn btn-primary">{{ $myReview ? 'Cập nhật đánh giá' : 'Gửi đánh giá' }}</button>
    </form>
    @else
        <p class="mt-4 rounded-xl bg-amber-50/60 px-4 py-3 text-sm text-stone-600 ring-1 ring-inset ring-amber-900/10"><a href="{{ route('login') }}" class="link">Đăng nhập</a> để đánh giá và bình luận.</p>
    @endauth

    <div class="mt-6 divide-y divide-stone-100">
        @forelse($book->reviews->sortByDesc('created_at') as $review)
            <div class="flex gap-4 py-5">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-gradient-to-br from-amber-300 to-orange-400 text-base font-bold text-white">{{ mb_strtoupper(mb_substr($review->user->name, 0, 1)) }}</span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-x-3">
                        <span class="font-semibold text-stone-800">{{ $review->user->name }}</span>
                        <span class="text-amber-400">{{ str_repeat('★', $review->rating) }}<span class="text-stone-200">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                        <span class="text-xs text-stone-400">{{ $review->created_at->format('d/m/Y') }}</span>
                    </div>
                    @if($review->comment)<p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-stone-700">{{ $review->comment }}</p>@endif
                </div>
            </div>
        @empty
            <div class="py-8 text-center"><div class="text-4xl">💭</div><p class="mt-2 text-sm text-stone-500">Chưa có đánh giá nào. Hãy là người đầu tiên!</p></div>
        @endforelse
    </div>
</section>
@endif
@endsection
