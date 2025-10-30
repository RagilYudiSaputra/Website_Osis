<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Jika belum login → arahkan ke login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Pastikan kolom role ada di users dan value tepat ('admin')
        if (Auth::user()->role !== 'admin') {
            // bisa juga return abort(403) jika ingin blok total
            return redirect()->route('home')->with('error', 'Akses ditolak. Hanya admin yang boleh masuk.');
        }

        return $next($request);
    }
}
