<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            if (blank($model->slug)) {
                $model->slug = $model->uniqueSlug($model->slugSource());
            }
        });
    }

    protected function slugSource(): string
    {
        return (string) ($this->title ?? $this->name ?? 'item');
    }

    protected function uniqueSlug(string $source): string
    {
        $base = Str::slug($source) ?: 'item';
        $slug = $base;
        $i = 2;

        while ($this->slugTaken($slug)) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    protected function slugTaken(string $slug): bool
    {
        $query = static::query()->where('slug', $slug);

        if ($this->exists) {
            $query->where($this->getKeyName(), '!=', $this->getKey());
        }

        return $query->exists();
    }
}
