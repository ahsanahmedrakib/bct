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

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function hostingPlans()
    {
        return $this->hasMany(HostingPlan::class);
    }

    public function domainPlans()
    {
        return $this->hasMany(DomainPlan::class);
    }

    public function pricingPlans()
    {
        return $this->hasMany(PricingPlan::class);
    }

    public function caseStudies()
    {
        return $this->hasMany(CaseStudy::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'project_category_id');
    }
}
