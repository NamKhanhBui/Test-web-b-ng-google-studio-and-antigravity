@extends('layouts.admin')

@section('title', 'Quản lý món ăn — Admin')
@section('page_title', 'Quản lý món ăn')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <form method="GET" action="{{ route('admin.foods.index') }}" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên món..." class="px-3.5 py-2 rounded-xl border border-stone-200 text-sm bg-white focus:ring-2 focus:ring-spice-500 focus:outline-none w-48">
        <select name="category_id" class="px-3.5 py-2 rounded-xl border border-stone-200 text-sm bg-white focus:ring-2 focus:ring-spice-500 focus:outline-none">
            <option value="">Tất cả danh mục</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="availability" class="px-3.5 py-2 rounded-xl border border-stone-200 text-sm bg-white focus:ring-2 focus:ring-spice-500 focus:outline-none">
            <option value="">Tất cả trạng thái</option>
            <option value="available" {{ request('availability') === 'available' ? 'selected' : '' }}>Còn hàng</option>
            <option value="unavailable" {{ request('availability') === 'unavailable' ? 'selected' : '' }}>Hết hàng</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-stone-900 text-white text-sm font-semibold">Lọc</button>
        <a href="{{ route('admin.foods.index') }}" class="px-4 py-2 rounded-xl border border-stone-200 text-sm font-semibold text-stone-600">Xóa lọc</a>
    </form>
    <a href="{{ route('admin.foods.create') }}" class="px-5 py-2 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm shadow-sm">
        + Thêm món ăn
    </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
    <div class="px-5 py-3 border-b border-stone-100 flex items-center justify-between">
        <span class="text-sm font-semibold text-stone-600">{{ $foods->total() }} món ăn</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 bg-stone-50">
                    <th class="text-left px-4 py-3 font-bold text-stone-500 text-xs uppercase">Hình</th>
                    <th class="text-left px-4 py-3 font-bold text-stone-500 text-xs uppercase">Tên món</th>
                    <th class="text-left px-4 py-3 font-bold text-stone-500 text-xs uppercase hidden md:table-cell">Danh mục</th>
                    <th class="text-right px-4 py-3 font-bold text-stone-500 text-xs uppercase">Giá bán</th>
                    <th class="text-center px-4 py-3 font-bold text-stone-500 text-xs uppercase hidden sm:table-cell">Đã bán</th>
                    <th class="text-center px-4 py-3 font-bold text-stone-500 text-xs uppercase">Trạng thái</th>
                    <th class="text-center px-4 py-3 font-bold text-stone-500 text-xs uppercase">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @forelse($foods as $food)
                    <tr class="hover:bg-stone-50 transition">
                        <td class="px-4 py-3">
                            <x-food-visual :food="$food" class="w-12 h-12 rounded-xl" />
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-bold text-stone-900 max-w-[180px] truncate">{{ $food->name }}</p>
                            <p class="text-xs text-stone-500">⏱ {{ $food->prep_time_minutes }}ph{{ $food->calories ? ' • ' . $food->calories . ' kcal' : '' }}</p>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            <span class="px-2.5 py-0.5 rounded-full bg-orange-50 text-spice-700 text-xs font-bold">{{ $food->category?->name }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <span class="font-extrabold text-chili-600">{{ number_format($food->effective_price, 0, ',', '.') }}đ</span>
                            @if($food->sale_price && $food->sale_price < $food->price)
                                <span class="block text-xs text-stone-400 line-through">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center hidden sm:table-cell">
                            <span class="font-semibold text-stone-700">{{ number_format($food->sold_count) }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <form action="{{ route('admin.foods.toggle-availability', $food) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ $food->is_available ? 'bg-emerald-100 text-emerald-700 hover:bg-red-100 hover:text-red-700' : 'bg-red-100 text-chili-700 hover:bg-emerald-100 hover:text-emerald-700' }} transition">
                                    {{ $food->is_available ? 'Còn hàng' : 'Hết hàng' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.foods.edit', $food) }}" class="px-3 py-1 rounded-lg bg-sky-100 text-sky-700 font-bold text-xs hover:bg-sky-200 transition">Sửa</a>
                                <form action="{{ route('admin.foods.destroy', $food) }}" method="POST" onsubmit="return confirm('Xóa món \'{{ addslashes($food->name) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-red-100 text-chili-700 font-bold text-xs hover:bg-red-200 transition">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-stone-400">Không tìm thấy món ăn nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-stone-100">
        {{ $foods->links() }}
    </div>
</div>
@endsection
