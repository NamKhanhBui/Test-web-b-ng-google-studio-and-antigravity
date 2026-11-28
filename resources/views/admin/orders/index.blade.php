@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng')

@section('content')
<div class="p-6">
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Quản lý đơn hàng</h1>
        <p class="text-gray-500 text-sm mt-1">Tổng cộng {{ $orders->total() }} đơn hàng</p>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.orders.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Tìm kiếm</label>
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Mã đơn, tên, SĐT..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Trạng thái đơn</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    <option value="">-- Tất cả --</option>
                    @foreach(\App\Models\Order::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Thanh toán</label>
                <select name="payment_status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    <option value="">-- Tất cả --</option>
                    <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Chưa thanh toán</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                    <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Thất bại</option>
                    <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Đã hoàn tiền</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-orange-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-orange-600 transition">
                    <i class="fas fa-search mr-1"></i> Lọc
                </button>
                <a href="{{ route('admin.orders.index') }}" class="bg-gray-100 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                    Xóa lọc
                </a>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Mã đơn</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Khách hàng</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Thời gian</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Thanh toán</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Trạng thái</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Tổng tiền</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($orders as $order)
                    <tr class="hover:bg-orange-50/30 transition">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.orders.show', $order->order_code) }}" class="font-mono font-semibold text-orange-600 hover:text-orange-700">
                                #{{ $order->order_code }}
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $order->customer_name }}</div>
                            <div class="text-gray-400 text-xs">{{ $order->customer_phone }}</div>
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-xs">
                            {{ $order->created_at->format('d/m/Y') }}<br>
                            {{ $order->created_at->format('H:i') }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-xs text-gray-500 mb-1">
                                {{ \App\Models\Order::PAYMENT_METHOD_LABELS[$order->payment_method] ?? $order->payment_method }}
                            </div>
                            @php
                                $payBadge = match($order->payment_status) {
                                    'paid'     => 'bg-green-100 text-green-700',
                                    'failed'   => 'bg-red-100 text-red-700',
                                    'refunded' => 'bg-purple-100 text-purple-700',
                                    default    => 'bg-yellow-100 text-yellow-700',
                                };
                                $payLabel = match($order->payment_status) {
                                    'paid'     => 'Đã TT',
                                    'failed'   => 'Thất bại',
                                    'refunded' => 'Hoàn tiền',
                                    default    => 'Chưa TT',
                                };
                            @endphp
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium {{ $payBadge }}">{{ $payLabel }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @include('components.order-status-badge', ['status' => $order->status])
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-800">
                            {{ number_format($order->total_amount) }}đ
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.orders.show', $order->order_code) }}"
                               class="inline-flex items-center gap-1 text-xs bg-orange-100 text-orange-700 hover:bg-orange-200 px-3 py-1.5 rounded-lg font-medium transition">
                                <i class="fas fa-eye"></i> Xem
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-400">
                            <i class="fas fa-inbox text-4xl mb-3 block"></i>
                            Không có đơn hàng nào
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
        <div class="px-4 py-4 border-t border-gray-100">
            {{ $orders->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
