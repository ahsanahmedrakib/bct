<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DomainHostingPlan extends Model
{
    use HasFactory;

    protected $table = 'domain_hosting_plans';

    protected $fillable = [
        'category_id',
        'icon_id',
        'name',
        'tagline',
        'price',
        'price_prefix',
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

    public function icon()
    {
        return $this->belongsTo(Icon::class);
    }
}
