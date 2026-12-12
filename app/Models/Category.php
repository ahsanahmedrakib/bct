<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    use HasSlug;

    protected $fillable = ['name', 'slug', 'type', 'seed', 'sort_order'];

    protected $casts = [
        'seed' => 'boolean',
    ];

    protected function slugSource(): string
    {
        return (string) $this->name;
    }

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

    public function caseStudies()
    {
        return $this->hasMany(CaseStudy::class);
    }
}
