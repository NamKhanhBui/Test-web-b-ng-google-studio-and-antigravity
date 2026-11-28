<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_PREPARING = 'preparing';
    public const STATUS_DELIVERING = 'delivering';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_UNPAID = 'unpaid';
    public const PAYMENT_PAID = 'paid';
    public const PAYMENT_FAILED = 'failed';
    public const PAYMENT_REFUNDED = 'refunded';

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Chờ xác nhận',
        self::STATUS_CONFIRMED => 'Đã xác nhận',
        self::STATUS_PREPARING => 'Đang chuẩn bị',
        self::STATUS_DELIVERING => 'Đang giao',
        self::STATUS_COMPLETED => 'Đã giao',
        self::STATUS_CANCELLED => 'Đã hủy',
    ];

    public const PROGRESS_STEPS = [
        self::STATUS_PENDING => 'Chờ xác nhận',
        self::STATUS_CONFIRMED => 'Đã xác nhận',
        self::STATUS_PREPARING => 'Đang chuẩn bị',
        self::STATUS_DELIVERING => 'Đang giao',
        self::STATUS_COMPLETED => 'Đã giao',
    ];

    public const PAYMENT_METHOD_LABELS = [
        'cod' => 'Thanh toán khi nhận hàng (COD)',
        'sandbox_vnpay' => 'VNPay Sandbox',
        'sandbox_momo' => 'MoMo Sandbox',
        'sandbox_card' => 'Thẻ ATM / Visa (Sandbox)',
    ];

    public const PAYMENT_STATUS_LABELS = [
        self::PAYMENT_UNPAID => 'Chưa thanh toán',
        self::PAYMENT_PAID => 'Đã thanh toán',
        self::PAYMENT_FAILED => 'Thanh toán thất bại',
        self::PAYMENT_REFUNDED => 'Đã hoàn tiền',
    ];

    protected $fillable = [
        'order_code',
        'user_id',
        'promotion_id',
        'coupon_code',
        'customer_name',
        'customer_phone',
        'customer_email',
        'delivery_address',
        'note',
        'subtotal',
        'discount_amount',
        'shipping_fee',
        'total_amount',
        'payment_method',
        'payment_status',
        'status',
        'cancel_reason',
        'confirmed_at',
        'preparing_at',
        'delivering_at',
        'completed_at',
        'cancelled_at',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'discount_amount' => 'integer',
        'shipping_fee' => 'integer',
        'total_amount' => 'integer',
        'confirmed_at' => 'datetime',
        'preparing_at' => 'datetime',
        'delivering_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('created_at');
    }

    public function paymentTransactions()
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_METHOD_LABELS[$this->payment_method] ?? $this->payment_method;
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_STATUS_LABELS[$this->payment_status] ?? $this->payment_status;
    }

    public function canBeCancelled(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }
}
