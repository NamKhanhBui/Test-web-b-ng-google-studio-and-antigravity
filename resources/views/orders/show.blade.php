@extends('layouts.app')

@section('title', 'Theo dõi đơn hàng ' . $order->order_code . ' — Bếp Việt Express')

@section('content')
@php
    $steps = \App\Models\Order::PROGRESS_STEPS;
    $stepKeys = array_keys($steps);
    $currentIdx = array_search($order->status, $stepKeys, true);
    $isCancelled = $order->status === \App\Models\Order::STATUS_CANCELLED;
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <!-- Top Header -->
    <div class="bg-white rounded-3xl border border-orange-100 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs text-stone-500 font-semibold uppercase tracking-wider">Mã đơn hàng</p>
            <div class="flex flex-wrap items-center gap-3 mt-1">
                <h1 class="text-2xl font-extrabold text-stone-900">{{ $order->order_code }}</h1>
                <x-order-status-badge :status="$order->status" />
            </div>
            <p class="text-xs text-stone-500 mt-1">Đặt lúc {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @if($order->payment_method !== 'cod' && $order->payment_status !== \App\Models\Order::PAYMENT_PAID && !$isCancelled)
                <a href="{{ route('sandbox.payment', $order->order_code) }}" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-sm transition">
                    Thanh toán Sandbox ngay
                </a>
            @endif

            @if($order->canBeCancelled())
                <form action="{{ route('orders.cancel', $order->order_code) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng {{ $order->order_code }}?');" class="flex items-center gap-2">
                    @csrf
                    <input type="text" name="cancel_reason" placeholder="Lý do hủy (không bắt buộc)" class="px-3 py-2 rounded-xl border border-red-200 text-xs focus:outline-none focus:ring-2 focus:ring-chili-500">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-chili-600 hover:bg-chili-700 text-white font-bold text-xs shadow-sm transition">
                        Hủy đơn hàng
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- 6-Status Visual Tracker -->
    <div class="bg-white rounded-3xl border border-orange-100 p-6 sm:p-8 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-stone-900">Tiến trình đơn hàng (6 trạng thái)</h2>
            @if($isCancelled)
                <span class="px-3 py-1 rounded-full bg-red-100 text-chili-700 text-xs font-bold">
                    Đã hủy{{ $order->cancel_reason ? ': ' . $order->cancel_reason : '' }}
                </span>
            @endif
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @php
                $allSix = [
                    'pending' => ['label' => 'Chờ xác nhận', 'icon' => '📝', 'time' => $order->created_at],
                    'confirmed' => ['label' => 'Đã xác nhận', 'icon' => '✅', 'time' => $order->confirmed_at],
                    'preparing' => ['label' => 'Đang chuẩn bị', 'icon' => '🍳', 'time' => $order->preparing_at],
                    'delivering' => ['label' => 'Đang giao', 'icon' => '🛵', 'time' => $order->delivering_at],
                    'completed' => ['label' => 'Đã giao', 'icon' => '🎉', 'time' => $order->completed_at],
                    'cancelled' => ['label' => 'Đã hủy', 'icon' => '❌', 'time' => $order->cancelled_at],
                ];
                $stepOrder = ['pending', 'confirmed', 'preparing', 'delivering', 'completed'];
            @endphp

            @foreach($allSix as $key => $meta)
                @php
                    $isCancelCard = $key === 'cancelled';
                    $isActive = false;
                    $isCurrent = $order->status === $key;

                    if ($isCancelCard) {
                        $isActive = $isCancelled;
                    } elseif (!$isCancelled && $currentIdx !== false) {
                        $idx = array_search($key, $stepOrder, true);
                        $isActive = $idx !== false && $idx <= $currentIdx;
                    } elseif ($isCancelled && $key === 'pending') {
                        $isActive = true;
                    }

                    $cardClass = 'border-stone-200 bg-stone-50 text-stone-400';
                    if ($isCancelCard && $isActive) {
                        $cardClass = 'border-chili-600 bg-red-50 text-chili-700 ring-2 ring-red-200';
                    } elseif ($isCurrent) {
                        $cardClass = 'border-spice-600 bg-cream-100 text-spice-700 ring-2 ring-orange-200';
                    } elseif ($isActive) {
                        $cardClass = 'border-emerald-300 bg-emerald-50 text-emerald-700';
                    }
                @endphp

                <div class="p-4 rounded-2xl border {{ $cardClass }} text-center flex flex-col items-center justify-center transition">
                    <span class="text-2xl mb-1.5">{{ $meta['icon'] }}</span>
                    <p class="text-xs font-extrabold">{{ $meta['label'] }}</p>
                    <p class="text-[11px] mt-1 opacity-80">
                        {{ $meta['time'] ? $meta['time']->format('H:i d/m') : '—' }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Items + Totals -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-orange-100 p-6 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-stone-900">Chi tiết món ăn</h2>

            <div class="divide-y divide-orange-50">
                @foreach($order->items as $item)
                    <div class="py-3.5 flex items-start justify-between gap-4">
                        <div>
                            <p class="font-bold text-stone-900 text-sm">{{ $item->quantity }}x {{ $item->food_name }}</p>
                            @php
                                $opts = $item->selected_options ?? [];
                                $parts = [];
                                if (!empty($opts['size']['name'])) $parts[] = $opts['size']['name'];
                                if (!empty($opts['toppings'])) $parts[] = collect($opts['toppings'])->pluck('name')->implode(', ');
                            @endphp
                            @if(!empty($parts))
                                <p class="text-xs text-stone-500 mt-0.5">{{ implode(' • ', $parts) }}</p>
                            @endif
                            @if($item->note)
                                <p class="text-xs text-amber-700 mt-0.5">Ghi chú: {{ $item->note }}</p>
                            @endif
                        </div>
                        <p class="font-bold text-stone-900 text-sm shrink-0">{{ number_format($item->total_price, 0, ',', '.') }}đ</p>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-orange-100 pt-4 space-y-2 text-sm">
                <div class="flex justify-between text-stone-600">
                    <span>Tạm tính</span>
                    <span>{{ number_format($order->subtotal, 0, ',', '.') }}đ</span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>Phí vận chuyển</span>
                    <span>{{ $order->shipping_fee === 0 ? 'Miễn phí' : number_format($order->shipping_fee, 0, ',', '.') . 'đ' }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-600 font-semibold">
                        <span>Khuyến mãi {{ $order->coupon_code ? "({$order->coupon_code})" : '' }}</span>
                        <span>-{{ number_format($order->discount_amount, 0, ',', '.') }}đ</span>
                    </div>
                @endif
                <div class="flex justify-between items-baseline pt-3 border-t border-orange-100">
                    <span class="font-bold text-stone-900">Tổng cộng</span>
                    <span class="text-2xl font-extrabold text-chili-600">{{ number_format($order->total_amount, 0, ',', '.') }}đ</span>
                </div>
            </div>
        </div>

        <!-- Delivery, Payment & Status History -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-3xl border border-orange-100 p-6 shadow-sm space-y-3 text-sm">
                <h2 class="text-lg font-bold text-stone-900">Thông tin giao nhận &amp; Thanh toán</h2>
                <p><span class="text-stone-500">Người nhận:</span> <strong>{{ $order->customer_name }}</strong> ({{ $order->customer_phone }})</p>
                <p><span class="text-stone-500">Địa chỉ:</span> {{ $order->delivery_address }}</p>
                @if($order->note)
                    <p><span class="text-stone-500">Ghi chú:</span> {{ $order->note }}</p>
                @endif
                <div class="pt-2 border-t border-orange-50 flex items-center justify-between">
                    <span class="text-stone-500">Phương thức:</span>
                    <span class="font-bold text-stone-900">{{ $order->payment_method_label }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-stone-500">Trạng thái thanh toán:</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                        {{ $order->payment_status_label }}
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-orange-100 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-stone-900 mb-4">Nhật ký trạng thái</h2>
                @if($order->statusHistories->isEmpty())
                    <p class="text-sm text-stone-500">Đang chờ cập nhật tiến trình.</p>
                @else
                    <ol class="relative border-l-2 border-orange-200 ml-2 space-y-4">
                        @foreach($order->statusHistories as $history)
                            <li class="ml-5">
                                <span class="absolute -left-[9px] w-4 h-4 rounded-full bg-spice-600 border-2 border-white"></span>
                                <p class="text-sm font-bold text-stone-900">{{ $history->title }}</p>
                                @if($history->note)
                                    <p class="text-xs text-stone-600 mt-0.5">{{ $history->note }}</p>
                                @endif
                                <p class="text-[11px] text-stone-400 mt-1">{{ $history->created_at->format('H:i d/m/Y') }}</p>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const pollUrl   = '{{ route("orders.status-poll", $order->order_code) }}';
    let lastStatus  = '{{ $order->status }}';
    let lastCount   = {{ $order->statusHistories->count() }};
    const terminal  = ['completed', 'cancelled'];

    if (terminal.includes(lastStatus)) return;

    const timer = setInterval(async function () {
        try {
            const r = await fetch(pollUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!r.ok) return;
            const data = await r.json();
            if (data.status !== lastStatus || data.histories_count !== lastCount) {
                clearInterval(timer);
                window.location.reload();
            }
            if (terminal.includes(data.status)) clearInterval(timer);
        } catch (e) {}
    }, 10000);
})();
</script>
@endpush
