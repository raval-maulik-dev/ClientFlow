<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Services\PlanFeatures;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCatalogEnabled
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->route('slug');
        $tenant = Tenant::where('slug', $slug)->first();

        if ($tenant && ! PlanFeatures::for($tenant)->hasCatalog()) {
            abort(404);
        }

        return $next($request);
    }
}
