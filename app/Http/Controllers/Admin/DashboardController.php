<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', Order::STATUS_PENDING)->count();
        $totalRevenue = (int) Order::where('status', '!=', Order::STATUS_CANCELLED)
            ->where(function ($query) {
                $query->where('payment_status', Order::PAYMENT_PAID)
                    ->orWhere('status', Order::STATUS_COMPLETED);
            })
            ->sum('total_amount');

        $totalCustomers = User::where('role', User::ROLE_CUSTOMER)->count();
        $totalFoods = Food::count();
        $availableFoods = Food::where('is_available', true)->count();

        // Revenue over last 7 days
        $startDate = now()->subDays(6)->startOfDay();
        $dailyRows = Order::select(
            DB::raw('DATE(created_at) as day'),
            DB::raw('SUM(total_amount) as revenue'),
            DB::raw('COUNT(*) as orders_count')
        )
            ->where('created_at', '>=', $startDate)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->groupBy('day')
            ->get()
            ->keyBy('day');

        $chartLabels = [];
        $chartRevenue = [];
        $chartOrders = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->format('Y-m-d');
            $chartLabels[] = $date->format('d/m');
            $chartRevenue[] = (int) ($dailyRows[$key]->revenue ?? 0);
            $chartOrders[] = (int) ($dailyRows[$key]->orders_count ?? 0);
        }

        $statusCounts = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentOrders = Order::with('user')
            ->latest()
            ->take(8)
            ->get();

        $topFoods = Food::with('category')
            ->orderByDesc('sold_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'totalCustomers',
            'totalFoods',
            'availableFoods',
            'chartLabels',
            'chartRevenue',
            'chartOrders',
            'statusCounts',
            'recentOrders',
            'topFoods'
        ));
    }
}
