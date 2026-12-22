<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified as BaseEnsureEmailIsVerified;

/**
 * Laravel's "verified" middleware, applied only when an admin has turned on
 * email verification in Settings. When it is off, a password login is enough.
 */
class EnsureEmailIsVerified extends BaseEnsureEmailIsVerified
{
    public function handle($request, Closure $next, $redirectToRoute = null)
    {
        if (! Setting::emailVerificationEnabled()) {
            return $next($request);
        }

        return parent::handle($request, $next, $redirectToRoute);
    }
}
