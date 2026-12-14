<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DomainPlan;
use App\Models\HostingPlan;

class WebController extends Controller
{
    public function index()
    {
        return view('pages.web.index');
    }

    public function development()
    {
        return view('pages.web.development');
    }

    public function hosting()
    {
        // If admin (non-seed) plans exist, only admin plans are shown on
        // the public hosting page. Otherwise the seed plans are shown.
        $hostingQuery = HostingPlan::with('category');
        if (HostingPlan::where('seed', false)->exists()) {
            $hostingQuery->where('seed', false);
        }

        $hostingPlans = $hostingQuery->orderBy('sort_order')->orderBy('id')->get();

        $domainQuery = DomainPlan::with('category');
        if (DomainPlan::where('seed', false)->exists()) {
            $domainQuery->where('seed', false);
        }

        $domainPlans = $domainQuery->orderBy('sort_order')->orderBy('id')->get();

        $hostingCategories = Category::whereIn('id', $hostingPlans->pluck('category_id')->filter()->unique())
            ->where('type', 'hosting')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $domainCategories = Category::whereIn('id', $domainPlans->pluck('category_id')->filter()->unique())
            ->where('type', 'domain')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('pages.web.hosting', compact('hostingPlans', 'domainPlans', 'hostingCategories', 'domainCategories'));
    }

    public function seo()
    {
        return view('pages.web.seo');
    }

    public function ecommerce()
    {
        return view('pages.web.ecommerce');
    }

}
