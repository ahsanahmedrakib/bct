<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    use HasSlug;

    protected $table = 'projects';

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

    public function galleryImages()
    {
        return $this->hasMany(ProjectGalleryImage::class, 'project_item_id')->orderBy('sort_order')->orderBy('id');
    }
}
