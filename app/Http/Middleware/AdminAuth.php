<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('admin');

        if (! $guard->check()) {
            return $this->redirectToLogin($request, 'Vous devez vous connecter pour accéder à l\'administration.');
        }

        $admin = $guard->user();

        if (! $admin->is_active) {
            $guard->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $this->redirectToLogin($request, 'Votre compte administrateur a été désactivé.');
        }

        if (! $request->session()->get('admin_last_login_recorded')) {
            $admin->forceFill([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ])->save();

            $request->session()->put('admin_last_login_recorded', true);
        }

        return $next($request);
    }

    private function redirectToLogin(Request $request, string $message): Response
    {
        $target = Route::has('admin.login') ? route('admin.login') : url('/admin/login');

        return redirect()
            ->guest($target)
            ->with('error', $message);
    }
}
