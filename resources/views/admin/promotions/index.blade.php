@extends('layouts.admin')

@section('title', 'Quản lý khuyến mãi')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Quản lý khuyến mãi</h1>
            <p class="text-gray-500 text-sm mt-1">Tổng cộng {{ $promotions->total() }} mã giảm giá</p>
        </div>
        <a href="{{ route('admin.promotions.create') }}"
           class="bg-orange-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-orange-600 transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Thêm mã mới
        </a>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 mb-4 text-sm flex items-center gap-2">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Mã / Tên</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Loại giảm</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Giá trị</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Đơn tối thiểu</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Lượt dùng</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Hiệu lực</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Trạng thái</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($promotions as $promo)
                    @php
                        $now = now();
                        $isExpired = $promo->ends_at && $promo->ends_at->isPast();
                        $isNotStarted = $promo->starts_at && $promo->starts_at->isFuture();
                        $isLimitReached = $promo->usage_limit && $promo->used_count >= $promo->usage_limit;
                    @endphp
                    <tr class="hover:bg-orange-50/30 transition">
                        <td class="px-4 py-3">
                            <div class="font-mono font-bold text-orange-600 text-sm">{{ $promo->code }}</div>
                            <div class="text-gray-500 text-xs">{{ $promo->name }}</div>
                        </td>
                        <td class="px-4 py-3">
                            @if($promo->discount_type === 'percent')
                                <span class="inline-block px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">Phần trăm</span>
                            @else
                                <span class="inline-block px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full text-xs font-medium">Số tiền</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-semibold text-gray-800">
                            @if($promo->discount_type === 'percent')
                                {{ $promo->discount_value }}%
                                @if($promo->max_discount_amount)
                                <div class="text-xs text-gray-400">Tối đa {{ number_format($promo->max_discount_amount) }}đ</div>
                                @endif
                            @else
                                {{ number_format($promo->discount_value) }}đ
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            {{ $promo->min_order_amount ? number_format($promo->min_order_amount).'đ' : '—' }}
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            {{ $promo->used_count }}
                            @if($promo->usage_limit)/ {{ $promo->usage_limit }}@endif
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500">
                            @if($promo->starts_at)
                            <div>Từ: {{ $promo->starts_at->format('d/m/Y') }}</div>
                            @endif
                            @if($promo->ends_at)
                            <div class="{{ $isExpired ? 'text-red-500' : '' }}">Đến: {{ $promo->ends_at->format('d/m/Y') }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if(!$promo->is_active)
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-500">Tắt</span>
                            @elseif($isExpired)
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs bg-red-100 text-red-600">Hết hạn</span>
                            @elseif($isNotStarted)
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs bg-yellow-100 text-yellow-700">Chưa bắt đầu</span>
                            @elseif($isLimitReached)
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs bg-orange-100 text-orange-700">Hết lượt</span>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs bg-green-100 text-green-700">Đang hoạt động</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.promotions.edit', $promo->id) }}"
                                   class="inline-flex items-center gap-1 text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-2.5 py-1.5 rounded-lg font-medium transition">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.promotions.destroy', $promo->id) }}" method="POST"
                                      onsubmit="return confirm('Xóa mã giảm giá {{ $promo->code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center gap-1 text-xs bg-red-100 text-red-700 hover:bg-red-200 px-2.5 py-1.5 rounded-lg font-medium transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-gray-400">
                            <i class="fas fa-tag text-4xl mb-3 block"></i>
                            Chưa có mã giảm giá nào
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($promotions->hasPages())
        <div class="px-4 py-4 border-t border-gray-100">
            {{ $promotions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
