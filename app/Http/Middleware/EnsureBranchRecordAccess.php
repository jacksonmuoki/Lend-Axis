<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Response;

class EnsureBranchRecordAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        // Head Office access.
        if ($user->hasAnyRole([
            'super_admin',
            'operations_manager',
        ])) {
            return $next($request);
        }

        if (!$user->branch_id) {
            abort(403, 'Branch access denied.');
        }

        foreach ($request->route()->parameters() as $parameter) {

            if (!$parameter instanceof Model) {
                continue;
            }

            if (!$parameter->getAttribute('branch_id') === null) {
                continue;
            }

            if ((int) $parameter->branch_id !== (int) $user->branch_id) {
                abort(403, 'You cannot access records belonging to another branch.');
            }
        }

        return $next($request);
    }
}