<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'price',
        'period',
        'features',
        'link',
        'button_text',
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