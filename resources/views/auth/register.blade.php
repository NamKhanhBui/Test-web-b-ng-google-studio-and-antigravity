@extends('layouts.app')

@section('title', 'Đăng ký tài khoản — Bếp Việt Express')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-orange-100 shadow-xl shadow-orange-100/50 p-8">
        <div class="text-center mb-6">
            <span class="inline-flex w-12 h-12 rounded-2xl bg-gradient-to-br from-spice-600 to-chili-600 text-white items-center justify-center text-2xl shadow-md mb-3">🥢</span>
            <h1 class="text-2xl font-extrabold text-stone-900">Tạo tài khoản mới</h1>
            <p class="text-sm text-stone-500 mt-1">Nhận ưu đãi CHAO20 và đặt món chỉ với 1 chạm</p>
        </div>

        <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">Họ và tên *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nguyễn Văn A" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@example.com" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Số điện thoại *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0909xxxxxx" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">Địa chỉ giao hàng mặc định</label>
                <input type="text" name="address" value="{{ old('address') }}" placeholder="Số nhà, đường, quận/huyện..." class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Mật khẩu *</label>
                    <input type="password" name="password" required placeholder="Tối thiểu 6 ký tự" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Nhập lại mật khẩu *</label>
                    <input type="password" name="password_confirmation" required placeholder="Xác nhận mật khẩu" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 bg-cream-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-spice-500">
                </div>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold shadow-md shadow-orange-200 hover:opacity-95 transition">
                Đăng ký tài khoản
            </button>
        </form>

        <p class="text-center text-sm text-stone-600 mt-6">
            Đã có tài khoản?
            <a href="{{ route('login') }}" class="font-bold text-spice-600 hover:underline">Đăng nhập</a>
        </p>
    </div>
</div>
@endsection
