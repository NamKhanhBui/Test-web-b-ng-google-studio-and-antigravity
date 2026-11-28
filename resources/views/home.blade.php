@extends('layouts.app')

@section('title', 'Trang chủ — Bếp Việt Express')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-cream-100 via-orange-50 to-red-50 border-b border-orange-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-orange-200 shadow-sm text-xs font-bold text-chili-600">
                    <span class="w-2 h-2 rounded-full bg-chili-600 animate-ping"></span>
                    GIAO NHANH 30 PHÚT &bull; NÓNG HỔI TẬN CỬA
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-stone-900 leading-tight">
                    Hương vị <span class="text-transparent bg-clip-text bg-gradient-to-r from-spice-600 to-chili-600">Ẩm thực Việt</span><br>
                    trọn vẹn từng bữa ăn
                </h1>

                <p class="text-stone-600 text-base sm:text-lg max-w-xl leading-relaxed">
                    Từ Cơm Tấm sườn nướng, Phở bò ninh 12 giờ, Bún bò Huế đậm đà đến Bánh mì giòn rụm và Trà đào mát lạnh — đặt ngay chỉ trong vài giây.
                </p>

                <!-- Quick Search Bar -->
                <form action="{{ route('menu.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 max-w-xl">
                    <div class="relative flex-1">
                        <input
                            type="text"
                            name="q"
                            placeholder="Bạn muốn ăn gì hôm nay? (VD: Cơm tấm, Phở bò...)"
                            class="w-full pl-5 pr-4 py-3.5 rounded-2xl bg-white border border-orange-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-spice-500 text-sm"
                        >
                    </div>
                    <button type="submit" class="px-7 py-3.5 rounded-2xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm shadow-lg shadow-orange-200 hover:opacity-95 transition shrink-0">
                        Tìm món ngay
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-6 pt-2 text-xs sm:text-sm text-stone-600 font-medium">
                    <span class="flex items-center gap-1.5"><strong class="text-spice-600 text-base">20+</strong> Món Việt chuẩn vị</span>
                    <span class="flex items-center gap-1.5"><strong class="text-spice-600 text-base">6</strong> Bước theo dõi trực quan</span>
                    <span class="flex items-center gap-1.5"><strong class="text-spice-600 text-base">0đ</strong> Freeship đơn từ 150K</span>
                </div>
            </div>

            <!-- Hero Highlight Card -->
            <div class="lg:col-span-5">
                <div class="relative bg-white rounded-3xl p-5 border border-orange-100 shadow-2xl shadow-orange-200/50">
                    <div class="rounded-2xl bg-gradient-to-br from-spice-600 via-chili-600 to-amber-500 p-6 text-white">
                        <p class="text-xs uppercase tracking-wider font-bold text-amber-100">Ưu đãi hôm nay</p>
                        <h2 class="text-2xl font-extrabold mt-1">Giảm đến 50.000đ</h2>
                        <p class="text-sm text-orange-50 mt-1">Áp dụng mã khuyến mãi trực tiếp tại giỏ hàng</p>
                        <div class="mt-4 grid grid-cols-2 gap-2.5 text-xs">
                            <div class="bg-white/15 backdrop-blur rounded-xl p-3">
                                <p class="font-extrabold text-amber-200 text-sm">CHAO20</p>
                                <p class="text-white/90 mt-0.5">Giảm 20% đơn từ 80K</p>
                            </div>
                            <div class="bg-white/15 backdrop-blur rounded-xl p-3">
                                <p class="font-extrabold text-amber-200 text-sm">FREESHIP15</p>
                                <p class="text-white/90 mt-0.5">Giảm 15K đơn từ 50K</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center justify-between px-2">
                        <div class="text-xs text-stone-500">
                            <span class="font-bold text-stone-800 block text-sm">Thanh toán linh hoạt</span>
                            COD &bull; VNPay &bull; MoMo Sandbox
                        </div>
                        <a href="{{ route('menu.index') }}" class="px-4 py-2 rounded-xl bg-cream-100 hover:bg-orange-100 text-spice-700 font-bold text-xs transition">
                            Khám phá thực đơn &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5 Categories -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-end justify-between mb-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-spice-600">Khám phá hương vị</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">Danh mục món ăn</h2>
        </div>
        <a href="{{ route('menu.index') }}" class="text-sm font-bold text-spice-600 hover:underline">Xem tất cả &rarr;</a>
    </div>

    @php
        $catIcons = ['com' => '🍚', 'pho' => '🍜', 'bun' => '🥢', 'do-an-nhanh' => '🥖', 'do-uong' => '🧋'];
    @endphp

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        @foreach($categories as $category)
            <a href="{{ route('menu.index', ['category' => $category->slug]) }}" class="group bg-white rounded-2xl border border-orange-100 p-5 text-center shadow-sm hover:shadow-lg hover:border-spice-400 hover:-translate-y-1 transition">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-cream-100 to-orange-100 flex items-center justify-center text-3xl group-hover:scale-110 transition">
                    {{ $catIcons[$category->slug] ?? '🍽️' }}
                </div>
                <h3 class="mt-3 font-bold text-stone-900 group-hover:text-spice-600 transition">{{ $category->name }}</h3>
                <p class="text-xs text-stone-500 mt-0.5">{{ $category->foods_count }} món sẵn sàng</p>
            </a>
        @endforeach
    </div>
