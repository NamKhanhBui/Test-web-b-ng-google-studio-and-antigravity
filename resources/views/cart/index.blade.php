@extends('layouts.app')

@section('title', 'Giỏ hàng — Bếp Việt Express')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mb-6">Giỏ hàng của bạn</h1>

    @if($summary['items']->isEmpty())
        <div class="bg-white rounded-3xl border border-orange-100 p-12 text-center shadow-sm">
            <p class="text-5xl mb-3">🛒</p>
            <h2 class="text-xl font-bold text-stone-900">Giỏ hàng đang trống</h2>
            <p class="text-sm text-stone-500 mt-1 mb-6">Hãy chọn những món Việt nóng hổi từ thực đơn để bắt đầu đặt món nhé!</p>
            <a href="{{ route('menu.index') }}" class="inline-block px-6 py-3 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm shadow-md">
                Khám phá thực đơn
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-8 space-y-4">
                <!-- Free ship banner -->
                <div class="bg-cream-100 border border-orange-200 rounded-2xl p-4">
                    @if($summary['shipping_fee'] === 0)
                        <p class="text-sm font-bold text-emerald-700">🎉 Tuyệt vời! Đơn hàng của bạn được <span class="underline">Miễn phí giao hàng</span>.</p>
                    @else
                        <p class="text-sm text-stone-700">
                            Mua thêm <strong class="text-chili-600">{{ number_format($summary['remaining_for_free_ship'], 0, ',', '.') }}đ</strong> để được <strong>Miễn phí vận chuyển</strong> (đơn từ {{ number_format($summary['free_ship_threshold'], 0, ',', '.') }}đ).
                        </p>
                        @php
                            $percent = min(100, round($summary['subtotal'] / $summary['free_ship_threshold'] * 100));
                        @endphp
                        <div class="w-full h-2 bg-orange-200 rounded-full mt-2 overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-spice-500 to-chili-600 rounded-full" style="width: {{ $percent }}%"></div>
                        </div>
                    @endif
                </div>

                @foreach($summary['items'] as $item)
                    <div class="bg-white rounded-2xl border border-orange-100 p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                        <a href="{{ route('foods.show', $item->food->slug) }}" class="shrink-0 w-full sm:w-24">
                            <x-food-visual :food="$item->food" class="h-32 sm:h-24 w-full sm:w-24 rounded-xl" />
                        </a>

                        <div class="flex-1 min-w-0">
                            <a href="{{ route('foods.show', $item->food->slug) }}" class="font-bold text-stone-900 text-base hover:text-spice-600 transition">
                                {{ $item->food->name }}
                            </a>

                            @php
                                $opts = $item->selected_options ?? [];
                                $sizeName = $opts['size']['name'] ?? null;
                                $toppingNames = collect($opts['toppings'] ?? [])->pluck('name')->all();
                            @endphp

                            @if($sizeName || !empty($toppingNames))
                                <div class="text-xs text-stone-500 mt-1 space-y-0.5">
                                    @if($sizeName)
                                        <p>Size: <span class="font-semibold text-stone-700">{{ $sizeName }}</span></p>
                                    @endif
                                    @if(!empty($toppingNames))
                                        <p>Topping: <span class="font-semibold text-stone-700">{{ implode(', ', $toppingNames) }}</span></p>
                                    @endif
                                </div>
                            @endif

                            @if($item->note)
                                <p class="text-xs text-amber-700 bg-amber-50 inline-block px-2 py-0.5 rounded mt-1">Ghi chú: {{ $item->note }}</p>
                            @endif

                            <p class="text-sm font-bold text-chili-600 mt-2">
                                {{ number_format($item->unit_price, 0, ',', '.') }}đ / phần
                            </p>
                        </div>

                        <!-- Quantity Controls & Remove -->
                        <div class="flex items-center justify-between w-full sm:w-auto gap-4">
                            <div class="flex items-center border border-orange-200 rounded-xl bg-cream-50">
                                <form action="{{ route('cart.update', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                    <button type="submit" class="w-8 h-8 font-bold text-stone-700 hover:bg-orange-100 rounded-l-xl">-</button>
                                </form>
                                <span class="px-3 font-bold text-sm text-stone-900">{{ $item->quantity }}</span>
                                <form action="{{ route('cart.update', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                    <button type="submit" class="w-8 h-8 font-bold text-stone-700 hover:bg-orange-100 rounded-r-xl">+</button>
                                </form>
                            </div>

                            <div class="text-right min-w-[90px]">
                                <p class="font-extrabold text-stone-900">{{ number_format($item->line_total, 0, ',', '.') }}đ</p>
                                <form action="{{ route('cart.destroy', $item) }}" method="POST" class="mt-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-chili-600 font-semibold hover:underline">Xóa</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Coupon & Summary -->
            <div class="lg:col-span-4 space-y-5">
                <!-- Coupon Box -->
                <div class="bg-white rounded-2xl border border-orange-100 p-5 shadow-sm">
                    <h2 class="text-base font-bold text-stone-900 mb-3">🎟️ Mã khuyến mãi</h2>

                    @if($summary['promotion'])
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between gap-2 mb-3">
                            <div>
                                <p class="text-xs font-extrabold text-emerald-800">Đang áp dụng: {{ $summary['promotion']->code }}</p>
                                <p class="text-xs text-emerald-700">Giảm {{ number_format($summary['discount_amount'], 0, ',', '.') }}đ</p>
                            </div>
                            <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-chili-600 hover:underline">Gỡ mã</button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="code" id="coupon-code-input" placeholder="Nhập mã (VD: CHAO20)" class="flex-1 px-3.5 py-2 rounded-xl border border-orange-200 bg-cream-50 text-sm uppercase focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-bold text-xs shrink-0">Áp dụng</button>
                        </form>
                    @endif

                    @if($availablePromotions->isNotEmpty())
                        <div class="mt-4 pt-3 border-t border-orange-50 space-y-2">
                            <p class="text-xs font-semibold text-stone-500">Mã khả dụng:</p>
                            @foreach($availablePromotions as $promo)
                                <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex items-center justify-between gap-2 p-2 rounded-xl bg-cream-50 border border-orange-100">
                                    @csrf
                                    <input type="hidden" name="code" value="{{ $promo->code }}">
                                    <div class="text-xs">
                                        <span class="font-extrabold text-chili-600">{{ $promo->code }}</span>
                                        <span class="text-stone-600 block">{{ $promo->name }} (đơn từ {{ number_format($promo->min_order_amount, 0, ',', '.') }}đ)</span>
                                    </div>
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-white border border-orange-200 text-spice-700 font-bold text-[11px] hover:bg-spice-600 hover:text-white transition shrink-0">
                                        Dùng
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Order Totals -->
                <div class="bg-white rounded-2xl border border-orange-100 p-5 shadow-sm space-y-3">
                    <h2 class="text-base font-bold text-stone-900">Tóm tắt đơn hàng</h2>

                    <div class="flex justify-between text-sm text-stone-600">
                        <span>Tạm tính ({{ $summary['item_count'] }} món)</span>
                        <span class="font-semibold text-stone-900">{{ number_format($summary['subtotal'], 0, ',', '.') }}đ</span>
                    </div>

                    <div class="flex justify-between text-sm text-stone-600">
                        <span>Phí giao hàng</span>
                        <span class="font-semibold {{ $summary['shipping_fee'] === 0 ? 'text-emerald-600' : 'text-stone-900' }}">
                            {{ $summary['shipping_fee'] === 0 ? 'Miễn phí' : number_format($summary['shipping_fee'], 0, ',', '.') . 'đ' }}
                        </span>
                    </div>

                    @if($summary['discount_amount'] > 0)
                        <div class="flex justify-between text-sm text-emerald-600">
                            <span>Giảm giá ({{ $summary['promotion']?->code }})</span>
                            <span class="font-bold">-{{ number_format($summary['discount_amount'], 0, ',', '.') }}đ</span>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-orange-100 flex justify-between items-baseline">
                        <span class="font-bold text-stone-900">Tổng thanh toán</span>
                        <span class="text-2xl font-extrabold text-chili-600">{{ number_format($summary['total_amount'], 0, ',', '.') }}đ</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="block w-full text-center py-3.5 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm shadow-lg shadow-orange-200 hover:opacity-95 transition">
                        Tiến hành đặt hàng &rarr;
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
