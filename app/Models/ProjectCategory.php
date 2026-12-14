<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectCategory extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = ['name', 'title', 'type', 'seed', 'sort_order'];

    protected $appends = ['title'];

    protected $casts = [
        'seed' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('project_category', function (Builder $builder) {
            $builder->where('type', 'projects');
        });

        static::creating(function (self $model) {
            $model->type = 'projects';
        });
    }

    public function getTitleAttribute(): ?string
    {
        return $this->name ?: ($this->attributes['title'] ?? null);
    }

    public function setTitleAttribute(string $value): void
    {
        $this->attributes['name'] = $value;
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'project_category_id');
    }
}
