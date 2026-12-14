<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;
    use HasSlug;

    protected $table = 'portfolio';

    protected $fillable = ['title', 'slug', 'url', 'description', 'category_id', 'image', 'seed', 'sort_order'];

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
