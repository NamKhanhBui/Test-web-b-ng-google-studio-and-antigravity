@extends('layouts.admin')

@section('title', ($food->exists ? 'Sửa món: ' . $food->name : 'Thêm món mới') . ' — Admin')
@section('page_title', $food->exists ? 'Sửa món ăn' : 'Thêm món ăn mới')

@section('content')
@php
    $isEdit = $food->exists;
    $formAction = $isEdit ? route('admin.foods.update', $food) : route('admin.foods.store');
    $existingSizes = $food->options['sizes'] ?? [];
    $existingToppings = $food->options['toppings'] ?? [];
@endphp

<div class="max-w-4xl">
    <div class="mb-5">
        <a href="{{ route('admin.foods.index') }}" class="text-sm font-semibold text-spice-600 hover:underline">&larr; Quay lại danh sách</a>
    </div>

    <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Info -->
            <div class="lg:col-span-2 space-y-5">
                <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm space-y-4">
                    <h3 class="font-bold text-stone-900">Thông tin cơ bản</h3>

                    <div>
                        <label class="block text-xs font-bold text-stone-600 mb-1.5">Tên món ăn *</label>
                        <input type="text" name="name" value="{{ old('name', $food->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-600 mb-1.5">Danh mục *</label>
                            <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $food->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-600 mb-1.5">Thời gian chuẩn bị (phút)</label>
                            <input type="number" name="prep_time_minutes" value="{{ old('prep_time_minutes', $food->prep_time_minutes) }}" min="1" max="180" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-600 mb-1.5">Mô tả món ăn</label>
                        <textarea name="description" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none resize-none">{{ old('description', $food->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-600 mb-1.5">Giá bán (đ) *</label>
                            <input type="number" name="price" id="price_input" value="{{ old('price', $food->price) }}" required min="1000" step="500" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-600 mb-1.5">Giá KM (đ)</label>
                            <input type="number" name="sale_price" id="sale_price_input" value="{{ old('sale_price', $food->sale_price) }}" min="0" step="500" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-600 mb-1.5">Calo (kcal)</label>
                            <input type="number" name="calories" value="{{ old('calories', $food->calories) }}" min="0" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-sm focus:ring-2 focus:ring-spice-500 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- Size & Toppings -->
                <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-sm space-y-4">
                    <h3 class="font-bold text-stone-900">Tùy chọn Size &amp; Topping</h3>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold text-stone-600">Size (kích cỡ phần ăn)</label>
                            <button type="button" onclick="addRow('sizes')" class="text-xs font-bold text-spice-600 hover:underline">+ Thêm size</button>
                        </div>
                        <div id="sizes-container" class="space-y-2">
                            @forelse($existingSizes as $size)
                                <div class="size-row flex items-center gap-2">
                                    <input type="text" name="size_names[]" value="{{ $size['name'] }}" placeholder="VD: Tô thường" class="flex-1 px-3 py-2 rounded-lg border border-stone-200 text-sm">
                                    <input type="number" name="size_prices[]" value="{{ $size['price'] }}" placeholder="Thêm giá (đ)" min="0" step="500" class="w-32 px-3 py-2 rounded-lg border border-stone-200 text-sm">
                                    <button type="button" onclick="this.closest('.size-row').remove()" class="p-2 rounded-lg text-chili-600 hover:bg-red-50 font-bold text-lg leading-none">&times;</button>
                                </div>
                            @empty
                                <p class="text-xs text-stone-400 italic">Chưa có size. Nhấn "+ Thêm size" để bắt đầu.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="border-t border-stone-100 pt-4">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold text-stone-600">Topping (thêm vào món)</label>
                            <button type="button" onclick="addRow('toppings')" class="text-xs font-bold text-spice-600 hover:underline">+ Thêm topping</button>
                        </div>
                        <div id="toppings-container" class="space-y-2">
                            @forelse($existingToppings as $topping)
                                <div class="topping-row flex items-center gap-2">
                                    <input type="text" name="topping_names[]" value="{{ $topping['name'] }}" placeholder="VD: Trứng ốp la" class="flex-1 px-3 py-2 rounded-lg border border-stone-200 text-sm">
                                    <input type="number" name="topping_prices[]" value="{{ $topping['price'] }}" placeholder="Thêm giá (đ)" min="0" step="500" class="w-32 px-3 py-2 rounded-lg border border-stone-200 text-sm">
                                    <button type="button" onclick="this.closest('.topping-row').remove()" class="p-2 rounded-lg text-chili-600 hover:bg-red-50 font-bold text-lg leading-none">&times;</button>
                                </div>
                            @empty
                                <p class="text-xs text-stone-400 italic">Chưa có topping.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar: Image + Settings -->
            <div class="space-y-5">
                <!-- Image Upload -->
                <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm space-y-3">
                    <h3 class="font-bold text-stone-900">Hình ảnh món ăn</h3>

                    @if($isEdit && $food->image)
                        <div class="rounded-xl overflow-hidden">
                            <x-food-visual :food="$food" class="h-40 w-full" />
                        </div>
                        <label class="flex items-center gap-2 text-sm text-stone-600 cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="rounded text-chili-600">
                            <span class="text-chili-600 font-semibold">Xóa hình hiện tại</span>
                        </label>
                    @endif

                    <div>
                        <label class="block text-xs font-bold text-stone-600 mb-1.5">{{ $isEdit ? 'Thay bằng hình mới' : 'Chọn hình ảnh' }}</label>
                        <div class="relative border-2 border-dashed border-stone-300 rounded-xl p-5 text-center hover:border-spice-500 transition" id="image-drop-zone">
                            <input type="file" name="image" id="image_input" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewImage(event)">
                            <div id="image-placeholder">
                                <p class="text-3xl mb-1">📷</p>
                                <p class="text-xs font-semibold text-stone-500">JPG, PNG, WebP — tối đa 3MB</p>
                                <p class="text-xs text-stone-400">Nhấn hoặc kéo thả hình vào đây</p>
                            </div>
                            <img id="image-preview" class="hidden w-full rounded-lg mt-2 max-h-40 object-cover" alt="Preview">
                        </div>
                    </div>
                </div>

                <!-- Settings -->
                <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm space-y-3">
                    <h3 class="font-bold text-stone-900">Cài đặt hiển thị</h3>

                    <label class="flex items-center justify-between gap-2 cursor-pointer">
                        <span class="text-sm font-semibold text-stone-700">Còn hàng (đang bán)</span>
                        <input type="hidden" name="is_available" value="0">
                        <input type="checkbox" name="is_available" value="1" {{ old('is_available', $food->is_available) ? 'checked' : '' }} class="w-5 h-5 rounded text-spice-600 focus:ring-spice-500">
                    </label>

                    <label class="flex items-center justify-between gap-2 cursor-pointer">
                        <span class="text-sm font-semibold text-stone-700">Món nổi bật (Featured)</span>
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $food->is_featured) ? 'checked' : '' }} class="w-5 h-5 rounded text-spice-600 focus:ring-spice-500">
                    </label>

                    <div>
                        <label class="block text-xs font-bold text-stone-600 mb-1.5">Thứ tự hiển thị</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $food->sort_order ?? 0) }}" min="0" class="w-full px-3.5 py-2 rounded-xl border border-stone-200 text-sm">
                    </div>
                </div>

                <!-- Save Button -->
                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-extrabold shadow-md hover:opacity-95 transition">
                    {{ $isEdit ? 'Lưu thay đổi' : 'Thêm món ăn mới' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function addRow(type) {
    const container = document.getElementById(type + '-container');
    const row = document.createElement('div');
    const cls = type === 'sizes' ? 'size-row' : 'topping-row';
    const nameField = type === 'sizes' ? 'size_names[]' : 'topping_names[]';
    const priceField = type === 'sizes' ? 'size_prices[]' : 'topping_prices[]';
    const ph = type === 'sizes' ? 'VD: Tô thường' : 'VD: Trứng ốp la';
    row.className = cls + ' flex items-center gap-2';
    row.innerHTML = `
        <input type="text" name="${nameField}" placeholder="${ph}" class="flex-1 px-3 py-2 rounded-lg border border-stone-200 text-sm">
        <input type="number" name="${priceField}" placeholder="Thêm giá (đ)" min="0" step="500" class="w-32 px-3 py-2 rounded-lg border border-stone-200 text-sm">
        <button type="button" onclick="this.closest('.${cls}').remove()" class="p-2 rounded-lg text-red-500 hover:bg-red-50 font-bold text-lg leading-none">&times;</button>
    `;
    // Remove empty-state <p> if present
    container.querySelectorAll('p').forEach(p => p.remove());
    container.appendChild(row);
}

function previewImage(event) {
    const preview = document.getElementById('image-preview');
    const placeholder = document.getElementById('image-placeholder');
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endpush
