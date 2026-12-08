<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostingPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'tagline',
        'price',
        'price_prefix',
        'period',
        'features',
        'link',
        'featured',
        'seed',
        'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'featured' => 'boolean',
        'seed' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
