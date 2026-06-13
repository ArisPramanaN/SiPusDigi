<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->verifiedRedirect($request);
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return $this->verifiedRedirect($request);
    }

    private function verifiedRedirect(EmailVerificationRequest $request): RedirectResponse
    {
        $route = $request->user()->isAdmin()
            ? route('admin.dashboard', absolute: false)
            : route('home', absolute: false);

        return redirect()->intended($route.'?verified=1');
    }
}
