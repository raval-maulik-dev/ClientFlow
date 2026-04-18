<?php

namespace App\Http\Controllers;

use App\Mail\UserInvited;
use App\Models\User;
use App\Models\UserInvitation;
use App\Services\PlanFeatures;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        $users = User::where('tenant_id', auth()->user()->tenant_id)
            ->orderBy('name')
            ->get();

        $pendingInvitations = UserInvitation::where('tenant_id', auth()->user()->tenant_id)
            ->whereNull('accepted_at')
            ->where('expires_at', '>', now())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('settings.users.index', compact('users', 'pendingInvitations'));
    }

    public function invite(): View
    {
        Gate::authorize('invite', User::class);

        return view('settings.users.invite');
    }

    public function sendInvite(Request $request): RedirectResponse
    {
        Gate::authorize('invite', User::class);

        if ($this->isAtUserLimit()) {
            return redirect()->route('settings.users.index')
                ->with('plan_limit', 'users');
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $alreadyMember = User::where('tenant_id', auth()->user()->tenant_id)
            ->where('email', $validated['email'])
            ->exists();

        if ($alreadyMember) {
            return back()->withErrors(['email' => 'This person is already a member of your team.']);
        }

        // Replace any existing pending invitation for the same email
        UserInvitation::where('tenant_id', auth()->user()->tenant_id)
            ->where('email', $validated['email'])
            ->delete();

        $invitation = UserInvitation::create([
            'tenant_id'  => auth()->user()->tenant_id,
            'email'      => $validated['email'],
            'token'      => Str::random(32),
            'expires_at' => now()->addDays(7),
        ]);

        Mail::to($invitation->email)->queue(new UserInvited($invitation));

        return redirect()->route('settings.users.index')
            ->with('success', 'Invitation sent to '.$invitation->email.'.');
    }

    private function isAtUserLimit(): bool
    {
        $features = PlanFeatures::for(auth()->user()->tenant);

        return User::where('tenant_id', auth()->user()->tenant_id)->count() >= $features->maxUsers();
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $user->delete();

        return redirect()->route('settings.users.index')
            ->with('success', $user->name.' has been removed from your team.');
    }
}
