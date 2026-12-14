@php
    $tab = fn ($p) => request()->routeIs($p) ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 ring-1 ring-inset ring-stone-200 hover:bg-stone-50';
@endphp
<div class="mb-6 flex flex-wrap gap-2 text-sm font-medium">
    <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-4 py-2 {{ $tab('admin.dashboard') }}">Tổng quan</a>
    <a href="{{ route('admin.books.index') }}" class="rounded-xl px-4 py-2 {{ $tab('admin.books.*') }}">Quản lý truyện</a>
    <a href="{{ route('admin.categories.index') }}" class="rounded-xl px-4 py-2 {{ $tab('admin.categories.*') }}">Thể loại</a>
    <a href="{{ route('admin.users.index') }}" class="rounded-xl px-4 py-2 {{ $tab('admin.users.*') }}">Người dùng</a>
</div>
