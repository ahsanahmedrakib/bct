<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectItem extends Model
{
    use HasFactory;
    use HasSlug;

    protected $fillable = ['project_category_id', 'title', 'slug', 'image', 'description', 'url', 'seed', 'sort_order'];

    protected $casts = [
        'seed' => 'boolean',
    ];

    protected function slugSource(): string
    {
        return (string) $this->title;
    }

    public function category()
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }
}
