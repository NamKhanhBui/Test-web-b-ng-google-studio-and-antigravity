@props(['food'])

@php
    $hasDiscount = $food->sale_price && $food->sale_price < $food->price;
    $discountPercent = $hasDiscount ? round((1 - $food->sale_price / $food->price) * 100) : 0;
@endphp

<div class="group bg-white rounded-2xl border border-orange-100 shadow-sm hover:shadow-xl hover:shadow-orange-100/70 hover:-translate-y-1 transition-all duration-200 overflow-hidden flex flex-col">
    <a href="{{ route('foods.show', $food->slug) }}" class="relative block overflow-hidden">
        <x-food-visual :food="$food" class="h-48 w-full group-hover:scale-105 transition duration-300" />
        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            @if($hasDiscount)
                <span class="px-2.5 py-1 rounded-full bg-chili-600 text-white text-xs font-extrabold shadow">-{{ $discountPercent }}%</span>
            @endif
            @if($food->is_featured)
                <span class="px-2.5 py-1 rounded-full bg-amber-400 text-stone-900 text-xs font-bold shadow">🔥 Nổi bật</span>
            @endif
        </div>
        <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full bg-stone-900/75 text-white text-[11px] font-semibold backdrop-blur">
            ⏱ {{ $food->prep_time_minutes }} phút
        </span>
    </a>

    <div class="p-4 flex-1 flex flex-col">
        <div class="flex items-center justify-between text-xs text-stone-500 mb-1.5">
            <span class="font-semibold text-spice-600">{{ $food->category?->name }}</span>
            <span>Đã bán {{ number_format($food->sold_count) }}</span>
        </div>

        <a href="{{ route('foods.show', $food->slug) }}" class="font-bold text-stone-900 text-base leading-snug hover:text-spice-600 transition line-clamp-1">
            {{ $food->name }}
        </a>

        <p class="text-xs text-stone-500 mt-1.5 line-clamp-2 flex-1">
            {{ $food->description }}
        </p>

        <div class="mt-4 pt-3 border-t border-orange-50 flex items-center justify-between gap-2">
            <div>
                <span class="text-lg font-extrabold text-chili-600">{{ number_format($food->effective_price, 0, ',', '.') }}đ</span>
                @if($hasDiscount)
                    <span class="block text-xs text-stone-400 line-through">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                @endif
            </div>

            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="food_id" value="{{ $food->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white text-xs font-bold hover:shadow-md hover:shadow-orange-200 active:scale-95 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Thêm
                </button>
            </form>
        </div>
    </div>
</div>
