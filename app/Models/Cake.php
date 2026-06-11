<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مدل کیک پایه که کاربر آن را سفارشی‌سازی می‌کند
 */
class Cake extends Model
{
    use HasFactory;
    use HasSlug;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',
        'base_price',
        'base_weight',
        'is_available',
    ];

    protected $casts = [
        'base_price'   => 'integer',
        'base_weight'  => 'decimal:2',
        'is_available' => 'boolean',
    ];

    /**
     * دسته‌بندی این کیک
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * آیتم‌های سفارشی که از این کیک ساخته شده‌اند
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * اسکوپ: فقط کیک‌های موجود
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /**
     * محاسبه قیمت بر اساس وزن انتخابی کاربر.
     * قیمت پایه برای وزن پایه تعریف شده و به نسبت وزن محاسبه می‌شود.
     */
    public function priceForWeight(float $weight): int
    {
        $base = (float) $this->base_weight ?: 1;

        return (int) round($this->base_price * ($weight / $base));
    }
}
