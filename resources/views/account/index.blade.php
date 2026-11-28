@extends('layouts.app')

@section('title', 'Tài khoản của tôi — Bếp Việt Express')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900">Tài khoản khách hàng</h1>
            <p class="text-sm text-stone-500 mt-1">Quản lý thông tin cá nhân, mật khẩu và sổ địa chỉ giao hàng</p>
        </div>
        <a href="{{ route('account.orders') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm shadow-sm">
            Xem tất cả đơn hàng ({{ $orderStats['total'] }})
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-orange-100 p-5 shadow-sm">
            <p class="text-xs font-semibold text-stone-500 uppercase">Tổng đơn hàng</p>
            <p class="text-3xl font-extrabold text-stone-900 mt-1">{{ $orderStats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-orange-100 p-5 shadow-sm">
            <p class="text-xs font-semibold text-stone-500 uppercase">Đang xử lý / giao</p>
            <p class="text-3xl font-extrabold text-spice-600 mt-1">{{ $orderStats['active'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-orange-100 p-5 shadow-sm">
            <p class="text-xs font-semibold text-stone-500 uppercase">Đã hoàn thành</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $orderStats['completed'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile + Password -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-orange-100 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-stone-900 mb-4">Thông tin cá nhân</h2>
                <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Email</label>
                        <input type="text" value="{{ $user->email }}" disabled class="w-full px-3.5 py-2 rounded-xl bg-stone-100 border border-stone-200 text-stone-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Họ tên *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2 rounded-xl border border-orange-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Số điện thoại *</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full px-3.5 py-2 rounded-xl border border-orange-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Địa chỉ chính</label>
                        <input type="text" name="address" value="{{ old('address', $user->address) }}" class="w-full px-3.5 py-2 rounded-xl border border-orange-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-spice-600 hover:bg-chili-600 text-white font-bold text-sm transition">
                        Lưu thay đổi
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-orange-100 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-stone-900 mb-4">Đổi mật khẩu</h2>
                <form action="{{ route('account.password.update') }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" required class="w-full px-3.5 py-2 rounded-xl border border-orange-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Mật khẩu mới</label>
                        <input type="password" name="password" required class="w-full px-3.5 py-2 rounded-xl border border-orange-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Xác nhận mật khẩu mới</label>
                        <input type="password" name="password_confirmation" required class="w-full px-3.5 py-2 rounded-xl border border-orange-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-bold text-sm transition">
                        Cập nhật mật khẩu
                    </button>
                </form>
            </div>
        </div>

        <!-- Addresses + Recent Orders -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-orange-100 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-stone-900 mb-4">Sổ địa chỉ giao hàng</h2>

                @if($addresses->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        @foreach($addresses as $address)
                            <div class="p-4 rounded-2xl border {{ $address->is_default ? 'border-spice-500 bg-cream-100' : 'border-orange-100 bg-cream-50' }} flex flex-col justify-between gap-3">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="font-bold text-stone-900 text-sm">{{ $address->label }}</span>
                                        @if($address->is_default)
                                            <span class="px-2 py-0.5 rounded-full bg-spice-600 text-white text-[11px] font-bold">Mặc định</span>
                                        @endif
                                    </div>
                                    <p class="text-sm font-semibold text-stone-800">{{ $address->recipient_name }} &bull; {{ $address->recipient_phone }}</p>
                                    <p class="text-xs text-stone-600 mt-1">{{ $address->full_address }}</p>
                                </div>
                                <div class="flex items-center gap-3 text-xs pt-2 border-t border-orange-100">
                                    @if(!$address->is_default)
                                        <form action="{{ route('account.addresses.default', $address) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="text-spice-600 font-bold hover:underline">Đặt mặc định</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('account.addresses.destroy', $address) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-chili-600 font-semibold hover:underline">Xóa</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-stone-500 mb-6">Bạn chưa lưu địa chỉ giao hàng nào.</p>
                @endif

                <h3 class="text-sm font-bold text-stone-800 mb-3 pt-4 border-t border-orange-100">Thêm địa chỉ mới</h3>
                <form action="{{ route('account.addresses.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @csrf
                    <input type="text" name="label" placeholder="Nhãn (VD: Nhà riêng, Công ty)" required class="px-3.5 py-2 rounded-xl border border-orange-200 text-sm">
                    <input type="text" name="recipient_name" value="{{ $user->name }}" placeholder="Tên người nhận" required class="px-3.5 py-2 rounded-xl border border-orange-200 text-sm">
                    <input type="text" name="recipient_phone" value="{{ $user->phone }}" placeholder="SĐT người nhận" required class="px-3.5 py-2 rounded-xl border border-orange-200 text-sm">
                    <input type="text" name="address_line" placeholder="Số nhà, tên đường *" required class="px-3.5 py-2 rounded-xl border border-orange-200 text-sm">
                    <input type="text" name="ward" placeholder="Phường / Xã" class="px-3.5 py-2 rounded-xl border border-orange-200 text-sm">
                    <input type="text" name="district" placeholder="Quận / Huyện" class="px-3.5 py-2 rounded-xl border border-orange-200 text-sm">
                    <input type="text" name="city" value="TP. Hồ Chí Minh" placeholder="Tỉnh / Thành phố" required class="px-3.5 py-2 rounded-xl border border-orange-200 text-sm">
                    <label class="flex items-center gap-2 text-sm text-stone-700 px-2">
                        <input type="checkbox" name="is_default" value="1" class="rounded text-spice-600">
                        <span>Đặt làm mặc định</span>
                    </label>
                    <div class="sm:col-span-2">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm">
                            + Lưu địa chỉ
                        </button>
                    </div>
                </form>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-2xl border border-orange-100 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-stone-900">Đơn hàng gần đây</h2>
                    <a href="{{ route('account.orders') }}" class="text-sm font-bold text-spice-600 hover:underline">Xem tất cả &rarr;</a>
                </div>
                @if($recentOrders->isEmpty())
                    <p class="text-sm text-stone-500">Bạn chưa có đơn hàng nào.</p>
                @else
                    <div class="space-y-3">
                        @foreach($recentOrders as $order)
                            <a href="{{ route('orders.show', $order->order_code) }}" class="flex items-center justify-between gap-4 p-4 rounded-2xl border border-orange-100 hover:bg-cream-50 transition">
                                <div>
                                    <p class="font-bold text-stone-900">{{ $order->order_code }}</p>
                                    <p class="text-xs text-stone-500">{{ $order->created_at->format('d/m/Y H:i') }} &bull; {{ $order->payment_method_label }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-extrabold text-chili-600">{{ number_format($order->total_amount, 0, ',', '.') }}đ</p>
                                    <x-order-status-badge :status="$order->status" class="mt-1" />
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
