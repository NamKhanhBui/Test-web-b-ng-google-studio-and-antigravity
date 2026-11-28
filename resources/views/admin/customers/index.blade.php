@extends('layouts.admin')

@section('title', 'Quản lý khách hàng')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Quản lý khách hàng</h1>
        <p class="text-gray-500 text-sm mt-1">Tổng cộng {{ $customers->total() }} khách hàng</p>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.customers.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Tìm kiếm</label>
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Tên, email, SĐT..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Trạng thái</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    <option value="">-- Tất cả --</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Đang hoạt động</option>
                    <option value="locked" {{ request('status') === 'locked' ? 'selected' : '' }}>Đã khóa</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-orange-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-orange-600 transition">
                    <i class="fas fa-search mr-1"></i> Lọc
                </button>
                <a href="{{ route('admin.customers.index') }}" class="bg-gray-100 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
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
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">#</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Khách hàng</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Liên hệ</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Đơn hàng</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Chi tiêu</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Ngày đăng ký</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Trạng thái</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($customers as $customer)
                    <tr class="hover:bg-orange-50/30 transition">
                        <td class="px-4 py-3 text-gray-400 text-xs">{{ $customer->id }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold text-sm flex-shrink-0">
                                    {{ mb_substr($customer->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-medium text-gray-800">{{ $customer->name }}</div>
                                    <div class="text-xs text-gray-400">{{ $customer->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $customer->phone ?? '—' }}</td>
                        <td class="px-4 py-3 text-center font-semibold text-gray-700">{{ $customer->orders_count }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-700">
                            {{ number_format($customer->total_spent ?? 0) }}đ
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500">{{ $customer->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($customer->is_active)
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Hoạt động</span>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Đã khóa</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.customers.show', $customer->id) }}"
                                   class="inline-flex items-center gap-1 text-xs bg-orange-100 text-orange-700 hover:bg-orange-200 px-2.5 py-1.5 rounded-lg font-medium transition">
                                    <i class="fas fa-eye"></i> Xem
                                </a>
                                <form action="{{ route('admin.customers.toggle-status', $customer->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="inline-flex items-center gap-1 text-xs px-2.5 py-1.5 rounded-lg font-medium transition
                                        {{ $customer->is_active ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                        <i class="fas {{ $customer->is_active ? 'fa-lock' : 'fa-unlock' }}"></i>
                                        {{ $customer->is_active ? 'Khóa' : 'Mở' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-gray-400">
                            <i class="fas fa-users text-4xl mb-3 block"></i>
                            Không có khách hàng nào
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
        <div class="px-4 py-4 border-t border-gray-100">
            {{ $customers->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
