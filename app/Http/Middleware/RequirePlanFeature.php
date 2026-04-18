<?php

namespace App\Http\Middleware;

use App\Services\PlanFeatures;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePlanFeature
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $features = PlanFeatures::for(auth()->user()->tenant);

        $hasFeature = match ($feature) {
            'reports' => $features->hasReports(),
            'export' => $features->hasExport(),
            default => true,
        };

        if (! $hasFeature) {
            return redirect()->route('dashboard')
                ->with('plan_limit', $feature);
        }

        return $next($request);
    }
}
