<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * مدل سفارش؛ هر سفارش متعلق به یک کاربر است و چند آیتم دارد
 */
class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'total_price',
        'customer_name',
        'phone',
        'address',
        'delivery_date',
        'note',
    ];

    protected $casts = [
        'total_price'   => 'integer',
        'delivery_date' => 'date',
    ];

    /**
     * برچسب فارسی وضعیت‌های سفارش
     */
    public const STATUSES = [
        'pending'   => 'در انتظار تأیید',
        'confirmed' => 'تأیید شده',
        'preparing' => 'در حال آماده‌سازی',
        'delivered' => 'تحویل شده',
        'cancelled' => 'لغو شده',
    ];

    /**
     * هنگام ساخت سفارش، یک شماره پیگیری یکتا تولید کن
     */
    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = 'CK-' . strtoupper(Str::random(8));
            }
        });
    }

    /**
     * کاربر صاحب سفارش
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * آیتم‌های این سفارش
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * برچسب فارسی وضعیت فعلی سفارش
     */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * استفاده از شماره سفارش به‌جای id در روت‌ها
     */
    public function getRouteKeyName(): string
    {
        return 'order_number';
    }
}
