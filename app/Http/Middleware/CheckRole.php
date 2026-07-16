<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = User::where('id', Auth::id())->value('role');

        if ($userRole !== $role) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}