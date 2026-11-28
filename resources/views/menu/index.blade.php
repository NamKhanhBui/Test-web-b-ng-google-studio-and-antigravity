@extends('layouts.app')

@section('title', 'Thực đơn — Bếp Việt Express')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900">Thực đơn Bếp Việt</h1>
        <p class="text-sm text-stone-500 mt-1">Lọc theo danh mục, khoảng giá và sắp xếp món ngon phù hợp khẩu vị của bạn</p>
    </div>

    <!-- Category Pills -->
    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('menu.index', request()->except('category', 'page')) }}" class="px-4 py-2 rounded-full text-sm font-bold border transition {{ !request('category') ? 'bg-gradient-to-r from-spice-600 to-chili-600 text-white border-transparent shadow-sm' : 'bg-white text-stone-700 border-orange-200 hover:bg-cream-100' }}">
            Tất cả món
        </a>
        @foreach($categories as $category)
            <a href="{{ route('menu.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}" class="px-4 py-2 rounded-full text-sm font-bold border transition {{ request('category') === $category->slug ? 'bg-gradient-to-r from-spice-600 to-chili-600 text-white border-transparent shadow-sm' : 'bg-white text-stone-700 border-orange-200 hover:bg-cream-100' }}">
                {{ $category->name }} ({{ $category->foods_count }})
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Filter Sidebar -->
        <aside class="lg:col-span-3">
            <form action="{{ route('menu.index') }}" method="GET" class="bg-white rounded-2xl border border-orange-100 p-5 shadow-sm space-y-5 sticky top-24">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-500 mb-2">Tìm theo tên món</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="VD: Phở bò, Cơm tấm..." class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200 bg-cream-50 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-500 mb-2">Khoảng giá nhanh</label>
                    <div class="space-y-2 text-sm">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="price_range" value="" {{ !request('price_range') ? 'checked' : '' }} class="text-spice-600">
                            <span>Tất cả mức giá</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="price_range" value="under_40" {{ request('price_range') === 'under_40' ? 'checked' : '' }} class="text-spice-600">
                            <span>Dưới 40.000đ</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="price_range" value="40_60" {{ request('price_range') === '40_60' ? 'checked' : '' }} class="text-spice-600">
                            <span>40.000đ &ndash; 60.000đ</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="price_range" value="over_60" {{ request('price_range') === 'over_60' ? 'checked' : '' }} class="text-spice-600">
                            <span>Trên 60.000đ</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-semibold text-stone-500 mb-1">Giá từ (đ)</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="20000" min="0" step="1000" class="w-full px-3 py-2 rounded-xl border border-orange-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-stone-500 mb-1">Đến (đ)</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="100000" min="0" step="1000" class="w-full px-3 py-2 rounded-xl border border-orange-200 text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-500 mb-2">Sắp xếp theo</label>
                    <select name="sort" class="w-full px-3.5 py-2.5 rounded-xl border border-orange-200 bg-cream-50 text-sm focus:outline-none focus:ring-2 focus:ring-spice-500">
                        <option value="bestseller" {{ $sort === 'bestseller' ? 'selected' : '' }}>Bán chạy nhất</option>
                        <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                        <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Món mới nhất</option>
                    </select>
                </div>

                <label class="flex items-center gap-2 text-sm text-stone-700 cursor-pointer">
                    <input type="checkbox" name="featured" value="1" {{ request()->boolean('featured') ? 'checked' : '' }} class="rounded text-spice-600">
                    <span>Chỉ hiện món nổi bật</span>
                </label>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm shadow-sm">
                        Áp dụng
                    </button>
                    <a href="{{ route('menu.index') }}" class="px-4 py-2.5 rounded-xl border border-orange-200 text-stone-600 font-semibold text-sm hover:bg-cream-100">
                        Xóa lọc
                    </a>
                </div>
            </form>
        </aside>

        <!-- Food Grid -->
        <div class="lg:col-span-9">
            <div class="flex items-center justify-between mb-4 text-sm text-stone-600">
                <span>Tìm thấy <strong class="text-stone-900">{{ $foods->total() }}</strong> món ăn</span>
                @if(request('q'))
                    <span>Từ khóa: <strong class="text-spice-600">"{{ request('q') }}"</strong></span>
                @endif
            </div>

            @if($foods->isEmpty())
                <div class="bg-white rounded-3xl border border-orange-100 p-12 text-center">
                    <p class="text-4xl mb-3">🍽️</p>
                    <h2 class="text-lg font-bold text-stone-900">Không tìm thấy món ăn phù hợp</h2>
                    <p class="text-sm text-stone-500 mt-1 mb-5">Thử thay đổi bộ lọc giá hoặc tìm kiếm với từ khóa khác nhé.</p>
                    <a href="{{ route('menu.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-spice-600 text-white font-bold text-sm">Xem toàn bộ thực đơn</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($foods as $food)
                        <x-food-card :food="$food" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $foods->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
