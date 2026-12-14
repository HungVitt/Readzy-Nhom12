@extends('layouts.app')
@section('title', 'Quản lý người dùng - Admin')

@section('content')
<h1 class="page-title mb-6">Quản lý người dùng</h1>
@include('partials.admin-tabs')

<form method="GET" class="card mb-5 flex flex-col gap-3 p-4 sm:flex-row">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên / email" class="input flex-1">
    <button class="btn btn-dark">Lọc</button>
</form>

<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="border-b border-stone-100 bg-stone-50/70">
            <tr>
                <th class="th">Họ tên</th>
                <th class="th">Email</th>
                <th class="th">Vai trò</th>
                <th class="th">Truyện đã gửi</th>
                <th class="th text-right">Hành động</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse($users as $user)
                <tr class="transition hover:bg-stone-50/60">
                    <td class="td font-semibold text-stone-800">{{ $user->name }}</td>
                    <td class="td text-stone-500">{{ $user->email }}</td>
                    <td class="td"><span class="badge bg-stone-100 text-stone-700 ring-stone-200">{{ $user->isAdmin() ? 'Admin' : 'Người dùng' }}</span></td>
                    <td class="td text-stone-500">{{ $user->books_count }}</td>
                    <td class="td">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-secondary btn-sm">Sửa</a>
                            @unless($user->is(auth()->user()))
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Xóa tài khoản này? Tiến độ đọc, đánh giá và ghi chú cũng bị xóa.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Xóa</button>
                                </form>
                            @endunless
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-14 text-center text-stone-500">Không tìm thấy tài khoản nào.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $users->links() }}</div>
@endsection
