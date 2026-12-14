@extends('layouts.app')
@section('title', 'Truyện của tôi - Readzy')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="page-title">Truyện tôi đã gửi</h1>
        <p class="mt-1 text-sm text-stone-500">Theo dõi trạng thái phê duyệt các truyện bạn đã gửi.</p>
    </div>
    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Gửi truyện mới</a>
</div>

<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="border-b border-stone-100 bg-stone-50/70">
            <tr>
                <th class="th">Tên truyện</th>
                <th class="th">Thể loại</th>
                <th class="th">Trạng thái</th>
                <th class="th">Ghi chú</th>
                <th class="th">Ngày gửi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse($books as $book)
                <tr class="transition hover:bg-stone-50/60">
                    <td class="td"><div class="flex items-center gap-3"><div class="w-9 shrink-0">@include('partials.cover', ['book' => $book, 'class' => 'aspect-[3/4] w-full', 'small' => true])</div><a href="{{ route('books.show', $book) }}" class="font-semibold text-stone-800 hover:text-brand-700">{{ $book->title }}</a></div></td>
                    <td class="td text-stone-600">{{ $book->category->name ?? '-' }}</td>
                    <td class="td">@include('partials.status-badge', ['status' => $book->status])</td>
                    <td class="td text-stone-500">{{ $book->reject_reason ?: '-' }}</td>
                    <td class="td whitespace-nowrap text-stone-500">{{ $book->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-14 text-center">
                    <div class="text-4xl">📭</div>
                    <p class="mt-2 text-stone-600">Bạn chưa gửi truyện nào.</p>
                </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $books->links() }}</div>
@endsection
