<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * تریت تولید خودکار اسلاگ (slug) با پشتیبانی از زبان فارسی.
 *
 * مدلی که از این تریت استفاده می‌کند باید متد slugSource() را پیاده‌سازی کند
 * تا مشخص شود اسلاگ از روی کدام فیلد ساخته شود (پیش‌فرض: name).
 */
trait HasSlug
{
    /**
     * هنگام ساخت/به‌روزرسانی مدل، اگر اسلاگ خالی بود به‌صورت خودکار ساخته شود.
     */
    public static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            if (empty($model->slug)) {
                $model->slug = $model->generateUniqueSlug($model->{$model->slugSource()});
            }
        });
    }

    /**
     * نام فیلدی که اسلاگ از روی آن ساخته می‌شود.
     */
    public function slugSource(): string
    {
        return 'name';
    }

    /**
     * ساخت اسلاگ یکتا با افزودن شمارنده در صورت تکراری بودن.
     */
    public function generateUniqueSlug(?string $value): string
    {
        $base = $this->makeSlug($value);
        $slug = $base;
        $counter = 2;

        // اطمینان از یکتا بودن اسلاگ در جدول مربوطه (به‌جز خود رکورد فعلی)
        while (
            static::where('slug', $slug)
                ->where($this->getKeyName(), '!=', $this->getKey())
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    /**
     * تبدیل متن به اسلاگ؛ حروف فارسی حفظ و فاصله‌ها با خط تیره جایگزین می‌شوند.
     */
    protected function makeSlug(?string $value): string
    {
        $value = (string) $value;

        // یکدست‌سازی نویسه‌های عربی به فارسی
        $value = str_replace(['ي', 'ك', 'ـ'], ['ی', 'ک', ''], $value);

        // کوچک کردن حروف لاتین
        $value = mb_strtolower($value, 'UTF-8');

        // حذف هر نویسه‌ای به‌جز حروف فارسی/لاتین، اعداد، فاصله و خط تیره
        $value = preg_replace('/[^\p{L}\p{N}\s\-]+/u', '', $value);

        // تبدیل فاصله و نیم‌فاصله و خط تیره‌های متوالی به یک خط تیره
        $value = preg_replace('/[\s\x{200C}\-]+/u', '-', $value);

        $value = trim($value, '-');

        // اگر اسلاگ خالی شد (مثلاً ورودی فقط نمادها بود) یک رشته تصادفی بساز
        return $value !== '' ? $value : Str::random(8);
    }

    /**
     * استفاده از اسلاگ به‌جای id در روت‌ها (Route Model Binding).
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
