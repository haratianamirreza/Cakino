<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * میدل‌ور دسترسی مدیر؛ فقط کاربران با is_admin = true اجازه عبور دارند.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'دسترسی فقط برای مدیران مجاز است.');
        }

        return $next($request);
    }
}
