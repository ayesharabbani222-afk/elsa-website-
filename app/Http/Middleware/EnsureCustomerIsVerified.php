<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class EnsureCustomerIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user('customer')) {
            return redirect()->route('cfcustomer.login');
        }

        if (!$request->user('customer')->hasVerifiedEmail()) {
            return redirect()->route('cfcustomer.verification.notice')
                ->with('error', 'You need to verify your email first!');
        }

        return $next($request);
    }
}