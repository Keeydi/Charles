<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureParishionerEmailIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if parishioner is authenticated
        if ($request->user('parishioner') && ! $request->user('parishioner')->hasVerifiedEmail()) {
            return redirect()->route('parishioner.verification.notice');
        }

        return $next($request);
    }
}
