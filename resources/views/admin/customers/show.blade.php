@extends('layouts.admin')

@section('title', 'Chi tiết khách hàng: ' . $customer->name)

@section('content')
<div class="p-6">
    <div class="mb-6">
        <a href="{{ route('admin.customers.index') }}" class="text-sm text-gray-500 hover:text-orange-600 flex items-center gap-1 mb-2">
            <i class="fas fa-arrow-left"></i> Danh sách khách hàng
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Chi tiết khách hàng</h1>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 mb-4 text-sm flex items-center gap-2">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Customer profile --}}
        <div class="space-y-5">
            {{-- Profile card --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                <div class="w-20 h-20 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 text-3xl font-bold mx-auto mb-4">
                    {{ mb_substr($customer->name, 0, 1) }}
                </div>
                <h2 class="text-xl font-bold text-gray-800">{{ $customer->name }}</h2>
                <p class="text-gray-500 text-sm">{{ $customer->email }}</p>
                @if($customer->phone)
                <p class="text-gray-500 text-sm">{{ $customer->phone }}</p>
                @endif
                <div class="mt-3">
                    @if($customer->is_active)
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                            <i class="fas fa-check-circle mr-1"></i>Đang hoạt động
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                            <i class="fas fa-lock mr-1"></i>Đã khóa
                        </span>
                    @endif
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <form action="{{ route('admin.customers.toggle-status', $customer->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="w-full py-2 rounded-lg font-semibold text-sm transition
                            {{ $customer->is_active ? 'bg-red-50 text-red-700 border border-red-200 hover:bg-red-100' : 'bg-green-50 text-green-700 border border-green-200 hover:bg-green-100' }}">
                            <i class="fas {{ $customer->is_active ? 'fa-lock' : 'fa-unlock' }} mr-1"></i>
                            {{ $customer->is_active ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}
                        </button>
                    </form>
                </div>
            </div>

            {{-- Stats --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-semibold text-gray-700 mb-3">Thống kê</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Ngày đăng ký</span>
                        <span class="font-medium">{{ $customer->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tổng đơn hàng</span>
                        <span class="font-bold text-orange-600">{{ $orders->total() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tổng chi tiêu</span>
                        <span class="font-bold text-green-600">{{ number_format($totalSpent) }}đ</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Phân quyền</span>
                        <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 font-medium">
                            {{ $customer->role === 'admin' ? 'Admin' : 'Khách hàng' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Addresses --}}
            @if($customer->addresses->count())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-semibold text-gray-700 mb-3">Địa chỉ đã lưu</h3>
                <div class="space-y-2">
                    @foreach($customer->addresses as $addr)
                    <div class="p-3 rounded-lg bg-gray-50 text-sm">
                        <div class="font-medium text-gray-700">{{ $addr->full_name }} — {{ $addr->phone }}</div>
                        <div class="text-gray-500 text-xs mt-0.5">{{ $addr->address }}, {{ $addr->district }}, {{ $addr->city }}</div>
                        @if($addr->is_default)
                        <span class="inline-block mt-1 px-2 py-0.5 bg-orange-100 text-orange-700 rounded text-xs">Mặc định</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Right: Order history --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-700">Lịch sử đơn hàng</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left px-4 py-3 font-semibold text-gray-600">Mã đơn</th>
                                <th class="text-left px-4 py-3 font-semibold text-gray-600">Ngày đặt</th>
                                <th class="text-center px-4 py-3 font-semibold text-gray-600">Trạng thái</th>
                                <th class="text-right px-4 py-3 font-semibold text-gray-600">Tổng tiền</th>
                                <th class="text-center px-4 py-3 font-semibold text-gray-600">Xem</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($orders as $order)
                            <tr class="hover:bg-orange-50/30 transition">
                                <td class="px-4 py-3 font-mono font-semibold text-orange-600">
                                    #{{ $order->order_code }}
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">
                                    {{ $order->created_at->format('H:i d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @include('components.order-status-badge', ['status' => $order->status])
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-800">
                                    {{ number_format($order->total_amount) }}đ
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('admin.orders.show', $order->order_code) }}"
                                       class="text-xs bg-orange-100 text-orange-700 hover:bg-orange-200 px-2.5 py-1.5 rounded-lg font-medium transition">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-gray-400">
                                    Chưa có đơn hàng nào
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($orders->hasPages())
                <div class="px-4 py-4 border-t border-gray-100">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
