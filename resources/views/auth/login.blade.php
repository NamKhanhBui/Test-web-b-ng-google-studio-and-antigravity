@extends('layouts.app')

@section('title', 'Đăng nhập — Bếp Việt Express')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-orange-100 shadow-xl shadow-orange-100/50 p-8">
        <div class="text-center mb-6">
            <span class="inline-flex w-12 h-12 rounded-2xl bg-gradient-to-br from-spice-600 to-chili-600 text-white items-center justify-center text-2xl shadow-md mb-3">🍜</span>
            <h1 class="text-2xl font-extrabold text-stone-900">Đăng nhập tài khoản</h1>
            <p class="text-sm text-stone-500 mt-1">Theo dõi đơn hàng nhanh chóng và lưu địa chỉ giao nhận</p>
        </div>

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="khachhang@foodorder.vn" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">Mật khẩu</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
            </div>

            <label class="flex items-center gap-2 text-sm text-stone-600 cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="rounded text-spice-600 focus:ring-spice-500">
                <span>Ghi nhớ đăng nhập</span>
            </label>

            <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold shadow-md shadow-orange-200 hover:opacity-95 transition">
                Đăng nhập
            </button>
        </form>

        <div class="mt-6 p-3.5 rounded-2xl bg-cream-100 border border-orange-200 text-xs text-stone-600">
            <p class="font-bold text-stone-800 mb-1">Tài khoản thử nghiệm:</p>
            <p>Khách hàng: <code class="font-semibold text-spice-700">khachhang@foodorder.vn</code> / <code class="font-semibold">12345678</code></p>
        </div>

        <p class="text-center text-sm text-stone-600 mt-6">
            Chưa có tài khoản?
            <a href="{{ route('register') }}" class="font-bold text-spice-600 hover:underline">Đăng ký ngay</a>
        </p>
    </div>
</div>
@endsection
