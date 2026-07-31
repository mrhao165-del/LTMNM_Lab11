<?php

namespace App\Http\Middleware;

use Closure;

class CheckRole
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!in_array(optional(auth()->user())->role, $roles, true)) {
            abort(403, 'Không có quyền truy cập.');
        }

        return $next($request);
    }
}
