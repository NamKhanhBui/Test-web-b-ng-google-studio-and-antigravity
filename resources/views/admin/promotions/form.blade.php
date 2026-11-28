@extends('layouts.admin')

@section('title', isset($promotion) ? 'Sửa khuyến mãi' : 'Thêm khuyến mãi')

@section('content')
<div class="p-6 max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.promotions.index') }}" class="text-sm text-gray-500 hover:text-orange-600 flex items-center gap-1 mb-2">
            <i class="fas fa-arrow-left"></i> Danh sách khuyến mãi
        </a>
        <h1 class="text-2xl font-bold text-gray-800">
            {{ isset($promotion) ? 'Sửa mã giảm giá' : 'Thêm mã giảm giá mới' }}
        </h1>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-4 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ isset($promotion) ? route('admin.promotions.update', $promotion->id) : route('admin.promotions.store') }}"
          method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        @csrf
        @if(isset($promotion)) @method('PUT') @endif

        {{-- Code & Name --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mã giảm giá <span class="text-red-500">*</span></label>
                <input type="text" name="code" value="{{ old('code', $promotion->code ?? '') }}"
                    placeholder="VD: SALE20" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 uppercase"
                    oninput="this.value = this.value.toUpperCase()">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tên chương trình <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $promotion->name ?? '') }}"
                    placeholder="VD: Giảm 20% dịp khai trương" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>
        </div>

        {{-- Description --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
            <textarea name="description" rows="2"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('description', $promotion->description ?? '') }}</textarea>
        </div>

        {{-- Discount type & value --}}
        <div class="bg-orange-50 rounded-xl p-4 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Loại giảm giá <span class="text-red-500">*</span></label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="discount_type" value="percent" id="type_percent"
                            {{ old('discount_type', $promotion->discount_type ?? 'percent') === 'percent' ? 'checked' : '' }}
                            class="text-orange-500">
                        <span class="text-sm font-medium">Phần trăm (%)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="discount_type" value="fixed" id="type_fixed"
                            {{ old('discount_type', $promotion->discount_type ?? '') === 'fixed' ? 'checked' : '' }}
                            class="text-orange-500">
                        <span class="text-sm font-medium">Số tiền cố định (đ)</span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Giá trị giảm <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="discount_value" value="{{ old('discount_value', $promotion->discount_value ?? '') }}"
                            min="0" step="0.01" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                        <span id="discount_unit" class="absolute right-3 top-2 text-gray-400 text-sm">%</span>
                    </div>
                </div>
                <div id="max_discount_wrap">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Giảm tối đa (đ)</label>
                    <input type="number" name="max_discount_amount" value="{{ old('max_discount_amount', $promotion->max_discount_amount ?? '') }}"
                        min="0" placeholder="Không giới hạn"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                </div>
            </div>
        </div>

        {{-- Min order & Usage --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Đơn tối thiểu (đ)</label>
                <input type="number" name="min_order_amount" value="{{ old('min_order_amount', $promotion->min_order_amount ?? '') }}"
                    min="0" placeholder="0 = không yêu cầu"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Giới hạn lượt dùng</label>
                <input type="number" name="usage_limit" value="{{ old('usage_limit', $promotion->usage_limit ?? '') }}"
                    min="1" placeholder="Không giới hạn"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lượt/người dùng</label>
                <input type="number" name="per_user_limit" value="{{ old('per_user_limit', $promotion->per_user_limit ?? 1) }}"
                    min="1"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>
        </div>

        {{-- Dates --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ngày bắt đầu</label>
                <input type="datetime-local" name="starts_at"
                    value="{{ old('starts_at', isset($promotion) && $promotion->starts_at ? $promotion->starts_at->format('Y-m-d\TH:i') : '') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ngày kết thúc</label>
                <input type="datetime-local" name="ends_at"
                    value="{{ old('ends_at', isset($promotion) && $promotion->ends_at ? $promotion->ends_at->format('Y-m-d\TH:i') : '') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>
        </div>

        {{-- Is active --}}
        <div class="flex items-center gap-3">
            <input type="checkbox" name="is_active" id="is_active" value="1"
                {{ old('is_active', $promotion->is_active ?? true) ? 'checked' : '' }}
                class="w-4 h-4 text-orange-500 rounded border-gray-300">
            <label for="is_active" class="text-sm font-medium text-gray-700">Kích hoạt mã này</label>
        </div>

        {{-- Submit --}}
        <div class="flex gap-3 pt-2">
            <button type="submit"
                class="flex-1 bg-orange-500 text-white py-2.5 rounded-lg font-semibold text-sm hover:bg-orange-600 transition">
                <i class="fas fa-save mr-2"></i>
                {{ isset($promotion) ? 'Cập nhật khuyến mãi' : 'Tạo mã giảm giá' }}
            </button>
            <a href="{{ route('admin.promotions.index') }}"
               class="px-6 bg-gray-100 text-gray-600 py-2.5 rounded-lg font-semibold text-sm hover:bg-gray-200 transition">
                Hủy
            </a>
        </div>
    </form>
</div>

@push('scripts')
<script>
(function() {
    const percentRadio = document.getElementById('type_percent');
    const fixedRadio   = document.getElementById('type_fixed');
    const maxWrap      = document.getElementById('max_discount_wrap');
    const discountUnit = document.getElementById('discount_unit');

    function updateUI() {
        if (percentRadio.checked) {
            maxWrap.style.display = '';
            discountUnit.textContent = '%';
        } else {
            maxWrap.style.display = 'none';
            discountUnit.textContent = 'đ';
        }
    }

    percentRadio.addEventListener('change', updateUI);
    fixedRadio.addEventListener('change', updateUI);
    updateUI();
})();
</script>
@endpush
@endsection
