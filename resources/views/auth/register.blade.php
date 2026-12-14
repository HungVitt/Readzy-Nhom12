@extends('layouts.app')
@section('title', 'Đăng ký - Readzy')

@section('content')
<div class="mx-auto grid max-w-4xl overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-stone-200/70 md:grid-cols-2">
    <div class="relative hidden flex-col justify-between overflow-hidden bg-stone-900 p-10 text-white md:flex">
        <div class="pointer-events-none absolute -left-10 -top-10 h-56 w-56 rounded-full bg-amber-400/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-10 -right-10 h-64 w-64 rounded-full bg-brand-400/30 blur-3xl"></div>
        <div class="relative">
            <a href="{{ route('books.index') }}" class="flex items-center gap-2 font-display text-2xl font-extrabold">📚 Readzy<span class="text-amber-400">.</span></a>
            <h2 class="mt-10 font-display text-4xl font-extrabold leading-tight">Bắt đầu thư viện của riêng bạn</h2>
            <p class="mt-3 text-sm leading-relaxed text-stone-300">Tạo tài khoản miễn phí để đọc truyện online, lưu tiến độ và chia sẻ những câu chuyện của bạn.</p>
        </div>
        <div class="relative my-8 flex h-40 items-end justify-center gap-3" aria-hidden="true">
            <div class="book-cover h-32 w-20 -rotate-6 bg-gradient-to-br from-rose-500 to-red-700"></div>
            <div class="book-cover h-40 w-24 bg-gradient-to-br from-brand-500 to-emerald-800"></div>
            <div class="book-cover h-36 w-20 rotate-6 bg-gradient-to-br from-amber-400 to-orange-600"></div>
        </div>
        <ul class="relative space-y-2 text-sm text-stone-300">
            <li>✓ Đọc tiếp đúng trang đã dừng</li>
            <li>✓ Ghi chú cá nhân cho từng truyện</li>
            <li>✓ Gửi truyện của bạn để chia sẻ</li>
        </ul>
    </div>

    <div class="p-8 sm:p-10">
        <h1 class="font-display text-3xl font-extrabold text-stone-900">Tạo tài khoản</h1>
        <p class="mt-1 mb-6 text-sm text-stone-500">Điền thông tin bên dưới để tham gia Readzy.</p>

        @include('partials.errors')

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label">Họ tên</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Nguyễn Văn A" class="input">
            </div>
            <div>
                <label class="label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="ban@example.com" class="input">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label">Mật khẩu</label>
                    <input type="password" name="password" required class="input">
                </div>
                <div>
                    <label class="label">Xác nhận mật khẩu</label>
                    <input type="password" name="password_confirmation" required class="input">
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-full py-3">Đăng ký &amp; vào ngay</button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-600">
            Đã có tài khoản? <a href="{{ route('login') }}" class="link">Đăng nhập</a>
        </p>
    </div>
</div>
@endsection
