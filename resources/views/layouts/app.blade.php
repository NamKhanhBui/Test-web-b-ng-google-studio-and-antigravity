<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bếp Việt Express — Đặt Món Ăn Ngon Giao Nhanh')</title>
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
                        cream: {
                            50: '#FFFDF9',
                            100: '#FFF7EC',
                            200: '#FFECD4',
                        },
                        spice: {
                            500: '#F97316',
                            600: '#EA580C',
                            700: '#C2410C',
                        },
                        chili: {
                            500: '#EF4444',
                            600: '#DC2626',
                            700: '#B91C1C',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-cream-50 text-stone-800 font-sans antialiased min-h-screen flex flex-col">
    <!-- Top announcement bar -->
    <div class="bg-gradient-to-r from-chili-600 via-spice-600 to-amber-500 text-white text-xs sm:text-sm py-2 px-4 text-center font-medium">
        🔥 Miễn phí giao hàng cho đơn từ <span class="font-bold underline decoration-amber-200">150.000đ</span> &bull; Nhập mã <span class="font-bold bg-white/20 px-2 py-0.5 rounded">CHAO20</span> giảm 20%!
    </div>

    <!-- Header -->
    <header class="sticky top-0 z-40 bg-cream-50/95 backdrop-blur border-b border-orange-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Brand -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-spice-600 to-chili-600 text-white flex items-center justify-center shadow-md shadow-orange-200 group-hover:scale-105 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-lg font-extrabold tracking-tight text-stone-900 leading-none">Bếp Việt <span class="text-spice-600">Express</span></span>
                        <span class="text-[11px] text-stone-500 font-medium">Chuẩn vị Việt • Giao nóng hổi</span>
                    </div>
                </a>

                <!-- Desktop Search -->
                <form action="{{ route('menu.index') }}" method="GET" class="hidden md:flex flex-1 max-w-md mx-4">
                    <div class="relative w-full">
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Tìm cơm tấm, phở bò, trà đào..."
                            class="w-full pl-4 pr-11 py-2 text-sm rounded-full bg-cream-100 border border-orange-200 focus:outline-none focus:ring-2 focus:ring-spice-500 focus:bg-white transition"
                        >
                        <button type="submit" aria-label="Tìm kiếm" class="absolute right-1.5 top-1/2 -translate-y-1/2 p-1.5 rounded-full bg-spice-600 text-white hover:bg-chili-600 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-spice-600' : 'text-stone-700 hover:text-spice-600' }} transition">Trang chủ</a>
                    <a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*', 'foods.*') ? 'text-spice-600' : 'text-stone-700 hover:text-spice-600' }} transition">Thực đơn</a>
                    <a href="{{ route('orders.track') }}" class="{{ request()->routeIs('orders.*') ? 'text-spice-600' : 'text-stone-700 hover:text-spice-600' }} transition">Theo dõi đơn</a>
                </nav>

                <!-- Right actions -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-cream-100 hover:bg-orange-100 border border-orange-200 text-stone-800 font-semibold text-sm transition">
                        <svg class="w-5 h-5 text-spice-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6h13M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                        </svg>
                        <span class="hidden sm:inline">Giỏ hàng</span>
                        <span data-cart-badge class="inline-flex items-center justify-center min-w-[22px] h-[22px] px-1.5 rounded-full bg-chili-600 text-white text-xs font-bold">{{ $cartItemCount ?? 0 }}</span>
                    </a>

                    @auth
                        <div class="relative hidden sm:block">
                            <button type="button" onclick="document.getElementById('user-menu-dropdown').classList.toggle('hidden')" class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-white border border-orange-200 hover:border-spice-500 text-sm font-semibold text-stone-800 transition">
                                <span class="w-7 h-7 rounded-full bg-gradient-to-br from-spice-500 to-chili-600 text-white flex items-center justify-center text-xs font-bold">
                                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div id="user-menu-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-orange-100 py-2 z-50">
                                <div class="px-4 py-2 border-b border-orange-50">
                                    <p class="text-xs text-stone-500">Đăng nhập với</p>
                                    <p class="text-sm font-bold text-stone-900 truncate">{{ auth()->user()->email }}</p>
                                </div>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-sm font-bold text-chili-600 bg-red-50/70 hover:bg-red-100">⚙️ Trang quản trị Admin</a>
                                @endif
                                <a href="{{ route('account.index') }}" class="block px-4 py-2.5 text-sm text-stone-700 hover:bg-cream-100 hover:text-spice-700">Thông tin &amp; Địa chỉ</a>
                                <a href="{{ route('account.orders') }}" class="block px-4 py-2.5 text-sm text-stone-700 hover:bg-cream-100 hover:text-spice-700">Đơn hàng của tôi</a>
                                <form action="{{ route('logout') }}" method="POST" class="border-t border-orange-50 mt-1 pt-1">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-chili-600 font-semibold hover:bg-red-50">Đăng xuất</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="hidden sm:flex items-center gap-2">
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-sm font-semibold text-stone-700 hover:text-spice-600 transition">Đăng nhập</a>
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-full text-sm font-semibold bg-gradient-to-r from-spice-600 to-chili-600 text-white hover:shadow-md hover:shadow-orange-200 transition">Đăng ký</a>
                        </div>
                    @endauth

                    <!-- Mobile toggle -->
                    <button type="button" onclick="document.getElementById('mobile-drawer').classList.toggle('hidden')" class="lg:hidden p-2 rounded-xl border border-orange-200 text-stone-700 hover:bg-cream-100" aria-label="Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer -->
            <div id="mobile-drawer" class="hidden lg:hidden pb-4 pt-2 border-t border-orange-100 space-y-3">
                <form action="{{ route('menu.index') }}" method="GET" class="flex gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm món ăn..." class="flex-1 px-4 py-2 text-sm rounded-xl bg-cream-100 border border-orange-200 focus:outline-none focus:ring-2 focus:ring-spice-500">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-spice-600 text-white text-sm font-semibold">Tìm</button>
                </form>
                <div class="grid grid-cols-3 gap-2 text-center text-sm font-semibold">
                    <a href="{{ route('home') }}" class="py-2 rounded-xl bg-cream-100 text-stone-800">Trang chủ</a>
                    <a href="{{ route('menu.index') }}" class="py-2 rounded-xl bg-cream-100 text-stone-800">Thực đơn</a>
                    <a href="{{ route('orders.track') }}" class="py-2 rounded-xl bg-cream-100 text-stone-800">Theo dõi</a>
                </div>
                @auth
                    <div class="flex items-center justify-between pt-2 border-t border-orange-100 text-sm">
                        <a href="{{ route('account.index') }}" class="font-semibold text-spice-700">{{ auth()->user()->name }} &bull; Tài khoản</a>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('account.orders') }}" class="text-stone-700 font-medium">Đơn hàng</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-chili-600 font-semibold">Đăng xuất</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="flex gap-2 pt-1">
                        <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-xl border border-orange-200 font-semibold text-sm">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="flex-1 text-center py-2 rounded-xl bg-spice-600 text-white font-semibold text-sm">Đăng ký</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Flash Notifications -->
    @if(session('success') || session('error') || $errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4 space-y-2">
            @if(session('success'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium shadow-sm">
                    <span>✅ {{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-red-50 border border-red-200 text-chili-700 text-sm font-medium shadow-sm">
                    <span>⚠️ {{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-chili-600 hover:text-red-900 font-bold">&times;</button>
                </div>
            @endif
            @if($errors->any())
                <div class="px-4 py-3 rounded-2xl bg-red-50 border border-red-200 text-chili-700 text-sm shadow-sm">
                    <p class="font-bold mb-1">Vui lòng kiểm tra lại thông tin:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-stone-900 text-stone-300 mt-16 border-t-4 border-spice-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-spice-500 to-chili-600 text-white flex items-center justify-center font-extrabold">BV</span>
                    <span class="text-xl font-extrabold text-white">Bếp Việt <span class="text-spice-500">Express</span></span>
                </div>
                <p class="text-sm text-stone-400 max-w-md leading-relaxed">
                    Hệ thống đặt đồ ăn Việt Nam trực tuyến chuẩn vị truyền thống: Cơm tấm, Phở bò, Bún Huế, Đồ ăn nhanh và Đồ uống tươi mát giao tận tay trong 30 phút.
                </p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-3">Danh mục nổi bật</h4>
                <ul class="space-y-2 text-sm">
                    @foreach(($navCategories ?? collect()) as $cat)
                        <li><a href="{{ route('menu.index', ['category' => $cat->slug]) }}" class="hover:text-spice-500 transition">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-3">Hỗ trợ khách hàng</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('orders.track') }}" class="hover:text-spice-500 transition">Tra cứu đơn hàng</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-spice-500 transition">Giỏ hàng &amp; Mã giảm giá</a></li>
                    <li>Hotline: <span class="text-white font-semibold">1900 6868</span></li>
                    <li>Giờ mở cửa: 07:00 &ndash; 22:30</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-stone-800 py-4 text-center text-xs text-stone-500">
            &copy; {{ date('Y') }} Bếp Việt Express. Nền tảng đặt đồ ăn trực tuyến Laravel &amp; Tailwind CSS.
        </div>
    </footer>

    <script>
        document.addEventListener('click', function (event) {
            const dropdown = document.getElementById('user-menu-dropdown');
            if (dropdown && !dropdown.parentElement.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
    @include('components.ai-food-advisor')
    @stack('scripts')
</body>
</html>
