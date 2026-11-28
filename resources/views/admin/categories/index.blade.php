@extends('layouts.admin')

@section('title', 'Quản lý danh mục — Admin')
@section('page_title', 'Danh mục món ăn')

@section('content')
<div class="flex items-center justify-between mb-5">
    <span class="text-sm text-stone-600 font-semibold">{{ $categories->count() }} danh mục</span>
    <a href="{{ route('admin.categories.create') }}" class="px-5 py-2 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm shadow-sm">
        + Thêm danh mục
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($categories as $category)
        <div class="bg-white rounded-2xl border {{ $category->is_active ? 'border-stone-200' : 'border-red-200 opacity-70' }} p-5 shadow-sm flex flex-col gap-3">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-extrabold text-stone-900">{{ $category->name }}</h3>
                    <code class="text-xs text-stone-400 font-mono">{{ $category->slug }}</code>
                </div>
                <div class="flex flex-col items-end gap-1">
                    <span class="px-2.5 py-0.5 rounded-full {{ $category->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-chili-700' }} text-xs font-bold">
                        {{ $category->is_active ? 'Đang hoạt động' : 'Ẩn' }}
                    </span>
                    <span class="text-xs text-stone-500">{{ $category->foods_count }} món</span>
                </div>
            </div>

            @if($category->description)
                <p class="text-xs text-stone-500 line-clamp-2">{{ $category->description }}</p>
            @endif

            <div class="flex items-center gap-2 pt-2 border-t border-stone-100">
                <a href="{{ route('admin.categories.edit', $category) }}" class="flex-1 text-center py-2 rounded-xl bg-sky-100 text-sky-700 font-bold text-xs hover:bg-sky-200 transition">Sửa</a>
                <a href="{{ route('menu.index', ['category' => $category->slug]) }}" target="_blank" class="flex-1 text-center py-2 rounded-xl bg-stone-100 text-stone-700 font-bold text-xs hover:bg-stone-200 transition">Xem</a>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Xóa danh mục \'{{ addslashes($category->name) }}\'?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl bg-red-100 text-chili-700 font-bold text-xs hover:bg-red-200 transition">Xóa</button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-3 bg-white rounded-2xl border border-stone-200 p-10 text-center text-stone-400">Chưa có danh mục nào.</div>
    @endforelse
</div>
@endsection
