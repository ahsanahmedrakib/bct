<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\ContactMessage;
use App\Models\CoverageArea;
use App\Models\DomainHostingPlan;
use App\Models\FooterLink;
use App\Models\FooterSetting;
use App\Models\FtpServer;
use App\Models\GalleryImage;
use App\Models\HeroSlide;
use App\Models\Icon;
use App\Models\InternetHeroSlide;
use App\Models\Location;
use App\Models\Faq;
use App\Models\MarqueeItem;
use App\Models\PricingPlan;
use App\Models\Portfolio;
use App\Models\ProjectCategory;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * Resolve the requested page size, clamped to allowed options.
     * Default is 10; the administrator can pick 25, 50 or 100.
     */
    private function perPage(Request $request): int
    {
        $sizes = [10, 25, 50, 100];
        $perPage = (int) $request->input('per_page', $request->input('size', 10));

        return in_array($perPage, $sizes, true) ? $perPage : 10;
    }

    /**
     * Every section that owns its own set of categories. Each type is
     * managed from its own admin page so the sidebar can place the
     * category link directly above the items it groups.
     */
    private function categoryTypes(): array
    {
        return ['web', 'domain-hosting', 'case-study', 'projects', 'pricing'];
    }

    /**
     * Relations to count for a category. The pricing_plans.category_id
     * relation is only counted once its column exists, so the categories
     * pages keep working on servers where the live SQL has not run yet.
     */
    private function categoryCountRelations(): array
    {
        $relations = ['portfolios', 'domainHostingPlans', 'caseStudies', 'projects'];

        if (Schema::hasColumn('pricing_plans', 'category_id')) {
            $relations[] = 'pricingPlans';
        }

        return $relations;
    }

    /**
     * Strip anything executable from admin-submitted rich text before it
     * is stored and later rendered unescaped on the public website.
     */
    private function sanitizeRichText(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }

        $html = preg_replace('#<\s*(script|style|iframe|object|embed|form)\b[^>]*>.*?<\s*/\s*\1\s*>#is', '', $html);
        $html = preg_replace('#<\s*(script|style|iframe|object|embed|form)\b[^>]*/?\s*>#is', '', $html);
        $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1="#"', $html);

        return $html;
    }

    public function dashboardView()
    {
        return view('admin.dashboard');
    }

    public function queriesView()
    {
        return view('admin.queries');
    }

    public function dashboard()
    {
        $stats = [
            'total' => ContactMessage::count(),
            'unread' => ContactMessage::where('is_read', false)->count(),
            'portfolios' => Portfolio::where('seed', false)->count(),
            'categories' => Category::where('seed', false)->count(),
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'recent_queries' => ContactMessage::latest()->limit(5)->get(),
            'recent_portfolios' => Portfolio::with('category')
                ->where('seed', false)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    public function index(Request $request)
    {
        $query = ContactMessage::query();

        if ($request->filled('filter')) {
            $query->where('is_read', $request->filter === 'read');
        }

        $messages = $query->latest()
            ->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $messages->items(),
            'pagination' => [
                'total' => $messages->total(),
                'per_page' => $messages->perPage(),
                'current_page' => $messages->currentPage(),
                'last_page' => $messages->lastPage(),
            ],
        ]);
    }

    public function show(ContactMessage $message)
    {
        return response()->json([
            'success' => true,
            'data' => $message,
        ]);
    }

    public function markRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Message marked as read.',
            'data' => $message,
        ]);
    }

    public function markUnread(ContactMessage $message)
    {
        $message->update(['is_read' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Message marked as unread.',
            'data' => $message,
        ]);
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return response()->json([
            'success' => true,
            'message' => 'Contact query deleted.',
        ]);
    }

    // ── Categories CRUD ────────────────────────────────────────

    public function categoryApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->categoryIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->categoryView();
    }

    public function categoryView()
    {
        return view('admin.categories');
    }

    public function categoryIndex(Request $request)
    {
        $query = Category::where('seed', false)->withCount($this->categoryCountRelations());

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('type') && in_array($request->type, $this->categoryTypes(), true)) {
            $query->where('type', $request->type);
        }

        $categories = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $categories->items(),
            'pagination' => [
                'total' => $categories->total(),
                'per_page' => $categories->perPage(),
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
            ],
        ]);
    }

    public function categoryOptions(Request $request)
    {
        $type = in_array($request->input('type'), $this->categoryTypes(), true)
            ? $request->input('type')
            : 'web';

        return response()->json([
            'success' => true,
            'data' => Category::where('seed', false)
                ->where('type', $type)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    public function categoryShow(Category $category)
    {
        if ($category->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed categories cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $category->loadCount($this->categoryCountRelations()),
        ]);
    }

    public function categoryStore(Request $request)
    {
        $type = in_array($request->input('type'), $this->categoryTypes(), true)
            ? $request->input('type')
            : 'web';

        $validator = Validator::make($request->all(), [
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('categories', 'name')->where(fn ($q) => $q->where('type', $type)),
            ],
            'type' => 'nullable|string|in:web,domain-hosting,case-study,projects,pricing',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Category name is required.',
            'name.unique' => 'This category already exists in this section.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $category = Category::create([
            'name' => $request->name,
            'type' => $type,
            'sort_order' => (int) $request->input('sort_order', 0),
            'seed' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully.',
            'data' => $category,
        ], 201);
    }

    public function categoryUpdate(Request $request, Category $category)
    {
        if ($category->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed categories cannot be managed.',
            ], 403);
        }

        $type = in_array($request->input('type'), $this->categoryTypes(), true)
            ? $request->input('type')
            : $category->type;

        $validator = Validator::make($request->all(), [
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('categories', 'name')
                    ->where(fn ($q) => $q->where('type', $type))
                    ->ignore($category->id),
            ],
            'type' => 'nullable|string|in:web,domain-hosting,case-study,projects,pricing',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Category name is required.',
            'name.unique' => 'This category already exists in this section.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = ['name' => $request->name, 'type' => $type];
        if ($request->filled('sort_order')) {
            $data['sort_order'] = (int) $request->input('sort_order');
        }

        $category->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully.',
            'data' => $category,
        ]);
    }

    public function categoryDestroy(Category $category)
    {
        if ($category->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed categories cannot be managed.',
            ], 403);
        }

        $inUse = $category->portfolios()->count()
            + $category->domainHostingPlans()->count()
            + (Schema::hasColumn('pricing_plans', 'category_id') ? $category->pricingPlans()->count() : 0)
            + $category->caseStudies()->count()
            + $category->projects()->count();

        if ($inUse > 0) {
            return response()->json([
                'success' => false,
                'message' => 'This category is in use. Delete or move its items first.',
            ], 409);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.',
        ]);
    }

    // ── Services CRUD ─────────────────────────────────────────

    public function serviceApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->serviceIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->serviceView();
    }

    public function serviceView()
    {
        return view('admin.services');
    }

    public function serviceIndex(Request $request)
    {
        $query = Service::where('seed', false);

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        $services = $query->orderByDesc('show_on_homepage')->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $services->items(),
            'pagination' => [
                'total' => $services->total(),
                'per_page' => $services->perPage(),
                'current_page' => $services->currentPage(),
                'last_page' => $services->lastPage(),
            ],
        ]);
    }

    public function serviceStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'required|string|max:2048',
            'show_on_homepage' => 'nullable|boolean',
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Service title is required.',
            'description.required' => 'Service description is required.',
            'link.required' => 'Service link is required.',
            'image.required' => 'Service image is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;
        $data['show_on_homepage'] = $request->boolean('show_on_homepage');
        $data['description'] = $this->sanitizeRichText($data['description'] ?? null) ?: null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/pages/services'), $filename);
            $data['image'] = '/images/pages/services/'.$filename;
        }

        $service = Service::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Service created successfully.',
            'data' => $service,
        ], 201);
    }

    public function serviceShow(Service $service)
    {
        if ($service->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed services cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $service,
        ]);
    }

    public function serviceUpdate(Request $request, Service $service)
    {
        if ($service->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed services cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'required|string|max:2048',
            'show_on_homepage' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Service title is required.',
            'description.required' => 'Service description is required.',
            'link.required' => 'Service link is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['show_on_homepage'] = $request->boolean('show_on_homepage');
        $data['description'] = $this->sanitizeRichText($data['description'] ?? null) ?: null;

        if ($request->hasFile('image')) {
            if ($service->image && file_exists(public_path($service->image))) {
                unlink(public_path($service->image));
            }
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/pages/services'), $filename);
            $data['image'] = '/images/pages/services/'.$filename;
        } else {
            unset($data['image']);
        }

        $service->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Service updated successfully.',
            'data' => $service,
        ]);
    }

    public function serviceDestroy(Service $service)
    {
        if ($service->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed services cannot be managed.',
            ], 403);
        }

        if ($service->image && file_exists(public_path($service->image))) {
            unlink(public_path($service->image));
        }
        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully.',
        ]);
    }

    // ── Case Studies CRUD ─────────────────────────────────────

    public function caseStudyApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->caseStudyIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->caseStudyView();
    }

    public function caseStudyView()
    {
        return view('admin.case-studies');
    }

    public function caseStudyIndex(Request $request)
    {
        $query = CaseStudy::where('seed', false)->with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $caseStudies = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        $data = array_map(function ($caseStudy) {
            $caseStudy['category_name'] = $caseStudy->category?->name;
            unset($caseStudy['category']);

            return $caseStudy;
        }, $caseStudies->items());

        return response()->json([
            'success' => true,
            'data' => $data,
            'pagination' => [
                'total' => $caseStudies->total(),
                'per_page' => $caseStudies->perPage(),
                'current_page' => $caseStudies->currentPage(),
                'last_page' => $caseStudies->lastPage(),
            ],
        ]);
    }

    public function caseStudyStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', 'case-study')],
            'description' => 'nullable|string',
            'link' => 'nullable|url|max:500',
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Case study title is required.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
            'image.required' => 'Cover image is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
            'link.url' => 'Please enter a valid link.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;
        $data['description'] = $this->sanitizeRichText($data['description'] ?? null) ?: null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/pages/case-study'), $filename);
            $data['image'] = '/images/pages/case-study/'.$filename;
        }

        $caseStudy = CaseStudy::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Case study created successfully.',
            'data' => $caseStudy->load('category'),
        ], 201);
    }

    public function caseStudyShow(CaseStudy $caseStudy)
    {
        if ($caseStudy->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed case studies cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $caseStudy->load('category'),
        ]);
    }

    public function caseStudyUpdate(Request $request, CaseStudy $caseStudy)
    {
        if ($caseStudy->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed case studies cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', 'case-study')],
            'description' => 'nullable|string',
            'link' => 'nullable|url|max:500',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Case study title is required.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
            'link.url' => 'Please enter a valid link.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['description'] = $this->sanitizeRichText($data['description'] ?? null) ?: null;

        if ($request->hasFile('image')) {
            if ($caseStudy->image && file_exists(public_path($caseStudy->image))) {
                unlink(public_path($caseStudy->image));
            }
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/pages/case-study'), $filename);
            $data['image'] = '/images/pages/case-study/'.$filename;
        } else {
            unset($data['image']);
        }

        $caseStudy->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Case study updated successfully.',
            'data' => $caseStudy,
        ]);
    }

    public function caseStudyDestroy(CaseStudy $caseStudy)
    {
        if ($caseStudy->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed case studies cannot be managed.',
            ], 403);
        }

        if ($caseStudy->image && file_exists(public_path($caseStudy->image))) {
            unlink(public_path($caseStudy->image));
        }
        $caseStudy->delete();

        return response()->json([
            'success' => true,
            'message' => 'Case study deleted successfully.',
        ]);
    }

    // ── Project Categories CRUD ───────────────────────────────

    public function projectCategoryApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->projectCategoryIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->projectCategoryView();
    }

    public function projectCategoryView()
    {
        return view('admin.project-categories');
    }

    public function projectCategoryIndex(Request $request)
    {
        $query = ProjectCategory::where('seed', false)->withCount('projects');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $categories = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $categories->items(),
            'pagination' => [
                'total' => $categories->total(),
                'per_page' => $categories->perPage(),
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
            ],
        ]);
    }

    public function projectCategoryOptions(Request $request)
    {
        $categories = ProjectCategory::where('seed', false)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($category) => [
                'id' => $category->id,
                'title' => $category->name,
            ]);

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function projectCategoryStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => [
                'required', 'string', 'max:255',
                Rule::unique('categories', 'name')->where(fn ($q) => $q->where('type', 'projects')),
            ],
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Project category title is required.',
            'title.unique' => 'This category already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $category = ProjectCategory::create([
            'name' => $request->input('title'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'seed' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Project category created successfully.',
            'data' => $category,
        ], 201);
    }

    public function projectCategoryShow(ProjectCategory $projectCategory)
    {
        if ($projectCategory->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed project categories cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $projectCategory->loadCount('items'),
        ]);
    }

    public function projectCategoryUpdate(Request $request, ProjectCategory $projectCategory)
    {
        if ($projectCategory->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed project categories cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => [
                'required', 'string', 'max:255',
                Rule::unique('categories', 'name')
                    ->where(fn ($q) => $q->where('type', 'projects'))
                    ->ignore($projectCategory->id),
            ],
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Project category title is required.',
            'title.unique' => 'This category already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = ['name' => $request->input('title')];
        if ($request->filled('sort_order')) {
            $data['sort_order'] = (int) $request->input('sort_order');
        }

        $projectCategory->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Project category updated successfully.',
            'data' => $projectCategory,
        ]);
    }

    public function projectCategoryDestroy(ProjectCategory $projectCategory)
    {
        if ($projectCategory->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed project categories cannot be managed.',
            ], 403);
        }

        if ($projectCategory->projects()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'This category is in use. Delete or move its projects first.',
            ], 409);
        }

        $projectCategory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project category deleted successfully.',
        ]);
    }

    // ── Team Members CRUD ──────────────────────────────────────

    public function teamApiGateway(Request $request)
    {
        // When visited directly in a browser, serve the admin
        // management view with add / update / delete controls.
        // JS/API calls (Accept: application/json) get the data list.
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->teamIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->teamView();
    }

    public function teamView()
    {
        return view('admin.team');
    }

    public function teamIndex(Request $request)
    {
        $query = TeamMember::where('seed', false);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
            });
        }

        $members = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $members->items(),
            'pagination' => [
                'total' => $members->total(),
                'per_page' => $members->perPage(),
                'current_page' => $members->currentPage(),
                'last_page' => $members->lastPage(),
            ],
        ]);
    }

    public function teamStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'image' => 'required|image|mimes:png,jpg,jpeg,webp,jfif|max:2048',
            'facebook' => 'nullable|string|max:500',
            'instagram' => 'nullable|string|max:500',
            'linkedin' => 'nullable|string|max:500',
            'x' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Member name is required.',
            'role.required' => 'Role is required.',
            'label.required' => 'Label is required.',
            'image.required' => 'Member photo is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, WebP, or JFIF.',
            'image.max' => 'Image must not exceed 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/home/team'), $filename);
            $data['image'] = '/images/home/team/'.$filename;
        }

        $member = TeamMember::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Team member created successfully.',
            'data' => $member,
        ], 201);
    }

    public function teamShow(TeamMember $teamMember)
    {
        if ($teamMember->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed team members cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $teamMember,
        ]);
    }

    public function teamUpdate(Request $request, TeamMember $teamMember)
    {
        if ($teamMember->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed team members cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp,jfif|max:2048',
            'facebook' => 'nullable|string|max:500',
            'instagram' => 'nullable|string|max:500',
            'linkedin' => 'nullable|string|max:500',
            'x' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Member name is required.',
            'role.required' => 'Role is required.',
            'label.required' => 'Label is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, WebP, or JFIF.',
            'image.max' => 'Image must not exceed 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('image')) {
            if ($teamMember->image && file_exists(public_path($teamMember->image))) {
                unlink(public_path($teamMember->image));
            }
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/home/team'), $filename);
            $data['image'] = '/images/home/team/'.$filename;
        } else {
            unset($data['image']);
        }

        $teamMember->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Team member updated successfully.',
            'data' => $teamMember,
        ]);
    }

    public function teamDestroy(TeamMember $teamMember)
    {
        if ($teamMember->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed team members cannot be managed.',
            ], 403);
        }

        if ($teamMember->image && file_exists(public_path($teamMember->image))) {
            unlink(public_path($teamMember->image));
        }
        $teamMember->delete();

        return response()->json([
            'success' => true,
            'message' => 'Team member deleted successfully.',
        ]);
    }

    // ── Hero Slides CRUD ─────────────────────────────────────

    public function heroSlideApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->heroSlideIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->heroSlideView();
    }

    public function heroSlideView()
    {
        return view('admin.hero');
    }

    public function heroSlideIndex(Request $request)
    {
        $query = HeroSlide::where('seed', false);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%");
            });
        }

        $slides = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $slides->items(),
            'pagination' => [
                'total' => $slides->total(),
                'per_page' => $slides->perPage(),
                'current_page' => $slides->currentPage(),
                'last_page' => $slides->lastPage(),
            ],
        ]);
    }

    public function heroSlideStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subtitle' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'required|string|max:500',
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
            'sort_order' => 'nullable|integer|min:1',
            'crop_position' => 'nullable|string|in:top,top-left,top-center,top-right,left,center,center-left,center-right,right,bottom,bottom-left,bottom-center,bottom-right',
        ], [
            'subtitle.required' => 'Subtitle is required.',
            'title.required' => 'Title is required.',
            'link.required' => 'Link is required.',
            'link.max' => 'Link must not exceed 500 characters.',
            'image.required' => 'Hero image is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
            'crop_position.in' => 'Invalid crop position selected.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;

        if ($request->hasFile('image')) {
            $data['image'] = $this->cropHeroImage($request->file('image'), $data['crop_position'] ?? 'center');
        }

        unset($data['crop_position']);

        $slide = HeroSlide::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Hero slide created successfully.',
            'data' => $slide,
        ], 201);
    }

    public function heroSlideShow(HeroSlide $heroSlide)
    {
        if ($heroSlide->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed hero slides cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $heroSlide,
        ]);
    }

    public function heroSlideUpdate(Request $request, HeroSlide $heroSlide)
    {
        if ($heroSlide->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed hero slides cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'subtitle' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'required|string|max:500',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'sort_order' => 'nullable|integer|min:1',
            'crop_position' => 'nullable|string|in:top,top-left,top-center,top-right,left,center,center-left,center-right,right,bottom,bottom-left,bottom-center,bottom-right',
        ], [
            'subtitle.required' => 'Subtitle is required.',
            'title.required' => 'Title is required.',
            'link.required' => 'Link is required.',
            'link.max' => 'Link must not exceed 500 characters.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
            'crop_position.in' => 'Invalid crop position selected.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('image')) {
            if ($heroSlide->image && file_exists(public_path($heroSlide->image))) {
                unlink(public_path($heroSlide->image));
            }
            $data['image'] = $this->cropHeroImage($request->file('image'), $data['crop_position'] ?? 'center');
        } else {
            unset($data['image']);
        }

        unset($data['crop_position']);

        $heroSlide->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Hero slide updated successfully.',
            'data' => $heroSlide,
        ]);
    }

    public function heroSlideDestroy(HeroSlide $heroSlide)
    {
        if ($heroSlide->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed hero slides cannot be managed.',
            ], 403);
        }

        if ($heroSlide->image && file_exists(public_path($heroSlide->image))) {
            unlink(public_path($heroSlide->image));
        }
        $heroSlide->delete();

        return response()->json([
            'success' => true,
            'message' => 'Hero slide deleted successfully.',
        ]);
    }

    /**
     * Scale the uploaded hero image to cover the exact 1048 x 950 canvas used
     * by the hero-v2 slides, then keep the section chosen by the admin:
     * top / center / bottom vertically and left / center / right horizontally
     * (e.g. "top-left", "center", "bottom-right"). Defaults to "center".
     */
    private function cropHeroImage(\Illuminate\Http\UploadedFile $file, string $position = 'center')
    {
        $width = 1048;
        $height = 950;

        $tempPath = $file->getRealPath();

        [$srcW, $srcH, $type] = getimagesize($tempPath);

        $src = match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($tempPath),
            IMAGETYPE_PNG => imagecreatefrompng($tempPath),
            IMAGETYPE_WEBP => imagecreatefromwebp($tempPath),
            default => null,
        };

        if (! $src) {
            abort(422, 'Unsupported image format.');
        }

        // Apply the EXIF orientation stored in camera JPEGs before cropping,
        // otherwise GD renders the photo sideways and crops the wrong area.
        if ($type === IMAGETYPE_JPEG) {
            $orientation = $this->readExifOrientation($tempPath);
            if (in_array($orientation, [3, 6, 8], true)) {
                $src = match ($orientation) {
                    3 => imagerotate($src, 180, 0),
                    6 => imagerotate($src, -90, 0),
                    8 => imagerotate($src, 90, 0),
                };
                $srcW = imagesx($src);
                $srcH = imagesy($src);
            }
        }

        $scale = max($width / $srcW, $height / $srcH);
        $newW = max(1, (int) round($srcW * $scale));
        $newH = max(1, (int) round($srcH * $scale));

        $parts = explode('-', $position);
        $vertical = $parts[0] ?? 'center';
        $horizontal = $parts[1] ?? 'center';

        $srcX = match ($horizontal) {
            'left' => 0,
            'right' => max(0, $newW - $width),
            default => (int) floor(($newW - $width) / 2),
        };

        $srcY = match ($vertical) {
            'top' => 0,
            'bottom' => max(0, $newH - $height),
            default => (int) floor(($newH - $height) / 2),
        };

        $resized = imagecreatetruecolor($newW, $newH);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefill($resized, 0, 0, $transparent);
        imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $srcW, $srcH);

        $dst = imagecreatetruecolor($width, $height);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $dstTransparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefill($dst, 0, 0, $dstTransparent);

        imagecopyresampled($dst, $resized, 0, 0, $srcX, $srcY, $width, $height, $width, $height);

        imagedestroy($src);
        imagedestroy($resized);

        $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
        $dir = public_path('images/home/hero');

        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $path = $dir.'/'.$filename;

        match ($type) {
            IMAGETYPE_JPEG => imagejpeg($dst, $path, 90),
            IMAGETYPE_PNG => imagepng($dst, $path, 6),
            IMAGETYPE_WEBP => imagewebp($dst, $path, 90),
            default => null,
        };

        imagedestroy($dst);

        return '/images/home/hero/'.$filename;
    }

    /**
     * Read the EXIF Orientation tag (0x0112) from a JPEG without relying on
     * the PHP "exif" extension. Camera photos embed this so GD must rotate
     * the image before cropping. Returns 1 (normal) by default.
     */
    private function readExifOrientation(string $filePath): int
    {
        $data = @file_get_contents($filePath);
        if ($data === false || strlen($data) < 4) {
            return 1;
        }

        $pos = 2;
        $length = strlen($data);

        while ($pos + 4 <= $length) {
            if (ord($data[$pos]) !== 0xFF) {
                $pos++;
                continue;
            }

            $marker = ord($data[$pos + 1]);

            if ($marker === 0x01 || ($marker >= 0xD0 && $marker <= 0xD7)) {
                $pos += 2;
                continue;
            }

            $segLen = (ord($data[$pos + 2]) << 8) | ord($data[$pos + 3]);
            if ($segLen < 2) {
                break;
            }

            if ($marker === 0xE1 && $segLen >= 8
                && substr($data, $pos + 4, 4) === 'Exif'
                && ord($data[$pos + 8]) === 0x00
                && ord($data[$pos + 9]) === 0x00) {
                $tiff = $pos + 10;

                if ($tiff + 8 > $length) {
                    return 1;
                }

                $little = substr($data, $tiff, 2) === 'II';
                $uint32 = function (int $offset) use ($data, $little, $length): int {
                    if ($offset + 4 > $length) {
                        return 0;
                    }

                    $bytes = substr($data, $offset, 4);

                    return $little
                        ? ord($bytes[0]) | (ord($bytes[1]) << 8) | (ord($bytes[2]) << 16) | (ord($bytes[3]) << 24)
                        : (ord($bytes[0]) << 24) | (ord($bytes[1]) << 16) | (ord($bytes[2]) << 8) | ord($bytes[3]);
                };

                $ifd0Offset = $uint32($tiff + 4);
                $numEntries = $ifd0Offset > 0 && $tiff + $ifd0Offset + 2 <= $length
                    ? ord($data[$tiff + $ifd0Offset]) | (ord($data[$tiff + $ifd0Offset + 1]) << 8)
                    : 0;

                for ($entry = 0; $entry < $numEntries; $entry++) {
                    $entryStart = $tiff + $ifd0Offset + 2 + ($entry * 12);
                    if ($entryStart + 12 > $length) {
                        break;
                    }

                    $tag = ord($data[$entryStart]) | (ord($data[$entryStart + 1]) << 8);

                    if ($tag === 0x0112) {
                        return ord($data[$entryStart + 8]) | (ord($data[$entryStart + 9]) << 8);
                    }
                }

                return 1;
            }

            $pos += 2 + $segLen;
        }

        return 1;
    }

    /**
     * Generate a unique URL-friendly slug for a blog post title.
     */
    private function makeBlogSlug(string $title, ?int $ignoreId = null): string
    {
        $base = \Illuminate\Support\Str::slug($title, '-') ?: 'post';
        $slug = $base;
        $i = 2;

        while (BlogPost::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->pluck('slug')
            ->contains($slug)) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    // ── Icons CRUD ─────────────────────────────────────────

    public function iconApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->iconIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->iconView();
    }

    public function iconView()
    {
        return view('admin.icons');
    }

    public function iconIndex(Request $request)
    {
        $icons = Icon::where('seed', false)
            ->withCount('domainHostingPlans')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $icons->items(),
            'pagination' => [
                'total' => $icons->total(),
                'per_page' => $icons->perPage(),
                'current_page' => $icons->currentPage(),
                'last_page' => $icons->lastPage(),
            ],
        ]);
    }

    public function iconOptions()
    {
        return response()->json([
            'success' => true,
            'data' => Icon::where('seed', false)
                ->orderBy('sort_order')
                ->orderBy('title')
                ->get(['id', 'title', 'image']),
        ]);
    }

    public function iconStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Icon title is required.',
            'image.required' => 'Icon image is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;

        $file = $request->file('image');
        $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('images/icons'), $filename);
        $data['image'] = '/images/icons/'.$filename;

        $icon = Icon::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Icon added successfully.',
            'data' => $icon,
        ], 201);
    }

    public function iconShow(Icon $icon)
    {
        if ($icon->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed icons cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $icon,
        ]);
    }

    public function iconUpdate(Request $request, Icon $icon)
    {
        if ($icon->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed icons cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Icon title is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('image')) {
            if ($icon->image && file_exists(public_path($icon->image))) {
                unlink(public_path($icon->image));
            }
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/icons'), $filename);
            $data['image'] = '/images/icons/'.$filename;
        } else {
            unset($data['image']);
        }

        $icon->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Icon updated successfully.',
            'data' => $icon,
        ]);
    }

    public function iconDestroy(Icon $icon)
    {
        if ($icon->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed icons cannot be managed.',
            ], 403);
        }

        $inUse = $icon->domainHostingPlans()->count();

        if ($inUse > 0) {
            return response()->json([
                'success' => false,
                'message' => "This icon is in use by {$inUse} domain & hosting plan(s). Remove it from those plans first.",
            ], 409);
        }

        if ($icon->image && file_exists(public_path($icon->image))) {
            unlink(public_path($icon->image));
        }

        $icon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Icon deleted successfully.',
        ]);
    }

    // ── Gallery Images CRUD ─────────────────────────────────

    public function galleryApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->galleryIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->galleryView();
    }

    public function galleryView()
    {
        return view('admin.gallery');
    }

    public function galleryIndex(Request $request)
    {
        $query = GalleryImage::where('seed', false);

        $images = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $images->items(),
            'pagination' => [
                'total' => $images->total(),
                'per_page' => $images->perPage(),
                'current_page' => $images->currentPage(),
                'last_page' => $images->lastPage(),
            ],
        ]);
    }

    public function galleryStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'image.required' => 'Gallery image is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/pages/gallery'), $filename);
            $data['image'] = '/images/pages/gallery/'.$filename;
        }

        $image = GalleryImage::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Gallery image added successfully.',
            'data' => $image,
        ], 201);
    }

    public function galleryShow(GalleryImage $galleryImage)
    {
        if ($galleryImage->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed gallery images cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $galleryImage,
        ]);
    }

    public function galleryUpdate(Request $request, GalleryImage $galleryImage)
    {
        if ($galleryImage->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed gallery images cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('image')) {
            if ($galleryImage->image && file_exists(public_path($galleryImage->image))) {
                unlink(public_path($galleryImage->image));
            }
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/pages/gallery'), $filename);
            $data['image'] = '/images/pages/gallery/'.$filename;
        } else {
            unset($data['image']);
        }

        $galleryImage->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Gallery image updated successfully.',
            'data' => $galleryImage,
        ]);
    }

    public function galleryDestroy(GalleryImage $galleryImage)
    {
        if ($galleryImage->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed gallery images cannot be managed.',
            ], 403);
        }

        if ($galleryImage->image && file_exists(public_path($galleryImage->image))) {
            unlink(public_path($galleryImage->image));
        }
        $galleryImage->delete();

        return response()->json([
            'success' => true,
            'message' => 'Gallery image deleted successfully.',
        ]);
    }

    // ── Blog Posts CRUD ────────────────────────────────────

    public function blogApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->blogIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->blogView();
    }

    public function blogView()
    {
        return view('admin.blogs');
    }

    public function blogIndex(Request $request)
    {
        $query = BlogPost::where('seed', false);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $posts = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $posts->items(),
            'pagination' => [
                'total' => $posts->total(),
                'per_page' => $posts->perPage(),
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
            ],
        ]);
    }

    public function blogStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
            'description' => 'nullable|string',
            'author' => 'nullable|string|max:255',
            'published_date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Post title is required.',
            'category.required' => 'Category is required.',
            'image.required' => 'Blog image is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
            'published_date.date' => 'Please enter a valid date.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;
        $data['slug'] = $this->makeBlogSlug($data['title']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/home/blog'), $filename);
            $data['image'] = '/images/home/blog/'.$filename;
        }

        $post = BlogPost::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Blog post created successfully.',
            'data' => $post,
        ], 201);
    }

    public function blogShow(BlogPost $blogPost)
    {
        if ($blogPost->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed blog posts cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $blogPost,
        ]);
    }

    public function blogUpdate(Request $request, BlogPost $blogPost)
    {
        if ($blogPost->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed blog posts cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'description' => 'nullable|string',
            'author' => 'nullable|string|max:255',
            'published_date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Post title is required.',
            'category.required' => 'Category is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
            'published_date.date' => 'Please enter a valid date.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if (! $blogPost->slug || $data['title'] !== $blogPost->title) {
            $data['slug'] = $this->makeBlogSlug($data['title'], $blogPost->id);
        }

        if ($request->hasFile('image')) {
            if ($blogPost->image && file_exists(public_path($blogPost->image))) {
                unlink(public_path($blogPost->image));
            }
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/home/blog'), $filename);
            $data['image'] = '/images/home/blog/'.$filename;
        } else {
            unset($data['image']);
        }

        $blogPost->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Blog post updated successfully.',
            'data' => $blogPost,
        ]);
    }

    public function blogDestroy(BlogPost $blogPost)
    {
        if ($blogPost->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed blog posts cannot be managed.',
            ], 403);
        }

        if ($blogPost->image && file_exists(public_path($blogPost->image))) {
            unlink(public_path($blogPost->image));
        }
        $blogPost->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog post deleted successfully.',
        ]);
    }

    // ── Pricing Plans CRUD ─────────────────────────────────

    public function pricingApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->pricingIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->pricingView();
    }

    public function pricingView()
    {
        return view('admin.pricing-plans');
    }

    public function pricingIndex(Request $request)
    {
        $query = PricingPlan::where('seed', false);

        if (Schema::hasColumn('pricing_plans', 'category_id')) {
            $query->with('category');

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }
        }

        $plans = $query->orderBy('sort_order')->orderBy('id')->get();

        return response()->json([
            'success' => true,
            'data' => $plans,
        ]);
    }

    public function pricingStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', 'pricing')],
            'link' => 'nullable|string|max:1000',
            'button_text' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'period' => ['nullable', 'string', Rule::in(['/Monthly', '/Yearly', 'Monthly', 'Yearly', 'monthly', 'yearly'])],
            'features' => 'nullable|string',
            'featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
            'name.required' => 'Plan name is required.',
            'price.required' => 'Price is required.',
            'period.in' => 'Please select Monthly or Yearly.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $this->buildPricingData($validator->validated());
        $data['seed'] = false;

        $plan = PricingPlan::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Pricing plan created successfully.',
            'data' => $plan,
        ], 201);
    }

    public function pricingShow(PricingPlan $pricingPlan)
    {
        if ($pricingPlan->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed pricing plans cannot be managed.',
            ], 403);
        }

        if (Schema::hasColumn('pricing_plans', 'category_id')) {
            $pricingPlan->load('category');
        }

        return response()->json([
            'success' => true,
            'data' => $pricingPlan,
        ]);
    }

    public function pricingUpdate(Request $request, PricingPlan $pricingPlan)
    {
        if ($pricingPlan->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed pricing plans cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', 'pricing')],
            'link' => 'nullable|string|max:1000',
            'button_text' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'period' => ['nullable', 'string', Rule::in(['/Monthly', '/Yearly', 'Monthly', 'Yearly', 'monthly', 'yearly'])],
            'features' => 'nullable|string',
            'featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
            'name.required' => 'Plan name is required.',
            'price.required' => 'Price is required.',
            'period.in' => 'Please select Monthly or Yearly.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $pricingPlan->update($this->buildPricingData($validator->validated()));

        return response()->json([
            'success' => true,
            'message' => 'Pricing plan updated successfully.',
            'data' => $pricingPlan,
        ]);
    }

    public function pricingDestroy(PricingPlan $pricingPlan)
    {
        if ($pricingPlan->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed pricing plans cannot be managed.',
            ], 403);
        }

        $pricingPlan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pricing plan deleted successfully.',
        ]);
    }

    private function buildPricingData(array $data): array
    {
        // Until the live SQL adds pricing_plans.category_id / link, drop
        // those fields so plan create/update keep working.
        if (! Schema::hasColumn('pricing_plans', 'category_id')) {
            unset($data['category_id']);
        }

        if (! Schema::hasColumn('pricing_plans', 'link')) {
            unset($data['link']);
        }

        if (! Schema::hasColumn('pricing_plans', 'button_text')) {
            unset($data['button_text']);
        }

        $data['featured'] = isset($data['featured']) && $data['featured'];

        // Normalize the billing period to the canonical /Monthly or /Yearly.
        if (array_key_exists('period', $data)) {
            $period = is_string($data['period'] ?? null) ? trim($data['period']) : '';
            if ($period === '') {
                $data['period'] = null;
            } elseif (stripos($period, 'year') !== false) {
                $data['period'] = '/Yearly';
            } elseif (stripos($period, 'month') !== false) {
                $data['period'] = '/Monthly';
            }
        }

        if (isset($data['features']) && is_string($data['features'])) {
            $lines = array_filter(array_map('trim', explode("\n", $data['features'])), fn ($line) => $line !== '');
            $data['features'] = array_values($lines);
        }

        return $data;
    }

    // ── Internet Hero Slides CRUD ────────────────────────────

    public function internetHeroSlideApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->internetHeroSlideIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->internetHeroSlideView();
    }

    public function internetHeroSlideView()
    {
        return view('admin.internet-hero-slides');
    }

    public function internetHeroSlideIndex(Request $request)
    {
        $query = InternetHeroSlide::where('seed', false);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%");
            });
        }

        $slides = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $slides->items(),
            'pagination' => [
                'total' => $slides->total(),
                'per_page' => $slides->perPage(),
                'current_page' => $slides->currentPage(),
                'last_page' => $slides->lastPage(),
            ],
        ]);
    }

    private function internetHeroSlideRules(bool $creating): array
    {
        return [
            'subtitle' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'alt' => 'nullable|string|max:255',
            'image' => ($creating ? 'required' : 'nullable').'|image|mimes:png,jpg,jpeg,webp|max:5120',
            'sort_order' => 'nullable|integer|min:1',
        ];
    }

    private function moveInternetHeroSlideImage(\Illuminate\Http\UploadedFile $file): string
    {
        $directory = public_path('images/internet/hero-slides');
        if (! file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return '/images/internet/hero-slides/'.$filename;
    }

    private function deleteInternetHeroSlideImage(?string $image): void
    {
        if ($image && str_starts_with($image, '/images/internet/hero-slides/') && file_exists(public_path($image))) {
            unlink(public_path($image));
        }
    }

    public function internetHeroSlideStore(Request $request)
    {
        $validator = Validator::make($request->all(), $this->internetHeroSlideRules(true), [
            'image.required' => 'Slide image is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;

        if ($request->hasFile('image')) {
            $data['image'] = $this->moveInternetHeroSlideImage($request->file('image'));
        }

        $slide = InternetHeroSlide::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Internet hero slide created successfully.',
            'data' => $slide,
        ], 201);
    }

    public function internetHeroSlideShow(InternetHeroSlide $internetHeroSlide)
    {
        if ($internetHeroSlide->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed internet hero slides cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $internetHeroSlide,
        ]);
    }

    public function internetHeroSlideUpdate(Request $request, InternetHeroSlide $internetHeroSlide)
    {
        if ($internetHeroSlide->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed internet hero slides cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), $this->internetHeroSlideRules(false), [
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('image')) {
            $this->deleteInternetHeroSlideImage($internetHeroSlide->image);
            $data['image'] = $this->moveInternetHeroSlideImage($request->file('image'));
        } else {
            unset($data['image']);
        }

        $internetHeroSlide->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Internet hero slide updated successfully.',
            'data' => $internetHeroSlide,
        ]);
    }

    public function internetHeroSlideDestroy(InternetHeroSlide $internetHeroSlide)
    {
        if ($internetHeroSlide->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed internet hero slides cannot be managed.',
            ], 403);
        }

        $this->deleteInternetHeroSlideImage($internetHeroSlide->image);
        $internetHeroSlide->delete();

        return response()->json([
            'success' => true,
            'message' => 'Internet hero slide deleted successfully.',
        ]);
    }

    // ── Domain & Hosting Plans CRUD ─────────────────────────

    public function domainHostingPlanApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->domainHostingPlanIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->domainHostingPlanView();
    }

    public function domainHostingPlanView()
    {
        return view('admin.domain-hosting-plans');
    }

    public function domainHostingPlanIndex(Request $request)
    {
        $query = DomainHostingPlan::where('seed', false)->with(['category', 'icon']);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $plans = $query
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $plans,
        ]);
    }

    public function domainHostingPlanStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', 'domain-hosting')],
            'icon_id' => ['nullable', 'integer', Rule::exists('icons', 'id')],
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'price' => 'required|string|max:255',
            'price_prefix' => 'nullable|string|max:100',
            'period' => 'nullable|string|max:100',
            'features' => 'nullable|string',
            'link' => 'nullable|string|max:1000',
            'button_text' => 'nullable|string|max:255',
            'featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
            'name.required' => 'Plan name is required.',
            'price.required' => 'Price is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $this->buildDomainHostingPlanData($validator->validated());
        $data['seed'] = false;

        $plan = DomainHostingPlan::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Domain & hosting plan created successfully.',
            'data' => $plan,
        ], 201);
    }

    public function domainHostingPlanShow(DomainHostingPlan $domainHostingPlan)
    {
        if ($domainHostingPlan->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed domain & hosting plans cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $domainHostingPlan,
        ]);
    }

    public function domainHostingPlanUpdate(Request $request, DomainHostingPlan $domainHostingPlan)
    {
        if ($domainHostingPlan->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed domain & hosting plans cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', 'domain-hosting')],
            'icon_id' => ['nullable', 'integer', Rule::exists('icons', 'id')],
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'price' => 'required|string|max:255',
            'price_prefix' => 'nullable|string|max:100',
            'period' => 'nullable|string|max:100',
            'features' => 'nullable|string',
            'link' => 'nullable|string|max:1000',
            'button_text' => 'nullable|string|max:255',
            'featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
            'name.required' => 'Plan name is required.',
            'price.required' => 'Price is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $domainHostingPlan->update($this->buildDomainHostingPlanData($validator->validated()));

        return response()->json([
            'success' => true,
            'message' => 'Domain & hosting plan updated successfully.',
            'data' => $domainHostingPlan,
        ]);
    }

    public function domainHostingPlanDestroy(DomainHostingPlan $domainHostingPlan)
    {
        if ($domainHostingPlan->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed domain & hosting plans cannot be managed.',
            ], 403);
        }

        $domainHostingPlan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Domain & hosting plan deleted successfully.',
        ]);
    }

    private function buildDomainHostingPlanData(array $data): array
    {
        if (! Schema::hasColumn('domain_hosting_plans', 'button_text')) {
            unset($data['button_text']);
        }

        if (! Schema::hasColumn('domain_hosting_plans', 'icon_id')) {
            unset($data['icon_id']);
        }

        $data['featured'] = isset($data['featured']) && $data['featured'];
        if (isset($data['features']) && is_string($data['features'])) {
            $lines = array_filter(array_map('trim', explode("\n", $data['features'])), fn ($line) => $line !== '');
            $data['features'] = array_values($lines);
        }

        return $data;
    }

    // ── Testimonials CRUD ─────────────────────────────────

    public function testimonialApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->testimonialIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->testimonialView();
    }

    public function testimonialView()
    {
        return view('admin.testimonials');
    }

    public function testimonialIndex(Request $request)
    {
        $query = Testimonial::where('seed', false);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%")
                    ->orWhere('quote', 'like', "%{$search}%");
            });
        }

        $testimonials = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $testimonials->items(),
            'pagination' => [
                'total' => $testimonials->total(),
                'per_page' => $testimonials->perPage(),
                'current_page' => $testimonials->currentPage(),
                'last_page' => $testimonials->lastPage(),
            ],
        ]);
    }

    public function testimonialStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'quote' => 'required|string',
            'avatar' => 'nullable|image|mimes:png,jpg,jpeg,webp,jfif|max:2048',
            'rating' => 'nullable|integer|min:1|max:5',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Client name is required.',
            'quote.required' => 'Testimonial text is required.',
            'avatar.image' => 'File must be an image.',
            'avatar.mimes' => 'Image must be PNG, JPG, JPEG, WebP, or JFIF.',
            'avatar.max' => 'Image must not exceed 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;
        $data['rating'] = (int) $request->input('rating', 5);

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/home/testimonials'), $filename);
            $data['avatar'] = '/images/home/testimonials/'.$filename;
        }

        $testimonial = Testimonial::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Testimonial created successfully.',
            'data' => $testimonial,
        ], 201);
    }

    public function testimonialShow(Testimonial $testimonial)
    {
        if ($testimonial->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed testimonials cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $testimonial,
        ]);
    }

    public function testimonialUpdate(Request $request, Testimonial $testimonial)
    {
        if ($testimonial->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed testimonials cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'quote' => 'required|string',
            'avatar' => 'nullable|image|mimes:png,jpg,jpeg,webp,jfif|max:2048',
            'rating' => 'nullable|integer|min:1|max:5',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Client name is required.',
            'quote.required' => 'Testimonial text is required.',
            'avatar.image' => 'File must be an image.',
            'avatar.mimes' => 'Image must be PNG, JPG, JPEG, WebP, or JFIF.',
            'avatar.max' => 'Image must not exceed 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['rating'] = (int) $request->input('rating', 5);

        if ($request->hasFile('avatar')) {
            if ($testimonial->avatar && str_starts_with($testimonial->avatar, '/images/home/testimonials/')
                && file_exists(public_path($testimonial->avatar))) {
                unlink(public_path($testimonial->avatar));
            }
            $file = $request->file('avatar');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/home/testimonials'), $filename);
            $data['avatar'] = '/images/home/testimonials/'.$filename;
        } else {
            unset($data['avatar']);
        }

        $testimonial->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Testimonial updated successfully.',
            'data' => $testimonial,
        ]);
    }

    public function testimonialDestroy(Testimonial $testimonial)
    {
        if ($testimonial->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed testimonials cannot be managed.',
            ], 403);
        }

        if ($testimonial->avatar && str_starts_with($testimonial->avatar, '/images/home/testimonials/')
            && file_exists(public_path($testimonial->avatar))) {
            unlink(public_path($testimonial->avatar));
        }
        $testimonial->delete();

        return response()->json([
            'success' => true,
            'message' => 'Testimonial deleted successfully.',
        ]);
    }

    // ── Footer Settings & Links ────────────────────────────

    public function footerApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->footerData();
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->footerView();
    }

    public function footerView()
    {
        return view('admin.footer');
    }

    private function footerData()
    {
        $settings = FooterSetting::query()->first()
            ?? new FooterSetting(FooterSetting::defaults());

        $links = FooterLink::query()
            ->orderBy('section')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'settings' => $settings,
            'links' => $links,
        ]);
    }

    public function footerNavigationToggle(Request $request, FooterLink $footerLink)
    {
        if ($footerLink->section !== 'navigation') {
            return response()->json([
                'success' => false,
                'message' => 'Only footer navigation links can be toggled.',
            ], 422);
        }

        $validator = Validator::make($request->all(), [
            'visible' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $footerLink->update(['is_visible' => $request->boolean('visible')]);

        return response()->json([
            'success' => true,
            'message' => $footerLink->is_visible
                ? 'Link will show in the footer.'
                : 'Link hidden from the footer.',
            'data' => $footerLink,
        ]);
    }

    public function footerUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'about_text' => 'nullable|string',
            'email' => 'nullable|string|max:255',
            'phone1' => 'nullable|string|max:100',
            'phone2' => 'nullable|string|max:100',
            'head_office_address' => 'nullable|string|max:1000',
            'branch_office_address' => 'nullable|string|max:1000',
            'facebook_url' => 'nullable|string|max:1000',
            'twitter_url' => 'nullable|string|max:1000',
            'linkedin_url' => 'nullable|string|max:1000',
            'instagram_url' => 'nullable|string|max:1000',
            'copyright_text' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $settings = FooterSetting::query()->first() ?? new FooterSetting();
        $settings->fill($validator->validated());
        $settings->save();

        return response()->json([
            'success' => true,
            'message' => 'Footer settings updated successfully.',
            'settings' => $settings,
        ]);
    }

    public function footerLinkStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'section' => 'required|string|in:bottom',
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:1000',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'section.in' => 'Only bottom bar links can be added. Use the navigation toggles to control menu items.',
            'section.required' => 'Link section is required.',
            'label.required' => 'Link label is required.',
            'url.required' => 'Link URL is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $link = FooterLink::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Footer link added successfully.',
            'data' => $link,
        ], 201);
    }

    public function footerLinkUpdate(Request $request, FooterLink $footerLink)
    {
        if ($footerLink->section !== 'bottom') {
            return response()->json([
                'success' => false,
                'message' => 'Navigation links are managed with the visibility toggles.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'section' => 'required|string|in:bottom',
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:1000',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'section.in' => 'Only bottom bar links can be updated.',
            'section.required' => 'Link section is required.',
            'label.required' => 'Link label is required.',
            'url.required' => 'Link URL is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $footerLink->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Footer link updated successfully.',
            'data' => $footerLink,
        ]);
    }

    public function footerLinkDestroy(FooterLink $footerLink)
    {
        if ($footerLink->section !== 'bottom') {
            return response()->json([
                'success' => false,
                'message' => 'Navigation links cannot be deleted, only hidden with the toggles.',
            ], 403);
        }

        $footerLink->delete();

        return response()->json([
            'success' => true,
            'message' => 'Footer link deleted successfully.',
        ]);
    }

    // ── FAQs CRUD ────────────────────────────────────────────

    public function faqApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->faqIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->faqView();
    }

    public function faqView()
    {
        return view('admin.faqs');
    }

    public function faqIndex(Request $request)
    {
        $query = Faq::query()->where('seed', false);

        $validator = Validator::make($request->all(), [
            'sort_order' => 'nullable|min:1',
        ]);

        $sortOrder = null;
        if ($validator->passes() && $request->has('sort_order')) {
            $sortOrder = $request->input('sort_order');
        }

        if ($sortOrder) {
            $query->where('sort_order', $sortOrder);
        }

        $faqs = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $faqs->items(),
            'pagination' => [
                'current_page' => $faqs->currentPage(),
                'last_page' => $faqs->lastPage(),
                'per_page' => $faqs->perPage(),
                'total' => $faqs->total(),
            ],
        ]);
    }

    public function faqShow(Faq $faq)
    {
        if ($faq->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed FAQs cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $faq,
        ]);
    }

    public function faqStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'question.required' => 'Question is required.',
            'answer.required' => 'Answer is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;

        $faq = Faq::create($data);

        return response()->json([
            'success' => true,
            'message' => 'FAQ added successfully.',
            'data' => $faq,
        ], 201);
    }

    public function faqUpdate(Request $request, Faq $faq)
    {
        if ($faq->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed FAQs cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'question.required' => 'Question is required.',
            'answer.required' => 'Answer is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $faq->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'FAQ updated successfully.',
            'data' => $faq,
        ]);
    }

    public function faqDestroy(Faq $faq)
    {
        if ($faq->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed FAQs cannot be managed.',
            ], 403);
        }

        $faq->delete();

        return response()->json([
            'success' => true,
            'message' => 'FAQ deleted successfully.',
        ]);
    }
    // ── Marquee Items CRUD ─────────────────────────────────

    public function marqueeApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->marqueeIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->marqueeView();
    }

    public function marqueeView()
    {
        return view('admin.marquee');
    }

    public function marqueeIndex(Request $request)
    {
        $query = MarqueeItem::query()->where('seed', false);

        $items = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        return response()->json([
            'success' => true,
            'data' => $items->items(),
            'pagination' => [
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
            ],
        ]);
    }

    public function marqueeShow(MarqueeItem $marqueeItem)
    {
        if ($marqueeItem->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed marquee items cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $marqueeItem,
        ]);
    }

    public function marqueeStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'text.required' => 'Text is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;

        $item = MarqueeItem::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Marquee item added successfully.',
            'data' => $item,
        ], 201);
    }

    public function marqueeUpdate(Request $request, MarqueeItem $marqueeItem)
    {
        if ($marqueeItem->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed marquee items cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'text' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'text.required' => 'Text is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $marqueeItem->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Marquee item updated successfully.',
            'data' => $marqueeItem,
        ]);
    }

    public function marqueeDestroy(MarqueeItem $marqueeItem)
    {
        if ($marqueeItem->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed marquee items cannot be managed.',
            ], 403);
        }

        $marqueeItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Marquee item deleted successfully.',
        ]);
    }

    // ── Locations CRUD ─────────────────────────────────────

    public function locationApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->locationIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->locationView();
    }

    public function locationView()
    {
        return view('admin.locations');
    }

    public function locationIndex(Request $request)
    {
        $query = Location::where('seed', false);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('region', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $locations = $query->orderBy('sort_order')->orderBy('id')->get();

        return response()->json([
            'success' => true,
            'data' => $locations,
        ]);
    }

    public function locationStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'region' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'phone1' => 'nullable|string|max:100',
            'phone2' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'directions_link' => 'nullable|url|max:1000',
            'color' => 'nullable|string|in:blue,purple,emerald,indigo,rose,amber',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Location name is required.',
            'email.email' => 'Please enter a valid email address.',
            'directions_link.url' => 'Please enter a valid URL.',
            'color.in' => 'Invalid color selected.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['seed'] = false;

        $location = Location::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Location created successfully.',
            'data' => $location,
        ], 201);
    }

    public function locationShow(Location $location)
    {
        if ($location->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed locations cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $location,
        ]);
    }

    public function locationUpdate(Request $request, Location $location)
    {
        if ($location->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed locations cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'region' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'phone1' => 'nullable|string|max:100',
            'phone2' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'directions_link' => 'nullable|url|max:1000',
            'color' => 'nullable|string|in:blue,purple,emerald,indigo,rose,amber',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Location name is required.',
            'email.email' => 'Please enter a valid email address.',
            'directions_link.url' => 'Please enter a valid URL.',
            'color.in' => 'Invalid color selected.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $location->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully.',
            'data' => $location,
        ]);
    }

    public function locationDestroy(Location $location)
    {
        if ($location->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed locations cannot be managed.',
            ], 403);
        }

        $location->delete();

        return response()->json([
            'success' => true,
            'message' => 'Location deleted successfully.',
        ]);
    }

    // ── Internet Coverage Areas CRUD ─────────────────────────

    public function coverageApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->coverageIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->coverageView();
    }

    public function coverageView()
    {
        return view('admin.coverage');
    }

    public function coverageIndex(Request $request)
    {
        $query = CoverageArea::where('seed', false);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('region', 'like', "%{$search}%");
            });
        }

        $areas = $query->orderBy('sort_order')->orderBy('id')->get();

        return response()->json([
            'success' => true,
            'data' => $areas,
        ]);
    }

    public function coverageStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'region' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'region.required' => 'Region is required.',
            'name.required' => 'Area name is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $area = CoverageArea::create([
            'region' => $request->region,
            'name' => $request->name,
            'sort_order' => (int) $request->input('sort_order', 0),
            'seed' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Coverage area created successfully.',
            'data' => $area,
        ], 201);
    }

    public function coverageShow(CoverageArea $coverage)
    {
        if ($coverage->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed coverage areas cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $coverage,
        ]);
    }

    public function coverageUpdate(Request $request, CoverageArea $coverage)
    {
        if ($coverage->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed coverage areas cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'region' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'region.required' => 'Region is required.',
            'name.required' => 'Area name is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = [
            'region' => $request->region,
            'name' => $request->name,
        ];
        if ($request->filled('sort_order')) {
            $data['sort_order'] = (int) $request->input('sort_order');
        }

        $coverage->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Coverage area updated successfully.',
            'data' => $coverage,
        ]);
    }

    public function coverageDestroy(CoverageArea $coverage)
    {
        if ($coverage->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed coverage areas cannot be managed.',
            ], 403);
        }

        $coverage->delete();

        return response()->json([
            'success' => true,
            'message' => 'Coverage area deleted successfully.',
        ]);
    }

    // ── FTP / Media Servers CRUD ──────────────────────────────

    public function ftpServerApiGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->ftpServerIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->ftpServerView();
    }

    public function ftpServerView()
    {
        return view('admin.ftp-servers');
    }

    public function ftpServerIndex(Request $request)
    {
        $query = FtpServer::where('seed', false);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('url', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        }

        $servers = $query->orderBy('sort_order')->orderBy('id')->get();

        return response()->json([
            'success' => true,
            'data' => $servers,
        ]);
    }

    public function ftpServerStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255|url',
            'type' => 'required|string|max:50',
            'description' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Server name is required.',
            'url.required' => 'Server URL is required.',
            'url.url' => 'Server URL must be a valid link (e.g. http://10.10.10.3/).',
            'type.required' => 'Server type is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $server = FtpServer::create([
            'name' => $request->name,
            'url' => $request->url,
            'type' => $request->type,
            'description' => $request->description,
            'sort_order' => (int) $request->input('sort_order', 0),
            'seed' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'FTP server created successfully.',
            'data' => $server,
        ], 201);
    }

    public function ftpServerShow(FtpServer $ftpServer)
    {
        if ($ftpServer->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed FTP servers cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $ftpServer,
        ]);
    }

    public function ftpServerUpdate(Request $request, FtpServer $ftpServer)
    {
        if ($ftpServer->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed FTP servers cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255|url',
            'type' => 'required|string|max:50',
            'description' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Server name is required.',
            'url.required' => 'Server URL is required.',
            'url.url' => 'Server URL must be a valid link (e.g. http://10.10.10.3/).',
            'type.required' => 'Server type is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = [
            'name' => $request->name,
            'url' => $request->url,
            'type' => $request->type,
            'description' => $request->description,
        ];
        if ($request->filled('sort_order')) {
            $data['sort_order'] = (int) $request->input('sort_order');
        }

        $ftpServer->update($data);

        return response()->json([
            'success' => true,
            'message' => 'FTP server updated successfully.',
            'data' => $ftpServer,
        ]);
    }

    public function ftpServerDestroy(FtpServer $ftpServer)
    {
        if ($ftpServer->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed FTP servers cannot be managed.',
            ], 403);
        }

        $ftpServer->delete();

        return response()->json([
            'success' => true,
            'message' => 'FTP server deleted successfully.',
        ]);
    }

    // ── Drag & drop ordering ──────────────────────────────────

    /**
     * Persist a new display order for any sortable admin list.
     * The frontend sends the ids of the visible page in their new
     * order plus the page offset, so items on other pages keep
     * their relative position.
     */
    public function reorder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'resource' => 'required|string',
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|distinct',
            'offset' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $resources = [
            'portfolios' => Portfolio::class,
            'project-categories' => ProjectCategory::class,
            'projects' => Project::class,
            'categories' => Category::class,
            'services' => Service::class,
            'case-studies' => CaseStudy::class,
            'team' => TeamMember::class,
            'hero-slides' => HeroSlide::class,
            'internet-hero-slides' => InternetHeroSlide::class,
            'gallery' => GalleryImage::class,
            'icons' => Icon::class,
            'blogs' => BlogPost::class,
            'pricing-plans' => PricingPlan::class,
            'domain-hosting-plans' => DomainHostingPlan::class,
            'locations' => Location::class,
            'coverage' => CoverageArea::class,
            'ftp-servers' => FtpServer::class,
            'faqs' => Faq::class,
            'testimonials' => Testimonial::class,
            'marquee' => MarqueeItem::class,
            'footer-links' => FooterLink::class,
        ];

        if (! isset($resources[$request->resource])) {
            return response()->json([
                'success' => false,
                'message' => 'Unknown resource.',
            ], 422);
        }

        $modelClass = $resources[$request->resource];
        $seedAware = in_array('seed', (new $modelClass)->getFillable(), true);
        $offset = (int) $request->input('offset', 0);

        $query = $modelClass::query()->whereIn('id', $request->ids);
        if ($seedAware) {
            $query->where('seed', false);
        }

        $ids = $query->pluck('id')->map(fn ($id) => (int) $id)->all();

        if (count($ids) !== count($request->ids)) {
            return response()->json([
                'success' => false,
                'message' => 'Some items could not be reordered.',
            ], 403);
        }

        DB::transaction(function () use ($request, $modelClass, $offset) {
            foreach ($request->ids as $index => $id) {
                $modelClass::whereKey($id)->update(['sort_order' => $offset + $index + 1]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Order updated successfully.',
        ]);
    }
}
