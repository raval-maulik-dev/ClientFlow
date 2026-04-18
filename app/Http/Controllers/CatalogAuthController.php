<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CatalogAuthController extends Controller
{
    public function showLogin(string $slug): View|RedirectResponse
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('catalog.show', $slug);
        }

        $tenant = Tenant::where('slug', $slug)->firstOrFail();

        return view('catalog.login', compact('tenant'));
    }

    public function login(Request $request, string $slug): RedirectResponse
    {
        $tenant = Tenant::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $customer = Customer::withoutGlobalScopes()
            ->where('tenant_id', $tenant->id)
            ->where('email', $data['email'])
            ->first();

        if (! $customer || ! $customer->canLogin() || ! Hash::check($data['password'], $customer->password)) {
            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }

        Auth::guard('customer')->login($customer, $request->boolean('remember'));

        return redirect()->intended(route('catalog.show', $slug));
    }

    public function showRegister(string $slug): View|RedirectResponse
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('catalog.show', $slug);
        }

        $tenant = Tenant::where('slug', $slug)->firstOrFail();

        return view('catalog.register', compact('tenant'));
    }

    public function register(Request $request, string $slug): RedirectResponse
    {
        $tenant = Tenant::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $existing = Customer::withoutGlobalScopes()
            ->where('tenant_id', $tenant->id)
            ->where('email', $data['email'])
            ->first();

        if ($existing) {
            if ($existing->canLogin()) {
                throw ValidationException::withMessages([
                    'email' => __('An account with this email already exists. Please log in.'),
                ]);
            }

            $existing->update([
                'name'     => $data['name'],
                'password' => $data['password'],
            ]);

            Auth::guard('customer')->login($existing);

            return redirect()->intended(route('catalog.show', $slug));
        }

        $customer = Customer::withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => $data['password'],
        ]);

        Auth::guard('customer')->login($customer);

        return redirect()->intended(route('catalog.show', $slug));
    }

    public function logout(string $slug): RedirectResponse
    {
        Auth::guard('customer')->logout();

        return redirect()->route('catalog.show', $slug);
    }
}
