<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Check if user is authenticated
        if (! $user) {
            return redirect()->route('login');
        }

        // Check if account is soft deleted
        if ($user->trashed()) {
            Auth::logout();

            return redirect()->route('login')->with('error', 'Your account has been deactivated.');
        }

        // Check if account is locked
        if ($user->locked_until && $user->locked_until->isFuture()) {
            Auth::logout();

            return redirect()->route('login')->with('error', 'Your account has been locked. Please try again later.');
        }

        return $next($request);
    }
}
