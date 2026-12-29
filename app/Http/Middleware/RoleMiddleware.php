<?php

namespace App\Http\Middleware;

use App\Models\Auth\User;
use App\Services\AuditLogService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->hasRole($roles)) {
            AuditLogService::log(
                'Unauthorized Access Attempt',
                "Akses ditolak ke {$request->method()} /{$request->path()} untuk pengguna {$user->name} ({$user->role}).",
                'Failed',
                'security'
            );

            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}
