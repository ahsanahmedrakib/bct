<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectGalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProjectsController extends Controller
{
    public function index()
    {
        $categories = $this->visibleProjectCategories();
        $visibleIds = $categories->pluck('id');

        $projects = $this->visibleProjects()
            ->filter(fn ($project) => $visibleIds->contains($project->project_category_id))
            ->map(function ($project) use ($categories) {
                $category = $categories->firstWhere('id', $project->project_category_id);

                return [
                    'title' => $project->title,
                    'image' => $project->image,
                    'category_id' => $project->project_category_id,
                    'category' => $category?->title,
                    'url' => route('pages.projects.show', $project->slug),
                ];
            })
            ->values()
            ->all();

        return view('pages.pages.projects', compact('categories', 'projects'));
    }

    public function show(Project $project)
    {
        abort_unless($this->visibleProjects()->contains('id', $project->id), 404);

        return view('pages.pages.projects-show', [
            'category' => $project->category,
            'project' => $project->load('galleryImages'),
        ]);
    }

    public function adminGateway(Request $request)
    {
        if ($request->expectsJson()) {
            if (auth('admin')->check()) {
                return $this->adminIndex($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return $this->adminView();
    }

    public function adminView()
    {
        return view('admin.projects');
    }

    public function adminIndex(Request $request)
    {
        $query = Project::where('seed', false)->with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($c) => $c->where('title', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('project_category_id')) {
            $query->where('project_category_id', $request->project_category_id);
        }

        $projects = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        $data = array_map(function ($project) {
            $project['category_title'] = $project->category?->title;
            unset($project['category']);

            return $project;
        }, $projects->items());

        return response()->json([
            'success' => true,
            'data' => $data,
            'pagination' => [
                'total' => $projects->total(),
                'per_page' => $projects->perPage(),
                'current_page' => $projects->currentPage(),
                'last_page' => $projects->lastPage(),
            ],
        ]);
    }

    public function adminStore(Request $request)
    {
        if ($request->filled('slug')) {
            $request->merge(['slug' => \Illuminate\Support\Str::slug($request->slug)]);
        }

        $validator = Validator::make($request->all(), [
            'project_category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', 'projects')],
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug',
            'description' => 'nullable|string',
            'url' => 'nullable|url|max:500',
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
            'gallery' => 'nullable|array|max:10',
            'gallery.*' => 'image|mimes:png,jpg,jpeg,webp|max:5120',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'project_category_id.required' => 'Please select a project category.',
            'project_category_id.exists' => 'Selected project category is invalid.',
            'title.required' => 'Project title is required.',
            'slug.unique' => 'This slug is already used.',
            'gallery.max' => 'You can add at most 10 gallery images.',
            'gallery.*.image' => 'Gallery files must be images.',
            'gallery.*.mimes' => 'Gallery images must be PNG, JPG, JPEG, or WebP.',
            'gallery.*.max' => 'Each gallery image must not exceed 5MB.',
            'image.required' => 'Project image is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
            'url.url' => 'Please enter a valid URL.',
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
            $dir = public_path('images/pages/projects');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['image'] = '/images/pages/projects/'.$filename;
        }

        $project = Project::create($data);
        $this->saveGallery($request, $project);

        return response()->json([
            'success' => true,
            'message' => 'Project created successfully.',
            'data' => $project->load('category', 'galleryImages'),
        ], 201);
    }

    public function adminShow(Project $project)
    {
        if ($project->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed projects cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $project->load('category', 'galleryImages'),
        ]);
    }

    public function adminUpdate(Request $request, Project $project)
    {
        if ($project->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed projects cannot be managed.',
            ], 403);
        }

        if ($request->filled('slug')) {
            $request->merge(['slug' => \Illuminate\Support\Str::slug($request->slug)]);
        }

        $validator = Validator::make($request->all(), [
            'project_category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', 'projects')],
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('projects', 'slug')->ignore($project->id)],
            'description' => 'nullable|string',
            'url' => 'nullable|url|max:500',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'gallery' => 'nullable|array|max:10',
            'gallery.*' => 'image|mimes:png,jpg,jpeg,webp|max:5120',
            'removed_gallery' => 'nullable|array',
            'removed_gallery.*' => 'integer',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'project_category_id.required' => 'Please select a project category.',
            'project_category_id.exists' => 'Selected project category is invalid.',
            'title.required' => 'Project title is required.',
            'slug.unique' => 'This slug is already used.',
            'gallery.max' => 'You can add at most 10 gallery images.',
            'gallery.*.image' => 'Gallery files must be images.',
            'gallery.*.mimes' => 'Gallery images must be PNG, JPG, JPEG, or WebP.',
            'gallery.*.max' => 'Each gallery image must not exceed 5MB.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 5MB.',
            'url.url' => 'Please enter a valid URL.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $remainingGallery = $project->galleryImages()
            ->whereNotIn('id', $request->input('removed_gallery', []))
            ->count();
        if ($remainingGallery + count($request->file('gallery', [])) > 10) {
            return response()->json([
                'success' => false,
                'errors' => ['gallery' => ['A project can have at most 10 gallery images.']],
            ], 422);
        }

        $data = $validator->validated();
        $data['description'] = $this->sanitizeRichText($data['description'] ?? null) ?: null;
        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }

        if ($request->hasFile('image')) {
            if ($project->image && file_exists(public_path($project->image))) {
                unlink(public_path($project->image));
            }
            $dir = public_path('images/pages/projects');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['image'] = '/images/pages/projects/'.$filename;
        } else {
            unset($data['image']);
        }

        $project->update($data);
        $this->deleteGalleryByIds($request->input('removed_gallery', []), $project->id);
        $this->saveGallery($request, $project);

        return response()->json([
            'success' => true,
            'message' => 'Project updated successfully.',
            'data' => $project->load('galleryImages'),
        ]);
    }

    public function adminDestroy(Project $project)
    {
        if ($project->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed projects cannot be managed.',
            ], 403);
        }

        if ($project->image && file_exists(public_path($project->image))) {
            unlink(public_path($project->image));
        }
        foreach ($project->galleryImages as $galleryImage) {
            if ($galleryImage->image && file_exists(public_path($galleryImage->image))) {
                unlink(public_path($galleryImage->image));
            }
        }
        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project deleted successfully.',
        ]);
    }

    private function saveGallery(Request $request, Project $project): void
    {
        if (! $request->hasFile('gallery')) {
            return;
        }

        $dir = public_path('images/pages/project-gallery');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $sortOrder = (int) $project->galleryImages()->max('sort_order');
        foreach ($request->file('gallery') as $file) {
            $sortOrder++;
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'_'.$sortOrder.'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $project->galleryImages()->create([
                'image' => '/images/pages/project-gallery/'.$filename,
                'sort_order' => $sortOrder,
            ]);
        }
    }

    private function deleteGalleryByIds(array $ids, int $projectId): void
    {
        if (empty($ids)) {
            return;
        }

        $images = ProjectGalleryImage::where('project_item_id', $projectId)
            ->whereIn('id', $ids)
            ->get();

        foreach ($images as $image) {
            if ($image->image && file_exists(public_path($image->image))) {
                unlink(public_path($image->image));
            }
            $image->delete();
        }
    }

    private function visibleProjectCategories()
    {
        $query = ProjectCategory::orderBy('sort_order')->orderBy('id');
        if (ProjectCategory::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        return $query->get();
    }

    private function visibleProjects()
    {
        $query = Project::orderBy('sort_order')->orderBy('id');
        if (Project::where('seed', false)->exists()) {
            $query->where('seed', false);
        }

        return $query->get();
    }

    private function perPage(Request $request): int
    {
        $sizes = [10, 25, 50, 100];
        $perPage = (int) $request->input('per_page', $request->input('size', 10));

        return in_array($perPage, $sizes, true) ? $perPage : 10;
    }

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
}
