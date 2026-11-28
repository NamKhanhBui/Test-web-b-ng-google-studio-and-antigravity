<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', User::ROLE_CUSTOMER)
            ->withCount('orders')
            ->withSum([
                'orders as total_spent' => fn ($q) => $q->where('status', '!=', Order::STATUS_CANCELLED),
            ], 'total_amount')
            ->latest();

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->input('status') === 'locked') {
                $query->where('is_active', false);
            }
        }

        $customers = $query->paginate(12)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        if ($customer->isAdmin()) {
            return redirect()->route('admin.customers.index')->with('error', 'Không xem tài khoản Admin tại mục khách hàng.');
        }

        $customer->load('addresses');
        $orders = $customer->orders()->with('items')->latest()->paginate(10);
        $totalSpent = $customer->orders()
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_amount');

        return view('admin.customers.show', compact('customer', 'orders', 'totalSpent'));
    }

    public function toggleStatus(User $customer)
    {
        if ($customer->isAdmin() || (int) $customer->id === (int) auth()->id()) {
            return back()->with('error', 'Không thể khóa tài khoản quản trị viên.');
        }

        $customer->update(['is_active' => !$customer->is_active]);
        $statusText = $customer->is_active ? 'mở khóa' : 'khóa';

        return back()->with('success', "Đã {$statusText} tài khoản khách hàng \"{$customer->name}\".");
    }
}
