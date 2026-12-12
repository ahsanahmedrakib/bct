<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    use HasFactory;
    use HasSlug;

    protected $fillable = ['title', 'slug', 'category_id', 'image', 'description', 'link', 'seed', 'sort_order'];

    protected $casts = [
        'seed' => 'boolean',
    ];

    protected function slugSource(): string
    {
        return (string) $this->title;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
