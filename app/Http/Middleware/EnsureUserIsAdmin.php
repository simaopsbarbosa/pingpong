<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * This middleware ensures that only authenticated users with the 'Admin' role
     * can access certain routes. If the user is not an admin, they will be
     * redirected to the feed with an error message.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login')
                ->withErrors(['access' => 'You must be logged in to access this page.']);
        }

        if (auth()->user()->role !== 'Admin') {
            return redirect()->route('home')
                ->withErrors(['access' => 'You do not have permission to access this page.']);
        }

        return $next($request);
    }
}
