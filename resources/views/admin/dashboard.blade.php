@extends('layouts.admin')

@section('title', 'Dashboard — Bếp Việt Admin')
@section('page_title', 'Dashboard')

@section('content')
<!-- Stats cards -->
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
    @php
        $stats = [
            ['label' => 'Tổng đơn hàng', 'value' => number_format($totalOrders), 'icon' => '🧾', 'color' => 'text-indigo-600', 'bg' => 'bg-indigo-50'],
            ['label' => 'Chờ xử lý', 'value' => number_format($pendingOrders), 'icon' => '⏳', 'color' => 'text-amber-600', 'bg' => 'bg-amber-50', 'link' => route('admin.orders.index', ['status' => 'pending'])],
            ['label' => 'Doanh thu', 'value' => number_format($totalRevenue, 0, ',', '.') . 'đ', 'icon' => '💰', 'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50'],
            ['label' => 'Khách hàng', 'value' => number_format($totalCustomers), 'icon' => '👥', 'color' => 'text-sky-600', 'bg' => 'bg-sky-50', 'link' => route('admin.customers.index')],
            ['label' => 'Món ăn', 'value' => number_format($totalFoods), 'icon' => '🍜', 'color' => 'text-spice-600', 'bg' => 'bg-orange-50', 'link' => route('admin.foods.index')],
            ['label' => 'Còn hàng', 'value' => number_format($availableFoods), 'icon' => '✅', 'color' => 'text-teal-600', 'bg' => 'bg-teal-50'],
        ];
    @endphp

    @foreach($stats as $stat)
        <div class="{{ isset($stat['link']) ? 'hover:shadow-md hover:-translate-y-0.5 cursor-pointer' : '' }} bg-white rounded-2xl border border-stone-200 p-4 shadow-sm transition">
            @if(isset($stat['link']))<a href="{{ $stat['link'] }}" class="block">@endif
            <div class="{{ $stat['bg'] }} w-9 h-9 rounded-xl flex items-center justify-center text-lg mb-2">{{ $stat['icon'] }}</div>
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">{{ $stat['label'] }}</p>
            <p class="text-xl sm:text-2xl font-extrabold {{ $stat['color'] }} mt-0.5">{{ $stat['value'] }}</p>
            @if(isset($stat['link']))</a>@endif
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 mb-6">
    <!-- Revenue Chart -->
    <div class="xl:col-span-8 bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-extrabold text-stone-900">Doanh thu 7 ngày gần nhất</h2>
            <span class="text-xs font-semibold text-stone-500">Không tính đơn hủy</span>
        </div>

        <canvas id="revenueChart" height="200"></canvas>
    </div>

    <!-- Order Status Breakdown -->
    <div class="xl:col-span-4 bg-white rounded-2xl border border-stone-200 p-5 shadow-sm flex flex-col">
        <h2 class="font-extrabold text-stone-900 mb-4">Phân bổ trạng thái đơn</h2>
        @php
            $statusColors = [
                'pending' => 'bg-amber-500',
                'confirmed' => 'bg-sky-500',
                'preparing' => 'bg-orange-500',
                'delivering' => 'bg-indigo-500',
                'completed' => 'bg-emerald-500',
                'cancelled' => 'bg-red-400',
            ];
        @endphp

        <div class="space-y-2.5 flex-1">
            @foreach(\App\Models\Order::STATUS_LABELS as $key => $label)
                @php
                    $count = (int) ($statusCounts[$key] ?? 0);
                    $pct = $totalOrders > 0 ? min(100, round($count / $totalOrders * 100)) : 0;
                @endphp
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="font-semibold text-stone-700">{{ $label }}</span>
                        <span class="font-bold text-stone-900">{{ $count }}</span>
                    </div>
                    <div class="h-1.5 bg-stone-100 rounded-full overflow-hidden">
                        <div class="{{ $statusColors[$key] ?? 'bg-stone-400' }} h-full rounded-full transition-all" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <a href="{{ route('admin.orders.index') }}" class="mt-5 block text-center text-xs font-bold text-spice-600 hover:underline">
            Xem tất cả đơn hàng &rarr;
        </a>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- Recent Orders -->
    <div class="xl:col-span-8 bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-extrabold text-stone-900">Đơn hàng mới nhất</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-spice-600 hover:underline">Xem tất cả &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100">
                        <th class="text-left pb-2 font-bold text-stone-500 text-xs uppercase">Mã đơn</th>
                        <th class="text-left pb-2 font-bold text-stone-500 text-xs uppercase">Khách hàng</th>
                        <th class="text-left pb-2 font-bold text-stone-500 text-xs uppercase hidden sm:table-cell">Giờ đặt</th>
                        <th class="text-right pb-2 font-bold text-stone-500 text-xs uppercase">Tổng tiền</th>
                        <th class="text-center pb-2 font-bold text-stone-500 text-xs uppercase">Trạng thái</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($recentOrders as $order)
                        <tr class="hover:bg-stone-50 transition">
                            <td class="py-3 font-mono text-xs font-bold text-stone-900">
                                <a href="{{ route('admin.orders.show', $order->order_code) }}" class="text-spice-700 hover:underline">{{ $order->order_code }}</a>
                            </td>
                            <td class="py-3 text-stone-700 max-w-[120px] truncate">{{ $order->customer_name }}</td>
                            <td class="py-3 text-stone-500 text-xs hidden sm:table-cell">{{ $order->created_at->format('H:i d/m') }}</td>
                            <td class="py-3 text-right font-extrabold text-chili-600">{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
                            <td class="py-3 text-center"><x-order-status-badge :status="$order->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Foods -->
    <div class="xl:col-span-4 bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-extrabold text-stone-900">Top 5 món bán chạy</h2>
            <a href="{{ route('admin.foods.index') }}" class="text-xs font-bold text-spice-600 hover:underline">Quản lý &rarr;</a>
        </div>
        <div class="space-y-3">
            @foreach($topFoods as $i => $food)
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg {{ $i < 3 ? 'bg-gradient-to-br from-spice-500 to-chili-600 text-white' : 'bg-stone-100 text-stone-500' }} flex items-center justify-center text-xs font-extrabold shrink-0">{{ $i + 1 }}</span>
                        <div class="min-w-0">
                            <p class="font-bold text-stone-900 text-xs truncate">{{ $food->name }}</p>
                            <p class="text-[11px] text-stone-500">{{ $food->category?->name }}</p>
                        </div>
                    </div>
                    <span class="text-xs font-extrabold text-spice-600 shrink-0">{{ number_format($food->sold_count) }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const labels = @json($chartLabels);
const revenues = @json($chartRevenue);
const orderCounts = @json($chartOrders);

const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Doanh thu (đ)',
                data: revenues,
                backgroundColor: 'rgba(234, 88, 12, 0.85)',
                borderRadius: 8,
                borderSkipped: false,
                yAxisID: 'y',
            },
            {
                label: 'Số đơn',
                data: orderCounts,
                type: 'line',
                borderColor: 'rgba(220, 38, 38, 0.8)',
                backgroundColor: 'rgba(220, 38, 38, 0.1)',
                borderWidth: 2.5,
                pointBackgroundColor: 'white',
                pointBorderColor: '#dc2626',
                pointBorderWidth: 2,
                pointRadius: 5,
                tension: 0.4,
                fill: true,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'top', labels: { font: { family: '"Be Vietnam Pro"', weight: '600' }, boxWidth: 14 } },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        if (ctx.datasetIndex === 0) {
                            return ' Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(ctx.raw) + 'đ';
                        }
                        return ' Số đơn: ' + ctx.raw;
                    }
                }
            }
        },
        scales: {
            y: {
                position: 'left',
                beginAtZero: true,
                ticks: {
                    callback: v => new Intl.NumberFormat('vi-VN', { notation: 'compact', compactDisplay: 'short' }).format(v) + 'đ',
                    font: { family: '"Be Vietnam Pro"', size: 11 }
                },
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            y1: {
                position: 'right',
                beginAtZero: true,
                ticks: { font: { family: '"Be Vietnam Pro"', size: 11 } },
                grid: { drawOnChartArea: false }
            },
            x: { ticks: { font: { family: '"Be Vietnam Pro"', size: 12, weight: '600' } } }
        }
    }
});
</script>
@endpush
