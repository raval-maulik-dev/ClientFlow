<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use App\Services\PlanFeatures;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Customer::class);

        $customers = Customer::query()
            ->when($request->search, fn ($q, $search) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create(): View|RedirectResponse
    {
        Gate::authorize('create', Customer::class);

        if ($this->isAtCustomerLimit()) {
            return redirect()->route('customers.index')
                ->with('plan_limit', 'customers');
        }

        return view('customers.create');
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        Gate::authorize('create', Customer::class);

        if ($this->isAtCustomerLimit()) {
            return redirect()->route('customers.index')
                ->with('plan_limit', 'customers');
        }

        $customer = Customer::create($request->validated());

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Customer added successfully.');
    }

    private function isAtCustomerLimit(): bool
    {
        $features = PlanFeatures::for(auth()->user()->tenant);

        return Customer::count() >= $features->maxCustomers();
    }

    public function show(Customer $customer): View
    {
        Gate::authorize('view', $customer);

        $purchases = $customer->purchases()
            ->with('items')
            ->latest('purchased_at')
            ->get();

        $followUps = $customer->followUps()
            ->with('user')
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'skipped' THEN 1 WHEN 'completed' THEN 2 ELSE 3 END")
            ->orderBy('due_at')
            ->get();

        return view('customers.show', compact('customer', 'purchases', 'followUps'));
    }

    public function edit(Customer $customer): View
    {
        Gate::authorize('update', $customer);

        return view('customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        Gate::authorize('update', $customer);

        $customer->update($request->validated());

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        Gate::authorize('delete', $customer);

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted.');
    }
}
