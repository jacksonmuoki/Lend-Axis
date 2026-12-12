<?php

// app/Http/Middleware/EnsureReportAccess.php

namespace App\Http\Middleware;

use App\Support\ReportAccess;
use Closure;
use Illuminate\Http\Request;

class EnsureReportAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        abort_unless($user, 403);

        // Saved reports and diagnostics are for admins only
        if ($request->routeIs('reports.custom', 'reports.custom.*', 'reports.diagnostics')) {
            abort_unless(ReportAccess::isAdmin($user), 403);
        }

        // A single report, including its CSV export
        $report = $request->route('report');

        if ($report !== null) {
            abort_unless(ReportAccess::allows($user, (string) $report), 403, 'You do not have access to this report.');
        }

        return $next($request);
    }
}