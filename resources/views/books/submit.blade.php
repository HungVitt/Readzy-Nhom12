@extends('layouts.app')
@section('title', 'Gửi truyện mới - Readzy')

@section('content')
<div class="mx-auto max-w-5xl">
    <h1 class="page-title">Gửi truyện mới</h1>
    <p class="mt-2 mb-6 text-sm text-stone-500">
        Truyện của bạn sẽ ở trạng thái <span class="badge bg-amber-50 text-amber-700 ring-amber-200">Chờ phê duyệt</span> và chỉ hiển thị công khai sau khi Admin duyệt.
    </p>

    @include('partials.errors')

    <div class="grid gap-6 lg:grid-cols-[1fr_300px]">
    <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="card space-y-4 p-6 sm:p-8">
            <h2 class="flex items-center gap-3 font-display text-xl font-bold text-stone-900"><span class="grid h-8 w-8 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">1</span>Thông tin cơ bản</h2>
            <div>
                <label class="label">Tên truyện <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required class="input" placeholder="Nhập tên truyện">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label">Tác giả</label>
                    <input type="text" name="author" value="{{ old('author') }}" class="input" placeholder="Tên tác giả">
                </div>
                <div>
                    <label class="label">Thể loại</label>
                    <select name="category_id" class="input">
                        <option value="">-- Chọn thể loại --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="label">Ảnh bìa (tùy chọn)</label>
                <input type="file" name="cover" accept="image/*" class="block w-full rounded-xl bg-stone-50 text-sm text-stone-600 ring-1 ring-inset ring-stone-200 file:mr-4 file:cursor-pointer file:rounded-xl file:border-0 file:bg-brand-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
            </div>
            <div>
                <label class="label">Mô tả ngắn</label>
                <textarea name="description" rows="3" class="input" placeholder="Giới thiệu vài dòng về truyện">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="card space-y-4 p-6 sm:p-8">
            <h2 class="flex items-center gap-3 font-display text-xl font-bold text-stone-900"><span class="grid h-8 w-8 place-items-center rounded-full bg-amber-100 text-sm font-bold text-amber-700">2</span>Nội dung truyện</h2>
            <div>
                <label class="label">Dán nội dung truyện</label>
                <textarea name="content" rows="10" class="input font-serif" placeholder="Dán nội dung truyện tại đây...">{{ old('content') }}</textarea>
                <p class="hint">Có thể dán nội dung truyện hoặc tải lên tệp Word/PDF bên dưới (tối đa 20 MB).</p>
            </div>
            <div>
                <label class="label">Tệp truyện (Word hoặc PDF)</label>
                <input type="file" name="story_file" accept=".doc,.docx,.pdf,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="block w-full rounded-xl bg-stone-50 text-sm text-stone-600 ring-1 ring-inset ring-stone-200 file:mr-4 file:cursor-pointer file:rounded-xl file:border-0 file:bg-brand-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                @error('story_file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('books.my') }}" class="btn btn-secondary px-6">Hủy</a>
            <button type="submit" class="btn btn-primary px-6">Gửi cho Admin duyệt</button>
        </div>
    </form>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card p-5">
            <h3 class="font-display text-lg font-bold text-stone-900">Quy trình xét duyệt</h3>
            <ol class="mt-4 space-y-4 text-sm">
                <li class="flex gap-3"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-brand-100 font-bold text-brand-700">1</span><span class="text-stone-600"><b class="text-stone-800">Gửi truyện</b><br>Điền thông tin và nội dung hoặc tải tệp.</span></li>
                <li class="flex gap-3"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-amber-100 font-bold text-amber-700">2</span><span class="text-stone-600"><b class="text-stone-800">Chờ Admin duyệt</b><br>Truyện ở trạng thái chờ phê duyệt.</span></li>
                <li class="flex gap-3"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-emerald-100 font-bold text-emerald-700">3</span><span class="text-stone-600"><b class="text-stone-800">Xuất bản</b><br>Được duyệt là mọi người đọc được ngay.</span></li>
            </ol>
        </div>
        <div class="rounded-2xl bg-amber-50 p-5 text-sm leading-relaxed text-amber-900 ring-1 ring-inset ring-amber-200">
            <b>💡 Mẹo nhỏ</b><br>Thêm ảnh bìa và mô tả hấp dẫn giúp truyện của bạn thu hút nhiều độc giả hơn.
        </div>
    </aside>
    </div>
</div>
@endsection
