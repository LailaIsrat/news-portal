<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\VerifyAdminPrefix;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        $prefix = VerifyAdminPrefix::getAdminPrefix($request->user());
        $dashboardUrl = $prefix ? '/' . $prefix : route('dashboard.customer', absolute: false);

        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended($dashboardUrl . '?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return redirect()->intended($dashboardUrl . '?verified=1');
    }
}
