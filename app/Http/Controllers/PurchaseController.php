<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Http\Requests\UpdatePurchaseRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Purchase::class);

        $purchases = Purchase::with(['customer', 'items'])
            ->when($request->customer_id, fn ($q, $id) => $q->where('customer_id', $id))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest('purchased_at')
            ->paginate(20)
            ->withQueryString();

        return view('purchases.index', compact('purchases'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Purchase::class);

        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $products = Product::active()->orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'price']);
        $selectedCustomerId = $request->integer('customer_id') ?: null;

        return view('purchases.create', compact('customers', 'products', 'selectedCustomerId'));
    }

    public function store(StorePurchaseRequest $request): RedirectResponse
    {
        Gate::authorize('create', Purchase::class);

        $data = $request->validated();

        $totalAmount = collect($data['items'])->sum(
            fn ($item) => round($item['quantity'] * $item['unit_price'], 2)
        );

        $purchase = Purchase::create([
            'customer_id' => $data['customer_id'],
            'purchased_at' => $data['purchased_at'],
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
            'total_amount' => $totalAmount,
        ]);

        foreach ($data['items'] as $item) {
            $purchase->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => round($item['quantity'] * $item['unit_price'], 2),
            ]);
        }

        return redirect()->route('purchases.show', $purchase)
            ->with('success', 'Purchase recorded successfully.');
    }

    public function show(Purchase $purchase): View
    {
        Gate::authorize('view', $purchase);

        $purchase->load(['customer', 'items.product']);

        return view('purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase): View
    {
        Gate::authorize('update', $purchase);

        $purchase->load('items');
        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $products = Product::active()->orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'price']);

        return view('purchases.edit', compact('purchase', 'customers', 'products'));
    }

    public function update(UpdatePurchaseRequest $request, Purchase $purchase): RedirectResponse
    {
        Gate::authorize('update', $purchase);

        $data = $request->validated();

        $totalAmount = collect($data['items'])->sum(
            fn ($item) => round($item['quantity'] * $item['unit_price'], 2)
        );

        $purchase->update([
            'customer_id' => $data['customer_id'],
            'purchased_at' => $data['purchased_at'],
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
            'total_amount' => $totalAmount,
        ]);

        $purchase->items()->delete();

        foreach ($data['items'] as $item) {
            $purchase->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => round($item['quantity'] * $item['unit_price'], 2),
            ]);
        }

        return redirect()->route('purchases.show', $purchase)
            ->with('success', 'Purchase updated successfully.');
    }

    public function destroy(Purchase $purchase): RedirectResponse
    {
        Gate::authorize('delete', $purchase);

        $purchase->delete();

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase deleted.');
    }
}
