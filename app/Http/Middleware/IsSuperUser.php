<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsSuperUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var \Illuminate\Auth\AuthManager $auth */
        $auth = Auth::getFacadeRoot();
        if (!$auth->check() || !$auth->user()?->isSuperUser()) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk mendaftarkan pengguna. Hanya super user yang dapat melakukan ini.');
        }

        return $next($request);
    }
}
