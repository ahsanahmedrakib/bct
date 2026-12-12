<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectCategory extends Model
{
    use HasFactory;
    use HasSlug;

    protected $fillable = ['title', 'slug', 'image', 'seed', 'sort_order'];

    protected $casts = [
        'seed' => 'boolean',
    ];

    protected function slugSource(): string
    {
        return (string) $this->title;
    }

    public function projectItems()
    {
        return $this->hasMany(ProjectItem::class);
    }

    public function items()
    {
        return $this->projectItems();
    }
}
