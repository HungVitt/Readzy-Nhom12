@csrf
@if(isset($book))
    @method('PUT')
@endif

@include('partials.errors')

<div class="space-y-5">
    <div>
        <label class="label">Tên truyện <span class="text-red-500">*</span></label>
        <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" required class="input">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="label">Tác giả</label>
            <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}" class="input">
        </div>
        <div>
            <label class="label">Thể loại</label>
            <select name="category_id" class="input">
                <option value="">-- Chọn thể loại --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $book->category_id ?? null) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div>
        <label class="label">Ảnh bìa</label>
        <div class="flex items-center gap-4">
            @if(!empty($book?->cover_path))
                <img src="{{ asset('storage/' . $book->cover_path) }}" class="h-24 w-16 rounded-lg object-cover ring-1 ring-stone-200" alt="Ảnh bìa hiện tại">
            @endif
            <input type="file" name="cover" accept="image/*" class="block w-full rounded-xl bg-stone-50 text-sm text-stone-600 ring-1 ring-inset ring-stone-200 file:mr-4 file:cursor-pointer file:rounded-xl file:border-0 file:bg-brand-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
        </div>
    </div>
    <div>
        <label class="label">Mô tả</label>
        <textarea name="description" rows="3" class="input">{{ old('description', $book->description ?? '') }}</textarea>
    </div>
    <div>
        <label class="label">Nội dung truyện <span class="text-red-500">*</span></label>
        <textarea name="content" rows="12" required class="input font-serif">{{ old('content', $book->content ?? '') }}</textarea>
    </div>

    <div class="flex justify-end gap-3 border-t border-stone-100 pt-5">
        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary px-6">Hủy</a>
        <button type="submit" class="btn btn-primary px-6">{{ isset($book) ? 'Cập nhật' : 'Thêm mới' }}</button>
    </div>
</div>
