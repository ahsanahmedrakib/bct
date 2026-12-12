<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function view(): View
    {
        return view('admin.admin-users');
    }

    public function index(Request $request): JsonResponse
    {
        $query = Admin::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $perPage = max(1, min((int) $request->input('per_page', 10), 100));
        $admins = $query->orderBy('id')->paginate($perPage);

        $actor = $this->actor();

        return response()->json([
            'success' => true,
            'data' => collect($admins->items())
                ->map(fn (Admin $admin) => $this->present($admin, $actor))
                ->values(),
            'pagination' => [
                'current_page' => $admins->currentPage(),
                'last_page' => $admins->lastPage(),
                'per_page' => $admins->perPage(),
                'total' => $admins->total(),
            ],
            'stats' => [
                'total' => Admin::count(),
                'superadmins' => Admin::where('role', 'superadmin')->count(),
                'admins' => Admin::where('role', 'admin')->count(),
            ],
        ]);
    }

    public function show(Admin $admin): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->present($admin, $this->actor()),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $this->actor();

        if ($actor->role !== 'superadmin') {
            return $this->forbidden('Only superadmins can add admin users.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email',
            'password' => 'required|string|min:6|max:255',
            'role' => ['required', Rule::in(['superadmin', 'admin'])],
        ], [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email is already used by another admin.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
            'role.required' => 'Role is required.',
            'role.in' => 'Role must be superadmin or admin.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $admin = Admin::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Admin user added successfully.',
            'data' => $this->present($admin, $actor),
        ], 201);
    }

    public function update(Request $request, Admin $admin): JsonResponse
    {
        $actor = $this->actor();
        $isSelf = $admin->is($actor);
        $isSuperadmin = $actor->role === 'superadmin';

        if (! $isSelf && ! $isSuperadmin) {
            return $this->forbidden('You can only update your own account.');
        }

        if ($request->filled('password') && ! $isSelf) {
            return $this->forbidden("You cannot change another admin's password.");
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($admin->id)],
            'password' => 'nullable|string|min:6|max:255',
        ];

        // Role can only be changed by a superadmin, and never on their own account.
        if ($isSuperadmin && ! $isSelf) {
            $rules['role'] = ['required', Rule::in(['superadmin', 'admin'])];
        }

        $validator = Validator::make($request->all(), $rules, [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email is already used by another admin.',
            'password.min' => 'Password must be at least 6 characters.',
            'role.required' => 'Role is required.',
            'role.in' => 'Role must be superadmin or admin.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        if (
            isset($data['role'])
            && $admin->role === 'superadmin'
            && $data['role'] !== 'superadmin'
            && Admin::where('role', 'superadmin')->count() <= 1
        ) {
            return response()->json([
                'success' => false,
                'message' => 'At least one superadmin must remain.',
            ], 422);
        }

        $admin->update($data);

        return response()->json([
            'success' => true,
            'message' => $isSelf ? 'Your account was updated successfully.' : 'Admin user updated successfully.',
            'data' => $this->present($admin->fresh(), $actor),
        ]);
    }

    public function destroy(Admin $admin): JsonResponse
    {
        $actor = $this->actor();

        if ($actor->role !== 'superadmin') {
            return $this->forbidden('Only superadmins can delete admin users.');
        }

        if ($admin->is($actor)) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account.',
            ], 422);
        }

        if ($admin->role === 'superadmin' && Admin::where('role', 'superadmin')->count() <= 1) {
            return response()->json([
                'success' => false,
                'message' => 'At least one superadmin must remain.',
            ], 422);
        }

        $admin->delete();

        return response()->json([
            'success' => true,
            'message' => 'Admin user deleted successfully.',
        ]);
    }

    private function actor(): Admin
    {
        return auth('admin')->user();
    }

    /**
     * Shape an admin record with the actions the current actor may perform.
     *
     * @return array<string, mixed>
     */
    private function present(Admin $admin, Admin $actor): array
    {
        $isSelf = $admin->is($actor);
        $isSuperadmin = $actor->role === 'superadmin';
        $isLastSuperadmin = $admin->role === 'superadmin'
            && Admin::where('role', 'superadmin')->count() <= 1;

        return [
            'id' => $admin->id,
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => $admin->role,
            'created_at' => $admin->created_at,
            'is_self' => $isSelf,
            'can_edit' => $isSelf || $isSuperadmin,
            'can_delete' => $isSuperadmin && ! $isSelf && ! $isLastSuperadmin,
        ];
    }

    private function forbidden(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 403);
    }
}
