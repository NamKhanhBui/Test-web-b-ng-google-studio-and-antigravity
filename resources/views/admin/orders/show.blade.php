@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng #' . $order->order_code)

@section('content')
<div class="p-6">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-500 hover:text-orange-600 flex items-center gap-1 mb-2">
                <i class="fas fa-arrow-left"></i> Danh sách đơn hàng
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Đơn hàng #{{ $order->order_code }}</h1>
            <p class="text-gray-500 text-sm mt-1">Đặt lúc {{ $order->created_at->format('H:i d/m/Y') }}</p>
        </div>
        @include('components.order-status-badge', ['status' => $order->status])
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left column --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Status stepper --}}
            @php
                $steps = [
                    ['key'=>'pending',    'label'=>'Chờ xác nhận', 'icon'=>'fa-clock'],
                    ['key'=>'confirmed',  'label'=>'Đã xác nhận',  'icon'=>'fa-check-circle'],
                    ['key'=>'preparing',  'label'=>'Đang chuẩn bị','icon'=>'fa-utensils'],
                    ['key'=>'delivering', 'label'=>'Đang giao',    'icon'=>'fa-motorcycle'],
                    ['key'=>'completed',  'label'=>'Đã giao',      'icon'=>'fa-flag-checkered'],
                ];
                $statusOrder = ['pending'=>0,'confirmed'=>1,'preparing'=>2,'delivering'=>3,'completed'=>4,'cancelled'=>5];
                $curIdx = $statusOrder[$order->status] ?? 0;
            @endphp

            @if($order->status !== 'cancelled')
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-semibold text-gray-700 mb-4">Tiến trình đơn hàng</h3>
                <div class="flex items-center justify-between relative">
                    <div class="absolute left-0 right-0 top-5 h-1 bg-gray-100 -z-0"></div>
                    @foreach($steps as $i => $step)
                    @php
                        $done   = $curIdx > $i;
                        $active = $curIdx === $i;
                    @endphp
                    <div class="flex flex-col items-center z-10 flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm mb-1
                            {{ $done ? 'bg-green-500 text-white' : ($active ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-400') }}">
                            <i class="fas {{ $step['icon'] }}"></i>
                        </div>
                        <span class="text-xs text-center {{ $done || $active ? 'text-gray-700 font-medium' : 'text-gray-400' }}">
                            {{ $step['label'] }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center gap-2 text-red-700">
                    <i class="fas fa-times-circle text-xl"></i>
                    <span class="font-semibold">Đơn hàng đã bị hủy</span>
                </div>
            </div>
            @endif

            {{-- Order Items --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-700">Danh sách món ({{ $order->items->count() }} món)</h3>
                </div>
                <div class="divide-y divide-gray-50">
                    @foreach($order->items as $item)
                    <div class="flex items-center gap-4 px-5 py-3">
                        <div class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center text-xl flex-shrink-0">
                            🍽️
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-medium text-gray-800 truncate">{{ $item->food_name }}</div>
                            @if($item->selected_options)
                            @php $opts = is_array($item->selected_options) ? $item->selected_options : json_decode($item->selected_options, true); @endphp
                            @if($opts)
                            <div class="text-xs text-gray-400">
                                @foreach($opts as $key => $val)
                                    <span>{{ ucfirst($key) }}: {{ $val }}</span>@if(!$loop->last), @endif
                                @endforeach
                            </div>
                            @endif
                            @endif
                        </div>
                        <div class="text-sm text-gray-500">x{{ $item->quantity }}</div>
                        <div class="text-sm font-semibold text-gray-800 text-right">
                            {{ number_format(($item->unit_price + ($item->extra_price ?? 0)) * $item->quantity) }}đ
                        </div>
                    </div>
                    @endforeach
                </div>
                {{-- Pricing summary --}}
                <div class="px-5 py-4 bg-gray-50 border-t border-gray-100 space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Tạm tính</span>
                        <span>{{ number_format($order->subtotal) }}đ</span>
                    </div>
                    @if($order->discount_amount > 0)
                    <div class="flex justify-between text-green-600">
                        <span>Giảm giá @if($order->coupon_code)({{ $order->coupon_code }})@endif</span>
                        <span>-{{ number_format($order->discount_amount) }}đ</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-gray-600">
                        <span>Phí ship</span>
                        <span>{{ $order->shipping_fee > 0 ? number_format($order->shipping_fee).'đ' : 'Miễn phí' }}</span>
                    </div>
                    <div class="flex justify-between font-bold text-base text-gray-900 pt-2 border-t border-gray-200">
                        <span>Tổng cộng</span>
                        <span class="text-orange-600">{{ number_format($order->total_amount) }}đ</span>
                    </div>
                </div>
            </div>

            {{-- Status history --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-semibold text-gray-700 mb-4">Lịch sử trạng thái</h3>
                <div class="space-y-3">
                    @foreach($order->statusHistories->sortByDesc('created_at') as $history)
                    <div class="flex gap-3">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center">
                            <i class="fas fa-circle text-orange-400 text-xs"></i>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-800">
                                {{ \App\Models\Order::STATUS_LABELS[$history->status] ?? $history->status }}
                            </div>
                            @if($history->note)
                            <div class="text-xs text-gray-500">{{ $history->note }}</div>
                            @endif
                            <div class="text-xs text-gray-400">{{ $history->created_at->format('H:i d/m/Y') }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right column --}}
        <div class="space-y-6">

            {{-- Customer Info --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-semibold text-gray-700 mb-3">Thông tin khách hàng</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex gap-2">
                        <i class="fas fa-user text-orange-400 w-4 mt-0.5"></i>
                        <span class="text-gray-700 font-medium">{{ $order->customer_name }}</span>
                    </div>
                    <div class="flex gap-2">
                        <i class="fas fa-phone text-orange-400 w-4 mt-0.5"></i>
                        <span class="text-gray-600">{{ $order->customer_phone }}</span>
                    </div>
                    <div class="flex gap-2">
                        <i class="fas fa-map-marker-alt text-orange-400 w-4 mt-0.5"></i>
                        <span class="text-gray-600">{{ $order->delivery_address }}</span>
                    </div>
                    @if($order->note)
                    <div class="flex gap-2">
                        <i class="fas fa-sticky-note text-orange-400 w-4 mt-0.5"></i>
                        <span class="text-gray-600 italic">{{ $order->note }}</span>
                    </div>
                    @endif
                    @if($order->user)
                    <div class="pt-2 border-t border-gray-100">
                        <a href="{{ route('admin.customers.show', $order->user->id) }}"
                           class="text-orange-600 hover:text-orange-700 text-xs font-medium">
                            <i class="fas fa-external-link-alt mr-1"></i>Xem tài khoản khách hàng
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Payment Info --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-semibold text-gray-700 mb-3">Thông tin thanh toán</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Phương thức</span>
                        <span class="font-medium">{{ \App\Models\Order::PAYMENT_METHOD_LABELS[$order->payment_method] ?? $order->payment_method }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Trạng thái TT</span>
                        @php
                            $payBadge = match($order->payment_status) {
                                'paid'     => 'bg-green-100 text-green-700',
                                'failed'   => 'bg-red-100 text-red-700',
                                'refunded' => 'bg-purple-100 text-purple-700',
                                default    => 'bg-yellow-100 text-yellow-700',
                            };
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $payBadge }}">
                            {{ \App\Models\Order::PAYMENT_STATUS_LABELS[$order->payment_status] ?? $order->payment_status }}
                        </span>
                    </div>
                    @if($order->paymentTransactions->first())
                    @php $tx = $order->paymentTransactions->first(); @endphp
                    <div class="flex justify-between">
                        <span class="text-gray-500">Mã GD</span>
                        <span class="font-mono text-xs">{{ $tx->transaction_code }}</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Admin Actions --}}
            @if(!in_array($order->status, ['completed', 'cancelled']))
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-semibold text-gray-700 mb-3">Cập nhật trạng thái</h3>

                @if($nextStatus)
                <form action="{{ route('admin.orders.update-status', $order->order_code) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $nextStatus }}">
                    <div class="mb-3">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Chuyển sang</label>
                        <div class="font-semibold text-orange-600">
                            {{ \App\Models\Order::STATUS_LABELS[$nextStatus] ?? $nextStatus }}
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Ghi chú (tuỳ chọn)</label>
                        <textarea name="note" rows="2" placeholder="Thêm ghi chú..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"></textarea>
                    </div>
                    <button type="submit"
                        class="w-full bg-orange-500 text-white py-2 rounded-lg font-semibold text-sm hover:bg-orange-600 transition">
                        <i class="fas fa-arrow-right mr-1"></i>
                        Xác nhận chuyển trạng thái
                    </button>
                </form>
                @else
                <p class="text-sm text-gray-400 italic">Không có trạng thái tiếp theo.</p>
                @endif

                {{-- Cancel button --}}
                @if($order->status !== 'cancelled')
                <form action="{{ route('admin.orders.update-status', $order->order_code) }}" method="POST" class="mt-3"
                      onsubmit="return confirm('Xác nhận hủy đơn hàng này?')">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="cancelled">
                    <input type="hidden" name="note" value="Admin hủy đơn">
                    <button type="submit"
                        class="w-full bg-red-50 text-red-600 border border-red-200 py-2 rounded-lg font-semibold text-sm hover:bg-red-100 transition">
                        <i class="fas fa-times mr-1"></i> Hủy đơn hàng
                    </button>
                </form>
                @endif
            </div>

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                {{ $errors->first() }}
            </div>
            @endif

            @else
            <div class="bg-gray-50 rounded-xl border border-gray-100 p-5 text-center text-gray-400 text-sm">
                <i class="fas fa-lock text-2xl mb-2 block"></i>
                Đơn hàng đã kết thúc
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
