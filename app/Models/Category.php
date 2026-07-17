<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مدل دسته‌بندی انواع کیک
 */
class Category extends Model
{
    use HasFactory;
    use HasSlug;

    /**
     * فیلدهای قابل مقداردهی انبوه (محافظت در برابر Mass Assignment)
     */
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * کیک‌های این دسته‌بندی
     */
    public function cakes(): HasMany
    {
        return $this->hasMany(Cake::class);
    }

    /**
     * اسکوپ: فقط دسته‌بندی‌های فعال
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
