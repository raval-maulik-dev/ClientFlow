<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Product::class);

        $products = Product::query()
            ->when($request->search, fn ($q, $search) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")
            )
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $activeProductCount = Product::active()->count();
        $catalogUrl = route('catalog.show', auth()->user()->tenant->slug);

        return view('products.index', compact('products', 'activeProductCount', 'catalogUrl'));
    }

    public function create(): View
    {
        Gate::authorize('create', Product::class);

        return view('products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $data = $request->validated();

        $product = Product::create([
            'name'        => $data['name'],
            'slug'        => $data['slug'],
            'sku'         => $data['sku'] ?? null,
            'description' => $data['description'] ?? null,
            'price'       => $data['price'],
            'status'      => $data['status'],
            'sort_order'  => $data['sort_order'] ?? 0,
            'image_path'  => $request->hasFile('image')
                ? $request->file('image')->store('products', 'public')
                : null,
        ]);

        return redirect()->route('products.show', $product)
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product): View
    {
        Gate::authorize('view', $product);

        $salesHistory = $product->purchaseItems()
            ->with('purchase.customer')
            ->orderByDesc('id')
            ->get();

        return view('products.show', compact('product', 'salesHistory'));
    }

    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        return view('products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $imagePath = $product->image_path;
        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name'        => $data['name'],
            'slug'        => $data['slug'],
            'sku'         => $data['sku'] ?? null,
            'description' => $data['description'] ?? null,
            'price'       => $data['price'],
            'status'      => $data['status'],
            'sort_order'  => $data['sort_order'] ?? 0,
            'image_path'  => $imagePath,
        ]);

        return redirect()->route('products.show', $product)
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted.');
    }
}
