@extends('layouts.app')

@section('title', 'Đơn hàng của tôi — Bếp Việt Express')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900">Đơn hàng của tôi</h1>
            <p class="text-sm text-stone-500 mt-1">Theo dõi chi tiết 6 trạng thái giao nhận và lịch sử thanh toán</p>
        </div>
        <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-cream-100 border border-orange-200 text-spice-700 font-bold text-sm">
            + Đặt thêm món
        </a>
    </div>

    <!-- Status filter tabs -->
    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('account.orders', ['status' => 'all']) }}" class="px-4 py-2 rounded-full text-xs font-bold border transition {{ $status === 'all' ? 'bg-spice-600 text-white border-spice-600' : 'bg-white text-stone-700 border-orange-200 hover:bg-cream-100' }}">
            Tất cả
        </a>
        @foreach(\App\Models\Order::STATUS_LABELS as $key => $label)
            <a href="{{ route('account.orders', ['status' => $key]) }}" class="px-4 py-2 rounded-full text-xs font-bold border transition {{ $status === $key ? 'bg-spice-600 text-white border-spice-600' : 'bg-white text-stone-700 border-orange-200 hover:bg-cream-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl border border-orange-100 p-12 text-center">
            <p class="text-4xl mb-3">🧾</p>
            <h2 class="text-lg font-bold text-stone-900">Chưa có đơn hàng nào</h2>
            <p class="text-sm text-stone-500 mt-1 mb-5">Khám phá thực đơn hấp dẫn và đặt ngay bữa ăn đầu tiên!</p>
            <a href="{{ route('menu.index') }}" class="inline-block px-6 py-2.5 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm">Xem thực đơn</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl border border-orange-100 p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-orange-50">
                        <div class="flex items-center gap-3">
                            <span class="font-extrabold text-stone-900">{{ $order->order_code }}</span>
                            <span class="text-xs text-stone-400">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-cream-100 text-stone-700">{{ $order->payment_method_label }}</span>
                            <x-order-status-badge :status="$order->status" />
                        </div>
                    </div>

                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="text-sm text-stone-600 space-y-1">
                            @foreach($order->items->take(3) as $item)
                                <p>&bull; <span class="font-semibold text-stone-800">{{ $item->food_name }}</span> &times; {{ $item->quantity }}</p>
                            @endforeach
                            @if($order->items->count() > 3)
                                <p class="text-xs text-stone-400">... và {{ $order->items->count() - 3 }} món khác</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <p class="text-xs text-stone-500">Tổng thanh toán</p>
                                <p class="text-lg font-extrabold text-chili-600">{{ number_format($order->total_amount, 0, ',', '.') }}đ</p>
                            </div>
                            <a href="{{ route('orders.show', $order->order_code) }}" class="px-4 py-2 rounded-xl bg-spice-600 hover:bg-chili-600 text-white text-xs font-bold transition">
                                Chi tiết &amp; Theo dõi
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
