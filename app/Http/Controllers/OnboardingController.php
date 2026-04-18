<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function show(): View
    {
        return view('onboarding');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', 'string', 'max:255'],
            'business_phone' => ['required', 'string', 'max:50'],
            'business_address' => ['required', 'string', 'max:1000'],
        ]);

        $tenant = Tenant::create([
            'name' => $validated['business_name'],
            'slug' => Str::slug($validated['business_name'].'-'.Str::random(6)),
            'email' => $request->user()->email,
            'status' => 'trialing',
            'business_type' => $validated['business_type'],
            'business_phone' => $validated['business_phone'],
            'business_address' => $validated['business_address'],
        ]);

        $request->user()->update(['tenant_id' => $tenant->id, 'role' => Role::Owner]);

        return redirect()->route('dashboard');
    }
}
