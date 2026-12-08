<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'seed', 'sort_order'];

    protected $casts = [
        'seed' => 'boolean',
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function hostingPlans()
    {
        return $this->hasMany(HostingPlan::class);
    }

    public function domainPlans()
    {
        return $this->hasMany(DomainPlan::class);
    }
}