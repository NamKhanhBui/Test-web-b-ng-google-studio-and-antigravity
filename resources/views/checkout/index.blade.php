@extends('layouts.app')

@section('title', 'Đặt hàng & Thanh toán — Bếp Việt Express')

@section('content')
@php
    $defaultAddress = $addresses->firstWhere('is_default', true) ?? $addresses->first();
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('cart.index') }}" class="text-sm font-semibold text-spice-600 hover:underline">&larr; Quay lại giỏ hàng</a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-2">Đặt hàng &amp; Thanh toán</h1>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        @csrf

        <!-- Left: Shipping & Payment Method -->
        <div class="lg:col-span-7 space-y-6">
            @if($addresses->isNotEmpty())
                <div class="bg-white rounded-2xl border border-orange-100 p-6 shadow-sm">
                    <h2 class="text-base font-bold text-stone-900 mb-3">Chọn nhanh từ sổ địa chỉ</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($addresses as $addr)
                            <button
                                type="button"
                                onclick="fillAddress('{{ addslashes($addr->recipient_name) }}', '{{ addslashes($addr->recipient_phone) }}', '{{ addslashes($addr->full_address) }}')"
                                class="text-left p-3.5 rounded-xl border border-orange-200 hover:border-spice-600 hover:bg-cream-50 transition"
                            >
                                <p class="font-bold text-xs text-spice-700">{{ $addr->label }}</p>
                                <p class="font-semibold text-sm text-stone-900 mt-0.5">{{ $addr->recipient_name }} &bull; {{ $addr->recipient_phone }}</p>
                                <p class="text-xs text-stone-500 mt-0.5 line-clamp-2">{{ $addr->full_address }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-orange-100 p-6 shadow-sm space-y-4">
                <h2 class="text-lg font-bold text-stone-900">1. Thông tin người nhận</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Họ tên người nhận *</label>
                        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', $defaultAddress?->recipient_name ?? $user?->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white text-sm focus:outline-none focus:ring-2 focus:ring-spice-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Số điện thoại *</label>
                        <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', $defaultAddress?->recipient_phone ?? $user?->phone) }}" required class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white text-sm focus:outline-none focus:ring-2 focus:ring-spice-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Email nhận thông báo</label>
                    <input type="email" name="customer_email" value="{{ old('customer_email', $user?->email) }}" placeholder="email@example.com" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white text-sm focus:outline-none focus:ring-2 focus:ring-spice-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Địa chỉ giao hàng chi tiết *</label>
                    <input type="text" id="delivery_address" name="delivery_address" value="{{ old('delivery_address', $defaultAddress?->full_address ?? $user?->address) }}" required placeholder="Số nhà, tên đường, phường/xã, quận/huyện, thành phố..." class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white text-sm focus:outline-none focus:ring-2 focus:ring-spice-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Ghi chú giao hàng</label>
                    <textarea name="note" rows="2" placeholder="VD: Giao giờ trưa, gọi điện khi đến cổng..." class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white text-sm focus:outline-none focus:ring-2 focus:ring-spice-500">{{ old('note') }}</textarea>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="bg-white rounded-2xl border border-orange-100 p-6 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-stone-900">2. Phương thức thanh toán</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">Hỗ trợ Sandbox</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }} class="peer sr-only">
                        <div class="p-4 rounded-2xl border border-orange-200 peer-checked:border-spice-600 peer-checked:bg-cream-100 transition h-full">
                            <p class="font-bold text-stone-900 text-sm">💵 Tiền mặt khi nhận hàng (COD)</p>
                            <p class="text-xs text-stone-500 mt-1">Thanh toán trực tiếp cho shipper khi nhận món.</p>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="sandbox_vnpay" {{ old('payment_method') === 'sandbox_vnpay' ? 'checked' : '' }} class="peer sr-only">
                        <div class="p-4 rounded-2xl border border-orange-200 peer-checked:border-spice-600 peer-checked:bg-cream-100 transition h-full">
                            <p class="font-bold text-stone-900 text-sm">🏦 VNPay (Sandbox)</p>
                            <p class="text-xs text-stone-500 mt-1">Mô phỏng cổng thanh toán VNPay QR / Ngân hàng.</p>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="sandbox_momo" {{ old('payment_method') === 'sandbox_momo' ? 'checked' : '' }} class="peer sr-only">
                        <div class="p-4 rounded-2xl border border-orange-200 peer-checked:border-spice-600 peer-checked:bg-cream-100 transition h-full">
                            <p class="font-bold text-stone-900 text-sm">📱 Ví MoMo (Sandbox)</p>
                            <p class="text-xs text-stone-500 mt-1">Mô phỏng quét ví điện tử MoMo tức thì.</p>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="sandbox_card" {{ old('payment_method') === 'sandbox_card' ? 'checked' : '' }} class="peer sr-only">
                        <div class="p-4 rounded-2xl border border-orange-200 peer-checked:border-spice-600 peer-checked:bg-cream-100 transition h-full">
                            <p class="font-bold text-stone-900 text-sm">💳 Thẻ ATM / Visa (Sandbox)</p>
                            <p class="text-xs text-stone-500 mt-1">Mô phỏng thanh toán thẻ nội địa / quốc tế.</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Right: Order Review -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl border border-orange-100 p-6 shadow-sm sticky top-24 space-y-4">
                <h2 class="text-lg font-bold text-stone-900">Đơn hàng của bạn ({{ $summary['item_count'] }} món)</h2>

                <div class="divide-y divide-orange-50 max-h-80 overflow-y-auto pr-1">
                    @foreach($summary['items'] as $item)
                        <div class="py-3 flex justify-between gap-3 text-sm">
                            <div>
                                <p class="font-bold text-stone-900">{{ $item->quantity }}x {{ $item->food->name }}</p>
                                @php
                                    $opts = $item->selected_options ?? [];
                                    $parts = [];
                                    if (!empty($opts['size']['name'])) $parts[] = $opts['size']['name'];
                                    if (!empty($opts['toppings'])) $parts[] = collect($opts['toppings'])->pluck('name')->implode(', ');
                                @endphp
                                @if(!empty($parts))
                                    <p class="text-xs text-stone-500">{{ implode(' • ', $parts) }}</p>
                                @endif
                            </div>
                            <span class="font-bold text-stone-800 shrink-0">{{ number_format($item->line_total, 0, ',', '.') }}đ</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-orange-100 pt-4 space-y-2 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>Tạm tính</span>
                        <span>{{ number_format($summary['subtotal'], 0, ',', '.') }}đ</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Phí giao hàng</span>
                        <span>{{ $summary['shipping_fee'] === 0 ? 'Miễn phí' : number_format($summary['shipping_fee'], 0, ',', '.') . 'đ' }}</span>
                    </div>
                    @if($summary['discount_amount'] > 0)
                        <div class="flex justify-between text-emerald-600 font-semibold">
                            <span>Mã giảm giá ({{ $summary['promotion']?->code }})</span>
                            <span>-{{ number_format($summary['discount_amount'], 0, ',', '.') }}đ</span>
                        </div>
                    @endif
                    <div class="flex justify-between items-baseline pt-3 border-t border-orange-100">
                        <span class="font-bold text-stone-900 text-base">Tổng thanh toán</span>
                        <span class="text-2xl font-extrabold text-chili-600">{{ number_format($summary['total_amount'], 0, ',', '.') }}đ</span>
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-base shadow-lg shadow-orange-200 hover:opacity-95 transition">
                    Xác nhận đặt hàng
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function fillAddress(name, phone, address) {
        document.getElementById('customer_name').value = name;
        document.getElementById('customer_phone').value = phone;
        document.getElementById('delivery_address').value = address;
    }
</script>
@endpush
