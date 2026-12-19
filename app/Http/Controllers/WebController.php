<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DomainHostingPlan;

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
        // the public domain & hosting page. Otherwise the seed plans are shown.
        $query = DomainHostingPlan::with(['category', 'icon']);
        if (DomainHostingPlan::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        $plans = $query->orderBy('sort_order')->orderBy('id')->get();

        $categories = Category::whereIn('id', $plans->pluck('category_id')->filter()->unique())
            ->where('type', 'domain-hosting')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('pages.web.hosting', compact('plans', 'categories'));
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
