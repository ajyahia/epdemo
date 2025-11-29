<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TeacherPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission  The permission key to check (e.g., 'quiz_create', 'quiz_edit')
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $teacher = auth('teacher')->user();

        if (!$teacher) {
            abort(403, 'Unauthorized');
        }

        $permissions = $teacher->permissions ?? [];

        if (!isset($permissions[$permission]) || !$permissions[$permission]) {
            abort(403, 'You do not have permission to perform this action.');
        }

        return $next($request);
    }
}
