@extends('layouts.app')
@section('title', 'Quản trị - Readzy')

@section('content')
<h1 class="page-title mb-1">Bảng điều khiển Admin</h1>
<p class="mb-6 text-sm text-stone-500">Tổng quan hoạt động của hệ thống Readzy.</p>
@include('partials.admin-tabs')

<div class="mb-8 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
    @foreach([
        ['Tổng số truyện', $stats['total_books'], 'text-stone-900', '📚'],
        ['Chờ phê duyệt', $stats['pending_books'], 'text-amber-600', '⏳'],
        ['Đã phê duyệt', $stats['approved_books'], 'text-emerald-600', '✅'],
        ['Bị từ chối', $stats['rejected_books'], 'text-red-600', '⛔'],
        ['Người dùng', $stats['total_users'], 'text-stone-900', '👥'],
        ['Thể loại', $stats['total_categories'], 'text-stone-900', '🏷️'],
    ] as [$label, $value, $tone, $icon])
        <div class="card p-4">
            <div class="flex items-center justify-between"><p class="text-xs font-medium text-stone-500">{{ $label }}</p><span>{{ $icon }}</span></div>
            <p class="mt-2 text-3xl font-extrabold tracking-tight {{ $tone }}">{{ $value }}</p>
        </div>
    @endforeach
</div>

@php($tb = max(1, $stats['total_books']))
<div class="card mb-8 p-5">
    <div class="mb-3 flex items-center justify-between text-sm"><span class="font-semibold text-stone-800">Tỉ lệ trạng thái truyện</span><span class="text-stone-500">{{ $stats['total_books'] }} truyện</span></div>
    <div class="flex h-3 w-full overflow-hidden rounded-full bg-stone-100">
        <div class="bg-emerald-500" style="width: {{ round($stats['approved_books'] / $tb * 100) }}%"></div>
        <div class="bg-amber-400" style="width: {{ round($stats['pending_books'] / $tb * 100) }}%"></div>
        <div class="bg-red-400" style="width: {{ round($stats['rejected_books'] / $tb * 100) }}%"></div>
    </div>
    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-xs text-stone-500">
        <span><span class="text-emerald-500">●</span> Đã phê duyệt</span><span><span class="text-amber-400">●</span> Chờ phê duyệt</span><span><span class="text-red-400">●</span> Bị từ chối</span>
    </div>
</div>

<div class="mb-8 flex flex-wrap gap-3">
    <a href="{{ route('admin.books.index') }}" class="btn btn-primary">Quản lý sách</a>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-dark">Quản lý thể loại</a>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Quản lý người dùng</a>
</div>

<div class="card overflow-hidden">
    <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4">
        <h2 class="font-semibold text-stone-900">Truyện đang chờ phê duyệt gần đây</h2>
        <a href="{{ route('admin.books.index', ['status' => 'pending']) }}" class="link text-sm">Xem tất cả</a>
    </div>
    <table class="w-full text-sm">
        <tbody class="divide-y divide-stone-100">
            @forelse($recentPending as $book)
                <tr class="transition hover:bg-stone-50/60">
                    <td class="td font-medium text-stone-800">{{ $book->title }}</td>
                    <td class="td text-stone-500">{{ $book->created_at->diffForHumans() }}</td>
                    <td class="td text-right">
                        <a href="{{ route('admin.books.index', ['status' => 'pending']) }}" class="link">Xem &amp; duyệt</a>
                    </td>
                </tr>
            @empty
                <tr><td class="px-5 py-10 text-center text-stone-500">🎉 Không có truyện nào đang chờ.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
