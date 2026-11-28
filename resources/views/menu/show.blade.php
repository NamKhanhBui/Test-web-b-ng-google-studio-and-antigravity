@extends('layouts.app')

@section('title', $food->name . ' — Bếp Việt Express')

@section('content')
@php
    $hasDiscount = $food->sale_price && $food->sale_price < $food->price;
    $sizes = $food->options['sizes'] ?? [];
    $toppings = $food->options['toppings'] ?? [];
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="text-xs sm:text-sm text-stone-500 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-spice-600">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('menu.index', ['category' => $food->category?->slug]) }}" class="hover:text-spice-600">{{ $food->category?->name }}</a>
        <span>/</span>
        <span class="text-stone-800 font-semibold truncate">{{ $food->name }}</span>
    </nav>

    <div class="bg-white rounded-3xl border border-orange-100 shadow-sm p-5 sm:p-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Food Visual -->
            <div class="lg:col-span-5">
                <div class="rounded-2xl overflow-hidden border border-orange-100 relative">
                    <x-food-visual :food="$food" class="h-72 sm:h-96 w-full" />
                    @if($hasDiscount)
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-chili-600 text-white text-xs font-extrabold shadow">
                            Giảm {{ round((1 - $food->sale_price / $food->price) * 100) }}%
                        </span>
                    @endif
                </div>
            </div>

            <!-- Food Options & Add to Cart -->
            <div class="lg:col-span-7 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="px-3 py-1 rounded-full bg-cream-100 text-spice-700 text-xs font-bold">{{ $food->category?->name }}</span>
                        <span class="px-3 py-1 rounded-full bg-stone-100 text-stone-700 text-xs font-semibold">⏱ ~{{ $food->prep_time_minutes }} phút</span>
                        @if($food->calories)
                            <span class="px-3 py-1 rounded-full bg-stone-100 text-stone-700 text-xs font-semibold">🔥 {{ $food->calories }} kcal</span>
                        @endif
                        <span class="text-xs text-stone-500 ml-auto">Đã bán {{ number_format($food->sold_count) }} phần</span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900">{{ $food->name }}</h1>
                    <p class="text-stone-600 text-sm sm:text-base mt-3 leading-relaxed">{{ $food->description }}</p>

                    <div class="mt-4 flex items-baseline gap-3">
                        <span class="text-3xl font-extrabold text-chili-600">{{ number_format($food->effective_price, 0, ',', '.') }}đ</span>
                        @if($hasDiscount)
                            <span class="text-base text-stone-400 line-through">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                        @endif
                    </div>

                    <form action="{{ route('cart.add') }}" method="POST" id="food-detail-form" class="mt-6 space-y-5 border-t border-orange-100 pt-5">
                        @csrf
                        <input type="hidden" name="food_id" value="{{ $food->id }}">

                        <!-- Size Selection -->
                        @if(!empty($sizes))
                            <div>
                                <label class="block text-sm font-bold text-stone-800 mb-2">Chọn kích cỡ (Size)</label>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                    @foreach($sizes as $index => $size)
                                        <label class="cursor-pointer">
                                            <input
                                                type="radio"
                                                name="size"
                                                value="{{ $size['name'] }}"
                                                data-extra="{{ (int) ($size['price'] ?? 0) }}"
                                                {{ $index === 0 ? 'checked' : '' }}
                                                class="peer sr-only option-trigger"
                                            >
                                            <div class="p-3 rounded-xl border border-orange-200 peer-checked:border-spice-600 peer-checked:bg-cream-100 transition text-sm">
                                                <p class="font-bold text-stone-900">{{ $size['name'] }}</p>
                                                <p class="text-xs text-spice-700 font-semibold mt-0.5">
                                                    {{ ($size['price'] ?? 0) > 0 ? '+' . number_format($size['price'], 0, ',', '.') . 'đ' : 'Mặc định' }}
                                                </p>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Toppings Selection -->
                        @if(!empty($toppings))
                            <div>
                                <label class="block text-sm font-bold text-stone-800 mb-2">Chọn thêm Topping</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    @foreach($toppings as $topping)
                                        <label class="flex items-center justify-between p-3 rounded-xl border border-orange-200 hover:bg-cream-50 cursor-pointer text-sm">
                                            <span class="flex items-center gap-2.5">
                                                <input
                                                    type="checkbox"
                                                    name="toppings[]"
                                                    value="{{ $topping['name'] }}"
                                                    data-extra="{{ (int) ($topping['price'] ?? 0) }}"
                                                    class="rounded text-spice-600 focus:ring-spice-500 option-trigger"
                                                >
                                                <span class="font-medium text-stone-800">{{ $topping['name'] }}</span>
                                            </span>
                                            <span class="text-xs font-bold text-spice-700">
                                                {{ ($topping['price'] ?? 0) > 0 ? '+' . number_format($topping['price'], 0, ',', '.') . 'đ' : 'Miễn phí' }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Note -->
                        <div>
                            <label class="block text-sm font-bold text-stone-800 mb-1.5">Ghi chú cho bếp</label>
                            <input type="text" name="note" placeholder="VD: Không hành, ít cay, để riêng nước chấm..." class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white text-sm focus:outline-none focus:ring-2 focus:ring-spice-500">
                        </div>

                        <!-- Quantity & Submit -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-2">
                            <div class="inline-flex items-center justify-between border border-orange-200 rounded-xl bg-cream-50 px-2 py-1">
                                <button type="button" onclick="adjustQty(-1)" class="w-9 h-9 rounded-lg hover:bg-orange-100 font-bold text-lg text-stone-700">-</button>
                                <input type="number" name="quantity" id="detail-qty" value="1" min="1" max="99" class="w-12 text-center font-extrabold text-stone-900 bg-transparent focus:outline-none">
                                <button type="button" onclick="adjustQty(1)" class="w-9 h-9 rounded-lg hover:bg-orange-100 font-bold text-lg text-stone-700">+</button>
                            </div>

                            <button type="submit" {{ !$food->is_available ? 'disabled' : '' }} class="flex-1 py-3.5 px-6 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm sm:text-base shadow-lg shadow-orange-200 hover:opacity-95 disabled:opacity-50 transition">
                                @if($food->is_available)
                                    Thêm vào giỏ &bull; <span id="live-total-price">{{ number_format($food->effective_price, 0, ',', '.') }}đ</span>
                                @else
                                    Món ăn tạm hết
                                @endif
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Foods -->
    @if($relatedFoods->isNotEmpty())
        <section class="mt-12">
            <h2 class="text-xl sm:text-2xl font-extrabold text-stone-900 mb-5">Món ngon cùng danh mục</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedFoods as $related)
                    <x-food-card :food="$related" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    const basePrice = {{ (int) $food->effective_price }};
    const qtyInput = document.getElementById('detail-qty');
    const liveTotalEl = document.getElementById('live-total-price');

    function formatVnd(amount) {
        return new Intl.NumberFormat('vi-VN').format(amount) + 'đ';
    }

    function updateLivePrice() {
        if (!liveTotalEl) return;
        let extra = 0;
        document.querySelectorAll('.option-trigger:checked').forEach((el) => {
            extra += parseInt(el.dataset.extra || '0', 10);
        });
        const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
        liveTotalEl.textContent = formatVnd((basePrice + extra) * qty);
    }

    function adjustQty(delta) {
        const next = Math.max(1, Math.min(99, parseInt(qtyInput.value || '1', 10) + delta));
        qtyInput.value = next;
        updateLivePrice();
    }

    document.querySelectorAll('.option-trigger').forEach((el) => el.addEventListener('change', updateLivePrice));
    qtyInput?.addEventListener('input', updateLivePrice);
</script>
@endpush
