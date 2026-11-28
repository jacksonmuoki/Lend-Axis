<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBranchAssigned
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        // Head Office users.
        if ($user->hasAnyRole([
            'super_admin',
            'operations_manager',
        ])) {
            if (
                $user->region_id !== null ||
                $user->area_id !== null ||
                $user->branch_id !== null
            ) {
                abort(403, 'Invalid Head Office assignment.');
            }

            return $next($request);
        }

        // Regional Manager.
        if ($user->hasRole('regional_manager')) {
            if (
                !$user->region_id ||
                $user->area_id !== null ||
                $user->branch_id !== null ||
                !$user->region?->is_active
            ) {
                abort(403, 'Invalid regional assignment.');
            }

            return $next($request);
        }

        // Area Manager.
        if ($user->hasRole('area_manager')) {
            if (
                !$user->area_id ||
                $user->region_id !== null ||
                $user->branch_id !== null ||
                !$user->area?->is_active ||
                !$user->area?->region?->is_active
            ) {
                abort(403, 'Invalid area assignment.');
            }

            return $next($request);
        }

        // Branch employees.
        if (!$user->branch_id) {
            abort(403, 'Your account has no branch assignment.');
        }

        $branch = $user->branch;

        if (
            !$branch ||
            !$branch->is_active ||
            !$branch->area?->is_active ||
            !$branch->area?->region?->is_active
        ) {
            abort(403, 'Your branch or its parent organizational unit is inactive.');
        }

        if (
            $user->region_id !== null ||
            $user->area_id !== null
        ) {
            abort(403, 'Invalid branch employee assignment.');
        }

        return $next($request);
    }
}