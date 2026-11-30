<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Log out inactive or locked accounts on their next request instead of waiting for session expiry.
        // Drop the session immediately if an admin deactivated or locked the account mid-session.
        if ($user && ! $user->isActive()) {
            // Revoke the session right away if an admin deactivates or locks the account mid-session.
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = 'Your account is '.strtolower($user->account_status).'. Please contact the Head Librarian.';

            return response()->json(['message' => $message], 403);
        }

        return $next($request);
    }
}
