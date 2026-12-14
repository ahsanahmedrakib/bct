<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\Location;
use App\Models\ProjectCategory;
use App\Models\ProjectItem;
use App\Models\Service;
use App\Models\TeamMember;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.pages.about');
    }

    public function services()
    {
        // Admin (non-seed) services replace the seed services on the
        // public page, matching the other dynamic sections.
        $query = Service::query();
        if (Service::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        $services = $query->orderBy('sort_order')->orderBy('id')->get()->map(function ($service) {
            return [
                'title' => $service->title,
                'image' => $service->image,
                'icon' => $service->icon,
                'desc' => $service->description,
                'link' => $service->link,
            ];
        })->toArray();

        return view('pages.pages.services', compact('services'));
    }

    public function projects()
    {
        $items = $this->visibleProjectItems();

        // First step of the /projects flow: one card per project category.
        $categories = $this->visibleProjectCategories()
            ->map(function ($category) use ($items) {
                $categoryItems = $items->where('project_category_id', $category->id);

                return [
                    'id' => $category->id,
                    'title' => $category->title,
                    'slug' => $category->slug,
                    'image' => $category->image ?: ($categoryItems->first()->image ?? null),
                    'count' => $categoryItems->count(),
                ];
            })
            ->values()
            ->toArray();

        return view('pages.pages.projects', compact('categories'));
    }

    public function projectCategory(ProjectCategory $projectCategory)
    {
        $projects = $this->visibleProjectItems()
            ->where('project_category_id', $projectCategory->id)
            ->values();

        return view('pages.pages.project-category', [
            'category' => $projectCategory,
            'projects' => $projects,
        ]);
    }

    public function projectShow(ProjectCategory $projectCategory, ProjectItem $projectItem)
    {
        abort_unless($projectItem->project_category_id === $projectCategory->id, 404);
        abort_unless($this->visibleProjectItems()->contains('id', $projectItem->id), 404);

        return view('pages.pages.project-show', [
            'category' => $projectCategory,
            'project' => $projectItem,
        ]);
    }

    private function visibleProjectCategories()
    {
        // Admin (non-seed) project categories replace the seed ones.
        $query = ProjectCategory::orderBy('sort_order')->orderBy('id');
        if (ProjectCategory::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        return $query->get();
    }

    private function visibleProjectItems()
    {
        // Admin (non-seed) projects replace the seed ones.
        $query = ProjectItem::orderBy('sort_order')->orderBy('id');
        if (ProjectItem::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        return $query->get();
    }

    public function caseStudies()
    {
        $caseStudies = $this->visibleCaseStudies();

        // Categories are used as filter buttons on the single case studies page.
        $categories = $caseStudies
            ->map(fn ($caseStudy) => $caseStudy->category)
            ->filter()
            ->unique('id')
            ->sortBy('sort_order')
            ->values();

        return view('pages.pages.case-studies', compact('caseStudies', 'categories'));
    }

    public function caseStudyShow(CaseStudy $caseStudy)
    {
        abort_unless($this->visibleCaseStudies()->contains('id', $caseStudy->id), 404);

        $caseStudy->load('category');

        $related = $this->visibleCaseStudies()
            ->where('category_id', $caseStudy->category_id)
            ->where('id', '!=', $caseStudy->id)
            ->take(3)
            ->values();

        return view('pages.pages.case-study-show', compact('caseStudy', 'related'));
    }

    private function visibleCaseStudies()
    {
        // If admin (non-seed) case studies exist, only admin case studies
        // are shown. Otherwise the seed case studies are shown.
        $query = CaseStudy::with('category')->orderBy('sort_order')->orderBy('id');
        if (CaseStudy::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        return $query->get();
    }

    public function team()
    {
        // If admin (non-seed) team members exist, only admin members are
        // shown on the public team page. Otherwise the seed members are shown.
        $teamQuery = TeamMember::query();
        if (TeamMember::where('seed', false)->exists()) {
            $teamQuery->where('seed', false);
        }

        $teamMembers = $teamQuery->orderBy('sort_order')->orderBy('id')->get();

        return view('pages.pages.team', compact('teamMembers'));
    }

    public function faq()
    {
        // If admin (non-seed) FAQs exist, only admin FAQs are shown on the
        // public FAQ page. Otherwise the seed FAQs are shown.
        $query = Faq::query();
        if (Faq::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        $faqs = $query->orderBy('sort_order')->orderBy('id')->get()
            ->mapWithKeys(function ($faq) {
                return [$faq->question => $faq->answer];
            })
            ->toArray();

        return view('pages.pages.faq', compact('faqs'));
    }

    public function gallery()
    {
        // If admin (non-seed) images exist, only admin images are shown
        // on the public gallery page. Otherwise the seed images are shown.
        $query = GalleryImage::query();
        if (GalleryImage::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        $galleryImages = $query->orderBy('sort_order')->orderBy('id')
            ->pluck('image')
            ->toArray();

        return view('pages.pages.gallery', compact('galleryImages'));
    }

    public function blogs()
    {
        // If admin (non-seed) posts exist, only admin posts are shown on
        // the public blogs page. Otherwise the seed posts are shown.
        $query = BlogPost::query();
        if (BlogPost::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        $blogs = $query->orderBy('sort_order')->orderBy('id')->get()->map(function ($post) {
            return [
                'slug' => $post->slug,
                'image' => $post->image,
                'category' => $post->category,
                'title' => $post->title,
                'desc' => $post->description,
                'author' => $post->author,
                'day' => $post->published_date ? $post->published_date->format('d') : '',
                'month' => $post->published_date ? strtoupper($post->published_date->format('M')) : '',
            ];
        })->toArray();

        return view('pages.pages.blogs', compact('blogs'));
    }

    public function blogShow(string $slug)
    {
        $blog = BlogPost::where('slug', $slug)->firstOrFail();

        return view('pages.pages.blog-show', compact('blog'));
    }

    public function privacyPolicy()
    {
        return view('pages.pages.privacy-policy');
    }

    public function termsConditions()
    {
        return view('pages.pages.terms-conditions');
    }

    public function refundPolicy()
    {
        return view('pages.pages.refund-policy');
    }

    public function ourLocations()
    {
        // If admin (non-seed) locations exist, only admin locations are
        // shown on the public page. Otherwise the seed locations are shown.
        $query = Location::query();
        if (Location::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        $locations = $query->orderBy('sort_order')->orderBy('id')->get()->map(function ($loc) {
            return [
                'name' => $loc->name,
                'region' => $loc->region,
                'address' => $loc->address,
                'phone1' => $loc->phone1,
                'phone2' => $loc->phone2,
                'email' => $loc->email,
                'directions_link' => $loc->directions_link,
                'color' => $loc->color,
                'directions_label' => $loc->directions_label ?: 'Get Directions',
            ];
        })->toArray();

        return view('pages.pages.our-locations', compact('locations'));
    }
}
