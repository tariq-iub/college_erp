<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureStudentPortal
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->hasRole('student') && ($request->routeIs('student.dashboard') || $request->user()->student()->exists()), 403);
        return $next($request);
    }
}
