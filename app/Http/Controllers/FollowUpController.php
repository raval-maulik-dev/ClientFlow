<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFollowUpRequest;
use App\Http\Requests\UpdateFollowUpRequest;
use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FollowUpController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', FollowUp::class);

        $followUps = FollowUp::with(['customer', 'user'])
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->customer_id, fn ($q, $id) => $q->where('customer_id', $id))
            ->when($request->due === 'today', fn ($q) => $q->dueToday())
            ->when($request->due === 'overdue', fn ($q) => $q->overdue())
            ->when($request->due === 'upcoming', fn ($q) => $q->where('due_at', '>', now()))
            ->orderBy('due_at')
            ->paginate(20)
            ->withQueryString();

        return view('follow-ups.index', compact('followUps'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', FollowUp::class);

        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $users = User::where('tenant_id', auth()->user()->tenant_id)->orderBy('name')->get(['id', 'name']);
        $selectedCustomerId = $request->integer('customer_id') ?: null;

        return view('follow-ups.create', compact('customers', 'users', 'selectedCustomerId'));
    }

    public function store(StoreFollowUpRequest $request): RedirectResponse
    {
        Gate::authorize('create', FollowUp::class);

        $followUp = FollowUp::create($request->validated());

        $redirectBack = $request->input('redirect_to') === 'customer'
            ? route('customers.show', $followUp->customer_id)
            : route('follow-ups.index');

        return redirect($redirectBack)->with('success', 'Follow-up scheduled.');
    }

    public function edit(FollowUp $followUp): View
    {
        Gate::authorize('update', $followUp);

        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $users = User::where('tenant_id', auth()->user()->tenant_id)->orderBy('name')->get(['id', 'name']);

        return view('follow-ups.edit', compact('followUp', 'customers', 'users'));
    }

    public function update(UpdateFollowUpRequest $request, FollowUp $followUp): RedirectResponse
    {
        Gate::authorize('update', $followUp);

        $followUp->update($request->validated());

        return redirect()->route('follow-ups.index')->with('success', 'Follow-up updated.');
    }

    public function destroy(FollowUp $followUp): RedirectResponse
    {
        Gate::authorize('delete', $followUp);

        $redirectBack = url()->previous();
        $followUp->delete();

        return redirect($redirectBack)->with('success', 'Follow-up deleted.');
    }

    public function complete(FollowUp $followUp): RedirectResponse
    {
        Gate::authorize('complete', $followUp);

        $followUp->update(['status' => 'completed', 'completed_at' => now()]);

        return redirect()->back()->with('success', 'Follow-up marked as completed.');
    }

    public function skip(FollowUp $followUp): RedirectResponse
    {
        Gate::authorize('skip', $followUp);

        $followUp->update(['status' => 'skipped']);

        return redirect()->back()->with('success', 'Follow-up skipped.');
    }
}
