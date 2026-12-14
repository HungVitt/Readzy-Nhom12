@extends('layouts.app')
@section('title', 'Quản lý sách - Admin')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="page-title">Quản lý truyện</h1>
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary">+ Thêm truyện</a>
</div>
@include('partials.admin-tabs')

<form method="GET" class="card mb-5 flex flex-col gap-3 p-4 sm:flex-row">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên / tác giả" class="input flex-1">
    <select name="status" class="input sm:w-56">
        <option value="">Tất cả trạng thái</option>
        <option value="pending" @selected(request('status')==='pending')>Chờ phê duyệt</option>
        <option value="approved" @selected(request('status')==='approved')>Đã phê duyệt</option>
        <option value="rejected" @selected(request('status')==='rejected')>Từ chối</option>
    </select>
    <button class="btn btn-dark">Lọc</button>
</form>

<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="border-b border-stone-100 bg-stone-50/70">
            <tr>
                <th class="th">Tên truyện</th>
                <th class="th">Người gửi</th>
                <th class="th">Thể loại</th>
                <th class="th">Trạng thái</th>
                <th class="th text-right">Hành động</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse($books as $book)
                <tr class="align-middle transition hover:bg-stone-50/60">
                    <td class="td"><div class="flex items-center gap-3"><div class="w-9 shrink-0">@include('partials.cover', ['book' => $book, 'class' => 'aspect-[3/4] w-full', 'small' => true])</div><span class="font-semibold text-stone-800">{{ $book->title }}</span></div></td>
                    <td class="td text-stone-500">{{ $book->submitter->name ?? '-' }}</td>
                    <td class="td text-stone-500">{{ $book->category->name ?? '-' }}</td>
                    <td class="td">@include('partials.status-badge', ['status' => $book->status])</td>
                    <td class="td">
                        <div class="flex flex-wrap items-center justify-end gap-2">
                            @if($book->status === 'pending')
                                <form action="{{ route('admin.books.approve', $book) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm bg-emerald-600 text-white hover:bg-emerald-700">Duyệt</button>
                                </form>
                                <form action="{{ route('admin.books.reject', $book) }}" method="POST" onsubmit="return confirm('Từ chối truyện này?')">
                                    @csrf
                                    <button class="btn btn-sm bg-amber-50 text-amber-800 ring-1 ring-inset ring-amber-200 hover:bg-amber-100">Từ chối</button>
                                </form>
                            @endif
                            <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-secondary btn-sm">Sửa</a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Xóa truyện này?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm bg-red-50 text-red-700 ring-1 ring-inset ring-red-200 hover:bg-red-100">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-14 text-center text-stone-500">Không có truyện nào.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $books->links() }}</div>
@endsection
