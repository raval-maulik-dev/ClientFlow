<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CatalogEnquiryController extends Controller
{
    public function create(string $slug, string $productSlug): View|RedirectResponse
    {
        if (! Auth::guard('customer')->check()) {
            session()->put('url.intended', route('catalog.enquiry.create', [$slug, $productSlug]));

            return redirect()->route('catalog.login', $slug);
        }

        $tenant = Tenant::where('slug', $slug)->firstOrFail();
        $product = Product::withoutGlobalScopes()
            ->where('tenant_id', $tenant->id)
            ->where('slug', $productSlug)
            ->active()
            ->firstOrFail();

        return view('catalog.enquiry', compact('tenant', 'product'));
    }

    public function store(Request $request, string $slug, string $productSlug): RedirectResponse
    {
        if (! Auth::guard('customer')->check()) {
            return redirect()->route('catalog.login', $slug);
        }

        $tenant = Tenant::where('slug', $slug)->firstOrFail();
        $product = Product::withoutGlobalScopes()
            ->where('tenant_id', $tenant->id)
            ->where('slug', $productSlug)
            ->active()
            ->firstOrFail();

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $customer = Auth::guard('customer')->user();

        FollowUp::withoutGlobalScopes()->create([
            'tenant_id'   => $tenant->id,
            'customer_id' => $customer->id,
            'type'        => 'enquiry',
            'notes'       => "Product enquiry: {$product->name}\n\n{$data['message']}",
            'status'      => 'pending',
            'due_at'      => now()->addDay(),
        ]);

        return redirect()->route('catalog.product', [$slug, $productSlug])
            ->with('enquiry_sent', true);
    }
}
