@extends('layouts.app')

@section('title', 'Tra cứu đơn hàng — Bếp Việt Express')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10 space-y-8">
    <div class="bg-white rounded-3xl border border-orange-100 shadow-lg shadow-orange-100/50 p-6 sm:p-8">
        <div class="text-center mb-6">
            <span class="text-4xl">🛵</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-2">Tra cứu &amp; Theo dõi đơn hàng</h1>
            <p class="text-sm text-stone-500 mt-1">Nhập mã đơn hàng và số điện thoại đặt hàng để xem tiến trình 6 trạng thái</p>
        </div>

        @if($lookupError)
            <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-chili-700 text-sm font-medium">
                {{ $lookupError }}
            </div>
        @endif

        <form action="{{ route('orders.track') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <input type="text" name="order_code" value="{{ request('order_code') }}" required placeholder="Mã đơn (VD: FO-20261126-1001)" class="sm:col-span-5 px-4 py-3 rounded-xl border border-orange-200 bg-cream-50 text-sm uppercase focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
            <input type="text" name="phone" value="{{ request('phone') }}" placeholder="SĐT nhận hàng (VD: 0909123456)" class="sm:col-span-5 px-4 py-3 rounded-xl border border-orange-200 bg-cream-50 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
            <button type="submit" class="sm:col-span-2 py-3 px-4 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm shadow-md">
                Tra cứu
            </button>
        </form>
    </div>

    @if($recentOrders->isNotEmpty())
        <div class="bg-white rounded-3xl border border-orange-100 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-stone-900 mb-4">Đơn hàng gần đây của bạn</h2>
            <div class="space-y-3">
                @foreach($recentOrders as $recent)
                    <a href="{{ route('orders.show', $recent->order_code) }}" class="flex items-center justify-between gap-4 p-4 rounded-2xl border border-orange-100 hover:bg-cream-50 transition">
                        <div>
                            <p class="font-extrabold text-stone-900">{{ $recent->order_code }}</p>
                            <p class="text-xs text-stone-500">{{ $recent->created_at->format('d/m/Y H:i') }} &bull; {{ $recent->customer_name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-extrabold text-chili-600">{{ number_format($recent->total_amount, 0, ',', '.') }}đ</p>
                            <x-order-status-badge :status="$recent->status" class="mt-1" />
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
