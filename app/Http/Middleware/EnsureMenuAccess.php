<?php

namespace App\Http\Middleware;

use Modules\IdentityAccess\Services\AuditService;
use Modules\IdentityAccess\Services\AuthorizationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class EnsureMenuAccess
{
    public function __construct(
        private readonly AuthorizationService $authorization,
        private readonly AuditService $audit,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $routeName = $request->route()?->getName();

        if (!$request->user()) abort(401);
        if (!$routeName) abort(403, 'Protected routes must have a route name.');

        foreach (config('rbac.route_exclusions', []) as $pattern) {
            if (str($routeName)->is($pattern)) return $next($request);
        }

        if ($this->authorization->canAccessRoute($request->user(), $routeName)) {
            return $next($request);
        }

        $key = 'rbac-denied:'.$request->user()->id.':'.$routeName.':'.$request->ip();
        $seconds = config('rbac.unauthorized_log_throttle_seconds', 10);
        if (RateLimiter::attempt($key, 1, fn () => true, $seconds)) {
            $this->audit->log('unauthorized_access_attempt', 'Unauthorized route access blocked.', null, [
                'user_id' => $request->user()->id,
                'username' => $request->user()->email,
                'route' => $routeName,
            ]);
        }

        abort(403, 'Forbidden');
    }
}
