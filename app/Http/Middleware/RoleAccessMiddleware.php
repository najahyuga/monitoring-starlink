<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class RoleAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $roles = Session::get('roles', []);

        if (is_string($roles)) {
            $roles = array_map('trim', explode(',', str_replace(['{', '}'], '', $roles)));
        }

        $accessMatrix = [
            env('SUPERUSER') => ['create', 'read', 'update', 'delete'],
            env('ADMINROLES') => ['create', 'read', 'update'],
            env('USERROLES') => ['read'],
        ];

        $method = $request->method();
        $accessType = match ($method) {
            'GET' => 'read',
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => null,
        };

        $userAccess = collect($roles)
            ->map(fn($role) => $accessMatrix[$role] ?? [])
            ->flatten()
            ->unique()
            ->toArray();

        Log::info('User Roles: ', $roles);
        Log::info('Access Type: ' . $accessType);
        Log::info('User Access Rights: ', $userAccess);

        if ($accessType && !in_array($accessType, $userAccess)) {
            return response()->view('auth.login', [], 403);
        }
        session(['user_access' => $userAccess]);

        return $next($request);
    }
}
