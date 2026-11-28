<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Food;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public const FREE_SHIP_THRESHOLD = 150000;
    public const STANDARD_SHIPPING_FEE = 15000;

    protected PromotionService $promotionService;

    public function __construct(PromotionService $promotionService)
    {
        $this->promotionService = $promotionService;
    }

    public function getItems(): Collection
    {
        $query = CartItem::with(['food.category'])->orderBy('id');

        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', session()->getId());
        }

        return $query->get()->filter(fn (CartItem $item) => $item->food && $item->food->is_available)->values();
    }

    public function getTotalQuantity(): int
    {
        return (int) $this->getItems()->sum('quantity');
    }

    public function addItem(
        Food $food,
        int $quantity = 1,
        ?string $selectedSize = null,
        array $selectedToppings = [],
        ?string $note = null
    ): CartItem {
        $quantity = max(1, min(99, $quantity));
        [$normalizedOptions, $extraPrice] = $this->resolveFoodOptions($food, $selectedSize, $selectedToppings);
        $cleanNote = $note ? mb_substr(trim($note), 0, 255) : null;
        $optionsHash = hash('sha256', json_encode([
            'options' => $normalizedOptions,
            'note' => $cleanNote,
        ], JSON_UNESCAPED_UNICODE));

        $ownerMatch = Auth::check()
            ? ['user_id' => Auth::id(), 'session_id' => null]
            : ['user_id' => null, 'session_id' => session()->getId()];

        $existing = CartItem::where($ownerMatch)
            ->where('food_id', $food->id)
            ->where('options_hash', $optionsHash)
            ->first();

        if ($existing) {
            $existing->quantity = min(99, $existing->quantity + $quantity);
            $existing->save();
            return $existing;
        }

        return CartItem::create(array_merge($ownerMatch, [
            'food_id' => $food->id,
            'quantity' => $quantity,
            'selected_options' => $normalizedOptions,
            'options_hash' => $optionsHash,
            'extra_price' => $extraPrice,
            'note' => $cleanNote,
        ]));
    }

    public function ownsItem(CartItem $item): bool
    {
        if (Auth::check()) {
            return (int) $item->user_id === (int) Auth::id();
        }

        return $item->user_id === null && $item->session_id === session()->getId();
    }

    public function updateQuantity(CartItem $item, int $quantity): void
    {
        if (!$this->ownsItem($item)) {
            abort(403);
        }

        if ($quantity <= 0) {
            $item->delete();
            return;
        }

        $item->update(['quantity' => min(99, $quantity)]);
    }

    public function removeItem(CartItem $item): void
    {
        if (!$this->ownsItem($item)) {
            abort(403);
        }

        $item->delete();
    }

    public function clear(): void
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->delete();
        } else {
            CartItem::where('session_id', session()->getId())->delete();
        }

        session()->forget('applied_coupon_code');
    }

    public function mergeGuestCart(string $guestSessionId, int $userId): void
    {
        $guestItems = CartItem::where('session_id', $guestSessionId)
            ->whereNull('user_id')
            ->get();

        foreach ($guestItems as $guestItem) {
            $existing = CartItem::where('user_id', $userId)
                ->where('food_id', $guestItem->food_id)
                ->where('options_hash', $guestItem->options_hash)
                ->first();

            if ($existing) {
                $existing->quantity = min(99, $existing->quantity + $guestItem->quantity);
                $existing->save();
                $guestItem->delete();
            } else {
                $guestItem->update([
                    'user_id' => $userId,
                    'session_id' => null,
                ]);
            }
        }
    }

    public function calculateShippingFee(int $subtotal): int
    {
        if ($subtotal <= 0 || $subtotal >= self::FREE_SHIP_THRESHOLD) {
            return 0;
        }

        return self::STANDARD_SHIPPING_FEE;
    }

    public function getSummary(): array
    {
        $items = $this->getItems();
        $subtotal = (int) $items->sum(fn (CartItem $item) => $item->line_total);
        $shippingFee = $this->calculateShippingFee($subtotal);

        $promotion = null;
        $discountAmount = 0;
        $couponError = null;
        $couponCode = session('applied_coupon_code');

        if ($couponCode && $subtotal > 0) {
            $result = $this->promotionService->validateAndCalculate($couponCode, $subtotal, Auth::id());
            if ($result['valid']) {
                $promotion = $result['promotion'];
                $discountAmount = $result['discount'];
            } else {
                $couponError = $result['message'];
                session()->forget('applied_coupon_code');
            }
        }

        $totalAmount = max(0, $subtotal - $discountAmount + $shippingFee);

        return [
            'items' => $items,
            'item_count' => (int) $items->sum('quantity'),
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'free_ship_threshold' => self::FREE_SHIP_THRESHOLD,
            'remaining_for_free_ship' => max(0, self::FREE_SHIP_THRESHOLD - $subtotal),
            'promotion' => $promotion,
            'discount_amount' => $discountAmount,
            'coupon_error' => $couponError,
            'total_amount' => $totalAmount,
        ];
    }

    /**
     * Validate selected size & toppings against the food's configured options
     * so prices are always computed server-side.
     */
    private function resolveFoodOptions(Food $food, ?string $selectedSize, array $selectedToppings): array
    {
        $options = $food->options ?? [];
        $extraPrice = 0;
        $resolved = [
            'size' => null,
            'toppings' => [],
        ];

        $sizes = collect($options['sizes'] ?? []);
        if ($sizes->isNotEmpty()) {
            $matchedSize = $sizes->firstWhere('name', $selectedSize) ?? $sizes->first();
            if ($matchedSize) {
                $sizePrice = (int) ($matchedSize['price'] ?? 0);
                $resolved['size'] = [
                    'name' => $matchedSize['name'],
                    'price' => $sizePrice,
                ];
                $extraPrice += $sizePrice;
            }
        }

        $toppingsCatalog = collect($options['toppings'] ?? [])->keyBy('name');
        foreach (array_unique($selectedToppings) as $toppingName) {
            if ($toppingsCatalog->has($toppingName)) {
                $topping = $toppingsCatalog->get($toppingName);
                $toppingPrice = (int) ($topping['price'] ?? 0);
                $resolved['toppings'][] = [
                    'name' => $topping['name'],
                    'price' => $toppingPrice,
                ];
                $extraPrice += $toppingPrice;
            }
        }

        return [$resolved, $extraPrice];
    }
}
