<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Tenant;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function show(string $slug): View
    {
        $tenant = Tenant::where('slug', $slug)->firstOrFail();

        $products = Product::withoutGlobalScopes()
            ->where('tenant_id', $tenant->id)
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(24)
            ->withQueryString();

        $catalogCustomer = auth('customer')->user();
        $showPrices = $tenant->catalog_show_prices && ($catalogCustomer !== null || auth()->check());

        return view('catalog.show', compact('tenant', 'products', 'showPrices', 'catalogCustomer'));
    }

    public function product(string $slug, string $productSlug): View
    {
        $tenant = Tenant::where('slug', $slug)->firstOrFail();

        $product = Product::withoutGlobalScopes()
            ->where('tenant_id', $tenant->id)
            ->where('slug', $productSlug)
            ->active()
            ->firstOrFail();

        $catalogCustomer = auth('customer')->user();
        $showPrices = $tenant->catalog_show_prices && ($catalogCustomer !== null || auth()->check());

        return view('catalog.product', compact('tenant', 'product', 'showPrices', 'catalogCustomer'));
    }
}
