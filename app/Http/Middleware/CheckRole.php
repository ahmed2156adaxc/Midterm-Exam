<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        $user = auth()->user();
        $userRoleId = $user->role_id;

        // Convert role names to role IDs
        $roleIds = [];
        foreach ($roles as $role) {
            switch (strtolower($role)) {
                case 'admin':
                    $roleIds[] = \App\Models\Role::ADMIN;
                    break;
                case 'employee':
                    $roleIds[] = \App\Models\Role::EMPLOYEE;
                    break;
                case 'customer':
                    $roleIds[] = \App\Models\Role::CUSTOMER;
                    break;
            }
        }

        if (!in_array($userRoleId, $roleIds)) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
