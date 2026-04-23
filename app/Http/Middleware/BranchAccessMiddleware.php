<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BranchAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $branchId = $request->route('branch')?->id
            ?? $request->route('branch')
            ?? $request->input('branch_id');

        if ($branchId && !$user->canAccessBranch($branchId)) {
            abort(403, 'You do not have access to this branch.');
        }

        return $next($request);
    }
}