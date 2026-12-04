<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\RoleExtended;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RoleSelectionController extends Controller
{
    /**
     * Show the role selection page.
     */
    public function index(): View
    {
        $roles = auth()->user()->roles;

        return view('auth.select-role', compact('roles'));
    }

    /**
     * Handle role selection and redirect to the appropriate dashboard.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'role' => ['required', 'string'],
        ]);

        $user     = auth()->user();
        $roleName = $request->input('role');

        if (! $user->hasRole($roleName)) {
            return back()->withErrors(['role' => 'Invalid role selection.']);
        }

        if ($roleName === RoleExtended::ROLE_PUBLIC_USER) {
            return redirect()->route('dashboard.customer');
        }

        // Store active admin role in session so getAdminPrefix() prefers it
        session(['active_admin_role' => $roleName]);

        return redirect('/' . Str::slug($roleName));
    }
}