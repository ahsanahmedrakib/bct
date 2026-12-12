<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperadmin
{
    /**
     * Allow the request only when the authenticated admin is a superadmin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = auth('admin')->user();

        if (! $admin || $admin->role !== 'superadmin') {
            return response()->json([
                'success' => false,
                'message' => 'Only superadmins can perform this action.',
            ], 403);
        }

        return $next($request);
    }
}
