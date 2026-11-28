<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — Bếp Việt Express')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Be Vietnam Pro"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        cream: { 50: '#FFFDF9', 100: '#FFF7EC', 200: '#FFECD4' },
                        spice: { 500: '#F97316', 600: '#EA580C', 700: '#C2410C' },
                        chili: { 500: '#EF4444', 600: '#DC2626', 700: '#B91C1C' },
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-stone-100 text-stone-800 font-sans antialiased min-h-screen flex">
    <!-- Sidebar -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-stone-900 text-stone-200 flex flex-col transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 shrink-0">
        <div class="h-16 px-5 flex items-center justify-between border-b border-stone-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-spice-500 to-chili-600 text-white flex items-center justify-center font-extrabold text-sm">BV</span>
                <div>
                    <span class="block font-extrabold text-white text-sm leading-none">Bếp Việt Admin</span>
                    <span class="text-[11px] text-stone-400">Quản trị hệ thống</span>
                </div>
            </a>
            <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden text-stone-400 hover:text-white text-xl">&times;</button>
        </div>

        <nav class="flex-1 px-3 py-5 space-y-1.5 text-sm font-semibold overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-spice-600 to-chili-600 text-white shadow' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                <span>📊</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.orders.*') ? 'bg-gradient-to-r from-spice-600 to-chili-600 text-white shadow' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                <span class="flex items-center gap-3"><span>🧾</span><span>Đơn hàng</span></span>
                @if(($adminPendingOrdersCount ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-full bg-amber-400 text-stone-900 text-xs font-extrabold">{{ $adminPendingOrdersCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.foods.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.foods.*') ? 'bg-gradient-to-r from-spice-600 to-chili-600 text-white shadow' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                <span>🍜</span>
                <span>Quản lý món ăn</span>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-spice-600 to-chili-600 text-white shadow' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                <span>📂</span>
                <span>Danh mục</span>
            </a>

            <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.customers.*') ? 'bg-gradient-to-r from-spice-600 to-chili-600 text-white shadow' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                <span>👥</span>
                <span>Khách hàng</span>
            </a>

            <a href="{{ route('admin.promotions.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.promotions.*') ? 'bg-gradient-to-r from-spice-600 to-chili-600 text-white shadow' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                <span>🎟️</span>
                <span>Khuyến mãi</span>
            </a>
        </nav>

        <div class="p-4 border-t border-stone-800 space-y-2 text-xs">
            <a href="{{ route('home') }}" class="block w-full text-center py-2 rounded-xl bg-stone-800 hover:bg-stone-700 text-stone-200 font-semibold transition">
                &larr; Xem trang khách hàng
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2 rounded-xl bg-red-950/60 hover:bg-chili-700 text-red-200 font-semibold transition">
                    Đăng xuất ({{ auth()->user()->name }})
                </button>
            </form>
        </div>
    </aside>

    <!-- Main area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="h-16 bg-white border-b border-stone-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden p-2 rounded-xl border border-stone-200 text-stone-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-base sm:text-lg font-extrabold text-stone-900">@yield('page_title', 'Bảng điều khiển')</h1>
            </div>

            <div class="flex items-center gap-3 text-xs sm:text-sm">
                <span class="hidden sm:inline text-stone-500">Xin chào, <strong class="text-stone-900">{{ auth()->user()->name }}</strong></span>
                <span class="px-2.5 py-1 rounded-full bg-orange-100 text-spice-700 text-xs font-bold">ADMIN</span>
            </div>
        </header>

        <!-- Flash -->
        @if(session('success') || session('error') || $errors->any())
            <div class="px-4 sm:px-6 pt-4 space-y-2">
                @if(session('success'))
                    <div class="flex items-center justify-between px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                        <span>✅ {{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="font-bold">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="flex items-center justify-between px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-chili-700 text-sm font-medium">
                        <span>⚠️ {{ session('error') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="font-bold">&times;</button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-chili-700 text-sm">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <main class="flex-1 p-4 sm:p-6">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleAdminSidebar() {
            document.getElementById('admin-sidebar').classList.toggle('-translate-x-full');
        }
    </script>
    @stack('scripts')
</body>
</html>
