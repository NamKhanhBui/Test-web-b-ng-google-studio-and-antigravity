<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Food;
use App\Models\Promotion;
use App\Services\CartService;
use App\Services\PromotionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(CartService $cartService)
    {
        $summary = $cartService->getSummary();

        $availablePromotions = Promotion::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->orderBy('min_order_amount')
            ->get();

        return view('cart.index', compact('summary', 'availablePromotions'));
    }

    public function add(Request $request, CartService $cartService)
    {
        $validated = $request->validate([
            'food_id' => ['required', 'integer', 'exists:foods,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'size' => ['nullable', 'string', 'max:100'],
            'toppings' => ['nullable', 'array'],
            'toppings.*' => ['string', 'max:100'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $food = Food::findOrFail($validated['food_id']);
        if (!$food->is_available) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Món ăn hiện đang tạm hết.'], 422);
            }
            return back()->with('error', 'Món ăn hiện đang tạm hết.');
        }

        $cartService->addItem(
            $food,
            (int) ($validated['quantity'] ?? 1),
            $validated['size'] ?? null,
            $validated['toppings'] ?? [],
            $validated['note'] ?? null
        );

        $totalQty = $cartService->getTotalQuantity();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Đã thêm {$food->name} vào giỏ hàng.",
                'cart_count' => $totalQty,
            ]);
        }

        return back()->with('success', "Đã thêm \"{$food->name}\" vào giỏ hàng!");
    }

    public function update(Request $request, CartItem $cartItem, CartService $cartService)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cartService->updateQuantity($cartItem, (int) $validated['quantity']);

        if ($request->expectsJson()) {
            return response()->json($cartService->getSummary());
        }

        return redirect()->route('cart.index')->with('success', 'Đã cập nhật giỏ hàng.');
    }

    public function destroy(Request $request, CartItem $cartItem, CartService $cartService)
    {
        $cartService->removeItem($cartItem);

        if ($request->expectsJson()) {
            return response()->json($cartService->getSummary());
        }

        return redirect()->route('cart.index')->with('success', 'Đã xóa món khỏi giỏ hàng.');
    }

    public function applyCoupon(Request $request, CartService $cartService, PromotionService $promotionService)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ], [
            'code.required' => 'Vui lòng nhập mã giảm giá.',
        ]);

        $summary = $cartService->getSummary();
        if ($summary['subtotal'] <= 0) {
            return back()->with('error', 'Giỏ hàng đang trống.');
        }

        $result = $promotionService->validateAndCalculate(
            $request->input('code'),
            $summary['subtotal'],
            Auth::id()
        );

        if (!$result['valid']) {
            return back()->with('error', $result['message']);
        }

        session(['applied_coupon_code' => $result['promotion']->code]);

        return back()->with('success', $result['message']);
    }

    public function removeCoupon()
    {
        session()->forget('applied_coupon_code');

        return back()->with('success', 'Đã gỡ mã giảm giá.');
    }
}
