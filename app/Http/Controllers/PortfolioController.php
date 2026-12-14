<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolioQuery = Portfolio::with('category')->orderBy('sort_order')->orderBy('id');
        if (Portfolio::where('seed', false)->exists()) {
            $portfolioQuery->where('seed', false);
        }

        $portfolios = $portfolioQuery->get();

        $categoryIds = $portfolios->pluck('category_id')->filter()->unique();
        $categories = Category::whereIn('id', $categoryIds)->where('type', 'web')->orderBy('sort_order')->orderBy('name')->get();

        return view('pages.web.portfolio', compact('portfolios', 'categories'));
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
        return view('admin.portfolio');
    }

    public function adminIndex(Request $request)
    {
        $query = Portfolio::where('seed', false)->with('category');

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

        $portfolios = $query->orderBy('sort_order')->orderBy('id')->paginate($this->perPage($request));

        $data = array_map(function ($portfolio) {
            $portfolio['category_name'] = $portfolio->category?->name;
            unset($portfolio['category']);

            return $portfolio;
        }, $portfolios->items());

        return response()->json([
            'success' => true,
            'data' => $data,
            'pagination' => [
                'total' => $portfolios->total(),
                'per_page' => $portfolios->perPage(),
                'current_page' => $portfolios->currentPage(),
                'last_page' => $portfolios->lastPage(),
            ],
        ]);
    }

    public function adminStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'url' => 'nullable|url|max:500',
            'description' => 'nullable|string',
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', 'web')],
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Portfolio title is required.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
            'image.required' => 'Portfolio image is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 2MB.',
            'url.url' => 'Please enter a valid URL.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['description'] = $this->sanitizeRichText($data['description'] ?? null) ?: null;
        $data['seed'] = false;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/web/portfolio'), $filename);
            $data['image'] = '/images/web/portfolio/'.$filename;
        }

        $portfolio = Portfolio::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Portfolio created successfully.',
            'data' => $portfolio->load('category'),
        ], 201);
    }

    public function adminShow(Portfolio $portfolio)
    {
        if ($portfolio->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed portfolio items cannot be managed.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $portfolio->load('category'),
        ]);
    }

    public function adminUpdate(Request $request, Portfolio $portfolio)
    {
        if ($portfolio->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed portfolio items cannot be managed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'url' => 'nullable|url|max:500',
            'description' => 'nullable|string',
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', 'web')],
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'sort_order' => 'nullable|integer|min:1',
        ], [
            'title.required' => 'Portfolio title is required.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WebP.',
            'image.max' => 'Image must not exceed 2MB.',
            'url.url' => 'Please enter a valid URL.',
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
            if ($portfolio->image && file_exists(public_path($portfolio->image))) {
                unlink(public_path($portfolio->image));
            }
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/web/portfolio'), $filename);
            $data['image'] = '/images/web/portfolio/'.$filename;
        } else {
            unset($data['image']);
        }

        $portfolio->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Portfolio updated successfully.',
            'data' => $portfolio,
        ]);
    }

    public function adminDestroy(Portfolio $portfolio)
    {
        if ($portfolio->seed) {
            return response()->json([
                'success' => false,
                'message' => 'Seed portfolio items cannot be managed.',
            ], 403);
        }

        if ($portfolio->image && file_exists(public_path($portfolio->image))) {
            unlink(public_path($portfolio->image));
        }
        $portfolio->delete();

        return response()->json([
            'success' => true,
            'message' => 'Portfolio deleted successfully.',
        ]);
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
