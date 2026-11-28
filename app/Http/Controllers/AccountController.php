<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $addresses = $user->addresses()->orderByDesc('is_default')->latest()->get();
        $recentOrders = $user->orders()->latest()->take(5)->get();
        $orderStats = [
            'total' => $user->orders()->count(),
            'active' => $user->orders()->whereIn('status', [
                Order::STATUS_PENDING,
                Order::STATUS_CONFIRMED,
                Order::STATUS_PREPARING,
                Order::STATUS_DELIVERING,
            ])->count(),
            'completed' => $user->orders()->where('status', Order::STATUS_COMPLETED)->count(),
        ];

        return view('account.index', compact('user', 'addresses', 'recentOrders', 'orderStats'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
        ]);

        $user->update($validated);

        return back()->with('success', 'Đã cập nhật thông tin tài khoản.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới tối thiểu 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        $user = Auth::user();
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);
        }

        $user->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', 'Đổi mật khẩu thành công.');
    }

    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_phone' => ['required', 'string', 'max:20'],
            'address_line' => ['required', 'string', 'max:255'],
            'ward' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'is_default' => ['nullable', 'boolean'],
        ], [
            'label.required' => 'Vui lòng nhập nhãn địa chỉ (VD: Nhà riêng).',
            'recipient_name.required' => 'Vui lòng nhập tên người nhận.',
            'recipient_phone.required' => 'Vui lòng nhập số điện thoại.',
            'address_line.required' => 'Vui lòng nhập số nhà, tên đường.',
        ]);

        $user = Auth::user();
        $isDefault = $request->boolean('is_default') || $user->addresses()->count() === 0;

        if ($isDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create(array_merge($validated, [
            'is_default' => $isDefault,
        ]));

        return back()->with('success', 'Đã thêm địa chỉ giao hàng mới.');
    }

    public function setDefaultAddress(UserAddress $address)
    {
        if ((int) $address->user_id !== (int) Auth::id()) {
            abort(403);
        }

        Auth::user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Đã đặt làm địa chỉ mặc định.');
    }

    public function destroyAddress(UserAddress $address)
    {
        if ((int) $address->user_id !== (int) Auth::id()) {
            abort(403);
        }

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = Auth::user()->addresses()->first();
            if ($next) {
                $next->update(['is_default' => true]);
            }
        }

        return back()->with('success', 'Đã xóa địa chỉ.');
    }

    public function orders(Request $request)
    {
        $status = $request->input('status', 'all');

        $query = Auth::user()->orders()->with('items')->latest();
        if ($status !== 'all' && array_key_exists($status, Order::STATUS_LABELS)) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(8)->withQueryString();

        return view('account.orders', compact('orders', 'status'));
    }
}
