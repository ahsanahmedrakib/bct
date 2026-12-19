<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Icon extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'seed',
        'sort_order',
    ];

    protected $casts = [
        'seed' => 'boolean',
    ];

    public function domainHostingPlans()
    {
        return $this->hasMany(DomainHostingPlan::class);
    }
}
