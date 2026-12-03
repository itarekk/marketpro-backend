<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class ActiveVendor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Admins are always active or manage differently, but vendors must be active
            if (Auth::user()->type === 'vendor' && !Auth::user()->is_active) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['message' => 'Your account is currently inactive. You have been blocked from adding, editing, or deleting products. Please contact the administrator.'], 403);
                }
                return redirect()->back()->with('error', 'Your account is inactive. You cannot perform this action.');
            }
        }
        return $next($request);
    }
}
