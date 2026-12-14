@extends('layouts.app')
@section('title', 'Quản lý thể loại - Admin')

@section('content')
<h1 class="page-title mb-6">Quản lý thể loại</h1>
@include('partials.admin-tabs')

<div class="card mb-6 p-5">
    <form method="POST" action="{{ route('admin.categories.store') }}" class="flex flex-col gap-3 sm:flex-row">
        @csrf
        <input type="text" name="name" placeholder="Tên thể loại mới" required class="input flex-1">
        <button class="btn btn-primary">+ Thêm</button>
    </form>
    @error('name')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="border-b border-stone-100 bg-stone-50/70">
            <tr>
                <th class="th">Tên thể loại</th>
                <th class="th">Số truyện</th>
                <th class="th text-right">Hành động</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse($categories as $cat)
                <tr class="transition hover:bg-stone-50/60">
                    <td class="td">
                        <form action="{{ route('admin.categories.update', $cat) }}" method="POST" class="flex max-w-sm gap-2">
                            @csrf @method('PUT')
                            <input type="text" name="name" value="{{ $cat->name }}" class="input py-1.5">
                            <button class="btn btn-secondary btn-sm">Lưu</button>
                        </form>
                    </td>
                    <td class="td"><span class="badge bg-stone-100 text-stone-700 ring-stone-200">{{ $cat->books_count }} truyện</span></td>
                    <td class="td text-right">
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Xóa thể loại này?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm bg-red-50 text-red-700 ring-1 ring-inset ring-red-200 hover:bg-red-100">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="py-12 text-center text-stone-500">Chưa có thể loại nào.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $categories->links() }}</div>
@endsection
