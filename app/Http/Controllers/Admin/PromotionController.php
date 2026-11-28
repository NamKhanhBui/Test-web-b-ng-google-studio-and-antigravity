<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::orderByDesc('id')->paginate(12);

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.form', [
            'promotion' => new Promotion([
                'discount_type' => Promotion::TYPE_PERCENT,
                'min_order_amount' => 0,
                'per_user_limit' => 1,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatePromotion($request);

        Promotion::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'min_order_amount' => $validated['min_order_amount'] ?? 0,
            'max_discount_amount' => $validated['max_discount_amount'] ?: null,
            'usage_limit' => $validated['usage_limit'] ?? null,
            'per_user_limit' => $validated['per_user_limit'] ?? 1,
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Đã tạo mã khuyến mãi ' . strtoupper(trim($validated['code'])) . '.');
    }

    public function edit(Promotion $promotion)
    {
        return view('admin.promotions.form', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $validated = $this->validatePromotion($request, $promotion->id);

        $promotion->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'min_order_amount' => $validated['min_order_amount'] ?? 0,
            'max_discount_amount' => $validated['max_discount_amount'] ?: null,
            'usage_limit' => $validated['usage_limit'] ?? null,
            'per_user_limit' => $validated['per_user_limit'] ?? 1,
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.promotions.index')
            ->with('success', "Đã cập nhật mã {$promotion->code}.");
    }

    public function destroy(Promotion $promotion)
    {
        $code = $promotion->code;
        $promotion->delete();

        return redirect()->route('admin.promotions.index')
            ->with('success', "Đã xóa mã khuyến mãi {$code}.");
    }

    private function validatePromotion(Request $request, ?int $ignoreId = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $maxValueRule = $request->input('discount_type') === Promotion::TYPE_PERCENT ? ['max:100'] : [];

        return $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:promotions,code,' . ($ignoreId ?? 'NULL') . ',id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'discount_type' => ['required', 'in:percent,fixed'],
            'discount_value' => array_merge(['required', 'integer', 'min:1'], $maxValueRule),
            'min_order_amount' => ['nullable', 'integer', 'min:0'],
            'max_discount_amount' => ['nullable', 'integer', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'per_user_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ], [
            'code.required' => 'Vui lòng nhập mã khuyến mãi.',
            'code.unique' => 'Mã khuyến mãi này đã tồn tại.',
            'name.required' => 'Vui lòng nhập tên chương trình.',
            'discount_value.required' => 'Vui lòng nhập giá trị giảm.',
            'discount_value.max' => 'Giảm theo phần trăm tối đa 100%.',
            'ends_at.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
        ]);
    }
}
