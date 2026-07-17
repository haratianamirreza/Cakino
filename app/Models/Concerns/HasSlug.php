<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{

    public static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            if (empty($model->slug)) {
                $model->slug = $model->generateUniqueSlug($model->{$model->slugSource()});
            }
        });
    }

    public function slugSource(): string
    {
        return 'name';
    }

    public function generateUniqueSlug(?string $value): string
    {
        $base = $this->makeSlug($value);
        $slug = $base;
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->where($this->getKeyName(), '!=', $this->getKey())
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    protected function makeSlug(?string $value): string
    {
        $value = (string) $value;

        $value = str_replace(['ي', 'ك', 'ـ'], ['ی', 'ک', ''], $value);

        $value = mb_strtolower($value, 'UTF-8');

        $value = preg_replace('/[^\p{L}\p{N}\s\-]+/u', '', $value);

        $value = preg_replace('/[\s\x{200C}\-]+/u', '-', $value);

        $value = trim($value, '-');

        return $value !== '' ? $value : Str::random(8);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
