<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * مدل آیتم سفارش = یک کیک سفارشی‌سازی‌شده داخل سفارش
 */
class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'cake_id',
        'design',
        'weight',
        'quantity',
        'message_on_cake',
        'unit_price',
        'total_price',
    ];

    protected $casts = [
        'weight'      => 'decimal:2',
        'quantity'    => 'integer',
        'unit_price'  => 'integer',
        'total_price' => 'integer',
    ];

    /**
     * سفارش مرتبط
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * کیک پایه‌ی این آیتم
     */
    public function cake(): BelongsTo
    {
        return $this->belongsTo(Cake::class);
    }

    /**
     * افزودنی‌های انتخاب‌شده برای این آیتم
     */
    public function toppings(): BelongsToMany
    {
        return $this->belongsToMany(Topping::class, 'order_item_topping')
            ->withPivot('price')
            ->withTimestamps();
    }
}
