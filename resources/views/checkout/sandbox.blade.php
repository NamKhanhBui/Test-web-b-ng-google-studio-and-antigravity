@extends('layouts.app')

@section('title', 'Cổng thanh toán Sandbox — ' . $order->order_code)

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-orange-200 shadow-xl shadow-orange-100/60 overflow-hidden">
        <div class="bg-gradient-to-r from-spice-600 to-chili-600 px-6 py-5 text-white flex items-center justify-between">
            <div>
                <span class="px-2.5 py-0.5 rounded-full bg-white/20 text-[11px] font-bold uppercase tracking-wider">Môi trường Sandbox</span>
                <h1 class="text-xl font-extrabold mt-1">{{ $order->payment_method_label }}</h1>
            </div>
            <div class="text-right">
                <p class="text-xs text-orange-100">Mã đơn hàng</p>
                <p class="font-extrabold">{{ $order->order_code }}</p>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            <div class="bg-cream-100 border border-orange-200 rounded-2xl p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-stone-500">Số tiền cần thanh toán</p>
                    <p class="text-3xl font-extrabold text-chili-600 mt-1">{{ number_format($order->total_amount, 0, ',', '.') }}đ</p>
                </div>
                <div class="text-right text-xs text-stone-600">
                    <p>Khách hàng: <strong>{{ $order->customer_name }}</strong></p>
                    <p>SĐT: <strong>{{ $order->customer_phone }}</strong></p>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-1">
                <p class="font-bold">💡 Hướng dẫn mô phỏng Sandbox:</p>
                <p>Đây là cổng thanh toán giả lập phục vụ kiểm thử. Bạn có thể chọn một trong các kết quả giao dịch bên dưới để kiểm tra luồng cập nhật trạng thái thanh toán vào cơ sở dữ liệu.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <form action="{{ route('sandbox.payment.complete', $order->order_code) }}" method="POST">
                    @csrf
                    <input type="hidden" name="outcome" value="success">
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition">
                        ✅ Thanh toán thành công
                    </button>
                </form>

                <form action="{{ route('sandbox.payment.complete', $order->order_code) }}" method="POST">
                    @csrf
                    <input type="hidden" name="outcome" value="failed">
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm shadow-md transition">
                        ⚠️ Giả lập lỗi
                    </button>
                </form>

                <form action="{{ route('sandbox.payment.complete', $order->order_code) }}" method="POST">
                    @csrf
                    <input type="hidden" name="outcome" value="cancelled">
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-stone-200 hover:bg-stone-300 text-stone-800 font-bold text-sm transition">
                        Hủy giao dịch
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
