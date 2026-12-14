@extends('layouts.app')
@section('title', 'Sửa truyện - Admin')

@section('content')
<div class="mx-auto max-w-3xl">
    <h1 class="page-title mb-6">Sửa truyện: {{ $book->title }}</h1>
    <div class="card p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data">
            @include('admin.books._form')
        </form>
    </div>
</div>
@endsection