</section>

<!-- Promotions Banner -->
@if($promotions->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">
    <div class="bg-gradient-to-r from-amber-50 via-cream-100 to-orange-50 rounded-3xl border border-orange-200 p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-stone-900">🎁 Mã khuyến mãi đang áp dụng</h2>
                <p class="text-sm text-stone-600">Sao chép mã và nhập tại trang Giỏ hàng để được giảm giá ngay</p>
            </div>
            <a href="{{ route('cart.index') }}" class="text-sm font-bold text-chili-600 hover:underline">Đến giỏ hàng &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($promotions as $promo)
                <div class="bg-white rounded-2xl border border-dashed border-spice-400 p-4 flex items-center justify-between gap-3 shadow-sm">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-lg bg-red-50 text-chili-600 font-extrabold text-xs tracking-wider">{{ $promo->code }}</span>
                        <h3 class="font-bold text-stone-900 text-sm mt-1.5">{{ $promo->name }}</h3>
                        <p class="text-xs text-stone-500 mt-0.5">{{ $promo->description }}</p>
                    </div>
                    <button type="button" onclick="navigator.clipboard?.writeText('{{ $promo->code }}'); this.innerText='Đã chép!'; setTimeout(() => this.innerText='Sao chép', 1500);" class="shrink-0 px-3 py-1.5 rounded-xl bg-cream-100 hover:bg-spice-600 hover:text-white text-spice-700 text-xs font-bold transition">
                        Sao chép
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Foods -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-end justify-between mb-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-chili-600">Đầu bếp gợi ý</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">Món ăn nổi bật</h2>
        </div>
        <a href="{{ route('menu.index', ['featured' => 1]) }}" class="text-sm font-bold text-spice-600 hover:underline">Xem thêm &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($featuredFoods as $food)
            <x-food-card :food="$food" />
        @endforeach
    </div>
</section>

<!-- Best Sellers -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-end justify-between mb-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-spice-600">Khách đặt nhiều nhất</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">Top món bán chạy</h2>
        </div>
        <a href="{{ route('menu.index', ['sort' => 'bestseller']) }}" class="text-sm font-bold text-spice-600 hover:underline">Bảng xếp hạng &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($bestSellers as $food)
            <x-food-card :food="$food" />
        @endforeach
    </div>
</section>

<!-- 6-status tracking CTA -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-stone-900 rounded-3xl p-8 sm:p-10 text-white flex flex-col lg:flex-row items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-block px-3 py-1 rounded-full bg-spice-600/20 text-spice-500 text-xs font-bold">MINH BẠCH TỪNG PHÚT</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold">Theo dõi đơn hàng 6 trạng thái trực quan</h2>
            <p class="text-sm text-stone-400">
                Chờ xác nhận &rarr; Đã xác nhận &rarr; Đang chuẩn bị &rarr; Đang giao &rarr; Đã giao &bull; Hỗ trợ hủy đơn ngay khi còn chờ xác nhận.
            </p>
        </div>
        <a href="{{ route('orders.track') }}" class="px-6 py-3.5 rounded-2xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm shadow-lg hover:opacity-95 transition shrink-0">
            Tra cứu đơn hàng ngay
        </a>
    </div>
</section>
@endsection
