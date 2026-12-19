<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CoverageArea;
use App\Models\FtpServer;
use App\Models\InternetHeroSlide;
use App\Models\PricingPlan;
use Illuminate\Support\Facades\Schema;

class InternetController extends Controller
{
    public function index()
    {
        // If admin (non-seed) plans exist, only admin plans are shown on
        // the public Internet page. Otherwise the seed plans are shown.
        $query = PricingPlan::query();
        if (PricingPlan::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        // Plan categories (type "pricing"): only when the live SQL has added
        // pricing_plans.category_id, otherwise plans stay uncategorized.
        $hasPricingCategory = Schema::hasColumn('pricing_plans', 'category_id');
        if ($hasPricingCategory) {
            $query->with('category');
        }

        $plans = $query->orderBy('sort_order')->orderBy('id')->get();

        $pricingCategories = collect();
        if ($hasPricingCategory) {
            $pricingCategories = Category::whereIn('id', $plans->pluck('category_id')->filter()->unique())
                ->where('type', 'pricing')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
        }

        // Hero slider slides: admin (non-seed) slides replace the seed slides
        // when present. When the table is missing (live SQL not run yet) or
        // empty, $internetHeroSlides stays null and the view falls back to
        // its built-in seed slide array.
        $internetHeroSlides = null;
        if (Schema::hasTable('internet_hero_slides')) {
            $slideQuery = InternetHeroSlide::query();
            if (InternetHeroSlide::where('seed', false)->exists()) {
                $slideQuery->where('seed', false);
            }

            $slides = $slideQuery->orderBy('sort_order')->orderBy('id')->get();
            if ($slides->isNotEmpty()) {
                $internetHeroSlides = $slides->map(fn ($slide) => [
                    'image' => $slide->image,
                    'alt' => $slide->alt ?: null,
                    'subtitle' => $slide->subtitle ?: null,
                    'title' => $slide->title ?: null,
                    'desc' => $slide->description ?: null,
                ])->toArray();
            }
        }

        return view('pages.internet.index', compact('plans', 'internetHeroSlides', 'pricingCategories'));
    }

    public function coverage()
    {
        // Admin (non-seed) areas replace the seed areas when present.
        $areas = collect();
        if (Schema::hasTable('coverage_areas')) {
            $query = CoverageArea::query();
            if (CoverageArea::where('seed', false)->exists()) {
                $query->where('seed', false);
            }

            $areas = $query->orderBy('sort_order')->orderBy('id')->get();
        }

        // Group by region for the coverage page (Dhaka, Gazipur, ...).
        $regions = $areas->groupBy('region');

        return view('pages.internet.coverage', compact('regions', 'areas'));
    }

    public function bctInternet()
    {
        return view('pages.internet.bct-internet');
    }

    public function ftp()
    {
        // Admin (non-seed) servers replace the seed servers when present.
        $servers = collect();
        if (Schema::hasTable('ftp_servers')) {
            $query = FtpServer::query();
            if (FtpServer::where('seed', false)->exists()) {
                $query->where('seed', false);
            }

            $servers = $query->orderBy('sort_order')->orderBy('id')->get();
        }

        $groups = $servers->groupBy('type');

        return view('pages.internet.ftp', compact('servers', 'groups'));
    }

    public function nbn()
    {
        return view('pages.internet.nbn');
    }

    public function nbnBusiness()
    {
        return view('pages.internet.nbn-business');
    }

    public function nbnEnterpriseFibre()
    {
        return view('pages.internet.nbn-enterprise-fibre');
    }

    public function nbnFreeFibreUpgrade()
    {
        return view('pages.internet.nbn-free-fibre-upgrade');
    }

    public function nbnFixedWireless()
    {
        return view('pages.internet.nbn-fixed-wireless');
    }

    public function nbnHomeSmall()
    {
        return view('pages.internet.nbn-home-small');
    }

    public function nbnOrder()
    {
        return view('pages.internet.nbn-order');
    }

    public function nbnSkyMuster()
    {
        return view('pages.internet.nbn-sky-muster');
    }

    public function fourFiveG()
    {
        return view('pages.internet.four-five-g');
    }

    public function celFi()
    {
        return view('pages.internet.cel-fi');
    }

    public function starlink()
    {
        return view('pages.internet.starlink');
    }
}
