<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * مدل افزودنی‌ها/مواد قابل اضافه به کیک
 */
class Topping extends Model
{
    use HasFactory;
    use HasSlug;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'is_active',
    ];

    protected $casts = [
        'price'     => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * آیتم‌های سفارشی که این افزودنی را دارند
     */
    public function orderItems(): BelongsToMany
    {
        return $this->belongsToMany(OrderItem::class, 'order_item_topping')
            ->withPivot('price')
            ->withTimestamps();
    }

    /**
     * اسکوپ: فقط افزودنی‌های فعال
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
