@extends('layouts.admin')

@section('title', ($category->exists ? 'Sửa danh mục' : 'Thêm danh mục') . ' — Admin')
@section('page_title', $category->exists ? 'Sửa danh mục' : 'Thêm danh mục mới')

@section('content')
<div class="max-w-lg">
    <div class="mb-5">
        <a href="{{ route('admin.categories.index') }}" class="text-sm font-semibold text-spice-600 hover:underline">&larr; Quay lại</a>
    </div>

    <form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm space-y-4">
        @csrf
        @if($category->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-stone-600 mb-1.5">Tên danh mục *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-stone-600 mb-1.5">Slug (URL)</label>
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="Tự động tạo nếu để trống" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm font-mono focus:ring-2 focus:ring-spice-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-stone-600 mb-1.5">Mô tả</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm resize-none focus:ring-2 focus:ring-spice-500 focus:outline-none">{{ old('description', $category->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-stone-600 mb-1.5">Thứ tự hiển thị</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0" class="w-24 px-3.5 py-2 rounded-xl border border-stone-200 text-sm">
        </div>

        <label class="flex items-center gap-2 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }} class="rounded text-spice-600">
            <span class="text-sm font-semibold text-stone-700">Kích hoạt danh mục</span>
        </label>

        <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-extrabold shadow-sm hover:opacity-95">
            {{ $category->exists ? 'Lưu thay đổi' : 'Tạo danh mục' }}
        </button>
    </form>
</div>
@endsection
